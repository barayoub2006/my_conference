
$(document).ready(function () {

    function applyFilters() {
        const searchValue = $("#search-input").val().toLowerCase().trim();
        const selectedCategory = $("#category-filter").val();
        const selectedStatus = $("#status-filter").val();

        $("#registrations-body tr").each(function () {

            const row = $(this);

            const name = row.data("name").toLowerCase();
            const email = row.data("email").toLowerCase();
            const institution = row.data("institution").toLowerCase();

            const category = row.data("category");
            const status = row.data("status");

            const matchesSearch =
                name.includes(searchValue) ||
                email.includes(searchValue) ||
                institution.includes(searchValue);

            const matchesCategory =
                selectedCategory === "all" ||
                category === selectedCategory;

            const matchesStatus =
                selectedStatus === "all" ||
                status === selectedStatus;

            row.toggle(matchesSearch && matchesCategory && matchesStatus);
        });
    }

    function sendAction(action, id, status = "") {

        return $.ajax({
            url: "registrations.php",
            method: "POST",
            dataType: "json",
            data: {
                action: action,
                id: id,
                status: status
            }
        });
    }

    function updateStatus(row, status) {

        const id = row.data("id");

        sendAction("update_status", id, status)

            .done(function (response) {

                if (!response.success) {
                    alert(response.message || "Could not update registration.");
                    return;
                }

                row.data("status", status);

                row.find(".status")
                    .text(status.charAt(0).toUpperCase() + status.slice(1))
                    .removeClass("pending confirmed rejected")
                    .addClass(status);

                applyFilters();
            })

            .fail(function () {
                alert("A server error occurred. Please try again.");
            });
    }

    $("#search-input").on("input", applyFilters);

    $("#filter-btn").on("click", applyFilters);

    $("#category-filter, #status-filter").on("change", applyFilters);

    $("#registrations-body").on("click", ".confirm-btn", function () {

        const row = $(this).closest("tr");

        updateStatus(row, "confirmed");
    });

    $("#registrations-body").on("click", ".reject-btn", function () {

        const row = $(this).closest("tr");

        updateStatus(row, "rejected");
    });

    $("#registrations-body").on("click", ".delete-btn", function () {

        const row = $(this).closest("tr");
        const id = row.data("id");
        const name = row.data("name");

        if (!confirm("Are you sure you want to delete " + name + "?")) {
            return;
        }

        sendAction("delete", id)

            .done(function (response) {

                if (!response.success) {
                    alert(response.message || "Could not delete registration.");
                    return;
                }

                row.remove();
                applyFilters();

                if ($("#registrations-body tr").length === 0) {
                    $("#registrations-body").html(
                        '<tr><td colspan="5">No registrations found.</td></tr>'
                    );
                }
            })

            .fail(function () {
                alert("A server error occurred. Please try again.");
            });
    });

    $("#export-btn").on("click", function () {

        const csv = [];

        csv.push([
            "ID",
            "Full Name",
            "Institution",
            "Category",
            "Email",
            "Phone",
            "Status"
        ].join(","));

        $("#registrations-body tr:visible").each(function () {

            const row = $(this);

            const values = [
                row.data("id"),
                row.data("name"),
                row.data("institution"),
                row.data("category"),
                row.data("email"),
                row.data("phone"),
                row.data("status")
            ];

            const escapedValues = values.map(function (value) {
                return '"' + String(value ?? "").replace(/"/g, '""') + '"';
            });

            csv.push(escapedValues.join(","));
        });

        const blob = new Blob(
            ["\uFEFF" + csv.join("\n")],
            { type: "text/csv;charset=utf-8;" }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");

        link.href = url;
        link.download = "registrations.csv";
        link.click();

        URL.revokeObjectURL(url);
    });

    applyFilters();

});
