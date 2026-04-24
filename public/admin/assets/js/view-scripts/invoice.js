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
                        <p class="mb-0" style="text-transform: capitalize;">
                            ${ (data.client_snapshot?.organization_name) || 'N/A'}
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

                <!-- Total Amount -->
                <td>
                    <div class="info">
                        <p class="mb-0 fw-semibold">
                            ${'$' + Math.round(data.total_amount || '0')}
                        </p>
                    </div>
                </td>

                <!-- Invoice Type -->
                <td>
                    <div class="info">
                        <p class="mb-0 fw-semibold">
                            ${data.invoice_type == 'recurring' ? 'Recurring' : 'One-time'}
                        </p>
                    </div>
                </td>

                <!-- Status -->
                <td>`;

                if($.inArray(data.status, ['draft', 'sent', 'paid']) >= 0) {
                html += `<span class="badge ${data.status}">
                        ${data.status == 'sent' ? 'Sent to Owner' : data.status}
                    </span>
                `;
                } else {
                html += `
                <a  class="change-status" style="text-transform: capitalize;"
                    href="/invoice/${data.id}/change-status"
                    data-bs-toggle="tooltip"
                    title="Click to ${data.status === 'approved' ? 'Paid' : 'Approved'}">
                    <span class="badge">
                        ${data.status}
                    </span>
                    </a>
                `;
                }

                html += `
                </td>

                <!-- Approver -->

                <td data-bs-toggle="tooltip"
                     ${data.approved_at ? 'title="Approved At '+data.approved_at+'"' : ''}
                     >
                    ${data?.approve?.name ?? 'N/A'}
                </td>
                <!-- Created At -->
                <td>
                    <span>
                        ${data.created_at || 'N/A'}
                    </span>
                </td>

                <!-- Action -->
                <td>
                <!-- PDF Download -->
                <a data-bs-toggle="tooltip" target="_blank"
                    title="Download ${trimString(data.invoice_number ?? 'N/A', 15)}"
                    href="/invoice/pdf/${data.invoice_number}">

                        <span class="edit">
                            <span class="iconify"
                                data-icon="material-symbols:picture-as-pdf"
                                data-inline="false"></span>
                        </span>
                    </a>`;


                    if($.inArray(data.status, ['draft', 'sent']) >= 0) {
                 html += `<!-- Edit -->
                        <a data-bs-toggle="tooltip"
                        title="Edit ${trimString(data.invoice_number ?? 'N/A', 15)}"
                        href="/invoices/${data.invoice_number}/edit">

                            <span class="edit">
                                <span class="iconify"
                                    data-icon="lucide:edit"
                                    data-inline="false"></span>
                            </span>
                        </a>`;
                    }

                html +=  `  <!-- Delete -->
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
                error: function (xhr) {
                    if (typeof toastr !== "undefined") {
                        toastr.error(
                            xhr.status === 500 ? "Server error. Please try again." : "Failed to load form.",
                            "Error",
                            { iconClass: "error", timeOut: 3000 }
                        );
                    } else {
                        alert("Failed to load form. Please try again.");
                    }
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
                required: true,
                maxlength: 10,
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
                number: true,
            },
            amount_in_words: {
                required: true,
            },
            note: {
                maxlength: 1000,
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
            sac_code: {
                required: invoiceValidation.create_invoice.sac_code.required,
                maxlength: invoiceValidation.create_invoice.sac_code.max,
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
            }
        },

        errorElement: 'div', // ✅ prevent inline span

        errorPlacement: function (error, element) {
            error.addClass('error-text');
            element.closest('.input-wrapper').append(error); // ✅ place below input
        },

        highlight: function (element) {
            $(element).addClass('is-invalid');
        },

        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }

    });
}



// Invoice form js

let itemIndex = 1;

function addLineItem() {
    const tableBody = document.getElementById('lineItemsBody');

    const row = `
        <tr>
            <td>
                <input type="text"
                       name="invoice_items[${itemIndex}][description]"
                       class="form-control"
                       >
            </td>

            <td>
                <input type="number"
                       step="0.01"
                       name="invoice_items[${itemIndex}][amount]"
                       class="form-control item-amount"
                       onkeyup="calculateTotals()">
            </td>

            <td class="text-center">
                <button type="button"
                        class="btn btn-sm btn-danger"
                        onclick="removeLineItem(this)">
                     <span class="iconify" data-icon="material-symbols:check-indeterminate-small-rounded" data-inline="false"></span>
                </button>
            </td>
        </tr>
    `;

    tableBody.insertAdjacentHTML('beforeend', row);
    itemIndex++;
}

function removeLineItem(btn) {
    btn.closest('tr').remove();
    calculateTotals();
}

function calculateTotals() {
    let total = 0;


    document.querySelectorAll('.item-amount').forEach(input => {
        total += parseFloat(input.value) || 0;
    });

    total = totalForWords =  Math.round(total);

    const subtotalField = document.getElementById('subtotal');
    const totalField = document.getElementById('total_amount');
    const amountInWordsField = document.getElementById('amount_in_words');
    const discountField = document.getElementById('discount');
    console.log(discountField);

    if (subtotalField) subtotalField.value = total;
    totalForWords = Math.round(total - (parseFloat(discountField.value) || 0));
    if (totalField) totalField.value = totalForWords > 0 ? totalForWords : 0;
    if (amountInWordsField) amountInWordsField.value = numberToWords
                                                            .toWords(totalForWords)
                                                            .replace(/-/g, ' ')  // remove hyphen
                                                            .toUpperCase() + ' DOLLARS ONLY';      // uppercase
}

 $(document).on('change', '#invoice_type' ,function () {
    if ($(this).val() === 'recurring') {
        $('#interval_wrapper').show();
    } else {
        $('#interval_wrapper').hide();
    }
});

// Auto-generate invoice title when project or invoice_date changes
function generateInvoiceTitle() {
    const projectSelect = document.getElementById('project_id');
    const invoiceDateInput = document.getElementById('invoice_date');
    const invoiceTitleInput = document.getElementById('invoice_title');

    if (!projectSelect || !invoiceDateInput || !invoiceTitleInput) {
        return;
    }

    const selectedOption = projectSelect.options[projectSelect.selectedIndex];
    const shortCode = selectedOption ? selectedOption.getAttribute('data-short-code') : null;
    const invoiceDate = invoiceDateInput.value;

    if (!shortCode || !invoiceDate) {
        return;
    }

    // Parse date and format month name and year
    const date = new Date(invoiceDate + 'T00:00:00'); // Add time to avoid timezone issues
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    const monthName = monthNames[date.getMonth()];
    const year = date.getFullYear();

    // Format: short_code + " Invoice " + month name + year
    invoiceTitleInput.value = shortCode + ' Invoice ' + monthName + ' ' + year;
}

// Bind events
$(document).on('change', '#project_id', generateInvoiceTitle);
$(document).on('change', '#invoice_date', generateInvoiceTitle);

// Generate on page load if project and date are already selected (for edit mode)
$(document).ready(function() {
    setTimeout(generateInvoiceTitle, 100);
});



