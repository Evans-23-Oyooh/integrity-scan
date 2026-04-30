# Form Settings - Quick Reference Guide

## Email Settings Overview

The form settings system handles how emails are sent and how respondent data is collected.

---

## Settings Explained

### 1. **Send Confirmation Email to Respondent** ✉️

**What it does:**
- Sends an email to the respondent after they submit the form
- Email contains a copy of their submission

**When to use:**
- ✅ When you want respondents to have a record of their submission
- ✅ For important forms (applications, registrations)
- ✅ For customer feedback

**When NOT to use:**
- ❌ For quick surveys
- ❌ When you don't need confirmation

**Requirements:**
- Respondent must provide an email address
- Email service must be configured

---

### 2. **Notify Me When Someone Submits** 🔔

**What it does:**
- Sends an email to the form owner for each new submission
- Email contains the respondent's data

**When to use:**
- ✅ When you want real-time notifications
- ✅ For important forms
- ✅ For lead generation forms

**When NOT to use:**
- ❌ For high-volume forms (you'll get too many emails)
- ❌ When you prefer to check responses manually

**Requirements:**
- Form owner's email must be configured
- Email service must be configured

---

### 3. **Maximum Submissions Per User** 🚫

**What it does:**
- Limits how many times the same person can submit the form
- Limit is based on IP address

**When to use:**
- ✅ To prevent spam/abuse
- ✅ For surveys (one response per person)
- ✅ For contests (one entry per person)

**When NOT to use:**
- ❌ For open feedback forms
- ❌ When you want unlimited responses

**How it works:**
```
User submits form
    ↓
System checks their IP address
    ↓
If they've already submitted X times:
    ✗ Reject submission
Else:
    ✓ Accept submission
```

**Important:**
- Limit is per IP address, not per user
- Form owner can always submit (bypass limit)
- Leave empty for unlimited submissions

---

### 4. **Custom Thank You Message** 💬

**What it does:**
- Shows a custom message after successful submission
- Replaces the default "Form submitted successfully!" message

**When to use:**
- ✅ Always (to personalize the experience)
- ✅ To provide next steps
- ✅ To thank respondents

**Example messages:**
- "Thank you for your feedback!"
- "We'll review your application and get back to you within 24 hours"
- "Your response has been recorded. Check your email for confirmation."

**Default message:**
"Form submitted successfully! Thank you for your response."

---

### 5. **Require Respondent Email Address** 📧

**What it does:**
- Makes the email field required
- Respondents cannot submit without providing an email

**When to use:**
- ✅ When you need to contact respondents
- ✅ For applications or registrations
- ✅ When you want to send confirmation emails

**When NOT to use:**
- ❌ For anonymous surveys
- ❌ For quick feedback forms

**How it works:**
```
User tries to submit form
    ↓
If email field is empty:
    ✗ Show error: "Email is required"
Else:
    ✓ Accept submission
```

---

### 6. **Collect IP Addresses** 🔍

**What it does:**
- Stores the respondent's IP address with their submission
- Used for security and analytics

**When to use:**
- ✅ To detect spam/abuse
- ✅ To track submission sources
- ✅ To prevent duplicate submissions

**When NOT to use:**
- ❌ For anonymous surveys (privacy concern)
- ❌ When you don't need analytics

**Default:** Enabled (true)

**What you can do with IP data:**
- Identify spam submissions
- See geographic distribution of responses
- Detect multiple submissions from same person
- Analyze submission patterns

---

## Email Flow Diagram

### Scenario: All Settings Enabled

```
User fills form with email: john@example.com
    ↓
User clicks Submit
    ↓
System validates form
    ↓
System checks: Has john@example.com submitted before?
    ├─ If yes and limit reached: ✗ Reject
    └─ If no or limit not reached: ✓ Continue
    ↓
System saves submission with:
    ├─ Respondent email: john@example.com
    ├─ IP address: 192.168.1.1
    └─ Submission data
    ↓
System sends email to john@example.com
    └─ "Thank you for your submission!"
    ↓
System sends email to form owner
    └─ "New submission from john@example.com"
    ↓
User sees custom message
    └─ "Thank you for your feedback!"
```

---

## Common Configurations

### Configuration 1: Lead Generation Form
```
✅ Send confirmation email to respondent
✅ Notify me when someone submits
❌ Maximum submissions: (unlimited)
✅ Require respondent email address
✅ Collect IP addresses
```

### Configuration 2: Survey Form
```
❌ Send confirmation email to respondent
❌ Notify me when someone submits
✅ Maximum submissions: 1
❌ Require respondent email address
✅ Collect IP addresses
```

### Configuration 3: Feedback Form
```
❌ Send confirmation email to respondent
✅ Notify me when someone submits
❌ Maximum submissions: (unlimited)
❌ Require respondent email address
❌ Collect IP addresses
```

### Configuration 4: Application Form
```
✅ Send confirmation email to respondent
✅ Notify me when someone submits
✅ Maximum submissions: 1
✅ Require respondent email address
✅ Collect IP addresses
```

---

## Troubleshooting

### Problem: Emails Not Sending

**Check:**
1. Is email service configured? (Check `.env` MAIL_* settings)
2. Is the setting enabled in form settings?
3. Does respondent have a valid email address?

**Solution:**
- Configure mail service in `.env`
- Enable the email setting
- Ensure email field is in the form

### Problem: Respondent Email Not Captured

**Check:**
1. Is there an email field in the form?
2. Is "Require respondent email address" enabled?

**Solution:**
- Add an email field to the form
- Enable "Require respondent email address" setting

### Problem: Submission Limit Not Working

**Check:**
1. Is "Collect IP addresses" enabled?
2. Is the limit set correctly?

**Solution:**
- Enable "Collect IP addresses"
- Set the maximum submissions number

### Problem: Settings Not Saving

**Check:**
1. Are you the form owner?
2. Is there a JavaScript error?

**Solution:**
- Verify you own the form
- Check browser console for errors
- Try refreshing the page

---

## Best Practices

### Email Settings
✅ Always enable confirmation email for important forms
✅ Use custom thank you messages
✅ Set reasonable submission limits
✅ Require email for lead generation

### Data Collection
✅ Collect IP addresses for security
✅ Be transparent about data collection
✅ Comply with privacy regulations (GDPR, etc.)

### User Experience
✅ Use friendly thank you messages
✅ Provide next steps in confirmation email
✅ Set realistic submission limits
✅ Make email optional for surveys

---

## Database Storage

Settings are stored as JSON in the `forms.settings` column:

```json
{
  "send_email_to_respondent": true,
  "send_email_to_owner": true,
  "max_submissions": 5,
  "submission_message": "Thank you for your feedback!",
  "require_email": true,
  "collect_ip": true
}
```

---

## API Reference

### Get Form Settings
```php
$form = Form::find($formId);
$settings = $form->settings;
```

### Update Form Settings
```php
$form->update([
    'settings' => [
        'send_email_to_respondent' => true,
        'send_email_to_owner' => true,
        'max_submissions' => 5,
        'submission_message' => 'Thank you!',
        'require_email' => true,
        'collect_ip' => true,
    ]
]);
```

### Check Setting Value
```php
$sendEmail = $form->settings['send_email_to_respondent'] ?? false;
$maxSubmissions = $form->settings['max_submissions'] ?? null;
```

---

## Summary

| Setting | Purpose | Default |
|---------|---------|---------|
| Send confirmation email | Email to respondent | Disabled |
| Notify me when submits | Email to owner | Disabled |
| Max submissions | Limit per IP | Unlimited |
| Thank you message | Custom message | Default |
| Require email | Email required | Disabled |
| Collect IP | Store IP address | Enabled |

All settings are optional and can be configured per form.
