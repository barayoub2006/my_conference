document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("speaker-form");
    const nameInput = document.getElementById("name");
    const jobInput = document.getElementById("job");
    const bioInput = document.getElementById("bio");
    const sessionsInput = document.getElementById("sessions");
    const photoInput = document.getElementById("photo");
    const photoPreview = document.getElementById("photo-preview");
    const editIdInput = document.getElementById("edit-id");
    const existingPhotoInput = document.getElementById("existing-photo");
    const formTitle = document.getElementById("form-title");
    const saveBtn = document.getElementById("save-btn");
    const cancelBtn = document.getElementById("cancel-btn");

    if (photoInput && photoPreview) {
        photoInput.addEventListener("change", function () {
            const file = photoInput.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function () {
                photoPreview.src = reader.result;
                photoPreview.style.display = "block";
            };
            reader.readAsDataURL(file);
        });
    }

    if (cancelBtn && form) {
        cancelBtn.addEventListener("click", function () {
            if (editIdInput && editIdInput.value !== "") {
                window.location.href = "speakers.php";
                return;
            }
            form.reset();
            if (editIdInput) editIdInput.value = "";
            if (existingPhotoInput) existingPhotoInput.value = "";
            if (photoPreview) {
                photoPreview.src = "";
                photoPreview.style.display = "none";
            }
            if (formTitle) formTitle.textContent = "Add New Speaker";
            if (saveBtn) saveBtn.textContent = "Add Speaker";
        });
    }
});