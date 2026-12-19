document.addEventListener("DOMContentLoaded", () => {
    const registerForm = document.querySelector('form[action="/registered"]');
    if (!registerForm) {
        return;
    }

    const userNameInput = registerForm.querySelector("#username");
    const emailInput = registerForm.querySelector("#email");
    const passwordInput = registerForm.querySelector("#password");
    if (!userNameInput || !emailInput || !passwordInput) {
        return;
    }

    const runValidation = () => {
        const usernameValid = validateUsernameInput(userNameInput);
        const emailValid = validateEmailInput(emailInput);
        const passwordValid = validatePasswordInput(passwordInput);

        updateStrengthBar(passwordInput.value);
        updateRegisterSubmitState(registerForm, usernameValid && emailValid && passwordValid);
    };

    userNameInput.addEventListener("input", runValidation);
    emailInput.addEventListener("input", runValidation);
    passwordInput.addEventListener("input", runValidation);

    runValidation();
});