// Invoice Form JavaScript for PDF-style form
let itemIndex = 1;

$(document).ready(function() {
    console.log("Invoice Form JS loaded");
    
    // Initialize form validation
    updateInvoiceFormValidation();
    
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
    calculateTotals();
    
    // Generate invoice title on page load if project and date are set
    setTimeout(function() {
        generateInvoiceTitle();
    }, 100);
});

/**
 * Load client data when project is selected
 */
function loadClientData() {
    const projectId = $('#project_id').val();
    const selectedOption = $('#project_id option:selected');
    const clientId = selectedOption.data('client-id');
    
    if (!clientId || !clientsData || !clientsData[clientId]) {
        $('#clientDetails').hide();
        $('#clientPlaceholder').show();
        return;
    }
    
    const client = clientsData[clientId];
    
    // Populate client details
    $('#clientName').text(client.name || '');
    $('#clientAddress').text(client.address || '');
    $('#clientEmail').text(client.email || '');
    $('#clientPhone').text(client.phone || '');
    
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
    
    if (shortCode && invoiceDate) {
        invoiceTitleInput.value = shortCode + ' Invoice ' + monthName + ' ' + year;
    } else {
        invoiceTitleInput.value = 'Invoice ' + monthName + ' ' + year;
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
    const tableBody = document.getElementById('lineItemsBody');
    
    const row = `
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top;">
                <input type="text"
                       name="invoice_items[${itemIndex}][description]"
                       class="pdf-form-input"
                       required
                       placeholder="Item description"
                       style="font-weight: bold;">
            </td>
            <td style="padding: 8px; border-bottom: 1px solid #eee; vertical-align: top; text-align: right; position: relative;">
                <div style="display: inline-block; position: relative; width: 100%;">
                    <input type="number"
                           step="0.01"
                           name="invoice_items[${itemIndex}][amount]"
                           class="pdf-form-input item-amount"
                           required
                           onkeyup="calculateTotals()"
                           placeholder="0.00"
                           style="text-align: right; width: calc(100% - 25px);">
                    <button type="button"
                            class="btn btn-sm btn-danger"
                            onclick="removeLineItem(this)"
                            title="Remove item"
                            style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); padding: 2px 6px; font-size: 10px; opacity: 0.2; transition: opacity 0.3s; background: transparent; border: none; color: #dc3545; display: none;"
                            onmouseover="this.style.opacity='1'; this.style.display='inline-block';"
                            onmouseout="this.style.opacity='0.2';">
                        <span class="iconify" data-icon="material-symbols:check-indeterminate-small-rounded" data-inline="false"></span>
                    </button>
                </div>
            </td>
        </tr>
    `;
    
    tableBody.insertAdjacentHTML('beforeend', row);
    itemIndex++;
}

/**
 * Remove a line item row
 */
function removeLineItem(btn) {
    const row = btn.closest('tr');
    const tbody = document.getElementById('lineItemsBody');
    
    // Don't allow removing the last row
    if (tbody.children.length > 1) {
        row.remove();
        calculateTotals();
    }
}

/**
 * Calculate totals (subtotal, discount, total, amount in words)
 */
function calculateTotals() {
    let subtotal = 0;
    
    // Calculate subtotal from all line items
    document.querySelectorAll('.item-amount').forEach(input => {
        const amount = parseFloat(input.value) || 0;
        subtotal += amount;
    });
    
    // Get discount
    const discountField = document.getElementById('discount');
    const discount = parseFloat(discountField.value) || 0;
    
    // Calculate total
    const total = Math.max(0, subtotal - discount);
    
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
    
    if (totalDisplay) totalDisplay.textContent = Math.round(total).toLocaleString();
    if (totalInput) totalInput.value = total.toFixed(2);
    
    const amountInWordsSuffix = ' (excluding transaction charges)';
    // Convert to words
    if (typeof numberToWords !== 'undefined' && amountInWordsDisplay && amountInWordsInput) {
        const totalRounded = Math.round(total);
        const words = numberToWords.toWords(totalRounded)
            .replace(/-/g, ' ')  // remove hyphen
            .toUpperCase() + ' USD ONLY' + amountInWordsSuffix;
        
        amountInWordsDisplay.textContent = words;
        amountInWordsInput.value = words;
    } else {
        const zeroWords = 'ZERO USD ONLY' + amountInWordsSuffix;
        if (amountInWordsDisplay) amountInWordsDisplay.textContent = zeroWords;
        if (amountInWordsInput) amountInWordsInput.value = zeroWords;
    }
}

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
        },
        errorPlacement: function(error, element) {
            error.addClass('text-danger');
            error.insertAfter(element);
        },
        submitHandler: function(form) {
            // Form will submit normally
            return true;
        }
    });
}
