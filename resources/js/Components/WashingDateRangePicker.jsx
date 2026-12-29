import React, { useEffect, useMemo, useRef, useState } from 'react';

const MONTH_NAMES = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];
const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const WEEKDAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

function pad2(n) {
    return String(n).padStart(2, '0');
}

function toYmd(date) {
    return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())}`;
}

function parseYmd(ymd) {
    if (!ymd || !/^\d{4}-\d{2}-\d{2}$/.test(ymd)) return null;
    const [y, m, d] = ymd.split('-').map(Number);
    const dt = new Date(y, m - 1, d);
    return Number.isNaN(dt.getTime()) ? null : dt;
}

function formatDisplayDate(ymd) {
    const dt = parseYmd(ymd);
    if (!dt) return '-';
    return `${pad2(dt.getDate())} ${MONTH_SHORT[dt.getMonth()]} ${dt.getFullYear()}`;
}

function getMonthBounds(year, monthIndex) {
    const first = new Date(year, monthIndex, 1);
    const last = new Date(year, monthIndex + 1, 0);
    return { start: toYmd(first), end: toYmd(last) };
}

export default function WashingDateRangePicker({
    defaultStart = '',
    defaultEnd = '',
    dispatchEvents = true,
    onChange = null,
    fullWidth = false,
}) {
    const now = useMemo(() => new Date(), []);
    const fallbackBounds = useMemo(() => getMonthBounds(now.getFullYear(), now.getMonth()), [now]);
    const initialStart = defaultStart || fallbackBounds.start;
    const initialEnd = defaultEnd || fallbackBounds.end;

    const [startDate, setStartDate] = useState(initialStart);
    const [endDate, setEndDate] = useState(initialEnd);
    const [isOpen, setIsOpen] = useState(false);
    const [pickingEnd, setPickingEnd] = useState(false);
    const [hoverDate, setHoverDate] = useState('');

    const initialDt = parseYmd(initialStart) || now;
    const [viewYear, setViewYear] = useState(initialDt.getFullYear());
    const [viewMonth, setViewMonth] = useState(initialDt.getMonth());

    const wrapRef = useRef(null);

    const emitChange = (nextStart, nextEnd) => {
        if (typeof onChange === 'function') {
            onChange(nextStart, nextEnd);
        }
        if (dispatchEvents) {
            window.dispatchEvent(
                new CustomEvent('cw:date-range-change', {
                    detail: { startDate: nextStart, endDate: nextEnd },
                })
            );
        }
    };

    const applyRange = (nextStart, nextEnd, closeAfter = false) => {
        let s = nextStart || '';
        let e = nextEnd || '';
        if (s && e && s > e) {
            [s, e] = [e, s];
        }
        setStartDate(s);
        setEndDate(e);
        emitChange(s, e);
        if (s) {
            const dt = parseYmd(s);
            if (dt) {
                setViewYear(dt.getFullYear());
                setViewMonth(dt.getMonth());
            }
        }
        if (closeAfter) {
            setIsOpen(false);
            setPickingEnd(false);
            setHoverDate('');
        }
    };

    useEffect(() => {
        if (!dispatchEvents) return undefined;
        const handleReset = (e) => {
            const nextStart = e?.detail?.startDate ?? initialStart;
            const nextEnd = e?.detail?.endDate ?? initialEnd;
            setStartDate(nextStart);
            setEndDate(nextEnd);
            setPickingEnd(false);
            setHoverDate('');
            const dt = parseYmd(nextStart) || now;
            setViewYear(dt.getFullYear());
            setViewMonth(dt.getMonth());
        };

        window.addEventListener('cw:date-range-reset', handleReset);
        return () => window.removeEventListener('cw:date-range-reset', handleReset);
    }, [dispatchEvents, initialStart, initialEnd, now]);

    useEffect(() => {
        const handleClickOutside = (e) => {
            if (wrapRef.current && !wrapRef.current.contains(e.target)) {
                setIsOpen(false);
                setPickingEnd(false);
                setHoverDate('');
            }
        };
        const handleEsc = (e) => {
            if (e.key === 'Escape') {
                setIsOpen(false);
                setPickingEnd(false);
                setHoverDate('');
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        document.addEventListener('keydown', handleEsc);
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
            document.removeEventListener('keydown', handleEsc);
        };
    }, []);

    const calendarCells = useMemo(() => {
        const firstDay = new Date(viewYear, viewMonth, 1).getDay();
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
        const cells = [];

        for (let i = 0; i < firstDay; i++) {
            cells.push(null);
        }
        for (let day = 1; day <= daysInMonth; day++) {
            cells.push(toYmd(new Date(viewYear, viewMonth, day)));
        }
        return cells;
    }, [viewYear, viewMonth]);

    const goPrevMonth = () => {
        if (viewMonth === 0) {
            setViewMonth(11);
            setViewYear((y) => y - 1);
        } else {
            setViewMonth((m) => m - 1);
        }
    };

    const goNextMonth = () => {
        if (viewMonth === 11) {
            setViewMonth(0);
            setViewYear((y) => y + 1);
        } else {
            setViewMonth((m) => m + 1);
        }
    };

    const handleDayClick = (ymd) => {
        if (!pickingEnd || !startDate) {
            setStartDate(ymd);
            setEndDate(ymd);
            setPickingEnd(true);
            emitChange(ymd, ymd);
        } else {
            applyRange(startDate, ymd, true);
        }
    };

    const applyPreset = (type) => {
        const today = new Date();
        const todayStr = toYmd(today);
        if (type === 'this_month') {
            const b = getMonthBounds(today.getFullYear(), today.getMonth());
            applyRange(b.start, b.end, true);
        } else if (type === 'prev_month') {
            const prev = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const b = getMonthBounds(prev.getFullYear(), prev.getMonth());
            applyRange(b.start, b.end, true);
        } else if (type === 'today') {
            applyRange(todayStr, todayStr, true);
        } else if (type === '7days') {
            const d7 = new Date(today.getTime() - 6 * 24 * 60 * 60 * 1000);
            applyRange(toYmd(d7), todayStr, true);
        } else if (type === 'all') {
            applyRange('', '', true);
        }
    };

    const isDefaultMonth = startDate === initialStart && endDate === initialEnd;
    const buttonLabel = useMemo(() => {
        if (!startDate && !endDate) return 'Semua Waktu';
        if (startDate && endDate && startDate === endDate) return formatDisplayDate(startDate);
        return `${formatDisplayDate(startDate)} - ${formatDisplayDate(endDate)}`;
    }, [startDate, endDate]);

    const previewEnd = pickingEnd && hoverDate ? hoverDate : endDate;
    const rangeMin = startDate && previewEnd ? (startDate <= previewEnd ? startDate : previewEnd) : startDate;
    const rangeMax = startDate && previewEnd ? (startDate <= previewEnd ? previewEnd : startDate) : previewEnd;

    return (
        <div ref={wrapRef} className={`position-relative ${fullWidth ? 'w-100' : 'd-inline-block'}`}>
            <button
                type="button"
                onClick={() => setIsOpen((v) => !v)}
                className={`d-inline-flex align-items-center justify-content-between gap-2 px-3 py-2 fs-xs fw-semibold bg-body border border-secondary-subtle rounded-3 text-body cursor-pointer shadow-sm ${fullWidth ? 'w-100' : ''}`}
                title="Filter rentang tanggal washing"
            >
                <span className="d-inline-flex align-items-center gap-2 min-w-0">
                    <i className="fa-regular fa-calendar-days text-indigo flex-shrink-0"></i>
                    <span className="text-nowrap">{buttonLabel}</span>
                    {isDefaultMonth && (
                        <span className="px-2 py-0.5 rounded-pill fs-2xs fw-bold surface-soft-indigo text-indigo text-nowrap flex-shrink-0">
                            Bulan Ini
                        </span>
                    )}
                </span>
                <i className={`fa-solid fa-chevron-down fs-2xs text-body-secondary flex-shrink-0 ${isOpen ? 'rotate-180' : ''}`}></i>
            </button>

            {isOpen && (
                <div
                    className="position-absolute start-0 mt-2 bg-body border border-secondary-subtle rounded-4 shadow-lg p-3 z-40"
                    style={{ width: '340px', maxWidth: 'calc(100vw - 2rem)' }}
                >
                    {/* Quick Presets */}
                    <div className="d-flex flex-wrap gap-1 pb-2 mb-2 border-bottom border-secondary-subtle">
                        <button
                            type="button"
                            onClick={() => applyPreset('this_month')}
                            className={`px-2 py-1 rounded-2 fs-2xs fw-semibold border cursor-pointer ${
                                isDefaultMonth
                                    ? 'btn-indigo text-white border-primary-subtle'
                                    : 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                            }`}
                        >
                            Bulan Ini
                        </button>
                        <button
                            type="button"
                            onClick={() => applyPreset('prev_month')}
                            className="px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle cursor-pointer"
                        >
                            Bulan Lalu
                        </button>
                        <button
                            type="button"
                            onClick={() => applyPreset('today')}
                            className="px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle cursor-pointer"
                        >
                            Hari Ini
                        </button>
                        <button
                            type="button"
                            onClick={() => applyPreset('7days')}
                            className="px-2 py-1 rounded-2 fs-2xs fw-semibold bg-body-tertiary text-body-secondary border border-secondary-subtle cursor-pointer"
                        >
                            7 Hari
                        </button>
                        <button
                            type="button"
                            onClick={() => applyPreset('all')}
                            className={`px-2 py-1 rounded-2 fs-2xs fw-semibold border cursor-pointer ${
                                !startDate && !endDate
                                    ? 'btn-indigo text-white border-primary-subtle'
                                    : 'bg-body-tertiary text-body-secondary border-secondary-subtle'
                            }`}
                        >
                            Semua
                        </button>
                    </div>

                    {/* Manual Date Inputs */}
                    <div className="d-grid bs-cols-2 gap-2 mb-2">
                        <div>
                            <label className="d-block fs-2xs fw-bold text-body-secondary mb-1">Dari Tanggal</label>
                            <input
                                type="date"
                                value={startDate}
                                onChange={(e) => applyRange(e.target.value, endDate || e.target.value, false)}
                                className="w-100 px-2 py-1 fs-xs bg-body border border-secondary-subtle rounded-2 text-body"
                            />
                        </div>
                        <div>
                            <label className="d-block fs-2xs fw-bold text-body-secondary mb-1">Sampai Tanggal</label>
                            <input
                                type="date"
                                value={endDate}
                                onChange={(e) => applyRange(startDate || e.target.value, e.target.value, false)}
                                className="w-100 px-2 py-1 fs-xs bg-body border border-secondary-subtle rounded-2 text-body"
                            />
                        </div>
                    </div>

                    {/* Calendar Header */}
                    <div className="d-flex align-items-center justify-content-between py-2">
                        <button
                            type="button"
                            onClick={goPrevMonth}
                            className="px-2 py-1 rounded-2 bg-body-tertiary border border-secondary-subtle text-body-secondary cursor-pointer"
                            title="Bulan sebelumnya"
                        >
                            <i className="fa-solid fa-chevron-left fs-2xs"></i>
                        </button>
                        <span className="fs-xs fw-bold text-body">
                            {MONTH_NAMES[viewMonth]} {viewYear}
                        </span>
                        <button
                            type="button"
                            onClick={goNextMonth}
                            className="px-2 py-1 rounded-2 bg-body-tertiary border border-secondary-subtle text-body-secondary cursor-pointer"
                            title="Bulan berikutnya"
                        >
                            <i className="fa-solid fa-chevron-right fs-2xs"></i>
                        </button>
                    </div>

                    {/* Weekday Headers */}
                    <div style={{ display: 'grid', gridTemplateColumns: 'repeat(7, 1fr)', gap: '2px' }} className="mb-1">
                        {WEEKDAYS.map((wd) => (
                            <div key={wd} className="text-center fs-2xs fw-bold text-body-secondary py-1">
                                {wd}
                            </div>
                        ))}
                    </div>

                    {/* Calendar Days Grid */}
                    <div style={{ display: 'grid', gridTemplateColumns: 'repeat(7, 1fr)', gap: '2px' }}>
                        {calendarCells.map((ymd, idx) => {
                            if (!ymd) {
                                return <div key={`empty-${idx}`} />;
                            }
                            const dayNum = parseInt(ymd.slice(8, 10), 10);
                            const isEdge = ymd === rangeMin || ymd === rangeMax;
                            const isInRange = rangeMin && rangeMax && ymd > rangeMin && ymd < rangeMax;
                            const isToday = ymd === toYmd(now);

                            let cls = 'py-1 text-center fs-xs rounded-2 border-0 cursor-pointer ';
                            if (isEdge) {
                                cls += 'btn-indigo text-white fw-bold shadow-sm';
                            } else if (isInRange) {
                                cls += 'surface-soft-indigo text-indigo fw-semibold';
                            } else if (isToday) {
                                cls += 'bg-body-tertiary text-indigo fw-bold';
                            } else {
                                cls += 'bg-transparent text-body';
                            }

                            return (
                                <button
                                    key={ymd}
                                    type="button"
                                    onClick={() => handleDayClick(ymd)}
                                    onMouseEnter={() => pickingEnd && setHoverDate(ymd)}
                                    className={cls}
                                >
                                    {dayNum}
                                </button>
                            );
                        })}
                    </div>

                    <div className="d-flex align-items-center justify-content-between pt-2 mt-2 border-top border-secondary-subtle fs-2xs text-body-secondary">
                        <span>{pickingEnd ? 'Pilih tanggal akhir...' : 'Klik tanggal awal & akhir'}</span>
                        <button
                            type="button"
                            onClick={() => setIsOpen(false)}
                            className="px-2 py-1 rounded-2 bg-body-tertiary border border-secondary-subtle text-body fw-semibold cursor-pointer"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            )}
        </div>
    );
}
