{{-- Oto Bot Floating Chat --}}

{{-- Floating Chat Panel --}}
<div id="otoBotPanel" class="fixed max-lg:inset-0 lg:bottom-6 right-6 z-[9998] hidden">
    <div class="w-full lg:w-[440px] bg-white lg:rounded-2xl shadow-2xl flex flex-col overflow-hidden h-full lg:h-[80vh]">

        {{-- Header --}}
        <div class="flex items-center justify-between px-4 py-3">
            <div class="w-8 h-8 bg-neutral-900 rounded-full flex items-center justify-center flex-shrink-0 opacity-0">
                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.99999 11C7.80221 11 7.60887 11.0586 7.44442 11.1685C7.27997 11.2784 7.1518 11.4346 7.07611 11.6173C7.00042 11.8 6.98062 12.0011 7.0192 12.1951C7.05779 12.3891 7.15303 12.5673 7.29288 12.7071C7.43273 12.847 7.61092 12.9422 7.8049 12.9808C7.99888 13.0194 8.19995 12.9996 8.38267 12.9239C8.5654 12.8482 8.72158 12.72 8.83146 12.5556C8.94134 12.3911 8.99999 12.1978 8.99999 12C8.99999 11.7348 8.89463 11.4804 8.70709 11.2929C8.51956 11.1054 8.2652 11 7.99999 11V11ZM12 11C11.8022 11 11.6089 11.0586 11.4444 11.1685C11.28 11.2784 11.1518 11.4346 11.0761 11.6173C11.0004 11.8 10.9806 12.0011 11.0192 12.1951C11.0578 12.3891 11.153 12.5673 11.2929 12.7071C11.4327 12.847 11.6109 12.9422 11.8049 12.9808C11.9989 13.0194 12.1999 12.9996 12.3827 12.9239C12.5654 12.8482 12.7216 12.72 12.8315 12.5556C12.9413 12.3911 13 12.1978 13 12C13 11.7348 12.8946 11.4804 12.7071 11.2929C12.5196 11.1054 12.2652 11 12 11ZM16 11C15.8022 11 15.6089 11.0586 15.4444 11.1685C15.28 11.2784 15.1518 11.4346 15.0761 11.6173C15.0004 11.8 14.9806 12.0011 15.0192 12.1951C15.0578 12.3891 15.153 12.5673 15.2929 12.7071C15.4327 12.847 15.6109 12.9422 15.8049 12.9808C15.9989 13.0194 16.1999 12.9996 16.3827 12.9239C16.5654 12.8482 16.7216 12.72 16.8315 12.5556C16.9413 12.3911 17 12.1978 17 12C17 11.7348 16.8946 11.4804 16.7071 11.2929C16.5196 11.1054 16.2652 11 16 11ZM12 2C10.6868 2 9.38641 2.25866 8.17315 2.7612C6.9599 3.26375 5.85751 4.00035 4.92892 4.92893C3.05356 6.8043 1.99999 9.34784 1.99999 12C1.99125 14.3091 2.79078 16.5485 4.25999 18.33L2.25999 20.33C2.12123 20.4706 2.02723 20.6492 1.98986 20.8432C1.95249 21.0372 1.97341 21.2379 2.04999 21.42C2.13305 21.5999 2.26769 21.7511 2.43683 21.8544C2.60598 21.9577 2.80199 22.0083 2.99999 22H12C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 9.34784 20.9464 6.8043 19.0711 4.92893C17.1957 3.05357 14.6522 2 12 2V2ZM12 20H5.40999L6.33999 19.07C6.43448 18.9774 6.50965 18.8669 6.56114 18.7451C6.61264 18.6232 6.63944 18.4923 6.63999 18.36C6.63623 18.0962 6.5284 17.8446 6.33999 17.66C5.03057 16.352 4.21516 14.6305 4.03268 12.7888C3.8502 10.947 4.31193 9.09901 5.33922 7.55952C6.3665 6.02004 7.89578 4.88436 9.6665 4.34597C11.4372 3.80759 13.3398 3.8998 15.0502 4.60691C16.7606 5.31402 18.1728 6.59227 19.0464 8.22389C19.92 9.85551 20.2009 11.7395 19.8411 13.555C19.4814 15.3705 18.5033 17.005 17.0735 18.1802C15.6438 19.3554 13.8508 19.9985 12 20V20Z"/>
                </svg>
            </div>
            <div class="text-center">
                <p class="text-sm font-semibold text-neutral-700 leading-none">Oto Bot</p>
            </div>
            <button id="otoBotClose" class="p-1 rounded-lg hover:bg-neutral-100 transition-colors" aria-label="Tutup chat">
                <svg class="w-6 h-6 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Messages --}}
        <div id="otoBotMessages" class="flex-1 overflow-y-auto px-4 py-4 space-y-3">
            {{-- Initial greeting --}}
            <div class="flex gap-2.5 items-end">
                <div class="w-6 h-6 bg-neutral-600 rounded-full flex items-center justify-center flex-shrink-0 mb-0.5">
                    <svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C10.6868 2 9.38641 2.25866 8.17315 2.7612C6.9599 3.26375 5.85751 4.00035 4.92892 4.92893C3.05356 6.8043 1.99999 9.34784 1.99999 12C1.99125 14.3091 2.79078 16.5485 4.25999 18.33L2.25999 20.33C2.12123 20.4706 2.02723 20.6492 1.98986 20.8432C1.95249 21.0372 1.97341 21.2379 2.04999 21.42C2.13305 21.5999 2.26769 21.7511 2.43683 21.8544C2.60598 21.9577 2.80199 22.0083 2.99999 22H12C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 9.34784 20.9464 6.8043 19.0711 4.92893C17.1957 3.05357 14.6522 2 12 2Z"/>
                    </svg>
                </div>
                <div class="bg-neutral-100 rounded-2xl rounded-bl-sm px-3.5 py-2.5 shadow-sm max-w-[80%]">
                    <p class="text-sm text-neutral-800">Halo! Saya <strong>Oto Bot</strong>, asisten virtual Otoproject. 👋</p>
                    <p class="text-sm text-neutral-800 mt-1">Ada yang bisa saya bantu tentang produk aksesori mobil kami?</p>
                </div>
            </div>

            {{-- Quick replies --}}
            <div id="quickReplies" class="flex flex-wrap gap-2 pl-8">
                <button onclick="otoBotQuickReply('Apa saja produk Otoproject?')" class="text-xs px-3 py-1.5 bg-white border border-neutral-200 rounded-full text-neutral-700 hover:border-neutral-400 hover:bg-neutral-50 transition-colors">
                    Produk apa saja?
                </button>
                <button onclick="otoBotQuickReply('Berapa harga karpet mobil?')" class="text-xs px-3 py-1.5 bg-white border border-neutral-200 rounded-full text-neutral-700 hover:border-neutral-400 hover:bg-neutral-50 transition-colors">
                    Harga karpet
                </button>
                <button onclick="otoBotQuickReply('Bagaimana cara pesan produk?')" class="text-xs px-3 py-1.5 bg-white border border-neutral-200 rounded-full text-neutral-700 hover:border-neutral-400 hover:bg-neutral-50 transition-colors">
                    Cara pesan
                </button>
                <button onclick="otoBotQuickReply('Produk untuk keamanan mobil apa saja?')" class="text-xs px-3 py-1.5 bg-white border border-neutral-200 rounded-full text-neutral-700 hover:border-neutral-400 hover:bg-neutral-50 transition-colors">
                    Produk keamanan
                </button>
            </div>
        </div>

        {{-- Input --}}
        <div class="px-3 py-3 bg-white border-t border-neutral-100 ">
            <div class="flex items-end gap-2 ring-transparent ring-2 focus-within:ring-neutral-400 bg-neutral-100 rounded-md px-2 py-2">
                <textarea
                    id="otoBotInput"
                    placeholder="Ketik pesan..."
                    rows="1"
                    class="flex-1 bg-transparent text-sm text-neutral-900 placeholder-neutral-500 font-semibold resize-none outline-none pt-0.5 pb-1 px-2 max-h-24"
                    style="line-height: 1.5;"
                    onkeydown="otoBotHandleKey(event)"
                    oninput="otoBotAutoResize(this)"
                ></textarea>
                <button
                    id="otoBotSendBtn"
                    onclick="otoBotSend()"
                    class="w-7 h-7 bg-neutral-900 rounded flex items-center justify-center flex-shrink-0 hover:bg-neutral-700 transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                    aria-label="Kirim pesan"
                >
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5M5 12l7-7 7 7"/>
                    </svg>
                </button>
            </div>
            <p class="text-center text-xs text-neutral-600 mt-2">Oto Bot tidak selalu akurat dan dapat melakukan kesalahan.</p>
        </div>
    </div>
