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
            ['label' => 'Update Invoice', 'url' => '#', 'active' => true],
        ]" />
    @else
        <x-admin.breadcrumb :items="[
            ['label' => 'Invoices', 'url' => route('invoices.index'), 'active' => false],
            ['label' => 'Generate Invoice', 'url' => '#', 'active' => true],
        ]" />
    @endif
    <div class="page-wrapper">
        <form id="invoiceForm" class="dataForm" action="{{ isset($invoice) ? route('invoices.update', $invoice->id) : route('invoices.store-form') }}" method="POST">
            @csrf
            @if(isset($invoice))
                @method('put')
            @endif

            <div class="invoice-container">

                <!-- Logo -->
                <div class="logo" style="margin-bottom: 20px; text-align: end;">
                    @if(!empty($company['logo']))
                    <img src="{{ $company['logo'] }}" style="max-height: 50px; max-width: 220px;" alt="Logo">
                    @else
                    <h2>Your Logo</h2>
                    @endif
                    <span style="display: block;"><a href="{{ $company['url'] ?? '#' }}" target="_blank">{{ $company['url'] }}</a> <br> {{ $company['email'] }}</span>
                </div>

                <div class="text-center mb-2">
                    <h3>
                        <b id="invoiceTitleHeading">{{ old('invoice_title', 'Invoice ' . now()->format('F Y')) }}</b>
                    </h3>
                </div>
                <!-- Project, FROM & TO (FROM vertically aligned with Project, TO side by side) -->
                <table style="border-collapse: collapse; margin-bottom: 15px;">
                    <tr>
                        <td width="42%" style="vertical-align: top; /*padding-right: 10px;*/">
                            <b>
                                <span style="display: inline-block; width: 100px;">Project <span style="color: #dc3545;">*</span> :
                                    {{-- <span class="material-symbols--info-rounded" data-bs-toggle="tooltip" title="Project not found? Create the client, link it to the project, and then proceed with invoice creation."></span> --}}
                                </span>
                            </b>
                            <div class="project-select2-wrap">
                               <div class="field-group">
                                 <select id="project_id" name="project_id" class="js-select2" required data-placeholder="Select Project">
                                    <option value="" selected disabled>Select Project</option>
                                    @foreach ($allProject as $project)
                                        <option value="{{ $project->id }}"
                                            data-short-code="{{ $project->short_code }}"
                                            data-client-id="{{ $project->client_id }}"
                                            {{ (isset($invoice) && $invoice->project_id == $project->id) || old('project_id') == $project->id ? 'selected' : '' }}
                                            {{ (isset($invoice) && $invoice->project_id != $project->id) ? 'disabled' : '' }}
                                            >
                                            {{ $project->project_name }}
                                        </option>
                                    @endforeach
                                </select>
                               </div>
                            </div>
                        </td>
                        <td width="5%">
                            <button type="button" style="min-width:55px;" class="btn btn-secondary create-client-button" data-bs-toggle="tooltip" title="Create new project">
                                <span>+</span>
                            </button>
                        </td>
                        <td width="53%" style="vertical-align: top; padding-left: 53px;">
                            <b>Invoice Date <span style="color: #dc3545;">*</span> :</b>
                            <div class="project-select2-wrap">
                                <input type="date"
                                    id="invoice_date"
                                    name="invoice_date"
                                    class="form-control date-field"
                                    required
                                    placeholder="Select invoice date"
                                    value="{{ isset($invoice->invoice_date) ? $invoice->invoice_date->format('Y-m-d') : old('invoice_date', date('Y-m-d')) }}">
                                    <input type="hidden"
                                    id="invoice_title"
                                    name="invoice_title"
                                    class="pdf-form-input"
                                    required
                                    readonly
                                    placeholder="Invoice title will be auto-generated"
                                    style="display: inline-block; width: auto; min-width: 300px; margin-left: 5px; cursor: default;"
                                    value="{{ isset($invoice->invoice_title) ? $invoice->invoice_title : old('invoice_title', 'Invoice ' . now()->format('F Y')) }}"
                                    />
                            </div>
                        </td>
                    </tr>
                </table>

                {{-- <!-- Invoice Title Display (Centered) -->
                <div id="invoiceTitleDisplay" style="text-align: center; margin: 20px 0; display: block;">
                    <h4 id="invoiceTitleHeading" style="margin: 0; font-size: 18px; font-weight: 600; color: #333;">{{ old('invoice_title', 'Invoice ' . now()->format('F Y')) }}</h4>
                </div> --}}

                <table style="border-collapse: collapse; margin-top: 20px;">
                    <tr>
                        <td width="66%" style="vertical-align: top; padding-right: 10px;">
                            {{-- Client Information Added  --}}
                            <div id="invoiceTitleDisplay" style="line-height: normal; margin-bottom: 10px;">
                                <b>Invoice Title : </b>
                                <input type="text" class="form-control" name="invoice_title" id="invoiceTitleHeading" value="{{ old('invoice_title', isset($invoice) ? $invoice->invoice_title : 'Invoice ' . now()->format('F Y')) }}" placeholder="Enter invoice title" style="display: inline-block; width: auto; min-width: 300px; margin-left: 5px;">
                            </div>
                            <div style="line-height: normal; margin-bottom: 10px;">
                                <b>Invoice To : </b>
                                <span id="clientPlaceholder" style="color: #999; {{ isset($invoice) ? 'display: none;' : '' }}">Select project above</span>
                                <span id="clientName"><b>{!! isset($invoice) ? $invoice->client_snapshot['organization_name'] : old('client_name', '') !!}</b></span>
                            </div>
                            <div style="line-height: normal; margin-bottom: 10px;">
                                <span id="clientAddress"> {!! isset($invoice) ? '<b>Address : </b>'.$invoice->client_snapshot['address'] : old('client_address', '')  !!} </span><br>
                            </div>
                        </td>
                        <td style="vertical-align: top; padding-right: 10px;">
                            <b>Business # :</b> <span>{{ $company['gst_number'] ?? '' }}</span> <br>
                            <b>SAC Code :</b>
                            <span style="display: inline-block; margin-left: 5px;">{{ old('sac_code', $bankInformation['sac_code'] ?? 'N/A') }}</span>
                            <input type="hidden"
                                   id="sac_code"
                                   name="sac_code"
                                   value="{{ old('sac_code', $bankInformation['sac_code'] ?? '') }}">
                             <br>
                            <b>Invoice # : </b> <span id="invoiceNumberPreview"> {{ $previewInvoiceNumber }}</span>
                        </td>
                    </tr>
                </table>

                 <!-- Accordions for additional settings -->
                <div class="custom-accordion">

                    @include('admin.invoice.component.line-items')
                    {{-- Recurring Invoice Settings --}}
                    @include("admin.invoice.component.recurring-invoice")

                    {{-- Bank Information --}}
                    @include("admin.invoice.component.bank-information")

                    <!-- Email Settings -->
                    @include("admin.invoice.component.email-setting")
                </div>

                <div class="form-actions-bar">
                    {{-- <a href="{{ route('invoices.index') }}" class="btn btn-outline" style="margin-right: 10px;">
                        Cancel
                    </a> --}}
                    <button type="submit" form="invoiceForm" class="btn btn-secondary">
                        <span class="spinner" style="display: none;"></span>
                        {{ isset($invoice) ? 'Save Invoice' : 'Save Invoice'}}
                    </button>

                     {{-- <button type="submit" name="save_and_preview" value="save_and_preview" form="invoiceForm" class="btn btn-secondary">
                        <span class="spinner" style="display: none;"></span>
                        {{ isset($invoice) ? 'Update and Preview Invoice' : 'Create and Preview Invoice'}}
                    </button> --}}
                    @if(isset($invoice))
                        <a href="{{ route('invoices.pdf', ['id' => $invoice->invoice_number]) }}" class="btn btn-secondary" target="_blank">
                            Preview Invoice
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
    <div class="create-client-modal d-none">
        @include('admin.invoice.component.project')
    </div>

    <!-- Fixed Form Actions Bar -->
