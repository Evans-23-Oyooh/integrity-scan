# Form Settings & Email Handling - System Analysis

## Overview
The form settings system handles email notifications, respondent data collection, and submission limits. Here's how it works:

---

## Form Settings Structure

### Settings Stored in Database
The form settings are stored as a JSON object in the `forms.settings` column:

```php
$settings = [
    'send_email_to_respondent' => true,      // Send confirmation email to respondent
    'send_email_to_owner' => true,           // Notify form owner of new submissions
    'max_submissions' => 5,                  // Limit submissions per IP (null = unlimited)
    'submission_message' => 'Thank you!',    // Custom message after submission
    'require_email' => true,                 // Force respondent to provide email
    'collect_ip' => true,                    // Store respondent IP address
];
```

---

## Email Address Handling

### 1. **Respondent Email Collection**

**How it works:**
```
User fills form
    ↓
System checks if 'require_email' is enabled
    ↓
If enabled: Email field is required in validation
If disabled: Email field is optional
    ↓
Email captured from:
    a) Email field in form (if exists)
    b) Explicit 'respondent_email' field (if require_email is true)
    ↓
Email stored in FormResponse.respondent_email
```

**Code Location:** `app/Http/Controllers/FormBuilderController.php` (Line 290-310)

```php
// Capture email from email fields
if ($field['type'] === 'email' && $value) {
    $respondentEmail = $value;
}

// Use explicit respondent email if provided
if ($request->has('respondent_email')) {
    $respondentEmail = $request->input('respondent_email');
}
```

### 2. **Email Validation**

**If 'Require respondent email address' is enabled:**
```php
if ($settings['require_email'] ?? false) {
    $validationRules['respondent_email'] = ['required', 'email'];
}
```

This ensures:
- ✅ Email field is required
- ✅ Email format is validated
- ✅ Invalid emails are rejected

---

## Email Notifications

### 1. **Send Confirmation Email to Respondent**

**Setting:** `send_email_to_respondent`

**When triggered:**
- User submits form
- Email address is captured
- Setting is enabled

**What happens:**
```php
if (($settings['send_email_to_respondent'] ?? false) && $respondentEmail) {
    try {
        \Mail::to($respondentEmail)->send(
            new \App\Mail\FormResponseConfirmation($form, $responses)
        );
    } catch (\Exception $e) {
        \Log::error('Failed to send respondent email: ' . $e->getMessage());
    }
}
```

**Email Template:** `app/Mail/FormResponseConfirmation.php`

**What respondent receives:**
- Confirmation that their submission was received
- Copy of their submitted data
- Thank you message

### 2. **Notify Form Owner of New Submissions**

**Setting:** `send_email_to_owner`

**When triggered:**
- User submits form
- Setting is enabled

**What happens:**
```php
if ($settings['send_email_to_owner'] ?? false) {
    try {
        \Mail::to($form->user->email)->send(
            new \App\Mail\FormResponseNotification($form, $responses, $respondentEmail)
        );
    } catch (\Exception $e) {
        \Log::error('Failed to send owner email: ' . $e->getMessage());
    }
}
```

**Email Template:** `app/Mail/FormResponseNotification.php`

**What form owner receives:**
- Notification of new form submission
- Respondent's data
- Respondent's email (if available)
- Link to view all responses

---

## Submission Limits

### Setting: `max_submissions`

**How it works:**
```
User submits form
    ↓
System gets user's IP address
    ↓
Check if IP has already submitted
    ↓
If count >= max_submissions:
    ✗ Reject submission with error message
Else:
    ✓ Accept submission
```

**Code Location:** `app/Http/Controllers/FormBuilderController.php` (Line 270-280)

```php
if (isset($settings['max_submissions']) && $settings['max_submissions'] > 0) {
    $ipAddress = $request->ip();
    $submissionCount = FormResponse::where('form_id', $form->id)
        ->where('ip_address', $ipAddress)
        ->count();
    
    if ($submissionCount >= $settings['max_submissions']) {
        return back()->with('error', 'You have reached the maximum number of submissions for this form.');
    }
}
```

**Important Notes:**
- Limits are per IP address, not per user
- Form owner can always submit (bypass limit)
- Leave empty for unlimited submissions

---

## IP Address Collection

### Setting: `collect_ip`

**How it works:**
```
User submits form
    ↓
If 'collect_ip' is enabled:
    ✓ Store IP address in FormResponse.ip_address
Else:
    ✓ Store NULL in FormResponse.ip_address
```

**Code Location:** `app/Http/Controllers/FormBuilderController.php` (Line 320)

```php
$formResponse = FormResponse::create([
    'form_id' => $form->id,
    'responses' => $responses,
    'ip_address' => ($settings['collect_ip'] ?? true) ? $request->ip() : null,
    'user_agent' => $request->userAgent(),
    'respondent_email' => $respondentEmail
]);
```

**Default:** Enabled (true)

**Uses:**
- Security: Detect spam/abuse
- Analytics: Track submission sources
- Fraud prevention: Identify duplicate submissions

---

## Custom Thank You Message

### Setting: `submission_message`

**How it works:**
```
User submits form
    ↓
Form is validated and saved
    ↓
Display custom message to user
```

