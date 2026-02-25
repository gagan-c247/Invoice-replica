const apiUrl = "/projects";
const tableBody = $("tbody");
$(document).ready(function () {
    console.log("Project JS loaded");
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
                <td>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="info">
                        <p data-bs-toggle="tooltip" title="${data.project_code || 'N/A'}"
                            class="mb-0 fw-semibold text-primary">
                            ${data.project_code || 'N/A'}
                        </p>
                        </div>
                    </div>
                </td>

                <td>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="info">
                        <p data-bs-toggle="tooltip" title="${data.short_code || 'N/A'}"
                            class="mb-0 text-uppercase fw-medium">
                            ${data.short_code || 'N/A'}
                        </p>
                        </div>
                    </div>
                </td>

                <td>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="info">
                        <p data-bs-toggle="tooltip" title="${data.project_name || 'N/A'}"
                            class="mb-0 text-capitalize fw-medium">
                            ${data.project_name || 'N/A'}
                        </p>
                        </div>
                    </div>
                </td>

                <td>
                    ${data?.client?.organization_name}
                </td>

                <td>
                    <a class="change-status"
                    href="/project/${data.id}/change-status"
                    data-bs-toggle="tooltip"
                    title="Click to ${data.status != 'active' ? 'Inactive' : 'Active'}">

                        ${
                            data.status === 'active'
                                ? "<span class='badge success'>Active</span>"
                                : "<span class='badge warning'>Inactive</span>"
                        }
                    </a>
                </td>

                <td>
                    <div class="table-action">
                        <!-- Edit -->
                        <a data-bs-toggle="tooltip"
                        title="Edit ${trimString(data.project_name ?? 'N/A', 15)}"
                        class="cat-from-button"
                        href="/projects/${data.id}/edit">

                            <span class="edit">
                                <span class="iconify"
                                    data-icon="lucide:edit"
                                    data-inline="false"></span>
                            </span>
                        </a>

                        <!-- Delete -->
                        <a data-bs-toggle="tooltip"
                        title="Delete ${trimString(data.project_name ?? 'N/A', 15)}"
                        href="javascript:void(0)"
                        onclick="deleteData(${data.id}, '${trimString(data.project_name ?? 'N/A', 15)}')">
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
        html = emptyTable(message = "No Projects Available");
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

                    // Initialize bootstrap tooltips inside modal content
                    // (important for tooltips in AJAX-loaded forms, and avoids clipping)
                    setTimeout(() => {
                        try {
                            const scope = document.querySelector("#globalModal");
                            if (!scope || typeof bootstrap === "undefined" || !bootstrap.Tooltip) return;
                            scope.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
                                const existing = bootstrap.Tooltip.getInstance?.(el);
                                if (existing) existing.dispose();
                                new bootstrap.Tooltip(el, { container: "body" });
                            });
                        } catch (e) {
                            // no-op: tooltip init should never block form usage
                        }
                    }, 50);
                },
            });
        });
}


$(document).on("input", "#short_code", function(){
    // Remove everything except letters
    this.value = this.value.replace(/[^a-zA-Z]/g, '');
});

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
        client_id: {
            required: true,
        },
        short_code: {
            required: true,
            minlength: 3,
            maxlength: 8,
            // You can add remote: true later if you want AJAX uniqueness check
        },
        project_name: {
            required: true,
            maxlength: 255,
        },
        description: {
            maxlength: 2000,     // assuming reasonable textarea limit
        },
        status: {
            required: true,
        },
        billing_type: {
            required: true,
        },
        default_sac_code: {
            maxlength: 20,
        },
        default_currency: {
            required: true,
            maxlength: 3,
            minlength: 3,       // usually currency codes are exactly 3 letters
        },
        billing_day_of_month: {
            digits: true,
            min: 1,
            max: 31,
        },
        last_invoiced_month: {
            // dateISO or custom pattern if you want stricter check
            dateISO: true,     // accepts YYYY-MM
        },
        // Booleans (checkboxes) usually don't need rules unless you want required:true
        // auto_generate_invoice: { },
        // is_billable:          { },
        // is_locked:            { },
    },

    messages: {
        client_id: {
            required: projectValidation.create_project.client_id.required,
        },
        short_code: {
            required:   projectValidation.create_project.short_code.required,
            minlength:  projectValidation.create_project.short_code.min,
            maxlength:  projectValidation.create_project.short_code.max,
            // unique message can be added if you implement remote validation
        },
        project_name: {
            required:  projectValidation.create_project.project_name.required,
            maxlength: projectValidation.create_project.project_name.max,
        },
        description: {
            maxlength: "Description cannot exceed 2000 characters.",
            // or use lang file if you add it: projectValidation.create_project.description.max
        },
        status: {
            required: projectValidation.create_project.status.required,
        },
        billing_type: {
            required: projectValidation.create_project.billing_type.required,
        },
        default_sac_code: {
            maxlength: projectValidation.create_project.default_sac_code.max,
        },
        default_currency: {
            required:  projectValidation.create_project.default_currency.required,
            maxlength: projectValidation.create_project.default_currency.size,
            minlength: "Currency code must be exactly 3 characters (e.g. USD, EUR)",
        },
        billing_day_of_month: {
            digits: "Please enter a valid day number (1–31)",
            min:    projectValidation.create_project.billing_day_of_month.min,
            max:    projectValidation.create_project.billing_day_of_month.max,
        },
        last_invoiced_month: {
            dateISO: "Please enter a valid month in YYYY-MM format",
        },
    }
});
}
