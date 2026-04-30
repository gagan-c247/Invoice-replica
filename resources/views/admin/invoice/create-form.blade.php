@extends('admin.dashboard.layout', ['title' => isset($invoice) ? 'Edit Invoice' : 'Generate Invoice'])
@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
    <link href="{{ asset('admin/assets/css/invoice.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<main class="body-wrapper">

    @if(isset($invoice))
        <x-admin.breadcrumb :items="[
            ['label' => 'Invoices', 'url' => route('invoices.index'), 'active' => false],
            ['label' => 'Edit Invoice #' . $invoice->invoice_number, 'url' => '#', 'active' => true],
        ]" />
    @else
        <x-admin.breadcrumb :items="[
            ['label' => 'Invoices', 'url' => route('invoices.index'), 'active' => false],
            ['label' => 'Generate Invoice', 'url' => '#', 'active' => true],
        ]" />
    @endif

    <div class="page-wrapper">
        <form id="invoiceForm"
              class="dataForm"
              action="{{ isset($invoice) ? route('invoices.update', $invoice->id) : route('invoices.store-form') }}"
              method="POST">
            @csrf
            @if(isset($invoice))
                @method('PUT')
            @endif

            {{-- Hidden inputs for form submission --}}
            <input type="hidden" id="invoice_title" name="invoice_title"
                   value="{{ old('invoice_title', isset($invoice) ? $invoice->invoice_title : 'Invoice') }}">
            <input type="hidden" id="sac_code" name="sac_code"
                   value="{{ old('sac_code', $bankInformation['sac_code'] ?? '') }}">

            {{-- ═══════════════════════════════════════════════════════════════
                 INVOICE PAPER CONTAINER
            ═══════════════════════════════════════════════════════════════ --}}
            <div class="invoice-container">

                {{-- ── 1. HEADER: Logo + Company Info ──────────────────────── --}}
                <div class="row align-items-start mb-4 pb-3" style="border-bottom: 2px solid #f0eeff;">

                    {{-- Company info (left) --}}
                    <div class="col-md-7 col-12">
                        <div class="d-flex flex-column" style="gap: 4px;">




                        </div>
                    </div>

                    {{-- Logo (right) --}}
                    <div class="col-md-5 col-12 text-md-end text-start mt-2 mt-md-0">
                        @if(!empty($company['logo']))
                            <img src="{{ $company['logo'] }}" style="max-height: 55px; max-width: 200px;" alt="Logo">
                        @else
                            <span class="fw-bold" style="font-size: 1.4rem; color: #4F378B;">YOUR LOGO</span>
                        @endif
                        <br>
                        @if(!empty($company['email']))
                            <a href="mailto:{{ $company['email'] }}"
                               style="font-size: 12px; color: #555; text-decoration: none;">
                                {{ $company['email'] }}
                            </a>
                            <br>
                        @endif
                        <a href="https://chapter247.com"
                           target="_blank"
                           rel="noopener"
                           style="font-size: 12px; color: #555; text-decoration: none;">
                            chapter247.com
                        </a>
                    </div>
                </div>

                {{-- ── 2. INVOICE TITLE (auto-generated, centred) ──────────── --}}
                <div class="text-center mb-4" id="invoiceTitleDisplay">
                    <h3 class="fw-bold m-0" id="invoiceTitleHeading" style="color: #4F378B; letter-spacing: .5px;">
                        {{ old('invoice_title', isset($invoice) ? $invoice->invoice_title : 'Invoice') }}
                    </h3>
                </div>

                {{-- ── 3. META ROW: Invoice To + Invoice Details ───────────── --}}
                <div class="row mb-4 pb-3" style="border-bottom: 1px solid #f0eeff;">

                    {{-- LEFT: Invoice To + Project selection --}}
                    <div class="col-md-7 col-12">

                        {{-- Project Selection --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-1" style="font-size: 13px;">
                                Project <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex gap-2 align-items-start">
                                <div class="flex-grow-1 project-select2-wrap">
                                    <select id="project_id" name="project_id"
                                            class="js-select2 form-select" required
                                            data-placeholder="Select Project">
                                        <option value="" selected disabled>Select Project</option>
                                        @foreach ($allProject as $project)
                                            <option value="{{ $project->id }}"
                                                data-client-id="{{ $project->client_id }}"
                                                {{ (isset($invoice) && $invoice->project_id == $project->id) || old('project_id') == $project->id ? 'selected' : '' }}
                                                {{ (isset($invoice) && $invoice->project_id != $project->id) ? 'disabled' : '' }}>
                                                {{ $project->project_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="project-helper mt-2">
                                <span class="project-helper-text">Can’t find your project?</span>
                                <button type="button"
                                        class="project-helper-action create-client-button"
                                        data-bs-toggle="tooltip" title="Create new project">
                                    Create a new project
                                </button>
                            </div>
                        </div>

                        {{-- Invoice To: client details --}}
                        <div class="invoice-to-box p-3 rounded-3" style="background: #f9f7ff; border: 1px solid #e9e3ff; min-height: 80px;">
                            <p class="fw-bold mb-2" style="font-size: 12px; text-transform: uppercase; color: #4F378B; letter-spacing: .5px;">
                            Invoice To
                            </p>

                            {{-- Placeholder shown before project is selected --}}
                            <p id="clientPlaceholder" class="text-muted small mb-0"
                               style="{{ isset($invoice) ? 'display:none;' : '' }}">
                                Select a project above to load client details
                            </p>

                            {{-- Client details (shown after project selected) --}}
                            <div id="clientDetails" style="{{ isset($invoice) ? '' : 'display:none;' }}">
                                <p id="clientName" class="fw-bold mb-1" style="font-size: 14px; color: #222;">
                                    {!! isset($invoice) ? $invoice->client_snapshot['organization_name'] ?? '' : '' !!}
                                </p>
                                <p id="clientAddress" class="mb-1 small text-muted">
                                    {!! isset($invoice) ? ($invoice->client_snapshot['address'] ?? '') : '' !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: Invoice Details --}}
                    <div class="col-md-5 col-12 mt-3 mt-md-0">
                        <div class="invoice-meta-box p-3 rounded-3" style="background: #fafafa; border: 1px solid #e9e3ff;">

                            {{-- Invoice Number --}}
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2"
                                 style="border-bottom: 1px dashed #e0daff;">
                                <span class="text-muted small fw-semibold">Invoice #</span>
                                <span class="fw-bold"
                                      style="color: #4F378B; font-size: 13px;"
                                      id="invoiceNumberPreview">
                                    {{ $previewInvoiceNumber ?? '-' }}
                                </span>
                            </div>

                            {{-- Invoice Date --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold mb-1" style="font-size: 13px;">
                                    Invoice Date <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       id="invoice_date"
                                       name="invoice_date"
                                       class="form-control date-field"
                                       required
                                       value="{{ isset($invoice->invoice_date) ? $invoice->invoice_date->format('Y-m-d') : old('invoice_date', '') }}">
                            </div>

                            {{-- Invoice Title (editable override) --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold mb-1" style="font-size: 13px;">
                                    Invoice Title
                                </label>
                                <input type="text"
                                       id="invoice_title_display"
                                       class="form-control"
                                       placeholder="Auto-generated"
                                       value="{{ old('invoice_title', isset($invoice) ? $invoice->invoice_title : 'Invoice') }}"
                                       oninput="document.getElementById('invoice_title').value=this.value; document.getElementById('invoiceTitleHeading').textContent=this.value;">
                            </div>

                            {{-- SAC Code --}}
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-semibold">SAC Code</span>
                                <span class="small fw-bold" style="color: #333;">
                                    {{ old('sac_code', $bankInformation['sac_code'] ?? 'N/A') }}
                                </span>
                            </div>

                            {{-- Business # --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small fw-semibold">Business #</span>
                                <span class="small fw-bold" style="color: #333;">
                                    {{ $company['gst_number'] ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── 4. ACCORDIONS ───────────────────────────────────────── --}}
                <div class="custom-accordion mt-2">
                    @include('admin.invoice.component.line-items')
                    @include('admin.invoice.component.recurring-invoice')
                    @include('admin.invoice.component.bank-information')
                    @include('admin.invoice.component.email-setting')
                </div>

                {{-- ── 5. FORM ACTIONS ─────────────────────────────────────── --}}
                <div class="form-actions-bar mt-4 d-flex justify-content-end gap-2 flex-wrap">
                    <a href="{{ route('invoices.index') }}"
                       class="btn btn-outline"
                       style="border-color: #dadce0; color: #4A4459;">
                        <span class="iconify" data-icon="mdi:arrow-left" data-inline="false"></span>
                        Back
                    </a>

                    {{-- @if(isset($invoice))
                        <a href="{{ route('invoices.pdf', ['id' => $invoice->invoice_number]) }}"
                           class="btn btn-outline" target="_blank" rel="noopener">
                            <span class="iconify" data-icon="material-symbols:picture-as-pdf" data-inline="false"></span>
                            Preview PDF
                        </a>
                    @endif --}}

                    <button type="submit" form="invoiceForm" name="save_action" value="save" class="btn btn-secondary with-icon">
                        <span class="iconify" data-icon="mdi:content-save-outline" data-inline="false"></span>
                        <span class="spinner" style="display:none;"></span>
                        {{ isset($invoice) ? 'Save' : 'Save invoice' }}
                    </button>

                    <button type="submit" form="invoiceForm" name="save_action" value="save_and_preview" class="btn btn-primary with-icon">
                        <span class="iconify" data-icon="material-symbols:picture-as-pdf" data-inline="false"></span>
                        <span class="spinner" style="display:none;"></span>
                        Save and preview
                    </button>
                </div>

            </div>{{-- /.invoice-container --}}
        </form>
    </div>

    {{-- Project creation modal content --}}
    <div class="create-client-modal d-none">
        @include('admin.invoice.component.project')
    </div>

</main>

{{-- Validation errors toast --}}
@if($errors->any())
    <div class="alert alert-danger invoice-form-errors"
         style="position:fixed; top:80px; right:20px; z-index:1001; max-width:400px; border-radius:10px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li style="color:#dc3545;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@endsection

@section('scripts')
<script>
    const editable = '{{ isset($invoice) ? 'true' : 'false' }}';
    const isRecurringLocked = '{{ isset($invoice) && (($invoice->invoice_type ?? null) === 'recurring' || (bool)($invoice->is_recurring ?? false) === true) ? 'true' : 'false' }}';
    const invoicePreviewNumberUrl = "{{ route('invoices.preview-number') }}";
</script>
<script src="{{ asset('admin/assets/js/view-scripts/invoice-form.js') }}"></script>
<script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/number-to-words"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

<script>
    const invoiceValidation = @json(__('invoice'));
    let clientsData = @json($allClients->keyBy('id')->toArray());
    let LineEditorCounter = 0;
    let editors = [];
    const ckEditorsById = {};

    function initializeCKEditor(ckEditorId) {
        ClassicEditor.create(document.querySelector(`#${ckEditorId}`), {
            toolbar: ['bold', '|', 'bulletedList', 'numberedList'],
            height: 150
        })
        .then(editor => {
            editors.push(editor);
            ckEditorsById[ckEditorId] = editor;

            // Keep underlying textarea updated for jQuery Validate + form submit
            const textarea = document.getElementById(ckEditorId);
            if (textarea) {
                editor.model.document.on('change:data', () => {
                    textarea.value = editor.getData();
                    const validator = $('#invoiceForm').data('validator');
                    if (validator) {
                        // validate this field live so required message appears
                        validator.element(textarea);
                    }
                });
            }
        })
        .catch(error => { console.error(error); });
    }

    initializeCKEditor('email_content');

    // Accordion toggle
    document.querySelectorAll('.accordion-header').forEach(header => {
        header.addEventListener('click', function () {
            this.parentElement.classList.toggle('active');
        });
    });

    // Editor sync
    $(document).on('input blur keyup', '.editor-box', function () {
        $('input[name="' + $(this).data('target') + '"]').val($(this).html());
    });

    // Open project creation modal
    $(document).on('click', '.create-client-button', function () {
        $('#globalModal .modal-content').html($('.create-client-modal').html());
        $('#globalModal').modal('show');
    });

    // Project creation AJAX
    $(document).on('submit', '#globalModal .dataForm', function (e) {
        e.preventDefault();
        let form = $(this);
        $('.error-message').text('');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function (response) {
                if (response.status) {
                    let project = response.data;
                    let option = new Option(project.project_name, project.id, false, true);
                    option.setAttribute('data-client-id', project.client_id);
                    $('#project_id').append(option);
                    clientsData = response.clientData;
                    loadClientData();
                    form[0].reset();
                    toastr.success(response.message, 'Success', { iconClass: 'success', timeOut: 3000 });
                    $('.modal').modal('hide');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        $(`[name="${key}"]`).closest('.field').find('.error-message').text(value[0]);
                    });
                } else {
                    alert('Something went wrong');
                }
            }
        });
    });
</script>
@endsection
