@extends('layouts.app')
@section('title', 'Create Form - IntegrityScan')
@section('content')

<style>
    * { font-family: 'Google Sans', 'Roboto', sans-serif; }
    
    .google-forms-container {
        max-width: 770px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .form-header-card {
        background: white;
        border-radius: 8px;
        border-top: 10px solid #10b981;
        padding: 24px;
        margin-bottom: 12px;
        box-shadow: 0 1px 2px 0 rgba(60,64,67,.3), 0 1px 3px 1px rgba(60,64,67,.15);
    }
    
    .form-title-input {
        font-size: 32px;
        font-weight: 400;
        border: none;
        border-bottom: 1px solid transparent;
        width: 100%;
        padding: 8px 0;
        outline: none;
        font-family: 'Google Sans', sans-serif;
        color: #202124;
    }
    
    .form-title-input:focus {
        border-bottom: 2px solid #10b981;
    }
    
    .form-description-input {
        font-size: 14px;
        border: none;
        border-bottom: 1px solid transparent;
        width: 100%;
        padding: 8px 0;
        outline: none;
        margin-top: 12px;
        color: #5f6368;
        resize: none;
    }
    
    .form-description-input:focus {
        border-bottom: 2px solid #10b981;
    }
    
    .question-card {
        background: white;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 12px;
        box-shadow: 0 1px 2px 0 rgba(60,64,67,.3), 0 1px 3px 1px rgba(60,64,67,.15);
        border-left: 6px solid transparent;
        transition: all 0.2s;
    }
    
    .question-card:hover {
        box-shadow: 0 1px 3px 0 rgba(60,64,67,.3), 0 4px 8px 3px rgba(60,64,67,.15);
    }
    
    .question-card.focused {
        border-left-color: #10b981;
    }
    
    .question-input {
        font-size: 16px;
        font-weight: 400;
        border: none;
        border-bottom: 1px solid #dadce0;
        width: 100%;
        padding: 8px 0;
        outline: none;
        color: #202124;
    }
    
    .question-input:focus {
        border-bottom: 2px solid #10b981;
    }
    
    .field-type-selector {
        padding: 8px 12px;
        border: 1px solid #dadce0;
        border-radius: 4px;
        background: white;
        font-size: 14px;
        color: #5f6368;
        cursor: pointer;
        outline: none;
    }
    
    .field-type-selector:focus {
        border-color: #10b981;
    }
    
    .add-question-btn {
        position: fixed;
        right: 40px;
        top: 50%;
        transform: translateY(-50%);
        background: white;
        border-radius: 8px;
        padding: 12px;
        box-shadow: 0 1px 2px 0 rgba(60,64,67,.3), 0 2px 6px 2px rgba(60,64,67,.15);
        display: flex;
        flex-direction: column;
        gap: 12px;
        z-index: 100;
    }
    
    .add-btn {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: none;
        background: white;
        color: #5f6368;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        box-shadow: 0 1px 2px 0 rgba(60,64,67,.3);
    }
    
    .add-btn:hover {
        background: #f1f3f4;
        box-shadow: 0 1px 3px 0 rgba(60,64,67,.3), 0 4px 8px 3px rgba(60,64,67,.15);
    }
    
    .add-btn.primary {
        background: #10b981;
        color: white;
    }
    
    .add-btn.primary:hover {
        background: #059669;
    }
    
    .question-toolbar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 16px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #dadce0;
    }
    
    .icon-btn {
        background: none;
        border: none;
        color: #5f6368;
        font-size: 18px;
        cursor: pointer;
        padding: 8px;
        border-radius: 50%;
        transition: all 0.2s;
    }
    
    .icon-btn:hover {
        background: #f1f3f4;
    }
    
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 36px;
        height: 14px;
    }
    
    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    
    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #dadce0;
        transition: .4s;
        border-radius: 34px;
    }
    
    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: -2px;
        bottom: -3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }
    
    input:checked + .toggle-slider {
        background-color: #c8e6c9;
    }
    
    input:checked + .toggle-slider:before {
        transform: translateX(20px);
        background-color: #10b981;
    }
    
    .submit-btn {
        background: #10b981;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.25px;
        box-shadow: 0 1px 2px 0 rgba(60,64,67,.3), 0 1px 3px 1px rgba(60,64,67,.15);
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .submit-btn:hover:not(:disabled) {
        background: #059669;
        box-shadow: 0 1px 3px 0 rgba(60,64,67,.3), 0 4px 8px 3px rgba(60,64,67,.15);
    }
    
    .submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    .option-input {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 8px 0;
    }
    
    .option-input input {
        flex: 1;
        border: none;
        border-bottom: 1px solid #dadce0;
        padding: 8px 0;
        font-size: 14px;
        outline: none;
    }
    
    .option-input input:focus {
        border-bottom: 2px solid #10b981;
    }
    
    .field-preview {
        margin-top: 16px;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 4px;
    }
    
    .preview-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #dadce0;
        border-radius: 4px;
        font-size: 14px;
        outline: none;
    }
    
    .preview-input:focus {
        border-color: #10b981;
    }
    
    @media (max-width: 768px) {
        .add-question-btn {
            right: 20px;
        }
    }
