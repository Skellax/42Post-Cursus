document.addEventListener("DOMContentLoaded", () => {
    const updateProfileForm = document.querySelector('form[action="/updateProfile"]');
    if (updateProfileForm) {
        const usernameInput = updateProfileForm.querySelector('#username');
        const emailInput = updateProfileForm.querySelector('#email');
        if (usernameInput && emailInput) {
            const runUpdateProfileValidation = () => {
                const isUsernameValid = validateUsernameInput(usernameInput);
                const isEmailValid = validateEmailInput(emailInput);
                updateRegisterSubmitState(updateProfileForm, isUsernameValid && isEmailValid);
            };

            usernameInput.addEventListener("input", runUpdateProfileValidation);
            emailInput.addEventListener("input", runUpdateProfileValidation);
            runUpdateProfileValidation();
        }
    }

    const updatePasswordForm = document.querySelector('form[action="/updatePassword"]');
    if (updatePasswordForm) {
        const currentPasswordInput = updatePasswordForm.querySelector('#current_password');
        const newPasswordInput = updatePasswordForm.querySelector('#new_password');
        const confirmPasswordInput = updatePasswordForm.querySelector('#confirm_password');

        if (currentPasswordInput && newPasswordInput && confirmPasswordInput) {
            const validateCurrentPasswordInput = (input) => {
                const isValid = input.value.trim().length > 0;
                setInputValidityClass(input, isValid);
                setSpanValidityClass(input, isValid, "Current password is required");
                return isValid;
            };

            const validateNewPasswordInput = (input) => {
                const value = input.value;
                const isValid = value.length >= 8 && /[A-Z]/.test(value) && /[0-9]/.test(value) && /[!@#$%^&*]/.test(value);
                updateStrengthBar(newPasswordInput.value);
                setInputValidityClass(input, isValid);
                setSpanValidityClass(input, isValid, "New password must contain 8 chars, 1 uppercase, 1 number and 1 special character");
                
                return isValid;
            };

            const runUpdatePasswordValidation = () => {
                const isCurrentPasswordValid = validateCurrentPasswordInput(currentPasswordInput);
                const isNewPasswordValid = validateNewPasswordInput(newPasswordInput);
                const isConfirmPasswordValid = validateConfirmPasswordInput(confirmPasswordInput, newPasswordInput);

                updateRegisterSubmitState(
                    updatePasswordForm,
                    isCurrentPasswordValid && isNewPasswordValid && isConfirmPasswordValid
                );
            };

            currentPasswordInput.addEventListener("input", runUpdatePasswordValidation);
            newPasswordInput.addEventListener("input", runUpdatePasswordValidation);
            confirmPasswordInput.addEventListener("input", runUpdatePasswordValidation);
            runUpdatePasswordValidation();
        }
    }
});