</main>

<!-- Display general form errors -->
@if($errors->any())
    <div class="alert alert-danger invoice-form-errors" style="position: fixed; top: 80px; right: 20px; z-index: 1001; max-width: 400px;">
        <ul class="mb-0" style="color: #dc3545;">
            @foreach($errors->all() as $error)
                <li style="color: #dc3545;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@endsection

@section('scripts')

    <script>
        const editable = '{{ isset($invoice) ? true : false }}';
    </script>
    <script src="{{ asset('admin/assets/js/view-scripts/invoice-form.js') }}"></script>
    <script src="{{ asset('admin/assets/js/view-scripts/common.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/number-to-words"></script>

    <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

    <script>
        const invoiceValidation = @json(__('invoice'));
        let clientsData = @json($allClients->keyBy('id')->toArray());
        // let editorInstance;
        let LineEditorCounter = 0;

        initializeCKEditor('email_content');
        // initializeCKEditor('item-description-0');
        let editors = [];
        function initializeCKEditor(ckEditorId) {
            ClassicEditor.create(document.querySelector(`#${ckEditorId}`), {
                toolbar: [
                    /*'heading', '|',*/
                    'bold', /*'italic', 'link',*/,'|',
                    'bulletedList', 'numberedList'/*, '|',
                    'blockQuote', 'undo', 'redo'*/
                ],
                height: 150 // height in pixels
            })
            .then(editor => {
                // editorInstance = editor;
                editors.push(editor);

                // console.log('Editor initialized', editor);
            })
            .catch(error => {
                console.error(error);
            });
        }

        // Accordion functionality
        document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', function () {
                const item = this.parentElement;

                // Close all
                // document.querySelectorAll('.accordion-item').forEach(i => {
                //     if (i !== item) {
                //         i.classList.remove('active');
                //     }
                // });

                // Toggle current
                item.classList.toggle('active');
            });
        });
    </script>
    {{-- =========================
    Editor Sync Script
    ========================= --}}
    <script>
        $(document).on('input blur keyup', '.editor-box', function () {

            let targetName = $(this).data('target');
            let html = $(this).html();

            $('input[name="' + targetName + '"]').val(html);
        });

        $(document).on('click', '.create-client-button', function () {
            // let title = $(this).data('title');
            // let content = $(this).data('content');

            // $('#globalModal .modal-title').text(title);
            let getBody = $('.create-client-modal').html();
            $('#globalModal .modal-content').html(getBody);

            $('#globalModal').modal('show'); // Bootstrap 4
            // For Bootstrap 5 use:
            // new bootstrap.Modal(document.getElementById('globalModal')).show();
        });

        $(document).on('submit', '#globalModal .dataForm', function (e) {

            e.preventDefault();

            let form = $(this);
            let url = form.attr('action');
            let formData = form.serialize();

            // Clear old errors
            $('.error-message').text('');

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                success: function (response) {
                    if (response.status) {
                        // alert(response.message);

                        let project = response.data;

                            let option = new Option(
                                project.project_name,
                                project.id,
                                false,
                                true
                            );

                            option.setAttribute('data-client-id', project.client_id);

                            $('#project_id').append(
                                option
                            );
                            clientsData = response.clientData;

                            loadClientData()




                        // Optional: reset form
                        form[0].reset();
                        toastr.success(
                             response.message,
                            "Success",
                            { iconClass: "success", timeOut: 3000 }
                        );
                        // Optional: close modal
                        $('.modal').modal('hide');

                        // Optional: reload list
                        // location.reload();
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function (key, value) {
                            $(`[name="${key}"]`)
                                .closest('.field')
                                .find('.error-message')
                                .text(value[0]);
                        });
                    } else {
                        alert('Something went wrong');
                    }
                }
            });
        });

    </script>
@endsection
