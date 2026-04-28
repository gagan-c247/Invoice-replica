const tableBottom = $(".table-bottom");
let debounceTimeout;
const pagination = tableBottom.find(".pagination");
const goToPage = tableBottom.find(".field select").first();
const perPage = tableBottom.find(".field select").last();
const search = document.getElementById("search");
const paginationLine = tableBottom.find(".pagination-line");
var queryString = "";

function getSearchValue() {
    return (search && typeof search.value === "string") ? search.value : "";
}

function populateControls(meta) {
    // Clear existing content
    pagination.html("");
    goToPage.html("");
    perPage.html("");
    paginationLine.html("");

    paginationLine.append(`

            Showing ${meta.from} to ${meta.to} of ${meta.total} entries

    `);

    if (meta.total > 0) {
        pagination.append(`
            <li><span class="prev" ${
                meta.current_page === 1 ? "disabled" : ""
            } data-page="${meta.current_page - 1}">
                <span class="iconify" data-icon="mingcute:arrow-left-line" data-inline="false"></span>
            </span></li>
        `);

        // For pagination numbers
        const startPage = Math.max(meta.current_page - 1, 1); // Adjust this logic for page number range
        const endPage = Math.min(meta.current_page + 1, meta.last_page); // Adjust this logic for page number range

        for (let page = startPage; page <= endPage; page++) {
            pagination.append(`
                <li class="${page === meta.current_page ? "active" : ""}">
                    <span>${page.toString().padStart(2, "0")}</span>
                </li>
            `);
        }

        pagination.append(`
            <li><span class="next cursor-pointer" ${
                meta.current_page === meta.last_page ? "disabled" : ""
            } data-page="${meta.current_page + 1}">
                <span class="iconify" data-icon="mingcute:arrow-right-line" data-inline="false"></span>
            </span></li>
        `);
    }

    // Populate "Go to page" options
    for (let i = 1; i <= meta.last_page; i++) {
        goToPage.append(
            `<option value="${i}" ${
                i === meta.current_page ? "selected" : ""
            }>${i}</option>`
        );
    }

    // Populate "Per Page" options
    [10, 20, 30, 40, 100].forEach((option) => {
        perPage.append(
            `<option value="${option}" ${
                option === meta.per_page ? "selected" : ""
            }>${option}</option>`
        );
    });

    pagination.find(".prev").on("click", function () {
        if (!$(this).hasClass("disabled")) {
            const currentPage = parseInt(meta.current_page);
            const prevPage = currentPage - 1;
            fetchDataAndPopulate(
                prevPage,
                perPage.val(),
                getSearchValue(),
                $(this).attr("data-order"),
                $(this).attr("data-order-by"),
                queryString
            );
        }
    });

    pagination.find(".next").on("click", function () {
        if (!$(this).hasClass("disabled")) {
            const currentPage = parseInt(meta.current_page);
            const nextPage = currentPage + 1;
            fetchDataAndPopulate(
                nextPage,
                perPage.val(),
                getSearchValue(),
                $(this).attr("data-order"),
                $(this).attr("data-order-by"),
                queryString
            );
        }
    });

    // Handle "Go to page" change
    goToPage.off("change").on("change", function () {
        const selectedPage = $(this).val();
        fetchDataAndPopulate(
            selectedPage,
            perPage.val(),
            getSearchValue(),
            $(this).attr("data-order"),
            $(this).attr("data-order-by"),
            queryString
        );
    });

    // Handle "Per Page" change
    perPage.off("change").on("change", function () {
        const newPerPage = $(this).val();
        const currentPage = parseInt(goToPage.val(), 10);
        const totalPages = Math.ceil(meta.total / newPerPage);

        if (currentPage > totalPages) {
            goToPage.val(totalPages); // Set the current page to the last valid page
        }

        // Call the function to fetch data with the adjusted page and perPage
        fetchDataAndPopulate(
            goToPage.val(),
            newPerPage,
            getSearchValue(),
            $(this).attr("data-order"),
            $(this).attr("data-order-by"),
            queryString
        );
    });

    if(search) {
        search.oninput = () => {
            clearTimeout(debounceTimeout); // Clear the previous timeout
            if (search.value.length > 2 || search.value.length === 0) {
                debounceTimeout = setTimeout(() => {
                    fetchDataAndPopulate(
                        1,
                        perPage.val(),
                        search.value,
                        $(this).attr("data-order"),
                        $(this).attr("data-order-by"),
                        queryString
                    );
                }, 500); // Set a new timeout
            }
        };
    }
}

