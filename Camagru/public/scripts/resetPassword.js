document.addEventListener("DOMContentLoaded", () => {
    const resetPasswordForm = document.querySelector('form[action="/passwordReseted"]');
    if (!resetPasswordForm) {
        return;
    }

    const passwordInput = resetPasswordForm.querySelector("#password");
    const confirmPasswordInput = resetPasswordForm.querySelector("#confirm_password");
    if (!passwordInput || !confirmPasswordInput) {
        return;
    }

    const runResetPasswordValidation = () => {
        const isPasswordValid = validatePasswordInput(passwordInput);
        const isConfirmPasswordValid = validateConfirmPasswordInput(confirmPasswordInput, passwordInput);

        updateStrengthBar(passwordInput.value);
        updateRegisterSubmitState(resetPasswordForm, isPasswordValid && isConfirmPasswordValid);
    };

    passwordInput.addEventListener("input", runResetPasswordValidation);
    confirmPasswordInput.addEventListener("input", runResetPasswordValidation);

    runResetPasswordValidation();
});