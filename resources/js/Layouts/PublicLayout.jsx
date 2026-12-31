import React, { useState, useEffect, useRef } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';

function AssistantChatWidget() {
    const [isOpen, setIsOpen] = useState(false);
    const [showGreeting, setShowGreeting] = useState(true);
    const [isTyping, setIsTyping] = useState(false);
    const [userInput, setUserInput] = useState('');
    const chatContainerRef = useRef(null);

    const getTimeStr = () => new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

    const [messages, setMessages] = useState(() => [
        {
            sender: 'bot',
            text: `👋 <strong>Halo! Selamat datang di Layanan Bantuan PT Cipta Sinergi Sejahtera (CSS).</strong><br><br>Saya asisten virtual pintar Anda. Saya dapat membantu memberikan informasi seputar:<br>
            • <strong>Denah & Monitoring Blok Depo</strong> (Blok A-M, ketersediaan slot, tier)<br>
            • <strong>Prosedur Inbound (Gate-In) & Outbound (Gate-Out)</strong><br>
            • <strong>Layanan Depo</strong> (Stuffing, Stripping, Pergudangan WMS, LOLO)<br>
            • <strong>Portal Pelanggan & Kontak CS</strong><br><br>
            Silakan pilih topik di bawah atau ketik pertanyaan Anda!`,
            time: getTimeStr(),
            actions: [
                { label: '🗺️ Buka Halaman Blok', url: '/block', external: false },
                { label: '📖 Pusat Bantuan Lengkap', url: '/support', external: false },
            ],
        },
    ]);

    useEffect(() => {
        if (chatContainerRef.current) {
            chatContainerRef.current.scrollTop = chatContainerRef.current.scrollHeight;
        }
    }, [messages, isTyping, isOpen]);

    const generateBotResponse = (query) => {
        const q = query.toLowerCase();
        if (q.includes('blok') || q.includes('denah') || q.includes('slot') || q.includes('tier') || q.includes('yard')) {
            return {
                text: `<strong>Informasi Denah & Blok Depo PT CSS:</strong><br><br>
                • Depo kami terbagi dalam <strong>Blok A sampai M</strong> dengan kapasitas penumpukan hingga <strong>5 Tier</strong>.<br>
                • <strong>Warna Hijau</strong>: Slot tersedia & siap menerima kontainer baru.<br>
                • <strong>Warna Merah</strong>: Slot sedang terisi kontainer (Occupied).`,
                actions: [
                    { label: '🔍 Buka Monitoring Blok', url: '/block', external: false },
                    { label: '📖 Panduan Denah Blok', url: '/support#panduan-blok', external: false },
                ],
            };
        }
        if (q.includes('gate-in') || q.includes('receiving') || q.includes('masuk')) {
            return {
                text: `<strong>Prosedur Inbound (Gate-In / Receiving):</strong><br><br>
                1. Pemeriksaan Gate & Surat Jalan.<br>
                2. Inspeksi Fisik (EIR) oleh petugas tally.<br>
                3. Alokasi Penumpukan Blok (Row, Slot, Tier).<br>
                4. LOLO (Lift-Off) ke yard & cetak tiket Gate-In.`,
                actions: [{ label: '📥 SOP Lengkap Receiving', url: '/support#faq-gate', external: false }],
            };
        }
        if (q.includes('gate-out') || q.includes('delivery') || q.includes('keluar')) {
            return {
                text: `<strong>Prosedur Outbound (Gate-Out / Delivery):</strong><br><br>
                1. Validasi DO & pelunasan biaya storage/LOLO.<br>
                2. Penerbitan Surat Jalan (Gate Pass).<br>
                3. Lift-On ke truk trailer & verifikasi gate keluar.`,
                actions: [
                    { label: '📤 Pelajari Detail Gate-Out', url: '/support#faq-gate', external: false },
                    { label: '💳 Cek Status Tagihan', url: '/login', external: false },
                ],
            };
        }
        return {
            text: `Terima kasih atas pertanyaan Anda mengenai <em>"${query}"</em>. Silakan kunjungi <strong>Pusat Bantuan</strong> atau hubungi CS kami.`,
            actions: [
                { label: '📖 Telusuri Pusat Bantuan', url: '/support', external: false },
                { label: '🗺️ Cek Monitoring Blok', url: '/block', external: false },
            ],
        };
    };

    const handleSend = (textOverride) => {
        const query = (textOverride ?? userInput).trim();
        if (!query || isTyping) return;

        setMessages((prev) => [...prev, { sender: 'user', text: query, time: getTimeStr() }]);
        if (!textOverride) setUserInput('');
        setIsTyping(true);

        setTimeout(() => {
            const resp = generateBotResponse(query);
            setMessages((prev) => [
                ...prev,
                {
                    sender: 'bot',
                    text: resp.text,
                    time: getTimeStr(),
                    actions: resp.actions || [],
                },
            ]);
            setIsTyping(false);
        }, 500);
    };

    return (
        <div className="position-relative" style={{ zIndex: 1050 }}>
            <div
                className="position-fixed bottom-0 end-0 m-3 m-sm-4 d-flex flex-column align-items-end gap-3"
                style={{ pointerEvents: 'auto', zIndex: 1050 }}
            >
                {!isOpen && showGreeting && (
                    <div
                        className="bg-body backdrop-blur-md text-body fs-xs fw-medium py-2 px-3 rounded-4 shadow-lg border d-flex align-items-center gap-2"
                        style={{ maxWidth: '22rem' }}
                    >
                        <span
                            className="position-relative d-inline-flex flex-shrink-0"
                            style={{ width: '0.625rem', height: '0.625rem' }}
                        >
                            <span className="position-relative d-inline-flex rounded-circle bg-success w-100 h-100"></span>
                        </span>
                        <div className="flex-grow-1">
                            <span className="fw-bold text-primary">CSS Assistant:</span> Ada yang bisa kami bantu
                            seputar depo &amp; petikemas?
                        </div>
                        <button
                            type="button"
                            onClick={() => setShowGreeting(false)}
                            className="btn btn-sm border-0 text-body-secondary cursor-pointer p-1"
                            aria-label="Tutup sapaan"
                        >
                            <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                        </button>
                    </div>
                )}

                <button
                    type="button"
                    onClick={() => {
                        setIsOpen((o) => !o);
                        setShowGreeting(false);
                    }}
                    aria-label="Buka atau tutup asisten chat"
                    className={`rounded-circle border-0 d-flex align-items-center justify-content-center text-white shadow-lg cursor-pointer ${
                        isOpen ? 'bg-dark' : ''
                    }`}
                    style={{
                        width: '3.5rem',
                        height: '3.5rem',
                        transition: 'transform 0.25s ease',
                        ...(!isOpen ? { background: 'linear-gradient(to right, #1b3a82, #2563eb)' } : {}),
                    }}
                >
                    <i className={`fa-solid ${isOpen ? 'fa-xmark' : 'fa-comments'} fs-5`} aria-hidden="true"></i>
                </button>
            </div>

            {isOpen && (
                <div
                    className="position-fixed bg-body rounded-4 shadow-lg border d-flex flex-column overflow-hidden animate-in fade-in zoom-in-95"
                    style={{
                        bottom: '6rem',
                        right: '1.25rem',
                        width: 'calc(100vw - 2.5rem)',
                        maxWidth: '420px',
                        height: '540px',
                        maxHeight: 'calc(100vh - 7.5rem)',
                        zIndex: 1050,
                    }}
                >
                    <div
                        className="text-white p-3 px-3 d-flex align-items-center justify-content-between flex-shrink-0"
                        style={{ background: 'linear-gradient(to right, #11244d, #1b3a82, #2563eb)' }}
                    >
                        <div>
                            <h3 className="fw-bold fs-6 mb-0 lh-sm">CSS Depo Assistant</h3>
                            <p className="fs-xs text-white mb-0 mt-1">Online • Siap membantu 24 Jam</p>
                        </div>
                        <button
                            type="button"
                            onClick={() => setIsOpen(false)}
                            className="btn btn-sm border-0 p-1 text-white rounded-3 cursor-pointer"
                            aria-label="Tutup chat"
                        >
                            <i className="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div ref={chatContainerRef} className="flex-grow-1 overflow-y-auto p-3 d-flex flex-column gap-3 bg-body-tertiary">
                        {messages.map((msg, i) => (
                            <div
                                key={i}
                                className={
                                    msg.sender === 'bot'
                                        ? 'd-flex align-items-start gap-2'
                                        : 'd-flex align-items-end justify-content-end ms-auto'
                                }
                                style={{ maxWidth: '90%' }}
                            >
                                {msg.sender === 'bot' ? (
                                    <div className="d-flex flex-column gap-1">
                                        <div
                                            className="bg-body p-3 rounded-4 text-body fs-xs lh-base shadow-sm border"
                                            style={{ borderTopLeftRadius: '0.25rem' }}
                                            dangerouslySetInnerHTML={{ __html: msg.text }}
                                        />
                                        {msg.actions && msg.actions.length > 0 && (
                                            <div className="d-flex flex-wrap gap-1 mt-1">
                                                {msg.actions.map((act, idx) => (
                                                    <Link
                                                        key={idx}
                                                        href={act.url}
                                                        className="btn btn-sm btn-soft-indigo d-inline-flex align-items-center gap-1 px-2 py-1 fw-semibold fs-2xs rounded-3 text-decoration-none"
                                                    >
                                                        <span>{act.label}</span>
                                                    </Link>
                                                ))}
                                            </div>
                                        )}
                                    </div>
                                ) : (
                                    <div
                                        className="text-white p-3 rounded-4 fs-xs lh-base shadow-sm"
                                        style={{
                                            background: 'linear-gradient(to right, #1b3a82, #2563eb)',
                                            borderTopRightRadius: '0.25rem',
                                        }}
                                    >
                                        {msg.text}
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>

                    <div className="p-2 bg-body border-top d-flex align-items-center gap-2 overflow-x-auto fs-2xs">
                        {['Cek Blok Depo', 'Alur Gate-In', 'Alur Gate-Out'].map((topic) => (
                            <button
                                key={topic}
                                type="button"
                                onClick={() => handleSend(topic)}
                                className="btn btn-sm btn-outline-secondary px-2 py-1 rounded-3 text-nowrap cursor-pointer fw-medium fs-2xs"
                            >
                                {topic}
                            </button>
                        ))}
                    </div>

                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            handleSend();
                        }}
                        className="p-3 bg-body border-top d-flex align-items-center gap-2"
                    >
                        <input
                            type="text"
                            value={userInput}
                            onChange={(e) => setUserInput(e.target.value)}
                            placeholder="Ketik pertanyaan tentang depo di sini..."
                            className="form-control form-control-sm rounded-3 py-2 flex-grow-1"
                        />
                        <button
                            type="submit"
                            className="btn btn-indigo rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 cursor-pointer p-0"
                            style={{ width: '2.5rem', height: '2.5rem' }}
                            aria-label="Kirim pesan"
                        >
                            <i className="fa-solid fa-paper-plane fs-xs" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            )}
        </div>
    );
}

export default function PublicLayout({ title, children }) {
    const { current_url } = usePage().props;
    const pathname = (current_url || (typeof window !== 'undefined' ? window.location.pathname : '/')).split('?')[0];
    const [scrolled, setScrolled] = useState(false);
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

    useEffect(() => {
        setMobileMenuOpen(false);
    }, [pathname]);

    useEffect(() => {
        if (!mobileMenuOpen) return undefined;
        const onKey = (e) => {
            if (e.key === 'Escape') setMobileMenuOpen(false);
        };
        document.addEventListener('keydown', onKey);
        return () => document.removeEventListener('keydown', onKey);
    }, [mobileMenuOpen]);

    useEffect(() => {
        const onScroll = () => {
            setScrolled(window.scrollY > 1);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    const navLinks = [
        { label: 'Tentang Kami', href: '/about-us', isActive: pathname.startsWith('/about-us') },
        { label: 'Blok', href: '/block', isActive: pathname.startsWith('/block') },
        { label: 'Bantuan', href: '/support', isActive: pathname.startsWith('/support') },
        { label: 'Karir', href: '/career', isActive: pathname.startsWith('/career') },
        { label: 'Berita', href: '/news', isActive: pathname.startsWith('/news') },
        { label: 'Login', href: '/login', isActive: pathname.startsWith('/login') },
    ];

    return (
        <>
            <Head title={title || 'PT Cipta Sinergi Sejahtera - Depo Petikemas'} />
            <nav className="position-relative" style={{ height: '4.375rem' }} aria-label="Navigasi Publik">
                <div
                    className={`position-fixed top-0 start-0 w-100 ${
                        scrolled ? 'bg-body backdrop-blur-md shadow-sm border-bottom' : ''
                    }`}
                    style={{ zIndex: 1030, transition: 'all 0.2s ease' }}
                >
                    <div className="container-xxl px-2 px-sm-4 px-lg-5">
                        <div className="position-relative d-flex align-items-center justify-content-between" style={{ height: '4rem' }}>
                            <div className="d-flex align-items-center d-md-none">
                                <button
                                    type="button"
                                    aria-expanded={mobileMenuOpen}
                                    aria-controls="public-mobile-menu"
                                    onClick={() => setMobileMenuOpen((o) => !o)}
                                    className="btn btn-sm border-0 d-inline-flex align-items-center justify-content-center rounded-3 p-2 text-body cursor-pointer"
                                    aria-label="Buka menu utama"
                                >
                                    <i
                                        className={`fa-solid ${mobileMenuOpen ? 'fa-xmark' : 'fa-bars'} fs-5`}
                                        aria-hidden="true"
                                    ></i>
                                </button>
                            </div>

                            <div className="d-flex flex-grow-1 align-items-center justify-content-center justify-content-md-start">
                                <div className="d-flex flex-shrink-0 align-items-center">
                                    <Link href="/" className="d-flex align-items-center text-decoration-none">
                                        <img
                                            src="/images/your-company-logo.png"
                                            alt="Cipta Sinergi Sejahtera"
                                            className="logo-light"
                                            style={{ height: '2rem', width: 'auto' }}
                                        />
                                        <img
                                            src="/images/your-company-logo-white.png"
                                            alt="Cipta Sinergi Sejahtera"
                                            className="logo-dark"
                                            style={{ height: '2rem', width: 'auto' }}
                                        />
                                    </Link>
                                </div>
                                <div className="d-none d-md-block ms-md-4">
                                    <div className="d-flex align-items-center gap-2 gap-lg-3">
                                        {navLinks.map((item) => (
                                            <Link
                                                key={item.href}
                                                href={item.href}
                                                aria-current={item.isActive ? 'page' : undefined}
                                                className={`mx-1 mx-lg-2 py-2 fs-sm text-uppercase text-decoration-none text-nowrap ${
                                                    item.isActive
                                                        ? 'fw-bold text-primary border-bottom border-2 border-primary'
                                                        : 'fw-medium text-body'
                                                }`}
                                            >
                                                {item.label}
                                            </Link>
                                        ))}
                                    </div>
                                </div>
                            </div>

                            <div className="d-flex align-items-center gap-2 flex-shrink-0">
                                <button
                                    type="button"
                                    data-theme-toggle
                                    className="theme-toggle-btn d-inline-flex align-items-center justify-content-center rounded-circle border bg-body text-body-secondary cursor-pointer p-0"
                                    style={{ width: '2.25rem', height: '2.25rem' }}
                                    aria-label="Ganti mode tampilan"
                                    title="Mode Malam / Mode Terang"
                                >
                                    <span className="theme-option-dark align-items-center justify-content-center">
                                        <svg width="16" height="16" className="text-primary flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                                        </svg>
                                    </span>
                                    <span className="theme-option-light align-items-center justify-content-center">
                                        <svg width="16" height="16" className="text-warning flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {mobileMenuOpen && (
                        <div
                            id="public-mobile-menu"
                            className="d-block d-md-none bg-body backdrop-blur-md border-top shadow-lg"
                        >
                            <div className="d-flex flex-column gap-1 px-3 pt-2 pb-3">
                                {navLinks.map((item) => (
                                    <Link
                                        key={item.href}
                                        href={item.href}
                                        onClick={() => setMobileMenuOpen(false)}
                                        aria-current={item.isActive ? 'page' : undefined}
                                        className={`d-block rounded-3 px-3 py-2 fs-sm fw-semibold text-decoration-none ${
                                            item.isActive ? 'badge-soft-indigo' : 'text-body'
                                        }`}
                                    >
                                        {item.label}
                                    </Link>
                                ))}
                            </div>
                        </div>
                    )}
                </div>
            </nav>

            <main>{children}</main>

            {/* Footer */}
            <footer className="mx-auto text-white" style={{ backgroundColor: '#172554', maxWidth: '90rem' }}>
                <div className="container py-3 px-3 px-sm-4 text-white">
                    <div className="row g-4 mt-2 fw-normal">
                        <div className="col-12 col-md-2">
                            <div className="fw-semibold fs-6">DEPO PT CSS</div>
                            <p className="fw-normal lh-sm mt-3 mb-0">Integrator Petikemas dan Bongkar Muat Anda</p>
                            <div className="fw-semibold fs-6 mt-3">
                                <span>Temukan Kami di</span>
                            </div>
                            <div className="mt-3 row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-2" style={{ maxWidth: '180px' }}>
                                <div className="col">
                                    <a href="#" target="_blank" rel="noreferrer">
                                        <img width="36" height="36" src="/images/social-media/facebook.svg" alt="Facebook" />
                                    </a>
                                </div>
                                <div className="col">
                                    <a href="#" target="_blank" rel="noreferrer">
                                        <img width="36" height="36" src="/images/social-media/instagram.svg" alt="Instagram" />
                                    </a>
                                </div>
                                <div className="col">
                                    <a href="#" target="_blank" rel="noreferrer">
                                        <img width="36" height="36" src="/images/social-media/youtube.svg" alt="YouTube" />
                                    </a>
                                </div>
                                <div className="col">
                                    <a href="#" target="_blank" rel="noreferrer">
                                        <img width="36" height="36" src="/images/social-media/linkedin.svg" alt="LinkedIn" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div className="d-none d-md-block col-md-2 offset-md-1">
                            <div className="fw-semibold fs-6">PINTASAN</div>
                            <ul className="list-unstyled fw-normal fs-6 mt-3 d-flex flex-column gap-1 mb-0">
                                <li>
                                    <Link href="/about-us" className="text-white text-decoration-none">
                                        Tentang Kami
                                    </Link>
                                </li>
                                <li>
                                    <Link href="/block" className="text-white text-decoration-none">
                                        Blok
                                    </Link>
                                </li>
                                <li>
                                    <Link href="/support" className="text-white text-decoration-none">
                                        Bantuan
                                    </Link>
                                </li>
                                <li>
                                    <Link href="/career" className="text-white text-decoration-none">
                                        Karir
                                    </Link>
                                </li>
                                <li>
                                    <Link href="/news" className="text-white text-decoration-none">
                                        Berita
                                    </Link>
                                </li>
                            </ul>
                        </div>

                        <div className="d-none d-md-block col-md-2">
                            <div className="fw-semibold fs-6">LAYANAN KAMI</div>
                            <ul className="list-unstyled fw-normal fs-6 mt-3 d-flex flex-column gap-1 mb-0">
                                <li>Shipping</li>
                                <li>Integrated Logistics</li>
                                <li>Chartering</li>
                                <li>CLC</li>
                            </ul>
                        </div>

                        <div className="col-12 col-md-2">
                            <div className="fw-semibold fs-6">LAINNYA</div>
                            <ul className="list-unstyled fw-normal fs-6 mt-3 d-flex flex-column gap-1 mb-0">
                                <li>
                                    <Link href="/support#hubungi-kami" className="text-white text-decoration-none">
                                        Whistleblowing
                                    </Link>
                                </li>
                                <li>
                                    <Link href="/support" className="text-white text-decoration-none">
                                        Privacy Policy
                                    </Link>
                                </li>
                            </ul>
                        </div>

                        <div className="col-12 col-md-3">
                            <div className="fw-semibold fs-6">KANTOR PUSAT</div>
                            <div className="fw-normal fs-6 lh-sm mt-3">
                                Cipta Sinergi Sejahtera Group
                                <div className="mt-1">Jalan Jemur Andayani XVIII No. 28</div>
                                <div className="mt-1">Surabaya</div>
                            </div>
                        </div>
                    </div>
                    <div className="mt-3 pt-2">
                        <span className="fw-medium fs-sm">
                            2026 PT CIPTA SINERGI SEJAHTERA. ALL RIGHTS RESERVED.
                        </span>
                    </div>
                </div>
            </footer>

            <AssistantChatWidget />
        </>
    );
}
