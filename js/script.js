// Wait for the document to be fully loaded before running script
$(document).ready(function () {

    // Select the elements
    const registrationForm = $('#registrationForm');
    const password = $('#password');
    const confirmPassword = $('#confirmPassword');
    const passwordError = $('#password-match-error');

    // Function to check if passwords match
    function validatePassword() {

        // --- ADD THESE 3 LINES FOR DEBUGGING ---
        console.log("Password 1:", "'" + password.val() + "'");
        console.log("Password 2:", "'" + confirmPassword.val() + "'");
        console.log("Do they match?", password.val() === confirmPassword.val());
        // --- END OF DEBUGGING LINES ---

        if (password.val() !== confirmPassword.val()) {
            // Show the error message
            passwordError.show();
            return false; // Passwords don't match
        } else {
            // Hide the error message
            passwordError.hide();
            return true; // Passwords match
        }
    }

    // Check passwords in real-time as the user types
    password.on('keyup', validatePassword);
    confirmPassword.on('keyup', validatePassword);

    // Check passwords one last time when the form is submitted
    registrationForm.on('submit', function (event) {
        if (!validatePassword()) {
            // If passwords don'T match, stop the form from submitting
            event.preventDefault();
            alert("Passwords do not match. Please check again.");
        }
    });

});