</style>

<div class="google-forms-container">
    <!-- Form Header -->
    <div class="form-header-card">
        <input type="text" id="formTitle" class="form-title-input" placeholder="Untitled form" value="Untitled form">
        <textarea id="formDescription" class="form-description-input" placeholder="Form description" rows="2"></textarea>
    </div>

    <!-- Questions Container -->
    <div id="questionsContainer"></div>

    <!-- Submit Button -->
    <div style="text-align: center; margin-top: 24px;">
        <button class="submit-btn" onclick="saveForm()">
            <i class="fas fa-save"></i>Create Form
        </button>
    </div>
</div>

<!-- Floating Add Button -->
<div class="add-question-btn">
    <button class="add-btn primary" onclick="addQuestion()" title="Add question">
        <i class="fas fa-plus"></i>
    </button>
    <button class="add-btn" onclick="addQuestion('text')" title="Short answer">
        <i class="fas fa-font"></i>
    </button>
    <button class="add-btn" onclick="addQuestion('textarea')" title="Paragraph">
        <i class="fas fa-align-left"></i>
    </button>
    <button class="add-btn" onclick="addQuestion('radio')" title="Multiple choice">
        <i class="fas fa-dot-circle"></i>
    </button>
    <button class="add-btn" onclick="addQuestion('checkbox')" title="Checkboxes">
        <i class="fas fa-check-square"></i>
    </button>
    <button class="add-btn" onclick="addQuestion('select')" title="Dropdown">
        <i class="fas fa-caret-square-down"></i>
    </button>
</div>

<script>
let questions = @json($templateData['fields'] ?? []);
let questionCounter = {{ count($templateData['fields'] ?? []) }};

// Set form title and description if template provided
@if(isset($templateData))
document.getElementById('formTitle').value = '{{ $templateData['title'] }}';
document.getElementById('formDescription').value = '{{ $templateData['description'] }}';
@endif

function addQuestion(type = 'text') {
    const question = {
        id: ++questionCounter,
        type: type,
        label: '',
        placeholder: '',
        required: false,
        options: ['Option 1']
    };
    
    questions.push(question);
    renderQuestions();
    
    setTimeout(() => {
        const newCard = document.querySelector(`[data-question-id="${question.id}"]`);
        if (newCard) {
            newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            newCard.querySelector('.question-input').focus();
        }
    }, 100);
}

function renderQuestions() {
    const container = document.getElementById('questionsContainer');
    container.innerHTML = '';
    
    questions.forEach((question, index) => {
        const card = document.createElement('div');
        card.className = 'question-card';
        card.setAttribute('data-question-id', question.id);
        
        card.innerHTML = `
            <div style="display: flex; gap: 16px; align-items: start;">
                <input type="text" 
                       class="question-input" 
                       placeholder="Question" 
                       value="${question.label}"
                       onchange="updateQuestion(${question.id}, 'label', this.value)"
                       onfocus="this.closest('.question-card').classList.add('focused')"
                       onblur="this.closest('.question-card').classList.remove('focused')"
                       style="flex: 1;">
                <select class="field-type-selector" onchange="changeQuestionType(${question.id}, this.value)">
                    <option value="text" ${question.type === 'text' ? 'selected' : ''}>Short answer</option>
                    <option value="textarea" ${question.type === 'textarea' ? 'selected' : ''}>Paragraph</option>
                    <option value="radio" ${question.type === 'radio' ? 'selected' : ''}>Multiple choice</option>
                    <option value="checkbox" ${question.type === 'checkbox' ? 'selected' : ''}>Checkboxes</option>
                    <option value="select" ${question.type === 'select' ? 'selected' : ''}>Dropdown</option>
                    <option value="email" ${question.type === 'email' ? 'selected' : ''}>Email</option>
                    <option value="number" ${question.type === 'number' ? 'selected' : ''}>Number</option>
                    <option value="tel" ${question.type === 'tel' ? 'selected' : ''}>Phone</option>
                    <option value="date" ${question.type === 'date' ? 'selected' : ''}>Date</option>
                    <option value="file" ${question.type === 'file' ? 'selected' : ''}>File upload</option>
                </select>
            </div>
            
            ${renderQuestionOptions(question)}
            
            <div class="question-toolbar">
                <button class="icon-btn" onclick="duplicateQuestion(${question.id})" title="Duplicate">
                    <i class="far fa-copy"></i>
                </button>
                <button class="icon-btn" onclick="deleteQuestion(${question.id})" title="Delete">
                    <i class="far fa-trash-alt"></i>
                </button>
                <div style="border-left: 1px solid #dadce0; height: 24px;"></div>
                <span style="font-size: 14px; color: #5f6368;">Required</span>
                <label class="toggle-switch">
                    <input type="checkbox" ${question.required ? 'checked' : ''} onchange="updateQuestion(${question.id}, 'required', this.checked)">
                    <span class="toggle-slider"></span>
                </label>
            </div>
        `;
        
        container.appendChild(card);
    });
}

