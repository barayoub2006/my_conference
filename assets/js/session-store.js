const SessionStore = (function () {
    const KEY = "conference_sessions";
    const listeners = [];

    const DEFAULTS = [{
            id: "s1",
            title: "Session 01: Opening Ceremony",
            date: "2026-12-19",
            start: "10:00",
            end: "11:00",
            room: "Amphitheater 4",
            speaker: "amireche amir ibrahim",
            description: "Welcome to the conference! This opening session introduces the event, its main objectives, the program, and the key topics that will be explored over the three days."
        },
        {
            id: "s2",
            title: "Session 02: Vibecoding and AI Tools",
            date: "2026-12-19",
            start: "11:00",
            end: "12:00",
            room: "Amphitheater 4",
            speaker: "knasse wail yacine",
            description: "Discover how artificial intelligence is changing the way developers write code. This session explores AI-powered coding assistants, code generation and debugging tools."
        },
        {
            id: "s3",
            title: "Session 03: Workshop AI",
            date: "2026-12-19",
            start: "13:00",
            end: "14:30",
            room: "Lab Room 6",
            speaker: "knasse wail yacine",
            description: "A hands-on workshop on using AI tools for coding and development."
        },
        {
            id: "s4",
            title: "Session 01: Security in Web Development",
            date: "2026-12-20",
            start: "10:00",
            end: "11:00",
            room: "Amphitheater 4",
            speaker: "Dr. Ahmed Benali",
            description: "Common vulnerabilities, secure coding techniques, and best practices for protecting web applications."
        },
        {
            id: "s5",
            title: "Session 02: Advanced JavaScript Techniques",
            date: "2026-12-20",
            start: "11:00",
            end: "12:00",
            room: "Amphitheater 4",
            speaker: "smassel abdeljallil",
            description: "Asynchronous programming, closures, and design patterns for complex web applications."
        },
        {
            id: "s6",
            title: "Session 03: Workshop PHP and SQL",
            date: "2026-12-20",
            start: "13:00",
            end: "14:30",
            room: "Lab Room 6",
            speaker: "smassel abdeljallil",
            description: "Hands-on PHP and SQL: database schemas, optimized queries, and integrating PHP with SQL."
        },
        {
            id: "s7",
            title: "Session 01: Python Efficiency in Cyber Security",
            date: "2026-12-21",
            start: "10:00",
            end: "11:00",
            room: "Amphitheater 4",
            speaker: "Benkmache Amine",
            description: "How Python can be used for automated threat detection, incident response, and security analysis."
        },
        {
            id: "s8",
            title: "Session 02: Python Techniques",
            date: "2026-12-21",
            start: "11:00",
            end: "12:00",
            room: "Amphitheater 4",
            speaker: "nafea0_3",
            description: "Advanced Python techniques: data structures, algorithms, and best practices."
        },
        {
            id: "s9",
            title: "Session 03: Workshop Python",
            date: "2026-12-21",
            start: "13:00",
            end: "14:30",
            room: "Lab Room 12",
            speaker: "nafea0_3",
            description: "Hands-on Python workshop covering essential concepts and best practices."
        }
    ];

    function read() {
        try {
            const raw = localStorage.getItem(KEY);
            if (raw === null) return null;
            const data = JSON.parse(raw);
            return Array.isArray(data) ? data : null;
        } catch (e) {
            return null;
        }
    }

    function hasLocalData() {
        return read() !== null;
    }

    function load() {
        const stored = read();
        if (stored) return stored;
        localStorage.setItem(KEY, JSON.stringify(DEFAULTS));
        return DEFAULTS.map(s => ({ ...s }));
    }

    function save(list, notify = true) {
        localStorage.setItem(KEY, JSON.stringify(list));
        if (notify) listeners.forEach(fn => fn(list));
    }

    function persist(apiUrl, sessions) {
        save(sessions, true);
        if (!apiUrl) return Promise.resolve(null);

        return fetch(apiUrl, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ sessions })
        })
        .then(res => res.ok ? res.json() : null)
        .catch(() => null);
    }

    async function fetchAll(apiUrl) {
        if (!apiUrl) return null;
        try {
            const res = await fetch(apiUrl, { cache: "no-store" });
            if (!res.ok) return null;
            const data = await res.json();
            if (Array.isArray(data)) {
                return { initialized: true, sessions: data };
            }
            if (data && Array.isArray(data.sessions)) {
                return {
                    initialized: Boolean(data.initialized ?? true),
                    sessions: data.sessions
                };
            }
            return null;
        } catch (e) {
            return null;
        }
    }

    async function init() {
        return load();
    }

    function subscribe(fn) {
        listeners.push(fn);
    }

    window.addEventListener("storage", function (e) {
        if (e.key === KEY || e.key === null) {
            const list = load();
            listeners.forEach(fn => fn(list));
        }
    });

    return {
        load,
        save,
        persist,
        fetchAll,
        hasLocalData,
        init,
        subscribe
    };
})();