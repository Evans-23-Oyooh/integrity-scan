import re
from main_optimized import SYNONYMS, SKIP_WORDS, MEANING_CRITICAL

# Test text
test_text = "The quick brown fox jumps over the lazy dog. This is a test of the replacement system."

words = test_text.split()
print(f"Total words: {len(words)}\n")

eligible = 0
has_synonyms = 0
no_synonyms = 0
skipped = 0

for word in words:
    word_clean = re.sub(r'[^a-zA-Z\-]', '', word)
    word_lower = word_clean.lower()
    
    if word_lower in SKIP_WORDS or word_lower in MEANING_CRITICAL or len(word_clean) <= 2:
        print(f"❌ SKIP: '{word}' (in skip/critical set or too short)")
        skipped += 1
        continue
    
    eligible += 1
    candidates = SYNONYMS.get(word_lower, [])
    
    if candidates:
        print(f"✅ ELIGIBLE: '{word}' → {candidates}")
        has_synonyms += 1
    else:
        print(f"⚠️  NO SYNONYMS: '{word}' (no entry in dictionary)")
        no_synonyms += 1

print(f"\n=== SUMMARY ===")
print(f"Total words: {len(words)}")
print(f"Skipped: {skipped}")
print(f"Eligible for replacement: {eligible}")
print(f"  - With synonyms: {has_synonyms}")
print(f"  - Without synonyms: {no_synonyms}")
print(f"\nMax possible replacement rate: {round(has_synonyms / len(words) * 100, 1)}%")
print(f"(Even at 100% probability, you can only replace {has_synonyms} out of {len(words)} words)")
