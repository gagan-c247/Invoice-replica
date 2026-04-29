const apiUrl = "/invoices";
const tableBody = $("tbody");

// Bulk selection state (persists across re-renders)
const selectedInvoiceIds = new Set();

// Expose a small helper for pages that change filters/tabs
window.invoiceBulkClearSelection = function () {
    selectedInvoiceIds.clear();
    reconcileBulkSelectionUI();
};

$(document).ready(function () {
    console.log("Invoice     JS loaded");
    // Show loading message initially
    tableBody.html(tableLoader());
    fetchDataAndPopulate();
    initializeCatForm();
});

/**
 * Build a single invoice <tr> for use inside a month group.
 */
function buildInvoiceRow(data, monthIdx) {
    let statusHtml = '';
    if ($.inArray(data.status, ['draft', 'sent', 'paid']) >= 0) {
        statusHtml = `<span class="badge ${data.status}">
            ${data.status === 'sent' ? 'Sent to Owner' : data.status}
        </span>`;
    } else {
        statusHtml = `<a class="change-status" style="text-transform:capitalize;"
            href="/invoice/${data.id}/change-status"
            data-bs-toggle="tooltip"
            title="Click to mark as ${data.status === 'approved' ? 'Paid' : 'Approved'}">
            <span class="badge">${data.status}</span>
        </a>`;
    }

    let actionHtml = `<a data-bs-toggle="tooltip" target="_blank"
        title="Download ${trimString(data.invoice_number ?? 'N/A', 15)}"
        href="/invoice/pdf/${data.invoice_number}">
        <span class="edit">
            <span class="iconify" data-icon="material-symbols:picture-as-pdf" data-inline="false"></span>
        </span>
    </a>`;

    if ($.inArray(data.status, ['draft', 'sent']) >= 0) {
        actionHtml += `<a data-bs-toggle="tooltip"
            title="Edit ${trimString(data.invoice_number ?? 'N/A', 15)}"
            href="/invoices/${data.invoice_number}/edit">
            <span class="edit">
                <span class="iconify" data-icon="lucide:edit" data-inline="false"></span>
            </span>
        </a>`;
    }

    actionHtml += `<a data-bs-toggle="tooltip"
        title="Delete ${trimString(data.invoice_number ?? 'N/A', 15)}"
        href="javascript:void(0)"
        onclick="deleteInvoice(${data.id}, '${trimString(data.invoice_number ?? 'N/A', 15)}')">
        <span class="delete">
            <span class="iconify" data-icon="mi:delete" data-inline="false"></span>
        </span>
    </a>`;

    const projectName = data.project_snapshot?.project_name ?? 'N/A';
    const totalAmountRounded = Math.round(Number(data.total_amount) || 0);
    const totalAmountFormatted = (() => {
        try {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                maximumFractionDigits: 0,
            }).format(totalAmountRounded);
        } catch (e) {
            return '$' + totalAmountRounded.toLocaleString('en-US');
        }
    })();

    const invoiceId = Number(data.id);
    const isChecked = selectedInvoiceIds.has(invoiceId);
    const safeInvoiceNumber = trimString(data.invoice_number ?? 'N/A', 15);
    const invoiceType = (data.invoice_type === 'recurring') ? 'recurring' : 'one_time';
    const intervalLabel = (() => {
        if (String(data.invoice_type || '') !== 'recurring') return '-';
        const val = String(data.interval || '').trim();
        if (!val) return '-';
        const map = {
            daily: 'Daily',
            weekly: 'Weekly',
            monthly: 'Monthly',
            yearly: 'Yearly',
            fifteen_days: 'Every 15 Days',
        };
        return map[val] || val.replace(/_/g, ' ');
    })();

    return `<tr class="invoice-row month-child-${monthIdx}">
        <td>
            <div class="d-flex align-items-center justify-content-center">
                <input type="checkbox"
                       class="invoice-row-select"
                       data-id="${invoiceId}"
                       data-invoice-type="${invoiceType}"
                       data-invoice-number="${safeInvoiceNumber}"
                       ${isChecked ? 'checked' : ''}>
            </div>
        </td>
        <td>
            <p data-bs-toggle="tooltip" title="${data.invoice_number || 'N/A'}"
               class="mb-0 fw-semibold text-primary">
                ${data.invoice_number || 'N/A'}
            </p>
        </td>
        <td><p class="mb-0">${projectName}</p></td>
        <td><p class="mb-0">${data.invoice_title || 'N/A'}</p></td>
        <td>
            <p class="mb-0" style="text-transform:capitalize;">
                ${data.client_snapshot?.organization_name || 'N/A'}
            </p>
        </td>
        <td><p class="mb-0">${data.invoice_date || 'N/A'}</p></td>
        <td><p class="mb-0 fw-semibold">${totalAmountFormatted}</p></td>
        <td><p class="mb-0 fw-semibold">${data.invoice_type === 'recurring' ? 'Recurring' : 'One-time'}</p></td>
        <td><p class="mb-0">${intervalLabel}</p></td>
        <td>${actionHtml}</td>
    </tr>`;
}