</div>

{{-- Floating Toggle Button (mobile / fallback) --}}
<button
    id="otoBotFab"
    onclick="otoBotToggle()"
    class="fixed bottom-6 right-6 z-[9997] w-12 h-12 bg-neutral-900 rounded-full shadow-lg flex items-center justify-center hover:bg-neutral-700 transition-all duration-200 hidden"
    aria-label="Buka Oto Bot"
>
    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <path d="M7.99999 11C7.80221 11 7.60887 11.0586 7.44442 11.1685C7.27997 11.2784 7.1518 11.4346 7.07611 11.6173C7.00042 11.8 6.98062 12.0011 7.0192 12.1951C7.05779 12.3891 7.15303 12.5673 7.29288 12.7071C7.43273 12.847 7.61092 12.9422 7.8049 12.9808C7.99888 13.0194 8.19995 12.9996 8.38267 12.9239C8.5654 12.8482 8.72158 12.72 8.83146 12.5556C8.94134 12.3911 8.99999 12.1978 8.99999 12C8.99999 11.7348 8.89463 11.4804 8.70709 11.2929C8.51956 11.1054 8.2652 11 7.99999 11V11ZM12 11C11.8022 11 11.6089 11.0586 11.4444 11.1685C11.28 11.2784 11.1518 11.4346 11.0761 11.6173C11.0004 11.8 10.9806 12.0011 11.0192 12.1951C11.0578 12.3891 11.153 12.5673 11.2929 12.7071C11.4327 12.847 11.6109 12.9422 11.8049 12.9808C11.9989 13.0194 12.1999 12.9996 12.3827 12.9239C12.5654 12.8482 12.7216 12.72 12.8315 12.5556C12.9413 12.3911 13 12.1978 13 12C13 11.7348 12.8946 11.4804 12.7071 11.2929C12.5196 11.1054 12.2652 11 12 11ZM16 11C15.8022 11 15.6089 11.0586 15.4444 11.1685C15.28 11.2784 15.1518 11.4346 15.0761 11.6173C15.0004 11.8 14.9806 12.0011 15.0192 12.1951C15.0578 12.3891 15.153 12.5673 15.2929 12.7071C15.4327 12.847 15.6109 12.9422 15.8049 12.9808C15.9989 13.0194 16.1999 12.9996 16.3827 12.9239C16.5654 12.8482 16.7216 12.72 16.8315 12.5556C16.9413 12.3911 17 12.1978 17 12C17 11.7348 16.8946 11.4804 16.7071 11.2929C16.5196 11.1054 16.2652 11 16 11ZM12 2C10.6868 2 9.38641 2.25866 8.17315 2.7612C6.9599 3.26375 5.85751 4.00035 4.92892 4.92893C3.05356 6.8043 1.99999 9.34784 1.99999 12C1.99125 14.3091 2.79078 16.5485 4.25999 18.33L2.25999 20.33C2.12123 20.4706 2.02723 20.6492 1.98986 20.8432C1.95249 21.0372 1.97341 21.2379 2.04999 21.42C2.13305 21.5999 2.26769 21.7511 2.43683 21.8544C2.60598 21.9577 2.80199 22.0083 2.99999 22H12C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 9.34784 20.9464 6.8043 19.0711 4.92893C17.1957 3.05357 14.6522 2 12 2V2ZM12 20H5.40999L6.33999 19.07C6.43448 18.9774 6.50965 18.8669 6.56114 18.7451C6.61264 18.6232 6.63944 18.4923 6.63999 18.36C6.63623 18.0962 6.5284 17.8446 6.33999 17.66C5.03057 16.352 4.21516 14.6305 4.03268 12.7888C3.8502 10.947 4.31193 9.09901 5.33922 7.55952C6.3665 6.02004 7.89578 4.88436 9.6665 4.34597C11.4372 3.80759 13.3398 3.8998 15.0502 4.60691C16.7606 5.31402 18.1728 6.59227 19.0464 8.22389C19.92 9.85551 20.2009 11.7395 19.8411 13.555C19.4814 15.3705 18.5033 17.005 17.0735 18.1802C15.6438 19.3554 13.8508 19.9985 12 20V20Z"/>
    </svg>
