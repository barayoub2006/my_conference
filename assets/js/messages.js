
document.addEventListener("DOMContentLoaded", function () {

    const messagesBody = document.getElementById("messages-body");
    const searchInput = document.getElementById("search-input");
    const statusFilter = document.getElementById("status-filter");
    const filterBtn = document.getElementById("filter-btn");
    const emptyState = document.getElementById("empty-state");
    const messagesTable = document.getElementById("messages-table");

    const statCards = document.querySelectorAll(".stat-card p");
    const messagesCount = document.querySelector(".messages-count");

    let selectedMessage = null;

    const modal = document.createElement("div");
    modal.className = "message-modal";

    modal.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h2>Message Details</h2>
                <button type="button" class="close-modal">&times;</button>
            </div>

            <div class="modal-body">
                <div class="message-detail">
                    <span>Sender</span>
                    <strong id="modal-name"></strong>
                </div>

                <div class="message-detail">
                    <span>Email</span>
                    <strong id="modal-email"></strong>
                </div>

                <div class="message-detail">
                    <span>Subject</span>
                    <strong id="modal-subject"></strong>
                </div>

                <div class="message-detail">
                    <span>Date Received</span>
                    <strong id="modal-date"></strong>
                </div>

                <div class="message-content">
                    <h3>Message</h3>
                    <p id="modal-message"></p>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="delete-message-btn">
                    Delete
                </button>

                <button type="button" class="close-details-btn">
                    Close
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    const modalName = document.getElementById("modal-name");
    const modalEmail = document.getElementById("modal-email");
    const modalSubject = document.getElementById("modal-subject");
    const modalDate = document.getElementById("modal-date");
    const modalMessage = document.getElementById("modal-message");

    const closeModalBtn = modal.querySelector(".close-modal");
    const closeDetailsBtn = modal.querySelector(".close-details-btn");
    const deleteMessageBtn = modal.querySelector(".delete-message-btn");

    function getRows() {
        return Array.from(messagesBody.querySelectorAll("tr[data-id]"));
    }

    function sendAction(action, id) {

        return $.ajax({
            url: "messages.php",
            method: "POST",
            dataType: "json",
            data: {
                action: action,
                id: id
            }
        });
    }

    function updateStatistics() {

        const rows = getRows();

        const total = rows.length;

        const unread = rows.filter(row => {
            return row.querySelector(".status-badge").textContent.trim() === "Unread";
        }).length;

        const read = total - unread;

        statCards[0].textContent = total;
        statCards[1].textContent = unread;
        statCards[2].textContent = read;

        messagesCount.textContent = `${total} Messages`;
    }

    function applyFilters() {

        const searchValue = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        let visibleMessages = 0;

        getRows().forEach(row => {

            const name = row.querySelector(".sender-info strong").textContent.toLowerCase();
            const email = row.querySelector(".sender-info span").textContent.toLowerCase();
            const subject = row.querySelector(".subject-cell").textContent.toLowerCase();

            const status = row.querySelector(".status-badge").textContent.trim();

            const matchesSearch =
                name.includes(searchValue) ||
                email.includes(searchValue) ||
                subject.includes(searchValue);

            const matchesStatus =
                selectedStatus === "all" || status === selectedStatus;

            if (matchesSearch && matchesStatus) {
                row.style.display = "";
                visibleMessages++;
            } else {
                row.style.display = "none";
            }
        });

        emptyState.hidden = visibleMessages !== 0;

        messagesTable.style.display =
            visibleMessages === 0 ? "none" : "table";
    }

    function closeModal() {
        modal.classList.remove("active");
        selectedMessage = null;
    }

    function markAsRead(row) {

        const statusBadge = row.querySelector(".status-badge");

        if (statusBadge.textContent.trim() !== "Unread") {
            return;
        }

        const id = row.dataset.id;

        sendAction("mark_read", id)

            .done(function (response) {

                if (!response.success) {
                    alert(response.message || "Could not update message status.");
                    return;
                }

                statusBadge.textContent = "Read";
                statusBadge.classList.remove("unread");
                statusBadge.classList.add("read");

                updateStatistics();
                applyFilters();
            })

            .fail(function () {
                alert("A server error occurred while updating the message.");
            });
    }

    function openMessage(row) {

        selectedMessage = row;

        const senderName = row.querySelector(".sender-info strong").textContent.trim();
        const senderEmail = row.querySelector(".sender-info span").textContent.trim();
        const subject = row.querySelector(".subject-cell").textContent.trim();
        const date = row.cells[2].textContent.trim();
        const message = row.dataset.message || "No message content available.";

        modalName.textContent = senderName;
        modalEmail.textContent = senderEmail;
        modalSubject.textContent = subject;
        modalDate.textContent = date;
        modalMessage.textContent = message;

        modal.classList.add("active");

        markAsRead(row);
    }

    messagesBody.addEventListener("click", function (event) {

        const viewButton = event.target.closest(".view-btn");

        if (viewButton) {
            const row = viewButton.closest("tr");
            openMessage(row);
        }
    });

    function deleteSelectedMessage() {

        if (!selectedMessage) {
            return;
        }

        const confirmed = confirm("Are you sure you want to delete this message?");

        if (!confirmed) {
            return;
        }

        const row = selectedMessage;
        const id = row.dataset.id;

        deleteMessageBtn.disabled = true;

        sendAction("delete", id)

            .done(function (response) {

                if (!response.success) {
                    alert(response.message || "Could not delete message.");
                    return;
                }

                row.remove();

                closeModal();
                updateStatistics();
                applyFilters();
            })

            .fail(function () {
                alert("A server error occurred while deleting the message.");
            })

            .always(function () {
                deleteMessageBtn.disabled = false;
            });
    }

    filterBtn.addEventListener("click", applyFilters);

    searchInput.addEventListener("input", applyFilters);

    statusFilter.addEventListener("change", applyFilters);

    closeModalBtn.addEventListener("click", closeModal);

    closeDetailsBtn.addEventListener("click", closeModal);

    deleteMessageBtn.addEventListener("click", deleteSelectedMessage);

    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("active")) {
            closeModal();
        }
    });

    updateStatistics();
    applyFilters();

});
