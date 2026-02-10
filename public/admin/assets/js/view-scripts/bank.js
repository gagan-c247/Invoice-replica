$(document).ready(function () {
    updateCatValidation();
    submitDataForm();
});

/**
 * Validation rules for the single bank form.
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
                digits: true,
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
                digits: "Account number must contain only digits.",
            },
            ifsc_code: {
                required: bankValidation.create_bank.ifsc.required,
                maxlength: bankValidation.create_bank.ifsc.max,
            },
            sac_code: {
                required:
                    bankValidation.create_bank.sac_code?.required ||
                    "SAC code is required",
                maxlength:
                    bankValidation.create_bank.sac_code?.max ||
                    "SAC code may not be greater than 50 characters",
            },
            swift_code: {
                required:
                    bankValidation.create_bank.swift_code?.required ||
                    "Swift code is required",
                maxlength:
                    bankValidation.create_bank.swift_code?.max ||
                    "Swift code may not be greater than 50 characters",
            },
        },
    });
}
