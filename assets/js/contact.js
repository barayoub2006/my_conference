
$(document).ready(function () {

    function showError(field, message) {
        $("#" + field).removeClass("input-valid");
        $("#" + field).addClass("input-error");
        $("#" + field + "Error").text(message);
    }

    function showSuccess(field) {
        $("#" + field).removeClass("input-error");
        $("#" + field).addClass("input-valid");
        $("#" + field + "Error").text("");
    }

    function resetField(field) {
        $("#" + field).removeClass("input-error input-valid");
        $("#" + field + "Error").text("");
    }

    function validateField(field) {
        let value = $("#" + field).val().trim();

        if (field === "name") {
            if (value.length < 2) {
                showError(field, "Name must contain at least 2 characters.");
                return false;
            }
        }

        if (field === "email") {
            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(value)) {
                showError(field, "Please enter a valid email address.");
                return false;
            }
        }

        if (field === "subject") {
            if (value === "") {
                showError(field, "Please enter a subject.");
                return false;
            }
        }

        if (field === "message") {
            if (value.length < 10) {
                showError(field, "Message must contain at least 10 characters.");
                return false;
            }
        }

        showSuccess(field);
        return true;
    }

    $("#name, #email, #subject, #message").on("blur", function () {
        validateField(this.id);
    });

    $("#name, #email, #subject, #message").on("input", function () {
        let field = this.id;
        let value = $(this).val().trim();

        if (value === "") {
            resetField(field);
        } else {
            validateField(field);
        }
    });

    $("#contactForm").submit(function (event) {

        let isValid = true;

        if (!validateField("name")) {
            isValid = false;
        }

        if (!validateField("email")) {
            isValid = false;
        }

        if (!validateField("subject")) {
            isValid = false;
        }

        if (!validateField("message")) {
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();

            $("#formStatus")
                .text("Please correct the errors before submitting.")
                .css("color", "#e74c3c");

            $(".input-error").first().focus();

            return;
        }

        $("#formStatus").text("");
    });

    function showModal() {
        $("#successModal").css("display", "flex").hide().fadeIn(300);
    }

    function hideModal() {
        $("#successModal").fadeOut(300);
    }

    if ($("#contactForm").data("message-sent") === 1) {
        showModal();
    }

    $("#closeModal").click(function () {
        hideModal();
    });

    $("#successModal").click(function (event) {
        if (event.target === this) {
            hideModal();
        }
    });

    $(document).keydown(function (event) {
        if (event.key === "Escape") {
            hideModal();
        }
    });

});
