# Form Settings - Complete System Flow

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                    FORM SETTINGS SYSTEM                         │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌──────────────────┐         ┌──────────────────┐             │
│  │  Form Settings   │         │  Email Service   │             │
│  │  (UI Modal)      │────────▶│  (Mail Config)   │             │
│  └──────────────────┘         └──────────────────┘             │
│           │                            │                        │
│           ▼                            ▼                        │
│  ┌──────────────────┐         ┌──────────────────┐             │
│  │  Settings JSON   │         │  Email Templates │             │
│  │  (Database)      │         │  (Blade Files)   │             │
│  └──────────────────┘         └──────────────────┘             │
│           │                            │                        │
│           └────────────┬───────────────┘                        │
│                        ▼                                        │
│           ┌──────────────────────────┐                         │
│           │  Form Submission Handler │                         │
│           │  (Controller)            │                         │
│           └──────────────────────────┘                         │
│                        │                                        │
│        ┌───────────────┼───────────────┐                       │
│        ▼               ▼               ▼                       │
│   ┌─────────┐    ┌─────────┐    ┌─────────┐                  │
│   │ Validate │    │ Store   │    │ Send    │                  │
│   │ Settings │    │ Response│    │ Emails  │                  │
│   └─────────┘    └─────────┘    └─────────┘                  │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## 1. Settings Configuration Flow

### Step 1: User Opens Settings Modal

```
User clicks "Settings" button on form
    ↓
JavaScript: openSettings(formId, settings)
    ├─ Fetch current settings from form object
    ├─ Populate modal form fields
    └─ Show modal
    ↓
User sees current settings:
    ├─ ☑ Send confirmation email to respondent
    ├─ ☑ Notify me when someone submits
    ├─ Max submissions: 5
    ├─ Thank you message: "Thank you!"
    ├─ ☑ Require respondent email address
    └─ ☑ Collect IP addresses
```

### Step 2: User Updates Settings

```
User modifies settings:
    ├─ Checks/unchecks checkboxes
    ├─ Changes max submissions
    ├─ Updates thank you message
    └─ Clicks "Save Settings"
    ↓
Form submits to: PUT /forms/{formId}/settings
    ↓
FormBuilderController::updateSettings()
    ├─ Authorize user (must own form)
    ├─ Build settings array:
    │   ├─ send_email_to_respondent: boolean
    │   ├─ send_email_to_owner: boolean
    │   ├─ max_submissions: integer or null
    │   ├─ submission_message: string
    │   ├─ require_email: boolean
    │   └─ collect_ip: boolean
    ├─ Update form.settings (JSON)
    └─ Return success message
    ↓
Modal closes
Settings saved ✅
```

---

## 2. Form Submission Flow

### Step 1: User Submits Form

```
User fills form fields
    ↓
User clicks "Submit"
    ↓
Form data sent to: POST /f/{slug}
    ↓
FormBuilderController::submit()
```

### Step 2: Validation

```
Validate form data:
    ├─ Check required fields
    ├─ Validate email format (if email field)
    ├─ Validate file uploads
    └─ Validate respondent email (if require_email enabled)
    ↓
If validation fails:
    ✗ Return error message
    ✗ User stays on form
    ↓
If validation passes:
    ✓ Continue to next step
```

### Step 3: Check Submission Limit

```
Get form settings
    ↓
Check if max_submissions is set:
    ├─ If null or 0: ✓ No limit (continue)
    ├─ If > 0:
    │   ├─ Get user's IP address
    │   ├─ Count previous submissions from this IP
    │   ├─ If count >= max_submissions:
    │   │   ✗ Reject: "Maximum submissions reached"
    │   └─ If count < max_submissions:
    │       ✓ Continue
    └─ Continue to next step
```

### Step 4: Capture Respondent Email

```
Initialize: $respondentEmail = null
    ↓
Loop through form fields:
    ├─ If field type is 'email' and has value:
    │   └─ Set $respondentEmail = field value
    └─ Continue
    ↓
If require_email is enabled:
    ├─ Check if respondent_email field exists
    └─ Set $respondentEmail = respondent_email value
    ↓
Result: $respondentEmail = "user@example.com" or null
```