/**
 * Recurring-aware delete:
 * - If invoice belongs to a recurring series with > 1 invoices, prompt:
 *   "Delete only this" vs "Delete all related"
 * - Otherwise, use existing delete logic.
 */
function deleteInvoice(id, invoiceNumber) {
    $.get(`/invoices/${id}/recurring-series`, function (info) {
        const count = Number(info?.count || 1);
        const isSeries = Boolean(info?.is_recurring_series) && count > 1;

        if (!isSeries) {
            return deleteData(id, invoiceNumber);
        }

        Swal.fire({
            title: "This invoice is part of a recurring series. What would you like to do?",
            icon: "warning",
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonText: "Delete Only This Invoice",
            denyButtonText: "Delete All Related Invoices",
            confirmButtonColor: "#3085d6",
            denyButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
        }).then((result) => {
            if (result.isConfirmed) {
                deleteData(id, invoiceNumber);
                return;
            }
            if (result.isDenied) {
                $.ajax({
                    url: `/invoices/${id}/recurring-series`,
                    method: "DELETE",
                    success: function (data) {
                        toastr.success(data.message, "Success", { iconClass: "success" });
                        reloadTable();
                    },
                    error: function (xhr) {
                        toastr.error(
                            (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) || "Failed to delete related invoices",
                            "Error",
                            { iconClass: "error", timeOut: 2000 }
                        );
                    },
                });
            }
        });
    }).fail(function () {
        // If the helper endpoint fails for any reason, fall back to normal delete.
        deleteData(id, invoiceNumber);
    });
}

/**
 * Short month-name → 0-based index map (matches PHP 'M' format).
 */
const MONTH_MAP = {
    Jan:0, Feb:1, Mar:2, Apr:3, May:4,  Jun:5,
    Jul:6, Aug:7, Sep:8, Oct:9, Nov:10, Dec:11
};

/**
 * Safely parse invoice_date into a local Date object.
 * Handles two formats produced by Laravel casts:
 *   • "YYYY-MM-DD"           — 'date' cast (no format)
 *   • "DD Mon YYYY"          — 'date:d M Y' cast  ← what this app uses
 * Returns null for missing / unparseable values.
 */
function parseInvoiceDate(value) {
    if (!value) return null;
    const str = String(value).trim();

    // Format 1: ISO-like "YYYY-MM-DD" (optionally followed by time)
    const isoMatch = str.match(/^(\d{4})-(\d{2})-(\d{2})/);
    if (isoMatch) {
        return new Date(
            parseInt(isoMatch[1], 10),
            parseInt(isoMatch[2], 10) - 1,
            parseInt(isoMatch[3], 10)
        );
    }

    // Format 2: "DD Mon YYYY"  e.g. "24 Apr 2026"  (Laravel 'date:d M Y')
    const dMonYMatch = str.match(/^(\d{1,2})\s+([A-Za-z]{3})\s+(\d{4})/);
    if (dMonYMatch) {
        const d = parseInt(dMonYMatch[1], 10);
        const m = MONTH_MAP[dMonYMatch[2]];
        const y = parseInt(dMonYMatch[3], 10);
        if (m !== undefined) return new Date(y, m, d);
    }

    return null;
}

/**
 * Populate the table with invoices grouped by month.
 */