**Code Location:** `app/Http/Controllers/FormBuilderController.php` (Line 340)

```php
$message = $settings['submission_message'] ?? 'Form submitted successfully! Thank you for your response.';
return back()->with('success', $message);
```

**Default:** "Form submitted successfully! Thank you for your response."

**Customization:** Users can set any message they want

---

## Settings Management UI

### Where Settings Are Configured

**File:** `resources/views/forms/index.blade.php`

**Modal:** Settings Modal (triggered by "Settings" button on each form)

**Form Fields:**
```html
<!-- Email to Respondent -->
<input type="checkbox" name="send_email_to_respondent">
Send confirmation email to respondent

<!-- Email to Owner -->
<input type="checkbox" name="send_email_to_owner">
Notify me when someone submits

<!-- Max Submissions -->
<input type="number" name="max_submissions" min="1" max="100">
Maximum submissions per user

<!-- Thank You Message -->
<input type="text" name="submission_message">
Custom thank you message

<!-- Require Email -->
<input type="checkbox" name="require_email">
Require respondent email address

<!-- Collect IP -->
<input type="checkbox" name="collect_ip">
Collect IP addresses
```

### How Settings Are Saved

**JavaScript Function:** `openSettings(formId, settings)`

```javascript
function openSettings(formId, settings) {
    // Populate form with current settings
    document.getElementById('send_email_to_respondent').checked = settings.send_email_to_respondent || false;
    document.getElementById('send_email_to_owner').checked = settings.send_email_to_owner || false;
    document.getElementById('max_submissions').value = settings.max_submissions || '';
    document.getElementById('submission_message').value = settings.submission_message || '';
    document.getElementById('require_email').checked = settings.require_email || false;
    document.getElementById('collect_ip').checked = settings.collect_ip || false;
    
    // Show modal
    modal.classList.add('show');
}
```

**Form Submission:** POST to `/forms/{formId}/settings`

**Controller Method:** `FormBuilderController::updateSettings()`

```php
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
```

---

## Data Flow Diagram

### Form Submission with Email Settings

```
User Submits Form
    ↓
[FormBuilderController::submit()]
    ├─ Validate form data
    ├─ Check submission limit (max_submissions)
    ├─ Validate required fields
    ├─ Capture respondent email
    ├─ Create FormResponse record
    │   ├─ Store responses
    │   ├─ Store IP (if collect_ip enabled)
    │   └─ Store respondent_email
    ├─ Send email to respondent (if send_email_to_respondent enabled)
    ├─ Send email to owner (if send_email_to_owner enabled)
    └─ Display thank you message (submission_message)
    ↓
User sees success message
```

---

## Email Templates

### 1. FormResponseConfirmation.php
**Sent to:** Respondent
**Contains:**
- Confirmation message
- Copy of submitted data
- Thank you message

### 2. FormResponseNotification.php
**Sent to:** Form owner
**Contains:**
- Notification of new submission
- Respondent's data
- Respondent's email
- Link to view responses

---

## Database Schema

### FormResponse Table
```sql
CREATE TABLE form_responses (
    id UUID PRIMARY KEY,
    form_id UUID NOT NULL,
    responses JSON,              -- Submitted form data
    ip_address VARCHAR(45),      -- IPv4 or IPv6 (NULL if not collected)
    user_agent TEXT,             -- Browser info
    respondent_email VARCHAR(255), -- Email address
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (form_id) REFERENCES forms(id)
);
```

### Forms Table (Settings)
```sql
CREATE TABLE forms (
    id UUID PRIMARY KEY,
    user_id BIGINT NOT NULL,
    title VARCHAR(255),
    description TEXT,
    fields JSON,
    settings JSON,               -- Email & submission settings
    slug VARCHAR(255),
    is_active BOOLEAN,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## Security Considerations

### Email Validation
✅ Email format validated before sending
✅ Invalid emails rejected
✅ Respondent email optional unless required

### IP Address Collection
✅ Optional (can be disabled)
✅ Used for submission limits
✅ Stored for analytics

### Submission Limits
✅ Per IP address (prevents spam)
✅ Form owner can bypass
✅ Configurable per form

### Email Sending
✅ Try-catch blocks prevent crashes
✅ Errors logged for debugging
✅ Graceful failure if email service down

---

## Potential Issues & Solutions

### Issue 1: Email Not Sending
**Cause:** Mail service not configured
**Solution:** Check `.env` MAIL_* settings

### Issue 2: Respondent Email Not Captured
**Cause:** No email field in form
**Solution:** Add email field or enable 'require_email'

### Issue 3: Submission Limit Not Working
**Cause:** IP address not being stored
**Solution:** Ensure 'collect_ip' is enabled

### Issue 4: Settings Not Saving
**Cause:** Authorization check failing
**Solution:** Verify user owns the form

---

## Configuration Files

**Mail Configuration:** `config/mail.php`
**Services Configuration:** `config/services.php`
**Environment Variables:** `.env`

---

## Summary

The form settings system provides:
✅ Email notifications to respondents and owners
✅ Submission limits per IP address
✅ Optional email requirement
✅ IP address collection for analytics
✅ Custom thank you messages
✅ Flexible configuration per form

All settings are stored as JSON in the database and can be updated via the settings modal.
