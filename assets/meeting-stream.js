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

    const voiceOutputToggle = document.querySelector('[data-voice-output]');
    const isVoiceOutputEnabled = () => voiceOutputToggle !== null
        && 'true' === localStorage.getItem('bp-voice-output')
        && 'speechSynthesis' in window;

    const speak = (text) => {
        if (!isVoiceOutputEnabled() || !text) {
            return;
        }
        // Neue Ausgabe unterbricht die laufende (Turn-Handling im MVP)
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'de-DE';
        window.speechSynthesis.speak(utterance);
    };

    if (voiceOutputToggle) {
        voiceOutputToggle.checked = 'true' === localStorage.getItem('bp-voice-output');
        voiceOutputToggle.addEventListener('change', () => {
            localStorage.setItem('bp-voice-output', voiceOutputToggle.checked ? 'true' : 'false');
            if (!voiceOutputToggle.checked && 'speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }
        });
    }

    let lastSpokenMessageId = null;
    if (threadEl) {
        lastSpokenMessageId = threadEl.lastElementChild ? threadEl.lastElementChild.dataset.messageId : null;
    }

    const speakNewAgentMessage = () => {
        if (!threadEl || !isVoiceOutputEnabled()) {
            return;
        }
        const last = threadEl.lastElementChild;
        if (last && last.dataset.messageId !== lastSpokenMessageId && last.dataset.agentMessage) {
            lastSpokenMessageId = last.dataset.messageId;
            speak(last.dataset.speakText ?? '');
        }
    };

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
                speakNewAgentMessage();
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