// Capitalize the first letter of each word in a string
function capitalize(str) {
    return str && str.charAt(0).toUpperCase() + str.slice(1);
}
$(document).ready(function () {
    $(".table-sort")
        .off("click")
        .on("click", function () {
            let currentOrder = $(this).attr("data-order");
            let newOrder = currentOrder === "asc" ? "desc" : "asc";

            $(this).attr("data-order", newOrder);
            if (newOrder === "asc") {
                $(this)
                    .find(".sort-icon")
                    .attr("src", "/admin/images/sort-icon.svg");
            } else {
                $(this)
                    .find(".sort-icon")
                    .attr("src", "/admin/images/sort-icon-flip.svg");
            }
            // Update the data attribute
            fetchDataAndPopulate(
                1,
                perPage.val(),
                getSearchValue(),
                $(this).attr("data-order-by"),
                $(this).attr("data-order"),
                queryString,
                false
            );
        });
});

function fetchDataAndPopulate(
    page = 1,
    perPage = 40,
    search = "",
    order_by = "updated_at",
    order = "desc",
    query = "",
    loader = true
) {
    if (loader) {
        tableBody.html(tableLoader());
    }

    $.get(
        `${apiUrl}?page=${page}&per_page=${perPage}&search=${encodeURIComponent(search)}&order_by=${order_by}&order=${order}&${query}`,
        function (response) {
            if (response.data) {
                populateTable(response.data); // Populate table with the correct data
                populateControls(response.data);
                if (response.data.data.length == 0) {
                    $(".table-bottom").hide();
                } else {
                    $(".table-bottom").show();
                }
                var tooltipTriggerList = [].slice.call(
                    document.querySelectorAll('[data-bs-toggle="tooltip"]')
                );
                var tooltipList = tooltipTriggerList.map(function (
                    tooltipTriggerEl
                ) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                }); // Re-populate pagination controls
            }
        }
    ).fail(function () {
        tableBody.html(emptyTable());
    });
}
function deleteData(id, name) {
    Swal.fire({
        title: "Are you sure?",
        text: "You want to delete " + name,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: window.location.href + "/" + id,
                method: "DELETE",
                success: function (data) {
                    toastr.success(data.message, "Success", {
                        iconClass: "success",
                    });
                    reloadTable();
                },
                error: function (xhr) {
                    toastr.error(xhr.responseJSON.error, "Error", {
                        iconClass: "error",
                        timeOut: 2000,
                    });
                },
            });
        }
    });
}

