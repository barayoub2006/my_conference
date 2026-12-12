$(document).ready(function () {

    // Elements
    const certificateInput = $("#certificate");
    const category = $("#category");
    const certificateSection = $("#studentCertificate");
    const form = $(".register-form");

    // =====================================
    // Student Certificate Visibility
    // =====================================

    function toggleCertificate() {

        if (category.val() === "Student") {

            certificateSection.removeAttr("hidden").show();
            certificateInput.prop("required", true);

        } else {

            certificateSection.hide().attr("hidden", true);
            certificateInput.prop("required", false);
            certificateInput.val("");

            $("#certificateError").text("");
        }
    }

    // Initial check when page loads
    toggleCertificate();

    // Check when category changes
    category.on("change", toggleCertificate);


    // =====================================
    // Form Validation
    // =====================================

    form.on("submit", function (event) {

        let isValid = true;

        const phone = $("#phonenumber").val().trim();
        const organization = $("#organization").val().trim();
        const email = $("#email").val().trim();

        const selectedSessions = $("input[name='sessions[]']:checked");

        const phonePattern = /^(\+213|213|0)(5|6|7)[0-9]{8}$/;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // Clear previous errors
        $("#sessionsError").text("");
        $("#phoneError").text("");
        $("#organizationError").text("");
        $("#certificateError").text("");

        // Sessions validation
        if (selectedSessions.length === 0) {
            $("#sessionsError").text("Please select at least one session.");
            isValid = false;
        }

        // Phone validation
        if (!phonePattern.test(phone)) {
            $("#phoneError").text("Please enter a valid Algerian mobile number.");
            isValid = false;
        }

        // Organization validation
        if (organization === "") {
            $("#organizationError").text("Please enter your university or company.");
            isValid = false;
        }

        // Email validation
        if (!emailPattern.test(email)) {
            isValid = false;
        }

        // Certificate validation for students
        if (category.val() === "Student") {

            if (certificateInput[0].files.length === 0) {
                $("#certificateError").text("Please upload your enrollment certificate.");
                isValid = false;
            } else {
                const file = certificateInput[0].files[0];
                const allowedExtensions = ["pdf", "jpg", "jpeg", "png"];
                const extension = file.name.split(".").pop().toLowerCase();

                if (!allowedExtensions.includes(extension)) {
                    $("#certificateError").text("Only PDF, JPG, JPEG and PNG files are allowed.");
                    isValid = false;
                } else if (file.size > 2 * 1024 * 1024) {
                    $("#certificateError").text("The certificate must not exceed 2 MB.");
                    isValid = false;
                }
            }
        }

        // Stop submission if validation fails
        if (!isValid) {
            event.preventDefault();

            Swal.fire({
                icon: "error",
                title: "Invalid Registration",
                text: "Please check the highlighted fields and try again."
            });
        }
    });


    // =====================================
    // Registration Success Message
    // =====================================

    const registrationSuccess =
        Number($(".register-page-marker").data("registration-success")) === 1 ||
        Number($("body").data("registration-success")) === 1;

    if (registrationSuccess && typeof Swal !== "undefined") {

        Swal.fire({
            icon: "success",
            title: "Registration Successful!",
            text: "Your registration has been submitted with Pending status.",
            confirmButtonText: "Done",
            confirmButtonColor: "#064A9B",
            allowOutsideClick: false
        });
    }

});