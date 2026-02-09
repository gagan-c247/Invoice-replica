const apiUrl = "/banks";
const tableBody = $("tbody");
$(document).ready(function () {
    console.log("Bank JS loaded");
    // Show loading message initially
    tableBody.html(tableLoader());
    fetchDataAndPopulate();
    initializeCatForm();
    // Initialize validation and submit for inline form above listing
    updateCatValidation();
    submitDataForm();
    // Create button scrolls to form (form is on page, not in modal)
    $(".bank-create-button").on("click", function (e) {
        e.preventDefault();
        document.getElementById("bankFormSection").scrollIntoView({ behavior: "smooth" });
    });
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
                <!-- Bank Name -->
                <td>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="info">
                            <p data-bs-toggle="tooltip"
                            title="${data.bank_name || 'N/A'}"
                            class="mb-0 fw-semibold text-primary">
                                ${data.bank_name || 'N/A'}
                            </p>
                        </div>
                    </div>
                </td>

                <!-- Account Holder -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.account_holder_name || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- Account Number (Masked) -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.account_number
                                ? '****' + data.account_number.slice(-4)
                                : 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- IFSC -->
                <td>
                    <div class="info">
                        <p class="mb-0 text-uppercase">
                            ${data.ifsc_code || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- SAC Code -->
                <td>
                    <div class="info">
                        <p class="mb-0">
                            ${data.sac_code || 'N/A'}
                        </p>
                    </div>
                </td>

                <!-- Swift Code -->
                <td>
                    <div class="info">
                        <p class="mb-0 text-uppercase">
                            ${data.swift_code || 'N/A'}
                        </p>
                    </div>
                </td>


                <!-- Action -->
                <td>
               <!-- Edit -->
                    <a data-bs-toggle="tooltip"
                        title="Edit ${trimString(data.bank_name ?? 'N/A', 15)}"
                        class="cat-from-button"
                        href="/banks/${data.id}/edit">

                        <span class="edit">
                            <span class="iconify"
                                data-icon="lucide:edit"
                                data-inline="false"></span>
                        </span>
                    </a>

                    <!-- Delete -->
                    <a data-bs-toggle="tooltip"
                    title="Delete ${trimString(data.bank_name ?? 'N/A', 15)}"
                    href="javascript:void(0)"
                    onclick="deleteData(${data.id}, '${trimString(data.bank_name ?? 'N/A', 15)}')">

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
    // Only bind edit links (banks/:id/edit) to open in modal; create form is inline on page
    $(".cat-from-button")
        .off("click")
        .click(function (e) {
            let url = $(this).attr("href");
            if (!url || url.indexOf("/edit") === -1) return;
            e.preventDefault();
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
            bank_name: {
                required: true,
                maxlength: 255,
            },
            bank_address: {
                required: true,
            },
            account_holder_name: {
                required: true,
                maxlength: 255,
            },
            account_holder_address: {
                required: true,
            },
            account_number: {
                required: true,
                maxlength: 50,
                digits: true, // assuming numeric account numbers
            },
            ifsc_code: {
                required: true,
                maxlength: 20,
            },
            sac_code: {
                required: true,
                maxlength: 50,
            },
            swift_code: {
                required: true,
                maxlength: 50,
            },
        },

        messages: {
            bank_name: {
                required: bankValidation.create_bank.bank_name.required,
                maxlength: bankValidation.create_bank.bank_name.max,
            },
            bank_address: {
                required:
                    bankValidation.create_bank.bank_address?.required ||
                    "Bank address is required",
            },
            account_holder_name: {
                required: bankValidation.create_bank.account_holder_name.required,
                maxlength: bankValidation.create_bank.account_holder_name.max,
            },
            account_holder_address: {
                required:
                    bankValidation.create_bank.account_holder_address?.required ||
                    "Account holder address is required",
            },
            account_number: {
                required: bankValidation.create_bank.account_number.required,
                maxlength: bankValidation.create_bank.account_number.max,
                digits:   "Account number must contain only digits.",
            },
            ifsc_code: {
                required: bankValidation.create_bank.ifsc.required,
                maxlength: bankValidation.create_bank.ifsc.max,
            },
            sac_code: {
                required:
                    bankValidation.create_bank.sac_code?.required ||
                    "SAC code is required",
                maxlength: bankValidation.create_bank.sac_code?.max || "SAC code may not be greater than 50 characters",
            },
            swift_code: {
                required:
                    bankValidation.create_bank.swift_code?.required ||
                    "Swift code is required",
                maxlength: bankValidation.create_bank.swift_code?.max || "Swift code may not be greater than 50 characters",
            },
        }
    });
}
