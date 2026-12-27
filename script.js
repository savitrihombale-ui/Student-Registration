$(document).ready(function () {
    // Build today's date in YYYY-MM-DD format using local time
    const now = new Date();
    const todayStr =
        now.getFullYear() +
        "-" +
        String(now.getMonth() + 1).padStart(2, "0") +
        "-" +
        String(now.getDate()).padStart(2, "0");

    // Helper function to display an error beside a field
    function showError(fieldSelector, errorId, message) {
        $(errorId).text(message);
        if (fieldSelector) {
            $(fieldSelector).addClass("input-error");
        }
    }

    // Helper function to clear an error beside a field
    function clearError(fieldSelector, errorId) {
        $(errorId).text("");
        if (fieldSelector) {
            $(fieldSelector).removeClass("input-error");
        }
    }

    // Validate all form fields and return true if everything is valid
    function validateForm() {
        let isValid = true;

        // 1. Full Name (required)
        const fullname = $.trim($("#fullname").val());
        if (fullname === "") {
            showError("#fullname", "#fullnameError", "Full name is required.");
            isValid = false;
        } else {
            clearError("#fullname", "#fullnameError");
        }

        // 2. Date of Birth (required & not in the future)
        const dob = $("#dob").val();
        if (dob === "") {
            showError("#dob", "#dobError", "Date of birth is required.");
            isValid = false;
        } else if (dob > todayStr) {
            showError("#dob", "#dobError", "Date of birth cannot be in the future.");
            isValid = false;
        } else {
            clearError("#dob", "#dobError");
        }

        // 3. Gender (required)
        if ($("input[name='gender']:checked").length === 0) {
            showError(null, "#genderError", "Please select a gender.");
            isValid = false;
        } else {
            clearError(null, "#genderError");
        }

        // 4. Email (required & valid format)
        const email = $.trim($("#email").val());
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === "") {
            showError("#email", "#emailError", "Email address is required.");
            isValid = false;
        } else if (!emailPattern.test(email)) {
            showError("#email", "#emailError", "Enter a valid email address.");
            isValid = false;
        } else {
            clearError("#email", "#emailError");
        }

        // 5. Phone (required & exactly 10 digits)
        const phone = $.trim($("#phone").val());
        const phonePattern = /^\d{10}$/;
        if (phone === "") {
            showError("#phone", "#phoneError", "Phone number is required.");
            isValid = false;
        } else if (!phonePattern.test(phone)) {
            showError("#phone", "#phoneError", "Enter a valid 10-digit phone number.");
            isValid = false;
        } else {
            clearError("#phone", "#phoneError");
        }

        // 6. Address (required)
        const address = $.trim($("#address").val());
        if (address === "") {
            showError("#address", "#addressError", "Address is required.");
            isValid = false;
        } else {
            clearError("#address", "#addressError");
        }

        // 7. USN (required)
        const usn = $.trim($("#usn").val());
        if (usn === "") {
            showError("#usn", "#usnError", "USN is required.");
            isValid = false;
        } else {
            clearError("#usn", "#usnError");
        }

        // 8. Branch (required)
        const branch = $("#branch").val();
        if (branch === "") {
            showError("#branch", "#branchError", "Please select a branch.");
            isValid = false;
        } else {
            clearError("#branch", "#branchError");
        }

        // 9. Semester (required)
        const semester = $("#semester").val();
        if (semester === "") {
            showError("#semester", "#semesterError", "Please select a semester.");
            isValid = false;
        } else {
            clearError("#semester", "#semesterError");
        }

        // 10. Skills (at least one checkbox checked)
        if ($("input[name='skills[]']:checked").length === 0) {
            showError(null, "#skillsError", "Select at least one skill.");
            isValid = false;
        } else {
            clearError(null, "#skillsError");
        }

        // 11. Declaration (checkbox must be checked)
        if (!$("#declaration").is(":checked")) {
            showError(null, "#declarationError", "You must accept the declaration.");
            isValid = false;
        } else {
            clearError(null, "#declarationError");
        }

        return isValid;
    }

    // Run validation when the form is submitted
    $("#registrationForm").on("submit", function (event) {
        if (!validateForm()) {
            // Stop form submission if any field has an error
            event.preventDefault();
        }
    });

    // Clear individual field errors as soon as the user edits them
    $("#fullname").on("input", function () { clearError("#fullname", "#fullnameError"); });
    $("#dob").on("change", function () { clearError("#dob", "#dobError"); });
    $("input[name='gender']").on("change", function () { clearError(null, "#genderError"); });
    $("#email").on("input", function () { clearError("#email", "#emailError"); });
    $("#phone").on("input", function () { clearError("#phone", "#phoneError"); });
    $("#address").on("input", function () { clearError("#address", "#addressError"); });
    $("#usn").on("input", function () { clearError("#usn", "#usnError"); });
    $("#branch").on("change", function () { clearError("#branch", "#branchError"); });
    $("#semester").on("change", function () { clearError("#semester", "#semesterError"); });
    $("input[name='skills[]']").on("change", function () { clearError(null, "#skillsError"); });
    $("#declaration").on("change", function () { clearError(null, "#declarationError"); });

    // Clear all error messages and red borders when Reset is clicked
    $("#registrationForm").on("reset", function () {
        $(".error-msg").text("");
        $(".input-error").removeClass("input-error");
    });
});
