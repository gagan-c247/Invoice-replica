<div class="accordion-item">
    <button type="button" class="accordion-header">
        <span>Email Setting</span>
        {{-- <i class="icon">+</i> --}}
        <span class="icon iconify" data-icon="material-symbols:expand-circle-down-outline-rounded" style="font-size: 25px;"></span>
    </button>
    <div class="accordion-body">
        <!-- Email Settings -->
        @php
            $emailSubjectValue = old(
                'email_subject',
                $invoice->email_subject
                    ?? ('Invoice ' . ($invoice->invoice_title ?? now()->format('F Y')))
            );

            $emailContentValue = old(
                'email_content',
                $invoice->email_content
                    ?? ($defaultEmailContent ?? '')
            );
        @endphp

        <div class="row">
            <div class="col-md-12">
                <label for="email_subject"><b>Subject :</b></label>
                <input type="text"
                    id="email_subject"
                    name="email_subject"
                    class="form-control"
                    style="margin-top: 6px; width: 100%;"
                    value="{{ $emailSubjectValue }}"
                    placeholder="Uses invoice title by default" />

                @error('email_subject')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-12">
                <label for="email_content" style="margin-top: 12px;"><b>Content :</b></label>
                <textarea id="email_content"
                    name="email_content"
                    class="form-control"
                    style="margin-top: 6px; width: 100%; height: 150px;"
                    placeholder="Default email content is set, you can edit it as per your requirement">{{ $emailContentValue }}</textarea>

                @error('email_content')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>