### Step 5: Store Response

```
Create FormResponse record:
    ├─ form_id: form ID
    ├─ responses: submitted data (JSON)
    ├─ ip_address: user IP (if collect_ip enabled, else null)
    ├─ user_agent: browser info
    └─ respondent_email: captured email
    ↓
Response stored in database ✅
```

### Step 6: Send Emails

```
Check: send_email_to_respondent?
    ├─ If true AND respondentEmail exists:
    │   ├─ Send FormResponseConfirmation email
    │   ├─ To: respondentEmail
    │   ├─ Contains: submission data + thank you
    │   └─ Log any errors
    └─ Continue
    ↓
Check: send_email_to_owner?
    ├─ If true:
    │   ├─ Send FormResponseNotification email
    │   ├─ To: form owner email
    │   ├─ Contains: submission data + respondent email
    │   └─ Log any errors
    └─ Continue
    ↓
Emails sent ✅
```

### Step 7: Display Success Message

```
Get custom message:
    ├─ If submission_message is set:
    │   └─ Use custom message
    └─ Else:
        └─ Use default: "Form submitted successfully!"
    ↓
Return success response with message
    ↓
User sees: "Thank you for your feedback!"
```

---

## 3. Email Sending Flow

### Email 1: Confirmation to Respondent

```
Trigger: send_email_to_respondent = true AND respondentEmail exists
    ↓
Mail::to($respondentEmail)->send(
    new FormResponseConfirmation($form, $responses)
)
    ↓
Email Template: app/Mail/FormResponseConfirmation.php
    ├─ Subject: "We received your submission"
    ├─ Body:
    │   ├─ Greeting
    │   ├─ Confirmation message
    │   ├─ Copy of submitted data
    │   ├─ Thank you message
    │   └─ Footer
    └─ Send via configured mail service
    ↓
Email delivered ✅
```

### Email 2: Notification to Owner

```
Trigger: send_email_to_owner = true
    ↓
Mail::to($form->user->email)->send(
    new FormResponseNotification($form, $responses, $respondentEmail)
)
    ↓
Email Template: app/Mail/FormResponseNotification.php
    ├─ Subject: "New form submission"
    ├─ Body:
    │   ├─ Greeting
    │   ├─ Notification message
    │   ├─ Respondent email (if available)
    │   ├─ Submitted data
    │   ├─ Link to view all responses
    │   └─ Footer
    └─ Send via configured mail service
    ↓
Email delivered ✅
```

---

## 4. Data Storage Flow

### Settings Storage

```
Form Settings (JSON in database):
{
  "send_email_to_respondent": true,
  "send_email_to_owner": true,
  "max_submissions": 5,
  "submission_message": "Thank you!",
  "require_email": true,
  "collect_ip": true
}
    ↓
Stored in: forms.settings (JSON column)
    ↓
Retrieved when:
    ├─ Form is displayed
    ├─ Form is submitted
    ├─ Settings modal is opened
    └─ Responses are viewed
```

### Response Storage

```
Form Response (JSON in database):
{
  "form_id": "uuid",
  "responses": {
    "1": "John Doe",
    "2": "john@example.com",
    "3": "Great product!"
  },
  "ip_address": "192.168.1.1",
  "user_agent": "Mozilla/5.0...",
  "respondent_email": "john@example.com",
  "created_at": "2024-01-15 10:30:00",
  "updated_at": "2024-01-15 10:30:00"
}
    ↓
Stored in: form_responses table
    ↓
Used for:
    ├─ Displaying responses
    ├─ Analytics
    ├─ Checking submission limits
    └─ Exporting data
```

---

## 5. Complete Request/Response Cycle

### Scenario: User Submits Form with All Settings Enabled

