import React, { useEffect, useMemo, useRef, useState } from 'react';
import { router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

const resolveShiftFromTime = (timeStr) => {
    if (!timeStr || !String(timeStr).includes(':')) return 'I (08.00 - 16.00)';
    const hour = parseInt(String(timeStr).split(':')[0], 10);
    if (!Number.isFinite(hour)) return 'I (08.00 - 16.00)';
    if (hour >= 8 && hour < 16) return 'I (08.00 - 16.00)';
    if (hour >= 16 && hour < 24) return 'II (16.00 - 24.00)';
    return 'III (00.00 - 08.00)';
};

const getNowDateTimeDefaults = () => {
    const now = new Date();
    const pad = (n) => String(n).padStart(2, '0');
    const tanggal = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
    const jam = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
    return {
        tanggal_shift: tanggal,
        jam_in_out: jam,
        shift: resolveShiftFromTime(jam),
    };
};

const createInitialForm = (userId = '') => ({
    movement_type: 'receiving',
    container_id: '',
    container_number: '',
    extra_container_id: '',
    extra_container_number: '',
    extra_size: '',
    extra_container_grade_id: '',
    extra_container_ownership_id: '',
    extra_container_category_id: '',
    extra_status: '',
    extra_tonase: '',
    extra_seal: '',
    size: '',
    status: '',
    container_grade_id: '',
    container_ownership_id: '',
    container_category_id: '',
    ...getNowDateTimeDefaults(),
    nomor_polisi: '',
    vessel: '',
    user_id: userId,
    ro_number: '',
    do_number: '',
    tonase: '',
    seal: '',
    commodity_id: '',
    komoditi: '',
    pol: '',
    pod: '',
    tally: '',
    shipper: '',
    tujuan_kepada: '',
    tujuan_kota: '',
    keterangan: '',
});

export default function ContainerLoloCreate({
    title = 'Tambah Data LOLO | Super Admin - Cipta Sinergi Sejahtera',
    containers = [],
    containerSizes = [],
    containerGrades = [],
    containerOwnerships = [],
    containerCategories = [],
    commodities = [],
    vessels = [],
    nopols = [],
    editRecord = null,
}) {
    const { auth, errors = {} } = usePage().props;
    const authUserId = auth?.user?.id ?? '';
    const isEdit = Boolean(editRecord?.lolo_id);
    const buildInitialState = () => {
        if (!editRecord?.lolo_id) {
            return createInitialForm(authUserId);
        }
        const rawMov = String(editRecord.movement_type || '').toLowerCase();
        const normDash = (v) => (!v || v === '-' ? '' : String(v));
        const list = Array.isArray(editRecord.containers_list) ? editRecord.containers_list : [];
        const firstCont = list[0] || null;
        const secondCont = list[1] || null;
        return {
            movement_type: rawMov.includes('relokasi') ? 'relokasi' : (rawMov.includes('delivery') ? 'delivery' : 'receiving'),
            container_id: firstCont?.container_id ? String(firstCont.container_id) : (editRecord.container_id ? String(editRecord.container_id) : ''),
            container_number: normDash(firstCont?.container_number) || normDash(editRecord.container_number),
            extra_container_id: secondCont?.container_id ? String(secondCont.container_id) : '',
            extra_container_number: normDash(secondCont?.container_number),
            extra_size: normDash(secondCont?.size),
            extra_container_grade_id: secondCont?.container_grade_id ? String(secondCont.container_grade_id) : (secondCont?.detail_grade_id ? String(secondCont.detail_grade_id) : ''),
            extra_container_ownership_id: secondCont?.container_ownership_id ? String(secondCont.container_ownership_id) : (secondCont?.detail_ownership_id ? String(secondCont.detail_ownership_id) : ''),
            extra_container_category_id: secondCont?.container_category_id ? String(secondCont.container_category_id) : (secondCont?.detail_category_id ? String(secondCont.detail_category_id) : ''),
            extra_status: normDash(secondCont?.status),
            extra_tonase: normDash(secondCont?.tonase),
            extra_seal: normDash(secondCont?.seal),
            size: normDash(firstCont?.size) || normDash(editRecord.size),
            status: normDash(firstCont?.status) || normDash(editRecord.status),
            container_grade_id: editRecord.container_grade_id ? String(editRecord.container_grade_id) : '',
            container_ownership_id: editRecord.container_ownership_id ? String(editRecord.container_ownership_id) : '',
            container_category_id: editRecord.container_category_id ? String(editRecord.container_category_id) : '',
            tanggal_shift: normDash(editRecord.tanggal) || getNowDateTimeDefaults().tanggal_shift,
            shift: normDash(editRecord.shift) || getNowDateTimeDefaults().shift,
            jam_in_out: normDash(editRecord.jam_in_out) || getNowDateTimeDefaults().jam_in_out,
            nomor_polisi: normDash(editRecord.nomor_polisi),
            vessel: normDash(editRecord.vessel),
            user_id: authUserId,
            ro_number: normDash(editRecord.ro_number),
            do_number: normDash(editRecord.do_number),
            tonase: normDash(firstCont?.tonase) || normDash(editRecord.tonase),
            seal: normDash(firstCont?.seal) || normDash(editRecord.seal),
            commodity_id: editRecord.commodity_id ? String(editRecord.commodity_id) : '',
            komoditi: normDash(editRecord.komoditi),
            pol: normDash(editRecord.pol),
            pod: normDash(editRecord.pod),
            tally: normDash(editRecord.tally),
            shipper: normDash(editRecord.shipper),
            tujuan_kepada: normDash(editRecord.tujuan_kepada) || normDash(editRecord.shipper),
            tujuan_kota: normDash(editRecord.tujuan_kota),
            keterangan: editRecord.keterangan || '',
        };
    };
    const [form, setForm] = useState(buildInitialState);
    const [showSecondContainer, setShowSecondContainer] = useState(() => {
        const list = Array.isArray(editRecord?.containers_list) ? editRecord.containers_list : [];
        return list.length >= 2;
    });
    const [submitting, setSubmitting] = useState(false);
    const [tonaseError, setTonaseError] = useState('');
    const [extraTonaseError, setExtraTonaseError] = useState('');
    const [dropdownOpen, setDropdownOpen] = useState(false);
    const [extraDropdownOpen, setExtraDropdownOpen] = useState(false);
    const [komoditiDropdownOpen, setKomoditiDropdownOpen] = useState(false);
    const [vesselDropdownOpen, setVesselDropdownOpen] = useState(false);
    const [nopolDropdownOpen, setNopolDropdownOpen] = useState(false);
    const [containerDropPos, setContainerDropPos] = useState({ openUp: false, maxHeight: 210 });
    const [extraDropPos, setExtraDropPos] = useState({ openUp: false, maxHeight: 210 });
    const [komoditiDropPos, setKomoditiDropPos] = useState({ openUp: false, maxHeight: 105 });
    const [vesselDropPos, setVesselDropPos] = useState({ openUp: false, maxHeight: 105 });
    const [nopolDropPos, setNopolDropPos] = useState({ openUp: false, maxHeight: 105 });
    const dropdownRef = useRef(null);
    const extraDropdownRef = useRef(null);
    const komoditiDropdownRef = useRef(null);
    const vesselDropdownRef = useRef(null);
    const nopolDropdownRef = useRef(null);

    const isSize40OrAbove = (sizeCode) => {
        const code = String(sizeCode || '').trim();
        if (!code || code === '-') return false;
        const matched = containerSizes.find(
            (sz) => String(sz.code || '').trim().toUpperCase() === code.toUpperCase()
        );
        const catMatch = String(matched?.size_category || '').match(/(\d+)/);
        if (catMatch) return parseInt(catMatch[1], 10) >= 40;
        const codeMatch = code.match(/(\d+)/);
        if (codeMatch) return parseInt(codeMatch[1], 10) >= 40;
        return false;
    };

    const isPrimarySize40OrAbove = isSize40OrAbove(form.size);
    const canMultiContainer =
        (form.movement_type === 'receiving' || form.movement_type === 'delivery' || form.movement_type === 'relokasi') &&
        !isPrimarySize40OrAbove;

    const computeDropdownPos = (wrapperEl, limitHeight = 210) => {
        if (!wrapperEl || typeof window === 'undefined') {
            return { openUp: false, maxHeight: limitHeight };
        }
        const rect = wrapperEl.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom - 12;
        const spaceAbove = rect.top - 12;
        const openUp = spaceBelow < limitHeight + 24 && spaceAbove > spaceBelow;
        const available = openUp ? spaceAbove : spaceBelow;
        return {
            openUp,
            maxHeight: Math.min(limitHeight, Math.max(90, Math.floor(available))),
        };
    };

    const openContainerDropdown = () => {
        setContainerDropPos(computeDropdownPos(dropdownRef.current, 210));
        setDropdownOpen(true);
    };

    const openExtraContainerDropdown = () => {
        setExtraDropPos(computeDropdownPos(extraDropdownRef.current, 210));
        setExtraDropdownOpen(true);
    };

    const openKomoditiDropdown = () => {
        setKomoditiDropPos(computeDropdownPos(komoditiDropdownRef.current, 105));
        setKomoditiDropdownOpen(true);
    };

    const openVesselDropdown = () => {
        setVesselDropPos(computeDropdownPos(vesselDropdownRef.current, 105));
        setVesselDropdownOpen(true);
    };

    const openNopolDropdown = () => {
        setNopolDropPos(computeDropdownPos(nopolDropdownRef.current, 105));
        setNopolDropdownOpen(true);
    };

    const getEmptyTonnageForSize = (sizeCode) => {
        if (!sizeCode) return '';
        const matched = containerSizes.find((sz) => String(sz.code) === String(sizeCode));
        if (!matched) return '';
        if (matched.tare_weight_ton !== null && matched.tare_weight_ton !== undefined && matched.tare_weight_ton !== '') {
            const num = parseFloat(matched.tare_weight_ton);
            return Number.isFinite(num) ? num.toFixed(2) : String(matched.tare_weight_ton);
        }
        if (matched.tare_weight !== null && matched.tare_weight !== undefined && matched.tare_weight !== '') {
            const parsed = parseFloat(String(matched.tare_weight).replace(',', '.').replace(/[^0-9.]/g, ''));
            return Number.isFinite(parsed) ? parsed.toFixed(2) : String(matched.tare_weight);
        }
        return '';
    };

    const sanitizeTonaseInput = (raw) => {
        let cleaned = String(raw || '').replace(',', '.').replace(/[^0-9.]/g, '');
        const dotIdx = cleaned.indexOf('.');
        if (dotIdx !== -1) {
            const intPart = cleaned.slice(0, dotIdx);
            const decPart = cleaned.slice(dotIdx + 1).replace(/\./g, '').slice(0, 2);
            cleaned = `${intPart}.${decPart}`;
        }
        return cleaned;
    };

    const handleTonaseBlur = () => {
        if (form.status !== 'Full') return;
        const val = (form.tonase || '').trim();
        if (!val) {
            setTonaseError('Tonase wajib diisi untuk status Full.');
            return;
        }
        if (!/^\d+(\.\d{1,2})?$/.test(val)) {
            setTonaseError('Format tonase harus angka desimal (maksimal 2 angka di belakang koma, contoh: 24.50).');
            return;
        }
        const num = parseFloat(val);
        if (!Number.isFinite(num) || num <= 0) {
            setTonaseError('Tonase harus lebih besar dari 0.00.');
            return;
        }
        setTonaseError('');
        setForm((prev) => ({ ...prev, tonase: num.toFixed(2) }));
    };

    const handleChange = (field, value) => {
        if (field === 'tonase') {
            const sanitized = sanitizeTonaseInput(value);
            setTonaseError('');
            setForm((prev) => ({ ...prev, tonase: sanitized }));
            return;
        }
        setForm((prev) => {
            const next = { ...prev, [field]: value };
            if (field === 'movement_type' && value === 'relokasi') {
                setVesselDropdownOpen(false);
                next.vessel = '';
                next.ro_number = '';
                next.do_number = '';
                next.commodity_id = '';
                next.komoditi = '';
                next.pol = '';
                next.pod = '';
            } else if (field === 'movement_type' && value === 'receiving') {
                next.ro_number = '';
                next.commodity_id = '';
                next.komoditi = '';
                next.pol = '';
                next.pod = '';
                next.shipper = '';
            } else if (field === 'jam_in_out') {
                next.shift = resolveShiftFromTime(value);
            } else if (field === 'size' && prev.status === 'Empty') {
                next.tonase = getEmptyTonnageForSize(value);
            } else if (field === 'status') {
                setTonaseError('');
                if (value === 'Empty') {
                    next.tonase = getEmptyTonnageForSize(prev.size);
                    next.do_number = '';
                    next.seal = '';
                } else if (value === 'Full') {
                    next.tonase = '';
                    next.ro_number = '';
                    next.commodity_id = '';
                    next.komoditi = '';
                } else {
                    next.tonase = '';
                    next.ro_number = '';
                    next.do_number = '';
                    next.seal = '';
                    next.commodity_id = '';
                    next.komoditi = '';
                }
            } else if (field === 'ro_number' && !String(value || '').trim()) {
                next.commodity_id = '';
                next.komoditi = '';
            }
            return next;
        });
    };

    const filteredContainers = useMemo(() => {
        const q = (form.container_number || '').trim().toLowerCase();
        if (!q) return containers.slice(0, 50);
        return containers
            .filter(
                (c) =>
                    (c.container_number || '').toLowerCase().includes(q) ||
                    (c.customer || '').toLowerCase().includes(q)
            )
            .slice(0, 50);
    }, [containers, form.container_number]);

    const selectedContainer = useMemo(
        () => containers.find((c) => String(c.container_id) === String(form.container_id)) || null,
        [containers, form.container_id]
    );

    const normalizeContainerCode = (val) => String(val || '').replace(/[^A-Za-z0-9]/g, '').toUpperCase();

    const filteredExtraContainers = useMemo(() => {
        const q = (form.extra_container_number || '').trim().toLowerCase();
        const primaryNorm = normalizeContainerCode(form.container_number);
        const primaryId = String(form.container_id || '');
        return containers
            .filter((c) => {
                if (primaryId && String(c.container_id) === primaryId) return false;
                if (primaryNorm && normalizeContainerCode(c.container_number) === primaryNorm) return false;
                if (isSize40OrAbove(c.size)) return false;
                if (!q) return true;
                return (
                    (c.container_number || '').toLowerCase().includes(q) ||
                    (c.customer || '').toLowerCase().includes(q)
                );
            })
            .slice(0, 50);
    }, [containers, containerSizes, form.extra_container_number, form.container_number, form.container_id]);

    const selectedExtraContainer = useMemo(
        () => containers.find((c) => String(c.container_id) === String(form.extra_container_id)) || null,
        [containers, form.extra_container_id]
    );

    const isDuplicateExtraContainer =
        canMultiContainer &&
        showSecondContainer &&
        normalizeContainerCode(form.extra_container_number) !== '' &&
        normalizeContainerCode(form.extra_container_number) === normalizeContainerCode(form.container_number);

    const resolveStatusOption = (rawStatus) => {
        const s = String(rawStatus || '').toLowerCase();
        if (s.includes('full') || s.includes('stuff') || s.includes('load') || s.includes('muat')) {
            return 'Full';
        }
        return 'Empty';
    };

    const applyMatchedContainer = (prev, c) => {
        const nextSize = c.size && c.size !== '-' ? c.size : prev.size;
        const nextStatus = resolveStatusOption(c.status);
        return {
            ...prev,
            container_id: c.container_id,
            container_number: c.container_number,
            size: nextSize,
            status: nextStatus,
            container_grade_id: c.container_grade_id ? String(c.container_grade_id) : prev.container_grade_id,
            container_ownership_id: c.container_ownership_id ? String(c.container_ownership_id) : prev.container_ownership_id,
            container_category_id: c.container_category_id ? String(c.container_category_id) : prev.container_category_id,
            tonase: nextStatus === 'Empty' ? getEmptyTonnageForSize(nextSize) : '',
            do_number: nextStatus === 'Empty' ? '' : prev.do_number,
            ro_number: nextStatus === 'Full' ? '' : prev.ro_number,
            seal: nextStatus === 'Empty' ? '' : prev.seal,
            komoditi: nextStatus === 'Full' ? '' : prev.komoditi,
            commodity_id: nextStatus === 'Full' ? '' : prev.commodity_id,
        };
    };

    const handleSelectContainer = (c) => {
        setTonaseError('');
        setForm((prev) => applyMatchedContainer(prev, c));
        setDropdownOpen(false);
    };

    const applyMatchedExtraContainer = (prev, c) => {
        const nextSize = c.size && c.size !== '-' ? c.size : prev.extra_size;
        const nextStatus = resolveStatusOption(c.status);
        return {
            ...prev,
            extra_container_id: String(c.container_id),
            extra_container_number: c.container_number,
            extra_size: nextSize,
            extra_status: nextStatus,
            extra_container_grade_id: c.container_grade_id ? String(c.container_grade_id) : prev.extra_container_grade_id,
            extra_container_ownership_id: c.container_ownership_id ? String(c.container_ownership_id) : prev.extra_container_ownership_id,
            extra_container_category_id: c.container_category_id ? String(c.container_category_id) : prev.extra_container_category_id,
            extra_tonase: nextStatus === 'Empty' ? getEmptyTonnageForSize(nextSize) : '',
            extra_seal: nextStatus === 'Empty' ? '' : prev.extra_seal,
        };
    };

    const handleExtraChange = (field, value) => {
        if (field === 'extra_tonase') {
            setExtraTonaseError('');
            setForm((prev) => ({ ...prev, extra_tonase: sanitizeTonaseInput(value) }));
            return;
        }
        setForm((prev) => {
            const next = { ...prev, [field]: value };
            if (field === 'extra_size' && prev.extra_status === 'Empty') {
                next.extra_tonase = getEmptyTonnageForSize(value);
            } else if (field === 'extra_status') {
                setExtraTonaseError('');
                if (value === 'Empty') {
                    next.extra_tonase = getEmptyTonnageForSize(prev.extra_size);
                    next.extra_seal = '';
                } else if (value === 'Full') {
                    next.extra_tonase = '';
                } else {
                    next.extra_tonase = '';
                    next.extra_seal = '';
                }
            }
            return next;
        });
    };

    const handleExtraTonaseBlur = () => {
        if (form.extra_status !== 'Full') return;
        const val = (form.extra_tonase || '').trim();
        if (!val) {
            setExtraTonaseError('');
            return;
        }
        const num = parseFloat(val);
        if (!/^\d+(\.\d{1,2})?$/.test(val) || !Number.isFinite(num) || num <= 0) {
            setExtraTonaseError('Tonase wajib berupa angka desimal 2 angka di belakang koma (contoh: 24.50).');
            return;
        }
        setExtraTonaseError('');
        setForm((prev) => ({ ...prev, extra_tonase: num.toFixed(2) }));
    };

    const resetExtraContainer = () => {
        setShowSecondContainer(false);
        setExtraDropdownOpen(false);
        setExtraTonaseError('');
        setForm((prev) => ({
            ...prev,
            extra_container_id: '',
            extra_container_number: '',
            extra_size: '',
            extra_container_grade_id: '',
            extra_container_ownership_id: '',
            extra_container_category_id: '',
            extra_status: '',
            extra_tonase: '',
            extra_seal: '',
        }));
    };

    const handleContainerBlur = () => {
        const q = (form.container_number || '').trim().toUpperCase();
        if (!q) return;
        const exact = containers.find((c) => (c.container_number || '').trim().toUpperCase() === q);
        if (exact) {
            setTonaseError('');
            setForm((prev) => applyMatchedContainer(prev, exact));
        }
    };

    useEffect(() => {
        const q = (form.container_number || '').trim().toUpperCase();
        if (!q) return;
        const exact = containers.find((c) => (c.container_number || '').trim().toUpperCase() === q);
        if (!exact) return;
        const needsId = !form.container_id;
        const needsGrade = !String(form.container_grade_id || '').trim() && Boolean(exact.container_grade_id);
        const needsOwn = !String(form.container_ownership_id || '').trim() && Boolean(exact.container_ownership_id);
        const needsCat = !String(form.container_category_id || '').trim() && Boolean(exact.container_category_id);
        if (needsId || needsGrade || needsOwn || needsCat) {
            setForm((prev) => applyMatchedContainer(prev, exact));
        }
    }, [form.container_number, form.container_id, form.container_grade_id, form.container_ownership_id, form.container_category_id, containers]);

    useEffect(() => {
        if (!canMultiContainer && (showSecondContainer || form.extra_container_number || form.extra_container_id)) {
            setShowSecondContainer(false);
            setExtraDropdownOpen(false);
            setExtraTonaseError('');
            setForm((prev) => ({
                ...prev,
                extra_container_id: '',
                extra_container_number: '',
                extra_size: '',
                extra_container_grade_id: '',
                extra_container_ownership_id: '',
                extra_container_category_id: '',
                extra_status: '',
                extra_tonase: '',
                extra_seal: '',
            }));
        }
    }, [canMultiContainer, showSecondContainer, form.extra_container_number, form.extra_container_id]);

    useEffect(() => {
        if (!canMultiContainer || !showSecondContainer) return;
        const q = (form.extra_container_number || '').trim().toUpperCase();
        if (!q) return;
        const exact = containers.find((c) => (c.container_number || '').trim().toUpperCase() === q);
        if (!exact) return;
        const needsId = !form.extra_container_id;
        const needsGrade = !String(form.extra_container_grade_id || '').trim() && Boolean(exact.container_grade_id);
        const needsOwn = !String(form.extra_container_ownership_id || '').trim() && Boolean(exact.container_ownership_id);
        const needsCat = !String(form.extra_container_category_id || '').trim() && Boolean(exact.container_category_id);
        if (needsId || needsGrade || needsOwn || needsCat) {
            setForm((prev) => applyMatchedExtraContainer(prev, exact));
        }
    }, [canMultiContainer, showSecondContainer, form.extra_container_number, form.extra_container_id, form.extra_container_grade_id, form.extra_container_ownership_id, form.extra_container_category_id, containers]);

    const getCommodityName = (item) => (typeof item === 'object' && item !== null ? String(item.name || '') : String(item || ''));
    const getCommodityId = (item) => (typeof item === 'object' && item !== null && item.commodity_id ? String(item.commodity_id) : '');

    const filteredCommodities = useMemo(() => {
        const q = (form.komoditi || '').trim().toLowerCase();
        if (!q) return commodities.slice(0, 50);
        return commodities.filter((item) => getCommodityName(item).toLowerCase().includes(q)).slice(0, 50);
    }, [commodities, form.komoditi]);

    const handleSelectKomoditi = (item) => {
        setForm((prev) => ({
            ...prev,
            commodity_id: getCommodityId(item),
            komoditi: getCommodityName(item),
        }));
        setKomoditiDropdownOpen(false);
    };

    const handleKomoditiBlur = () => {
        const q = (form.komoditi || '').trim().toLowerCase();
        if (!q) return;
        const exact = commodities.find((item) => getCommodityName(item).toLowerCase() === q);
        if (exact) {
            setForm((prev) => ({
                ...prev,
                commodity_id: getCommodityId(exact),
                komoditi: getCommodityName(exact),
            }));
        }
    };

    const filteredVessels = useMemo(() => {
        const q = (form.vessel || '').trim().toLowerCase();
        if (!q) return vessels.slice(0, 50);
        return vessels.filter((item) => String(item).toLowerCase().includes(q)).slice(0, 50);
    }, [vessels, form.vessel]);

    const handleSelectVessel = (item) => {
        setForm((prev) => ({ ...prev, vessel: item }));
        setVesselDropdownOpen(false);
    };

    const handleVesselBlur = () => {
        const q = (form.vessel || '').trim().toLowerCase();
        if (!q) return;
        const exact = vessels.find((item) => String(item).toLowerCase() === q);
        if (exact) {
            setForm((prev) => ({ ...prev, vessel: exact }));
        }
    };

    const filteredNopols = useMemo(() => {
        const q = (form.nomor_polisi || '').trim().toUpperCase();
        const qCompact = q.replace(/\s+/g, '');
        if (!q) return nopols.slice(0, 50);
        return nopols
            .filter((item) => {
                const up = String(item).toUpperCase();
                return up.includes(q) || up.replace(/\s+/g, '').includes(qCompact);
            })
            .slice(0, 50);
    }, [nopols, form.nomor_polisi]);

    const handleSelectNopol = (item) => {
        setForm((prev) => ({ ...prev, nomor_polisi: item }));
        setNopolDropdownOpen(false);
    };

    const handleNopolBlur = () => {
        const qCompact = (form.nomor_polisi || '').trim().toUpperCase().replace(/\s+/g, '');
        if (!qCompact) return;
        const exact = nopols.find(
            (item) => String(item).toUpperCase().replace(/\s+/g, '') === qCompact
        );
        if (exact) {
            setForm((prev) => ({ ...prev, nomor_polisi: exact }));
        }
    };

    useEffect(() => {
        const handleClickOutside = (e) => {
            if (dropdownRef.current && !dropdownRef.current.contains(e.target)) {
                setDropdownOpen(false);
            }
            if (extraDropdownRef.current && !extraDropdownRef.current.contains(e.target)) {
                setExtraDropdownOpen(false);
            }
            if (komoditiDropdownRef.current && !komoditiDropdownRef.current.contains(e.target)) {
                setKomoditiDropdownOpen(false);
            }
            if (vesselDropdownRef.current && !vesselDropdownRef.current.contains(e.target)) {
                setVesselDropdownOpen(false);
            }
            if (nopolDropdownRef.current && !nopolDropdownRef.current.contains(e.target)) {
                setNopolDropdownOpen(false);
            }
        };
        const handleReposition = () => {
            if (dropdownOpen) setContainerDropPos(computeDropdownPos(dropdownRef.current, 210));
        if (extraDropdownOpen) setExtraDropPos(computeDropdownPos(extraDropdownRef.current, 210));
            if (komoditiDropdownOpen) setKomoditiDropPos(computeDropdownPos(komoditiDropdownRef.current, 105));
            if (vesselDropdownOpen) setVesselDropPos(computeDropdownPos(vesselDropdownRef.current, 105));
            if (nopolDropdownOpen) setNopolDropPos(computeDropdownPos(nopolDropdownRef.current, 105));
        };
        const rafId = requestAnimationFrame(handleReposition);
        document.addEventListener('mousedown', handleClickOutside);
        window.addEventListener('resize', handleReposition);
        window.addEventListener('scroll', handleReposition, true);
        return () => {
            cancelAnimationFrame(rafId);
            document.removeEventListener('mousedown', handleClickOutside);
            window.removeEventListener('resize', handleReposition);
            window.removeEventListener('scroll', handleReposition, true);
        };
    }, [dropdownOpen, komoditiDropdownOpen, vesselDropdownOpen, nopolDropdownOpen]);

    const isRelokasi = form.movement_type === 'relokasi';
    const isReceiving = form.movement_type === 'receiving';
    const isDelivery = form.movement_type === 'delivery';
    const directionLabel = isDelivery || isRelokasi ? 'Out' : 'In';
    const isSealShown = form.status === 'Full';
    const isRoShown = isDelivery && form.status === 'Empty';
    const isDoShown = !isRelokasi && form.status === 'Full';
    const isShipperShown = isDelivery;
    const isKomoditiShown = isRoShown && form.ro_number.trim() !== '';
    const isPolPodShown = isKomoditiShown;

    const isThreeColTop = (isReceiving && !isDoShown) || (isDelivery && (isRoShown || isDoShown));
    const doColClass = isReceiving ? 'col-12 col-md-6' : 'col-12 col-md-4';
    const vesselColClass = isThreeColTop ? 'col-12 col-md-4' : 'col-12 col-md-6';
    const nopolColClass = isThreeColTop ? 'col-12 col-md-4' : 'col-12 col-md-6';
    const tallyColClass = (isReceiving && !isDoShown) ? 'col-12 col-md-4' : 'col-12 col-md-6';

    const normalizeFilterKey = (val) => String(val || '').toLowerCase().replace(/[^a-z0-9]/g, '');
    const selectedOwnershipObj = useMemo(
        () => containerOwnerships.find((o) => String(o.container_ownership_id) === String(form.container_ownership_id)) || null,
        [containerOwnerships, form.container_ownership_id]
    );
    const selectedCategoryObj = useMemo(
        () => containerCategories.find((cat) => String(cat.container_category_id) === String(form.container_category_id)) || null,
        [containerCategories, form.container_category_id]
    );
    const isDeliveryOwnershipBlocked = useMemo(() => {
        if (form.movement_type !== 'delivery' || !selectedContainer || !selectedOwnershipObj) return false;
        return new Set(['rent', 'customer']).has(normalizeFilterKey(selectedOwnershipObj.ownership_name));
    }, [form.movement_type, selectedContainer, selectedOwnershipObj]);
    const isDeliveryCategoryOnlyBlocked = useMemo(() => {
        if (form.movement_type !== 'delivery' || !selectedContainer || !selectedCategoryObj) return false;
        const blockedCategories = new Set(['freeuse', 'export', 'pelanggan']);
        return (
            blockedCategories.has(normalizeFilterKey(selectedCategoryObj.container_category_code)) ||
            blockedCategories.has(normalizeFilterKey(selectedCategoryObj.container_category_name))
        );
    }, [form.movement_type, selectedContainer, selectedCategoryObj]);
    const isDeliveryCategoryBlocked = isDeliveryOwnershipBlocked || isDeliveryCategoryOnlyBlocked;

    const selectedExtraOwnershipObj = useMemo(
        () => containerOwnerships.find((o) => String(o.container_ownership_id) === String(form.extra_container_ownership_id)) || null,
        [containerOwnerships, form.extra_container_ownership_id]
    );
    const selectedExtraCategoryObj = useMemo(
        () => containerCategories.find((cat) => String(cat.container_category_id) === String(form.extra_container_category_id)) || null,
        [containerCategories, form.extra_container_category_id]
    );
    const isExtraDeliveryOwnershipBlocked = useMemo(() => {
        if (form.movement_type !== 'delivery' || !canMultiContainer || !showSecondContainer || !selectedExtraContainer || !selectedExtraOwnershipObj) return false;
        return new Set(['rent', 'customer']).has(normalizeFilterKey(selectedExtraOwnershipObj.ownership_name));
    }, [form.movement_type, canMultiContainer, showSecondContainer, selectedExtraContainer, selectedExtraOwnershipObj]);
    const isExtraDeliveryCategoryOnlyBlocked = useMemo(() => {
        if (form.movement_type !== 'delivery' || !canMultiContainer || !showSecondContainer || !selectedExtraContainer || !selectedExtraCategoryObj) return false;
        const blockedCategories = new Set(['freeuse', 'export', 'pelanggan']);
        return (
            blockedCategories.has(normalizeFilterKey(selectedExtraCategoryObj.container_category_code)) ||
            blockedCategories.has(normalizeFilterKey(selectedExtraCategoryObj.container_category_name))
        );
    }, [form.movement_type, canMultiContainer, showSecondContainer, selectedExtraContainer, selectedExtraCategoryObj]);
    const isExtraDeliveryCategoryBlocked = isExtraDeliveryOwnershipBlocked || isExtraDeliveryCategoryOnlyBlocked;

    const isExtraTonaseValid =
        !canMultiContainer ||
        !showSecondContainer ||
        form.extra_status !== 'Full' ||
        (/^\d+(\.\d{1,2})?$/.test(String(form.extra_tonase || '').trim()) && parseFloat(form.extra_tonase) > 0);

    const isExtraBundleComplete =
        !canMultiContainer ||
        !showSecondContainer ||
        (Boolean(String(form.extra_container_number || '').trim()) &&
            Boolean(String(form.extra_size || '').trim()) &&
            Boolean(String(form.extra_container_grade_id || '').trim()) &&
            Boolean(String(form.extra_container_ownership_id || '').trim()) &&
            (containerCategories.length === 0 || Boolean(String(form.extra_container_category_id || '').trim())) &&
            (form.extra_status === 'Empty' || form.extra_status === 'Full') &&
            isExtraTonaseValid &&
            !isDuplicateExtraContainer &&
            !isExtraDeliveryCategoryBlocked);

    const fireDeliveryCategoryBlockedAlert = () => {
        if (typeof window === 'undefined' || !window.Swal) return;
        const ownLabel = selectedOwnershipObj
            ? `${selectedOwnershipObj.ownership_name}${selectedOwnershipObj.ownership_name_2 ? ` (${selectedOwnershipObj.ownership_name_2})` : ''}`
            : '-';
        const catLabel = selectedCategoryObj?.container_category_name || selectedCategoryObj?.container_category_code || '-';
        const contLabel = String(form.container_number || '').trim().toUpperCase();
        const reasons = [];
        if (isDeliveryOwnershipBlocked) reasons.push(`Ownership: ${ownLabel}`);
        if (isDeliveryCategoryOnlyBlocked) reasons.push(`Kategori: ${catLabel}`);
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        window.Swal.fire({
            icon: 'error',
            title: 'Tidak Boleh Di-Release',
            text: `Nomor kontainer ${contLabel} (${reasons.join(', ')}) tidak boleh di-release melalui Delivery (Out). Silakan pilih Relokasi (Out).`,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#01156d',
            background: isDark ? '#0d1526' : '#ffffff',
            color: isDark ? '#f1f5f9' : '#0f172a',
        });
    };

    const lastBlockedSignatureRef = useRef('');
    useEffect(() => {
        if (isDeliveryCategoryBlocked && selectedContainer) {
            const sig = `${form.movement_type}|${selectedContainer.container_id}|${form.container_ownership_id}|${form.container_category_id}`;
            if (lastBlockedSignatureRef.current !== sig) {
                lastBlockedSignatureRef.current = sig;
                fireDeliveryCategoryBlockedAlert();
            }
        } else {
            lastBlockedSignatureRef.current = '';
        }
    }, [isDeliveryCategoryBlocked, form.movement_type, selectedContainer, form.container_ownership_id, form.container_category_id]);

    const fireExtraDeliveryCategoryBlockedAlert = () => {
        if (typeof window === 'undefined' || !window.Swal) return;
        const ownLabel = selectedExtraOwnershipObj
            ? `${selectedExtraOwnershipObj.ownership_name}${selectedExtraOwnershipObj.ownership_name_2 ? ` (${selectedExtraOwnershipObj.ownership_name_2})` : ''}`
            : '-';
        const catLabel = selectedExtraCategoryObj?.container_category_name || selectedExtraCategoryObj?.container_category_code || '-';
        const contLabel = String(form.extra_container_number || '').trim().toUpperCase();
        const reasons = [];
        if (isExtraDeliveryOwnershipBlocked) reasons.push(`Ownership: ${ownLabel}`);
        if (isExtraDeliveryCategoryOnlyBlocked) reasons.push(`Kategori: ${catLabel}`);
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        window.Swal.fire({
            icon: 'error',
            title: 'Tidak Boleh Di-Release',
            text: `Nomor kontainer ke-2 ${contLabel} (${reasons.join(', ')}) tidak boleh di-release melalui Delivery (Out). Silakan pilih Relokasi (Out).`,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#01156d',
            background: isDark ? '#0d1526' : '#ffffff',
            color: isDark ? '#f1f5f9' : '#0f172a',
        });
    };

    const lastExtraBlockedSignatureRef = useRef('');
    useEffect(() => {
        if (isExtraDeliveryCategoryBlocked && selectedExtraContainer) {
            const sig = `${form.movement_type}|${selectedExtraContainer.container_id}|${form.extra_container_ownership_id}|${form.extra_container_category_id}`;
            if (lastExtraBlockedSignatureRef.current !== sig) {
                lastExtraBlockedSignatureRef.current = sig;
                fireExtraDeliveryCategoryBlockedAlert();
            }
        } else {
            lastExtraBlockedSignatureRef.current = '';
        }
    }, [isExtraDeliveryCategoryBlocked, form.movement_type, selectedExtraContainer, form.extra_container_ownership_id, form.extra_container_category_id]);

    const isTonaseValid = (() => {
        if (form.status === 'Empty') return true;
        const val = String(form.tonase || '').trim();
        if (!val) return false;
        if (form.status === 'Full') {
            if (tonaseError) return false;
            if (!/^\d+(\.\d{1,2})?$/.test(val)) return false;
            const num = parseFloat(val);
            return Number.isFinite(num) && num > 0;
        }
        return false;
    })();

    const isFormComplete =
        (form.movement_type === 'receiving' || form.movement_type === 'delivery' || form.movement_type === 'relokasi') &&
        Boolean(String(form.tanggal_shift || '').trim()) &&
        Boolean(String(form.shift || '').trim()) &&
        Boolean(String(form.jam_in_out || '').trim()) &&
        Boolean(String(form.container_number || '').trim()) &&
        Boolean(String(form.size || '').trim()) &&
        Boolean(String(form.container_grade_id || '').trim()) &&
        Boolean(String(form.container_ownership_id || '').trim()) &&
        (containerCategories.length === 0 || Boolean(String(form.container_category_id || '').trim())) &&
        (form.status === 'Empty' || form.status === 'Full') &&
        isTonaseValid &&
        (!isRoShown || Boolean(String(form.ro_number || '').trim())) &&
        (!isDoShown || Boolean(String(form.do_number || '').trim())) &&
        (!isKomoditiShown || Boolean(String(form.komoditi || '').trim())) &&
        (!isPolPodShown || (Boolean(String(form.pol || '').trim()) && Boolean(String(form.pod || '').trim()))) &&
        (!isRelokasi || (Boolean(String(form.tujuan_kepada || '').trim()) && Boolean(String(form.tujuan_kota || '').trim()))) &&
        Boolean(String(form.tally || '').trim()) &&
        !isDeliveryCategoryBlocked &&
        !isDuplicateExtraContainer &&
        isExtraBundleComplete;

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isDeliveryCategoryBlocked) {
            fireDeliveryCategoryBlockedAlert();
            return;
        }
        if (isExtraDeliveryCategoryBlocked) {
            fireExtraDeliveryCategoryBlockedAlert();
            return;
        }
        if (!isFormComplete || submitting) {
            return;
        }
        let formattedTonase = form.tonase;
        if (form.status === 'Full') {
            const val = (form.tonase || '').trim();
            if (!/^\d+\.\d{2}$/.test(val)) {
                const num = parseFloat(val);
                if (!val || !/^\d+(\.\d{1,2})?$/.test(val) || !Number.isFinite(num) || num <= 0) {
                    setTonaseError('Tonase wajib berupa angka desimal 2 angka di belakang koma (contoh: 24.50).');
                    return;
                }
                formattedTonase = num.toFixed(2);
                setForm((prev) => ({ ...prev, tonase: formattedTonase }));
            }
        }
        setTonaseError('');

        let formattedExtraTonase = form.extra_tonase;
        const includeExtra =
            canMultiContainer &&
            showSecondContainer &&
            String(form.extra_container_number || '').trim() !== '';
        if (includeExtra && form.extra_status === 'Full') {
            const val2 = (form.extra_tonase || '').trim();
            const num2 = parseFloat(val2);
            if (!val2 || !/^\d+(\.\d{1,2})?$/.test(val2) || !Number.isFinite(num2) || num2 <= 0) {
                setExtraTonaseError('Tonase kontainer ke-2 wajib berupa angka desimal 2 angka di belakang koma (contoh: 24.50).');
                return;
            }
            formattedExtraTonase = num2.toFixed(2);
            setForm((prev) => ({ ...prev, extra_tonase: formattedExtraTonase }));
        }
        setExtraTonaseError('');

        const payload = {
            ...form,
            vessel: isRelokasi ? '' : form.vessel,
            ro_number: isRoShown ? form.ro_number : '',
            do_number: isDoShown ? form.do_number : '',
            komoditi: isKomoditiShown ? form.komoditi : '',
            commodity_id: isKomoditiShown ? form.commodity_id : '',
            pol: isPolPodShown ? form.pol : '',
            pod: isPolPodShown ? form.pod : '',
            shipper: isShipperShown ? form.shipper : '',
            seal: form.status === 'Full' ? form.seal.trim().toUpperCase() : '',
            extra_container_id: includeExtra ? form.extra_container_id : '',
            extra_container_number: includeExtra ? form.extra_container_number.trim().toUpperCase() : '',
            extra_size: includeExtra ? form.extra_size : '',
            extra_container_grade_id: includeExtra ? form.extra_container_grade_id : '',
            extra_container_ownership_id: includeExtra ? form.extra_container_ownership_id : '',
            extra_container_category_id: includeExtra ? form.extra_container_category_id : '',
            extra_status: includeExtra ? form.extra_status : '',
            extra_tonase: includeExtra
                ? (form.extra_status === 'Empty' && !String(formattedExtraTonase || '').trim()
                    ? getEmptyTonnageForSize(form.extra_size)
                    : formattedExtraTonase)
                : '',
            extra_seal: includeExtra && form.extra_status === 'Full' ? form.extra_seal.trim().toUpperCase() : '',
            container_numbers: includeExtra
                ? [form.container_number.trim().toUpperCase(), form.extra_container_number.trim().toUpperCase()]
                : [form.container_number.trim().toUpperCase()],
            container_ids: includeExtra
                ? [form.container_id || null, form.extra_container_id || null]
                : [form.container_id || null],
            tonase: formattedTonase,
        };

        if (isEdit) {
            router.put(
                `/super/transaction/lolo/${editRecord.lolo_id}`,
                payload,
                {
                    preserveScroll: true,
                    onStart: () => setSubmitting(true),
                    onFinish: () => setSubmitting(false),
                }
            );
            return;
        }

        router.post(
            '/super/transaction/lolo',
            payload,
            {
                preserveScroll: true,
                onStart: () => setSubmitting(true),
                onFinish: () => setSubmitting(false),
                onSuccess: () => {
                    setForm(createInitialForm(authUserId));
                    setShowSecondContainer(false);
                    setTonaseError('');
                    setDropdownOpen(false);
                    setExtraDropdownOpen(false);
                },
            }
        );
    };

    const handleReset = () => {
        const init = buildInitialState();
        setForm(init);
        setShowSecondContainer(Boolean(init.extra_container_number));
        setTonaseError('');
        setDropdownOpen(false);
        setExtraDropdownOpen(false);
        setKomoditiDropdownOpen(false);
        setVesselDropdownOpen(false);
        setNopolDropdownOpen(false);
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-dolly fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">
                                Kontainer &amp; LOLO
                            </div>
                            <h1 className="fs-4 fw-bold text-body mb-0">
                                {isEdit ? 'Edit Data LOLO' : 'Tambah Data LOLO'}
                            </h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                {isEdit
                                    ? 'Perbarui data pencatatan aktivitas Lift On / Lift Off (LOLO) kontainer.'
                                    : 'Formulir pencatatan aktivitas Lift On / Lift Off (LOLO) kontainer depo.'}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => window.goBackRealtime('/super/transaction/lolo')}
                        className="btn bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-arrow-left me-1" aria-hidden="true"></i>
                        Kembali
                    </button>
                </div>

                {Object.keys(errors).length > 0 && (
                    <div className="alert alert-danger border border-danger-subtle rounded-4 mb-0">
                        <div className="fw-semibold fs-xs mb-1">
                            <i className="fa-solid fa-triangle-exclamation me-1" aria-hidden="true"></i>
                            Gagal menyimpan data LOLO:
                        </div>
                        <ul className="mb-0 ps-3 fs-xs">
                            {Object.entries(errors).map(([key, message]) => (
                                <li key={key}>{message}</li>
                            ))}
                        </ul>
                    </div>
                )}

                {/* Form Layout */}
                <form onSubmit={handleSubmit} className="bs-stack-4">
                    <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm">
                        <div className="px-3 px-md-4 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center gap-2 rounded-top-4">
                            <i className="fa-solid fa-truck text-indigo fs-xs" aria-hidden="true"></i>
                            <h2 className="fs-sm fw-bold text-body mb-0">
                                Jadwal, Armada &amp; Dokumen
                            </h2>
                        </div>
                        <div className="p-3 p-md-4">
                            <div className="row g-3">
                                <div className="col-12">
                                    <label className="form-label fs-xs fw-semibold d-block mb-2">
                                        Movement Type <span className="text-danger">*</span>
                                    </label>
                                    <div className="row g-3">
                                        <div className="col-12 col-md-4">
                                            <label
                                                htmlFor="lolo-movement-receiving"
                                                className={`w-100 d-flex align-items-center justify-content-between gap-3 p-3 rounded-4 border cursor-pointer ${
                                                    form.movement_type === 'receiving'
                                                        ? 'surface-soft-cyan border-info text-body'
                                                        : 'bg-body-tertiary border-secondary-subtle text-body-secondary'
                                                }`}
                                                style={
                                                    form.movement_type === 'receiving'
                                                        ? { boxShadow: '0 6px 18px -4px rgba(8, 145, 178, 0.24)' }
                                                        : undefined
                                                }
                                            >
                                                <div className="d-flex align-items-center gap-3">
                                                    <div
                                                        className={`w-10 h-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 ${
                                                            form.movement_type === 'receiving'
                                                                ? 'text-white'
                                                                : 'bg-body border border-secondary-subtle text-body-secondary'
                                                        }`}
                                                        style={
                                                            form.movement_type === 'receiving'
                                                                ? { background: 'linear-gradient(135deg, #0891b2 0%, #06b6d4 100%)' }
                                                                : undefined
                                                        }
                                                    >
                                                        <i className="fa-solid fa-truck-ramp-box fs-6" aria-hidden="true"></i>
                                                    </div>
                                                    <div>
                                                        <div className="fs-sm fw-bold text-body">Receiving (In)</div>
                                                        <div className="fs-2xs text-body-secondary">
                                                            Gate-In &bull; Kontainer Masuk Depo
                                                        </div>
                                                    </div>
                                                </div>
                                                <input
                                                    id="lolo-movement-receiving"
                                                    type="radio"
                                                    name="movement_type"
                                                    value="receiving"
                                                    checked={form.movement_type === 'receiving'}
                                                    onChange={(e) => handleChange('movement_type', e.target.value)}
                                                    className="form-check-input mt-0 flex-shrink-0"
                                                    style={{ width: '1.15rem', height: '1.15rem' }}
                                                    required
                                                />
                                            </label>
                                        </div>
                                        <div className="col-12 col-md-4">
                                            <label
                                                htmlFor="lolo-movement-delivery"
                                                className={`w-100 d-flex align-items-center justify-content-between gap-3 p-3 rounded-4 border cursor-pointer ${
                                                    form.movement_type === 'delivery'
                                                        ? 'surface-soft-indigo border-primary text-body'
                                                        : 'bg-body-tertiary border-secondary-subtle text-body-secondary'
                                                }`}
                                                style={
                                                    form.movement_type === 'delivery'
                                                        ? { boxShadow: '0 6px 18px -4px rgba(79, 70, 229, 0.24)' }
                                                        : undefined
                                                }
                                            >
                                                <div className="d-flex align-items-center gap-3">
                                                    <div
                                                        className={`w-10 h-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 ${
                                                            form.movement_type === 'delivery'
                                                                ? 'text-white'
                                                                : 'bg-body border border-secondary-subtle text-body-secondary'
                                                        }`}
                                                        style={
                                                            form.movement_type === 'delivery'
                                                                ? { background: 'linear-gradient(135deg, #4f46e5 0%, #6366f1 100%)' }
                                                                : undefined
                                                        }
                                                    >
                                                        <i className="fa-solid fa-truck-fast fs-6" aria-hidden="true"></i>
                                                    </div>
                                                    <div>
                                                        <div className="fs-sm fw-bold text-body">Delivery (Out)</div>
                                                        <div className="fs-2xs text-body-secondary">
                                                            Gate-Out &bull; Kontainer Keluar Depo
                                                        </div>
                                                    </div>
                                                </div>
                                                <input
                                                    id="lolo-movement-delivery"
                                                    type="radio"
                                                    name="movement_type"
                                                    value="delivery"
                                                    checked={form.movement_type === 'delivery'}
                                                    onChange={(e) => handleChange('movement_type', e.target.value)}
                                                    className="form-check-input mt-0 flex-shrink-0"
                                                    style={{ width: '1.15rem', height: '1.15rem' }}
                                                    required
                                                />
                                            </label>
                                        </div>
                                        <div className="col-12 col-md-4">
                                            <label
                                                htmlFor="lolo-movement-relokasi"
                                                className={`w-100 d-flex align-items-center justify-content-between gap-3 p-3 rounded-4 border cursor-pointer ${
                                                    form.movement_type === 'relokasi'
                                                        ? 'surface-soft-amber border-warning text-body'
                                                        : 'bg-body-tertiary border-secondary-subtle text-body-secondary'
                                                }`}
                                                style={
                                                    form.movement_type === 'relokasi'
                                                        ? { boxShadow: '0 6px 18px -4px rgba(217, 119, 6, 0.24)' }
                                                        : undefined
                                                }
                                            >
                                                <div className="d-flex align-items-center gap-3">
                                                    <div
                                                        className={`w-10 h-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 ${
                                                            form.movement_type === 'relokasi'
                                                                ? 'text-white'
                                                                : 'bg-body border border-secondary-subtle text-body-secondary'
                                                        }`}
                                                        style={
                                                            form.movement_type === 'relokasi'
                                                                ? { background: 'linear-gradient(135deg, #d97706 0%, #f59e0b 100%)' }
                                                                : undefined
                                                        }
                                                    >
                                                        <i className="fa-solid fa-arrows-turn-right fs-6" aria-hidden="true"></i>
                                                    </div>
                                                    <div>
                                                        <div className="fs-sm fw-bold text-body">Relokasi (Out)</div>
                                                        <div className="fs-2xs text-body-secondary">
                                                            Gate-Out &bull; Relokasi Kontainer
                                                        </div>
                                                    </div>
                                                </div>
                                                <input
                                                    id="lolo-movement-relokasi"
                                                    type="radio"
                                                    name="movement_type"
                                                    value="relokasi"
                                                    checked={form.movement_type === 'relokasi'}
                                                    onChange={(e) => handleChange('movement_type', e.target.value)}
                                                    className="form-check-input mt-0 flex-shrink-0"
                                                    style={{ width: '1.15rem', height: '1.15rem' }}
                                                    required
                                                />
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Tanggal Shift {directionLabel} <span className="text-danger">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        value={form.tanggal_shift}
                                        onChange={(e) => handleChange('tanggal_shift', e.target.value)}
                                        className="form-control"
                                        required
                                    />
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Shift {directionLabel} <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        value={form.shift}
                                        onChange={(e) => handleChange('shift', e.target.value)}
                                        className="form-select"
                                        required
                                    >
                                        <option value="I (08.00 - 16.00)">I (08.00 - 16.00)</option>
                                        <option value="II (16.00 - 24.00)">II (16.00 - 24.00)</option>
                                        <option value="III (00.00 - 08.00)">III (00.00 - 08.00)</option>
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Jam {directionLabel} <span className="text-danger">*</span>
                                    </label>
                                    <input
                                        type="time"
                                        value={form.jam_in_out}
                                        onChange={(e) => handleChange('jam_in_out', e.target.value)}
                                        className="form-control"
                                        required
                                    />
                                </div>

                                <div className="col-12 col-md-4 position-relative" ref={dropdownRef}>
                                    <label htmlFor="lolo-container-number" className="form-label fs-xs fw-semibold">
                                        No. Kontainer <span className="text-danger">*</span>
                                    </label>
                                    <div className="position-relative">
                                        <input
                                            id="lolo-container-number"
                                            type="text"
                                            autoComplete="off"
                                            spellCheck={false}
                                            aria-autocomplete="list"
                                            value={form.container_number}
                                            onFocus={openContainerDropdown}
                                            onBlur={handleContainerBlur}
                                            onChange={(e) => {
                                                const upperVal = e.target.value.toUpperCase();
                                                const exact = containers.find(
                                                    (c) => (c.container_number || '').trim().toUpperCase() === upperVal.trim()
                                                );
                                                if (exact) {
                                                    setTonaseError('');
                                                    setForm((prev) => applyMatchedContainer(prev, exact));
                                                } else {
                                                    setForm((prev) => ({
                                                        ...prev,
                                                        container_id: '',
                                                        container_number: upperVal,
                                                    }));
                                                }
                                                openContainerDropdown();
                                            }}
                                            className="form-control font-monospace pe-4"
                                            placeholder="Ketik no. kontainer / customer..."
                                            required
                                        />
                                        {form.container_number && (
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setForm((prev) => ({
                                                        ...prev,
                                                        container_id: '',
                                                        container_number: '',
                                                    }));
                                                    openContainerDropdown();
                                                }}
                                                className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                aria-label="Hapus pilihan kontainer"
                                            >
                                                <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                            </button>
                                        )}
                                    </div>

                                    {dropdownOpen && (
                                        <div
                                            style={{ maxHeight: `${containerDropPos.maxHeight}px` }}
                                            className={`position-absolute start-0 end-0 ${containerDropPos.openUp ? 'bottom-100 mb-1' : 'top-100 mt-1'
                                                } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                        >
                                            {filteredContainers.length === 0 ? (
                                                <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                    Kontainer tidak ditemukan di database.
                                                </div>
                                            ) : (
                                                filteredContainers.map((c) => (
                                                    <button
                                                        key={c.container_id}
                                                        type="button"
                                                        onMouseDown={(e) => {
                                                            e.preventDefault();
                                                            handleSelectContainer(c);
                                                        }}
                                                        className={`w-100 text-start px-3 py-2 fs-xs d-flex align-items-center justify-content-between gap-2 bg-transparent border-0 cursor-pointer ${String(form.container_id) === String(c.container_id)
                                                            ? 'surface-soft-indigo'
                                                            : ''
                                                            }`}
                                                    >
                                                        <div>
                                                            <span className="fw-bold text-body font-monospace fs-sm">
                                                                {c.container_number}
                                                            </span>
                                                            <span className="ms-2 text-body-secondary">
                                                                {c.size} • {c.customer}
                                                            </span>
                                                        </div>
                                                        <span className="fs-2xs fw-semibold px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary">
                                                            {c.status}
                                                        </span>
                                                    </button>
                                                ))
                                            )}
                                        </div>
                                    )}

                                    {selectedContainer && (
                                        <div className="mt-1 d-inline-flex align-items-center gap-1 fs-2xs text-success fw-medium">
                                            <i className="fa-solid fa-circle-check" aria-hidden="true"></i>
                                            <span>
                                                Terpilih: {selectedContainer.size} • {selectedContainer.customer}
                                            </span>
                                        </div>
                                    )}
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Container Size <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        value={form.size}
                                        disabled
                                        className="form-select bg-body-tertiary text-body-secondary"
                                        required
                                    >
                                        <option value="">-- Pilih Size --</option>
                                        {containerSizes.length > 0 ? (
                                            containerSizes.map((sz) => (
                                                <option
                                                    key={sz.container_size_id || sz.code}
                                                    value={sz.code}
                                                >
                                                    {sz.code} - {sz.name}
                                                </option>
                                            ))
                                        ) : (
                                            <>
                                                <option value="20_GP">20_GP - 20ft General Purpose</option>
                                                <option value="40_GP">40_GP - 40ft General Purpose</option>
                                                <option value="40_HC">40_HC - 40ft High Cube</option>
                                            </>
                                        )}
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Container Grade <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        value={form.container_grade_id}
                                        disabled
                                        className="form-select bg-body-tertiary text-body-secondary"
                                        required
                                    >
                                        <option value="">-- Pilih Grade --</option>
                                        {containerGrades.map((g) => (
                                            <option key={g.container_grade_id} value={String(g.container_grade_id)}>
                                                {g.container_grade_name || g.name}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Container Ownership <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        value={form.container_ownership_id}
                                        disabled
                                        className={`form-select bg-body-tertiary text-body-secondary ${isDeliveryOwnershipBlocked ? 'is-invalid' : ''}`}
                                        required
                                    >
                                        <option value="">-- Pilih Ownership --</option>
                                        {containerOwnerships.map((o) => (
                                            <option key={o.container_ownership_id} value={String(o.container_ownership_id)}>
                                                {o.ownership_name}
                                                {o.ownership_name_2 ? ` (${o.ownership_name_2})` : ''}
                                            </option>
                                        ))}
                                    </select>
                                    {isDeliveryOwnershipBlocked && (
                                        <div className="invalid-feedback d-block fs-2xs">
                                            Ownership ini tidak boleh di-release melalui Delivery (Out). Gunakan Relokasi (Out).
                                        </div>
                                    )}
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Container Categories <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        value={form.container_category_id}
                                        disabled
                                        className={`form-select bg-body-tertiary text-body-secondary ${isDeliveryCategoryOnlyBlocked ? 'is-invalid' : ''}`}
                                        required={containerCategories.length > 0}
                                    >
                                        <option value="">-- Pilih Category --</option>
                                        {containerCategories.map((cat) => (
                                            <option key={cat.container_category_id} value={String(cat.container_category_id)}>
                                                {cat.container_category_name || cat.container_category_code}
                                            </option>
                                        ))}
                                    </select>
                                    {isDeliveryCategoryOnlyBlocked && (
                                        <div className="invalid-feedback d-block fs-2xs">
                                            Kategori ini tidak boleh di-release melalui Delivery (Out). Gunakan Relokasi (Out).
                                        </div>
                                    )}
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">
                                        Container Status <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        value={form.status}
                                        onChange={(e) => handleChange('status', e.target.value)}
                                        className="form-select"
                                        required
                                    >
                                        <option value="">-- Pilih Status --</option>
                                        <option value="Empty">Empty</option>
                                        <option value="Full">Full</option>
                                    </select>
                                </div>

                                <div className={isSealShown ? 'col-12 col-md-6' : 'col-12'}>
                                    <label className="form-label fs-xs fw-semibold">
                                        Tonase (Ton) {form.status === 'Full' && <span className="text-danger">*</span>}
                                    </label>
                                    <input
                                        type="text"
                                        inputMode="decimal"
                                        value={form.tonase}
                                        readOnly={form.status !== 'Full'}
                                        required={form.status === 'Full'}
                                        onChange={(e) => handleChange('tonase', e.target.value)}
                                        onBlur={handleTonaseBlur}
                                        className={`form-control font-monospace ${form.status !== 'Full' ? 'bg-body-tertiary text-body-secondary' : ''
                                            } ${tonaseError ? 'is-invalid' : ''}`}
                                        placeholder={
                                            form.status === 'Full'
                                                ? 'Contoh: 24.50'
                                                : form.status === 'Empty'
                                                    ? 'Otomatis mengikuti Container Size'
                                                    : 'Pilih Container Status terlebih dahulu'
                                        }
                                    />
                                    {tonaseError ? (
                                        <div className="invalid-feedback d-block fs-2xs">{tonaseError}</div>
                                    ) : (
                                        <div className="fs-2xs text-body-secondary mt-1">
                                            {form.status === 'Full'
                                                ? 'Status Full: isi angka desimal dengan 2 angka di belakang koma (contoh: 24.50).'
                                                : form.status === 'Empty'
                                                    ? 'Status Empty: tonase otomatis dari Container Size.'
                                                    : 'Pilih status Empty atau Full untuk menentukan tonase.'}
                                        </div>
                                    )}
                                </div>

                                {isSealShown && (
                                    <div className="col-12 col-md-6">
                                        <label htmlFor="lolo-seal" className="form-label fs-xs fw-semibold">
                                            Nomor Seal
                                        </label>
                                        <input
                                            id="lolo-seal"
                                            type="text"
                                            value={form.seal}
                                            onChange={(e) => handleChange('seal', e.target.value.toUpperCase())}
                                            className="form-control font-monospace"
                                            placeholder="Nomor Seal Kontainer"
                                        />
                                    </div>
                                )}

                                {canMultiContainer && (
                                    <div className="col-12">
                                        {!showSecondContainer ? (
                                            <div className="w-100 rounded-3 border border-dashed bg-body-tertiary p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2">
                                                <div className="fs-xs text-body-secondary">
                                                    <strong className="text-body">Multi Kontainer (1 Truk / Trailer):</strong> Maksimal 2 nomor kontainer sepaket dengan size, grade, ownership, kategori, status, tonase &amp; seal.
                                                </div>
                                                <button
                                                    type="button"
                                                    onClick={() => setShowSecondContainer(true)}
                                                    className="btn btn-sm surface-soft-indigo text-indigo border border-primary-subtle rounded-3 fs-xs fw-semibold d-inline-flex align-items-center justify-content-center gap-2 flex-shrink-0 cursor-pointer"
                                                >
                                                    <i className="fa-solid fa-plus" aria-hidden="true"></i>
                                                    <span>Tambah Kontainer ke-2</span>
                                                </button>
                                            </div>
                                        ) : (
                                            <div className="rounded-4 border border-primary-subtle bg-body-tertiary p-3 bs-stack-3">
                                                <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 border-bottom border-secondary-subtle">
                                                    <div className="d-flex align-items-center gap-2">
                                                        <span className="badge rounded-pill surface-soft-indigo text-indigo border border-primary-subtle fs-2xs fw-bold">
                                                            Kontainer ke-2
                                                        </span>
                                                        <span className="fs-xs text-body-secondary fw-medium">
                                                            Maksimal 2 kontainer per trailer/truk (1 paket lengkap)
                                                        </span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onClick={resetExtraContainer}
                                                        className="btn btn-sm surface-soft-rose text-danger border border-danger-subtle rounded-3 fs-2xs fw-semibold d-inline-flex align-items-center gap-1 cursor-pointer"
                                                    >
                                                        <i className="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                        <span>Hapus Kontainer ke-2</span>
                                                    </button>
                                                </div>

                                                <div className="row g-3">
                                                    <div className="col-12 col-sm-6 col-lg-4 position-relative" ref={extraDropdownRef}>
                                                        <label htmlFor="lolo-extra-container-number" className="form-label fs-xs fw-semibold">
                                                            No. Kontainer ke-2 <span className="text-danger">*</span>
                                                        </label>
                                                        <div className="position-relative">
                                                            <input
                                                                id="lolo-extra-container-number"
                                                                type="text"
                                                                autoComplete="off"
                                                                spellCheck={false}
                                                                aria-autocomplete="list"
                                                                value={form.extra_container_number}
                                                                onFocus={openExtraContainerDropdown}
                                                                onBlur={() => setTimeout(() => setExtraDropdownOpen(false), 160)}
                                                                onChange={(e) => {
                                                                    const upperVal = e.target.value.toUpperCase();
                                                                    const exact = containers.find(
                                                                        (c) => (c.container_number || '').trim().toUpperCase() === upperVal.trim()
                                                                    );
                                                                    if (exact) {
                                                                        setExtraTonaseError('');
                                                                        setForm((prev) => applyMatchedExtraContainer(prev, exact));
                                                                    } else {
                                                                        setForm((prev) => ({
                                                                            ...prev,
                                                                            extra_container_id: '',
                                                                            extra_container_number: upperVal,
                                                                        }));
                                                                    }
                                                                    openExtraContainerDropdown();
                                                                }}
                                                                className={`form-control font-monospace pe-4 ${
                                                                    isDuplicateExtraContainer || errors.extra_container_number ? 'is-invalid' : ''
                                                                }`}
                                                                placeholder="Ketik no. kontainer ke-2..."
                                                                required
                                                            />
                                                            {form.extra_container_number && (
                                                                <button
                                                                    type="button"
                                                                    onClick={() => {
                                                                        setExtraTonaseError('');
                                                                        setForm((prev) => ({
                                                                            ...prev,
                                                                            extra_container_id: '',
                                                                            extra_container_number: '',
                                                                            extra_size: '',
                                                                            extra_container_grade_id: '',
                                                                            extra_container_ownership_id: '',
                                                                            extra_container_category_id: '',
                                                                            extra_status: '',
                                                                            extra_tonase: '',
                                                                            extra_seal: '',
                                                                        }));
                                                                        openExtraContainerDropdown();
                                                                    }}
                                                                    className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                                    aria-label="Hapus pilihan kontainer ke-2"
                                                                >
                                                                    <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                                </button>
                                                            )}
                                                        </div>

                                                        {extraDropdownOpen && (
                                                            <div
                                                                style={{ maxHeight: `${extraDropPos.maxHeight}px` }}
                                                                className={`position-absolute start-0 end-0 ${
                                                                    extraDropPos.openUp ? 'bottom-100 mb-1' : 'top-100 mt-1'
                                                                } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                            >
                                                                {filteredExtraContainers.length === 0 ? (
                                                                    <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                        Kontainer tidak ditemukan / sudah dipilih sebagai kontainer ke-1.
                                                                    </div>
                                                                ) : (
                                                                    filteredExtraContainers.map((c) => (
                                                                        <button
                                                                            key={c.container_id}
                                                                            type="button"
                                                                            onMouseDown={(e) => {
                                                                                e.preventDefault();
                                                                                setExtraTonaseError('');
                                                                                setForm((prev) => applyMatchedExtraContainer(prev, c));
                                                                                setExtraDropdownOpen(false);
                                                                            }}
                                                                            className={`w-100 text-start px-3 py-2 fs-xs d-flex align-items-center justify-content-between gap-2 bg-transparent border-0 cursor-pointer ${
                                                                                String(form.extra_container_id) === String(c.container_id)
                                                                                    ? 'surface-soft-indigo'
                                                                                    : ''
                                                                            }`}
                                                                        >
                                                                            <div>
                                                                                <span className="fw-bold text-body font-monospace fs-sm">
                                                                                    {c.container_number}
                                                                                </span>
                                                                                <span className="ms-2 text-body-secondary">
                                                                                    {c.size} • {c.customer}
                                                                                </span>
                                                                            </div>
                                                                            <span className="fs-2xs fw-semibold px-2 py-1 rounded-2 bg-body-tertiary text-body-secondary">
                                                                                {c.status}
                                                                            </span>
                                                                        </button>
                                                                    ))
                                                                )}
                                                            </div>
                                                        )}

                                                        {(isDuplicateExtraContainer || errors.extra_container_number) ? (
                                                            <div className="invalid-feedback d-block fs-2xs">
                                                                {isDuplicateExtraContainer
                                                                    ? 'No. Kontainer ke-2 tidak boleh sama dengan No. Kontainer ke-1.'
                                                                    : errors.extra_container_number}
                                                            </div>
                                                        ) : selectedExtraContainer ? (
                                                            <div className="mt-1 d-inline-flex align-items-center gap-1 fs-2xs text-success fw-medium">
                                                                <i className="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                                <span>
                                                                    Terpilih: {selectedExtraContainer.size} • {selectedExtraContainer.customer}
                                                                </span>
                                                            </div>
                                                        ) : null}
                                                    </div>

                                                    <div className="col-12 col-sm-6 col-lg-4">
                                                        <label className="form-label fs-xs fw-semibold">
                                                            Container Size <span className="text-danger">*</span>
                                                        </label>
                                                        <select
                                                            value={form.extra_size}
                                                            disabled
                                                            className={`form-select bg-body-secondary text-body-secondary ${errors.extra_size ? 'is-invalid' : ''}`}
                                                            required
                                                        >
                                                            <option value="">-- Pilih Size --</option>
                                                            {containerSizes.length > 0 ? (
                                                                containerSizes.map((sz) => (
                                                                    <option key={sz.container_size_id || sz.code} value={sz.code}>
                                                                        {sz.code} - {sz.name}
                                                                    </option>
                                                                ))
                                                            ) : (
                                                                <>
                                                                    <option value="20_GP">20_GP - 20ft General Purpose</option>
                                                                    <option value="40_GP">40_GP - 40ft General Purpose</option>
                                                                    <option value="40_HC">40_HC - 40ft High Cube</option>
                                                                </>
                                                            )}
                                                        </select>
                                                        {errors.extra_size && <div className="invalid-feedback d-block fs-2xs">{errors.extra_size}</div>}
                                                    </div>

                                                    <div className="col-12 col-sm-6 col-lg-4">
                                                        <label className="form-label fs-xs fw-semibold">
                                                            Container Grade <span className="text-danger">*</span>
                                                        </label>
                                                        <select
                                                            value={form.extra_container_grade_id}
                                                            disabled
                                                            className={`form-select bg-body-secondary text-body-secondary ${errors.extra_container_grade_id ? 'is-invalid' : ''}`}
                                                            required
                                                        >
                                                            <option value="">-- Pilih Grade --</option>
                                                            {containerGrades.map((g) => (
                                                                <option key={g.container_grade_id} value={String(g.container_grade_id)}>
                                                                    {g.container_grade_name || g.name}
                                                                </option>
                                                            ))}
                                                        </select>
                                                        {errors.extra_container_grade_id && (
                                                            <div className="invalid-feedback d-block fs-2xs">{errors.extra_container_grade_id}</div>
                                                        )}
                                                    </div>

                                                    <div className="col-12 col-sm-6 col-lg-4">
                                                        <label className="form-label fs-xs fw-semibold">
                                                            Container Ownership <span className="text-danger">*</span>
                                                        </label>
                                                        <select
                                                            value={form.extra_container_ownership_id}
                                                            disabled
                                                            className={`form-select bg-body-secondary text-body-secondary ${isExtraDeliveryOwnershipBlocked || errors.extra_container_ownership_id ? 'is-invalid' : ''}`}
                                                            required
                                                        >
                                                            <option value="">-- Pilih Ownership --</option>
                                                            {containerOwnerships.map((o) => (
                                                                <option key={o.container_ownership_id} value={String(o.container_ownership_id)}>
                                                                    {o.ownership_name}
                                                                    {o.ownership_name_2 ? ` (${o.ownership_name_2})` : ''}
                                                                </option>
                                                            ))}
                                                        </select>
                                                        {isExtraDeliveryOwnershipBlocked ? (
                                                            <div className="invalid-feedback d-block fs-2xs">
                                                                Ownership ini tidak boleh di-release melalui Delivery (Out). Gunakan Relokasi (Out).
                                                            </div>
                                                        ) : errors.extra_container_ownership_id ? (
                                                            <div className="invalid-feedback d-block fs-2xs">{errors.extra_container_ownership_id}</div>
                                                        ) : null}
                                                    </div>

                                                    <div className="col-12 col-sm-6 col-lg-4">
                                                        <label className="form-label fs-xs fw-semibold">
                                                            Container Categories {containerCategories.length > 0 && <span className="text-danger">*</span>}
                                                        </label>
                                                        <select
                                                            value={form.extra_container_category_id}
                                                            disabled
                                                            className={`form-select bg-body-secondary text-body-secondary ${isExtraDeliveryCategoryOnlyBlocked || errors.extra_container_category_id ? 'is-invalid' : ''}`}
                                                            required={containerCategories.length > 0}
                                                        >
                                                            <option value="">-- Pilih Kategori --</option>
                                                            {containerCategories.map((cat) => (
                                                                <option key={cat.container_category_id} value={String(cat.container_category_id)}>
                                                                    {cat.container_category_name || cat.container_category_code}
                                                                </option>
                                                            ))}
                                                        </select>
                                                        {isExtraDeliveryCategoryOnlyBlocked ? (
                                                            <div className="invalid-feedback d-block fs-2xs">
                                                                Kategori ini tidak boleh di-release melalui Delivery (Out). Gunakan Relokasi (Out).
                                                            </div>
                                                        ) : errors.extra_container_category_id ? (
                                                            <div className="invalid-feedback d-block fs-2xs">{errors.extra_container_category_id}</div>
                                                        ) : null}
                                                    </div>

                                                    <div className="col-12 col-sm-6 col-lg-4">
                                                        <label className="form-label fs-xs fw-semibold">
                                                            Container Status <span className="text-danger">*</span>
                                                        </label>
                                                        <select
                                                            value={form.extra_status}
                                                            onChange={(e) => handleExtraChange('extra_status', e.target.value)}
                                                            className={`form-select ${errors.extra_status ? 'is-invalid' : ''}`}
                                                            required
                                                        >
                                                            <option value="">-- Pilih Status --</option>
                                                            <option value="Empty">Empty</option>
                                                            <option value="Full">Full</option>
                                                        </select>
                                                        {errors.extra_status && (
                                                            <div className="invalid-feedback d-block fs-2xs">{errors.extra_status}</div>
                                                        )}
                                                    </div>

                                                    <div className={form.extra_status === 'Full' ? 'col-12 col-md-6' : 'col-12'}>
                                                        <label className="form-label fs-xs fw-semibold">
                                                            Tonase (Ton) <span className="text-danger">*</span>
                                                        </label>
                                                        <input
                                                            type="text"
                                                            inputMode="decimal"
                                                            value={form.extra_tonase}
                                                            readOnly={form.extra_status !== 'Full'}
                                                            required={form.extra_status === 'Full'}
                                                            onChange={(e) => handleExtraChange('extra_tonase', e.target.value)}
                                                            onBlur={handleExtraTonaseBlur}
                                                            className={`form-control font-monospace ${
                                                                form.extra_status !== 'Full' ? 'bg-body-secondary text-body-secondary' : ''
                                                            } ${extraTonaseError || errors.extra_tonase ? 'is-invalid' : ''}`}
                                                            placeholder={
                                                                form.extra_status === 'Full'
                                                                    ? 'Contoh: 24.50'
                                                                    : form.extra_status === 'Empty'
                                                                        ? 'Otomatis mengikuti Container Size'
                                                                        : 'Pilih Container Status terlebih dahulu'
                                                            }
                                                        />
                                                        {extraTonaseError || errors.extra_tonase ? (
                                                            <div className="invalid-feedback d-block fs-2xs">
                                                                {extraTonaseError || errors.extra_tonase}
                                                            </div>
                                                        ) : (
                                                            <div className="fs-2xs text-body-secondary mt-1">
                                                                {form.extra_status === 'Full'
                                                                    ? 'Status Full: isi angka desimal 2 angka di belakang koma (contoh: 24.50).'
                                                                    : form.extra_status === 'Empty'
                                                                        ? 'Status Empty: tonase otomatis dari Container Size.'
                                                                        : 'Pilih status Empty atau Full untuk menentukan tonase.'}
                                                            </div>
                                                        )}
                                                    </div>

                                                    {form.extra_status === 'Full' && (
                                                        <div className="col-12 col-md-6">
                                                            <label htmlFor="lolo-extra-seal" className="form-label fs-xs fw-semibold">
                                                                Nomor Seal
                                                            </label>
                                                            <input
                                                                id="lolo-extra-seal"
                                                                type="text"
                                                                value={form.extra_seal}
                                                                onChange={(e) => handleExtraChange('extra_seal', e.target.value.toUpperCase())}
                                                                className={`form-control font-monospace ${errors.extra_seal ? 'is-invalid' : ''}`}
                                                                placeholder="Nomor Seal Kontainer ke-2"
                                                            />
                                                            {errors.extra_seal && (
                                                                <div className="invalid-feedback d-block fs-2xs">{errors.extra_seal}</div>
                                                            )}
                                                        </div>
                                                    )}
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                )}

                                {isRoShown && (
                                    <div className="col-12 col-md-4">
                                        <label className="form-label fs-xs fw-semibold">
                                            No. RO <span className="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            value={form.ro_number}
                                            onChange={(e) => handleChange('ro_number', e.target.value)}
                                            className="form-control font-monospace"
                                            placeholder="Nomor Release Order"
                                            required
                                        />
                                    </div>
                                )}

                                {isDoShown && (
                                    <div className={doColClass}>
                                        <label className="form-label fs-xs fw-semibold">
                                            No. DO <span className="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            value={form.do_number}
                                            onChange={(e) => handleChange('do_number', e.target.value)}
                                            className="form-control font-monospace"
                                            placeholder="Nomor Delivery Order"
                                            required
                                        />
                                    </div>
                                )}

                                {isKomoditiShown && (
                                    <div className="col-12 col-md-4 position-relative" ref={komoditiDropdownRef}>
                                        <label htmlFor="lolo-komoditi" className="form-label fs-xs fw-semibold">
                                            Komoditi <span className="text-danger">*</span>
                                        </label>
                                        <div className="position-relative">
                                            <input
                                                id="lolo-komoditi"
                                                type="text"
                                                autoComplete="off"
                                                value={form.komoditi}
                                                onFocus={openKomoditiDropdown}
                                                onBlur={handleKomoditiBlur}
                                                onChange={(e) => {
                                                    const val = e.target.value;
                                                    const matched = commodities.find((item) => getCommodityName(item).toLowerCase() === val.trim().toLowerCase());
                                                    setForm((prev) => ({
                                                        ...prev,
                                                        komoditi: val,
                                                        commodity_id: matched ? getCommodityId(matched) : '',
                                                    }));
                                                    openKomoditiDropdown();
                                                }}
                                                className="form-control pe-4"
                                                placeholder="Ketik atau pilih komoditi..."
                                                required={isKomoditiShown}
                                            />
                                            {form.komoditi && (
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setForm((prev) => ({ ...prev, komoditi: '', commodity_id: '' }));
                                                        openKomoditiDropdown();
                                                    }}
                                                    className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                    aria-label="Hapus komoditi"
                                                >
                                                    <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                </button>
                                            )}
                                        </div>

                                        {komoditiDropdownOpen && (
                                            <div
                                                style={{ maxHeight: `${komoditiDropPos.maxHeight}px` }}
                                                className={`position-absolute start-0 end-0 ${komoditiDropPos.openUp ? 'bottom-100 mb-1' : 'top-100 mt-1'
                                                    } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                            >
                                                {filteredCommodities.length === 0 ? (
                                                    <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                        Komoditi tidak ditemukan di database.
                                                    </div>
                                                ) : (
                                                    filteredCommodities.map((item, idx) => {
                                                        const itemName = getCommodityName(item);
                                                        return (
                                                            <button
                                                                key={getCommodityId(item) || idx}
                                                                type="button"
                                                                onMouseDown={(e) => {
                                                                    e.preventDefault();
                                                                    handleSelectKomoditi(item);
                                                                }}
                                                                className={`w-100 text-start px-3 py-2 fs-xs bg-transparent border-0 cursor-pointer ${String(form.komoditi).toLowerCase() === itemName.toLowerCase()
                                                                    ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                    : 'text-body'
                                                                    }`}
                                                            >
                                                                {itemName}
                                                            </button>
                                                        );
                                                    })
                                                )}
                                            </div>
                                        )}
                                    </div>
                                )}

                                {!isRelokasi && (
                                    <div
                                        className={`${vesselColClass} position-relative`}
                                        ref={vesselDropdownRef}
                                    >
                                        <label htmlFor="lolo-vessel" className="form-label fs-xs fw-semibold">
                                            Vessel / Kapal
                                        </label>
                                        <div className="position-relative">
                                            <input
                                                id="lolo-vessel"
                                                type="text"
                                                autoComplete="off"
                                                value={form.vessel}
                                                onFocus={openVesselDropdown}
                                                onBlur={handleVesselBlur}
                                                onChange={(e) => {
                                                    handleChange('vessel', e.target.value);
                                                    openVesselDropdown();
                                                }}
                                                className="form-control pe-4"
                                                placeholder="Ketik atau pilih nama kapal..."
                                            />
                                            {form.vessel && (
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        handleChange('vessel', '');
                                                        openVesselDropdown();
                                                    }}
                                                    className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                    aria-label="Hapus vessel"
                                                >
                                                    <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                </button>
                                            )}
                                        </div>

                                        {vesselDropdownOpen && (
                                            <div
                                                style={{ maxHeight: `${vesselDropPos.maxHeight}px` }}
                                                className={`position-absolute start-0 end-0 ${vesselDropPos.openUp ? 'bottom-100 mb-1' : 'top-100 mt-1'
                                                    } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                            >
                                                {filteredVessels.length === 0 ? (
                                                    <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                        Vessel tidak ditemukan di riwayat LOLO.
                                                    </div>
                                                ) : (
                                                    filteredVessels.map((item, idx) => (
                                                        <button
                                                            key={idx}
                                                            type="button"
                                                            onMouseDown={(e) => {
                                                                e.preventDefault();
                                                                handleSelectVessel(item);
                                                            }}
                                                            className={`w-100 text-start px-3 py-2 fs-xs bg-transparent border-0 cursor-pointer ${String(form.vessel).toLowerCase() === String(item).toLowerCase()
                                                                ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                : 'text-body'
                                                                }`}
                                                        >
                                                            {item}
                                                        </button>
                                                    ))
                                                )}
                                            </div>
                                        )}
                                    </div>
                                )}

                                {isPolPodShown && (
                                    <>
                                        <div className="col-12 col-md-4">
                                            <label htmlFor="lolo-pol" className="form-label fs-xs fw-semibold">
                                                POL <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                id="lolo-pol"
                                                type="text"
                                                value={form.pol}
                                                onChange={(e) => handleChange('pol', e.target.value.toUpperCase())}
                                                className="form-control font-monospace"
                                                placeholder="Port of Loading (Contoh: IDSUB)"
                                                required
                                            />
                                        </div>

                                        <div className="col-12 col-md-4">
                                            <label htmlFor="lolo-pod" className="form-label fs-xs fw-semibold">
                                                POD <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                id="lolo-pod"
                                                type="text"
                                                value={form.pod}
                                                onChange={(e) => handleChange('pod', e.target.value.toUpperCase())}
                                                className="form-control font-monospace"
                                                placeholder="Port of Discharge (Contoh: IDJKT)"
                                                required
                                            />
                                        </div>
                                    </>
                                )}

                                <div
                                    className={`${nopolColClass} position-relative`}
                                    ref={nopolDropdownRef}
                                >
                                    <label htmlFor="lolo-nopol" className="form-label fs-xs fw-semibold">
                                        Nomor Polisi Truk
                                    </label>
                                    <div className="position-relative">
                                        <input
                                            id="lolo-nopol"
                                            type="text"
                                            autoComplete="off"
                                            value={form.nomor_polisi}
                                            onFocus={openNopolDropdown}
                                            onBlur={handleNopolBlur}
                                            onChange={(e) => {
                                                handleChange('nomor_polisi', e.target.value.toUpperCase());
                                                openNopolDropdown();
                                            }}
                                            className="form-control font-monospace pe-4"
                                            placeholder="Contoh: L 1234 AB"
                                        />
                                        {form.nomor_polisi && (
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    handleChange('nomor_polisi', '');
                                                    openNopolDropdown();
                                                }}
                                                className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                aria-label="Hapus nomor polisi"
                                            >
                                                <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                            </button>
                                        )}
                                    </div>

                                    {nopolDropdownOpen && (
                                        <div
                                            style={{ maxHeight: `${nopolDropPos.maxHeight}px` }}
                                            className={`position-absolute start-0 end-0 ${nopolDropPos.openUp ? 'bottom-100 mb-1' : 'top-100 mt-1'
                                                } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                        >
                                            {filteredNopols.length === 0 ? (
                                                <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                    Nomor polisi tidak ditemukan di riwayat LOLO.
                                                </div>
                                            ) : (
                                                filteredNopols.map((item, idx) => (
                                                    <button
                                                        key={idx}
                                                        type="button"
                                                        onMouseDown={(e) => {
                                                            e.preventDefault();
                                                            handleSelectNopol(item);
                                                        }}
                                                        className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(form.nomor_polisi).toUpperCase() === String(item).toUpperCase()
                                                            ? 'surface-soft-indigo fw-semibold text-indigo'
                                                            : 'text-body'
                                                            }`}
                                                    >
                                                        {item}
                                                    </button>
                                                ))
                                            )}
                                        </div>
                                    )}
                                </div>

                                <div className={tallyColClass}>
                                    <label htmlFor="lolo-tally" className="form-label fs-xs fw-semibold">
                                        Tally / Field <span className="text-danger">*</span>
                                    </label>
                                    <select
                                        id="lolo-tally"
                                        value={form.tally}
                                        onChange={(e) => handleChange('tally', e.target.value)}
                                        className="form-select"
                                        required
                                    >
                                        <option value="">-- Pilih Tally / Field --</option>
                                        <option value="Sefian">Sefian</option>
                                        <option value="Rudy">Rudy</option>
                                        <option value="Ebnu">Ebnu</option>
                                    </select>
                                </div>

                                {isRelokasi && (
                                    <>
                                        <div className="col-12 col-md-6">
                                            <label htmlFor="lolo-tujuan-kepada" className="form-label fs-xs fw-semibold">
                                                Tujuan Kepada <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                id="lolo-tujuan-kepada"
                                                type="text"
                                                value={form.tujuan_kepada}
                                                onChange={(e) => handleChange('tujuan_kepada', e.target.value)}
                                                className="form-control"
                                                placeholder="Nama tujuan / penerima..."
                                                required
                                            />
                                        </div>

                                        <div className="col-12 col-md-6">
                                            <label htmlFor="lolo-tujuan-kota" className="form-label fs-xs fw-semibold">
                                                Tujuan Kota <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                id="lolo-tujuan-kota"
                                                type="text"
                                                value={form.tujuan_kota}
                                                onChange={(e) => handleChange('tujuan_kota', e.target.value.toUpperCase())}
                                                className="form-control"
                                                placeholder="Kota tujuan (Contoh: SURABAYA)"
                                                required
                                            />
                                        </div>
                                    </>
                                )}

                                {isShipperShown && (
                                    <div className="col-12 col-md-6">
                                        <label htmlFor="lolo-shipper" className="form-label fs-xs fw-semibold">
                                            Shipper / EMKL
                                        </label>
                                        <input
                                            id="lolo-shipper"
                                            type="text"
                                            value={form.shipper}
                                            onChange={(e) => handleChange('shipper', e.target.value)}
                                            className="form-control"
                                            placeholder="Nama Shipper / EMKL..."
                                        />
                                    </div>
                                )}

                                <div className="col-12">
                                    <label htmlFor="lolo-keterangan" className="form-label fs-xs fw-semibold">
                                        Keterangan
                                    </label>
                                    <textarea
                                        id="lolo-keterangan"
                                        rows={3}
                                        value={form.keterangan}
                                        onChange={(e) => handleChange('keterangan', e.target.value)}
                                        className="form-control"
                                        placeholder="Catatan tambahan (opsional)..."
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <div className="px-3 px-md-4 py-3 border-top border-secondary-subtle bg-body-tertiary d-flex flex-wrap align-items-center justify-content-end gap-2 rounded-bottom-4">
                            {!isEdit && (
                                <button
                                    type="button"
                                    onClick={handleReset}
                                    className="btn bg-body border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                                >
                                    <i className="fa-solid fa-rotate-left me-1" aria-hidden="true"></i>
                                    Reset Form
                                </button>
                            )}
                            <button
                                type="submit"
                                disabled={!isFormComplete || submitting}
                                title={
                                    isFormComplete
                                        ? 'Simpan data LOLO'
                                        : 'Lengkapi seluruh kolom yang tampil terlebih dahulu'
                                }
                                className={`btn btn-primary rounded-3 px-4 py-2 fs-xs fw-semibold shadow-sm ${!isFormComplete || submitting ? 'opacity-50' : ''
                                    }`}
                                style={{ cursor: isFormComplete && !submitting ? 'pointer' : 'not-allowed' }}
                            >
                                <i className={`fa-solid ${submitting ? 'fa-spinner fa-spin' : 'fa-floppy-disk'} me-1`} aria-hidden="true"></i>
                                {submitting ? 'Menyimpan...' : 'Simpan'}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
