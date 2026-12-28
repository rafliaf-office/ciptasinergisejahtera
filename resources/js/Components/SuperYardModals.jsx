import React, { useEffect, useState, useMemo } from 'react';
import { router } from '@inertiajs/react';

function useEscapeClose(isOpen, onClose) {
    useEffect(() => {
        if (!isOpen) return;
        const onKeyDown = (e) => {
            if (e.key === 'Escape') {
                onClose?.();
            }
        };
        document.addEventListener('keydown', onKeyDown);
        return () => document.removeEventListener('keydown', onKeyDown);
    }, [isOpen, onClose]);
}

function ModalShell({ isOpen, onClose, maxWidth = '48rem', children }) {
    useEscapeClose(isOpen, onClose);
    if (!isOpen) return null;

    return (
        <div
            role="dialog"
            aria-modal="true"
            className="position-fixed inset-0 app-modal-backdrop overflow-y-auto p-3 p-sm-4 d-flex align-items-center justify-content-center"
            style={{ zIndex: 2050 }}
            onClick={(e) => {
                if (e.target === e.currentTarget) onClose?.();
            }}
        >
            <div
                className="position-relative bg-body rounded-4 w-100 shadow-lg border border-secondary-subtle overflow-hidden d-flex flex-column"
                style={{ maxWidth, maxHeight: 'calc(100vh - 2.5rem)' }}
                onClick={(e) => e.stopPropagation()}
            >
                {children}
            </div>
        </div>
    );
}

function buildAutoYardMeta(name, typeVal, lengthVal, widthVal, checkedIds, blocksList) {
    const cleanName = (name || 'Depo').trim();
    const checkedKeys = blocksList
        .filter((b) => checkedIds.includes(Number(b.id)))
        .map((b) => String(b.key || '').trim())
        .filter(Boolean)
        .sort();

    let rangeLabel = 'Belum Ada Blok';
    if (checkedKeys.length === 1) {
        rangeLabel = `Blok ${checkedKeys[0]}`;
    } else if (checkedKeys.length > 1) {
        const isContiguous = checkedKeys.every(
            (k, idx) => idx === 0 || k.charCodeAt(0) === checkedKeys[idx - 1].charCodeAt(0) + 1
        );
        rangeLabel = isContiguous
            ? `Blok ${checkedKeys[0]} s/d ${checkedKeys[checkedKeys.length - 1]}`
            : `Blok ${checkedKeys.join(', ')}`;
    }

    const lenNum = parseFloat(lengthVal) || 0;
    const widNum = parseFloat(widthVal) || 0;
    let dimText = '-';
    let areaText = '0 m²';
    if (lenNum > 0 && widNum > 0) {
        const lenFmt = Number.isInteger(lenNum) ? `${lenNum}.0` : `${lenNum}`;
        const widFmt = Number.isInteger(widNum) ? `${widNum}.0` : `${widNum}`;
        dimText = `${lenFmt} Meter × ${widFmt} Meter`;
        const areaNum = Math.round(lenNum * widNum * 100) / 100;
        areaText = `${areaNum.toLocaleString('en-US')} m²`;
    }

    const typeDescMap = {
        EMPTY: 'Empty Container (Kosong)',
        FULL: 'Full Container (Muatan/Isi)',
        'FULL & EMPTY': 'Full & Empty Container',
    };
    const typeDesc = typeDescMap[typeVal] || typeVal;
    const dimPart = dimText !== '-' ? ` dengan dimensi ${dimText} (luas ${areaText})` : '';
    const desc = `Area ${cleanName} melayani penumpukan ${typeDesc} (${rangeLabel})${dimPart} dengan kapasitas stacking Tier 1 s/d Tier 4.`;

    return { rangeLabel, dimText, areaText, desc };
}

