$(document).ready(function () {

    // Allow only digits in phone number fields
    $('input[name="mobile"], input[name="emergency_contact"]').on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

    // Set today's date using local time
    const now = new Date();
    const today = [
        now.getFullYear(),
        String(now.getMonth() + 1).padStart(2, "0"),
        String(now.getDate()).padStart(2, "0")
    ].join("-");

    // Restrict date selections
    $('input[name="dob"]').attr("max", today);
    $('input[name="visit_date"]').attr("min", today);

    // Form validation
    $("#kambalaForm").on("submit", function (event) {

        let valid = true;
        let messages = [];

        const name = $('input[name="full_name"]').val().trim();
        const email = $('input[name="email"]').val().trim();
        const mobile = $('input[name="mobile"]').val();
        const emergency = $('input[name="emergency_contact"]').val();
        const visitors = parseInt($('input[name="visitor_count"]').val(), 10);
        const visitDate = $('input[name="visit_date"]').val();

        if (name.length < 3) {
            messages.push("Name must contain at least 3 characters.");
            valid = false;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            messages.push("Enter a valid email address.");
            valid = false;
        }

        if (!/^[0-9]{10}$/.test(mobile)) {
            messages.push("Mobile number must contain exactly 10 digits.");
            valid = false;
        }

        if (!/^[0-9]{10}$/.test(emergency)) {
            messages.push("Emergency contact must contain exactly 10 digits.");
            valid = false;
        }

        if (isNaN(visitors) || visitors < 1 || visitors > 20) {
            messages.push("Visitor count must be between 1 and 20.");
            valid = false;
        }

        if (visitDate && visitDate < today) {
            messages.push("Please select today or a future visit date.");
            valid = false;
        }

        if (!valid) {

            event.preventDefault();

            $(".error-message").remove();

            let errorHTML = '<div class="error-message">';

            messages.forEach(function (message) {
                errorHTML += "<p>⚠ " + message + "</p>";
            });

            errorHTML += "</div>";

            $("#kambalaForm").before(errorHTML);

            $("html, body").animate({
                scrollTop: $(".error-message").offset().top - 100
            }, 500);

        }

    });

    // Submit button animation
    $(".submit-btn").on("mouseenter", function () {
        $(this).text("REGISTER NOW →");
    });

    $(".submit-btn").on("mouseleave", function () {
        $(this).text("REGISTER NOW →");
    });

});