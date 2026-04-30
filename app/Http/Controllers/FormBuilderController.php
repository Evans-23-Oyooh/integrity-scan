<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Form;
use App\Models\FormResponse;
use App\Models\FormCollaborator;
use App\Models\User;
use Illuminate\Support\Str;

class FormBuilderController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $forms = Form::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('forms.index', compact('forms'));
    }

    public function create()
    {
        return view('forms.create');
    }

    public function templates()
    {
        return view('forms.templates');
    }

    public function createFromTemplate($template)
    {
        $templates = $this->getTemplateData();
        $templateData = $templates[$template] ?? null;
        
        if (!$templateData) {
            return redirect()->route('forms.create');
        }
        
        return view('forms.create', compact('templateData'));
    }

    private function getTemplateData()
    {
        return [
            'contact' => [
                'title' => 'Contact Form',
                'description' => 'Get in touch with us',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Full Name', 'required' => true, 'options' => []],
                    ['id' => 2, 'type' => 'email', 'label' => 'Email Address', 'required' => true, 'options' => []],
                    ['id' => 3, 'type' => 'tel', 'label' => 'Phone Number', 'required' => false, 'options' => []],
                    ['id' => 4, 'type' => 'textarea', 'label' => 'Message', 'required' => true, 'options' => []],
                ]
            ],
            'survey' => [
                'title' => 'Customer Satisfaction Survey',
                'description' => 'Help us improve our services',
                'fields' => [
                    ['id' => 1, 'type' => 'radio', 'label' => 'How satisfied are you with our service?', 'required' => true, 'options' => ['Very Satisfied', 'Satisfied', 'Neutral', 'Dissatisfied', 'Very Dissatisfied']],
                    ['id' => 2, 'type' => 'radio', 'label' => 'Would you recommend us to others?', 'required' => true, 'options' => ['Definitely', 'Probably', 'Not Sure', 'Probably Not', 'Definitely Not']],
                    ['id' => 3, 'type' => 'checkbox', 'label' => 'What features do you use most?', 'required' => false, 'options' => ['Feature A', 'Feature B', 'Feature C', 'Feature D']],
                    ['id' => 4, 'type' => 'textarea', 'label' => 'Additional Comments', 'required' => false, 'options' => []],
                ]
            ],
            'registration' => [
                'title' => 'Event Registration Form',
                'description' => 'Register for our upcoming event',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Full Name', 'required' => true, 'options' => []],
                    ['id' => 2, 'type' => 'email', 'label' => 'Email Address', 'required' => true, 'options' => []],
                    ['id' => 3, 'type' => 'tel', 'label' => 'Phone Number', 'required' => true, 'options' => []],
                    ['id' => 4, 'type' => 'select', 'label' => 'Ticket Type', 'required' => true, 'options' => ['Regular', 'VIP', 'Student']],
                    ['id' => 5, 'type' => 'number', 'label' => 'Number of Attendees', 'required' => true, 'options' => []],
                    ['id' => 6, 'type' => 'textarea', 'label' => 'Special Requirements', 'required' => false, 'options' => []],
                ]
            ],
            'feedback' => [
                'title' => 'Feedback Form',
                'description' => 'We value your feedback',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Your Name', 'required' => false, 'options' => []],
                    ['id' => 2, 'type' => 'email', 'label' => 'Email Address', 'required' => false, 'options' => []],
                    ['id' => 3, 'type' => 'radio', 'label' => 'Overall Experience', 'required' => true, 'options' => ['Excellent', 'Good', 'Average', 'Poor']],
                    ['id' => 4, 'type' => 'textarea', 'label' => 'What did you like?', 'required' => false, 'options' => []],
                    ['id' => 5, 'type' => 'textarea', 'label' => 'What can we improve?', 'required' => false, 'options' => []],
                ]
            ],
            'application' => [
                'title' => 'Job Application Form',
                'description' => 'Apply for a position at our company',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Full Name', 'required' => true, 'options' => []],
                    ['id' => 2, 'type' => 'email', 'label' => 'Email Address', 'required' => true, 'options' => []],
                    ['id' => 3, 'type' => 'tel', 'label' => 'Phone Number', 'required' => true, 'options' => []],
                    ['id' => 4, 'type' => 'select', 'label' => 'Position Applied For', 'required' => true, 'options' => ['Software Developer', 'Designer', 'Marketing Manager', 'Sales Representative']],
                    ['id' => 5, 'type' => 'textarea', 'label' => 'Why do you want to work with us?', 'required' => true, 'options' => []],
                    ['id' => 6, 'type' => 'file', 'label' => 'Upload Resume', 'required' => true, 'options' => []],
                ]
            ],
            'order' => [
                'title' => 'Order Form',
                'description' => 'Place your order',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Full Name', 'required' => true, 'options' => []],
                    ['id' => 2, 'type' => 'email', 'label' => 'Email Address', 'required' => true, 'options' => []],
                    ['id' => 3, 'type' => 'tel', 'label' => 'Phone Number', 'required' => true, 'options' => []],
                    ['id' => 4, 'type' => 'select', 'label' => 'Product', 'required' => true, 'options' => ['Product A', 'Product B', 'Product C']],
                    ['id' => 5, 'type' => 'number', 'label' => 'Quantity', 'required' => true, 'options' => []],
                    ['id' => 6, 'type' => 'textarea', 'label' => 'Delivery Address', 'required' => true, 'options' => []],
                ]
            ],
            'assessment' => [
                'title' => 'Performance Assessment',
                'description' => 'Evaluate performance and skills',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Employee Name', 'required' => true, 'options' => []],
                    ['id' => 2, 'type' => 'date', 'label' => 'Assessment Date', 'required' => true, 'options' => []],
                    ['id' => 3, 'type' => 'radio', 'label' => 'Communication Skills', 'required' => true, 'options' => ['Excellent', 'Good', 'Satisfactory', 'Needs Improvement']],
                    ['id' => 4, 'type' => 'radio', 'label' => 'Technical Skills', 'required' => true, 'options' => ['Excellent', 'Good', 'Satisfactory', 'Needs Improvement']],
                    ['id' => 5, 'type' => 'textarea', 'label' => 'Strengths', 'required' => false, 'options' => []],
                    ['id' => 6, 'type' => 'textarea', 'label' => 'Areas for Improvement', 'required' => false, 'options' => []],
                ]
            ],
            'rsvp' => [
                'title' => 'RSVP Form',
                'description' => 'Please confirm your attendance',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Full Name', 'required' => true, 'options' => []],
                    ['id' => 2, 'type' => 'email', 'label' => 'Email Address', 'required' => true, 'options' => []],
                    ['id' => 3, 'type' => 'radio', 'label' => 'Will you attend?', 'required' => true, 'options' => ['Yes, I will attend', 'No, I cannot attend', 'Maybe']],
                    ['id' => 4, 'type' => 'number', 'label' => 'Number of Guests', 'required' => false, 'options' => []],
                    ['id' => 5, 'type' => 'textarea', 'label' => 'Dietary Restrictions', 'required' => false, 'options' => []],
                ]
            ],
            'quiz' => [
                'title' => 'Quiz Form',
                'description' => 'Test your knowledge',
                'fields' => [
                    ['id' => 1, 'type' => 'text', 'label' => 'Your Name', 'required' => true, 'options' => []],
                    ['id' => 2, 'type' => 'radio', 'label' => 'Question 1: Sample question?', 'required' => true, 'options' => ['Option A', 'Option B', 'Option C', 'Option D']],
                    ['id' => 3, 'type' => 'radio', 'label' => 'Question 2: Sample question?', 'required' => true, 'options' => ['Option A', 'Option B', 'Option C', 'Option D']],
                    ['id' => 4, 'type' => 'checkbox', 'label' => 'Question 3: Select all that apply', 'required' => true, 'options' => ['Option A', 'Option B', 'Option C', 'Option D']],
                ]
            ],
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fields' => 'required|json',
            'settings' => 'nullable|json'
        ]);

        $user = auth()->user();
        $plan = $user->activePlan();
        $maxForms = $plan ? $plan->max_forms : 1;

        if ($maxForms !== -1) {
            $formCount = Form::where('user_id', $user->id)->count();
            if ($formCount >= $maxForms) {
                return response()->json([
                    'success' => false,
                    'message' => "You have reached your plan limit of {$maxForms} form(s). Please upgrade to create more."
                ], 403);
            }
        }

        $slug = Str::slug($request->title) . '-' . Str::random(6);

        $form = Form::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'fields' => json_decode($request->fields, true),
            'settings' => $request->settings ? json_decode($request->settings, true) : [],
            'slug' => $slug,
            'is_active' => true,
            'allow_multiple_submissions' => $request->allow_multiple_submissions ?? true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Form created successfully!',
            'form_id' => $form->id,
            'slug' => $form->slug
        ]);
    }

    public function edit(Form $form)
    {
        $this->authorize('update', $form);
        return view('forms.edit', compact('form'));
    }

    public function update(Request $request, Form $form)
    {
        $this->authorize('update', $form);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fields' => 'required|json',
            'settings' => 'nullable|json'
        ]);

        $form->update([
            'title' => $request->title,
            'description' => $request->description,
            'fields' => json_decode($request->fields, true),
            'settings' => $request->settings ? json_decode($request->settings, true) : []
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Form updated successfully!'
        ]);
    }

    public function show($slug)
    {
        $form = Form::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        $settings = $form->settings ?? [];
        $hasSubmitted = false;
        $submissionCount = 0;
        $maxSubmissions = $settings['max_submissions'] ?? null;
        
        // Check if user has already submitted (but not if they're the form owner)
        $isOwner = auth()->check() && auth()->id() === $form->user_id;
        
        if (!$isOwner && $maxSubmissions && $maxSubmissions > 0) {
            $ipAddress = request()->ip();
            $submissionCount = FormResponse::where('form_id', $form->id)
                ->where('ip_address', $ipAddress)
                ->count();
            
            $hasSubmitted = $submissionCount >= $maxSubmissions;
        }
        
        return view('forms.show', compact('form', 'hasSubmitted', 'submissionCount', 'maxSubmissions', 'isOwner'));
    }

    public function submit(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)->where('is_active', true)->firstOrFail();

        if ($form->closes_at && now()->gt($form->closes_at)) {
            return back()->with('error', 'This form is no longer accepting responses.');
        }

        $settings = $form->settings ?? [];
        
        // Check submission limit
        if (isset($settings['max_submissions']) && $settings['max_submissions'] > 0) {
            $ipAddress = $request->ip();
            $submissionCount = FormResponse::where('form_id', $form->id)
                ->where('ip_address', $ipAddress)
                ->count();
            
            if ($submissionCount >= $settings['max_submissions']) {
                return back()->with('error', 'You have reached the maximum number of submissions for this form.');
            }
        }

        $validationRules = [];
        foreach ($form->fields as $field) {
            $rules = [];
            if ($field['required'] ?? false) {
                $rules[] = 'required';
            }
            if ($field['type'] === 'email') {
                $rules[] = 'email';
            }
            if ($field['type'] === 'file') {
                $rules[] = 'file';
                $rules[] = 'max:10240'; // 10MB max
            }
            if (!empty($rules)) {
                $validationRules['field_' . $field['id']] = $rules;
            }
        }
        
        // Require email if setting is enabled
        if ($settings['require_email'] ?? false) {
            $validationRules['respondent_email'] = ['required', 'email'];
        }

        $request->validate($validationRules);

        $responses = [];
        $respondentEmail = null;
        
        foreach ($form->fields as $field) {
            $fieldName = 'field_' . $field['id'];
            
            // Handle file uploads
            if ($field['type'] === 'file' && $request->hasFile($fieldName)) {
                $file = $request->file($fieldName);
                $path = $file->store('form-uploads', 'public');
                $responses[$field['id']] = $path;
            } else {
                $value = $request->input($fieldName);
                $responses[$field['id']] = $value;
                
                // Capture email from email fields
                if ($field['type'] === 'email' && $value) {
                    $respondentEmail = $value;
                }
            }
        }
        
        // Use explicit respondent email if provided
        if ($request->has('respondent_email')) {
            $respondentEmail = $request->input('respondent_email');
        }

        $formResponse = FormResponse::create([
            'form_id' => $form->id,
            'responses' => $responses,
            'ip_address' => ($settings['collect_ip'] ?? true) ? $request->ip() : null,
            'user_agent' => $request->userAgent(),
            'respondent_email' => $respondentEmail
        ]);

        // Send email to respondent if enabled
        if (($settings['send_email_to_respondent'] ?? false) && $respondentEmail) {
            try {
                \Mail::to($respondentEmail)->send(new \App\Mail\FormResponseConfirmation($form, $responses));
            } catch (\Exception $e) {
                \Log::error('Failed to send respondent email: ' . $e->getMessage());
            }
        }

        // Send email to form owner if enabled
        if ($settings['send_email_to_owner'] ?? false) {
            try {
                \Mail::to($form->user->email)->send(new \App\Mail\FormResponseNotification($form, $responses, $respondentEmail));
            } catch (\Exception $e) {
                \Log::error('Failed to send owner email: ' . $e->getMessage());
            }
        }

        $message = $settings['submission_message'] ?? 'Form submitted successfully! Thank you for your response.';
        return back()->with('success', $message);
    }

    public function responses(Form $form)
    {
        $this->authorize('view', $form);
        $responses    = $form->responses()->orderBy('created_at', 'desc')->paginate(50);
        $allResponses = $form->responses()->orderBy('created_at', 'asc')->get();
        $total        = $allResponses->count();

        $analytics = [];
        foreach ($form->fields as $field) {
            $fieldId = $field['id'];
            $type    = $field['type'];
            $values  = $allResponses->map(fn($r) => $r->responses[$fieldId] ?? null)
                                    ->filter(fn($v) => $v !== null && $v !== '');

            $answered   = $values->count();
            $skipped    = $total - $answered;
            $completion = $total > 0 ? round($answered / $total * 100, 1) : 0;

            $data = [
                'field'      => $field,
                'total'      => $answered,
                'skipped'    => $skipped,
                'completion' => $completion,
                'type'       => $type,
            ];

            if (in_array($type, ['radio', 'select', 'checkbox'])) {
                $counts = [];
                foreach ($values as $val) {
                    foreach ((array) $val as $v) {
                        $counts[trim($v)] = ($counts[trim($v)] ?? 0) + 1;
                    }
                }
                arsort($counts);
                $data['counts'] = $counts;
                $data['mode'] = array_key_first($counts);
                $data['diversity'] = count($field['options'] ?? []) > 0
                    ? round(count($counts) / count($field['options']) * 100, 1)
                    : 0;

            } elseif (in_array($type, ['text', 'textarea', 'email', 'tel', 'url'])) {
                $data['samples']    = $values->take(5)->values()->all();
                $data['all_values'] = $values->values()->all();
                $lengths = $values->map(fn($v) => str_word_count((string)$v));
                $chars   = $values->map(fn($v) => strlen((string)$v));
                $data['avg_words']  = $lengths->count() ? round($lengths->avg(), 1) : 0;
                $data['avg_chars']  = $chars->count()   ? round($chars->avg(), 1)   : 0;
                $data['max_words']  = $lengths->max() ?? 0;
                $data['min_words']  = $lengths->min() ?? 0;
                if ($type === 'textarea') {
                    $stopWords = ['the','a','an','and','or','but','in','on','at','to','for','of','with','is','are','was','were','i','it','this','that','we','you','they','be','have','has','had','do','not','my','your','our'];
                    $wordFreq  = [];
                    foreach ($values as $v) {
                        $words = preg_split('/\s+/', strtolower(preg_replace('/[^\w\s]/', '', (string)$v)));
                        foreach ($words as $w) {
                            if (strlen($w) > 2 && !in_array($w, $stopWords)) {
                                $wordFreq[$w] = ($wordFreq[$w] ?? 0) + 1;
                            }
                        }
                    }
                    arsort($wordFreq);
                    $data['top_words'] = array_slice($wordFreq, 0, 15, true);
                }

            } elseif ($type === 'number') {
                $nums = $values->map(fn($v) => (float) $v)->sort()->values();
                $count = $nums->count();
                $data['min']    = $nums->first() ?? 0;
                $data['max']    = $nums->last()  ?? 0;
                $data['avg']    = $count ? round($nums->avg(), 2) : 0;
                $data['sum']    = $nums->sum();
                $data['median'] = $count ? ($count % 2 === 0
                    ? round(($nums[$count/2 - 1] + $nums[$count/2]) / 2, 2)
                    : $nums[(int)($count/2)]) : 0;
                if ($count > 1) {
                    $mean   = $nums->avg();
                    $stdDev = sqrt($nums->map(fn($n) => ($n - $mean) ** 2)->avg());
                    $data['std_dev'] = round($stdDev, 2);
                } else {
                    $data['std_dev'] = 0;
                }
                if ($count > 0 && $data['max'] > $data['min']) {
                    $bucketSize = ($data['max'] - $data['min']) / 5;
                    $buckets    = [];
                    for ($i = 0; $i < 5; $i++) {
                        $lo = round($data['min'] + $i * $bucketSize, 1);
                        $hi = round($data['min'] + ($i + 1) * $bucketSize, 1);
                        $buckets["{$lo}–{$hi}"] = $nums->filter(fn($n) => $n >= $lo && $n < $hi + ($i === 4 ? 0.001 : 0))->count();
                    }
                    $data['distribution'] = $buckets;
                }

            } elseif ($type === 'date') {
                $data['samples'] = $values->take(5)->values()->all();
                $monthCounts = [];
                foreach ($values as $v) {
                    try {
                        $m = \Carbon\Carbon::parse($v)->format('M Y');
                        $monthCounts[$m] = ($monthCounts[$m] ?? 0) + 1;
                    } catch (\Exception $e) {}
                }
                $data['month_counts'] = $monthCounts;
            }

            $analytics[$fieldId] = $data;
        }

        $dailyTimeline = $allResponses->groupBy(fn($r) => $r->created_at->format('Y-m-d'))->map->count();

        $hourlyData = array_fill(0, 24, 0);
        foreach ($allResponses as $r) {
            $hourlyData[(int)$r->created_at->format('G')]++;
        }

        $dowData = array_fill(0, 7, 0);
        foreach ($allResponses as $r) {
            $dowData[(int)$r->created_at->format('w')]++;
        }

        $totalFields   = count($form->fields);
        $totalPossible = $total * $totalFields;
        $totalAnswered = 0;
        foreach ($allResponses as $r) {
            foreach ($form->fields as $f) {
                $v = $r->responses[$f['id']] ?? null;
                if ($v !== null && $v !== '' && $v !== []) $totalAnswered++;
            }
        }
        $overallCompletion = $totalPossible > 0 ? round($totalAnswered / $totalPossible * 100, 1) : 0;

        $avgGap = null;
        if ($total > 1) {
            $timestamps = $allResponses->pluck('created_at');
            $gaps = [];
            for ($i = 1; $i < $timestamps->count(); $i++) {
                $gaps[] = $timestamps[$i]->diffInMinutes($timestamps[$i - 1]);
            }
            $avgGap = round(array_sum($gaps) / count($gaps), 1);
        }

        return view('forms.responses', compact(
            'form', 'responses', 'analytics', 'allResponses', 'dailyTimeline',
            'hourlyData', 'dowData', 'overallCompletion', 'avgGap', 'total'
        ));
    }

    public function destroy(Form $form)
    {
        $this->authorize('delete', $form);
        $form->delete();
        return back()->with('success', 'Form deleted successfully!');
    }

    public function toggleStatus(Form $form)
    {
        $this->authorize('update', $form);
        $form->update(['is_active' => !$form->is_active]);
        return back()->with('success', 'Form status updated successfully!');
    }

    public function updateSettings(Request $request, Form $form)
    {
        $this->authorize('update', $form);

        $settings = [
            'send_email_to_respondent' => $request->has('send_email_to_respondent'),
            'send_email_to_owner' => $request->has('send_email_to_owner'),
            'max_submissions' => $request->input('max_submissions') ? (int)$request->input('max_submissions') : null,
            'submission_message' => $request->input('submission_message'),
            'require_email' => $request->has('require_email'),
            'collect_ip' => $request->has('collect_ip'),
        ];

        $form->update(['settings' => $settings]);

        return back()->with('success', 'Form settings updated successfully!');
    }

    public function getCollaborators(Form $form)
    {
        $this->authorize('view', $form);
        
        $collaborators = $form->collaborators()->with('user:id,name,email')->get();
        
        return response()->json([
            'collaborators' => $collaborators
        ]);
    }

    public function addCollaborator(Request $request, Form $form)
    {
        $this->authorize('update', $form);
        
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|in:editor,viewer'
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return response()->json(['message' => 'User not found with this email address'], 404);
        }
        
        if ($user->id === $form->user_id) {
            return response()->json(['message' => 'Cannot add form owner as collaborator'], 400);
        }
        
        if ($form->collaborators()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'User is already a collaborator'], 400);
        }
        
        $form->collaborators()->create([
            'user_id' => $user->id,
            'role' => $request->role
        ]);
        
        return response()->json(['message' => 'Collaborator added successfully']);
    }

    public function removeCollaborator(Form $form, FormCollaborator $collaborator)
    {
        $this->authorize('update', $form);
        
        if ($collaborator->form_id !== $form->id) {
            return response()->json(['message' => 'Invalid collaborator'], 400);
        }
        
        $collaborator->delete();
        
        return response()->json(['message' => 'Collaborator removed successfully']);
    }

    public function exportResponses(Form $form)
    {
        $this->authorize('view', $form);

        $responses = $form->responses()->orderBy('created_at', 'desc')->get();
        $filename  = Str::slug($form->title) . '-responses-' . now()->format('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($form, $responses) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Responses');

            $headerFill = [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '10B981'],
                ],
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'border' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
            ];

            $headers = ['#', 'Submitted At', 'IP Address'];
            foreach ($form->fields as $field) {
                $headers[] = $field['label'] ?? ucfirst($field['type']);
            }

            $sheet->fromArray($headers, null, 'A1');
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));
            $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray($headerFill);
            $sheet->getRowDimension(1)->setRowHeight(30);
            $sheet->freezePane('A2');

            $dataStyle = [
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP, 'wrapText' => true],
                'border' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']]],
            ];

            $row = 2;
            foreach ($responses as $index => $response) {
                $rowData = [
                    $index + 1,
                    $response->created_at->format('Y-m-d H:i:s'),
                    $response->ip_address ?? 'N/A',
                ];

                foreach ($form->fields as $field) {
                    $value = $response->responses[$field['id']] ?? '';
                    $rowData[] = is_array($value) ? implode(', ', $value) : (string) $value;
                }

                $sheet->fromArray($rowData, null, 'A' . $row);
                $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->applyFromArray($dataStyle);

                if ($row % 2 === 0) {
                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)
                        ->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F9FAFB');
                }

                $sheet->getRowDimension($row)->setRowHeight(-1);
                $row++;
            }

            $sheet->getColumnDimension('A')->setWidth(8);
            $sheet->getColumnDimension('B')->setWidth(20);
            $sheet->getColumnDimension('C')->setWidth(15);
            for ($i = 4; $i <= count($headers); $i++) {
                $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
                $sheet->getColumnDimension($col)->setWidth(30);
            }

            $summary = $spreadsheet->createSheet();
            $summary->setTitle('Summary');

            $summaryStyle = [
                'font' => ['bold' => true, 'size' => 11],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT],
            ];

            $summary->setCellValue('A1', 'Form Title');
            $summary->setCellValue('B1', $form->title);
            $summary->setCellValue('A2', 'Total Responses');
            $summary->setCellValue('B2', $responses->count());
            $summary->setCellValue('A3', 'Total Questions');
            $summary->setCellValue('B3', count($form->fields));
            $summary->setCellValue('A4', 'Exported At');
            $summary->setCellValue('B4', now()->format('Y-m-d H:i:s'));
            $summary->setCellValue('A5', 'Form URL');
            $summary->setCellValue('B5', url('/f/' . $form->slug));

            $summary->getStyle('A1:A5')->applyFromArray($summaryStyle);
            $summary->getColumnDimension('A')->setWidth(20);
            $summary->getColumnDimension('B')->setWidth(50);

            $spreadsheet->setActiveSheetIndex(0);

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
