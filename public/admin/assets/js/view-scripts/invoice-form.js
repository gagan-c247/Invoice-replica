// Invoice Form JavaScript for PDF-style form
let itemIndex = 1;

$(document).ready(function() {
    console.log("Invoice Form JS loaded");
    // console.log($('.line-item-row').length);

    $('#lineItemsBody .line-item-row').each(function (index) {
        let editorID = `item-description-${index}`;
        // console.log("Initializing CKEditor for:", editorID);
        // console.log(index);

        initializeCKEditor(editorID);
    });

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
            $('#billable_date_wrapper').show();
            $('#interval').prop('required', true);
        } else {
            $('#interval_wrapper').hide();
            $('#billable_date_wrapper').hide();
            $('#interval').prop('required', false);
        }
    });

    // Initialize calculations
    // if(editable == '1') {
    //     calculateTotals1();
    // }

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

        let value = $(this).val();

        if (value && value.toString().length >= 8) {
            e.preventDefault();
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
        $('#subtotalDisplay').text(formatUSD(subtotal, true));

        let discount = formatAmount($('#discount').val());
        discount = discount.replace(/[^0-9.]/g, '');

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
                toastr.warning('Discount cannot be greater than or equal to subtotal.', 'Warning', { iconClass: "warning", timeOut: 3000 });
            }
        } else {
            $('#discount').removeClass('is-invalid');
        }
        console.log(discount);
        // alert( subtotal, discount);

        const total = (subtotal - discount).toFixed(2);

        $('#total_amount').val(total);
        $('#totalDisplay').text(formatUSD(total,true));

        // Discount Note handling
        if (discount > 0) {
            $('#discount_note').prop('disabled', false);
            $('#discount_note').attr('placeholder', 'e.g. Loyalty discount, Promotional offer…');
        } else {
            $('#discount_note').val('');
            $('#discount_note').prop('disabled', true);
            $('#discount_note').attr('placeholder', 'Add discount amount first');
        }

        // Update the discount display value in the totals card
        if ($('#discountDisplay').length) {
            const discountNum = parseFloat(discount) || 0;
            $('#discountDisplay').text(discountNum > 0 ? '-' + formatUSD(discountNum, true) : '-$0.00');
        }

        const amountInWordsSuffix = ' (excluding transaction charges)';
        const amountInWordsDisplay = document.getElementById('amountInWordsDisplay');
        const amountInWordsInput = document.getElementById('amount_in_words');
        // const numberToWords = total;

        // Convert to words
        if (typeof numberToWords !== 'undefined' && amountInWordsDisplay && amountInWordsInput) {
            const totalRounded = Math.round(total);
            const words = numberToWords.toWords(totalRounded)
                .replace(/-/g, ' ')  // remove hyphen
                .replace(/,/g, ' ')  // remove comma
                .replace(/\b\w/g, char => char.toUpperCase())  + ' Dollars Only' + amountInWordsSuffix;

            amountInWordsDisplay.textContent = words;
            amountInWordsInput.value = words;

        } else {
            const zeroWords = 'Zero Dollars Only' + amountInWordsSuffix;
            if (amountInWordsDisplay) amountInWordsDisplay.textContent = zeroWords;
            if (amountInWordsInput) amountInWordsInput.value = zeroWords;
        }
    };


    function formatUSD(value, withSymbol = true) {
        if (!value) return '';
        console.log("Formatting value:", value);
        // remove anything except numbers & dot
        let cleaned = value.toString().replace(/[^0-9.]/g, '');

        if (cleaned === '' || isNaN(cleaned)) return '';

        let number = parseFloat(cleaned);

        return number.toLocaleString('en-US', {
            style: withSymbol ? 'currency' : 'decimal',
            currency: 'USD',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function formatAmount(value, withSymbol = false) {
        if (!value) return '';

        // clean value
        let cleaned = value.toString().replace(/[^0-9.]/g, '');

        if (cleaned === '' || isNaN(cleaned)) return '';

        let number = parseFloat(cleaned);

        let isInteger = Number.isInteger(number);

        let formatted = number.toLocaleString('en-US', {
            minimumFractionDigits: isInteger ? 0 : 2,
            maximumFractionDigits: 2
        });

        return withSymbol ? `$${formatted}` : formatted;
    }

    // ===============================
    // Show / hide delete buttons based on total row count.
    // Visible when 2+ rows exist; hidden (visibility:hidden) when only 1 remains.
    // ===============================
    function refreshDeleteButtons() {
        const rows = $('.line-item-row');
        const count = rows.length;
        rows.find('.li-remove-btn').css('visibility', count > 1 ? 'visible' : 'hidden');

        // Re-number the index badges to stay sequential after any removal
        rows.each(function (i) {
            $(this).find('.li-index-badge').text(i + 1);
        });
    }

    // ===============================
    // Add New Row Validation
    // ===============================
    window.addLineItem = function () {

        const rowCount = $('.line-item-row').length;
        const lastRow  = $('.line-item-row').last();
        const desc     = editors[rowCount - 1]?.getData() ?? '';
        const amount   = lastRow.find('.item-amount-1').val();

        if (desc.trim() === '' || amount === '') {
            toastr.warning(
                'Please fill in the current description and amount before adding a new row.',
                'Warning',
                { iconClass: 'warning', timeOut: 3000 }
            );
            return;
        }

        const newRow = `
        <div class="line-item-row border-top" data-row="${rowCount}">

            <div class="li-col-idx">
                <span class="li-index-badge">${rowCount + 1}</span>
            </div>

            <div class="li-col-desc">
                <textarea
                    name="invoice_items[${rowCount}][description]"
                    class="form-control item-description item-description-${rowCount}"
                    id="item-description-${rowCount}"
                    rows="5"
                    required></textarea>
            </div>

            <div class="li-col-amount input-wrapper-2">
                <div class="li-amount-wrap">
                    <span class="li-currency-prefix">$</span>
                    <input type="text"
                        id="amount-${rowCount}"
                        name="invoice_items[${rowCount}][amount]"
                        class="form-control item-amount-1 li-amount-input"
                        placeholder="0.00"
                        required>
                </div>
            </div>

            <div class="li-col-action">
                <button type="button"
                    class="btn li-remove-btn"
                    onclick="removeLineItem(this)"
                    data-bs-toggle="tooltip"
                    title="Remove this row">
                    <span class="iconify" data-icon="mdi:trash-can-outline" data-inline="false" style="font-size:18px;"></span>
                </button>
            </div>

        </div>`;

        $('.line-item-row').last().after(newRow);
        initializeCKEditor(`item-description-${rowCount}`);
        $('[data-bs-toggle="tooltip"]').tooltip();

        refreshDeleteButtons();
        calculateTotals1();
    };

    // ===============================
    // Remove Row
    // ===============================
    window.removeLineItem = function (btn) {
        if ($('.line-item-row').length > 1) {
            $('.tooltip').remove();
            $(btn).closest('.line-item-row').remove();
            refreshDeleteButtons();
            calculateTotals1();
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
        // When only 1 row remains the button is already invisible — nothing to do
    };

    // Initial Load
    calculateTotals1();
    refreshDeleteButtons();   // show/hide delete buttons based on initial row count

    // Init on load
    toggleInvoiceType();
    toggleIntervalFields();
});

    function toggleInvoiceType() {
        let type = $('#invoice_type').val();

        if (type === 'recurring') {
            $('#interval_wrapper').show();
            $('#billing_dynamic_wrapper').show();
        } else {
            $('#interval_wrapper').hide();
            $('#billing_dynamic_wrapper').hide();
        }
    }

    function toggleIntervalFields() {
        let interval = $('#interval').val();

        // Hide all
        $('#weekly_section, #monthly_section, #yearly_section').addClass('d-none');

        if (interval === 'weekly') {
            $('#weekly_section').removeClass('d-none');
        }
        else if (interval === 'monthly') {
            $('#monthly_section').removeClass('d-none');
        }
        else if (interval === 'yearly') {
            $('#yearly_section').removeClass('d-none');
        }
    }

        // Events
    $('#invoice_type').on('change', function () {
        toggleInvoiceType();
    });

    $('#interval').on('change', function () {
        toggleIntervalFields();
    });



/**
 * Load client data when project is selected
 */
function loadClientData() {
    const projectId = $('#project_id').val();
    const selectedOption = $('#project_id option:selected');
    const clientId = selectedOption.data('client-id');
    console.log("Selected project ID:", projectId, "Client ID:", clientId);
    const emailContentTemplate  = editors[0]?.getData();

    if (!clientId || !clientsData || !clientsData[clientId]) {
        $('#clientDetails').hide();
        $('#clientPlaceholder').show();
        return;
    }

    const client = clientsData[clientId];

    const updatedEmailContentTemplate = emailContentTemplate.replace('[Client Name]', client.organization_name || '');
    editors[0].setData(updatedEmailContentTemplate);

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
 * Generate invoice title from selected project + invoice date.
 * Updates: hidden input (#invoice_title), visible display input (#invoice_title_display),
 * and the centred heading (#invoiceTitleHeading).
 */
function generateInvoiceTitle() {
    const projectSelect    = document.getElementById('project_id');
    const invoiceDateInput = document.getElementById('invoice_date');
    const hiddenTitleInput = document.getElementById('invoice_title');         // submitted value
    const displayTitleInput = document.getElementById('invoice_title_display'); // editable field
    const titleHeading     = document.getElementById('invoiceTitleHeading');   // centred <h3>

    if (!projectSelect || !invoiceDateInput || !hiddenTitleInput) return;

    const MONTH_NAMES = ['January','February','March','April','May','June',
                         'July','August','September','October','November','December'];

    const invoiceDate = invoiceDateInput.value;
    const date        = invoiceDate ? new Date(invoiceDate + 'T00:00:00') : new Date();
    const monthName   = MONTH_NAMES[date.getMonth()];
    const year        = date.getFullYear();

    const titleText = 'Invoice - ' + monthName + ' ' + year;

    // 1. Hidden input (submitted to server)
    hiddenTitleInput.value = titleText;

    // 2. Visible editable input on the right panel
    if (displayTitleInput) displayTitleInput.value = titleText;

    // 3. Centred heading above the meta section
    if (titleHeading) titleHeading.textContent = titleText;

    // 4. Sync email subject
    const emailSubjectInput = document.getElementById('email_subject');
    if (emailSubjectInput) emailSubjectInput.value = titleText;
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

        errorPlacement: function (error, element) {
            // console.log(element);
            if(element.closest('.input-wrapper-2').length) {
                element.closest('.input-wrapper-2').append(error);
            }else if(element.closest('.project-select2-wrap').length) {
                element.closest('.project-select2-wrap').append(error);
             }
            else {
                // error.insertAfter(element);
                element.append(error);
            }
        },

        // highlight: function (element) {
        //     $(element).addClass('is-invalid');
        // },

        // unhighlight: function (element) {
        //     $(element).removeClass('is-invalid');
        // }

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


$(document).on('change','#discount_allowed', function () {
    if ($(this).is(':checked')) {
        $('.discount-row').show();
        $('#discount').prop('disabled', false);
        $('#discount_note').prop('disabled', false);
    } else {
        $('#discount').val('').prop('disabled', true);
        $('#discount_note').val('').prop('disabled', true);
        calculateTotals1();
        $('.discount-row').hide();
    }
});


// Year list filter

    function getDaysInMonth(month) {
        month = parseInt(month);

        if ([4, 6, 9, 11].includes(month)) return 30;
        if (month === 2) return 28; // safe for leap year
        return 31;
    }

    function updateDayDropdown() {
        let month = $('select[name="yearly_month"]').val();
        let $dayDropdown = $('select[name="yearly_date"]');

        if (!month) return;

        let days = getDaysInMonth(month);

        // preserve selected value if possible
        let selected = $dayDropdown.val();

        $dayDropdown.empty().append('<option value="">Select Day</option>');

        for (let i = 1; i <= days; i++) {
            let isSelected = (i == selected) ? 'selected' : '';
            $dayDropdown.append(`<option value="${i}" ${isSelected}>${i}</option>`);
        }
    }

    // trigger on month change
    $(document).on('change', 'select[name="yearly_month"]', function () {
         updateDayDropdown();
    });


 $('#invoice_date').on('change', function () {
        let selectedDate = $(this).val();
        if (!selectedDate) return;

        let d = new Date(selectedDate);

        let day = String(d.getDate()).padStart(2, '0');
        let month = String(d.getMonth() + 1).padStart(2, '0');
        let year = String(d.getFullYear()).slice(-2);

        // ⚠️ Static sequence (since no DB access)
        let sequence = 1;
        let sequencePadded = String(sequence).padStart(2, '0');

        let invoiceNumber =  month + day + sequencePadded + year;

        $('#invoiceNumberPreview').text(invoiceNumber);
    });
