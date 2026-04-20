// Invoice Form JavaScript for PDF-style form
let itemIndex = 1;

$(document).ready(function() {
    console.log("Invoice Form JS loaded");

    var tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );

    tooltipTriggerList.map(function (
        tooltipTriggerEl
        ) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
        });

    // Initialize form validation
    updateInvoiceFormValidation();

    // Initialize Select2 for Project dropdown (PDF create-form page)
    // This page is not a modal, so we can't rely on the modal helper initializer.
    if ($.fn.select2) {
        const $project = $("#project_id");
        if ($project.length && !$project.hasClass("select2-hidden-accessible")) {
            // Get placeholder from data attribute or use default
            const placeholder = $project.data('placeholder') || "Select Project";

            $project.select2({
                closeOnSelect: true,
                placeholder: placeholder,
                allowClear: false,
                dropdownParent: $project.parent(),
            });

            // Ensure placeholder option text matches
            if ($project.find('option[value=""]').length) {
                $project.find('option[value=""]').text(placeholder);
            }

            // Search input placeholder inside dropdown
            $project.on("select2:open", function () {
                let searchInput = $(".select2-container--open .select2-search__field");
                searchInput.attr("placeholder", "Type to search...");
            });
        }
    }

    // Handle project selection to load client data
    $('#project_id').on('change', function() {
        loadClientData();
        generateInvoiceTitle();
    });

    // Handle invoice date change
    $('#invoice_date').on('change', function() {
        generateInvoiceTitle();
    });

    // Handle invoice type change
    $('#invoice_type').on('change', function() {
        if ($(this).val() === 'recurring') {
            $('#interval_wrapper').show();
            $('#interval').prop('required', true);
        } else {
            $('#interval_wrapper').hide();
            $('#interval').prop('required', false);
        }
    });

    // Initialize calculations
    if(editable == '1') {
        calculateTotals();
    }

    // Generate invoice title on page load if project and date are set
    setTimeout(function() {
        generateInvoiceTitle();
    }, 100);
});