export function YardSettingsModal({ isOpen, yard, selectedBlockIds = [], blocksList = [], onClose }) {
    const [name, setName] = useState('');
    const [containerType, setContainerType] = useState('EMPTY');
    const [lengthVal, setLengthVal] = useState('');
    const [widthVal, setWidthVal] = useState('');
    const [checkedIds, setCheckedIds] = useState([]);
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        if (!isOpen || !yard) return;
        setName(yard.name || '');
        const rawType = String(yard.container_type || 'EMPTY').toUpperCase().trim();
        setContainerType(['EMPTY', 'FULL', 'FULL & EMPTY'].includes(rawType) ? rawType : 'EMPTY');

        const dimStr = String(yard.dimension_info || '');
        const m = dimStr.match(/([\d.,]+)\s*(?:Meter|m)?\s*[×xX*]\s*([\d.,]+)/i);
        setLengthVal(m ? String(parseFloat(m[1].replace(/,/g, '')) || '') : '');
        setWidthVal(m ? String(parseFloat(m[2].replace(/,/g, '')) || '') : '');
        setCheckedIds((selectedBlockIds || []).map((id) => Number(id)));
        setSubmitting(false);
    }, [isOpen, yard, selectedBlockIds]);

    const autoMeta = useMemo(
        () => buildAutoYardMeta(name, containerType, lengthVal, widthVal, checkedIds, blocksList),
        [name, containerType, lengthVal, widthVal, checkedIds, blocksList]
    );

    const toggleBlock = (id) => {
        const numId = Number(id);
        setCheckedIds((prev) =>
            prev.includes(numId) ? prev.filter((x) => x !== numId) : [...prev, numId]
        );
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (!yard?.container_yard_id || submitting) return;
        setSubmitting(true);
        router.post(
            `/super/container/yard/${yard.container_yard_id}/update`,
            {
                name,
                container_type: containerType,
                block_range: autoMeta.rangeLabel,
                total_area_m2: autoMeta.areaText,
                dimension_info: autoMeta.dimText === '-' ? '' : autoMeta.dimText,
                description: autoMeta.desc,
                block_ids: checkedIds,
            },
            {
                preserveScroll: true,
                onSuccess: () => onClose?.(),
                onFinish: () => setSubmitting(false),
            }
        );
    };

    return (
        <ModalShell isOpen={isOpen} onClose={onClose} maxWidth="48rem">
            <form onSubmit={handleSubmit} className="d-flex flex-column h-100 min-h-0" style={{ maxHeight: 'calc(100vh - 2.5rem)' }}>
                <div className="px-3 px-sm-4 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-11 h-11 rounded-4 bg-dark text-white fw-bold d-flex align-items-center justify-content-center fs-5 shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-warehouse" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 className="fs-5 fw-bold text-body mb-0">
                                Edit Pengaturan {yard?.name || 'Depo'}
                            </h3>
                            <p className="fs-xs text-body-secondary mb-0 mt-1">
                                Ubah identitas Depo, dimensi area, peruntukan, serta pilih blok yang masuk ke Depo ini.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="btn btn-sm btn-link text-body-secondary text-decoration-none p-2"
                        title="Tutup Modal (Esc)"
                    >
                        <i className="fa-solid fa-xmark fs-6" aria-hidden="true"></i>
                    </button>
                </div>

                <div className="px-3 px-sm-4 py-3 overflow-y-auto bs-stack-3 fs-xs flex-grow-1 min-h-0">
                    <div className="row g-3">
                        <div className="col-12 col-md-6">
                            <label className="form-label fs-xs fw-bold text-body">Nama Depo *</label>
                            <input
                                type="text"
                                required
                                value={name}
                                onChange={(e) => setName(e.target.value)}
                                className="form-control form-control-sm fw-semibold"
                            />
                        </div>
                        <div className="col-12 col-md-6">
                            <label className="form-label fs-xs fw-bold text-body">Peruntukan Kontainer *</label>
                            <select
                                value={containerType}
                                onChange={(e) => setContainerType(e.target.value)}
                                className="form-select form-select-sm fw-semibold"
                            >
                                <option value="EMPTY">EMPTY (Kontainer Kosong)</option>
                                <option value="FULL">FULL (Kontainer Muatan/Isi)</option>
                                <option value="FULL & EMPTY">FULL & EMPTY (Gabungan)</option>
                            </select>
                        </div>
                        <div className="col-12 col-md-6">
                            <label className="form-label fs-xs fw-bold text-body d-flex justify-content-between align-items-center">
                                <span>Label Rentang Blok</span>
                                <span className="badge surface-soft-amber text-warning fs-2xs">Otomatis</span>
                            </label>
                            <input type="text" readOnly value={autoMeta.rangeLabel} className="form-control form-control-sm bg-body-tertiary fw-semibold" />
                        </div>
                        <div className="col-12 col-md-6">
                            <label className="form-label fs-xs fw-bold text-body d-flex justify-content-between align-items-center">
                                <span>Luas Area (m²)</span>
                                <span className="badge surface-soft-emerald text-success fs-2xs">Otomatis (P × L)</span>
                            </label>
                            <input type="text" readOnly value={autoMeta.areaText} className="form-control form-control-sm bg-body-tertiary font-monospace fw-bold text-success" />
                        </div>
                    </div>

                    <div className="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle">
                        <div className="fs-xs fw-bold text-body mb-2">Info Dimensi / Akses (Meter)</div>
                        <div className="row g-3">
                            <div className="col-12 col-sm-6">
                                <label className="form-label fs-2xs fw-semibold text-body-secondary">Panjang Area (Meter)</label>
                                <input
                                    type="number"
                                    step="0.1"
                                    min="0"
                                    value={lengthVal}
                                    onChange={(e) => setLengthVal(e.target.value)}
                                    placeholder="60.0"
                                    className="form-control form-control-sm font-monospace fw-bold"
                                />
                            </div>
                            <div className="col-12 col-sm-6">
                                <label className="form-label fs-2xs fw-semibold text-body-secondary">Lebar Area (Meter)</label>
                                <input
                                    type="number"
                                    step="0.1"
                                    min="0"
                                    value={widthVal}
                                    onChange={(e) => setWidthVal(e.target.value)}
                                    placeholder="82.0"
                                    className="form-control form-control-sm font-monospace fw-bold"
                                />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label className="form-label fs-xs fw-bold text-body d-flex justify-content-between align-items-center">
                            <span>Deskripsi Area Depo</span>
                            <span className="badge surface-soft-indigo text-indigo fs-2xs">Otomatis Menyesuaikan</span>
                        </label>
                        <textarea rows={2} readOnly value={autoMeta.desc} className="form-control form-control-sm bg-body-tertiary text-body-secondary" />
                    </div>

                    <div className="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle">
                        <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <span className="fs-xs fw-bold text-body d-flex align-items-center gap-2">
                                <i className="fa-solid fa-cubes text-warning" aria-hidden="true"></i>
                                Pilih Blok yang Masuk ke Depo Ini
                            </span>
                            <span className="fs-2xs text-body-secondary">Blok dicentang akan otomatis dipindahkan ke Depo ini</span>
                        </div>
                        <div className="row g-2">
                            {blocksList.map((blk) => {
                                const idNum = Number(blk.id);
                                const isChecked = checkedIds.includes(idNum);
                                return (
                                    <div key={idNum} className="col-6 col-sm-4 col-md-3">
                                        <label className="d-flex align-items-center gap-2 px-2 py-2 rounded-3 bg-body border border-secondary-subtle cursor-pointer fs-xs fw-semibold text-body w-100">
                                            <input
                                                type="checkbox"
                                                checked={isChecked}
                                                onChange={() => toggleBlock(idNum)}
                                                className="form-check-input m-0"
                                            />
                                            <span className="text-truncate">{blk.code || `Blok ${blk.key}`}</span>
                                        </label>
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                </div>

                <div className="px-3 px-sm-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-end gap-2 flex-shrink-0">
                    <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary px-3">
                        Batal
                    </button>
                    <button type="submit" disabled={submitting} className="btn btn-sm btn-dark px-3 fw-bold d-inline-flex align-items-center gap-2">
                        <i className="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                        <span>{submitting ? 'Menyimpan...' : 'Simpan Pengaturan Depo'}</span>
                    </button>
                </div>
            </form>
        </ModalShell>
    );
}

export function BlockSettingsModal({ isOpen, block, yards = [], onClose }) {
    const [form, setForm] = useState({
        name: '',
        container_yard_id: '',
        category_type: 'EMPTY',
        slots: 4,
        rows: 6,
        max_tier: 4,
        ground_capacity: 24,
        total_capacity: 96,
        description: '',
    });
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        if (!isOpen || !block) return;
        const slots = Number(block.slots) || 4;
        const rows = Number(block.rows) || 6;
        const maxTier = Number(block.max_tier) || 4;
        const ground = Number(block.ground_capacity) || slots * rows;
        const total = Number(block.max_capacity) || ground * maxTier;
        setForm({
            name: block.code || `Blok ${block.key}`,
            container_yard_id: block.yard_id || '',
            category_type: block.category_type || 'EMPTY',
            slots,
            rows,
            max_tier: maxTier,
            ground_capacity: ground,
            total_capacity: total,
            description: block.desc || '',
        });
        setSubmitting(false);
    }, [isOpen, block]);

    const updateDims = (patch, fromGround = false) => {
        setForm((prev) => {
            const next = { ...prev, ...patch };
            const s = Number(next.slots) || 0;
            const r = Number(next.rows) || 0;
            const t = Number(next.max_tier) || 4;
            if (fromGround) {
                const g = Number(next.ground_capacity) || 0;
                next.total_capacity = g * t;
            } else {
                const g = s * r;
                next.ground_capacity = g;
                next.total_capacity = g * t;
            }
            return next;
        });
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (!block?.id || submitting) return;
        setSubmitting(true);
        router.post(
            `/super/container/yard/block/${block.id}/update`,
            form,
            {
                preserveScroll: true,
                onSuccess: () => onClose?.(),
                onFinish: () => setSubmitting(false),
            }
        );
    };

    return (
        <ModalShell isOpen={isOpen} onClose={onClose} maxWidth="52rem">
            <form onSubmit={handleSubmit} className="d-flex flex-column h-100 min-h-0" style={{ maxHeight: 'calc(100vh - 2.5rem)' }}>
                <div className="px-3 px-sm-4 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-11 h-11 rounded-4 bg-gradient-amber text-white fw-bold d-flex align-items-center justify-content-center fs-5 shadow-sm flex-shrink-0">
                            {block?.key || 'A'}
                        </div>
                        <div>
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <h3 className="fs-5 fw-bold text-body mb-0">
                                    Pengaturan Parameter {block?.code || 'Blok'}
                                </h3>
                                <span className="badge surface-soft-amber text-warning fs-2xs text-uppercase">
                                    Tier {form.max_tier} Matrix
                                </span>
                            </div>
                            <p className="fs-xs text-body-secondary mb-0 mt-1">
                                Sesuaikan dimensi slot, baris, batas stacking tier, dan formula kapasitas total box.
                            </p>
                        </div>
                    </div>
                    <button type="button" onClick={onClose} className="btn btn-sm btn-link text-body-secondary text-decoration-none p-2">
                        <i className="fa-solid fa-xmark fs-6" aria-hidden="true"></i>
                    </button>
                </div>

                <div className="px-3 px-sm-4 py-3 overflow-y-auto bs-stack-3 fs-xs flex-grow-1 min-h-0">
                    <div className="row g-3">
                        <div className="col-12 col-md-4">
                            <label className="form-label fs-xs fw-bold text-body">Nama / Kode Blok</label>
                            <input
                                type="text"
                                required
                                value={form.name}
                                onChange={(e) => setForm((p) => ({ ...p, name: e.target.value }))}
                                className="form-control form-control-sm fw-semibold"
                            />
                        </div>
                        <div className="col-12 col-md-4">
                            <label className="form-label fs-xs fw-bold text-body">Masuk Area Depo</label>
                            <select
                                value={form.container_yard_id}
                                onChange={(e) => setForm((p) => ({ ...p, container_yard_id: e.target.value }))}
                                className="form-select form-select-sm fw-semibold"
                            >
                                {yards.map((y) => (
                                    <option key={y.container_yard_id} value={y.container_yard_id}>
                                        {y.name} ({y.yard_code})
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="col-12 col-md-4">
                            <label className="form-label fs-xs fw-bold text-body">Peruntukan Muatan</label>
                            <select
                                value={form.category_type}
                                onChange={(e) => setForm((p) => ({ ...p, category_type: e.target.value }))}
                                className="form-select form-select-sm fw-semibold"
                            >
                                <option value="EMPTY">EMPTY (Kontainer Kosong)</option>
                                <option value="FULL">FULL (Kontainer Muatan/Isi)</option>
                                <option value="MIXED">MIXED (Campuran)</option>
                            </select>
                        </div>
                    </div>

                    <div className="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle">
                        <div className="d-flex justify-content-between align-items-center mb-2">
                            <span className="fs-xs fw-bold text-uppercase text-body-secondary">Dimensi Grid & Stacking</span>
                            <span className="badge surface-soft-amber text-warning fs-2xs">Formula: Slot × Row × Tier</span>
                        </div>
                        <div className="row g-3">
                            <div className="col-12 col-sm-4">
                                <label className="form-label fs-xs fw-semibold text-body-secondary">Kolom / Slot</label>
                                <input
                                    type="number"
                                    min={1}
                                    max={50}
                                    required
                                    value={form.slots}
                                    onChange={(e) => updateDims({ slots: e.target.value })}
                                    className="form-control form-control-sm font-monospace fw-bold"
                                />
                            </div>
                            <div className="col-12 col-sm-4">
                                <label className="form-label fs-xs fw-semibold text-body-secondary">Baris / Row</label>
                                <input
                                    type="number"
                                    min={1}
                                    max={50}
                                    required
                                    value={form.rows}
                                    onChange={(e) => updateDims({ rows: e.target.value })}
                                    className="form-control form-control-sm font-monospace fw-bold"
                                />
                            </div>
                            <div className="col-12 col-sm-4">
                                <label className="form-label fs-xs fw-semibold text-body-secondary">Batas Stacking (Max Tier)</label>
                                <select
                                    value={form.max_tier}
                                    onChange={(e) => updateDims({ max_tier: e.target.value })}
                                    className="form-select form-select-sm fw-semibold"
                                >
                                    {[1, 2, 3, 4, 5, 6].map((t) => (
                                        <option key={t} value={t}>
                                            Tier {t}
                                        </option>
                                    ))}
                                </select>
                            </div>
                        </div>
                    </div>

                    <div className="row g-3">
                        <div className="col-12 col-sm-6">
                            <div className="p-3 surface-soft-amber rounded-4 border border-warning-subtle h-100">
                                <label className="form-label fs-xs fw-bold text-warning">Kapasitas Lantai (Ground Box)</label>
                                <input
                                    type="number"
                                    min={1}
                                    value={form.ground_capacity}
                                    onChange={(e) => updateDims({ ground_capacity: e.target.value }, true)}
                                    className="form-control form-control-sm font-monospace fw-bold text-warning"
                                />
                                <div className="fs-2xs text-body-secondary mt-2">
                                    Otomatis dihitung dari Slot × Row ({form.slots} × {form.rows} = {Number(form.slots) * Number(form.rows)}).
                                </div>
                            </div>
                        </div>
                        <div className="col-12 col-sm-6">
                            <div className="p-3 surface-soft-emerald rounded-4 border border-success-subtle h-100">
                                <label className="form-label fs-xs fw-bold text-success">Total Kapasitas Box (Stacking)</label>
                                <input
                                    type="number"
                                    min={1}
                                    required
                                    value={form.total_capacity}
                                    onChange={(e) => setForm((p) => ({ ...p, total_capacity: e.target.value }))}
                                    className="form-control form-control-sm font-monospace fw-bold text-success"
                                />
                                <div className="fs-2xs text-body-secondary mt-2">
                                    Maksimal daya tampung seluruh tier ({form.ground_capacity} × {form.max_tier}).
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label className="form-label fs-xs fw-bold text-body">Deskripsi / Lokasi Dimensi Lapangan</label>
                        <textarea
                            rows={2}
                            value={form.description}
                            onChange={(e) => setForm((p) => ({ ...p, description: e.target.value }))}
                            placeholder="Misal: Sisi barat dekat gate utama, dialokasikan untuk Empty Box..."
                            className="form-control form-control-sm"
                        />
                    </div>
                </div>

                <div className="px-3 px-sm-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-end gap-2 flex-shrink-0">
                    <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary px-3">
                        Batal
                    </button>
                    <button type="submit" disabled={submitting} className="btn btn-sm btn-amber text-white fw-bold px-3 d-inline-flex align-items-center gap-2">
                        <i className="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                        <span>{submitting ? 'Menyimpan...' : 'Simpan Perubahan Setelan Blok'}</span>
                    </button>
                </div>
            </form>
        </ModalShell>
    );
}

export function ShipmentPlotModal({
    isOpen,
    mode = 'create',
    plot = null,
    defaultBlockId = null,
    blocksList = [],
    vesselsList = [],
    onClose,
    onRequestDelete,
}) {
    const isEdit = mode === 'edit' && Boolean(plot?.id);
    const [form, setForm] = useState({
        container_block_id: '',
        vessel_name: '',
        voyage_number: '',
        shipment_number: '',
        discharge_date: '',
        assigned_slots: 'Semua Slot / Row',
        target_teus: 40,
        current_teus: 0,
        plot_status: 'Active',
        archive_old_plot: true,
        notes: '',
    });
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        if (!isOpen) return;
        const todayStr = new Date().toISOString().split('T')[0];
        if (isEdit && plot) {
            setForm({
                container_block_id: String(plot.container_block_id || blocksList[0]?.id || ''),
                vessel_name: plot.vessel_name || '',
                voyage_number: plot.voyage_number || '',
                shipment_number: plot.shipment_number || '',
                discharge_date: plot.discharge_date ? String(plot.discharge_date).substring(0, 10) : todayStr,
                assigned_slots: plot.assigned_slots || 'Semua Slot / Row',
                target_teus: plot.target_teus ?? 40,
                current_teus: plot.current_teus ?? 0,
                plot_status: plot.plot_status || 'Active',
                archive_old_plot: false,
                notes: plot.notes || '',
            });
        } else {
            setForm({
                container_block_id: String(defaultBlockId || blocksList[0]?.id || ''),
                vessel_name: '',
                voyage_number: '',
                shipment_number: '',
                discharge_date: todayStr,
                assigned_slots: 'Semua Slot / Row',
                target_teus: 40,
                current_teus: 0,
                plot_status: 'Active',
                archive_old_plot: true,
                notes: 'Alokasi plot bongkaran kapal baru agar tidak tertumpuk dengan kargo lama.',
            });
        }
        setSubmitting(false);
    }, [isOpen, isEdit, plot, defaultBlockId, blocksList]);

    const handleSubmit = (e) => {
        e.preventDefault();
        if (submitting) return;
        setSubmitting(true);

        const payload = {
            ...form,
            container_block_id: Number(form.container_block_id) || undefined,
            target_teus: Number(form.target_teus) || 40,
            current_teus: Number(form.current_teus) || 0,
            archive_old_plot: !isEdit && form.archive_old_plot ? 1 : 0,
        };

        if (isEdit) {
            router.put(`/super/container/yard/plot/${plot.id}`, payload, {
                preserveScroll: true,
                onSuccess: () => onClose?.(),
                onFinish: () => setSubmitting(false),
            });
        } else {
            const targetBlockId = payload.container_block_id || blocksList[0]?.id || 1;
            router.post(`/super/container/yard/block/${targetBlockId}/plot`, payload, {
                preserveScroll: true,
                onSuccess: () => onClose?.(),
                onFinish: () => setSubmitting(false),
            });
        }
    };

    return (
        <ModalShell isOpen={isOpen} onClose={onClose} maxWidth="52rem">
            <form onSubmit={handleSubmit} className="d-flex flex-column h-100 min-h-0" style={{ maxHeight: 'calc(100vh - 2.5rem)' }}>
                <div className="px-3 px-sm-4 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-11 h-11 rounded-4 bg-gradient-indigo text-white fw-bold d-flex align-items-center justify-content-center fs-5 shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-ship" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <h3 className="fs-5 fw-bold text-body mb-0">
                                    {isEdit ? `Edit Plotting Kapal - ${plot?.vessel_name}` : 'Plotting Bongkaran Kapal Baru'}
                                </h3>
                                <span className="badge surface-soft-indigo text-indigo fs-2xs text-uppercase">Shipment Segregation</span>
                            </div>
                            <p className="fs-xs text-body-secondary mb-0 mt-1">
                                Alokasikan shipment bongkaran kapal per blok agar kargo baru tidak tertumpuk kargo lama.
                            </p>
                        </div>
                    </div>
                    <button type="button" onClick={onClose} className="btn btn-sm btn-link text-body-secondary text-decoration-none p-2">
                        <i className="fa-solid fa-xmark fs-6" aria-hidden="true"></i>
                    </button>
                </div>

                <div className="px-3 px-sm-4 py-3 overflow-y-auto bs-stack-3 fs-xs flex-grow-1 min-h-0">
                    <div className="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle">
                        <div className="fs-xs fw-bold text-uppercase text-body-secondary mb-2">1. Identitas Vessel & Alokasi Blok</div>
                        <div className="row g-3">
                            <div className="col-12 col-sm-6">
                                <label className="form-label fs-xs fw-bold text-body">Alokasi Blok Depo *</label>
                                <select
                                    required
                                    value={form.container_block_id}
                                    onChange={(e) => setForm((p) => ({ ...p, container_block_id: e.target.value }))}
                                    className="form-select form-select-sm fw-bold"
                                >
                                    {blocksList.map((blk) => (
                                        <option key={blk.id} value={blk.id}>
                                            Blok {blk.key} ({blk.yard_name}) - {blk.category_type}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="col-12 col-sm-6">
                                <label className="form-label fs-xs fw-bold text-body">Nama Kapal (Vessel) *</label>
                                <input
                                    type="text"
                                    required
                                    list="yard-vessels-datalist"
                                    value={form.vessel_name}
                                    onChange={(e) => setForm((p) => ({ ...p, vessel_name: e.target.value }))}
                                    placeholder="Contoh: KM ICON Corintus"
                                    className="form-control form-control-sm fw-semibold"
                                />
                                <datalist id="yard-vessels-datalist">
                                    {vesselsList.map((v, idx) => (
                                        <option key={v.vessel_id || idx} value={v.vessel_name || v} />
                                    ))}
                                </datalist>
                            </div>
                            <div className="col-12 col-sm-6">
                                <label className="form-label fs-xs fw-bold text-body">Nomor Voyage</label>
                                <input
                                    type="text"
                                    value={form.voyage_number}
                                    onChange={(e) => setForm((p) => ({ ...p, voyage_number: e.target.value }))}
                                    placeholder="Contoh: VOY.2608"
                                    className="form-control form-control-sm font-monospace"
                                />
                            </div>
                            <div className="col-12 col-sm-6">
                                <label className="form-label fs-xs fw-bold text-body">Nomor Shipment / B/L</label>
                                <input
                                    type="text"
                                    value={form.shipment_number}
                                    onChange={(e) => setForm((p) => ({ ...p, shipment_number: e.target.value }))}
                                    placeholder="Contoh: SHP/2026/10/081"
                                    className="form-control form-control-sm font-monospace"
                                />
                            </div>
                        </div>
                    </div>

                    <div className="p-3 rounded-4 border border-secondary-subtle">
                        <div className="fs-xs fw-bold text-uppercase text-body-secondary mb-2">2. Jadwal Sandar & Kuota</div>
                        <div className="row g-3">
                            <div className="col-12 col-sm-6 col-lg-3">
                                <label className="form-label fs-xs fw-bold text-body">Tanggal Bongkaran</label>
                                <input
                                    type="date"
                                    value={form.discharge_date}
                                    onChange={(e) => setForm((p) => ({ ...p, discharge_date: e.target.value }))}
                                    className="form-control form-control-sm fw-semibold"
                                />
                            </div>
                            <div className="col-12 col-sm-6 col-lg-3">
                                <label className="form-label fs-xs fw-bold text-body">Alokasi Slot / Row</label>
                                <input
                                    type="text"
                                    value={form.assigned_slots}
                                    onChange={(e) => setForm((p) => ({ ...p, assigned_slots: e.target.value }))}
                                    placeholder="Slot 1-4"
                                    className="form-control form-control-sm fw-semibold"
                                />
                            </div>
                            <div className="col-6 col-lg-3">
                                <label className="form-label fs-xs fw-bold text-body">Target Kuota (Box)</label>
                                <input
                                    type="number"
                                    min={1}
                                    value={form.target_teus}
                                    onChange={(e) => setForm((p) => ({ ...p, target_teus: e.target.value }))}
                                    className="form-control form-control-sm font-monospace fw-bold"
                                />
                            </div>
                            <div className="col-6 col-lg-3">
                                <label className="form-label fs-xs fw-bold text-body">Realisasi (Box)</label>
                                <input
                                    type="number"
                                    min={0}
                                    value={form.current_teus}
                                    onChange={(e) => setForm((p) => ({ ...p, current_teus: e.target.value }))}
                                    className="form-control form-control-sm font-monospace fw-bold"
                                />
                            </div>
                        </div>
                    </div>

                    <div className="row g-3">
                        <div className="col-12 col-lg-5">
                            <div className="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle h-100">
                                <label className="form-label fs-xs fw-bold text-body">3. Status Plotting</label>
                                <select
                                    value={form.plot_status}
                                    onChange={(e) => setForm((p) => ({ ...p, plot_status: e.target.value }))}
                                    className="form-select form-select-sm fw-bold"
                                >
                                    <option value="Active">Active (Bongkaran Berlangsung)</option>
                                    <option value="Planning">Planning (Rencana Sandar)</option>
                                    <option value="Completed">Completed (Selesai Bongkar)</option>
                                </select>
                            </div>
                        </div>
                        {!isEdit && (
                            <div className="col-12 col-lg-7">
                                <label className="p-3 surface-soft-indigo rounded-4 border border-primary-subtle d-flex align-items-start gap-2 cursor-pointer h-100">
                                    <input
                                        type="checkbox"
                                        checked={form.archive_old_plot}
                                        onChange={(e) => setForm((p) => ({ ...p, archive_old_plot: e.target.checked }))}
                                        className="form-check-input mt-1 flex-shrink-0"
                                    />
                                    <span>
                                        <strong className="text-body d-block fs-xs">Proteksi Anti-Tumpukan (FIFO Stacking Protection)</strong>
                                        <span className="fs-2xs text-body-secondary">
                                            Otomatis tandai plot aktif sebelumnya di blok ini sebagai Completed agar muatan baru terpisah dari kargo lama.
                                        </span>
                                    </span>
                                </label>
                            </div>
                        )}
                    </div>

                    <div>
                        <label className="form-label fs-xs fw-bold text-body">4. Catatan Operasional Lapangan</label>
                        <textarea
                            rows={2}
                            value={form.notes}
                            onChange={(e) => setForm((p) => ({ ...p, notes: e.target.value }))}
                            placeholder="Instruksi khusus operator crane, pemisahan slot..."
                            className="form-control form-control-sm"
                        />
                    </div>
                </div>

                <div className="px-3 px-sm-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 flex-shrink-0">
                    <div>
                        {isEdit && onRequestDelete && (
                            <button
                                type="button"
                                onClick={() => {
                                    onClose?.();
                                    onRequestDelete(plot);
                                }}
                                className="btn btn-sm btn-outline-danger fw-bold d-inline-flex align-items-center gap-2"
                            >
                                <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                <span>Hapus Plot</span>
                            </button>
                        )}
                    </div>
                    <div className="d-flex align-items-center gap-2">
                        <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary px-3">
                            Batal
                        </button>
                        <button type="submit" disabled={submitting} className="btn btn-sm btn-indigo text-white fw-bold px-3 d-inline-flex align-items-center gap-2">
                            <i className="fa-solid fa-ship" aria-hidden="true"></i>
                            <span>
                                {submitting
                                    ? 'Menyimpan...'
                                    : isEdit
                                      ? 'Simpan Perubahan Plot'
                                      : 'Simpan Alokasi Plot'}
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </ModalShell>
    );
}

export function DeletePlotModal({ isOpen, plot, blockCode = '', onClose }) {
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        if (isOpen) setSubmitting(false);
    }, [isOpen]);

    const handleDelete = () => {
        if (!plot?.id || submitting) return;
        setSubmitting(true);
        router.delete(`/super/container/yard/plot/${plot.id}`, {
            preserveScroll: true,
            onSuccess: () => onClose?.(),
            onFinish: () => setSubmitting(false),
        });
    };

    const blkLabel = plot?.block_code
        ? `Blok ${plot.block_code}`
        : blockCode
          ? `Blok ${blockCode}`
          : '-';

    return (
        <ModalShell isOpen={isOpen} onClose={onClose} maxWidth="28rem">
            <div className="p-4 text-center">
                <div className="w-14 h-14 rounded-4 surface-soft-rose text-danger d-flex align-items-center justify-content-center fs-3 mx-auto mb-3 border border-danger-subtle">
                    <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                </div>
                <h3 className="fs-5 fw-bold text-body mb-2">Hapus Record Plotting Kapal?</h3>
                <p className="fs-xs text-body-secondary mb-3">
                    Anda akan menghapus alokasi plot untuk kapal{' '}
                    <strong className="text-body">{plot?.vessel_name || 'Vessel'}</strong>{' '}
                    (<span className="font-monospace">{plot?.voyage_number || '-'}</span>) di{' '}
                    <strong className="text-indigo">{blkLabel}</strong>.
                </p>
                <div className="d-flex gap-2 justify-content-center">
                    <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary w-50">
                        Batal
                    </button>
                    <button type="button" disabled={submitting} onClick={handleDelete} className="btn btn-sm btn-danger w-50 fw-bold">
                        {submitting ? 'Menghapus...' : 'Ya, Hapus Plot'}
                    </button>
                </div>
            </div>
        </ModalShell>
    );
}

export function FifoSettingsModal({ isOpen, block, onClose }) {
    const [form, setForm] = useState({
        is_fifo_active: true,
        fifo_rule_mode: 'DISCHARGE_DATE',
        fifo_priority_level: 1,
        fifo_strictness: 'STRICT',
        fifo_buffer_tolerance: 0,
        fifo_notes: '',
    });
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        if (!isOpen || !block) return;
        setForm({
            is_fifo_active: block.is_fifo_active !== undefined ? Boolean(block.is_fifo_active) : true,
            fifo_rule_mode: block.fifo_rule_mode || 'DISCHARGE_DATE',
            fifo_priority_level: Number(block.fifo_priority_level) || 1,
            fifo_strictness: block.fifo_strictness || 'STRICT',
            fifo_buffer_tolerance: Number(block.fifo_buffer_tolerance ?? 0),
            fifo_notes: block.fifo_notes || '',
        });
        setSubmitting(false);
    }, [isOpen, block]);

    const handleSubmit = (e) => {
        e.preventDefault();
        const blockId = block?.id || block?.key;
        if (!blockId || submitting) return;
        setSubmitting(true);
        router.post(
            `/super/container/yard/block/${blockId}/fifo`,
            {
                ...form,
                fifo_form_submitted: 1,
                is_fifo_active: form.is_fifo_active ? 1 : 0,
            },
            {
                preserveScroll: true,
                onSuccess: () => onClose?.(),
                onFinish: () => setSubmitting(false),
            }
        );
    };

    return (
        <ModalShell isOpen={isOpen} onClose={onClose} maxWidth="48rem">
            <form onSubmit={handleSubmit} className="d-flex flex-column h-100 min-h-0" style={{ maxHeight: 'calc(100vh - 2.5rem)' }}>
                <div className="px-3 px-sm-4 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-11 h-11 rounded-4 bg-gradient-emerald text-white fw-bold d-flex align-items-center justify-content-center fs-5 shadow-sm flex-shrink-0">
                            {block?.key || 'A'}
                        </div>
                        <div>
                            <h3 className="fs-5 fw-bold text-body mb-0">
                                Setelan Aturan FIFO - {block?.code || 'Blok'}
                            </h3>
                            <p className="fs-xs text-body-secondary mb-0 mt-1">
                                Konfigurasi urutan antrean pengeluaran kontainer empty agar kargo lama keluar lebih dulu.
                            </p>
                        </div>
                    </div>
                    <button type="button" onClick={onClose} className="btn btn-sm btn-link text-body-secondary text-decoration-none p-2">
                        <i className="fa-solid fa-xmark fs-6" aria-hidden="true"></i>
                    </button>
                </div>

                <div className="px-3 px-sm-4 py-3 overflow-y-auto bs-stack-3 fs-xs flex-grow-1 min-h-0">
                    <div className="row g-3">
                        <div className="col-12 col-md-6">
                            <div className="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div className="d-flex justify-content-between align-items-center mb-2">
                                        <span className="fw-bold text-body">Status Aturan FIFO Blok</span>
                                        <span className={`badge fs-2xs text-uppercase ${form.is_fifo_active ? 'surface-soft-emerald text-success' : 'bg-secondary-subtle text-body-secondary'}`}>
                                            {form.is_fifo_active ? 'AKTIF' : 'NONAKTIF'}
                                        </span>
                                    </div>
                                    <p className="fs-2xs text-body-secondary mb-0">
                                        Aktifkan validasi FIFO saat gate-out dari blok ini.
                                    </p>
                                </div>
                                <div className="form-check form-switch mt-3 pt-2 border-top border-secondary-subtle">
                                    <input
                                        id="react-fifo-active-switch"
                                        type="checkbox"
                                        className="form-check-input cursor-pointer"
                                        checked={form.is_fifo_active}
                                        onChange={(e) => setForm((p) => ({ ...p, is_fifo_active: e.target.checked }))}
                                    />
                                    <label htmlFor="react-fifo-active-switch" className="form-check-label fw-semibold text-body cursor-pointer">
                                        {form.is_fifo_active ? 'FIFO Aktif' : 'FIFO Nonaktif'}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div className="col-12 col-md-6">
                            <div className="p-3 bg-body-tertiary rounded-4 border border-secondary-subtle h-100">
                                <label className="form-label fs-xs fw-bold text-body">Mode Aturan Antrean FIFO *</label>
                                <select
                                    value={form.fifo_rule_mode}
                                    onChange={(e) => setForm((p) => ({ ...p, fifo_rule_mode: e.target.value }))}
                                    className="form-select form-select-sm fw-bold"
                                >
                                    <option value="DISCHARGE_DATE">Strict FIFO Kapal (Tanggal Bongkaran Terlama)</option>
                                    <option value="MANUAL_PRIORITY">Manual Priority Level (Level Blok 1 s/d 5)</option>
                                    <option value="RECEIVING_DATE">FIFO Gate-In (Tanggal Masuk Depo)</option>
                                    <option value="HYBRID_TIER_FIFO">Hybrid Tier FIFO (Prioritas Tier Teratas)</option>
                                    <option value="RESERVATION_FIFO">Reservation FIFO (Alokasi Booking)</option>
                                    <option value="BALANCED_TURNOVER">Balanced Turnover (Merata Antar Blok)</option>
                                    <option value="STRICT_FIFO">Strict FIFO Kapal (Vessel Sequence)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div className="p-3 rounded-4 border border-secondary-subtle">
                        <div className="row g-3">
                            <div className="col-12 col-sm-4">
                                <label className="form-label fs-xs fw-bold text-body">Tingkat Prioritas (1 - 5)</label>
                                <select
                                    value={form.fifo_priority_level}
                                    onChange={(e) => setForm((p) => ({ ...p, fifo_priority_level: Number(e.target.value) }))}
                                    className="form-select form-select-sm fw-bold"
                                >
                                    <option value={1}>Level 1 - Prioritas Utama</option>
                                    <option value={2}>Level 2 - Prioritas Tinggi</option>
                                    <option value={3}>Level 3 - Normal</option>
                                    <option value={4}>Level 4 - Rendah</option>
                                    <option value={5}>Level 5 - Paling Akhir</option>
                                </select>
                            </div>
                            <div className="col-12 col-sm-4">
                                <label className="form-label fs-xs fw-bold text-body">Strictness</label>
                                <select
                                    value={form.fifo_strictness}
                                    onChange={(e) => setForm((p) => ({ ...p, fifo_strictness: e.target.value }))}
                                    className="form-select form-select-sm fw-bold"
                                >
                                    <option value="STRICT">STRICT (Blokir Pelanggaran)</option>
                                    <option value="WARNING">WARNING (Peringatan Saja)</option>
                                </select>
                            </div>
                            <div className="col-12 col-sm-4">
                                <label className="form-label fs-xs fw-bold text-body">Buffer Toleransi (Box)</label>
                                <input
                                    type="number"
                                    min={0}
                                    max={100}
                                    value={form.fifo_buffer_tolerance}
                                    onChange={(e) => setForm((p) => ({ ...p, fifo_buffer_tolerance: Number(e.target.value) || 0 }))}
                                    className="form-control form-control-sm font-monospace fw-bold"
                                />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label className="form-label fs-xs fw-bold text-body">Catatan & Instruksi SOP FIFO</label>
                        <textarea
                            rows={2}
                            value={form.fifo_notes}
                            onChange={(e) => setForm((p) => ({ ...p, fifo_notes: e.target.value }))}
                            placeholder="Instruksi dispatch untuk operator reach stacker / tally..."
                            className="form-control form-control-sm"
                        />
                    </div>
                </div>

                <div className="px-3 px-sm-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-end gap-2 flex-shrink-0">
                    <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary px-3">
                        Batal
                    </button>
                    <button type="submit" disabled={submitting} className="btn btn-sm btn-success fw-bold px-3 d-inline-flex align-items-center gap-2">
                        <i className="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                        <span>{submitting ? 'Menyimpan...' : 'Simpan Setelan FIFO'}</span>
                    </button>
                </div>
            </form>
        </ModalShell>
    );
}

export function FifoVesselModal({ isOpen, item = null, blocksList = [], vesselNames = [], onClose }) {
    const isEdit = Boolean(item?.id);
    const [form, setForm] = useState({
        container_block_id: '',
        vessel_name: '',
        voyage_number: '',
        discharge_date: '',
        fifo_order: 1,
        strictness: 'STRICT',
        is_active: true,
        notes: '',
    });
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        if (!isOpen) return;
        if (isEdit && item) {
            setForm({
                container_block_id: String(item.container_block_id || blocksList[0]?.id || ''),
                vessel_name: item.vessel_name || '',
                voyage_number: item.voyage_number || '',
                discharge_date: item.discharge_date ? String(item.discharge_date).substring(0, 10) : '',
                fifo_order: Number(item.fifo_order) || 1,
                strictness: item.strictness || 'STRICT',
                is_active: item.is_active !== undefined ? Boolean(item.is_active) : true,
                notes: item.notes || '',
            });
        } else {
            setForm({
                container_block_id: String(blocksList[0]?.id || ''),
                vessel_name: '',
                voyage_number: '',
                discharge_date: '',
                fifo_order: 1,
                strictness: 'STRICT',
                is_active: true,
                notes: '',
            });
        }
        setSubmitting(false);
    }, [isOpen, isEdit, item, blocksList]);

    const handleSubmit = (e) => {
        e.preventDefault();
        if (submitting) return;
        setSubmitting(true);

        const payload = {
            ...form,
            container_block_id: Number(form.container_block_id),
            fifo_order: Number(form.fifo_order) || 1,
            is_active: form.is_active ? 1 : 0,
        };

        if (isEdit) {
            router.put(`/super/container/yard/fifo-vessel/${item.id}`, payload, {
                preserveScroll: true,
                onSuccess: () => onClose?.(),
                onFinish: () => setSubmitting(false),
            });
        } else {
            router.post('/super/container/yard/fifo-vessel', payload, {
                preserveScroll: true,
                onSuccess: () => onClose?.(),
                onFinish: () => setSubmitting(false),
            });
        }
    };

    return (
        <ModalShell isOpen={isOpen} onClose={onClose} maxWidth="42rem">
            <form onSubmit={handleSubmit} className="d-flex flex-column h-100 min-h-0" style={{ maxHeight: 'calc(100vh - 2.5rem)' }}>
                <div className="px-3 px-sm-4 py-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between flex-shrink-0">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 btn-indigo text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-ship" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 className="fs-6 fw-bold text-body mb-0">
                                {isEdit ? `Edit Setelan Kapal FIFO - ${item?.vessel_name}` : 'Tambah Setelan Kapal FIFO Blok'}
                            </h3>
                            <p className="fs-2xs text-body-secondary mb-0">Pilih kapal dari data LOLO / master atau ketik nama kapal baru.</p>
                        </div>
                    </div>
                    <button type="button" onClick={onClose} className="btn btn-sm btn-link text-body-secondary text-decoration-none p-2">
                        <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>

                <div className="p-3 p-sm-4 overflow-y-auto bs-stack-3 fs-xs flex-grow-1 min-h-0">
                    <div className="row g-3">
                        <div className="col-12 col-sm-6">
                            <label className="form-label fs-xs fw-bold text-body">Blok Yard *</label>
                            <select
                                required
                                value={form.container_block_id}
                                onChange={(e) => setForm((p) => ({ ...p, container_block_id: e.target.value }))}
                                className="form-select form-select-sm fw-semibold"
                            >
                                {blocksList.map((blk) => (
                                    <option key={blk.id} value={blk.id}>
                                        {blk.code} ({blk.yard_name})
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="col-12 col-sm-6">
                            <label className="form-label fs-xs fw-bold text-body">Nama Kapal (Vessel) *</label>
                            <input
                                type="text"
                                required
                                list="yard-fifo-vessel-datalist"
                                value={form.vessel_name}
                                onChange={(e) => setForm((p) => ({ ...p, vessel_name: e.target.value }))}
                                placeholder="Contoh: MV. ICON Alpha"
                                className="form-control form-control-sm fw-semibold"
                            />
                            <datalist id="yard-fifo-vessel-datalist">
                                {vesselNames.map((vn) => (
                                    <option key={vn} value={vn} />
                                ))}
                            </datalist>
                        </div>
                        <div className="col-12 col-sm-4">
                            <label className="form-label fs-xs fw-bold text-body">Voyage</label>
                            <input
                                type="text"
                                value={form.voyage_number}
                                onChange={(e) => setForm((p) => ({ ...p, voyage_number: e.target.value }))}
                                placeholder="VOY.001"
                                className="form-control form-control-sm font-monospace"
                            />
                        </div>
                        <div className="col-12 col-sm-4">
                            <label className="form-label fs-xs fw-bold text-body">Tanggal Bongkaran</label>
                            <input
                                type="date"
                                value={form.discharge_date}
                                onChange={(e) => setForm((p) => ({ ...p, discharge_date: e.target.value }))}
                                className="form-control form-control-sm"
                            />
                        </div>
                        <div className="col-12 col-sm-4">
                            <label className="form-label fs-xs fw-bold text-body">Urutan Prioritas FIFO *</label>
                            <input
                                type="number"
                                min={1}
                                max={999}
                                required
                                value={form.fifo_order}
                                onChange={(e) => setForm((p) => ({ ...p, fifo_order: e.target.value }))}
                                className="form-control form-control-sm font-monospace fw-bold"
                            />
                        </div>
                        <div className="col-12 col-sm-6">
                            <label className="form-label fs-xs fw-bold text-body">Strictness *</label>
                            <select
                                value={form.strictness}
                                onChange={(e) => setForm((p) => ({ ...p, strictness: e.target.value }))}
                                className="form-select form-select-sm fw-semibold"
                            >
                                <option value="STRICT">STRICT (Blokir jika melanggar urutan FIFO)</option>
                                <option value="WARNING">WARNING (Peringatan saja)</option>
                            </select>
                        </div>
                        <div className="col-12 col-sm-6 d-flex align-items-end pb-1">
                            <label className="form-check form-switch cursor-pointer d-flex align-items-center gap-2">
                                <input
                                    type="checkbox"
                                    checked={form.is_active}
                                    onChange={(e) => setForm((p) => ({ ...p, is_active: e.target.checked }))}
                                    className="form-check-input m-0 cursor-pointer"
                                />
                                <span className="fw-bold text-body">Aktifkan setelan kapal FIFO ini</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label className="form-label fs-xs fw-bold text-body">Catatan</label>
                        <textarea
                            rows={2}
                            value={form.notes}
                            onChange={(e) => setForm((p) => ({ ...p, notes: e.target.value }))}
                            placeholder="Catatan prioritas pengeluaran kontainer..."
                            className="form-control form-control-sm"
                        />
                    </div>
                </div>

                <div className="px-3 px-sm-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex justify-content-end gap-2 flex-shrink-0">
                    <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary px-3">
                        Batal
                    </button>
                    <button type="submit" disabled={submitting} className="btn btn-sm btn-indigo text-white fw-bold px-3">
                        {submitting ? 'Menyimpan...' : 'Simpan Setelan Kapal FIFO'}
                    </button>
                </div>
            </form>
        </ModalShell>
    );
}
