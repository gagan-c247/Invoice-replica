const apiUrl = "/banks";
const tableBody = $("tbody");
$(document).ready(function () {
    console.log("Bank JS loaded");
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

                <!-- Default -->
                <td>
                    ${data.is_default
                        ? `<span class="badge success">Yes</span>`
                        : `<span class="badge secondary">No</span>`
                    }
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
            bank_name: {
                required: true,
                maxlength: 255,
            },
            account_holder_name: {
                required: true,
                maxlength: 255,
            },
            account_number: {
                required: true,
                maxlength: 50,
                digits: true, // assuming numeric account numbers
            },
            ifsc: {
                required: true,
                maxlength: 20,
            },
            // Checkbox / boolean
            // is_default: { }
        },

        messages: {
            bank_name: {
                required: bankValidation.create_bank.bank_name.required,
                maxlength: bankValidation.create_bank.bank_name.max,
            },
            account_holder_name: {
                required: bankValidation.create_bank.account_holder_name.required,
                maxlength: bankValidation.create_bank.account_holder_name.max,
            },
            account_number: {
                required: bankValidation.create_bank.account_number.required,
                maxlength: bankValidation.create_bank.account_number.max,
                digits:   "Account number must contain only digits.",
            },
            ifsc: {
                required: bankValidation.create_bank.ifsc.required,
                maxlength: bankValidation.create_bank.ifsc.max,
            },
        }
    });
}