$(document).ready(function () {

    // ===============================
    // Decimal validation for amount fields
    $(document).on('input', '.item-amount-1, #discount', function (e) {
        let value = $(this).val();

        // Remove invalid chars
        value = value.replace(/[^0-9.]/g, '');

        // Keep only first decimal point
        let firstDot = value.indexOf('.');

        console.log(firstDot);

        if (firstDot !== -1) {
            let beforeDot = value.substring(0, firstDot + 1);
            let afterDot = value.substring(firstDot + 1).replace(/\./g, '');
            // Allow only 2 digits after decimal
            afterDot = afterDot.substring(0, 2);
            value = beforeDot + afterDot;
            $(this).val(value);
        } else if (firstDot >= 1) {
            return false;
        }


        calculateTotals1();
    });

    $(document).on('keydown', '.item-amount-1, #discount', function (e) {
         // Allow: backspace, delete, tab, escape, enter, arrows
        let allowedKeys = [8, 9, 13, 27, 46, 37, 38, 39, 40];

        if (allowedKeys.includes(e.which)) {
            return;
        }

        // Allow numbers (0-9 top row)
        if (e.which >= 48 && e.which <= 57) {
            return;
        }

        // Allow numbers (numpad)
        if (e.which >= 96 && e.which <= 105) {
            return;
        }

        // Allow decimal point (.) only once
        if ((e.which === 190 || e.which === 110) && $(this).val().indexOf('.') === -1) {
            return;
        }

        // Block everything else (+ - e letters etc.)
        e.preventDefault();
    });
    // ===============================
    // Main Total Calculation
    // ===============================
    calculateTotals1 = function () {

        let subtotal = 0;

        $('.line-item-row').each(function () {
            // let desc = $(this).find('.item-description').val().trim();
            let amount = parseFloat($(this).find('.item-amount-1').val()) || 0;
            if (/*desc !== '' &&*/ amount > 0) {
                subtotal += amount;
            }
        });

        subtotal = parseFloat(subtotal).toFixed(2);

        $('#subtotal').val(subtotal);
        $('#subtotalDisplay').text(subtotal);

        let discount = parseFloat($('#discount').val()) || 0;

        // If subtotal zero then no discount
        if (parseFloat(subtotal) <= 0) {
            discount = 0;
            $('#discount').val('');
            $('#discount').prop('disabled', true);
            $('#discount').attr('placeholder', 'Add amount first');
        } else {
            $('#discount').prop('disabled', false);
            $('#discount').attr('placeholder', '');
        }

        // Discount not >= subtotal
        if (discount > 0 && discount >= parseFloat(subtotal)) {

            $('#discount').addClass('is-invalid');

            $('#discount').val('');
            discount = 0;
            // show only once after user actually touched discount
            if ($('#discount').data('changed') === true) {
                alert('Discount cannot be greater than or equal to subtotal.');
            }
        } else {
            $('#discount').removeClass('is-invalid');
        }
        console.log(discount);

        let total = (subtotal - discount).toFixed(2);

        $('#total_amount').val(total);
        $('#totalDisplay').text(total);

        // Discount Note handling
        if (discount > 0) {
            $('#discount_note').prop('disabled', false);
            $('#discount_note').attr('placeholder', 'Enter discount note');
        } else {
            $('#discount_note').val('');
            $('#discount_note').prop('disabled', true);
            $('#discount_note').attr('placeholder', 'Add discount first');
        }
    };

    // ===============================
    // Add New Row Validation
    // ===============================
    window.addLineItem = function () {

        let lastRow = $('.line-item-row').last();

        let desc = lastRow.find('.item-description').val().trim();
        let amount = lastRow.find('.item-amount-1').val();

        if (desc === '' || amount === '') {
            alert('Please fill current row first.');
            return;
        }

        let rowCount = $('.line-item-row').length;

        let newRow = `
            <tr class="line-item-row">
                <td style="padding:8px; border-bottom:1px solid #eee;">
                    <input type="text"
                        name="invoice_items[${rowCount}][description]"
                        class="form-control item-description"
                        required>
                </td>

                <td style="padding:8px; border-bottom:1px solid #eee;">
                    <input type="number"
                        name="invoice_items[${rowCount}][amount]"
                        class="form-control item-amount-1"
                        style="text-align:right;"
                        required>
                </td>

               <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: middle; text-align: center; width: 50px;">
                <button type="button"
                        class="btn btn-sm btn-danger"
                        onclick="removeLineItem(this)"
                        data-bs-toggle="tooltip"
                        title="Remove Description Raw">
                    <span class="iconify" data-icon="mdi:trash-can-outline" data-inline="false" style="font-size: 18px;"></span>
                </button>
            </td>
            </tr>
        `;

        $('.line-item-row').last().after(newRow);

         $('[data-bs-toggle="tooltip"]').tooltip();

        calculateTotals1();
    };


    // ===============================
    // Remove Row
    // ===============================
    window.removeLineItem = function (btn) {

        if ($('.line-item-row').length > 1) {
            $('.tooltip').remove();
            $(btn).closest('tr').remove();
            calculateTotals();
            $('[data-bs-toggle="tooltip"]').tooltip();
        } else {
            alert('At least one row required.');
        }
    };

    // Initial Load
    calculateTotals();

});


/**
 * Load client data when project is selected
 */
function loadClientData() {
    const projectId = $('#project_id').val();
    const selectedOption = $('#project_id option:selected');
    const clientId = selectedOption.data('client-id');
    const emailContentTemplate  = editorInstance.getData();


    if (!clientId || !clientsData || !clientsData[clientId]) {
        $('#clientDetails').hide();
        $('#clientPlaceholder').show();
        return;
    }

    const client = clientsData[clientId];

    const updatedEmailContentTemplate = emailContentTemplate.replace('[Client Name]', client.organization_name || '');
    editorInstance.setData(updatedEmailContentTemplate);

    // Populate client details
    $('#clientName').text(client.organization_name || '');
    $('#clientAddress').html( client.address ? '<b>Address : </b>'+ client.address : '');
    $('#clientEmail').html(client.email ? '<b>Email : </b>'+ client.email : '');
    $('#clientPhone').html(client.phone ? '<b>Phone : </b>'+ client.phone : '');

    $('#clientPlaceholder').hide();
    $('#clientDetails').show();

    // Also populate SAC code if project has default_sac_code
    // This would require project data to be passed, but for now we'll leave it manual
}

