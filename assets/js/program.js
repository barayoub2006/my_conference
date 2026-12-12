document.addEventListener("DOMContentLoaded", function() {

    // Path to the management page, used to seed the data the first time
    const SOURCE_HTML = "../org-program/org-program.html";

    const schedule = document.querySelector(".program-schedule");
    if (!schedule || typeof SessionStore === "undefined") return;

    function timeToMinutes(time) {
        const [h, m] = time.split(":").map(Number);
        return h * 60 + m;
    }

    function formatTime(time) {
        let [h, m] = time.split(":").map(Number);
        const period = h >= 12 ? "PM" : "AM";
        h = h % 12 || 12;
        return `${h}:${String(m).padStart(2, "0")} ${period}`;
    }

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    function createLunchBreak() {
        const lunch = el("div", "session lunch-break");

        const heading = el("div", "session-heading");
        heading.append(el("h3", "", "Lunch Break"), el("span", "lunch-icon", "🍽️"));

        lunch.append(heading, el("small", "time", "12:00 PM - 1:00 PM"));
        return lunch;
    }

    function createSession(data, number) {
        const session = el("div", "session");
        session.id = "session" + number;

        const heading = el("div", "session-heading");
        heading.append(el("h3", "", data.title), el("span", "room", data.room));

        session.append(
            heading,
            el("p", "speaker", data.speaker),
            el("small", "time", formatTime(data.start) + " - " + formatTime(data.end))
        );

        // "See more" only if there is a description
        if (data.description) {
            const details = el("details", "session-details");
            details.append(el("summary", "", "See more"), el("p", "", data.description));
            session.appendChild(details);
        }

        return session;
    }

    function createDay(date, sessions, dayNumber, startNumber) {
        const day = el("section", "program-day");
        day.id = "day" + dayNumber;

        const dateObj = new Date(date + "T00:00:00");
        const formatted = isNaN(dateObj.getTime()) ?
            date :
            dateObj.toLocaleDateString("en-US", {
                month: "long",
                day: "numeric",
                year: "numeric"
            });

        day.append(
            el("span", "", "Day " + dayNumber),
            el("small", "", formatted),
            document.createElement("br")
        );

        let number = startNumber;
        let lunchAdded = false;

        sessions.forEach(s => {
            // lunch goes before the first session that starts at 13:00 or later
            if (!lunchAdded && timeToMinutes(s.start) >= 13 * 60) {
                day.appendChild(createLunchBreak());
                lunchAdded = true;
            }
            day.appendChild(createSession(s, number++));
        });

        if (!lunchAdded) day.appendChild(createLunchBreak());

        return { day, nextNumber: number };
    }

    function render(list) {
        const sessions = Array.isArray(list) ? list : SessionStore.load();

        schedule.innerHTML = "";

        if (sessions.length === 0) {
            schedule.appendChild(el("p", "empty-program", "No sessions have been scheduled yet."));
            return;
        }

        // group by date
        const byDate = {};
        sessions.forEach(s => {
            (byDate[s.date] = byDate[s.date] || []).push(s);
        });

        let dayNumber = 1;
        let sessionNumber = 1;

        Object.keys(byDate).sort().forEach(date => {
            const listForDay = byDate[date].sort((a, b) =>
                (timeToMinutes(a.start) - timeToMinutes(b.start)) ||
                (timeToMinutes(a.end) - timeToMinutes(b.end))
            );

            const result = createDay(date, listForDay, dayNumber++, sessionNumber);
            sessionNumber = result.nextNumber;
            schedule.appendChild(result.day);
        });
    }

    // First load: seed from org-program.html if nothing is stored yet
    SessionStore.init(SOURCE_HTML)
        .then(render)
        .catch(function(err) {
            console.error(err);
            render([]);
        });

    // Re-render whenever sessions change (another tab, or the same page)
    SessionStore.subscribe(function(updatedSessions) {
        render(updatedSessions);
    });

    // Back/forward cache and returning to the tab
    window.addEventListener("pageshow", function() {
        render();
    });

    document.addEventListener("visibilitychange", function() {
        if (!document.hidden) render();
    });
});