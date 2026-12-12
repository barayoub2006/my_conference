document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("organizer-form");
    const photoInput = document.getElementById("photo");
    const preview = document.getElementById("photo-preview");
    const editId = document.getElementById("edit-id");
    const existingPhoto = document.getElementById("existing-photo");
    const formTitle = document.getElementById("form-title");
    const saveBtn = document.getElementById("save-btn");
    const cancelBtn = document.getElementById("cancel-btn");

    if (photoInput && preview) {
        photoInput.addEventListener("change", function () {
            if (this.files && this.files.length > 0) {
                preview.src = URL.createObjectURL(this.files[0]);
                preview.style.display = "block";
            }
        });
    }

    if (cancelBtn && form) {
        cancelBtn.addEventListener("click", function () {
            if (editId && editId.value !== "") {
                window.location.href = "organizers.php";
                return;
            }
            form.reset();
            if (editId) editId.value = "";
            if (existingPhoto) existingPhoto.value = "";
            if (preview) {
                preview.src = "";
                preview.style.display = "none";
            }
            if (formTitle) formTitle.textContent = "Add Organizer Member";
            if (saveBtn) saveBtn.textContent = "Add Organizer";
        });
    }
});