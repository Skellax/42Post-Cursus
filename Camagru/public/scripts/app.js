
/**
 * Initialisation du DOM + gestion des notifications
 */
document.addEventListener("DOMContentLoaded", () => {
    const toastNotif = document.getElementById("toast");
    if (toastNotif) {
        setTimeout(() => toastNotif.remove(), 3500);
    }

    activateCurrentNavLink();
});


/**
 * Gestion des notifications toast js pour les appels AJAX
 */

function showToast(message, type = 'success') {
    const existingToast = document.getElementById('toast');
    if (existingToast) {
        existingToast.remove();
    }

    const toast = document.createElement('div');
    toast.id = 'toast';
    toast.className = `toast-notification ${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}


function resolveCurrentNavKey() {
    const params = new URLSearchParams(window.location.search);
    const actionFromQuery = params.get('action');
    const pathname = window.location.pathname.replace(/\/+$/, '') || '/';
    const lastPathSegment = pathname === '/' ? 'home' : pathname.split('/').pop();

    const candidates = [
        actionFromQuery,
        lastPathSegment,
        'home'
    ].filter(Boolean);

    return candidates
        .map(value => value.toLowerCase().trim())
        .find(value => value && value !== 'index.php');
}

function activateCurrentNavLink() {
    const currentNavKey = resolveCurrentNavKey();
    activateNavLink(currentNavKey);
}

function activateNavLink(activeId) {
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        const isActive = (link.id === activeId) || (link.dataset.nav === activeId);
        link.classList.toggle('text-nav-active', isActive);
        link.classList.toggle('text-nav', !isActive);
    });
}


function updateStrengthBar(password) {
    const strengthBar = document.querySelector('.strength-bar');
    const strengthText = document.querySelector('.strength-text');
    if (!strengthBar) return;

    const strength = calculatePasswordStrength(password);
    const level = calculateLevelStrength(strength);
    const strengthTextValue = streghtToText(strength);
    strengthBar.style.width = `${(level) * 25}%`;
    strengthBar.className = `strength-bar ${strengthToClass(strength)}`;
    if (strengthText) {
        strengthText.textContent = ` ${strengthTextValue}`;
    }
}

function calculateLevelStrength(strength) {
    if (strength < 4) return 0;
    if (strength >=  4 && strength < 6) return 1;
    if (strength >= 6 && strength < 10) return 2;
    if (strength >= 10 && strength < 14) return 3;
    if (strength >= 14) return 4;
}

function calculatePasswordStrength(password) {
    let strength = 0;
    let maj = password.match(/[A-Z]/g);
    let num = password.match(/[0-9]/g);
    let sym = password.match(/[^A-Za-z0-9]/g);
    // si password a un caractere maj un symbole, un chiffre et est superieur a 8 caracteres , ajoute 4 points
    if (maj && maj.length > 0 && num && num.length > 0 && sym && sym.length > 0 && password.length > 8) {
        strength += 4;
    }
    if (strength >= 4) {
        if (password.length > 12) {
            strength ++;
        } if (password.length > 16) {
            strength ++;
        } if (maj && maj.length > 2 && maj.length <= 4) {
            strength += maj.length;
        } if (num && num.length > 2 && num.length <= 6) {
            strength += num.length;
        } if (sym && sym.length > 2 && sym.length <= 8) {
            strength += sym.length;
        }
    }
    

    return strength;
}

function strengthToClass(strength) {
    if (strength >= 4 && strength < 6) {
        return 'low-strength';
    }
    if (strength >= 6 && strength < 10) {
        return 'medium-strength';
    }
    if (strength >= 10 && strength < 14) {
        return 'high-strength';
    }
    if (strength >= 14) {
        return 'very-high-strength';
    }
    return '';
}

function streghtToText(strength) {
    if (strength >= 4 && strength < 6) {
        return 'Strength: Weak';
    }
    if (strength >= 6 && strength < 10) {
        return 'Strength: Moderate';
    }
    if (strength >= 10 && strength < 14) {
        return 'Strength: Strong';
    }
    if (strength >= 14) {
        return 'Strength: Very Strong';
    }
    return '';
}


function setInputValidityClass(input, isValid) {
    input.classList.toggle("auth-input-invalid", !isValid);
}

function setSpanValidityClass(input, isValid, message) {
    const errorSpan = document.getElementById(input.id + "_error");
    if (errorSpan) {
        errorSpan.textContent = isValid ? "" : message;
    }
}


function validateUsernameInput(input) {
    const isValid = input.value.trim().length >= 3;
    setInputValidityClass(input, isValid);
    setSpanValidityClass(input, isValid, "Username must be at least 3 characters long");
    return isValid;
}

function validateEmailInput(input) {
    const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim());
    setInputValidityClass(input, isValid);
    setSpanValidityClass(input, isValid, "Invalid email address");
    return isValid;
}

function validatePasswordInput(input) {
    const value = input.value;
    const isValid = value.length >= 8 && /[A-Z]/.test(value) && /[0-9]/.test(value) && /[!@#$%^&*(),.?":{}|<>]/.test(value);
    setInputValidityClass(input, isValid);
    setSpanValidityClass(input, isValid, "Password must be at least 8 characters long and include an uppercase letter, a number, and a special character");
    return isValid;
}

function validateConfirmPasswordInput(input, passwordInput) {
    const isValid = input.value === passwordInput.value;
    setInputValidityClass(input, isValid);
    setSpanValidityClass(input, isValid, "Passwords do not match");
    return isValid;
}

function updateRegisterSubmitState(form, isFormValid) {
    const submitButton = form.querySelector(".auth-submit");
    if (!submitButton) {
        return;
    }

    submitButton.disabled = !isFormValid;
    submitButton.classList.toggle("disabled", !isFormValid);
}