function renderQuestionOptions(question) {
    if (['radio', 'checkbox', 'select'].includes(question.type)) {
        let html = '<div style="margin-top: 16px;">';
        question.options.forEach((option, index) => {
            const icon = question.type === 'radio' ? 'fa-circle' : question.type === 'checkbox' ? 'fa-square' : 'fa-caret-right';
            html += `
                <div class="option-input">
                    <i class="far ${icon}" style="color: #5f6368;"></i>
                    <input type="text" 
                           value="${option}" 
                           placeholder="Option ${index + 1}"
                           onchange="updateOption(${question.id}, ${index}, this.value)">
                    ${question.options.length > 1 ? `<button class="icon-btn" onclick="removeOption(${question.id}, ${index})"><i class="fas fa-times"></i></button>` : ''}
                </div>
            `;
        });
        html += `
            <div class="option-input">
                <i class="far ${question.type === 'radio' ? 'fa-circle' : question.type === 'checkbox' ? 'fa-square' : 'fa-caret-right'}" style="color: #5f6368;"></i>
                <input type="text" placeholder="Add option" onfocus="addOption(${question.id}, this)" style="color: #5f6368;">
            </div>
        </div>`;
        return html;
    }
    
    return `
        <div class="field-preview">
            ${renderPreview(question)}
        </div>
    `;
}

function renderPreview(question) {
    switch(question.type) {
        case 'textarea':
            return '<textarea class="preview-input" rows="3" placeholder="Long answer text" disabled></textarea>';
        case 'email':
            return '<input type="email" class="preview-input" placeholder="Email address" disabled>';
        case 'number':
            return '<input type="number" class="preview-input" placeholder="Number" disabled>';
        case 'tel':
            return '<input type="tel" class="preview-input" placeholder="Phone number" disabled>';
        case 'date':
            return '<input type="date" class="preview-input" disabled>';
        case 'file':
            return '<div style="padding: 20px; border: 2px dashed #dadce0; border-radius: 4px; text-align: center; color: #5f6368;"><i class="fas fa-cloud-upload-alt" style="font-size: 24px; margin-bottom: 8px;"></i><br>Add file</div>';
        default:
            return '<input type="text" class="preview-input" placeholder="Short answer text" disabled>';
    }
}

function updateQuestion(id, field, value) {
    const question = questions.find(q => q.id === id);
    if (question) {
        question[field] = value;
    }
}

function changeQuestionType(id, type) {
    const question = questions.find(q => q.id === id);
    if (question) {
        question.type = type;
        if (['radio', 'checkbox', 'select'].includes(type) && question.options.length === 0) {
            question.options = ['Option 1'];
        }
        renderQuestions();
    }
}

function updateOption(questionId, optionIndex, value) {
    const question = questions.find(q => q.id === questionId);
    if (question) {
        question.options[optionIndex] = value;
    }
}

function addOption(questionId, input) {
    const question = questions.find(q => q.id === questionId);
    if (question) {
        question.options.push('');
        renderQuestions();
    }
}

function removeOption(questionId, optionIndex) {
    const question = questions.find(q => q.id === questionId);
    if (question && question.options.length > 1) {
        question.options.splice(optionIndex, 1);
        renderQuestions();
    }
}

function duplicateQuestion(id) {
    const question = questions.find(q => q.id === id);
    if (question) {
        const newQuestion = {
            ...question,
            id: ++questionCounter,
            options: [...question.options]
        };
        const index = questions.findIndex(q => q.id === id);
        questions.splice(index + 1, 0, newQuestion);
        renderQuestions();
    }
}

function deleteQuestion(id) {
    if (confirm('Delete this question?')) {
        questions = questions.filter(q => q.id !== id);
        renderQuestions();
    }
}

async function saveForm() {
    const title = document.getElementById('formTitle').value.trim();
    if (!title) {
        alert('Please enter a form title');
        return;
    }
    
    if (questions.length === 0) {
        alert('Please add at least one question');
        return;
    }
    
    const submitBtn = document.querySelector('.submit-btn');
    const originalHTML = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Creating Form...';
    
    const formData = {
        title: title,
        description: document.getElementById('formDescription').value,
        fields: JSON.stringify(questions),
        allow_multiple_submissions: true,
        settings: JSON.stringify({})
    };
    
    try {
        const response = await fetch('{{ route("forms.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        if (result.success) {
            submitBtn.innerHTML = '<i class="fas fa-check"></i>Form Created!';
            setTimeout(() => {
                window.location.href = '{{ route("forms.index") }}';
            }, 1000);
        } else {
            alert(result.message || 'Error creating form');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
        }
    } catch (error) {
        alert('Error creating form. Please try again.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
    }
}

// Add first question on load
@if(!isset($templateData))
addQuestion();
@else
renderQuestions();
@endif
</script>

@endsection
