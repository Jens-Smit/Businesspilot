/*
 * Live-Teammeeting (Businesspilot 2.0)
 * Verbindet sich per Server-Sent Events mit dem Meeting-Stream und laedt
 * bei neuen Events Verlauf und Aufgaben vom Server nach (die DB bleibt die
 * Wahrheit; der Stream ist reine Benachrichtigungsschicht).
 */
const container = document.querySelector('[data-meeting-live]');
if (container) {
    const updatesUrl = container.dataset.updatesUrl;
    const streamUrl = container.dataset.streamUrl;
    const threadEl = document.querySelector('[data-meeting-thread]');
    const tasksWrapper = document.querySelector('[data-meeting-tasks-wrapper]');

    const applyUpdates = () => {
        fetch(updatesUrl, {headers: {Accept: 'application/json'}})
            .then((response) => (response.ok ? response.json() : null))
            .then((data) => {
                if (!data) {
                    return;
                }
                if (threadEl) {
                    threadEl.innerHTML = data.thread;
                }
                if (tasksWrapper) {
                    tasksWrapper.innerHTML = data.tasks;
                }
                document.dispatchEvent(new CustomEvent('meeting:updated'));
            })
            .catch(() => {});
    };

    if (window.EventSource) {
        const source = new EventSource(streamUrl);
        source.onmessage = () => {
            applyUpdates();
        };
        source.onerror = () => {
            // EventSource verbindet sich automatisch neu; zusaetzlich einmal nachladen
            applyUpdates();
        };
    } else {
        // Fallback ohne EventSource: sanftes Polling
        setInterval(applyUpdates, 10000);
    }
}
