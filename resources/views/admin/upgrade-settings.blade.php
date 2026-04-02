@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-rocket"></i> Upgrade Page Settings
        </h1>
        <p style="color: #666;">Customize the upgrade/pricing page content</p>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; border: 2px solid #10b981; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.upgrade.settings.update') }}">
        @csrf

        <!-- Header Section -->
        <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
                <i class="fas fa-heading"></i> Header Section
            </h2>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Page Title</label>
                <input type="text" name="header_title" value="{{ $settings['header_title'] }}" required
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14px;">
                <p style="color: #666; font-size: 13px; margin-top: 4px;">Main heading displayed at the top of the upgrade page</p>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Page Description</label>
                <textarea name="header_description" required rows="3"
                          style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14;">{{ $settings['header_description'] }}</textarea>
                <p style="color: #666; font-size: 13px; margin-top: 4px;">Subtitle text displayed under the main heading</p>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Yearly Savings Badge Text</label>
                <input type="text" name="yearly_savings_text" value="{{ $settings['yearly_savings_text'] }}" required
                       style="width: 100%; padding: 12px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 14;">
                <p style="color: #666; font-size: 13px; margin-top: 4px;">Text shown in the savings badge (e.g., "Save 20% yearly")</p>
            </div>
        </div>

        <!-- Visibility Settings -->
        <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 24px; color: #333; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
                <i class="fas fa-eye"></i> Visibility Settings
            </h2>

            <div style="margin-bottom: 16px; padding: 16px; background: #f0fdf4; border-left: 4px solid #10b981; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                    <input type="checkbox" name="show_comparison_table" value="1" {{ $settings['show_comparison_table'] === '1' ? 'checked' : '' }} style="width: 20px; height: 20px;">
                    <div>
                        <span style="font-weight: 600; color: #333; display: block;">Show Feature Comparison Table</span>
                        <span style="color: #666; font-size: 13px;">Display the detailed feature comparison table on the upgrade page</span>
                    </div>
                </label>
            </div>

            <div style="padding: 16px; background: #f0fdf4; border-left: 4px solid #10b981; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                    <input type="checkbox" name="show_faq_section" value="1" {{ $settings['show_faq_section'] === '1' ? 'checked' : '' }} style="width: 20px; height: 20px;">
                    <div>
                        <span style="font-weight: 600; color: #333; display: block;">Show FAQ Section</span>
                        <span style="color: #666; font-size: 13px;">Display the frequently asked questions section</span>
                    </div>
                </label>
            </div>
        </div>

        <!-- FAQ Items -->
        <div style="background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 2px solid #10b981; padding-bottom: 12px;">
                <h2 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;">
                    <i class="fas fa-question-circle"></i> FAQ Items
                </h2>
                <button type="button" onclick="addFaqItem()" 
                        style="padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px;">
                    <i class="fas fa-plus"></i> Add FAQ Item
                </button>
            </div>

            <div id="faqContainer">
                @forelse($settings['faq_items'] as $index => $item)
                <div class="faq-item-wrapper" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 16px; border: 2px solid #e5e5e5;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                        <span style="font-weight: 600; color: #333;">FAQ Item {{ $index + 1 }}</span>
                        <button type="button" onclick="removeFaqItem(this)" 
                                style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #333; font-size: 14px;">Question</label>
                        <input type="text" name="faq_items[{{ $index }}][question]" value="{{ $item['question'] }}" required
                               style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 13px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #333; font-size: 14px;">Answer</label>
                        <textarea name="faq_items[{{ $index }}][answer]" required rows="3"
                                  style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 13;">{{ $item['answer'] }}</textarea>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 40px; color: #999;">
                    <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                    No FAQ items yet. Click "Add FAQ Item" to create one.
                </div>
                @endforelse
            </div>
        </div>

        <!-- Save Button -->
        <div style="display: flex; gap: 12px;">
            <button type="submit" 
                    style="padding: 14px 32px; background: #10b981; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 16px;">
                <i class="fas fa-save"></i> Save All Changes
            </button>
            <a href="{{ route('admin.settings') }}" 
               style="padding: 14px 32px; background: #e5e5e5; color: #666; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 16px; text-decoration: none; display: inline-block;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script>
let faqCounter = {{ count($settings['faq_items']) }};

function addFaqItem() {
    const container = document.getElementById('faqContainer');
    const emptyState = container.querySelector('[style*="text-align: center"]');
    if (emptyState) emptyState.remove();

    const html = `
        <div class="faq-item-wrapper" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 16px; border: 2px solid #e5e5e5;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                <span style="font-weight: 600; color: #333;">FAQ Item ${faqCounter + 1}</span>
                <button type="button" onclick="removeFaqItem(this)" 
                        style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px;">
                    <i class="fas fa-trash"></i> Remove
                </button>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #333; font-size: 14px;">Question</label>
                <input type="text" name="faq_items[${faqCounter}][question]" required
                       style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 13px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #333; font-size: 14px;">Answer</label>
                <textarea name="faq_items[${faqCounter}][answer]" required rows="3"
                          style="width: 100%; padding: 10px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 13;"></textarea>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
    faqCounter++;
}

function removeFaqItem(btn) {
    btn.closest('.faq-item-wrapper').remove();
    const container = document.getElementById('faqContainer');
    if (container.children.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 40px; color: #999;">
                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 16px; display: block;"></i>
                No FAQ items yet. Click "Add FAQ Item" to create one.
            </div>
        `;
    }
}
</script>

@endsection