function submitDataForm() {
    $(".dataForm").submit(function (e) {
        console.log($(this).attr("method"), $(this).attr("action"));
        e.preventDefault();
        var $form = $(this);
        var formData = new FormData(this);
        if ($form.valid()) {
            // Find submit button and add loading state
            var $submitBtn = $form.find('button[type="submit"]');
            var originalText = $submitBtn.html();
            var isLoading = $submitBtn.data('loading');
            
            // Prevent multiple submissions
            if (isLoading) {
                return false;
            }
            
            // Set loading state
            $submitBtn.data('loading', true);
            $submitBtn.prop('disabled', true);
            $submitBtn.html('<span class="spinner"></span> Submitting...');
            
            $.ajax({
                url: $form.attr("action"),
                method: $form.attr("method"),
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    // Reset button state
                    $submitBtn.prop('disabled', false);
                    $submitBtn.html(originalText);
                    $submitBtn.data('loading', false);
                    
                    $("#globalModal").modal("hide");
                    toastr.success(response.message, "Success", {
                        iconClass: "success",
                    });
                    // Bank settings page: single form, no table – switch to update after first create
                    if ($form.hasClass("bank-inline-form")) {
                        if (response.data && response.data.id) {
                            var actionUrl = $form.attr("action");
                            var updateUrl = actionUrl.replace(/\/banks\/?$/, "/banks/" + response.data.id);
                            $form.attr("action", updateUrl);
                            if (!$form.find('input[name="_method"]').length) {
                                $form.append('<input type="hidden" name="_method" value="PUT">');
                            }
                        }
                    } else {
                        if ($form[0]) $form[0].reset();
                        reloadTable();
                    }
                },
                error: function (xhr) {
                    // Reset button state
                    $submitBtn.prop('disabled', false);
                    $submitBtn.html(originalText);
                    $submitBtn.data('loading', false);
                    
                    // Clear any existing validation errors
                    $(".invalid-feedback").remove();
                    $(".is-invalid").removeClass("is-invalid");

                    // Check if there are validation errors
                   if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;

                        // remove old errors
                        $(".server-error").remove();
                        $(".is-invalid").removeClass("is-invalid error");

                        for (var field in errors) {
                            console.log(field);

                            // convert dot notation to bracket notation
                            var name = field.replace(/\.(\w+)/g, "[$1]");
                            console.log(name);

                            var input = $(`[name="${name}"]`);

                            if (input.length) {
                                input.addClass("is-invalid error");

                                var errorMessage =
                                    `<span class="error server-error invalid-feedback">` +
                                    errors[field][0] +
                                    `</span>`;

                                input.after(errorMessage);
                            }
                        }

                        toastr.error(
                            "Few fields are required to be filled.",
                            "Error",
                            {
                                iconClass: "error",
                                timeOut: 2000,
                            }
                        );

                    } else {
                        alert("An unexpected error occurred. Please try again.");
                    }

                },
            });
        } else {
            // Ensure client-side validation messages are visible on submit
            if ($form.data('validator')) {
                $form.data('validator').focusInvalid();
            }
        }
    });
}
function reloadTable() {
    setTimeout(() => {
        fetchDataAndPopulate();
    }, 500);
}
function implementSelect2OnModel(id) {
    $(".js-select2").each(function () {
        const placeholder = $(this).data("placeholder") || "Select an option";
        // If the select is inside a modal, attach dropdown to modal to keep z-index correct.
        // Otherwise attach to body to avoid overflow clipping (e.g. toolbar rows).
        const $modalParent = $(this).closest(".modal");
        const dropdownParent = $modalParent.length ? $modalParent : $(document.body);
        $(this).select2({
            closeOnSelect: true,
            placeholder,
            allowClear: true,
            dropdownParent,
        });
    });

    // Set placeholder dynamically when no options are selected
    $(".js-select2").on("change", function () {
        let searchInput = $(".select2-search__field");
        searchInput.attr("placeholder", "Type to search...");
    });

    // Handle placeholder for search input inside dropdown when opened
    $(".js-select2").on("select2:open", function () {
        let searchInput = $(".select2-container--open .select2-search__field");
        searchInput.attr("placeholder", "Type to search...");
    });
}
function tableLoader() {
    return `<tr><td colspan='12'> <div class='listing-loader'>
    <div class='spinner'></div>
  </div></td></tr>`;
}
function emptyTable() {
    return ` <tr>
    <td colspan="12">
      <div class="empty-box text-center">
        <img src="/admin/images/empty-list.svg" alt="no-data" class="my-3">
        <div class="content">
          <h5 class="m-0">Empty List </h5>
        </div>
      </div>
    </td>
  </tr>`;
}
function trimString(str, num) {
    if (str.length > num) {
        return str.slice(0, num) + "...";
    } else {
        return str;
    }
}
function triggerChangeStatus() {
    $(".change-status").click(function (e) {
        e.preventDefault();
        var href = $(this).attr("href");
        Swal.fire({
            title: "Are you sure?",
            text: "You want to change the status?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, change it!",
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(href)
                    .done(function (data) {
                        toastr.success(
                            "Status changed successfully",
                            "Success",
                            {
                                iconClass: "success",
                                timeOut: 2000,
                            }
                        );
                        reloadTable();
                    })
                    .fail(function (xhr) {
                        toastr.error("Failed to change status", "Error", {
                            iconClass: "error",
                            timeOut: 2000,
                        });
                    });
            }
        });
    });
}
$(document).ready(function () {
    $("#filterForm").submit(function (e) {
        e.preventDefault();
        const filterForm = document.getElementById("filterForm");
        const formData = new FormData(filterForm);

        // Convert FormData to a query string
        queryString = new URLSearchParams(formData).toString();
        const hasValues = Array.from(formData.entries()).some(
            ([key, value]) => value.trim() !== ""
        );
        if (hasValues) {
            fetchDataAndPopulate(
                1,
                perPage.val(),
                getSearchValue(),
                $(this).attr("data-order"),
                $(this).attr("data-order-by"),
                queryString
            );
        }
    });
});
function resetFilter() {
    queryString = "";
    const filterForm = document.getElementById("filterForm");
    const formData = new FormData(filterForm);
    const hasValues = Array.from(formData.entries()).some(
        ([key, value]) => value.trim() !== ""
    );
    if (hasValues) {
        fetchDataAndPopulate();
    }
    $("#filterForm").trigger("reset");
    $("#filterForm .js-select2").val(null).trigger("change");
}

// Initialize the function