</button>

<script>
(function () {
    const GEMINI_API_KEY = 'AIzaSyAGDIj4rpZvysHZ_USZExdfFU8bbxTWYSA';
    const GEMINI_URL = `https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=${GEMINI_API_KEY}`;

    const SYSTEM_PROMPT = `Kamu adalah Oto Bot, asisten virtual resmi dari Otoproject — brand aksesori mobil premium asal Indonesia.

Tugasmu adalah membantu calon pelanggan dan pelanggan setia Otoproject dengan ramah, informatif, dan profesional dalam Bahasa Indonesia.

Informasi tentang Otoproject:
- Otoproject adalah brand aksesori mobil premium yang berfokus pada kualitas, keamanan, kenyamanan, dan estetika kendaraan.
- Produk Otoproject terbagi dalam 3 kategori:
  1. **Kenyamanan (Comfort)** — meliputi karpet mobil 3D/4D, karpet bagasi, bantal leher, dan aksesori interior yang meningkatkan kenyamanan berkendara.
  2. **Keamanan (Safety)** — meliputi produk seperti pengaman anak, aksesori yang meningkatkan keselamatan berkendara.
  3. **Estetika (Style)** — meliputi produk dekorasi dan aksesori eksterior/interior yang mempercantik tampilan kendaraan.
- Produk tersedia di website resmi dan Shopee: https://shopee.co.id/otoproject
- Untuk pemesanan atau konsultasi, pelanggan bisa mengisi form di halaman kontak website.
- Otoproject melayani berbagai jenis mobil dan menyediakan produk custom fit untuk berbagai merek kendaraan.

Panduan menjawab:
- Jawab dengan singkat, jelas, dan ramah.
- Gunakan Bahasa Indonesia yang baik dan sopan.
- Jika ditanya harga spesifik, sarankan untuk mengecek website atau Shopee karena harga dapat berubah.
- Jika tidak tahu jawaban, akui dengan jujur dan arahkan ke kontak resmi.
- Jangan membuat informasi atau harga yang tidak kamu ketahui.
- Batasi jawaban maksimal 3-4 paragraf pendek.`;

    // Conversation history for context
    let conversationHistory = [];
    let isLoading = false;

    // Panel state
    const panel = document.getElementById('otoBotPanel');
    const fab = document.getElementById('otoBotFab');

    window.otoBotToggle = function () {
        const isHidden = panel.classList.contains('hidden');
        if (isHidden) {
            panel.classList.remove('hidden');
            panel.style.opacity = '0';
            panel.style.transform = 'translateY(12px)';
            requestAnimationFrame(() => {
                panel.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
                panel.style.opacity = '1';
                panel.style.transform = 'translateY(0)';
            });
            document.getElementById('otoBotInput').focus();
        } else {
            panel.style.transition = 'opacity 0.15s ease, transform 0.15s ease';
            panel.style.opacity = '0';
            panel.style.transform = 'translateY(12px)';
            setTimeout(() => panel.classList.add('hidden'), 150);
        }
    };

    // Close button
    document.getElementById('otoBotClose').addEventListener('click', window.otoBotToggle);

    // Quick reply
    window.otoBotQuickReply = function (text) {
        // Remove quick replies
        const qr = document.getElementById('quickReplies');
        if (qr) qr.remove();

        document.getElementById('otoBotInput').value = text;
        otoBotSend();
    };

    // Auto resize textarea
    window.otoBotAutoResize = function (el) {
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 96) + 'px';
    };

    // Key handler
    window.otoBotHandleKey = function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            otoBotSend();
        }
    };

    // Append message bubble
    function appendMessage(role, text) {
        const container = document.getElementById('otoBotMessages');
        const isBot = role === 'bot';

        // Remove quick replies on first user message
        const qr = document.getElementById('quickReplies');
        if (qr && !isBot) qr.remove();

        const wrapper = document.createElement('div');
        wrapper.className = isBot
            ? 'flex gap-2.5 items-end'
            : 'flex justify-end';

        if (isBot) {
            wrapper.innerHTML = `
                <div class="w-6 h-6 bg-neutral-900 rounded-full flex items-center justify-center flex-shrink-0 mb-0.5">
                    <svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C10.6868 2 9.38641 2.25866 8.17315 2.7612C6.9599 3.26375 5.85751 4.00035 4.92892 4.92893C3.05356 6.8043 1.99999 9.34784 1.99999 12C1.99125 14.3091 2.79078 16.5485 4.25999 18.33L2.25999 20.33C2.12123 20.4706 2.02723 20.6492 1.98986 20.8432C1.95249 21.0372 1.97341 21.2379 2.04999 21.42C2.13305 21.5999 2.26769 21.7511 2.43683 21.8544C2.60598 21.9577 2.80199 22.0083 2.99999 22H12C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 9.34784 20.9464 6.8043 19.0711 4.92893C17.1957 3.05357 14.6522 2 12 2Z"/>
                    </svg>
                </div>
                <div class="bg-white rounded-2xl rounded-bl-sm px-3.5 py-2.5 shadow-sm max-w-[80%] bot-bubble">
                    <p class="text-sm text-neutral-800 whitespace-pre-wrap leading-relaxed"></p>
                </div>`;
        } else {
            wrapper.innerHTML = `
                <div class="bg-neutral-900 rounded-2xl rounded-br-sm px-3.5 py-2.5 max-w-[80%]">
                    <p class="text-sm text-white whitespace-pre-wrap leading-relaxed">${escapeHtml(text)}</p>
                </div>`;
        }

        container.appendChild(wrapper);
        scrollToBottom();
        return wrapper;
    }

    // Typing indicator
    function showTyping() {
        const container = document.getElementById('otoBotMessages');
        const wrapper = document.createElement('div');
        wrapper.id = 'otoBotTyping';
        wrapper.className = 'flex gap-2.5 items-end';
        wrapper.innerHTML = `
            <div class="w-6 h-6 bg-neutral-900 rounded-full flex items-center justify-center flex-shrink-0 mb-0.5">
                <svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C10.6868 2 9.38641 2.25866 8.17315 2.7612C6.9599 3.26375 5.85751 4.00035 4.92892 4.92893C3.05356 6.8043 1.99999 9.34784 1.99999 12C1.99125 14.3091 2.79078 16.5485 4.25999 18.33L2.25999 20.33C2.12123 20.4706 2.02723 20.6492 1.98986 20.8432C1.95249 21.0372 1.97341 21.2379 2.04999 21.42C2.13305 21.5999 2.26769 21.7511 2.43683 21.8544C2.60598 21.9577 2.80199 22.0083 2.99999 22H12C14.6522 22 17.1957 20.9464 19.0711 19.0711C20.9464 17.1957 22 14.6522 22 12C22 9.34784 20.9464 6.8043 19.0711 4.92893C17.1957 3.05357 14.6522 2 12 2Z"/>
                </svg>
            </div>
            <div class="bg-white rounded-2xl rounded-bl-sm px-4 py-3 shadow-sm">
                <div class="flex gap-1 items-center h-3">
                    <div class="w-1.5 h-1.5 bg-neutral-400 rounded-full animate-bounce" style="animation-delay:0ms"></div>
                    <div class="w-1.5 h-1.5 bg-neutral-400 rounded-full animate-bounce" style="animation-delay:150ms"></div>
                    <div class="w-1.5 h-1.5 bg-neutral-400 rounded-full animate-bounce" style="animation-delay:300ms"></div>
                </div>
            </div>`;
        container.appendChild(wrapper);
        scrollToBottom();
    }

    function removeTyping() {
        const t = document.getElementById('otoBotTyping');
        if (t) t.remove();
    }

    function scrollToBottom() {
        const container = document.getElementById('otoBotMessages');
        container.scrollTop = container.scrollHeight;
    }

    function escapeHtml(str) {
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Format bot text: bold **text**
    function formatText(text) {
        return text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.*?)\*/g, '<em>$1</em>');
    }

    // Gemini API call with retry (mirrors otobot-ai.html)
    async function geminiCallWithRetry(contents, attempt = 1) {
        const MAX_ATTEMPTS = 3;
        const resp = await fetch(GEMINI_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ contents })
        });
        const data = await resp.json();

        if (data.error) {
            const msg  = data.error.message || '';
            const code = data.error.code || resp.status;
            const retryable = code === 429 || code === 503 ||
                /high demand|overloaded|try again/i.test(msg);

            if (retryable && attempt < MAX_ATTEMPTS) {
                const waitMs = attempt * 6000;
                await new Promise(r => setTimeout(r, waitMs));
                return geminiCallWithRetry(contents, attempt + 1);
            }
            if (retryable) {
                throw new Error('Oto Bot sedang terlalu sibuk. Silakan tunggu sebentar lalu coba lagi. 🙏');
            }
            throw new Error(`Maaf, terjadi kesalahan: ${msg}`);
        }

        return data.candidates[0].content.parts[0].text;
    }

    // Main send function
    window.otoBotSend = async function () {
        if (isLoading) return;

        const input = document.getElementById('otoBotInput');
        const sendBtn = document.getElementById('otoBotSendBtn');
        const text = input.value.trim();
        if (!text) return;

        // Reset input
        input.value = '';
        input.style.height = 'auto';

        isLoading = true;
        sendBtn.disabled = true;

        // Append user message
        appendMessage('user', text);

        // Add to history
        conversationHistory.push({ role: 'user', parts: [{ text }] });

        // Show typing
        showTyping();

        try {
            // Build contents: system prompt injected as first user turn
            const contents = [
                { role: 'user', parts: [{ text: '[SYSTEM] ' + SYSTEM_PROMPT }] },
                { role: 'model', parts: [{ text: 'Siap! Saya Oto Bot, asisten virtual Otoproject. Ada yang bisa saya bantu?' }] },
                ...conversationHistory.map(item => ({
                    role: item.role === 'bot' ? 'model' : item.role,
                    parts: item.parts
                }))
            ];

            const reply = await geminiCallWithRetry(contents);

            removeTyping();

            // Add to history
            conversationHistory.push({ role: 'model', parts: [{ text: reply }] });

            // Append bot message and animate text
            const msgWrapper = appendMessage('bot', '');
            const p = msgWrapper.querySelector('.bot-bubble p');
            let i = 0;
            const speed = 12;
            function typeChar() {
                if (i < reply.length) {
                    p.innerHTML = formatText(reply.slice(0, i + 1));
                    i++;
                    scrollToBottom();
                    setTimeout(typeChar, speed);
                }
            }
            typeChar();

        } catch (err) {
            removeTyping();
            conversationHistory.pop();
            appendMessage('bot', err.message || 'Maaf, terjadi kesalahan koneksi. Silakan coba beberapa saat lagi.');
            console.error('Oto Bot error:', err);
        } finally {
            isLoading = false;
            sendBtn.disabled = false;
            input.focus();
        }
    };
})();
</script>
