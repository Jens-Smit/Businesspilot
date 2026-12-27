/*
 * Jarvis (Businesspilot 2.0)
 * Zentraler Assistent auf dem Dashboard: Texteingabe oder Push-to-talk
 * (Mistral STT), Antwort als Text und optional als Sprachausgabe.
 * Jarvis führt keine Aktionen aus – Versand/Veröffentlichung bleibt manuell.
 */
const jarvis = document.querySelector('[data-jarvis]');
if (jarvis) {
    const askUrl = jarvis.dataset.askUrl;
    const csrfToken = jarvis.dataset.jarvisToken;
    const log = jarvis.querySelector('[data-jarvis-log]');
    const statusEl = jarvis.querySelector('[data-jarvis-status]');
    const input = jarvis.querySelector('[data-jarvis-input]');
    const sendBtn = jarvis.querySelector('[data-jarvis-send]');
    const micBtn = jarvis.querySelector('[data-jarvis-mic]');
    const speakToggle = jarvis.querySelector('[data-jarvis-speak]');

    let mediaRecorder = null;
    let chunks = [];
    let busy = false;

    const setStatus = (text) => {
        if (statusEl) {
            statusEl.textContent = text;
        }
    };

    const setBusy = (value) => {
        busy = value;
        sendBtn.disabled = value;
        micBtn.disabled = value;
        input.disabled = value;
    };

    const appendMessage = (role, text) => {
        const empty = log.querySelector('[data-jarvis-empty]');
        if (empty) {
            empty.remove();
        }
        const row = document.createElement('div');
        row.className = role === 'user' ? 'text-right' : 'text-left';
        const bubble = document.createElement('div');
        bubble.className = role === 'user'
            ? 'inline-block max-w-full rounded-lg bg-indigo-600 px-3 py-2 text-left text-white'
            : 'inline-block max-w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-left text-slate-800';
        bubble.textContent = text;
        row.appendChild(bubble);
        log.appendChild(row);
        log.scrollTop = log.scrollHeight;
    };

    const speak = (text) => {
        if (!speakToggle || !speakToggle.checked || !window.speechSynthesis) {
            return;
        }
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'de-DE';
        window.speechSynthesis.speak(utterance);
    };

    const ask = (formData) => {
        if (busy) {
            return;
        }
        setBusy(true);
        setStatus('⏳ Jarvis denkt nach …');
        fetch(askUrl, {method: 'POST', body: formData, headers: {Accept: 'application/json'}})
            .then((response) => response.json().then((data) => (response.ok ? data : Promise.reject(new Error(data.error || 'Anfrage fehlgeschlagen.')))))
            .then((data) => {
                if (data.question) {
                    appendMessage('user', data.question);
                }
                appendMessage('jarvis', data.answer);
                speak(data.answer);
                setStatus('');
            })
            .catch((error) => setStatus('❌ ' + error.message))
            .finally(() => setBusy(false));
    };

    const askText = () => {
        const message = input.value.trim();
        if (!message) {
            setStatus('Bitte zuerst eine Frage eingeben oder das Mikrofon nutzen.');
            return;
        }
        const formData = new FormData();
        formData.append('message', message);
        formData.append('_token', csrfToken);
        input.value = '';
        ask(formData);
    };

    sendBtn.addEventListener('click', askText);
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            askText();
        }
    });

    micBtn.addEventListener('click', () => {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
            return;
        }
        if (!window.MediaRecorder || !navigator.mediaDevices) {
            setStatus('Sprachaufnahme wird von diesem Browser nicht unterstützt.');
            return;
        }
        navigator.mediaDevices.getUserMedia({audio: true}).then((stream) => {
            mediaRecorder = new MediaRecorder(stream);
            chunks = [];
            mediaRecorder.ondataavailable = (event) => chunks.push(event.data);
            mediaRecorder.onstop = () => {
                stream.getTracks().forEach((track) => track.stop());
                const mimeType = mediaRecorder.mimeType || 'audio/webm';
                const extension = mimeType.includes('ogg') ? 'ogg' : (mimeType.includes('mp4') ? 'm4a' : 'webm');
                const formData = new FormData();
                formData.append('audio', new Blob(chunks, {type: mimeType}), 'jarvis.' + extension);
                formData.append('_token', csrfToken);
                micBtn.classList.remove('bg-rose-600');
                ask(formData);
            };
            mediaRecorder.start();
            micBtn.classList.add('bg-rose-600');
            setStatus('🔴 Aufnahme läuft – zum Stoppen erneut auf 🎤 klicken.');
        }).catch(() => setStatus('Mikrofon nicht verfügbar.'));
    });

    if (!window.speechSynthesis && speakToggle) {
        speakToggle.checked = false;
        speakToggle.disabled = true;
    }
}
