/*
 * Push-to-talk (Businesspilot 2.0)
 * Aufnahme nur nach bewusstem Button-Druck, Upload, Transkriptvorschau zum
 * Pruefen und Bearbeiten vor dem Senden. Audio-Rohdaten loescht der Server
 * nach der Transkription (Retention-Policy).
 */
const voice = document.querySelector('[data-meeting-voice]');
if (voice) {
    const uploadUrl = voice.dataset.uploadUrl;
    const recordBtn = voice.querySelector('[data-voice-record]');
    const statusEl = voice.querySelector('[data-voice-status]');
    const previewEl = voice.querySelector('[data-voice-preview]');
    const transcriptInput = previewEl ? previewEl.querySelector('textarea') : null;
    const csrfToken = voice.dataset.voiceToken;

    let mediaRecorder = null;
    let chunks = [];

    const setStatus = (text) => {
        if (statusEl) {
            statusEl.textContent = text;
        }
    };

    recordBtn.addEventListener('pointerdown', () => {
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
                upload(new Blob(chunks, {type: mediaRecorder.mimeType}));
            };
            mediaRecorder.start();
            recordBtn.classList.add('bg-rose-600');
            setStatus('🔴 Aufnahme … beim Loslassen wird übertragen.');
        }).catch(() => setStatus('Mikrofon nicht verfügbar.'));
    });

    recordBtn.addEventListener('pointerup', () => {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
        }
        recordBtn.classList.remove('bg-rose-600');
    });

    const upload = (blob) => {
        setStatus('⏳ Transkription läuft …');
        const formData = new FormData();
        formData.append('audio', blob, 'aufnahme.webm');
        formData.append('_token', csrfToken);
        fetch(uploadUrl, {method: 'POST', body: formData, headers: {Accept: 'application/json'}})
            .then((response) => (response.ok ? response.json() : response.json().then((d) => Promise.reject(new Error(d.error || 'Upload fehlgeschlagen.')))))
            .then((data) => poll(data.voiceSessionId))
            .catch((error) => setStatus('❌ ' + error.message));
    };

    const poll = (sessionId) => {
        const timer = setInterval(() => {
            fetch('/voice/sessions/' + sessionId, {headers: {Accept: 'application/json'}})
                .then((response) => response.json())
                .then((data) => {
                    if ('transcribed' === data.status) {
                        clearInterval(timer);
                        setStatus('Transkript geprüft bearbeiten und senden:');
                        if (previewEl) {
                            previewEl.classList.remove('hidden');
                            if (transcriptInput) {
                                transcriptInput.value = data.transcript ?? '';
                            }
                        }
                    } else if ('failed' === data.status) {
                        clearInterval(timer);
                        setStatus('❌ Transkription fehlgeschlagen. Der Textchat bleibt nutzbar.');
                    }
                })
                .catch(() => clearInterval(timer));
        }, 2000);
    };

    if (previewEl) {
        // Senden laeuft als normaler Formular-POST (CSRF-gesichert), Verwerfen nur lokal:
        const discardBtn = previewEl.querySelector('[data-voice-discard]');
        discardBtn.addEventListener('click', () => {
            previewEl.classList.add('hidden');
            setStatus('');
        });
    }
}
