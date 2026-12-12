document.addEventListener("DOMContentLoaded", function () {
    const statValues = document.querySelectorAll(".stats-grid .stat-value");
    if (statValues.length < 5) return;

    function refreshDashboardStats() {
        fetch("dashboard_stats_api.php", { cache: "no-store" })
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (!data || data.error) return;

                statValues[0].textContent = data.total;
                statValues[1].textContent = data.confirmed;
                statValues[2].textContent = data.pending;
                statValues[3].textContent = data.rejected;
                statValues[4].innerHTML = `${data.remaining_places} <span>/ ${data.max_capacity}</span>`;
            })
            .catch(() => {});
    }

    // تحديث فوري عند فتح الصفحة ثم كل 5 ثوانٍ
    refreshDashboardStats();
    setInterval(refreshDashboardStats, 5000);
});
