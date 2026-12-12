document.addEventListener("DOMContentLoaded", function() {

    // FORM ELEMENTS
    const form = document.getElementById("session-form");
    const titleInput = document.getElementById("title");
    const dateInput = document.getElementById("date");
    const startInput = document.getElementById("start-time");
    const endInput = document.getElementById("end-time");
    const roomInput = document.getElementById("room");
    const speakerInput = document.getElementById("speaker");
    const descriptionInput = document.getElementById("description");

    const sessionsGrid = document.getElementById("sessions-grid");
    const totalCount = document.getElementById("total-count");

    const formTitle = document.getElementById("form-title");
    const saveButton = document.getElementById("save-btn");
    const cancelButton = document.getElementById("cancel-btn");

    const API_URL = "sessions-api.php";
    let editingCard = null;
    let hasUserChanges = false;


    // "HH:MM" (24h) -> minutes
    function timeToMinutes(time) {
        const [hours, minutes] = time.split(":").map(Number);
        return hours * 60 + minutes;
    }

    // "13:00" -> "1:00 PM"
    function formatTime(time) {
        let [hours, minutes] = time.split(":").map(Number);
        const period = hours >= 12 ? "PM" : "AM";
        hours = hours % 12 || 12;
        return `${hours}:${String(minutes).padStart(2, "0")} ${period}`;
    }

    function generateId() {
        return "s" + Date.now() + Math.floor(Math.random() * 1000);
    }


    // SAVE ALL SESSIONS (read from the cards on the page)
    function saveAll() {
        hasUserChanges = true;
        const sessions = [...sessionsGrid.querySelectorAll(".session-card")].map(card => ({
            id: card.dataset.id,
            title: card.querySelector(".session-info h3").textContent,
            date: card.dataset.date,
            start: card.dataset.start,
            end: card.dataset.end,
            room: card.dataset.room,
            speaker: card.dataset.speaker,
            description: card.dataset.description || ""
        }));

        SessionStore.persist(API_URL, sessions);
    }


    // SESSION COUNTER & EMPTY STATE
    function updateCounter() {
        const count = sessionsGrid.querySelectorAll(".session-card").length;
        totalCount.textContent = count + (count === 1 ? " Session" : " Sessions");

        const existingEmpty = sessionsGrid.querySelector(".empty-message");
        if (count === 0) {
            if (!existingEmpty) {
                const msg = document.createElement("p");
                msg.className = "empty-message";
                msg.textContent = "No sessions scheduled yet. Use the form to add one.";
                sessionsGrid.appendChild(msg);
            }
        } else if (existingEmpty) {
            existingEmpty.remove();
        }
    }


    // LUNCH BREAK (12:00 - 13:00)
    function overlapsLunch(start, end) {
        const lunchStart = 12 * 60;
        const lunchEnd = 13 * 60;
        return start < lunchEnd && end > lunchStart;
    }


    // ROOM AVAILABILITY
    function roomIsAvailable(date, room, start, end) {
        const cards = sessionsGrid.querySelectorAll(".session-card");

        for (const card of cards) {
            if (card === editingCard) continue; // ignore the session being edited

            const sameDate = card.dataset.date === date;
            const sameRoom =
                card.dataset.room.trim().toLowerCase() === room.trim().toLowerCase();

            if (!sameDate || !sameRoom) continue;

            const existingStart = timeToMinutes(card.dataset.start);
            const existingEnd = timeToMinutes(card.dataset.end);

            if (start < existingEnd && end > existingStart) {
                return false;
            }
        }
        return true;
    }


    // SORT DAYS (and renumber ids / headings)
    function sortDays() {
        const days = [...sessionsGrid.querySelectorAll(".program-day")];

        days.sort((a, b) => a.dataset.date.localeCompare(b.dataset.date));

        days.forEach((day, index) => {
            day.id = "day-" + (index + 1);
            day.querySelector(".day-header h3").textContent = "Day " + (index + 1);
            sessionsGrid.appendChild(day);
        });
    }

    // SORT SESSIONS INSIDE A DAY BY START TIME
    function sortSessions(day) {
        const cards = [...day.querySelectorAll(".session-card")];

        cards.sort((a, b) =>
            (timeToMinutes(a.dataset.start) - timeToMinutes(b.dataset.start)) ||
            (timeToMinutes(a.dataset.end) - timeToMinutes(b.dataset.end))
        );

        cards.forEach(card => day.appendChild(card));
    }


    // FIND OR CREATE THE DAY CONTAINER (inserted in date order)
    function getDayContainer(date) {
        const days = [...sessionsGrid.querySelectorAll(".program-day")];

        const existing = days.find(item => item.dataset.date === date);
        if (existing) return existing;

        const dateObject = new Date(date + "T00:00:00");
        const formattedDate = isNaN(dateObject.getTime()) ?
            date :
            dateObject.toLocaleDateString("en-US", {
                month: "long",
                day: "numeric",
                year: "numeric"
            });

        const day = document.createElement("div");
        day.className = "program-day day-group";
        day.dataset.date = date;

        const header = document.createElement("div");
        header.className = "day-header";

        const heading = document.createElement("h3");
        const dateText = document.createElement("p");
        dateText.textContent = formattedDate;

        header.append(heading, dateText);
        day.appendChild(header);

        const nextDay = days.find(item => item.dataset.date > date);

        if (nextDay) {
            sessionsGrid.insertBefore(day, nextDay);
        } else {
            sessionsGrid.appendChild(day);
        }

        sortDays();

        return day;
    }


    // CREATE A SESSION CARD
    function createSessionCard(data) {
        const card = document.createElement("div");
        card.className = "session-card";

        card.dataset.id = data.id;
        card.dataset.date = data.date;
        card.dataset.start = data.start;
        card.dataset.end = data.end;
        card.dataset.room = data.room;
        card.dataset.speaker = data.speaker;
        card.dataset.description = data.description || "";

        const info = document.createElement("div");
        info.className = "session-info";

        const heading = document.createElement("h3");
        heading.textContent = data.title;

        const speaker = document.createElement("p");
        const speakerName = document.createElement("strong");
        speakerName.textContent = data.speaker;
        speaker.appendChild(speakerName);

        const time = document.createElement("p");
        time.className = "session-time";
        time.textContent = formatTime(data.start) + " - " + formatTime(data.end);

        const room = document.createElement("p");
        room.className = "session-room";
        room.textContent = data.room;

        info.append(heading, speaker, time, room);

        const buttons = document.createElement("div");
        buttons.className = "card-buttons";

        const editButton = document.createElement("button");
        editButton.type = "button";
        editButton.className = "edit-btn";
        editButton.textContent = "Edit";

        const deleteButton = document.createElement("button");
        deleteButton.type = "button";
        deleteButton.className = "delete-btn";
        deleteButton.textContent = "Delete";

        buttons.append(editButton, deleteButton);
        card.append(info, buttons);

        return card;
    }


    // BUILD THE PAGE FROM A LIST OF SESSIONS
    function renderSessions(list) {
        sessionsGrid.innerHTML = "";

        list.forEach(session => {
            const day = getDayContainer(session.date);
            day.appendChild(createSessionCard(session));
        });

        sessionsGrid.querySelectorAll(".program-day").forEach(sortSessions);
        sortDays();
        updateCounter();
    }

    function renderAll() {
        renderSessions(SessionStore.load());
    }

    async function syncInitialData() {
        const remote = await SessionStore.fetchAll(API_URL);
        if (!remote || hasUserChanges || editingCard) return;

        if (remote.initialized) {
            SessionStore.save(remote.sessions, false);
            renderSessions(remote.sessions);
        } else if (SessionStore.hasLocalData()) {
            SessionStore.persist(API_URL, SessionStore.load());
        } else {
            SessionStore.persist(API_URL, remote.sessions);
        }
    }


    // RESET FORM
    function resetForm() {
        form.reset();
        editingCard = null;

        formTitle.textContent = "Add New Session";
        saveButton.textContent = "Add Session";
        cancelButton.style.display = "none";
    }


    // EDIT: FILL THE FORM WITH THE SESSION DATA
    function editSession(card) {
        editingCard = card;

        const info = card.querySelector(".session-info");

        titleInput.value = info.querySelector("h3").textContent;
        dateInput.value = card.dataset.date;
        startInput.value = card.dataset.start;
        endInput.value = card.dataset.end;
        roomInput.value = card.dataset.room;
        speakerInput.value = card.dataset.speaker;
        descriptionInput.value = card.dataset.description || "";

        formTitle.textContent = "Edit Session";
        saveButton.textContent = "Update Session";
        cancelButton.style.display = "inline-block";

        titleInput.focus();
        form.scrollIntoView({ behavior: "smooth", block: "start" });
    }


    // DELETE SESSION
    function deleteSession(card) {
        if (!confirm("Are you sure you want to delete this session?")) return;

        if (editingCard === card) resetForm();

        const day = card.closest(".program-day");
        card.remove();

        if (day && day.querySelectorAll(".session-card").length === 0) {
            day.remove();
            sortDays();
        }

        updateCounter();
        saveAll();
    }


    // ADD OR UPDATE SESSION
    form.addEventListener("submit", function(event) {
        event.preventDefault();

        const title = titleInput.value.trim();
        const date = dateInput.value;
        const start = startInput.value;
        const end = endInput.value;
        const room = roomInput.value.trim();
        const speaker = speakerInput.value.trim();
        const description = descriptionInput.value.trim();

        if (!title || !date || !start || !end || !room || !speaker) {
            alert("Please fill in all required fields.");
            return;
        }

        const startMinutes = timeToMinutes(start);
        const endMinutes = timeToMinutes(end);

        if (startMinutes >= endMinutes) {
            alert("The end time must be later than the start time.");
            return;
        }

        if (overlapsLunch(startMinutes, endMinutes)) {
            alert("You cannot schedule a session between 12:00 and 13:00 (Lunch Break).");
            return;
        }

        if (!roomIsAvailable(date, room, startMinutes, endMinutes)) {
            alert("This room is already occupied during that time. Please choose another room or time.");
            return;
        }

        const newCard = createSessionCard({
            id: editingCard ? editingCard.dataset.id : generateId(),
            title,
            date,
            start,
            end,
            room,
            speaker,
            description
        });

        if (editingCard) {
            const oldDay = editingCard.closest(".program-day");
            editingCard.remove();

            if (oldDay.querySelectorAll(".session-card").length === 0) {
                oldDay.remove();
            }
        }

        const day = getDayContainer(date);
        day.appendChild(newCard);

        sortSessions(day);
        sortDays();
        updateCounter();
        saveAll();
        resetForm();
    });


    // EDIT / DELETE BUTTONS (event delegation)
    sessionsGrid.addEventListener("click", function(event) {
        const editButton = event.target.closest(".edit-btn");
        const deleteButton = event.target.closest(".delete-btn");

        if (editButton) {
            editSession(editButton.closest(".session-card"));
        }

        if (deleteButton) {
            deleteSession(deleteButton.closest(".session-card"));
        }
    });


    // CANCEL EDITING
    cancelButton.addEventListener("click", resetForm);


    // INITIALISE PAGE
    renderAll();
    cancelButton.style.display = "none";
    syncInitialData();

});