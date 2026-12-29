{{-- Floating AI Assistant Chat Widget for PT CSS Depo --}}
<style>
@keyframes assistant-ping {
    75%, 100% { transform: scale(2); opacity: 0; }
}
@keyframes assistant-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.45; }
}
@keyframes assistant-bounce {
    0%, 100% { transform: translateY(-25%); animation-timing-function: cubic-bezier(0.8, 0, 1, 1); }
    50% { transform: translateY(0); animation-timing-function: cubic-bezier(0, 0, 0.2, 1); }
}
.assistant-ping { animation: assistant-ping 1.2s cubic-bezier(0, 0, 0.2, 1) infinite; }
.assistant-pulse { animation: assistant-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
.assistant-bounce { animation: assistant-bounce 1s infinite; }
.assistant-launcher {
    transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}
.assistant-launcher:hover { transform: scale(1.05); }
.assistant-launcher:active { transform: scale(0.95); }
.assistant-launcher-open { transform: rotate(90deg); }
.assistant-launcher-open:hover { transform: rotate(90deg) scale(1.05); }
.assistant-launcher-closed { background: linear-gradient(90deg, #1b3a82, #2563eb); }
.assistant-launcher-closed:hover { background: linear-gradient(90deg, #132c66, #1d4ed8); }
.assistant-brand-text { color: #1b3a82; }
[data-bs-theme="dark"] .assistant-brand-text,
html.dark .assistant-brand-text { color: #93c5fd; }
.assistant-chat-window {
    bottom: 6rem;
    right: 1rem;
    width: calc(100vw - 2rem);
    max-width: 420px;
    height: 580px;
    max-height: calc(100vh - 7.5rem);
    z-index: 1050;
}
@media (min-width: 576px) {
    .assistant-chat-window {
        right: 1.5rem;
        width: 420px;
    }
}
</style>

<div x-data="assistantChat()" x-cloak class="position-relative" style="z-index: 1050;">
    {{-- Floating Trigger Button --}}
    <div class="position-fixed d-flex flex-column align-items-end gap-3" style="bottom: 1.5rem; right: 1.5rem; pointer-events: auto; z-index: 1050;">
        {{-- Floating Greeting Toast (appears when chat is closed and hasn't been dismissed) --}}
        <div x-show="!isOpen && showGreeting"
             x-transition
             class="bg-body bg-opacity-75 backdrop-blur-md text-body fs-xs fw-medium py-2 px-3 rounded-4 shadow-lg border d-flex align-items-center gap-2"
             style="max-width: 22rem;">
            <span class="d-flex position-relative flex-shrink-0" style="width: 0.625rem; height: 0.625rem;">
                <span class="assistant-ping position-absolute d-inline-flex w-100 h-100 rounded-circle bg-success opacity-75"></span>
                <span class="position-relative d-inline-flex rounded-circle bg-success" style="width: 0.625rem; height: 0.625rem;"></span>
            </span>
            <div class="flex-grow-1">
                <span class="fw-bold assistant-brand-text">CSS Assistant:</span> Ada yang bisa kami bantu seputar depo & petikemas?
            </div>
            <button @click.stop="showGreeting = false" type="button" class="btn btn-sm p-1 border-0 text-body-secondary cursor-pointer">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Main Launcher Button --}}
        <button @click="toggleChat()"
                type="button"
                :class="isOpen ? 'btn-dark assistant-launcher-open text-white' : 'assistant-launcher-closed'"
                class="btn rounded-circle d-flex align-items-center justify-content-center p-0 border-0 cursor-pointer shadow-lg assistant-launcher"
                style="width: 3.5rem; height: 3.5rem;">

            <template x-if="!isOpen">
                <div class="position-relative d-flex align-items-center justify-content-center">
                    {{-- Chat / Bot Icon --}}
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    {{-- Pulse Dot --}}
                    <span class="position-absolute d-flex" style="top: -0.25rem; right: -0.25rem; width: 0.875rem; height: 0.875rem;">
                        <span class="assistant-ping position-absolute d-inline-flex w-100 h-100 rounded-circle bg-success opacity-75"></span>
                        <span class="position-relative d-inline-flex rounded-circle bg-success border border-2 border-white" style="width: 0.875rem; height: 0.875rem;"></span>
                    </span>
                </div>
            </template>

            <template x-if="isOpen">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </template>
        </button>
    </div>

    {{-- Chat Box Modal Window --}}
    <div x-show="isOpen"
         x-transition
         class="position-fixed bg-body rounded-4 shadow-lg border d-flex flex-column overflow-hidden assistant-chat-window">

        {{-- Chat Header --}}
        <div class="text-white px-3 py-3 d-flex align-items-center justify-content-between flex-shrink-0 shadow-sm"
             style="background: linear-gradient(90deg, #11244d, #1b3a82, #2563eb);">
            <div class="d-flex align-items-center gap-3">
                <div class="position-relative">
                    <div class="rounded-4 backdrop-blur-xs border border-white border-opacity-25 d-flex align-items-center justify-content-center text-white fw-bold fs-5"
                         style="width: 2.5rem; height: 2.5rem; background-color: rgba(255, 255, 255, 0.1);">
                        <svg width="24" height="24" style="color: #bae6fd;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="position-absolute bottom-0 end-0 rounded-circle bg-success border border-2"
                          style="width: 0.75rem; height: 0.75rem; border-color: #1b3a82 !important;"></span>
                </div>
                <div>
                    <h3 class="fw-bold fs-6 lh-sm d-flex align-items-center gap-2 mb-0">
                        CSS Depo Assistant
                        <span class="badge rounded-pill text-uppercase fw-bold fs-2xs border"
                              style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; border-color: rgba(52, 211, 153, 0.35) !important;">AI Bot</span>
                    </h3>
                    <p class="fs-xs text-white d-flex align-items-center gap-1 mt-1 mb-0">
                        <span class="d-inline-block rounded-circle bg-success assistant-pulse" style="width: 0.375rem; height: 0.375rem;"></span>
                        Online • Siap membantu 24 Jam
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-1">
                <button @click="resetChat()" type="button" title="Reset Percakapan" class="btn btn-sm p-1 border-0 text-white rounded-3 cursor-pointer">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
                <button @click="isOpen = false" type="button" title="Tutup Chat" class="btn btn-sm p-1 border-0 text-white rounded-3 cursor-pointer">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>
        </div>

        {{-- Quick Banner --}}
        <div class="bg-primary bg-opacity-10 px-3 py-2 border-bottom d-flex align-items-center justify-content-between fs-2xs text-body flex-shrink-0">
            <span class="d-flex align-items-center gap-1 text-truncate">
                <svg class="text-primary flex-shrink-0" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pusat Informasi Depo Petikemas & Bongkar Muat
            </span>
            <a href="/support" class="fw-semibold text-primary text-decoration-none flex-shrink-0 ms-2">Pusat Bantuan &rarr;</a>
        </div>

        {{-- Chat Messages Area --}}
        <div x-ref="chatContainer" class="flex-grow-1 overflow-y-auto p-3 d-flex flex-column gap-3 bg-body-tertiary" style="scroll-behavior: smooth;">

            {{-- Loop Messages --}}
            <template x-for="(msg, index) in messages" :key="index">
                <div>
                    {{-- Assistant Message --}}
                    <template x-if="msg.sender === 'bot'">
                        <div class="d-flex align-items-start gap-2" style="max-width: 90%;">
                            <div class="rounded-3 text-white d-flex align-items-center justify-content-center flex-shrink-0 fs-xs fw-bold shadow-sm"
                                 style="width: 1.75rem; height: 1.75rem; background-color: #1b3a82;">
                                <span>CSS</span>
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <div class="bg-body p-3 rounded-4 text-body fs-xs lh-base shadow-sm border"
                                     style="border-top-left-radius: 0.25rem !important;"
                                     x-html="msg.text">
                                </div>

                                {{-- Optional Action Links/Buttons --}}
                                <template x-if="msg.actions && msg.actions.length">
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <template x-for="(act, actIndex) in msg.actions" :key="actIndex">
                                            <a :href="act.url"
                                               :target="act.external ? '_blank' : '_self'"
                                               class="btn btn-sm btn-soft-indigo d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold fs-2xs rounded-2 text-decoration-none shadow-sm">
                                                <span x-text="act.label"></span>
                                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                            </a>
                                        </template>
                                    </div>
                                </template>

                                <span class="fs-2xs text-body-secondary ms-1" x-text="msg.time"></span>
                            </div>
                        </div>
                    </template>

                    {{-- User Message --}}
                    <template x-if="msg.sender === 'user'">
                        <div class="d-flex align-items-end justify-content-end gap-2 ms-auto" style="max-width: 90%;">
                            <div class="d-flex flex-column align-items-end gap-1">
                                <div class="text-white p-3 rounded-4 fs-xs lh-base shadow-sm"
                                     style="background: linear-gradient(90deg, #1b3a82, #2563eb); border-top-right-radius: 0.25rem !important; white-space: pre-line;"
                                     x-text="msg.text">
                                </div>
                                <span class="fs-2xs text-body-secondary me-1" x-text="msg.time"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- Typing Indicator --}}
            <div x-show="isTyping" class="d-flex align-items-center gap-2" style="max-width: 80%;">
                <div class="rounded-3 text-white d-flex align-items-center justify-content-center flex-shrink-0 fs-xs fw-bold"
                     style="width: 1.75rem; height: 1.75rem; background-color: #1b3a82;">
                    <span>CSS</span>
                </div>
                <div class="bg-body py-2 px-3 rounded-4 text-body-secondary fs-xs shadow-sm border d-flex align-items-center gap-1"
                     style="border-top-left-radius: 0.25rem !important;">
                    <span class="rounded-circle bg-secondary assistant-bounce" style="width: 0.5rem; height: 0.5rem; animation-delay: 0ms;"></span>
                    <span class="rounded-circle bg-secondary assistant-bounce" style="width: 0.5rem; height: 0.5rem; animation-delay: 150ms;"></span>
                    <span class="rounded-circle bg-secondary assistant-bounce" style="width: 0.5rem; height: 0.5rem; animation-delay: 300ms;"></span>
                </div>
            </div>
        </div>

        {{-- Quick Suggestion Pills --}}
        <div class="p-2 bg-body border-top flex-shrink-0">
            <p class="fs-2xs text-uppercase fw-bold text-body-secondary px-1 mb-1">Topik Cepat</p>
            <div class="d-flex align-items-center gap-1 overflow-x-auto pb-1 fs-2xs">
                <button @click="sendPredefined('Cek Denah Blok Kontainer')" type="button" class="btn btn-sm bg-body-secondary text-body border rounded-2 text-nowrap cursor-pointer fw-medium fs-2xs px-2 py-1">
                    🗺️ Cek Blok Depo
                </button>
                <button @click="sendPredefined('Alur Gate-In Receiving')" type="button" class="btn btn-sm bg-body-secondary text-body border rounded-2 text-nowrap cursor-pointer fw-medium fs-2xs px-2 py-1">
                    📥 Alur Gate-In
                </button>
                <button @click="sendPredefined('Alur Gate-Out Delivery')" type="button" class="btn btn-sm bg-body-secondary text-body border rounded-2 text-nowrap cursor-pointer fw-medium fs-2xs px-2 py-1">
                    📤 Alur Gate-Out
                </button>
                <button @click="sendPredefined('Layanan Stuffing dan Gudang')" type="button" class="btn btn-sm bg-body-secondary text-body border rounded-2 text-nowrap cursor-pointer fw-medium fs-2xs px-2 py-1">
                    📦 Stuffing & Gudang
                </button>
                <button @click="sendPredefined('Hubungi Customer Service')" type="button" class="btn btn-sm bg-body-secondary text-body border rounded-2 text-nowrap cursor-pointer fw-medium fs-2xs px-2 py-1">
                    📞 Kontak CS & WA
                </button>
            </div>
        </div>

        {{-- Chat Input Form --}}
        <div class="p-3 bg-body border-top flex-shrink-0">
            <form @submit.prevent="sendMessage()" class="d-flex align-items-center gap-2">
                <input autocomplete="off" type="text"
                       x-model="userInput"
                       x-ref="chatInput"
                       placeholder="Ketik pertanyaan tentang depo di sini..."
                       class="form-control form-control-sm rounded-3 bg-body-tertiary px-3 py-2"
                       :disabled="isTyping" />
                <button type="submit"
                        :disabled="!userInput.trim() || isTyping"
                        class="btn btn-indigo rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 p-0 cursor-pointer shadow-sm"
                        style="width: 2.5rem; height: 2.5rem;">
                    <svg width="16" height="16" style="transform: rotate(90deg);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
            <div class="d-flex align-items-center justify-content-between fs-2xs text-body-secondary mt-2 px-1">
                <span>Didukung oleh AI Knowledge Base PT CSS</span>
                <a href="https://wa.me/6281234567890?text=Halo%20CS%20PT%20CSS,%20saya%20butuh%20bantuan%20operasional%20depo" target="_blank" class="text-success text-decoration-none fw-semibold d-flex align-items-center gap-1">
                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    WhatsApp CS Langsung
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function assistantChat() {
    return {
        isOpen: false,
        showGreeting: true,
        isTyping: false,
        userInput: '',
        messages: [],
        
        init() {
            // Check localStorage or initial greeting
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            
            this.messages = [
                {
                    sender: 'bot',
                    text: `👋 <strong>Halo! Selamat datang di Layanan Bantuan PT Cipta Sinergi Sejahtera (CSS).</strong><br><br>Saya asisten virtual pintar Anda. Saya dapat membantu memberikan informasi seputar:<br>
                    • <strong>Denah & Monitoring Blok Depo</strong> (Blok A-M, ketersediaan slot, tier)<br>
                    • <strong>Prosedur Inbound (Gate-In) & Outbound (Gate-Out)</strong><br>
                    • <strong>Layanan Depo</strong> (Stuffing, Stripping, Pergudangan WMS, LOLO)<br>
                    • <strong>Portal Pelanggan & Kontak CS</strong><br><br>
                    Silakan pilih topik di bawah atau ketik pertanyaan Anda!`,
                    time: timeStr,
                    actions: [
                        { label: '🗺️ Buka Halaman Blok', url: '/block', external: false },
                        { label: '📖 Pusat Bantuan Lengkap', url: '/support', external: false }
                    ]
                }
            ];

            // Auto show greeting toast after 2 seconds
            setTimeout(() => {
                if (!this.isOpen) {
                    this.showGreeting = true;
                }
            }, 2000);
        },

        toggleChat() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.showGreeting = false;
                this.$nextTick(() => {
                    this.scrollToBottom();
                    if (this.$refs.chatInput) {
                        this.$refs.chatInput.focus();
                    }
                });
            }
        },

        resetChat() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            this.messages = [
                {
                    sender: 'bot',
                    text: `Percakapan telah direset. Ada hal lain yang ingin Anda ketahui tentang operasional depo petikemas PT CSS?`,
                    time: timeStr,
                    actions: [
                        { label: '🗺️ Denah Blok Depo', url: '/block', external: false },
                        { label: '📞 Hubungi CS', url: '/support#hubungi-kami', external: false }
                    ]
                }
            ];
            this.scrollToBottom();
        },

        sendPredefined(text) {
            this.userInput = text;
            this.sendMessage();
        },

        sendMessage() {
            const query = this.userInput.trim();
            if (!query || this.isTyping) return;

            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            // Add user message
            this.messages.push({
                sender: 'user',
                text: query,
                time: timeStr
            });

            this.userInput = '';
            this.scrollToBottom();
            this.isTyping = true;

            // Generate smart response with realistic delay
            setTimeout(() => {
                const response = this.generateBotResponse(query);
                this.messages.push({
                    sender: 'bot',
                    text: response.text,
                    time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                    actions: response.actions || []
                });
                this.isTyping = false;
                this.scrollToBottom();
            }, 600);
        },

        generateBotResponse(query) {
            const q = query.toLowerCase();

            // 1. Blok & Yard / Kapasitas / Slot / Tier
            if (q.includes('blok') || q.includes('denah') || q.includes('slot') || q.includes('tier') || q.includes('yard') || q.includes('kapasitas') || q.includes('posisi')) {
                return {
                    text: `<strong>Informasi Denah & Blok Depo PT CSS:</strong><br><br>
                    • Depo kami terbagi dalam <strong>Blok A sampai M</strong> dengan kapasitas penumpukan hingga <strong>5 Tier</strong>.<br>
                    • <strong>Warna Hijau</strong>: Slot tersedia & siap menerima kontainer baru.<br>
                    • <strong>Warna Merah</strong>: Slot sedang terisi kontainer (Occupied).<br>
                    • Anda dapat mengklik blok spesifik di halaman <em>Blok</em> untuk melihat detail susunan kontainer per Row, Slot, dan Tier.`,
                    actions: [
                        { label: '🔍 Buka Monitoring Blok', url: '/block', external: false },
                        { label: '📖 Panduan Denah Blok', url: '/support#panduan-blok', external: false }
                    ]
                };
            }

            // 2. Gate-In / Receiving / Masuk
            if (q.includes('gate-in') || q.includes('gate in') || q.includes('receiving') || q.includes('masuk') || q.includes('inbound') || q.includes('bongkar')) {
                return {
                    text: `<strong>Prosedur Inbound (Gate-In / Receiving):</strong><br><br>
                    1. <strong>Pemeriksaan Gate:</strong> Sopir truk menyerahkan Surat Jalan / Delivery Order & dokumen kontainer.<br>
                    2. <strong>Inspeksi Fisik (EIR):</strong> Petugas tally memeriksa kondisi fisik kontainer, nomor seri, dan segel.<br>
                    3. <strong>Alokasi Penumpukan:</strong> Sistem menentukan posisi blok (Row, Slot, Tier) yang kosong.<br>
                    4. <strong>LOLO (Lift-Off):</strong> Reach Stacker menurunkan kontainer ke yard, dan tiket Gate-In dicetak.`,
                    actions: [
                        { label: '📥 SOP Lengkap Receiving', url: '/support#faq-gate', external: false },
                        { label: '📞 Konfirmasi Gate 24 Jam', url: 'https://wa.me/6281234567890?text=Konfirmasi%20Gate-In%20Kontainer', external: true }
                    ]
                };
            }

            // 3. Gate-Out / Delivery / Keluar
            if (q.includes('gate-out') || q.includes('gate out') || q.includes('delivery') || q.includes('keluar') || q.includes('outbound') || q.includes('ambil')) {
                return {
                    text: `<strong>Prosedur Outbound (Gate-Out / Delivery):</strong><br><br>
                    1. <strong>Validasi DO & Pembayaran:</strong> Pelanggan memastikan Delivery Order aktif dan biaya storage/LOLO telah lunas.<br>
                    2. <strong>Penerbitan Surat Jalan:</strong> Petugas admin mencetak Surat Jalan Pengeluaran Kontainer (Gate Pass).<br>
                    3. <strong>Lift-On ke Truk:</strong> Reach Stacker memuat kontainer dari stack blok ke atas truk trailer.<br>
                    4. <strong>Gate Out Clearance:</strong> Pengecekan akhir nomor segel & verifikasi di gate keluar.`,
                    actions: [
                        { label: '📤 Pelajari Detail Gate-Out', url: '/support#faq-gate', external: false },
                        { label: '💳 Cek Status Tagihan', url: '/login', external: false }
                    ]
                };
            }

            // 4. Stuffing, Stripping, Gudang / WMS
            if (q.includes('stuffing') || q.includes('stripping') || q.includes('gudang') || q.includes('wms') || q.includes('muat') || q.includes('sewa')) {
                return {
                    text: `<strong>Layanan Stuffing, Stripping & Pergudangan:</strong><br><br>
                    • <strong>Stuffing:</strong> Proses pemuatan barang kargo ke dalam kontainer (20ft, 40ft, 45ft, Reefer/Dry).<br>
                    • <strong>Stripping:</strong> Proses pembongkaran kargo dari kontainer ke gudang penyimpanan.<br>
                    • <strong>Gudang CFS & Covered Warehouse:</strong> Fasilitas penyimpanan aman dengan sistem manajemen stok WMS terintegrasi dan keamanan 24 jam.`,
                    actions: [
                        { label: '📦 Info Layanan Jasa', url: '/#jasa-kami', external: false },
                        { label: '📝 Request Penawaran Gudang', url: '/support#hubungi-kami', external: false }
                    ]
                };
            }

            // 5. Biaya / Tarif / LOLO / Storage / Invoicing
            if (q.includes('tarif') || q.includes('biaya') || q.includes('harga') || q.includes('lolo') || q.includes('storage') || q.includes('invoice') || q.includes('bayar') || q.includes('rekening')) {
                return {
                    text: `<strong>Tarif & Ketentuan Billing Depo:</strong><br><br>
                    • <strong>Biaya LOLO (Lift-On / Lift-Off):</strong> Dikenakan per gerakan kontainer (20ft / 40ft).<br>
                    • <strong>Storage / Penumpukan:</strong> Free-time disesuaikan dengan kontrak kerjasama; tarif harian berlaku setelah masa free-time habis.<br>
                    • <strong>Metode Pembayaran:</strong> Transfer Bank resmi PT Cipta Sinergi Sejahtera atau melalui sistem invoice terverifikasi.<br>
                    • Untuk penawaran kontrak volume khusus, silakan hubungi tim Finance kami.`,
                    actions: [
                        { label: '📊 Buka Rincian Bantuan Billing', url: '/support#faq-keuangan', external: false },
                        { label: '💬 Hubungi Bagian Finance', url: 'https://wa.me/6281234567890?text=Tanya%20Tarif%20dan%20Biaya%20Depo', external: true }
                    ]
                };
            }

            // 6. Kontak, WhatsApp, Telepon, Alamat, Jam Operasional
            if (q.includes('kontak') || q.includes('wa') || q.includes('whatsapp') || q.includes('telepon') || q.includes('alamat') || q.includes('lokasi') || q.includes('surabaya') || q.includes('jam') || q.includes('buka') || q.includes('operasional') || q.includes('cs') || q.includes('kantor')) {
                return {
                    text: `<strong>Kontak & Lokasi PT Cipta Sinergi Sejahtera:</strong><br><br>
                    📍 <strong>Kantor Pusat:</strong> Jalan Jemur Andayani XVIII No. 28, Surabaya, Jawa Timur<br>
                    📞 <strong>Telepon:</strong> (031) 3337 1000 / (031) 293 1000<br>
                    📱 <strong>WhatsApp Hotline:</strong> +62 812-3456-7890 (24 Jam)<br>
                    ✉️ <strong>Email:</strong> support@css-depo.co.id / info@cssgroup.co.id<br>
                    ⏱️ <strong>Jam Layanan Gate:</strong> 24 Jam Non-Stop (Setiap Hari)<br>
                    🏢 <strong>Layanan Administrasi:</strong> Senin - Sabtu (08:00 - 17:00 WIB)`,
                    actions: [
                        { label: '💬 Chat WhatsApp CS Sekarang', url: 'https://wa.me/6281234567890?text=Halo%20Admin%20PT%20CSS', external: true },
                        { label: '📋 Kirim Pesan Bantuan', url: '/support#hubungi-kami', external: false }
                    ]
                };
            }

            // 7. Login / Akun / Portal / Lupa Password
            if (q.includes('login') || q.includes('akun') || q.includes('portal') || q.includes('password') || q.includes('lupa') || q.includes('daftar') || q.includes('registrasi')) {
                return {
                    text: `<strong>Akses Portal & Akun Pengguna:</strong><br><br>
                    • Akun portal pelanggan (Customer) diterbitkan oleh tim operasional PT CSS saat pendaftaran kontrak kerjasama.<br>
                    • Jika Anda lupa kata sandi atau membutuhkan reset akses login, silakan ajukan tiket bantuan atau hubungi Super Admin kami.`,
                    actions: [
                        { label: '🔐 Ke Halaman Login', url: '/login', external: false },
                        { label: '🔑 Bantuan Akun & Akses', url: '/support#faq-akun', external: false }
                    ]
                };
            }

            // 8. Tentang Perusahaan / Profil
            if (q.includes('tentang') || q.includes('perusahaan') || q.includes('pt css') || q.includes('profil') || q.includes('sejarah') || q.includes('karir') || q.includes('berita')) {
                return {
                    text: `<strong>Tentang PT Cipta Sinergi Sejahtera (CSS):</strong><br><br>
                    PT CSS adalah perusahaan integrator petikemas, pergudangan, dan depo logistik modern terkemuka di Indonesia. Kami menyediakan layanan container yard, stuffing, stripping, lift on/off, inspeksi, dan perbaikan petikemas dengan standar internasional.`,
                    actions: [
                        { label: '🏢 Profil Tentang Kami', url: '/about-us', external: false },
                        { label: '💼 Info Karir Terkini', url: '/career', external: false },
                        { label: '📰 Berita & Update', url: '/news', external: false }
                    ]
                };
            }

            // Default fallback
            return {
                text: `Terima kasih atas pertanyaan Anda. Untuk informasi lebih spesifik mengenai <em>"${query}"</em>, Anda dapat menelusuri panduan di <strong>Pusat Bantuan</strong> atau menghubungi customer service kami secara langsung.`,
                actions: [
                    { label: '📖 Telusuri Pusat Bantuan', url: '/support', external: false },
                    { label: '🗺️ Cek Monitoring Blok', url: '/block', external: false },
                    { label: '💬 Chat WhatsApp Petugas', url: 'https://wa.me/6281234567890?text=Halo%20PT%20CSS,%20saya%20ingin%20bertanya%20tentang:%20' + encodeURIComponent(query), external: true }
                ]
            };
        },

        scrollToBottom() {
            this.$nextTick(() => {
                if (this.$refs.chatContainer) {
                    this.$refs.chatContainer.scrollTop = this.$refs.chatContainer.scrollHeight;
                }
            });
        }
    };
}
</script>