/**
 * Generate invoice title: default "Invoice Month Year" or "{short_code} Invoice Month Year" when project selected
 */
function generateInvoiceTitle() {
    const projectSelect = document.getElementById('project_id');
    const invoiceDateInput = document.getElementById('invoice_date');
    const invoiceTitleInput = document.getElementById('invoice_title');
    const invoiceTitleDisplay = document.getElementById('invoiceTitleDisplay');
    const invoiceTitleHeading = document.getElementById('invoiceTitleHeading');

    if (!projectSelect || !invoiceDateInput || !invoiceTitleInput) {
        return;
    }

    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];

    const invoiceDate = invoiceDateInput.value;
    const date = invoiceDate
        ? new Date(invoiceDate + 'T00:00:00')
        : new Date();
    const monthName = monthNames[date.getMonth()];
    const year = date.getFullYear();

    const selectedOption = projectSelect.options[projectSelect.selectedIndex];
    const shortCode = selectedOption ? selectedOption.getAttribute('data-short-code') : null;

    let titleText = '';
    if (shortCode && invoiceDate) {
        titleText = shortCode + ' Invoice ' + monthName + ' ' + year;
        invoiceTitleInput.value = titleText;
    } else {
        titleText = 'Invoice ' + monthName + ' ' + year;
        invoiceTitleInput.value = titleText;
    }

    // Update the centered display heading (always visible, same as input field)
    if (invoiceTitleDisplay && invoiceTitleHeading) {
        invoiceTitleHeading.textContent = titleText;
        invoiceTitleDisplay.style.display = 'block';
    }

    // Sync email subject to match invoice title (editable by user)
    const emailSubjectInput = document.getElementById('email_subject');
    if (emailSubjectInput) {
        emailSubjectInput.value = invoiceTitleInput.value;
    }
}

/**
 * Add a new line item row
 */
function addLineItem() {
    return;
    const tableBody = document.getElementById('lineItemsBody');

    const row = `
        <tr class="line-item-row">
            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                <input type="text"
                       name="invoice_items[${itemIndex}][description]"
                       class="form-control item-description"
                       required
                       />
            </td>
            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top; text-align: right;">
                <input type="number"
                       step="0.01"
                       name="invoice_items[${itemIndex}][amount]"
                       class="form-control item-amount"
                       required
                       onkeyup="calculateTotals()"
                       style="text-align: right; width: 100%;">
            </td>
            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: middle; text-align: center; width: 50px;">
                <button type="button"
                        class="btn btn-sm btn-danger"
                        onclick="removeLineItem(this)"
                        data-bs-toggle="tooltip"
                        title="Remove Description Raw"
                        style="padding: 6px 10px; font-size: 14px; background: #dc3545; border: 1px solid #dc3545; color: #fff; border-radius: 4px; cursor: pointer; transition: all 0.3s; min-width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
                        onmouseover="this.style.background='#c82333'; this.style.borderColor='#c82333';"
                        onmouseout="this.style.background='#dc3545'; this.style.borderColor='#dc3545';">
                    <span class="iconify" data-icon="material-symbols:check-indeterminate-small-rounded" data-inline="false" style="font-size: 18px;"></span>
                </button>
            </td>
        </tr>
    `;

    tableBody.insertAdjacentHTML('beforeend', row);

    // Initialize Bootstrap tooltip for the newly added remove button
    const newRow = tableBody.lastElementChild;
    const newRemoveButton = newRow.querySelector('[data-bs-toggle="tooltip"]');
    if (newRemoveButton && typeof bootstrap !== 'undefined') {
        new bootstrap.Tooltip(newRemoveButton);
    }

    itemIndex++;
}