function populateTable(response) {
    let html = "";

    if (response.data.length) {
        // ── 1. Build grouped structure ──────────────────────────────────────
        const monthGroups = {};
        const monthOrder  = [];

        response.data.forEach(function (data) {
            // Only use invoice_date — skip row if it is missing
            const date = parseInvoiceDate(data.invoice_date);
            if (!date) return;

            const monthKey = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0');
            const monthLabel = date.toLocaleString('en-US', { month: 'long', year: 'numeric' });

            if (!monthGroups[monthKey]) {
                monthGroups[monthKey] = { label: monthLabel, invoices: [] };
                monthOrder.push(monthKey);
            }
            monthGroups[monthKey].invoices.push(data);
        });

        // If every record had no invoice_date they were all skipped → show empty
        if (monthOrder.length === 0) {
            tableBody.html(emptyTable());
            return;
        }

        // ── 2. Render rows ──────────────────────────────────────────────────
        monthOrder.forEach(function (monthKey, mIdx) {
            const mGroup = monthGroups[monthKey];
            const totalCount = mGroup.invoices.length;

            html += `<tr class="month-group-row" data-month-idx="${mIdx}" style="cursor:pointer;">
                <td colspan="10">
                    <div class="d-flex align-items-center gap-2">
                        <span class="iconify month-chevron-icon" id="month-chevron-${mIdx}"
                              data-icon="mdi:chevron-down" data-inline="false"
                              style="font-size:1.25rem; transition:transform .2s;"></span>
                        <span class="month-label">${mGroup.label}</span>
                        <span class="month-count-badge ms-auto">
                            ${totalCount} Invoice${totalCount !== 1 ? 's' : ''}
                        </span>
                    </div>
                </td>
            </tr>`;

            mGroup.invoices.forEach(function (data) {
                html += buildInvoiceRow(data, mIdx);
            });
        });

    } else {
        html = emptyTable();
    }

    tableBody.html(html);

    // Reconcile bulk selection UI after re-render
    reconcileBulkSelectionUI();

    // ── 3. Collapse/expand handlers ─────────────────────────────────────────
    $(document).off('click.monthGroup').on('click.monthGroup', '.month-group-row', function () {
        const mIdx    = $(this).data('month-idx');
        const chevron = $(`#month-chevron-${mIdx}`);
        const rows    = $(`.month-child-${mIdx}`);

        if (rows.first().is(':visible')) {
            rows.hide();
            chevron.css('transform', 'rotate(-90deg)');
        } else {
            rows.show();
            chevron.css('transform', 'rotate(0deg)');
        }
    });

    initializeCatForm();
    triggerChangeStatus();
}

function getVisibleRowCheckboxes() {
    return $('.invoice-row-select');
}

function updateBulkDeleteButtonVisibility() {
    const btn = $('#bulkDeleteBtn');
    if (selectedInvoiceIds.size > 0) {
        btn.removeClass('d-none');
    } else {
        btn.addClass('d-none');
    }
}

function reconcileSelectAllState() {
    const selectAll = $('#invoiceSelectAll').get(0);
    if (!selectAll) return;

    const $checks = getVisibleRowCheckboxes();
    const total = $checks.length;
    const checked = $checks.filter(':checked').length;

    if (total === 0) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
        return;
    }

    selectAll.checked = checked === total;
    selectAll.indeterminate = checked > 0 && checked < total;
}

function reconcileBulkSelectionUI() {
    // Ensure checkbox DOM reflects our Set (important after paging/filtering)
    getVisibleRowCheckboxes().each(function () {
        const id = Number($(this).data('id'));
        $(this).prop('checked', selectedInvoiceIds.has(id));
    });
    reconcileSelectAllState();
    updateBulkDeleteButtonVisibility();
}