```
┌─────────────────────────────────────────────────────────────┐
│ USER SUBMITS FORM                                           │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ REQUEST: POST /f/contact-form-abc123                        │
│ Data:                                                       │
│   - field_1: "John Doe"                                     │
│   - field_2: "john@example.com"                             │
│   - field_3: "I have a question"                            │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ CONTROLLER: FormBuilderController::submit()                 │
│ 1. Find form by slug                                        │
│ 2. Get settings from form.settings                          │
│ 3. Validate form data                                       │
│ 4. Check submission limit (IP-based)                        │
│ 5. Capture respondent email                                 │
│ 6. Create FormResponse record                               │
│ 7. Send emails (if enabled)                                 │
│ 8. Return success message                                   │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ DATABASE OPERATIONS                                         │
│ 1. INSERT into form_responses:                              │
│    - form_id: uuid                                          │
│    - responses: {"1":"John","2":"john@...","3":"..."}       │
│    - ip_address: "192.168.1.1"                              │
│    - respondent_email: "john@example.com"                   │
│ 2. SELECT from forms WHERE id = uuid (get settings)         │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ EMAIL OPERATIONS                                            │
│ 1. Send to john@example.com:                                │
│    - Template: FormResponseConfirmation                     │
│    - Subject: "We received your submission"                 │
│    - Body: Confirmation + data copy                         │
│ 2. Send to form_owner@example.com:                          │
│    - Template: FormResponseNotification                     │
│    - Subject: "New form submission"                         │
│    - Body: Notification + data + respondent email           │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ RESPONSE: 200 OK                                            │
│ Message: "Thank you for your feedback!"                     │
│ (Custom message from settings)                              │
└─────────────────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────────────────┐
│ USER SEES                                                   │
│ ✅ Success message                                          │
│ 📧 Confirmation email in inbox                              │
│ 📧 Form owner receives notification                         │
└─────────────────────────────────────────────────────────────┘
```

---

## 6. Error Handling Flow

```
Error occurs during submission:
    ├─ Validation error:
    │   └─ Return to form with error message
    ├─ Submission limit exceeded:
    │   └─ Return error: "Maximum submissions reached"
    ├─ Email sending fails:
    │   ├─ Log error
    │   ├─ Continue (don't block submission)
    │   └─ User still sees success
    └─ Database error:
        └─ Return 500 error
```

---

## 7. Settings Modification Flow

```
User opens Settings Modal
    ↓
JavaScript loads current settings from form object
    ↓
Modal displays with current values:
    ├─ Checkboxes checked/unchecked
    ├─ Number field populated
    └─ Text field populated
    ↓
User modifies settings
    ↓
User clicks "Save Settings"
    ↓
Form submits to: PUT /forms/{formId}/settings
    ↓
Controller validates authorization
    ↓
Controller builds settings array from request
    ↓
Controller updates form.settings (JSON)
    ↓
Database updated
    ↓
Success message shown
    ↓
Modal closes
    ↓
Settings take effect immediately for next submission
```

---

## 8. Key Files & Their Roles

| File | Role | Responsibility |
|------|------|-----------------|
| `FormBuilderController.php` | Controller | Handle form submission, validate, send emails |
| `FormResponseConfirmation.php` | Email Template | Email to respondent |
| `FormResponseNotification.php` | Email Template | Email to form owner |
| `forms/index.blade.php` | View | Settings modal UI |
| `Form.php` | Model | Store form data including settings |
| `FormResponse.php` | Model | Store submission responses |
| `config/mail.php` | Config | Email service configuration |
| `.env` | Config | Mail credentials |

---

## 9. Configuration Requirements

### For Email to Work

```
.env file must have:
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="IntegrityScan"
```

### For IP Collection to Work

```
collect_ip setting must be enabled
    ↓
request()->ip() must return valid IP
    ↓
IP stored in form_responses.ip_address
```

### For Submission Limits to Work

```
max_submissions setting must be > 0
    ↓
collect_ip must be enabled (to track by IP)
    ↓
System counts previous submissions from same IP
```

---

## Summary

The form settings system is a complete solution for:
✅ Email notifications (respondent + owner)
✅ Submission limits (spam prevention)
✅ Data collection (IP addresses)
✅ User experience (custom messages)
✅ Email requirement (lead capture)

All settings are stored as JSON and applied during form submission.