/**
 * Remove a line item row
 */
function removeLineItem(btn) {
    const row = $(btn).closest('tr');
    const tbody = document.getElementById('lineItemsBody');

    // Don't allow removing the last row
    if (tbody.children.length > 1) {
        row.find('[data-bs-toggle="tooltip"]').tooltip('dispose');
        row.remove();
        calculateTotals();
    } else {
        toastr.error(
            'At least one line item is required.',
            "Error",
            { iconClass: "error", timeOut: 3000 }
        );

    }
}

/**
 * Calculate totals (subtotal, discount, total, amount in words)
 */
function calculateTotals(functionRepeat = 0) {

    return;
    if(functionRepeat > 1) {
        console.log("returning false");

        return 0;
    }
    let subtotal = 0;

    // Calculate subtotal from all line items
    // document.querySelectorAll('.item-amount').forEach(input => {
    //     const amount = parseFloat(input.value) || 0;
    //     subtotal += amount;
    // });
    document.querySelectorAll('.item-amount').forEach(input => {
        let value = input.value;

        //sanitize decimal input
        // value = value.replace(/[^0-9]/g, '');

        // const parts = value.split('.');
        // if (parts.length > 2) {
        //     value = parts[0] + '.' + parts[1];
        // }

        input.value = value; // update cleaned value

        const amount = parseFloat(value) || 0;
        subtotal += amount;
    });



    // Get discount
    const discountField = document.getElementById('discount');
    const discountNoteInput = document.getElementById('discount_note');
    let discount;
    console.log("Calculating totals... Subtotal:", subtotal, "Discount Field Value:", discountField ? discountField.value : 'N/A');
    if(discountField) {
        discount = parseFloat(discountField.value) || 0;
    }else{
        discount = null;
    }

    // Calculate total
    const total = Math.round(Math.max(0, subtotal - discount));

    // Update display fields
    const subtotalDisplay = document.getElementById('subtotalDisplay');
    const subtotalInput = document.getElementById('subtotal');
    const discountDisplay = document.getElementById('discountDisplay');
    const discountRow = document.getElementById('discountRow');
    const totalDisplay = document.getElementById('totalDisplay');
    const totalInput = document.getElementById('total_amount');
    const amountInWordsDisplay = document.getElementById('amountInWordsDisplay');
    const amountInWordsInput = document.getElementById('amount_in_words');

    if (subtotalDisplay) subtotalDisplay.textContent = subtotal.toFixed(2);
    if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);

    if (discount > 0) {
        if (discountDisplay) discountDisplay.textContent = discount.toFixed(2);
        if (discountRow) discountRow.style.display = '';
    } else {
        if (discountRow) discountRow.style.display = 'none';
    }


    if (total == 0 && discount == 0) {
        console.log("Calculating totals on page load... else part");

        // alert('Discount cannot be greater than or equal to the total amount.');
        swal(
            'Error!',
            'Discount cannot be greater than or equal to the total amount!',
            'error'
        );
        // Reset discount
        discountField.value = '';
        discountNoteInput.value = '';
        discountNoteInput.setAttribute('disabled', true);
        functionRepeat++;
        calculateTotals(functionRepeat); // Recalculate totals after resetting discount
        return; // stop further calculation
    }


    if (totalDisplay) totalDisplay.textContent = Math.round(total).toLocaleString();
    if (totalInput) totalInput.value = total.toFixed(2);




    const amountInWordsSuffix = ' (excluding transaction charges)';
    // Convert to words
    if (typeof numberToWords !== 'undefined' && amountInWordsDisplay && amountInWordsInput) {
        const totalRounded = Math.round(total);
        const words = numberToWords.toWords(totalRounded)
            .replace(/-/g, ' ')  // remove hyphen
            .replace(/,/g, ' ')  // remove comma
            .replace(/\b\w/g, char => char.toUpperCase())  + ' Dollars Only' + amountInWordsSuffix;

        amountInWordsDisplay.textContent = words;
        amountInWordsInput.value = words;

        console.log("Amount in words updated:", words);
    } else {
        const zeroWords = 'Zero Dollars Only' + amountInWordsSuffix;
        if (amountInWordsDisplay) amountInWordsDisplay.textContent = zeroWords;
        if (amountInWordsInput) amountInWordsInput.value = zeroWords;
    }

      //  Rule 1: Prevent discount if total is 0
    if (total <= 0) {
        discountField.value = '';
        discountField.setAttribute('disabled', true);
        discountNoteInput.value = '';
        discountNoteInput.setAttribute('disabled', true);
        return;
    } else {
        discountField.removeAttribute('disabled');
    }

    // Rule 2: If discount is empty or 0 → disable note
    if (!discount || discount <= 0) {
        discountNoteInput.value = '';
        discountNoteInput.setAttribute('disabled', true);
    } else {
        discountNoteInput.removeAttribute('disabled');
    }




}