function openBulkDeleteConfirm() {
    const ids = Array.from(selectedInvoiceIds);
    if (ids.length === 0) return;

    const $selectedRows = getVisibleRowCheckboxes().filter(':checked');
    const recurringCount = $selectedRows.filter(function () {
        return String($(this).data('invoice-type')) === 'recurring';
    }).length;
    const oneTimeCount = ids.length - recurringCount;

    const showSeriesOption = recurringCount > 0;
    const plural = ids.length !== 1;
    const html = `
        <div style="text-align:center;">
            <div style="margin-bottom:10px;">
                <div style="font-size:14px; font-weight:700; color:#111827; margin-bottom:4px;">
                    You’re deleting <span style="padding:2px 8px; border-radius:999px; background:#fee2e2; color:#991b1b; font-weight:800;">${ids.length}</span>
                    invoice${plural ? 's' : ''}.
                </div>
                <div style="font-size:13px; color:#6b7280;">
                    This action can’t be undone.
                </div>
            </div>

            <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                <div style="flex:0 0 auto; min-width:120px; padding:8px 10px; border:1px solid #e5e7eb; border-radius:10px; background:#fff;">
                    <div style="font-size:11px; color:#6b7280; font-weight:700; letter-spacing:.3px; text-transform:uppercase;">One-time</div>
                    <div style="font-size:16px; font-weight:900; color:#111827;">${oneTimeCount}</div>
                </div>
                <div style="flex:0 0 auto; min-width:120px; padding:8px 10px; border:1px solid #e5e7eb; border-radius:10px; background:#fff;">
                    <div style="font-size:11px; color:#6b7280; font-weight:700; letter-spacing:.3px; text-transform:uppercase;">Recurring</div>
                    <div style="font-size:16px; font-weight:900; color:#111827;">${recurringCount}</div>
                </div>
            </div>

            ${showSeriesOption ? `
                <div style="border:1px solid #fde68a; background:#fffbeb; border-radius:12px; padding:10px 12px; margin:0 auto 6px; text-align:left; max-width:520px;">
                    <label style="display:flex; gap:10px; align-items:flex-start; cursor:pointer; margin:0;">
                        <input type="checkbox" id="bulkDeleteSeries" style="margin-top:3px;">
                        <span style="display:block;">
                            <span style="font-size:13px; font-weight:800; color:#92400e;">
                                Delete entire recurring series (recommended only if intended)
                            </span>
                            <div style="font-size:12px; color:#6b7280; margin-top:4px; line-height:1.35;">
                                This may delete additional invoices in the same series that aren’t selected.
                            </div>
                        </span>
                    </label>
                </div>
            ` : ``}
        </div>
    `;

    Swal.fire({
        title: "Delete invoices?",
        icon: "warning",
        html,
        showCancelButton: true,
        confirmButtonText: "Delete",
        confirmButtonColor: "#EA3535",
        cancelButtonColor: "#6c757d",
        focusCancel: true,
        preConfirm: () => {
            const series = document.getElementById('bulkDeleteSeries');
            return { delete_series: !!(series && series.checked) };
        }
    }).then((result) => {
        if (!result.isConfirmed) return;
        const payload = result.value || {};

        $.ajax({
            url: `/invoices/bulk`,
            method: "DELETE",
            data: {
                ids,
                delete_series: payload.delete_series ? 1 : 0,
            },
            success: function (data) {
                toastr.success(data.message || "Deleted successfully", "Success", { iconClass: "success" });
                selectedInvoiceIds.clear();
                reconcileBulkSelectionUI();
                reloadTable();
            },
            error: function (xhr) {
                toastr.error(
                    (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) || "Failed to delete invoices",
                    "Error",
                    { iconClass: "error", timeOut: 2500 }
                );
            },
        });
    });
}

// Bulk selection events (delegated because rows are re-rendered)
$(document).on('change', '#invoiceSelectAll', function () {
    const checked = $(this).is(':checked');
    getVisibleRowCheckboxes().each(function () {
        const id = Number($(this).data('id'));
        $(this).prop('checked', checked);
        if (checked) selectedInvoiceIds.add(id);
        else selectedInvoiceIds.delete(id);
    });
    reconcileSelectAllState();
    updateBulkDeleteButtonVisibility();
});

$(document).on('change', '.invoice-row-select', function () {
    const id = Number($(this).data('id'));
    if ($(this).is(':checked')) selectedInvoiceIds.add(id);
    else selectedInvoiceIds.delete(id);
    reconcileSelectAllState();
    updateBulkDeleteButtonVisibility();
});

$(document).on('click', '#bulkDeleteBtn', function () {
    openBulkDeleteConfirm();
});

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

    const invoiceDate = invoiceDateInput.value;

    if (!invoiceDate) {
        return;
    }

    // Parse date and format month name and year
    const date = new Date(invoiceDate + 'T00:00:00'); // Add time to avoid timezone issues
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    const monthName = monthNames[date.getMonth()];
    const year = date.getFullYear();

    // Format: "Invoice" + month name + year
    invoiceTitleInput.value = 'Invoice ' + monthName + ' ' + year;
}

// Bind events
$(document).on('change', '#project_id', generateInvoiceTitle);
$(document).on('change', '#invoice_date', generateInvoiceTitle);

// Generate on page load if project and date are already selected (for edit mode)
$(document).ready(function() {
    setTimeout(generateInvoiceTitle, 100);
});



