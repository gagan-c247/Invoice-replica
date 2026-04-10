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
        <form id="invoiceForm" method="POST">
            @csrf
            <div class="invoice-container">
                <div class="custom-accordion">
                    <div class="accordion-item active">
                        <button type="button" class="accordion-header">
                            <span>Invoice Information</span>
                            <i class="icon">+</i>
                        </button>
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="project_id">
                                        <b>
                                            Project <span style="color: #dc3545;">*</span> :
                                        </b>
                                    </label>
                                    <div class="project-select2-wrap">
                                        <select id="project_id" name="project_id" class="js-select2" required data-placeholder="Select Project">
                                            <option value="" selected disabled>Select Project</option>
                                            <option value="new">Create Project</option>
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
                                    <button type="button" class="btn btn-secondary" id="createProjectBtn" style="min-width: 50px">
                                        <span
                                            class="iconify"
                                            data-icon="material-symbols:add-2-rounded"
                                            data-inline="false"></span>
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <h3>Date</h3>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <span>Bank Account Details</span>
                            <i class="icon">+</i>
                        </button>
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-12">
                                    {{-- <b>Bank Account Details</b><br> --}}
                                    <b>Account Holder Name :</b> {{ $bankInformation['account_holder'] ?? 'N/A' }}<br>
                                    <b>Bank :</b> {{ $bankInformation['bank_name'] ?? 'N/A' }}<br>
                                    <b>Account Number :</b> {{ $bankInformation['account_number'] ?? 'N/A' }}<br>
                                    <b>IFSC Code :</b> {{ $bankInformation['ifsc_code'] ?? 'N/A' }}<br>
                                    @if(!empty($bankInformation['swift_code']))
                                    <b>Swift Code :</b> {{ $bankInformation['swift_code'] }}<br>
                                    @endif
                                    @if(!empty($bankInformation['account_holder_address']))
                                    <b>Account Holder Address :</b> {{ $bankInformation['account_holder_address'] }}<br>
                                    @endif
                                    @if(!empty($bankInformation['bank_address']))
                                    <b>Bank Address :</b> {{ $bankInformation['bank_address'] }}<br>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <span>Email Setting</span>
                            <i class="icon">+</i>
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

                </div>
            </div>
        </form>
    </div>
</main>

<div class="create-project-form d-none">
    @include('admin.invoice.component.project')
</div>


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
    // Global variables for JavaScript
    const invoiceValidation = @json(__('invoice'));
    const clientsData = @json($allClients->keyBy('id')->toArray());

    // Editor initialization
    let editorInstance;
        ClassicEditor.create(document.querySelector('#email_content'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link',
                'bulletedList', 'numberedList', '|',
                'blockQuote', 'undo', 'redo'
            ]
        })
        .then(editor => {
            editorInstance = editor;
            // console.log('Editor initialized', editor);
        })
        .catch(error => {
            console.error(error);
        });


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



    //Add new popup for project creation
    $('#createProjectBtn').on('click', function (e) {

        console.log($("#globalModal .modal-content").html());
        if ($("#globalModal .modal-content").text().length == 0) {
            $("#globalModal .modal-content").html($('.create-project-form').html());
            $("#globalModal").modal("show");
        }else{
             $("#globalModal").modal("show");
        }
    });
</script>
@endsection