document.addEventListener('DOMContentLoaded', function () {
    // alert("Document loaded, calculating totals...");
    // calculateTotals();

    console.log("Calculating totals on page load...");
    let subtotal = 0;

    // Calculate subtotal from all line items
    document.querySelectorAll('.item-amount').forEach(input => {
        const amount = parseFloat(input.value) || 0;
        subtotal += amount;
    });


    // Get discount
    let discountField = document.getElementById('discount') || 0;
    const discountNoteInput = document.getElementById('discount_note');
    const discount = Math.round(discountField) || 0;
    const total = Math.max(0, subtotal - discount);;
    //  Rule 1: Prevent discount if total is 0
    if (total <= 0) {
        discountField.value = '';
        discountField.setAttribute('disabled', true);
        discountNoteInput.value = '';
        discountNoteInput.setAttribute('disabled', true);
        return;
    } else {
        discountField.removeAttribute('disabled');
    }

    // Rule 2: If discount is empty or 0 → disable note
    if (!discount || discount <= 0) {
        discountNoteInput.value = '';
        discountNoteInput.setAttribute('disabled', true);
    } else {
        discountNoteInput.removeAttribute('disabled');
    }
});

/**
 * Initialize form validation
 */
function updateInvoiceFormValidation() {
    $('#invoiceForm').validate({
        rules: {
            project_id: {
                required: true,
            },
            invoice_date: {
                required: true,
                date: true,
            },
            'invoice_items[0][description]': {
                required: true,
            },
            'invoice_items[0][amount]': {
                required: true,
                number: true,
                min: 0,
            },
            status: {
                required: true,
            },
            invoice_type: {
                required: true,
            },
            interval: {
                required: function() {
                    return $('#invoice_type').val() === 'recurring';
                }
            }
        },
        messages: {
            project_id: {
                required: invoiceValidation.create_invoice?.project_id?.required || 'Please select a project.',
            },
            invoice_date: {
                required: invoiceValidation.create_invoice?.invoice_date?.required || 'Invoice date is required.',
            },
            'invoice_items[0][description]': {
                required: 'Item description is required.',
            },
            'invoice_items[0][amount]': {
                required: 'Item amount is required.',
                number: 'Item amount must be a valid number.',
                min: 'Item amount must be greater than or equal to 0.',
            },
            status: {
                required: invoiceValidation.create_invoice?.status?.required || 'Status is required.',
            },
            invoice_type: {
                required: 'Invoice type is required.',
            },
            interval: {
                required: 'Interval is required for recurring invoices.',
            }
        }
    });
}

$(document).on('keydown', '.item-description,.item-amount', function (e) {
    if ( e.key === 'Enter') {
        e.preventDefault(); // Prevent default select all
        addLineItem();
        $('.line-item-row:last .item-description').focus();
    }
});


$(document).on('click', '.date-field', function () {
    this.showPicker();
});
