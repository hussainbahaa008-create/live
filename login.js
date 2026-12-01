const urlParams = new URLSearchParams(window.location.search);
const error = urlParams.get('error');
const errorMessageElement = document.getElementById('error-message');

if (errorMessageElement) {
    if (error == 'invalid') {
        errorMessageElement.textContent = "Invalid email or password.";
    } else if (error == 'logged_out') {
        errorMessageElement.textContent = "You have been logged out successfully.";
    } else {
        errorMessageElement.textContent = "An unknown error occurred. Please try again.";
    }
}

if (error) {
    errorMessageElement.style.display = 'block';
} else {
    errorMessageElement.style.display = 'none';
}
