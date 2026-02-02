const apiUrl = "/invoices";
const tableBody = $("tbody");
$(document).ready(function () {
    console.log("Invoice     JS loaded");
    // Show loading message initially
    tableBody.html(tableLoader());
    fetchDataAndPopulate();
    initializeCatForm();
});

/**
 * Populate the table with the given data.
 * @param {array} data - Array of category objects
 */
function populateTable(response) {
    let html = "";
    if (response.data.length) {
        response.data.forEach(function (data) {
        html += `
            <tr>
                <!-- Invoice Number -->
                <td>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="info">
                            <p data-bs-toggle="tooltip"
                            title="${data.invoice_number || 'N/A'}"
                            class="mb-0 fw-semibold text-primary">
                                ${data.invoice_number || 'N/A'}
                            </p>
                        </div>
                    </div>
                </td>

                <!-- Invoice Title -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.invoice_title || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- Client -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.client_snapshot?.name || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- Project -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.project_snapshot?.project_name || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- Invoice Date -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.invoice_date || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- Invoice Month -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.invoice_month || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- Total Amount -->
                <td>
                    <div class="info">
                        <p class="mb-0 fw-semibold">
                            ${data.total_amount || '0.00'}
                        </p>
                    </div>
                </td>

                <!-- Status -->
                <td>
                    <span class="badge ${data.status}">
                        ${data.status || 'draft'}
                    </span>
                </td>


                <!-- Created At -->
                <td>
                    <span>
                        ${data.created_at || 'N/A'}
                    </span>
                </td>

                <!-- Action -->
                <td>
                    <!-- Edit -->
                    <a data-bs-toggle="tooltip"
                    title="Edit ${trimString(data.invoice_number ?? 'N/A', 15)}"
                    class="cat-from-button"
                    href="/invoices/${data.id}/edit">

                        <span class="edit">
                            <span class="iconify"
                                data-icon="lucide:edit"
                                data-inline="false"></span>
                        </span>
                    </a>

                    <!-- Delete -->
                    <a data-bs-toggle="tooltip"
                    title="Delete ${trimString(data.invoice_number ?? 'N/A', 15)}"
                    href="javascript:void(0)"
                    onclick="deleteData(${data.id}, '${trimString(data.invoice_number ?? 'N/A', 15)}')">

                        <span class="delete">
                            <span class="iconify"
                                data-icon="mi:delete"
                                data-inline="false"></span>
                        </span>
                    </a>
                </td>
            </tr>
            `;

        });
    } else {
        html = emptyTable(message = "No Banks Available");
    }
    tableBody.html(html);


    initializeCatForm();
    triggerChangeStatus();
}

/**
 * Initialize the category form to be opened in a modal.
 * This function is responsible for:
 * - Binding click event to the edit category button.
 * - Making an AJAX request to the server to get the category form.
 * - Populating the modal with the category form.
 * - Initializing the validation rules for the category form.
 * - Initializing the submit event for the category form.
 * - Initializing the select2 for the category form.
 */
function initializeCatForm() {
    $(".cat-from-button")
        .off("click")
        .click(function (e) {
            e.preventDefault();
            let url = $(this).attr("href");
            $.ajax({
                url: url,
                method: "GET",
                dataType: "html",
                success: function (response) {
                    $("#globalModal .modal-content").html(response);
                    updateCatValidation();
                    submitDataForm();
                    $("#globalModal").modal("show");
                    implementSelect2OnModel();
                },
            });
        });
}

/**
 * Updates the validation rules for the category form.
 * This function is responsible for:
 * - Updating the validation rules for the category form.
 * - Setting the required, maxlength, minlength and noSpecialChars rules.
 * - Setting the error messages for each rule.
 */
function updateCatValidation() {
    $(".dataForm").validate({
        rules: {
            project_id: {
                required: true,
            },
            bank_account_id: {
                required: true,
            },
            client_id: {
                required: true,
            },
            invoice_number: {
                required: true,
                maxlength: 255,
            },
            invoice_title: {
                required: true,
                maxlength: 255,
            },
            invoice_date: {
                required: true,
                date: true,
            },
            invoice_month: {
                required: true,
                maxlength: 20,
            },
            sac_code: {
                maxlength: 255,
            },
            currency: {
                required: true,
                maxlength: 3,
                minlength: 3,
            },
            subtotal: {
                required: true,
                number: true,
            },
            total_amount: {
                required: true,
                number: true,
            },
            amount_in_words: {
                required: true,
            },
            note: {
                required: true,
            },
            status: {
                required: true,
            },
            is_recurring: {
                boolean: true,
            },
            billing_day: {
                digits: true,
                min: 1,
                max: 31,
            },
        },

        messages: {
            project_id: {
                required: invoiceValidation.create_invoice.project_id.required,
            },
            bank_account_id: {
                required: invoiceValidation.create_invoice.bank_account_id.required,
            },
            client_id: {
                required: invoiceValidation.create_invoice.client_id.required,
            },
            invoice_number: {
                required: invoiceValidation.create_invoice.invoice_number.required,
                maxlength: invoiceValidation.create_invoice.invoice_number.max,
            },
            invoice_title: {
                required: invoiceValidation.create_invoice.invoice_title.required,
            },
            invoice_date: {
                required: invoiceValidation.create_invoice.invoice_date.required,
            },
            invoice_month: {
                required: invoiceValidation.create_invoice.invoice_month.required,
            },
            currency: {
                required: invoiceValidation.create_invoice.currency.required,
                minlength: "Currency code must be exactly 3 characters",
                maxlength: "Currency code must be exactly 3 characters",
            },
            subtotal: {
                required: invoiceValidation.create_invoice.subtotal.required,
            },
            total_amount: {
                required: invoiceValidation.create_invoice.total_amount.required,
            },
            amount_in_words: {
                required: invoiceValidation.create_invoice.amount_in_words.required,
            },
            note: {
                required: invoiceValidation.create_invoice.note.required,
            },
            status: {
                required: invoiceValidation.create_invoice.status.required,
            },
            billing_day: {
                digits: "Billing day must be a valid number",
                min:    "Billing day must be at least 1",
                max:    "Billing day cannot exceed 31",
            },
        }
    });
}
