const apiUrl = "/clients";
const tableBody = $("tbody");
$(document).ready(function () {
    console.log("Client JS loaded");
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
                <!-- Name -->
                <td>
                    <div class="d-flex gap-3">
                        <div class="info">
                            <p data-bs-toggle="tooltip"
                            title="${data.name ?? 'N/A'}"
                            class="text-capitalize">
                                ${data.name ? trimString(data.name, 30) : 'N/A'}
                            </p>
                        </div>
                    </div>
                </td>

                <!-- Phone Number -->
                <td>
                    <span data-bs-toggle="tooltip"
                        title="${data.phone ?? 'N/A'}">
                        ${data.phone ?? 'N/A'}
                    </span>
                </td>

                <!-- Email -->
                <td>
                    <span data-bs-toggle="tooltip"
                        title="${data.email ?? 'N/A'}">
                        ${data.email ?? 'N/A'}
                    </span>
                </td>

                <!-- Status -->
                <td>
                    <a class="change-status"
                    href="/client/${data.id}/change-status"
                    data-bs-toggle="tooltip"
                    title="Click to ${data.status === 'active' ? 'Inactive' : 'Active'}">

                        ${
                            data.status === 'active'
                                ? "<span class='badge success'>Active</span>"
                                : "<span class='badge warning'>Inactive</span>"
                        }
                    </a>
                </td>

                <!-- Created At -->
                <td>
                    ${data.created_at
                        ? new Date(data.created_at).toISOString().split('T')[0]
                        : 'N/A'}
                </td>
                <td>
                    <div class="table-action">

                        <!-- Edit -->
                        <a data-bs-toggle="tooltip"
                            title="Edit ${trimString(data.name ?? 'N/A', 15)}"
                            class="cat-from-button"
                            href="/clients/${data.id}/edit">

                            <span class="edit">
                                <span class="iconify"
                                        data-icon="lucide:edit"
                                        data-inline="false"></span>
                            </span>
                        </a>

                        <!-- Delete -->
                        <a data-bs-toggle="tooltip"
                            title="Delete ${trimString(data.name ?? 'N/A', 15)}"
                            href="javascript:void(0)"
                            onclick="deleteData(${data.id}, '${trimString(data.name ?? 'N/A', 15)}')">

                            <span class="delete">
                                <span class="iconify"
                                        data-icon="mi:delete"
                                        data-inline="false"></span>
                            </span>
                        </a>
                    </div>
                </td>
            </tr>

            `;

        });
    } else {
        html = emptyTable(message = "No Client Available");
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
            name: {
                required: true,
                maxlength: 100,
                minlength: 3,
                noSpecialChars: true,
            },
            business_number: {
                maxlength: 50,
            },
            email: {
                required: true,
                email: true,
                maxlength: 150,
            },
            phone: {
                required: true,
                maxlength: 10,
                digits: true,
            },
            address_line_1: {
                required: true,
                maxlength: 255,
            },
            address_line_2: {
                maxlength: 255,
            },
            city: {
                required: true,
                maxlength: 100,
                noSpecialChars: true,
            },
            state: {
                required: true,
                maxlength: 100,
                noSpecialChars: true,
            },
            country: {
                required: true,
                maxlength: 100,
                noSpecialChars: true,
            },
            postal_code: {
                maxlength: 20,
            },
            status: {
                required: true,
            },
            notes: {
                maxlength: 500,
            },
        },

        messages: {
            name: {
                required: clientValidation.create_client.name.required,
                maxlength: clientValidation.create_client.name.maxlength,
                minlength: clientValidation.create_client.name.minlength,
            },
            business_number: {
                maxlength: clientValidation.create_client.business_number.maxlength,
            },
            email: {
                required: clientValidation.create_client.email.required,
                email: clientValidation.create_client.email.email,
                maxlength: clientValidation.create_client.email.maxlength,
            },
            phone: {
                required: clientValidation.create_client.phone.required,
                maxlength: clientValidation.create_client.phone.maxlength,
                digits: clientValidation.create_client.phone.digits,
            },
            address_line_1: {
                required: clientValidation.create_client.address_line_1.required,
                maxlength: clientValidation.create_client.address_line_1.maxlength,
            },
            city: {
                required: clientValidation.create_client.city.required,
                maxlength: clientValidation.create_client.city.maxlength,
            },
            state: {
                required: clientValidation.create_client.state.required,
                maxlength: clientValidation.create_client.state.maxlength,
            },
            country: {
                required: clientValidation.create_client.country.required,
                maxlength: clientValidation.create_client.country.maxlength,
            },
            status: {
                required: clientValidation.create_client.status.required,
            },
            notes: {
                maxlength: clientValidation.create_client.notes.maxlength,
            },
        },
    });
}
