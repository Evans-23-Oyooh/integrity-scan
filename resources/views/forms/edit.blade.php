@extends('layouts.app')

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 32px 24px; border-radius: 8px; margin-bottom: 24px;">
        <h1 style="font-size: 28px; font-weight: 500; margin: 0 0 8px 0;">Edit Form</h1>
        <p style="font-size: 14px; opacity: 0.95; margin: 0;">{{ $form->title }}</p>
    </div>

    <div style="background: white; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <form id="formBuilder" method="POST" action="{{ route('forms.update', $form) }}">
            @csrf
            @method('PUT')

            <!-- Form Title -->
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #1f2937; margin-bottom: 8px;">
                    Form Title
                </label>
                <input 
                    type="text" 
                    name="title" 
                    value="{{ $form->title }}"
                    style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px;"
                    required
                >
            </div>

            <!-- Form Description -->
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #1f2937; margin-bottom: 8px;">
                    Description
                </label>
                <textarea 
                    name="description" 
                    style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px; min-height: 100px; resize: vertical;"
                >{{ $form->description }}</textarea>
            </div>

            <!-- Fields -->
            <div style="margin-bottom: 24px;">
                <h3 style="font-size: 16px; font-weight: 600; color: #1f2937; margin-bottom: 16px;">
                    <i class="fas fa-list"></i> Form Fields
                </h3>
                <div id="fieldsContainer" style="space-y: 12px;">
                    @foreach ($form->fields as $index => $field)
                        <div class="field-row" style="background: #f9fafb; padding: 16px; border-radius: 6px; margin-bottom: 12px; border: 1px solid #e5e7eb;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 12px; margin-bottom: 12px;">
                                <div>
                                    <label style="font-size: 12px; font-weight: 600; color: #6b7280; display: block; margin-bottom: 4px;">Label</label>
                                    <input type="text" class="field-label" value="{{ $field['label'] }}" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;">
                                </div>
                                <div>
                                    <label style="font-size: 12px; font-weight: 600; color: #6b7280; display: block; margin-bottom: 4px;">Type</label>
                                    <select class="field-type" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;">
                                        <option value="text" {{ $field['type'] === 'text' ? 'selected' : '' }}>Text</option>
                                        <option value="email" {{ $field['type'] === 'email' ? 'selected' : '' }}>Email</option>
                                        <option value="tel" {{ $field['type'] === 'tel' ? 'selected' : '' }}>Phone</option>
                                        <option value="number" {{ $field['type'] === 'number' ? 'selected' : '' }}>Number</option>
                                        <option value="date" {{ $field['type'] === 'date' ? 'selected' : '' }}>Date</option>
                                        <option value="textarea" {{ $field['type'] === 'textarea' ? 'selected' : '' }}>Textarea</option>
                                        <option value="select" {{ $field['type'] === 'select' ? 'selected' : '' }}>Select</option>
                                        <option value="checkbox" {{ $field['type'] === 'checkbox' ? 'selected' : '' }}>Checkbox</option>
                                        <option value="radio" {{ $field['type'] === 'radio' ? 'selected' : '' }}>Radio</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size: 12px; font-weight: 600; color: #6b7280; display: block; margin-bottom: 4px;">Required</label>
                                    <input type="checkbox" class="field-required" {{ $field['required'] ? 'checked' : '' }} style="width: 20px; height: 20px; cursor: pointer;">
                                </div>
                                <div style="display: flex; align-items: flex-end;">
                                    <button type="button" class="remove-field" style="background: #ef4444; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 13px;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="addField" style="background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; margin-top: 12px;">
                    <i class="fas fa-plus"></i> Add Field
                </button>
            </div>

            <!-- Hidden input for fields JSON -->
            <input type="hidden" name="fields" id="fieldsJson">

            <!-- Buttons -->
            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" style="background: #10b981; color: white; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 14px;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('forms.index') }}" style="background: white; color: #10b981; border: 1px solid #10b981; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    let fieldCounter = {{ count($form->fields) }};

    function serializeFields() {
        const fields = [];
        document.querySelectorAll('.field-row').forEach((row, index) => {
            fields.push({
                id: index + 1,
                label: row.querySelector('.field-label').value,
                type: row.querySelector('.field-type').value,
                required: row.querySelector('.field-required').checked,
                options: []
            });
        });
        document.getElementById('fieldsJson').value = JSON.stringify(fields);
    }

    document.getElementById('addField').addEventListener('click', function() {
        fieldCounter++;
        const container = document.getElementById('fieldsContainer');
        const fieldRow = document.createElement('div');
        fieldRow.className = 'field-row';
        fieldRow.style.cssText = 'background: #f9fafb; padding: 16px; border-radius: 6px; margin-bottom: 12px; border: 1px solid #e5e7eb;';
        fieldRow.innerHTML = `
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #6b7280; display: block; margin-bottom: 4px;">Label</label>
                    <input type="text" class="field-label" placeholder="Field label" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #6b7280; display: block; margin-bottom: 4px;">Type</label>
                    <select class="field-type" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;">
                        <option value="text">Text</option>
                        <option value="email">Email</option>
                        <option value="tel">Phone</option>
                        <option value="number">Number</option>
                        <option value="date">Date</option>
                        <option value="textarea">Textarea</option>
                        <option value="select">Select</option>
                        <option value="checkbox">Checkbox</option>
                        <option value="radio">Radio</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 600; color: #6b7280; display: block; margin-bottom: 4px;">Required</label>
                    <input type="checkbox" class="field-required" style="width: 20px; height: 20px; cursor: pointer;">
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <button type="button" class="remove-field" style="background: #ef4444; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 13px;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(fieldRow);
        attachFieldEvents();
    });

    function attachFieldEvents() {
        document.querySelectorAll('.remove-field').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                this.closest('.field-row').remove();
                serializeFields();
            });
        });
    }

    document.getElementById('formBuilder').addEventListener('submit', function(e) {
        serializeFields();
    });

    attachFieldEvents();
    serializeFields();
</script>
@endsection
