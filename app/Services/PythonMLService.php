<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * ML Service — cPanel compatible, no Python required.
 *
 * Priority chain:
 *   1. Google Gemini (free: 1M tokens/day)
 *   2. Groq          (free: 14,400 req/day)
 *   3. Cohere        (free: 1,000 req/day)
 *   4. PHP heuristics (always available)
 */
class PythonMLService
{
    private ?string $geminiKey;
    private ?string $cohereKey;
    private ?string $groqKey;
    private int     $timeout;

    private string $geminiBase = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-lite:generateContent';
    private string $cohereBase = 'https://api.cohere.com/v2';
    private string $groqBase   = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->geminiKey = config('services.gemini.key')  ?: null;
        $this->cohereKey = config('services.cohere.key')  ?: null;
        $this->groqKey   = config('services.groq.key')    ?: null;
        $this->timeout   = (int) config('services.python_ml.timeout', 30);
    }

    public function isAvailable(): bool
    {
        return $this->geminiKey || $this->cohereKey || $this->groqKey;
    }

    // ── 1. AI Detection ───────────────────────────────────────────────────────
    public function detectAI(string $text): ?array
    {
        $wordCount = str_word_count($text);
        $truncated = substr($text, 0, 3000);

        $prompt = "You are an expert AI content detector trained on thousands of human and AI-written texts.\n\n"
            . "Analyze the text below and determine whether it was written by an AI (like ChatGPT, Gemini, Claude) or a human.\n\n"
            . "Evaluation criteria — score each 0-10 then compute a weighted average:\n"
            . "1. Perplexity & predictability (weight 25%): AI text is statistically predictable. Low perplexity = AI.\n"
            . "2. Burstiness (weight 20%): Humans vary sentence length dramatically. Uniform length = AI.\n"
            . "3. Formal transition overuse (weight 15%): \"Furthermore\", \"Moreover\", \"In conclusion\" clusters = AI.\n"
            . "4. Generic filler phrases (weight 15%): \"It is important to note\", \"This demonstrates\" = AI.\n"
            . "5. Emotional authenticity (weight 10%): Personal anecdotes, raw emotion, typos = Human.\n"
            . "6. Structural uniformity (weight 10%): Perfect paragraph balance, consistent structure = AI.\n"
            . "7. Hedging language density (weight 5%): Excessive \"may\", \"might\", \"could\" = AI.\n\n"
            . "IMPORTANT RULES:\n"
            . "- Short texts under 50 words: set confidence to \"Low\" regardless.\n"
            . "- Academic writing by humans CAN use formal language — do not over-flag it.\n"
            . "- A score of 50 means genuinely uncertain.\n"
            . "- Be conservative: only score above 75 if you are very confident it is AI.\n\n"
            . "Respond ONLY with this exact JSON (no markdown, no explanation):\n"
            . "{\n"
            . "  \"ai_score\": <integer 0-100>,\n"
            . "  \"is_ai_generated\": <true if ai_score >= 65, else false>,\n"
            . "  \"confidence\": \"<Low|Medium|High|Very High>\",\n"
            . "  \"summary\": \"<2 sentence explanation of the key signals found>\",\n"
            . "  \"markers\": {\n"
            . "    \"predictability\": <0-10>,\n"
            . "    \"burstiness\": <0-10>,\n"
            . "    \"formal_transitions\": <0-10>,\n"
            . "    \"generic_phrases\": <0-10>,\n"
            . "    \"emotional_authenticity\": <0-10>,\n"
            . "    \"structural_uniformity\": <0-10>,\n"
            . "    \"hedging_language\": <0-10>\n"
            . "  }\n"
            . "}\n\n"
            . "Text ({$wordCount} words):\n\"\"\"\n{$truncated}\n\"\"\"";

        $raw = $this->callGemini($prompt)
            ?? $this->callGroq($prompt)
            ?? $this->callCohere($prompt);

        if (!$raw) return null;

        $result = $this->parseJson($raw);
        if (!isset($result['ai_score'])) return null;

        $markers = [];
        foreach ($result['markers'] ?? [] as $key => $val) {
            $markers[$key] = round($val / 10, 2);
        }

        return [
            'ai_score'        => (float) $result['ai_score'],
            'is_ai_generated' => (bool)  $result['is_ai_generated'],
            'confidence'      => $result['confidence'] ?? 'Medium',
            'summary'         => $result['summary']    ?? '',
            'markers'         => $markers,
        ];
    }

    // ── 2. Sentiment Analysis ─────────────────────────────────────────────────
    public function analyzeSentiment(string $text): ?array
    {
        $prompt = "Analyze the sentiment of the following text.\n\n"
            . "Respond ONLY with valid JSON in this exact format:\n"
            . "{\n"
            . "  \"sentiment\": \"<positive|negative|neutral>\",\n"
            . "  \"positive_percent\": <number 0-100>,\n"
            . "  \"negative_percent\": <number 0-100>,\n"
            . "  \"neutral_percent\": <number 0-100>,\n"
            . "  \"confidence\": \"<Low|Medium|High>\",\n"
            . "  \"polarity_score\": <number -1 to 1>,\n"
            . "  \"subjectivity_score\": <number 0-1>,\n"
            . "  \"dominant_emotion\": \"<joy|sadness|anger|fear|surprise|disgust|none>\"\n"
            . "}\n\n"
            . "Text:\n\"\"\"\n{$text}\n\"\"\"";

        $raw = $this->callGemini($prompt)
            ?? $this->callGroq($prompt)
            ?? $this->callCohere($prompt);

        if (!$raw) return null;

        $result = $this->parseJson($raw);
        if (!$result) return null;

        return array_merge($result, [
            'emotion_scores' => [],
            'positive_words' => 0,
            'negative_words' => 0,
            'total_words'    => str_word_count($text),
        ]);
    }

    // ── 3. Summarization ──────────────────────────────────────────────────────
    public function summarize(string $text, int $maxLength = 150, int $minLength = 40): ?array
    {
        $prompt = "Summarize the following text concisely in 2-4 sentences. Return only the summary text, nothing else.\n\n"
            . "Text:\n\"\"\"\n{$text}\n\"\"\"";

        $summary = $this->callGemini($prompt)
                ?? $this->callGroq($prompt)
                ?? $this->callCohere($prompt);

        if (!$summary) return null;

        $summary = trim($summary);

        return [
            'summary'            => $summary,
            'original_length'    => strlen($text),
            'summary_length'     => strlen($summary),
            'compression_ratio'  => round((1 - strlen($summary) / max(strlen($text), 1)) * 100, 1),
            'sentences_original' => count(array_filter(preg_split('/[.!?]+/', $text))),
            'sentences_summary'  => count(array_filter(preg_split('/[.!?]+/', $summary))),
        ];
    }

    // ── 4. Internet Plagiarism Detection ─────────────────────────────────────
    // Checks text against Gemini's knowledge of internet content.
    // Returns overall score + sentence-level plagiarised spans.
    public function detectPlagiarismFromInternet(string $text): ?array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        $sentences = array_values(array_filter($sentences, fn($s) => str_word_count($s) >= 5));

        if (empty($sentences)) return null;

        // Build numbered sentence list for the prompt
        $numbered = '';
        foreach ($sentences as $i => $s) {
            $numbered .= ($i + 1) . '. ' . trim($s) . "\n";
        }

        $total = count($sentences);
        $prompt = "You are a plagiarism detection engine with access to your training knowledge of internet content, books, articles, Wikipedia, news, and academic papers.\n\n"
            . "TASK: For each numbered sentence below, determine if it appears verbatim or near-verbatim on the internet or in published sources.\n\n"
            . "RULES:\n"
            . "- Mark a sentence as plagiarised (plagiarised: true) if it is a direct copy or very close copy from any known source.\n"
            . "- Mark as NOT plagiarised if it is generic, common knowledge, or original.\n"
            . "- For plagiarised sentences, provide the likely source (website, book, article name).\n"
            . "- Be strict: only flag sentences you are confident exist in published sources.\n\n"
            . "SENTENCES TO CHECK ({$total} total):\n"
            . $numbered . "\n"
            . "Respond ONLY with this exact JSON (no markdown):\n"
            . "{\n"
            . "  \"overall_score\": <integer 0-100 representing % of text that is plagiarised>,\n"
            . "  \"sentences\": [\n"
            . "    {\"index\": <1-based>, \"plagiarised\": <true|false>, \"similarity\": <0-100>, \"source\": \"<source name or empty string>\"}\n"
            . "  ]\n"
            . "}";

        $raw = $this->callGemini($prompt, 2048)
            ?? $this->callGroq($prompt, 2048)
            ?? $this->callCohere($prompt, 2048);

        if (!$raw) return null;

        $result = $this->parseJson($raw);
        if (!isset($result['sentences'])) return null;

        $plagiarisedSentences = [];
        foreach ($result['sentences'] as $item) {
            $idx = (int)($item['index'] ?? 0) - 1;
            if (!isset($sentences[$idx])) continue;
            if (!empty($item['plagiarised'])) {
                $plagiarisedSentences[] = [
                    'text'       => $sentences[$idx],
                    'similarity' => (float)($item['similarity'] ?? 80),
                    'source'     => $item['source'] ?? '',
                ];
            }
        }

        return [
            'overall_score'        => (int)($result['overall_score'] ?? 0),
            'plagiarised_sentences'=> $plagiarisedSentences,
            'total_sentences'      => $total,
            'flagged_sentences'    => count($plagiarisedSentences),
        ];
    }

    // ── 5. Speech-to-Text (file-based, returns error — no ML provider supports it without API) ──
    public function transcribeAudio(string $filePath, string $language = 'en-US'): ?array
    {
        // PythonMLService does not support audio transcription without a dedicated API key.
        // Return null so SpeechToTextService falls back gracefully.
        return null;
    }

    // ── 6. Paraphrase / Plagiarism Removal ────────────────────────────────────
    public function paraphrase(string $text, string $intensity = 'moderate', string $method = 'paraphrase'): ?array
    {
        $intensityGuide = match ($intensity) {
            'light'      => 'Make light changes — alter some words and phrases but keep most of the original structure.',
            'aggressive' => 'Completely rewrite — use entirely different vocabulary, sentence structures, and phrasing while preserving all meaning.',
            default      => 'Moderately rewrite — change words, restructure sentences, and vary phrasing while preserving the full meaning.',
        };

        $methodGuide = match ($method) {
            'humanize'    => "Rewrite this text to sound completely natural and human-written. Follow these rules strictly:\n"
                . "1. Use contractions freely (don't, can't, it's, I've, you're, we'll)\n"
                . "2. Vary sentence length dramatically — mix very short punchy sentences with longer ones\n"
                . "3. Use casual connectors: also, plus, so, but, and, though, still\n"
                . "4. Add occasional first-person perspective where natural (I think, I'd say, personally)\n"
                . "5. Remove ALL formal AI phrases: Furthermore, Moreover, Additionally, In conclusion, It is important to note, This demonstrates, It is worth noting, Consequently, Subsequently\n"
                . "6. Break up long uniform paragraphs — vary rhythm and flow\n"
                . "7. Use simpler everyday words instead of complex vocabulary\n"
                . "8. Add natural imperfections: occasional rhetorical questions, em-dashes, informal asides",
            'synonym'     => 'Replace words with contextually appropriate synonyms. Preserve sentence structure but swap key nouns, verbs, and adjectives with natural alternatives.',
            'restructure' => 'Keep the same words but restructure sentences — change word order, split long sentences into shorter ones, combine short ones, and vary clause positions.',
            'voice'       => 'Convert active voice sentences to passive voice and passive sentences to active voice where it sounds natural.',
            'all'         => 'Apply all rewriting techniques: synonym replacement, sentence restructuring, voice conversion, and humanization for maximum originality.',
            default       => 'Paraphrase the text by rewriting it in different words while preserving the complete meaning and all key information.',
        };

        $wordCount = str_word_count($text);
        $truncated = substr($text, 0, 2500);

        $prompt = "You are an expert text rewriter specializing in plagiarism removal and content humanization.\n\n"
            . "TASK: {$methodGuide}\n\n"
            . "INTENSITY: {$intensityGuide}\n\n"
            . "STRICT RULES:\n"
            . "- Preserve ALL meaning and key information from the original\n"
            . "- Do NOT add new facts or remove important points\n"
            . "- Do NOT add AI-sounding phrases like 'Furthermore', 'Moreover', 'It is important to note', 'In conclusion'\n"
            . "- Output ONLY the rewritten text — no labels, no explanations, no preamble\n"
            . "- Target approximately {$wordCount} words in the output\n\n"
            . "ORIGINAL TEXT:\n\"\"\"\n{$truncated}\n\"\"\"";

        $temperature = in_array($method, ['humanize', 'all']) ? 0.8 : 0.5;

        $paraphrased = $this->callGemini($prompt, 2048, $temperature)
                    ?? $this->callGroq($prompt, 2048, $temperature)
                    ?? $this->callCohere($prompt, 2048, $temperature);

        if (!$paraphrased) return null;

        $paraphrased = preg_replace('/^(rewritten[:\s]+|output[:\s]+|result[:\s]+|paraphrased[:\s]+)/i', '', trim($paraphrased));

        return [
            'original'    => $text,
            'paraphrased' => trim($paraphrased),
        ];
    }

    // ── Provider: Google Gemini ───────────────────────────────────────────────
    private function callGemini(string $prompt, int $maxTokens = 512, float $temperature = 0.3): ?string
    {
        if (!$this->geminiKey) return null;

        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->geminiBase}?key={$this->geminiKey}", [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'temperature'     => $temperature,
                        'maxOutputTokens' => $maxTokens,
                    ],
                ]);

            if (!$response->successful()) {
                Log::warning('Gemini API error', ['status' => $response->status(), 'body' => $response->body()]);
                return null;
            }

            return $response->json('candidates.0.content.parts.0.text');
        } catch (\Exception $e) {
            Log::error('Gemini request failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    // ── Provider: Groq ────────────────────────────────────────────────────────
    private function callGroq(string $prompt, int $maxTokens = 512, float $temperature = 0.3): ?string
    {
        if (!$this->groqKey) return null;

        try {
            $response = Http::withToken($this->groqKey)
                ->timeout($this->timeout)
                ->post($this->groqBase, [
                    'model'    => 'llama-3.3-70b-versatile',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => $temperature,
                    'max_tokens'  => $maxTokens,
                ]);

            if (!$response->successful()) {
                Log::warning('Groq API error', ['status' => $response->status()]);
                return null;
            }

            return $response->json('choices.0.message.content');
        } catch (\Exception $e) {
            Log::error('Groq request failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    // ── Provider: Cohere ──────────────────────────────────────────────────────
    private function callCohere(string $prompt, int $maxTokens = 512, float $temperature = 0.3): ?string
    {
        if (!$this->cohereKey) return null;

        try {
            $response = Http::withToken($this->cohereKey)
                ->timeout($this->timeout)
                ->post("{$this->cohereBase}/chat", [
                    'model'    => 'command-r',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => $temperature,
                    'max_tokens'  => $maxTokens,
                ]);

            if (!$response->successful()) {
                Log::warning('Cohere API error', ['status' => $response->status()]);
                return null;
            }

            return $response->json('message.content.0.text');
        } catch (\Exception $e) {
            Log::error('Cohere request failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    // ── JSON parser ───────────────────────────────────────────────────────────
    private function parseJson(string $raw): ?array
    {
        $clean = preg_replace('/```(?:json)?\s*([\s\S]*?)```/', '$1', trim($raw));

        if (preg_match('/\{[\s\S]*\}/', $clean, $matches)) {
            $decoded = json_decode($matches[0], true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        return null;
    }
}
