@php
    $layout = auth()->user()->isPatient() ? 'patient-layout' : 'nurse-layout';
@endphp

<x-dynamic-component :component="$layout">
    <div class="min-h-screen bg-fixed bg-cover py-4 px-4 relative"
        style="background-image: url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1600&h=900&fit=crop');">

        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>

        <div class="max-w-5xl mx-auto relative z-10 h-full">
            <!-- Chat Container -->
            <div class="bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10 shadow-2xl overflow-hidden flex flex-col transition-all duration-300"
                style="height: calc(100vh - 6rem);">

                <!-- Chat Header -->
                <div
                    class="bg-white/5 backdrop-blur-md border-b border-white/10 p-4 flex items-center justify-between z-20 shadow-lg">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('messages.index') }}"
                            class="group p-2 rounded-full hover:bg-white/10 text-slate-400 hover:text-white transition-all duration-300 flex items-center gap-2">
                            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span class="hidden sm:inline text-sm font-medium">Back</span>
                        </a>

                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 p-0.5 shadow-md ring-2 ring-white/10">
                                <div
                                    class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center overflow-hidden">
                                    @if(empty($otherUser->profile_photo_url) || str_contains($otherUser->profile_photo_url, 'ui-avatars'))
                                        <div
                                            class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                                            {{ strtoupper(substr($otherUser->name, 0, 2)) }}
                                        </div>
                                    @else
                                        <img src="{{ $otherUser->profile_photo_url }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </div>

                            <div>
                                <h2 class="text-white font-bold text-base leading-tight">{{ $otherUser->name }}</h2>
                                <span
                                    class="inline-block text-[10px] uppercase tracking-wider font-bold px-1.5 py-0.5 rounded-full border {{ $otherUser->role === 'nurse' ? 'bg-blue-500/10 text-blue-300 border-blue-500/20' : 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20' }}">
                                    {{ $otherUser->role }}
                                </span>
                            </div>
                        </div>
                    </div>


                </div>

                <!-- Messages Area -->
                <div id="messages-container" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-6 scroll-smooth">
                    @forelse($messages as $message)
                                    @php
                                        $isSent = $message->sender_id === auth()->id();
                                    @endphp

                                    <div class="flex {{ $isSent ? 'justify-end' : 'justify-start' }} animate-fade-in-up"
                                        data-message-id="{{ $message->id }}">
                                        <div class="max-w-[85%] sm:max-w-[70%]">
                                            <div class="flex items-end gap-2 {{ $isSent ? 'flex-row-reverse' : 'flex-row' }}">
                                                <!-- Avatar (only for received messages) -->
                                                @if(!$isSent)
                                                    <div
                                                        class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-600 to-slate-700 p-0.5 flex-shrink-0 mb-1 shadow-sm">
                                                        <div
                                                            class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center overflow-hidden text-[10px] font-bold text-white">
                                                            {{ strtoupper(substr($otherUser->name, 0, 2)) }}
                                                        </div>
                                                    </div>
                                                @endif

                                                <!-- Message Bubble -->
                                                <div class="flex flex-col {{ $isSent ? 'items-end' : 'items-start' }}">
                                                    <div class="px-5 py-3 shadow-md backdrop-blur-sm border 
                                                            {{ $isSent
                        ? 'bg-gradient-to-br from-primary-600 to-primary-500 text-white rounded-2xl rounded-tr-sm border-primary-400/20'
                        : 'bg-white/10 text-slate-100 rounded-2xl rounded-tl-sm border-white/5' 
                                                            }}">
                                                        @if($message->type === 'voice' && $message->voice_path)
                                                            {{-- Voice message player --}}
                                                            <div class="voice-player flex items-center gap-3 min-w-[200px]"
                                                                data-src="{{ asset('storage/' . $message->voice_path) }}">
                                                                <button type="button"
                                                                    class="voice-play-btn flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center transition-all duration-200 hover:scale-110 {{ $isSent ? 'bg-white/20 hover:bg-white/30 text-white' : 'bg-white/15 hover:bg-white/25 text-white' }}">
                                                                    <svg class="play-icon w-4 h-4 ml-0.5" fill="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path d="M8 5v14l11-7z" />
                                                                    </svg>
                                                                    <svg class="pause-icon w-4 h-4 hidden" fill="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
                                                                    </svg>
                                                                </button>
                                                                <div class="flex-1 flex flex-col gap-1">
                                                                    <div class="voice-waveform flex items-center gap-[2px] h-6"></div>
                                                                    <div class="flex justify-between">
                                                                        <span
                                                                            class="voice-current-time text-[10px] {{ $isSent ? 'text-white/70' : 'text-slate-400' }}">0:00</span>
                                                                        <span
                                                                            class="voice-total-time text-[10px] {{ $isSent ? 'text-white/70' : 'text-slate-400' }}">{{ gmdate($message->voice_duration >= 60 ? 'i:s' : '0:s', $message->voice_duration ?? 0) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <p class="text-sm leading-relaxed break-words whitespace-pre-wrap">
                                                                {{ $message->message }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="flex items-center gap-1 mt-1 px-1 opacity-70">
                                                        <span class="text-[10px] text-slate-400">
                                                            {{ $message->created_at->format('g:i A') }}
                                                        </span>
                                                        @if($isSent)
                                                            @if($message->is_read)
                                                                <span class="text-primary-400 text-[10px]">✓✓</span>
                                                            @else
                                                                <span class="text-slate-500 text-[10px]">✓</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                    @empty
                        <div class="flex flex-col items-center justify-center h-full text-center p-8">
                            <div
                                class="w-20 h-20 mb-6 rounded-full bg-white/5 border border-white/10 flex items-center justify-center shadow-xl animate-pulse">
                                <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Start a new conversation</h3>
                            <p class="text-slate-400 max-w-xs">Say hello to {{ $otherUser->name }}! Messages are private and
                                secure.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Message Input -->
                <div class="bg-white/5 backdrop-blur-md border-t border-white/10 p-4 z-20">
                    {{-- Normal text input form --}}
                    <form id="message-form" class="flex gap-3 items-end max-w-4xl mx-auto" style="display: flex;">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">

                        <div class="flex-1 relative group">
                            <div
                                class="absolute -inset-0.5 bg-gradient-to-r from-primary-500 to-purple-600 rounded-2xl opacity-20 group-hover:opacity-40 transition duration-300 blur-sm">
                            </div>
                            <textarea id="message-input" name="message" placeholder="Type a message..." rows="1"
                                class="relative block w-full bg-slate-800/80 border border-white/10 rounded-2xl px-5 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-0 focus:border-white/20 resize-none overflow-hidden min-h-[50px] max-h-[150px]"
                                required style="scrollbar-width: none;"></textarea>
                        </div>

                        {{-- Mic button --}}
                        <button type="button" id="voice-record-btn"
                            class="mb-0.5 p-3.5 bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white rounded-xl shadow-lg transition-all duration-200 transform hover:scale-105 active:scale-95"
                            title="Record voice message">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4M12 15a3 3 0 003-3V5a3 3 0 00-6 0v7a3 3 0 003 3z" />
                            </svg>
                        </button>

                        {{-- Send button --}}
                        <button type="submit"
                            class="mb-0.5 p-3.5 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white rounded-xl shadow-lg shadow-primary-500/20 transition-all duration-200 transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5 translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </form>

                    {{-- Recording UI (hidden by default) --}}
                    <div id="voice-recording-ui" class="hidden max-w-4xl mx-auto">
                        <div class="flex items-center gap-3">
                            {{-- Cancel button --}}
                            <button type="button" id="voice-cancel-btn"
                                class="p-3.5 bg-white/10 hover:bg-red-500/30 text-slate-300 hover:text-red-300 rounded-xl transition-all duration-200 transform hover:scale-105 active:scale-95"
                                title="Cancel recording">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            {{-- Recording indicator --}}
                            <div
                                class="flex-1 flex items-center gap-3 bg-slate-800/80 border border-white/10 rounded-2xl px-5 py-3">
                                <div
                                    class="recording-dot w-3 h-3 rounded-full bg-red-500 animate-pulse shadow-lg shadow-red-500/50">
                                </div>
                                <span class="text-red-400 text-sm font-medium">Recording</span>
                                <span id="voice-timer" class="text-slate-400 text-sm font-mono ml-auto">0:00</span>
                            </div>

                            {{-- Send voice button --}}
                            <button type="button" id="voice-send-btn"
                                class="p-3.5 bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-500 hover:to-primary-400 text-white rounded-xl shadow-lg shadow-primary-500/20 transition-all duration-200 transform hover:scale-105 active:scale-95">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* CustomScrollbar */
        #messages-container::-webkit-scrollbar {
            width: 6px;
        }

        #messages-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
        }

        #messages-container::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        #messages-container::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.4s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Waveform bars */
        .voice-waveform .wave-bar {
            width: 3px;
            border-radius: 2px;
            transition: background-color 0.15s;
        }

        .voice-waveform .wave-bar.played {
            background-color: rgba(255, 255, 255, 0.8);
        }

        .voice-waveform .wave-bar.unplayed {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .voice-waveform .wave-bar.received.played {
            background-color: rgba(148, 163, 184, 0.8);
        }

        .voice-waveform .wave-bar.received.unplayed {
            background-color: rgba(148, 163, 184, 0.3);
        }

        @keyframes pulse-recording {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.3;
            }
        }

        .recording-dot {
            animation: pulse-recording 1s ease-in-out infinite;
        }
    </style>

    <script>
        const conversationId = {{ $conversation->id }};
        const currentUserId = {{ auth()->id() }};
        const otherUserId = {{ $otherUser->id }};
        let lastMessageId = {{ $messages->last()->id ?? 0 }};
        let isPolling = false;

        // ── Voice recording state ─────────────
        let mediaRecorder = null;
        let audioChunks = [];
        let recordingStartTime = null;
        let recordingTimer = null;
        let recordedDuration = 0;

        // Auto-scroll to bottom
        function scrollToBottom() {
            const container = document.getElementById('messages-container');
            container.scrollTop = container.scrollHeight;
        }

        // Initial scroll
        scrollToBottom();

        // Auto-resize textarea
        const messageInput = document.getElementById('message-input');
        messageInput.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
            if (this.value === '') this.style.height = '50px';
        });

        // Handle Enter key (Shift+Enter for new line)
        messageInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.getElementById('message-form').dispatchEvent(new Event('submit'));
            }
        });

        // Handle text message form submission
        document.getElementById('message-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const message = messageInput.value.trim();

            if (!message) return;

            // Optimistic UI Update
            const tempId = 'temp-' + Date.now();
            const now = new Date();
            const tempMessage = {
                id: tempId,
                type: 'text',
                message: message,
                created_at: now.toISOString(),
                is_read: false
            };

            addMessageToUI(tempMessage, true, true);
            scrollToBottom();

            // Clear input
            messageInput.value = '';
            messageInput.style.height = '50px';
            messageInput.focus();

            try {
                const response = await fetch('{{ route("messages.send") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        receiver_id: otherUserId,
                        message: message
                    })
                });

                const data = await response.json();

                if (data.success) {
                    const tempEl = document.querySelector(`[data-message-id="${tempId}"]`);
                    if (tempEl) {
                        tempEl.setAttribute('data-message-id', data.message.id);
                    }
                    lastMessageId = data.message.id;
                }
            } catch (error) {
                console.error('Error sending message:', error);
                const tempEl = document.querySelector(`[data-message-id="${tempId}"]`);
                if (tempEl) {
                    tempEl.style.opacity = '0.5';
                }
            }
        });

        // ── Voice Recording ───────────────────
        const voiceRecordBtn = document.getElementById('voice-record-btn');
        const voiceCancelBtn = document.getElementById('voice-cancel-btn');
        const voiceSendBtn = document.getElementById('voice-send-btn');
        const voiceRecordingUI = document.getElementById('voice-recording-ui');
        const messageForm = document.getElementById('message-form');
        const voiceTimerEl = document.getElementById('voice-timer');

        voiceRecordBtn.addEventListener('click', startRecording);
        voiceCancelBtn.addEventListener('click', cancelRecording);
        voiceSendBtn.addEventListener('click', stopAndSendRecording);

        async function startRecording() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });

                audioChunks = [];
                mediaRecorder = new MediaRecorder(stream, { mimeType: getSupportedMimeType() });

                mediaRecorder.addEventListener('dataavailable', e => {
                    if (e.data.size > 0) audioChunks.push(e.data);
                });

                mediaRecorder.start();
                recordingStartTime = Date.now();

                // Show recording UI
                messageForm.style.display = 'none';
                voiceRecordingUI.classList.remove('hidden');

                // Start timer
                recordingTimer = setInterval(() => {
                    const elapsed = Math.floor((Date.now() - recordingStartTime) / 1000);
                    const mins = Math.floor(elapsed / 60);
                    const secs = elapsed % 60;
                    voiceTimerEl.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
                }, 1000);

            } catch (err) {
                console.error('Microphone access denied:', err);
                alert('Please allow microphone access to send voice messages.');
            }
        }

        function cancelRecording() {
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                mediaRecorder.stop();
                mediaRecorder.stream.getTracks().forEach(t => t.stop());
            }
            clearInterval(recordingTimer);
            audioChunks = [];
            mediaRecorder = null;

            // Restore text UI
            voiceRecordingUI.classList.add('hidden');
            messageForm.style.display = 'flex';
        }

        function stopAndSendRecording() {
            if (!mediaRecorder || mediaRecorder.state === 'inactive') return;

            recordedDuration = Math.floor((Date.now() - recordingStartTime) / 1000);
            if (recordedDuration < 1) recordedDuration = 1;

            mediaRecorder.addEventListener('stop', async () => {
                const mimeType = mediaRecorder.mimeType;
                const audioBlob = new Blob(audioChunks, { type: mimeType });

                // Stop mic tracks
                mediaRecorder.stream.getTracks().forEach(t => t.stop());
                clearInterval(recordingTimer);

                // Restore text UI
                voiceRecordingUI.classList.add('hidden');
                messageForm.style.display = 'flex';

                // Optimistic UI for voice
                const tempId = 'temp-voice-' + Date.now();
                const localUrl = URL.createObjectURL(audioBlob);
                const tempMessage = {
                    id: tempId,
                    type: 'voice',
                    voice_url: localUrl,
                    voice_duration: recordedDuration,
                    created_at: new Date().toISOString(),
                    is_read: false
                };
                addMessageToUI(tempMessage, true, true);
                scrollToBottom();

                // Upload
                const ext = mimeType.includes('webm') ? 'webm' : (mimeType.includes('mp4') ? 'mp4' : 'ogg');
                const formData = new FormData();
                formData.append('receiver_id', otherUserId);
                formData.append('voice', audioBlob, `voice.${ext}`);
                formData.append('voice_duration', recordedDuration);

                try {
                    const response = await fetch('{{ route("messages.send") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    const data = await response.json();
                    if (data.success) {
                        const tempEl = document.querySelector(`[data-message-id="${tempId}"]`);
                        if (tempEl) {
                            tempEl.setAttribute('data-message-id', data.message.id);
                            // Update audio source to server URL
                            const player = tempEl.querySelector('.voice-player');
                            if (player && data.voice_url) {
                                player.setAttribute('data-src', data.voice_url);
                            }
                        }
                        lastMessageId = data.message.id;
                    }
                } catch (error) {
                    console.error('Error sending voice message:', error);
                    const tempEl = document.querySelector(`[data-message-id="${tempId}"]`);
                    if (tempEl) tempEl.style.opacity = '0.5';
                }

                audioChunks = [];
                mediaRecorder = null;
            });

            mediaRecorder.stop();
        }

        function getSupportedMimeType() {
            const types = ['audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus', 'audio/mp4'];
            for (const type of types) {
                if (MediaRecorder.isTypeSupported(type)) return type;
            }
            return 'audio/webm';
        }

        // ── Add message to UI (text + voice) ──
        function addMessageToUI(message, isSent, isTemp = false) {
            const container = document.getElementById('messages-container');
            const messageDiv = document.createElement('div');
            messageDiv.className = `flex ${isSent ? 'justify-end' : 'justify-start'} animate-fade-in-up`;
            messageDiv.setAttribute('data-message-id', message.id);

            const date = new Date(message.created_at);
            const time = date.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

            const isVoice = message.type === 'voice';
            let bubbleContent = '';

            if (isVoice) {
                const voiceUrl = message.voice_url || '';
                const dur = message.voice_duration || 0;
                const durStr = Math.floor(dur / 60) + ':' + (dur % 60).toString().padStart(2, '0');
                bubbleContent = `
                    <div class="voice-player flex items-center gap-3 min-w-[200px]" data-src="${voiceUrl}">
                        <button type="button" class="voice-play-btn flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center transition-all duration-200 hover:scale-110 ${isSent ? 'bg-white/20 hover:bg-white/30 text-white' : 'bg-white/15 hover:bg-white/25 text-white'}">
                            <svg class="play-icon w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            <svg class="pause-icon w-4 h-4 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                        </button>
                        <div class="flex-1 flex flex-col gap-1">
                            <div class="voice-waveform flex items-center gap-[2px] h-6"></div>
                            <div class="flex justify-between">
                                <span class="voice-current-time text-[10px] ${isSent ? 'text-white/70' : 'text-slate-400'}">0:00</span>
                                <span class="voice-total-time text-[10px] ${isSent ? 'text-white/70' : 'text-slate-400'}">${durStr}</span>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                bubbleContent = `<p class="text-sm leading-relaxed break-words whitespace-pre-wrap">${escapeHtml(message.message)}</p>`;
            }

            messageDiv.innerHTML = `
        <div class="max-w-[85%] sm:max-w-[70%]">
            <div class="flex items-end gap-2 ${isSent ? 'flex-row-reverse' : 'flex-row'}">
                ${!isSent ? `
                     <div class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-600 to-slate-700 p-0.5 flex-shrink-0 mb-1 shadow-sm">
                        <div class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center overflow-hidden text-[10px] font-bold text-white">
                            {{ strtoupper(substr($otherUser->name, 0, 2)) }}
                        </div>
                    </div>
                ` : ''}
                <div class="flex flex-col ${isSent ? 'items-end' : 'items-start'}">
                    <div class="px-5 py-3 shadow-md backdrop-blur-sm border 
                        ${isSent
                    ? 'bg-gradient-to-br from-primary-600 to-primary-500 text-white rounded-2xl rounded-tr-sm border-primary-400/20'
                    : 'bg-white/10 text-slate-100 rounded-2xl rounded-tl-sm border-white/5'
                }">
                        ${bubbleContent}
                    </div>
                    <div class="flex items-center gap-1 mt-1 px-1 opacity-70">
                        <span class="text-[10px] text-slate-400">
                            ${time}
                        </span>
                        ${isSent ? `
                            ${isTemp ? '<span class="text-slate-500 text-[10px]">...</span>' :
                        (message.is_read ? '<span class="text-primary-400 text-[10px]">✓✓</span>' : '<span class="text-slate-500 text-[10px]">✓</span>')
                    }
                        ` : ''}
                    </div>
                </div>
            </div>
        </div>
    `;

            container.appendChild(messageDiv);

            // Init waveform for voice messages
            if (isVoice) {
                const player = messageDiv.querySelector('.voice-player');
                if (player) initVoicePlayer(player, !isSent);
            }
        }

        // ── Voice player init ─────────────────
        function initVoicePlayer(playerEl, isReceived) {
            const src = playerEl.getAttribute('data-src');
            const playBtn = playerEl.querySelector('.voice-play-btn');
            const playIcon = playerEl.querySelector('.play-icon');
            const pauseIcon = playerEl.querySelector('.pause-icon');
            const waveformContainer = playerEl.querySelector('.voice-waveform');
            const currentTimeEl = playerEl.querySelector('.voice-current-time');

            // Generate random waveform bars
            const barCount = 30;
            waveformContainer.innerHTML = '';
            const heights = [];
            for (let i = 0; i < barCount; i++) {
                const h = Math.random() * 18 + 6;
                heights.push(h);
                const bar = document.createElement('div');
                bar.className = `wave-bar ${isReceived ? 'received' : ''} unplayed`;
                bar.style.height = h + 'px';
                waveformContainer.appendChild(bar);
            }

            let audio = null;

            playBtn.addEventListener('click', () => {
                if (!audio) {
                    audio = new Audio(src);
                    audio.addEventListener('timeupdate', () => {
                        const pct = audio.currentTime / audio.duration;
                        const playedBars = Math.floor(pct * barCount);
                        waveformContainer.querySelectorAll('.wave-bar').forEach((bar, idx) => {
                            bar.classList.toggle('played', idx < playedBars);
                            bar.classList.toggle('unplayed', idx >= playedBars);
                        });
                        const m = Math.floor(audio.currentTime / 60);
                        const s = Math.floor(audio.currentTime % 60);
                        currentTimeEl.textContent = `${m}:${s.toString().padStart(2, '0')}`;
                    });
                    audio.addEventListener('ended', () => {
                        playIcon.classList.remove('hidden');
                        pauseIcon.classList.add('hidden');
                        waveformContainer.querySelectorAll('.wave-bar').forEach(bar => {
                            bar.classList.remove('played');
                            bar.classList.add('unplayed');
                        });
                        currentTimeEl.textContent = '0:00';
                    });
                }

                if (audio.paused) {
                    // Pause all other audio players first
                    document.querySelectorAll('.voice-player audio').forEach(a => a.pause());
                    document.querySelectorAll('.voice-play-btn .play-icon').forEach(i => i.classList.remove('hidden'));
                    document.querySelectorAll('.voice-play-btn .pause-icon').forEach(i => i.classList.add('hidden'));

                    audio.play();
                    playIcon.classList.add('hidden');
                    pauseIcon.classList.remove('hidden');
                } else {
                    audio.pause();
                    playIcon.classList.remove('hidden');
                    pauseIcon.classList.add('hidden');
                }
            });
        }

        // Init existing voice players on page load
        document.querySelectorAll('.voice-player').forEach(player => {
            const bubble = player.closest('.flex.justify-start, .flex.justify-end');
            const isReceived = bubble ? bubble.classList.contains('justify-start') : false;
            initVoicePlayer(player, isReceived);
        });

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Poll for new messages every 3 seconds
        setInterval(async function () {
            if (isPolling) return;
            isPolling = true;

            try {
                const response = await fetch(`/messages/conversation/${conversationId}/new?last_message_id=${lastMessageId}`);
                const data = await response.json();

                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(message => {
                        // Check if message already exists (deduplication)
                        if (!document.querySelector(`[data-message-id="${message.id}"]`)) {
                            const isSent = message.sender_id === currentUserId;
                            // Build voice_url for voice messages
                            if (message.type === 'voice' && message.voice_path) {
                                message.voice_url = `/storage/${message.voice_path}`;
                            }
                            addMessageToUI(message, isSent);
                            lastMessageId = message.id;
                        }
                    });
                    scrollToBottom();
                }
            } catch (error) {
                console.error('Error polling messages:', error);
            } finally {
                isPolling = false;
            }
        }, 3000);

        // Focus on input
        document.getElementById('message-input').focus();
    </script>
</x-dynamic-component>