@extends('admin.dashboard.layout')
@section('content')
<main class="body-wrapper">
    <div class="page-wrapper">
        <form id="invoiceForm" method="POST">
            @csrf

            <!-- Step 1 -->
            <div id="step-1" class="form-step">
                <h3>Step 1: Basic Info</h3>

                <label>Project *</label>
                <select id="project_id" name="project_id" required>
                    <option value="">Select Project</option>
                </select>

                <label>Invoice Date *</label>
                <input type="date" id="invoice_date" name="invoice_date" required>

                <button type="button" onclick="nextStep()">Next</button>
            </div>

            <!-- Step 2 -->
            <div id="step-2" class="form-step" style="display:none;">
                <h3>Step 2: Invoice Details</h3>

                <label>Description *</label>
                <input type="text" name="description" required>

                <label>Amount *</label>
                <input type="number" name="amount" required>

                <br><br>
                <button type="button" onclick="prevStep()">Back</button>
                <button type="submit">Submit</button>
            </div>

        </form>
    </div>
</main>
@endsection
