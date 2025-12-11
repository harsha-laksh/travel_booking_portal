// JS for Travel Booking Portal
// Validation and interactivity will be added here

$(document).ready(function() {
    $('#registerForm').on('submit', function(e) {
        let valid = true;
        let email = $('input[name="email"]').val();
        let phone = $('input[name="phone"]').val();
        let passport_number = $('input[name="passport_number"]').val();
        let password = $('input[name="password"]').val();

        // Email validation
        if (!/^\S+@\S+\.\S+$/.test(email)) {
            alert('Please enter a valid email address.');
            valid = false;
        }
        // Phone validation
        if (!/^\d{10}$/.test(phone)) {
            alert('Please enter a valid 10-digit phone number.');
            valid = false;
        }
        // Passport number validation (alphanumeric, 6-20 chars)
        if (!/^[A-Z0-9]{6,20}$/.test(passport_number)) {
            alert('Please enter a valid passport number.');
            valid = false;
        }
        // Password length
        if (password.length < 6) {
            alert('Password must be at least 6 characters.');
            valid = false;
        }
        if (!valid) e.preventDefault();
    });
});
