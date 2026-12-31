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

const getDefaultRoYear = (tanggalStr) => {
    const m = String(tanggalStr || '').trim().match(/^(\d{4})-/);
    if (m) return m[1].slice(-2);
    return String(new Date().getFullYear()).slice(-2);
};

const parseRoParts = (rawRo, fallbackYear) => {
    const yearFallback = fallbackYear || getDefaultRoYear('');
    const cleaned = String(rawRo || '').trim();
    if (!cleaned || cleaned === '-') {
        return { prefix: 'RO', seq: '', suffix: 'SPPSBY/', year: yearFallback };
    }
    if (/^\d+$/.test(cleaned)) {
        return { prefix: 'RO', seq: cleaned, suffix: 'SPPSBY/', year: yearFallback };
    }
    const m = cleaned.match(/^([A-Za-z]+)\s*(\d+)\s*([A-Za-z]+\/?)\s*(\d{2,4})?$/i);
    if (m) {
        const prefix = (m[1] || 'RO').toUpperCase();
        const seq = m[2] || '';
        let suffix = m[3] ? m[3].toUpperCase() : 'SPPSBY/';
        const year = m[4] ? m[4].slice(-2) : yearFallback;
        if (!suffix.endsWith('/')) {
            suffix += '/';
        }
        return { prefix, seq, suffix, year };
    }
    return { prefix: 'RO', seq: cleaned.toUpperCase(), suffix: 'SPPSBY/', year: yearFallback };
};

const composeRoNumber = ({ prefix = 'RO', seq = '', suffix = 'SPPSBY/', year = '' }, fallbackYear = '') => {
    const cleanSeq = String(seq || '').trim().toUpperCase();
    if (!cleanSeq) return '';
    const cleanPrefix = String(prefix || '').trim().toUpperCase() || 'RO';
    const cleanSuffix = String(suffix || '').trim().toUpperCase() || 'SPPSBY/';
    const cleanYear = String(year || '').replace(/\D/g, '').slice(-2) || String(fallbackYear || getDefaultRoYear('')).slice(-2);
    return `${cleanPrefix}${cleanSeq}${cleanSuffix}${cleanYear}`;
};

const parseDoParts = (rawDo) => {
    const cleaned = String(rawDo || '').trim();
    if (!cleaned || cleaned === '-' || cleaned === ':') {
        return { prefix: 'DO-', code: '', seq: '' };
    }
    const mFull = cleaned.match(/^(D[O0]-?)\s*([A-Za-z]+)\s*(\d+)$/i);
    if (mFull) {
        return {
            prefix: 'DO-',
            code: (mFull[2] || '').toUpperCase(),
            seq: mFull[3] || '',
        };
    }
    const mCodeSeq = cleaned.match(/^([A-Za-z]+)\s*(\d+)$/);
    if (mCodeSeq) {
        return {
            prefix: 'DO-',
            code: (mCodeSeq[1] || '').toUpperCase(),
            seq: mCodeSeq[2] || '',
        };
    }
    if (/^\d+$/.test(cleaned)) {
        return { prefix: 'DO-', code: '', seq: cleaned };
    }
    if (/^[A-Za-z]+$/.test(cleaned)) {
        return { prefix: 'DO-', code: cleaned.toUpperCase(), seq: '' };
    }
    return { prefix: 'DO-', code: cleaned.toUpperCase(), seq: '' };
};

const composeDoNumber = ({ prefix = 'DO-', code = '', seq = '' }) => {
    const cleanSeq = String(seq || '').replace(/\D/g, '');
    if (!cleanSeq) return '';
    const cleanPrefix = String(prefix || '').trim().toUpperCase() || 'DO-';
    const cleanCode = String(code || '').replace(/[^A-Za-z]/g, '').toUpperCase();
    return `${cleanPrefix}${cleanCode}${cleanSeq}`;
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
    roNumbers = [],
    shippers = [],
    pols = [],
    pods = [],
    seals = [],
    doCodes = [],
    doNumbers = [],
    tallyUsers = [],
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
            tally: (() => {
                const rawTally = normDash(editRecord.tally);
                if (!rawTally) return '';
                const matched = (Array.isArray(tallyUsers) ? tallyUsers : []).find(
                    (u) => String(u?.name || '').trim().toLowerCase() === rawTally.toLowerCase()
                );
                return matched ? String(matched.name).trim() : rawTally;
            })(),
            shipper: normDash(editRecord.shipper),
            tujuan_kepada: normDash(editRecord.tujuan_kepada) || normDash(editRecord.shipper),
            tujuan_kota: normDash(editRecord.tujuan_kota),
            keterangan: editRecord.keterangan || '',
        };
    };
    const buildInitialRoParts = () => {
        const initTanggal = editRecord?.lolo_id
            ? ((!editRecord.tanggal || editRecord.tanggal === '-' ? '' : String(editRecord.tanggal)) || getNowDateTimeDefaults().tanggal_shift)
            : getNowDateTimeDefaults().tanggal_shift;
        const rawRo = editRecord?.lolo_id
            ? (!editRecord.ro_number || editRecord.ro_number === '-' ? '' : String(editRecord.ro_number))
            : '';
        return parseRoParts(rawRo, getDefaultRoYear(initTanggal));
    };
    const buildInitialDoParts = () => {
        const rawDo = editRecord?.lolo_id
            ? (!editRecord.do_number || editRecord.do_number === '-' || editRecord.do_number === ':' ? '' : String(editRecord.do_number))
            : '';
        return parseDoParts(rawDo);
    };
    const normListVal = (v) => {
        const s = String(v || '').trim();
        return (!s || s === '-' || s === ':') ? '' : s;
    };
    const mergeUniqueStr = (base = [], extras = [], upper = false) => {
        const seen = new Set();
        const out = [];
        for (const raw of [...(Array.isArray(base) ? base : []), ...extras]) {
            const clean = normListVal(raw);
            if (!clean) continue;
            const finalVal = upper ? clean.toUpperCase() : clean;
            const key = finalVal.toLowerCase();
            if (!seen.has(key)) {
                seen.add(key);
                out.push(finalVal);
            }
        }
        return out;
    };
    const [localVessels, setLocalVessels] = useState(() =>
        mergeUniqueStr(vessels, editRecord?.lolo_id ? [editRecord.vessel] : [])
    );
    const [localNopols, setLocalNopols] = useState(() =>
        mergeUniqueStr(nopols, editRecord?.lolo_id ? [editRecord.nomor_polisi] : [], true)
    );
    const [localRoNumbers, setLocalRoNumbers] = useState(() => {
        const initRo = editRecord?.lolo_id ? parseRoParts(editRecord.ro_number, '').seq : '';
        return mergeUniqueStr(roNumbers, [initRo]);
    });
    const [localShippers, setLocalShippers] = useState(() =>
        mergeUniqueStr(shippers, editRecord?.lolo_id ? [editRecord.shipper] : [])
    );
    const [localPols, setLocalPols] = useState(() =>
        mergeUniqueStr(pols, editRecord?.lolo_id ? [editRecord.pol] : [], true)
    );
    const [localPods, setLocalPods] = useState(() =>
        mergeUniqueStr(pods, editRecord?.lolo_id ? [editRecord.pod] : [], true)
    );
    const [localSeals, setLocalSeals] = useState(() => {
        const list = Array.isArray(editRecord?.containers_list) ? editRecord.containers_list : [];
        const extras = editRecord?.lolo_id
            ? [editRecord.seal, list[0]?.seal, list[1]?.seal]
            : [];
        return mergeUniqueStr(seals, extras, true);
    });
    const [localDoCodes, setLocalDoCodes] = useState(() => {
        const initDo = editRecord?.lolo_id ? parseDoParts(editRecord.do_number).code : '';
        return mergeUniqueStr(doCodes, [initDo], true);
    });
    const [localDoNumbers, setLocalDoNumbers] = useState(() => {
        const initDo = editRecord?.lolo_id ? parseDoParts(editRecord.do_number).seq : '';
        return mergeUniqueStr(doNumbers, [initDo]);
    });
    const [form, setForm] = useState(buildInitialState);
    const [roParts, setRoParts] = useState(buildInitialRoParts);
    const [doParts, setDoParts] = useState(buildInitialDoParts);
    const [showSecondContainer, setShowSecondContainer] = useState(() => {
        const list = Array.isArray(editRecord?.containers_list) ? editRecord.containers_list : [];
        return list.length >= 2;
    });
    const [submitting, setSubmitting] = useState(false);
    const [tonaseError, setTonaseError] = useState('');
    const [extraTonaseError, setExtraTonaseError] = useState('');
    const [dropdownOpen, setDropdownOpen] = useState(false);
    const [extraDropdownOpen, setExtraDropdownOpen] = useState(false);

    const tallyOptions = useMemo(() => {
        const list = (Array.isArray(tallyUsers) ? tallyUsers : [])
            .map((u) => ({
                key: `tally-${u.user_id ?? u.name}`,
                name: String(u?.name || '').trim(),
            }))
            .filter((u) => u.name !== '');
        const curr = String(form.tally || '').trim();
        if (curr !== '' && !list.some((u) => u.name.toLowerCase() === curr.toLowerCase())) {
            list.push({ key: `tally-fallback-${curr}`, name: curr });
        }
        return list;
    }, [tallyUsers, form.tally]);
    const [komoditiDropdownOpen, setKomoditiDropdownOpen] = useState(false);
    const [vesselDropdownOpen, setVesselDropdownOpen] = useState(false);
    const [nopolDropdownOpen, setNopolDropdownOpen] = useState(false);
    const [roDropdownOpen, setRoDropdownOpen] = useState(false);
    const [shipperDropdownOpen, setShipperDropdownOpen] = useState(false);
    const [polDropdownOpen, setPolDropdownOpen] = useState(false);
    const [podDropdownOpen, setPodDropdownOpen] = useState(false);
    const [doActiveDropdown, setDoActiveDropdown] = useState(null);
    const [sealDropdownOpen, setSealDropdownOpen] = useState(false);
    const [extraSealDropdownOpen, setExtraSealDropdownOpen] = useState(false);
    const searchContainersUrl = '/super/transaction/lolo/containers/search';
    const [containerPool, setContainerPool] = useState(() => (Array.isArray(containers) ? containers : []));
    const [searchingContainers, setSearchingContainers] = useState(false);
    const [searchingExtraContainers, setSearchingExtraContainers] = useState(false);
    const [primaryMismatch, setPrimaryMismatch] = useState(null);
    const [extraMismatch, setExtraMismatch] = useState(null);

    const mergeContainersIntoPool = (incoming = []) => {
        if (!Array.isArray(incoming) || incoming.length === 0) return;
        setContainerPool((prev) => {
            const byId = new Map();
            let changed = false;
            for (const item of prev) {
                if (item && item.container_id !== undefined && item.container_id !== null) {
                    byId.set(String(item.container_id), item);
                }
            }
            for (const item of incoming) {
                if (!item || item.container_id === undefined || item.container_id === null) continue;
                const key = String(item.container_id);
                const existing = byId.get(key);
                if (!existing || existing.cy !== item.cy || existing.status !== item.status) {
                    byId.set(key, item);
                    changed = true;
                }
            }
            return changed ? Array.from(byId.values()) : prev;
        });
    };

    useEffect(() => {
        mergeContainersIntoPool(containers);
    }, [containers]);
    const [containerDropPos, setContainerDropPos] = useState({ openUp: false, maxHeight: 210 });
    const [extraDropPos, setExtraDropPos] = useState({ openUp: false, maxHeight: 210 });
    const [komoditiDropPos, setKomoditiDropPos] = useState({ openUp: false, maxHeight: 105 });
    const [vesselDropPos, setVesselDropPos] = useState({ openUp: false, maxHeight: 105 });
    const [nopolDropPos, setNopolDropPos] = useState({ openUp: false, maxHeight: 105 });
    const [roDropPos, setRoDropPos] = useState({ openUp: false, maxHeight: 150 });
    const [shipperDropPos, setShipperDropPos] = useState({ openUp: false, maxHeight: 150 });
    const [polDropPos, setPolDropPos] = useState({ openUp: false, maxHeight: 150 });
    const [podDropPos, setPodDropPos] = useState({ openUp: false, maxHeight: 150 });
    const [doDropPos, setDoDropPos] = useState({ openUp: false, maxHeight: 150 });
    const [sealDropPos, setSealDropPos] = useState({ openUp: false, maxHeight: 150 });
    const [extraSealDropPos, setExtraSealDropPos] = useState({ openUp: false, maxHeight: 150 });
    const dropdownRef = useRef(null);
    const extraDropdownRef = useRef(null);
    const komoditiDropdownRef = useRef(null);
    const vesselDropdownRef = useRef(null);
    const nopolDropdownRef = useRef(null);
    const roDropdownRef = useRef(null);
    const shipperDropdownRef = useRef(null);
    const polDropdownRef = useRef(null);
    const podDropdownRef = useRef(null);
    const doDropdownRef = useRef(null);
    const sealDropdownRef = useRef(null);
    const extraSealDropdownRef = useRef(null);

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

    const openRoDropdown = () => {
        setRoDropPos(computeDropdownPos(roDropdownRef.current, 150));
        setRoDropdownOpen(true);
    };

    const openShipperDropdown = () => {
        setShipperDropPos(computeDropdownPos(shipperDropdownRef.current, 150));
        setShipperDropdownOpen(true);
    };

    const openPolDropdown = () => {
        setPolDropPos(computeDropdownPos(polDropdownRef.current, 150));
        setPolDropdownOpen(true);
    };

    const openPodDropdown = () => {
        setPodDropPos(computeDropdownPos(podDropdownRef.current, 150));
        setPodDropdownOpen(true);
    };

    const openDoDropdown = (mode) => {
        setDoDropPos(computeDropdownPos(doDropdownRef.current, 150));
        setDoActiveDropdown(mode);
    };

    const openSealDropdown = () => {
        setSealDropPos(computeDropdownPos(sealDropdownRef.current, 150));
        setSealDropdownOpen(true);
    };

    const openExtraSealDropdown = () => {
        setExtraSealDropPos(computeDropdownPos(extraSealDropdownRef.current, 150));
        setExtraSealDropdownOpen(true);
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

    const normalizeContainerCode = (val) => String(val || '').replace(/[^A-Za-z0-9]/g, '').toUpperCase();

    const isContainerInStock = (c) => {
        if (!c) return false;
        const cy = String(c.cy || '').trim().toLowerCase();
        if (cy) return cy === 'active';
        return String(c.status || '').trim().toLowerCase() !== 'depot out';
    };

    const editOriginalContainerIds = useMemo(() => {
        const set = new Set();
        if (!isEdit || !editRecord) return set;
        if (editRecord.container_id) set.add(String(editRecord.container_id));
        const list = Array.isArray(editRecord.containers_list) ? editRecord.containers_list : [];
        for (const item of list) {
            if (item?.container_id) set.add(String(item.container_id));
        }
        return set;
    }, [isEdit, editRecord]);

    const editOriginalContainerCodes = useMemo(() => {
        const set = new Set();
        if (!isEdit || !editRecord) return set;
        const mainCode = normalizeContainerCode(editRecord.container_number);
        if (mainCode) set.add(mainCode);
        const list = Array.isArray(editRecord.containers_list) ? editRecord.containers_list : [];
        for (const item of list) {
            const code = normalizeContainerCode(item?.container_number);
            if (code) set.add(code);
        }
        return set;
    }, [isEdit, editRecord]);

    const isContainerEligibleForMovement = (c, movementType) => {
        if (!c) return false;
        if (isEdit) {
            if (c.container_id && editOriginalContainerIds.has(String(c.container_id))) return true;
            const code = normalizeContainerCode(c.container_number);
            if (code && editOriginalContainerCodes.has(code)) return true;
        }
        const inStock = isContainerInStock(c);
        return movementType === 'receiving' ? !inStock : inStock;
    };

    const eligibleContainers = useMemo(
        () => containerPool.filter((c) => isContainerEligibleForMovement(c, form.movement_type)),
        [containerPool, form.movement_type, isEdit, editOriginalContainerIds, editOriginalContainerCodes]
    );

    const getContainerNotFoundMessage = (rawNumber, mismatchHint = null) => {
        const norm = normalizeContainerCode(rawNumber);
        if (norm) {
            const matched = containerPool.find((c) => normalizeContainerCode(c.container_number) === norm);
            if (matched) {
                const inStock = isContainerInStock(matched);
                if (form.movement_type === 'receiving' && inStock) {
                    return 'No. Kontainer masih berstatus IN (di dalam stok depo). Untuk Receiving, pilih kontainer yang sudah OUT.';
                }
                if (form.movement_type !== 'receiving' && !inStock) {
                    return 'No. Kontainer berstatus OUT (tidak ada di stok depo). Untuk Delivery / Relokasi, pilih kontainer yang sudah IN / masuk stok.';
                }
            } else if (mismatchHint === 'in_stock' && form.movement_type === 'receiving') {
                return 'No. Kontainer masih berstatus IN (di dalam stok depo). Untuk Receiving, pilih kontainer yang sudah OUT.';
            } else if (mismatchHint === 'out_of_stock' && form.movement_type !== 'receiving') {
                return 'No. Kontainer berstatus OUT (tidak ada di stok depo). Untuk Delivery / Relokasi, pilih kontainer yang sudah IN / masuk stok.';
            }
        }
        return form.movement_type === 'receiving'
            ? 'No. Kontainer tidak ditemukan di daftar kontainer OUT. Pilih dari daftar yang tersedia.'
            : 'No. Kontainer tidak ditemukan di daftar stok kontainer (IN). Pilih dari daftar yang tersedia.';
    };

    useEffect(() => {
        const q = String(form.container_number || '').trim();
        if (!dropdownOpen && q === '') {
            setPrimaryMismatch(null);
            return undefined;
        }
        const controller = new AbortController();
        const timer = setTimeout(async () => {
            setSearchingContainers(true);
            try {
                const params = new URLSearchParams({
                    movement_type: form.movement_type || 'receiving',
                    q,
                });
                if (editOriginalContainerIds.size > 0) {
                    params.set('include_ids', Array.from(editOriginalContainerIds).join(','));
                }
                const res = await fetch(`${searchContainersUrl}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!res.ok) return;
                const json = await res.json();
                const rows = Array.isArray(json?.data) ? json.data : [];
                if (rows.length > 0) {
                    mergeContainersIntoPool(rows);
                }
                setPrimaryMismatch(json?.opposite_match || null);
                if (q && !form.container_id) {
                    const qNorm = normalizeContainerCode(q);
                    const exact = rows.find((c) => normalizeContainerCode(c.container_number) === qNorm);
                    if (exact && isContainerEligibleForMovement(exact, form.movement_type)) {
                        setForm((prev) => {
                            if (normalizeContainerCode(prev.container_number) !== qNorm || prev.container_id) {
                                return prev;
                            }
                            return applyMatchedContainer(prev, exact);
                        });
                    }
                }
            } catch (e) {
                if (e?.name !== 'AbortError') {
                    setPrimaryMismatch(null);
                }
            } finally {
                if (!controller.signal.aborted) {
                    setSearchingContainers(false);
                }
            }
        }, q ? 180 : 0);

        return () => {
            clearTimeout(timer);
            controller.abort();
        };
    }, [dropdownOpen, form.container_number, form.movement_type, form.container_id, editOriginalContainerIds]);

    useEffect(() => {
        if (!canMultiContainer || !showSecondContainer) {
            setExtraMismatch(null);
            return undefined;
        }
        const q = String(form.extra_container_number || '').trim();
        if (!extraDropdownOpen && q === '') {
            setExtraMismatch(null);
            return undefined;
        }
        const controller = new AbortController();
        const timer = setTimeout(async () => {
            setSearchingExtraContainers(true);
            try {
                const params = new URLSearchParams({
                    movement_type: form.movement_type || 'receiving',
                    q,
                    max_size_below_40: '1',
                });
                if (form.container_id) {
                    params.set('exclude_id', String(form.container_id));
                }
                if (editOriginalContainerIds.size > 0) {
                    params.set('include_ids', Array.from(editOriginalContainerIds).join(','));
                }
                const res = await fetch(`${searchContainersUrl}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!res.ok) return;
                const json = await res.json();
                const rows = Array.isArray(json?.data) ? json.data : [];
                if (rows.length > 0) {
                    mergeContainersIntoPool(rows);
                }
                setExtraMismatch(json?.opposite_match || null);
                if (q && !form.extra_container_id) {
                    const qNorm = normalizeContainerCode(q);
                    const exact = rows.find((c) => normalizeContainerCode(c.container_number) === qNorm);
                    if (exact && isContainerEligibleForMovement(exact, form.movement_type)) {
                        setForm((prev) => {
                            if (normalizeContainerCode(prev.extra_container_number) !== qNorm || prev.extra_container_id) {
                                return prev;
                            }
                            return applyMatchedExtraContainer(prev, exact);
                        });
                    }
                }
            } catch (e) {
                if (e?.name !== 'AbortError') {
                    setExtraMismatch(null);
                }
            } finally {
                if (!controller.signal.aborted) {
                    setSearchingExtraContainers(false);
                }
            }
        }, q ? 180 : 0);

        return () => {
            clearTimeout(timer);
            controller.abort();
        };
    }, [canMultiContainer, showSecondContainer, extraDropdownOpen, form.extra_container_number, form.extra_container_id, form.container_id, form.movement_type, editOriginalContainerIds]);

    const handleChange = (field, value) => {
        if (field === 'tonase') {
            const sanitized = sanitizeTonaseInput(value);
            setTonaseError('');
            setForm((prev) => ({ ...prev, tonase: sanitized }));
            return;
        }
        const defaultYear = getDefaultRoYear(form.tanggal_shift);
        if (field === 'movement_type' && (value === 'relokasi' || value === 'receiving')) {
            if (value === 'relokasi') {
                setVesselDropdownOpen(false);
            }
            setDoActiveDropdown(null);
            setDoParts({ prefix: 'DO-', code: '', seq: '' });
            setRoDropdownOpen(false);
            setShipperDropdownOpen(false);
            setPolDropdownOpen(false);
            setPodDropdownOpen(false);
            setRoParts({ prefix: 'RO', seq: '', suffix: 'SPPSBY/', year: defaultYear });
        } else if (field === 'tanggal_shift') {
            setRoParts((rp) => (rp.seq ? rp : { ...rp, year: getDefaultRoYear(value) }));
        } else if (field === 'status' && value !== 'Empty') {
            setRoDropdownOpen(false);
            setPolDropdownOpen(false);
            setPodDropdownOpen(false);
            setRoParts({ prefix: 'RO', seq: '', suffix: 'SPPSBY/', year: defaultYear });
            if (value !== 'Full') {
                setDoActiveDropdown(null);
                setDoParts({ prefix: 'DO-', code: '', seq: '' });
                setSealDropdownOpen(false);
            }
        } else if (field === 'status' && value === 'Empty') {
            setDoActiveDropdown(null);
            setDoParts({ prefix: 'DO-', code: '', seq: '' });
            setSealDropdownOpen(false);
        }
        setForm((prev) => {
            const next = { ...prev, [field]: value };
            if (field === 'movement_type') {
                setPrimaryMismatch(null);
                setExtraMismatch(null);
                if (String(prev.container_number || '').trim() !== '' || prev.container_id) {
                    const prevPrimary = containerPool.find(
                        (c) =>
                            (prev.container_id && String(c.container_id) === String(prev.container_id)) ||
                            (prev.container_number &&
                                normalizeContainerCode(c.container_number) === normalizeContainerCode(prev.container_number))
                    );
                    if (!prevPrimary || !isContainerEligibleForMovement(prevPrimary, value)) {
                        next.container_id = '';
                        next.container_number = '';
                        next.size = '';
                        next.status = '';
                        next.container_grade_id = '';
                        next.container_ownership_id = '';
                        next.container_category_id = '';
                        next.tonase = '';
                        next.seal = '';
                        setTonaseError('');
                    }
                }
                if (String(prev.extra_container_number || '').trim() !== '' || prev.extra_container_id) {
                    const prevExtra = containerPool.find(
                        (c) =>
                            (prev.extra_container_id && String(c.container_id) === String(prev.extra_container_id)) ||
                            (prev.extra_container_number &&
                                normalizeContainerCode(c.container_number) === normalizeContainerCode(prev.extra_container_number))
                    );
                    if (!prevExtra || !isContainerEligibleForMovement(prevExtra, value)) {
                        next.extra_container_id = '';
                        next.extra_container_number = '';
                        next.extra_size = '';
                        next.extra_status = '';
                        next.extra_container_grade_id = '';
                        next.extra_container_ownership_id = '';
                        next.extra_container_category_id = '';
                        next.extra_tonase = '';
                        next.extra_seal = '';
                        setExtraTonaseError('');
                    }
                }
            }
            if (field === 'movement_type' && value === 'relokasi') {
                next.vessel = '';
                next.ro_number = '';
                next.do_number = '';
                next.commodity_id = '';
                next.komoditi = '';
                next.pol = '';
                next.pod = '';
            } else if (field === 'movement_type' && value === 'receiving') {
                next.ro_number = '';
                next.do_number = '';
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
        if (!dropdownOpen) return [];
        const q = (form.container_number || '').trim().toLowerCase();
        if (!q) return eligibleContainers.slice(0, 50);
        return eligibleContainers
            .filter(
                (c) =>
                    (c.container_number || '').toLowerCase().includes(q) ||
                    (c.customer || '').toLowerCase().includes(q)
            )
            .slice(0, 50);
    }, [dropdownOpen, eligibleContainers, form.container_number]);

    const selectedContainer = useMemo(
        () => eligibleContainers.find((c) => String(c.container_id) === String(form.container_id)) || null,
        [eligibleContainers, form.container_id]
    );

    const filteredExtraContainers = useMemo(() => {
        if (!showSecondContainer || !extraDropdownOpen) return [];
        const q = (form.extra_container_number || '').trim().toLowerCase();
        const primaryNorm = normalizeContainerCode(form.container_number);
        const primaryId = String(form.container_id || '');
        return eligibleContainers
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
    }, [showSecondContainer, extraDropdownOpen, eligibleContainers, containerSizes, form.extra_container_number, form.container_number, form.container_id]);

    const selectedExtraContainer = useMemo(
        () => eligibleContainers.find((c) => String(c.container_id) === String(form.extra_container_id)) || null,
        [eligibleContainers, form.extra_container_id]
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
        if (field === 'extra_status' && value !== 'Full') {
            setExtraSealDropdownOpen(false);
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
        setExtraSealDropdownOpen(false);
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
        const exact = eligibleContainers.find((c) => (c.container_number || '').trim().toUpperCase() === q);
        if (exact) {
            setTonaseError('');
            setForm((prev) => applyMatchedContainer(prev, exact));
        }
    };

    useEffect(() => {
        const q = (form.container_number || '').trim().toUpperCase();
        if (!q) return;
        const exact = eligibleContainers.find((c) => (c.container_number || '').trim().toUpperCase() === q);
        if (!exact) return;
        const needsId = !form.container_id;
        const needsGrade = !String(form.container_grade_id || '').trim() && Boolean(exact.container_grade_id);
        const needsOwn = !String(form.container_ownership_id || '').trim() && Boolean(exact.container_ownership_id);
        const needsCat = !String(form.container_category_id || '').trim() && Boolean(exact.container_category_id);
        if (needsId || needsGrade || needsOwn || needsCat) {
            setForm((prev) => applyMatchedContainer(prev, exact));
        }
    }, [form.container_number, form.container_id, form.container_grade_id, form.container_ownership_id, form.container_category_id, eligibleContainers]);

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
        const exact = eligibleContainers.find((c) => (c.container_number || '').trim().toUpperCase() === q);
        if (!exact) return;
        const needsId = !form.extra_container_id;
        const needsGrade = !String(form.extra_container_grade_id || '').trim() && Boolean(exact.container_grade_id);
        const needsOwn = !String(form.extra_container_ownership_id || '').trim() && Boolean(exact.container_ownership_id);
        const needsCat = !String(form.extra_container_category_id || '').trim() && Boolean(exact.container_category_id);
        if (needsId || needsGrade || needsOwn || needsCat) {
            setForm((prev) => applyMatchedExtraContainer(prev, exact));
        }
    }, [canMultiContainer, showSecondContainer, form.extra_container_number, form.extra_container_id, form.extra_container_grade_id, form.extra_container_ownership_id, form.extra_container_category_id, eligibleContainers]);

    const getCommodityName = (item) => (typeof item === 'object' && item !== null ? String(item.name || '') : String(item || ''));
    const getCommodityId = (item) => (typeof item === 'object' && item !== null && item.commodity_id ? String(item.commodity_id) : '');

    const filteredCommodities = useMemo(() => {
        if (!komoditiDropdownOpen) return [];
        const q = (form.komoditi || '').trim().toLowerCase();
        if (!q) return commodities.slice(0, 50);
        return commodities.filter((item) => getCommodityName(item).toLowerCase().includes(q)).slice(0, 50);
    }, [komoditiDropdownOpen, commodities, form.komoditi]);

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
        if (!vesselDropdownOpen) return [];
        const q = (form.vessel || '').trim().toLowerCase();
        if (!q) return localVessels.slice(0, 50);
        return localVessels.filter((item) => String(item).toLowerCase().includes(q)).slice(0, 50);
    }, [vesselDropdownOpen, localVessels, form.vessel]);

    const handleSelectVessel = (item) => {
        setForm((prev) => ({ ...prev, vessel: item }));
        setVesselDropdownOpen(false);
    };

    const handleCreateNewVessel = (rawVal) => {
        const clean = String(rawVal || '').trim();
        if (!clean) return;
        const existing = localVessels.find((item) => String(item).toLowerCase() === clean.toLowerCase());
        if (existing) {
            handleSelectVessel(existing);
            return;
        }
        setLocalVessels((prev) => [clean, ...prev]);
        setForm((prev) => ({ ...prev, vessel: clean }));
        setVesselDropdownOpen(false);
    };

    const handleVesselBlur = () => {
        const q = (form.vessel || '').trim().toLowerCase();
        if (!q) return;
        const exact = localVessels.find((item) => String(item).toLowerCase() === q);
        if (exact) {
            setForm((prev) => ({ ...prev, vessel: exact }));
        }
    };

    const filteredNopols = useMemo(() => {
        if (!nopolDropdownOpen) return [];
        const q = (form.nomor_polisi || '').trim().toUpperCase();
        const qCompact = q.replace(/\s+/g, '');
        if (!q) return localNopols.slice(0, 50);
        return localNopols
            .filter((item) => {
                const up = String(item).toUpperCase();
                return up.includes(q) || up.replace(/\s+/g, '').includes(qCompact);
            })
            .slice(0, 50);
    }, [nopolDropdownOpen, localNopols, form.nomor_polisi]);

    const handleSelectNopol = (item) => {
        setForm((prev) => ({ ...prev, nomor_polisi: item }));
        setNopolDropdownOpen(false);
    };

    const handleCreateNewNopol = (rawVal) => {
        const clean = String(rawVal || '').trim().toUpperCase();
        if (!clean) return;
        const compact = clean.replace(/\s+/g, '');
        const existing = localNopols.find((item) => String(item).toUpperCase().replace(/\s+/g, '') === compact);
        if (existing) {
            handleSelectNopol(existing);
            return;
        }
        setLocalNopols((prev) => [clean, ...prev]);
        setForm((prev) => ({ ...prev, nomor_polisi: clean }));
        setNopolDropdownOpen(false);
    };

    const handleNopolBlur = () => {
        const qCompact = (form.nomor_polisi || '').trim().toUpperCase().replace(/\s+/g, '');
        if (!qCompact) return;
        const exact = localNopols.find(
            (item) => String(item).toUpperCase().replace(/\s+/g, '') === qCompact
        );
        if (exact) {
            setForm((prev) => ({ ...prev, nomor_polisi: exact }));
        }
    };

    const handleRoPartChange = (part, rawVal) => {
        const defaultYear = getDefaultRoYear(form.tanggal_shift);
        if (part === 'seq') {
            const trimmed = String(rawVal || '').trim();
            if (/^([A-Za-z]+)\s*(\d+)\s*([A-Za-z]+\/?)\s*(\d{2,4})?$/i.test(trimmed)) {
                const parsed = parseRoParts(trimmed, roParts.year || defaultYear);
                setRoParts(parsed);
                handleChange('ro_number', composeRoNumber(parsed, defaultYear));
                return;
            }
        }
        const nextParts = { ...roParts };
        if (part !== 'prefix' && !nextParts.prefix) {
            nextParts.prefix = 'RO';
        }
        if (part !== 'suffix' && !nextParts.suffix) {
            nextParts.suffix = 'SPPSBY/';
        }
        if (part !== 'year' && !nextParts.year) {
            nextParts.year = defaultYear;
        }
        if (part === 'prefix') {
            nextParts.prefix = String(rawVal || '').replace(/\s+/g, '').toUpperCase();
        } else if (part === 'seq') {
            nextParts.seq = String(rawVal || '').replace(/\D/g, '');
        } else if (part === 'suffix') {
            nextParts.suffix = String(rawVal || '').replace(/\s+/g, '').toUpperCase();
        } else if (part === 'year') {
            nextParts.year = String(rawVal || '').replace(/\D/g, '').slice(-2);
        }
        setRoParts(nextParts);
        handleChange('ro_number', composeRoNumber(nextParts, defaultYear));
    };

    const handleRoYearBlur = () => {
        const defaultYear = getDefaultRoYear(form.tanggal_shift);
        if (!String(roParts.year || '').trim()) {
            const nextParts = { ...roParts, year: defaultYear };
            setRoParts(nextParts);
            const composed = composeRoNumber(nextParts, defaultYear);
            if (composed !== form.ro_number) {
                handleChange('ro_number', composed);
            }
        }
        handleRoBlur();
    };

    const filteredRoNumbers = useMemo(() => {
        if (!roDropdownOpen) return [];
        const seqQ = String(roParts.seq || '').replace(/\D/g, '');
        if (!seqQ) return localRoNumbers.slice(0, 50);
        const starts = [];
        const contains = [];
        for (const item of localRoNumbers) {
            const raw = String(item);
            if (raw.startsWith(seqQ)) {
                starts.push(raw);
            } else if (raw.includes(seqQ)) {
                contains.push(raw);
            }
            if (starts.length >= 50) break;
        }
        return starts.concat(contains).slice(0, 50);
    }, [roDropdownOpen, localRoNumbers, roParts.seq]);

    const handleSelectRo = (item) => {
        const defaultYear = getDefaultRoYear(form.tanggal_shift);
        const cleanDigits = String(item || '').replace(/\D/g, '');
        const nextParts = {
            prefix: roParts.prefix || 'RO',
            seq: cleanDigits,
            suffix: roParts.suffix || 'SPPSBY/',
            year: roParts.year || defaultYear,
        };
        setRoParts(nextParts);
        setForm((prev) => ({ ...prev, ro_number: composeRoNumber(nextParts, defaultYear) }));
        setRoDropdownOpen(false);
    };

    const handleCreateNewRo = (rawVal) => {
        const cleanDigits = String(rawVal || '').replace(/\D/g, '');
        if (!cleanDigits) return;
        if (!localRoNumbers.includes(cleanDigits)) {
            setLocalRoNumbers((prev) => [cleanDigits, ...prev]);
        }
        handleSelectRo(cleanDigits);
    };

    const handleRoBlur = () => {
        const seqQ = String(roParts.seq || '').replace(/\D/g, '');
        if (!seqQ) return;
        const defaultYear = getDefaultRoYear(form.tanggal_shift);
        const exact = localRoNumbers.find((item) => String(item) === seqQ);
        const nextParts = {
            prefix: roParts.prefix || 'RO',
            seq: exact ? String(exact) : seqQ,
            suffix: roParts.suffix || 'SPPSBY/',
            year: roParts.year || defaultYear,
        };
        setRoParts(nextParts);
        const composed = composeRoNumber(nextParts, defaultYear);
        if (composed !== form.ro_number) {
            setForm((prev) => ({ ...prev, ro_number: composed }));
        }
    };

    const filteredShippers = useMemo(() => {
        if (!shipperDropdownOpen) return [];
        const q = (form.shipper || '').trim().toLowerCase();
        if (!q) return localShippers.slice(0, 50);
        return localShippers.filter((item) => String(item).toLowerCase().includes(q)).slice(0, 50);
    }, [shipperDropdownOpen, localShippers, form.shipper]);

    const handleSelectShipper = (item) => {
        setForm((prev) => ({ ...prev, shipper: item }));
        setShipperDropdownOpen(false);
    };

    const handleCreateNewShipper = (rawVal) => {
        const clean = String(rawVal || '').trim();
        if (!clean) return;
        const existing = localShippers.find((item) => String(item).toLowerCase() === clean.toLowerCase());
        if (existing) {
            handleSelectShipper(existing);
            return;
        }
        setLocalShippers((prev) => [clean, ...prev]);
        setForm((prev) => ({ ...prev, shipper: clean }));
        setShipperDropdownOpen(false);
    };

    const handleShipperBlur = () => {
        const q = (form.shipper || '').trim().toLowerCase();
        if (!q) return;
        const exact = localShippers.find((item) => String(item).toLowerCase() === q);
        if (exact) {
            setForm((prev) => ({ ...prev, shipper: exact }));
        }
    };

    const filteredPols = useMemo(() => {
        if (!polDropdownOpen) return [];
        const q = (form.pol || '').trim().toLowerCase();
        if (!q) return localPols.slice(0, 50);
        const starts = [];
        const contains = [];
        for (const item of localPols) {
            const raw = String(item);
            const low = raw.toLowerCase();
            if (low.startsWith(q)) {
                starts.push(raw);
            } else if (low.includes(q)) {
                contains.push(raw);
            }
            if (starts.length >= 50) break;
        }
        return starts.concat(contains).slice(0, 50);
    }, [polDropdownOpen, localPols, form.pol]);

    const handleSelectPol = (item) => {
        setForm((prev) => ({ ...prev, pol: String(item).toUpperCase() }));
        setPolDropdownOpen(false);
    };

    const handleCreateNewPol = (rawVal) => {
        const clean = String(rawVal || '').trim().toUpperCase();
        if (!clean) return;
        const existing = localPols.find((item) => String(item).toLowerCase() === clean.toLowerCase());
        if (existing) {
            handleSelectPol(existing);
            return;
        }
        setLocalPols((prev) => [clean, ...prev]);
        setForm((prev) => ({ ...prev, pol: clean }));
        setPolDropdownOpen(false);
    };

    const handlePolBlur = () => {
        const q = (form.pol || '').trim().toLowerCase();
        if (!q) return;
        const exact = localPols.find((item) => String(item).toLowerCase() === q);
        if (exact) {
            setForm((prev) => ({ ...prev, pol: String(exact).toUpperCase() }));
        }
    };

    const filteredPods = useMemo(() => {
        if (!podDropdownOpen) return [];
        const q = (form.pod || '').trim().toLowerCase();
        if (!q) return localPods.slice(0, 50);
        const starts = [];
        const contains = [];
        for (const item of localPods) {
            const raw = String(item);
            const low = raw.toLowerCase();
            if (low.startsWith(q)) {
                starts.push(raw);
            } else if (low.includes(q)) {
                contains.push(raw);
            }
            if (starts.length >= 50) break;
        }
        return starts.concat(contains).slice(0, 50);
    }, [podDropdownOpen, localPods, form.pod]);

    const handleSelectPod = (item) => {
        setForm((prev) => ({ ...prev, pod: String(item).toUpperCase() }));
        setPodDropdownOpen(false);
    };

    const handleCreateNewPod = (rawVal) => {
        const clean = String(rawVal || '').trim().toUpperCase();
        if (!clean) return;
        const existing = localPods.find((item) => String(item).toLowerCase() === clean.toLowerCase());
        if (existing) {
            handleSelectPod(existing);
            return;
        }
        setLocalPods((prev) => [clean, ...prev]);
        setForm((prev) => ({ ...prev, pod: clean }));
        setPodDropdownOpen(false);
    };

    const handlePodBlur = () => {
        const q = (form.pod || '').trim().toLowerCase();
        if (!q) return;
        const exact = localPods.find((item) => String(item).toLowerCase() === q);
        if (exact) {
            setForm((prev) => ({ ...prev, pod: String(exact).toUpperCase() }));
        }
    };

    const handleDoPartChange = (part, rawVal) => {
        const trimmed = String(rawVal || '').trim();
        if (part === 'code' || part === 'seq') {
            if (/^(D[O0]-?)\s*([A-Za-z]+)\s*(\d+)$/i.test(trimmed)) {
                const parsed = parseDoParts(trimmed);
                setDoParts(parsed);
                handleChange('do_number', composeDoNumber(parsed));
                return;
            }
        }
        const nextParts = { ...doParts };
        if (part !== 'prefix' && !nextParts.prefix) {
            nextParts.prefix = 'DO-';
        }
        if (part === 'prefix') {
            nextParts.prefix = String(rawVal || '').replace(/\s+/g, '').toUpperCase();
        } else if (part === 'code') {
            nextParts.code = String(rawVal || '').replace(/[^A-Za-z]/g, '').toUpperCase();
        } else if (part === 'seq') {
            nextParts.seq = String(rawVal || '').replace(/\D/g, '');
        }
        setDoParts(nextParts);
        handleChange('do_number', composeDoNumber(nextParts));
    };

    const filteredDoCodes = useMemo(() => {
        if (doActiveDropdown !== 'code') return [];
        const q = String(doParts.code || '').trim().toUpperCase();
        if (!q) return localDoCodes.slice(0, 50);
        const starts = [];
        const contains = [];
        for (const item of localDoCodes) {
            const raw = String(item).toUpperCase();
            if (raw.startsWith(q)) {
                starts.push(raw);
            } else if (raw.includes(q)) {
                contains.push(raw);
            }
            if (starts.length >= 50) break;
        }
        return starts.concat(contains).slice(0, 50);
    }, [doActiveDropdown, localDoCodes, doParts.code]);

    const filteredDoNumbers = useMemo(() => {
        if (doActiveDropdown !== 'seq') return [];
        const seqQ = String(doParts.seq || '').replace(/\D/g, '');
        if (!seqQ) return localDoNumbers.slice(0, 50);
        const starts = [];
        const contains = [];
        for (const item of localDoNumbers) {
            const raw = String(item);
            if (raw.startsWith(seqQ)) {
                starts.push(raw);
            } else if (raw.includes(seqQ)) {
                contains.push(raw);
            }
            if (starts.length >= 50) break;
        }
        return starts.concat(contains).slice(0, 50);
    }, [doActiveDropdown, localDoNumbers, doParts.seq]);

    const handleSelectDoCode = (item) => {
        const nextParts = {
            prefix: doParts.prefix || 'DO-',
            code: String(item || '').replace(/[^A-Za-z]/g, '').toUpperCase(),
            seq: doParts.seq || '',
        };
        setDoParts(nextParts);
        setForm((prev) => ({ ...prev, do_number: composeDoNumber(nextParts) }));
        setDoActiveDropdown(null);
    };

    const handleCreateNewDoCode = (rawVal) => {
        const clean = String(rawVal || '').replace(/[^A-Za-z]/g, '').toUpperCase();
        if (!clean) return;
        if (!localDoCodes.some((item) => String(item).toUpperCase() === clean)) {
            setLocalDoCodes((prev) => [clean, ...prev]);
        }
        handleSelectDoCode(clean);
    };

    const handleSelectDoNumber = (item) => {
        const nextParts = {
            prefix: doParts.prefix || 'DO-',
            code: doParts.code || '',
            seq: String(item || '').replace(/\D/g, ''),
        };
        setDoParts(nextParts);
        setForm((prev) => ({ ...prev, do_number: composeDoNumber(nextParts) }));
        setDoActiveDropdown(null);
    };

    const handleCreateNewDoNumber = (rawVal) => {
        const cleanDigits = String(rawVal || '').replace(/\D/g, '');
        if (!cleanDigits) return;
        if (!localDoNumbers.includes(cleanDigits)) {
            setLocalDoNumbers((prev) => [cleanDigits, ...prev]);
        }
        handleSelectDoNumber(cleanDigits);
    };

    const handleDoCodeBlur = () => {
        const codeQ = String(doParts.code || '').trim().toUpperCase();
        const prefixVal = String(doParts.prefix || '').trim().toUpperCase() || 'DO-';
        if (!codeQ && prefixVal === doParts.prefix) return;
        const exact = codeQ ? localDoCodes.find((item) => String(item).toUpperCase() === codeQ) : null;
        const nextParts = {
            prefix: prefixVal,
            code: exact ? String(exact).toUpperCase() : codeQ,
            seq: doParts.seq || '',
        };
        setDoParts(nextParts);
        const composed = composeDoNumber(nextParts);
        if (composed !== form.do_number) {
            setForm((prev) => ({ ...prev, do_number: composed }));
        }
    };

    const handleDoSeqBlur = () => {
        const seqQ = String(doParts.seq || '').replace(/\D/g, '');
        if (!seqQ) return;
        const exact = localDoNumbers.find((item) => String(item) === seqQ);
        const nextParts = {
            prefix: String(doParts.prefix || '').trim().toUpperCase() || 'DO-',
            code: doParts.code || '',
            seq: exact ? String(exact) : seqQ,
        };
        setDoParts(nextParts);
        const composed = composeDoNumber(nextParts);
        if (composed !== form.do_number) {
            setForm((prev) => ({ ...prev, do_number: composed }));
        }
    };

    const filteredSeals = useMemo(() => {
        if (!sealDropdownOpen) return [];
        const q = (form.seal || '').trim().toUpperCase();
        if (!q) return localSeals.slice(0, 50);
        const starts = [];
        const contains = [];
        for (const item of localSeals) {
            const raw = String(item).toUpperCase();
            if (raw.startsWith(q)) {
                starts.push(raw);
            } else if (raw.includes(q)) {
                contains.push(raw);
            }
            if (starts.length >= 50) break;
        }
        return starts.concat(contains).slice(0, 50);
    }, [sealDropdownOpen, localSeals, form.seal]);

    const handleSelectSeal = (item) => {
        setForm((prev) => ({ ...prev, seal: String(item).toUpperCase() }));
        setSealDropdownOpen(false);
    };

    const handleCreateNewSeal = (rawVal) => {
        const clean = String(rawVal || '').trim().toUpperCase();
        if (!clean) return;
        if (!localSeals.some((item) => String(item).toUpperCase() === clean)) {
            setLocalSeals((prev) => [clean, ...prev]);
        }
        handleSelectSeal(clean);
    };

    const handleSealBlur = () => {
        const q = (form.seal || '').trim().toUpperCase();
        if (!q) return;
        const exact = localSeals.find((item) => String(item).toUpperCase() === q);
        if (exact) {
            setForm((prev) => ({ ...prev, seal: String(exact).toUpperCase() }));
        }
    };

    const filteredExtraSeals = useMemo(() => {
        if (!extraSealDropdownOpen) return [];
        const q = (form.extra_seal || '').trim().toUpperCase();
        if (!q) return localSeals.slice(0, 50);
        const starts = [];
        const contains = [];
        for (const item of localSeals) {
            const raw = String(item).toUpperCase();
            if (raw.startsWith(q)) {
                starts.push(raw);
            } else if (raw.includes(q)) {
                contains.push(raw);
            }
            if (starts.length >= 50) break;
        }
        return starts.concat(contains).slice(0, 50);
    }, [extraSealDropdownOpen, localSeals, form.extra_seal]);

    const handleSelectExtraSeal = (item) => {
        setForm((prev) => ({ ...prev, extra_seal: String(item).toUpperCase() }));
        setExtraSealDropdownOpen(false);
    };

    const handleCreateNewExtraSeal = (rawVal) => {
        const clean = String(rawVal || '').trim().toUpperCase();
        if (!clean) return;
        if (!localSeals.some((item) => String(item).toUpperCase() === clean)) {
            setLocalSeals((prev) => [clean, ...prev]);
        }
        handleSelectExtraSeal(clean);
    };

    const handleExtraSealBlur = () => {
        const q = (form.extra_seal || '').trim().toUpperCase();
        if (!q) return;
        const exact = localSeals.find((item) => String(item).toUpperCase() === q);
        if (exact) {
            setForm((prev) => ({ ...prev, extra_seal: String(exact).toUpperCase() }));
        }
    };

    const anyDropdownOpen = Boolean(
        dropdownOpen ||
        extraDropdownOpen ||
        komoditiDropdownOpen ||
        vesselDropdownOpen ||
        nopolDropdownOpen ||
        roDropdownOpen ||
        shipperDropdownOpen ||
        polDropdownOpen ||
        podDropdownOpen ||
        doActiveDropdown ||
        sealDropdownOpen ||
        extraSealDropdownOpen
    );

    useEffect(() => {
        if (!anyDropdownOpen) return undefined;

        const updateIfChanged = (setter, ref, limitHeight) => {
            const next = computeDropdownPos(ref.current, limitHeight);
            setter((prev) =>
                prev.openUp === next.openUp && prev.maxHeight === next.maxHeight ? prev : next
            );
        };

        const wrapperRefs = [
            dropdownRef,
            extraDropdownRef,
            komoditiDropdownRef,
            vesselDropdownRef,
            nopolDropdownRef,
            roDropdownRef,
            shipperDropdownRef,
            polDropdownRef,
            podDropdownRef,
            doDropdownRef,
            sealDropdownRef,
            extraSealDropdownRef,
        ];

        const handleClickOutside = (e) => {
            if (dropdownOpen && dropdownRef.current && !dropdownRef.current.contains(e.target)) {
                setDropdownOpen(false);
            }
            if (extraDropdownOpen && extraDropdownRef.current && !extraDropdownRef.current.contains(e.target)) {
                setExtraDropdownOpen(false);
            }
            if (komoditiDropdownOpen && komoditiDropdownRef.current && !komoditiDropdownRef.current.contains(e.target)) {
                setKomoditiDropdownOpen(false);
            }
            if (vesselDropdownOpen && vesselDropdownRef.current && !vesselDropdownRef.current.contains(e.target)) {
                setVesselDropdownOpen(false);
            }
            if (nopolDropdownOpen && nopolDropdownRef.current && !nopolDropdownRef.current.contains(e.target)) {
                setNopolDropdownOpen(false);
            }
            if (roDropdownOpen && roDropdownRef.current && !roDropdownRef.current.contains(e.target)) {
                setRoDropdownOpen(false);
            }
            if (shipperDropdownOpen && shipperDropdownRef.current && !shipperDropdownRef.current.contains(e.target)) {
                setShipperDropdownOpen(false);
            }
            if (polDropdownOpen && polDropdownRef.current && !polDropdownRef.current.contains(e.target)) {
                setPolDropdownOpen(false);
            }
            if (podDropdownOpen && podDropdownRef.current && !podDropdownRef.current.contains(e.target)) {
                setPodDropdownOpen(false);
            }
            if (doActiveDropdown && doDropdownRef.current && !doDropdownRef.current.contains(e.target)) {
                setDoActiveDropdown(null);
            }
            if (sealDropdownOpen && sealDropdownRef.current && !sealDropdownRef.current.contains(e.target)) {
                setSealDropdownOpen(false);
            }
            if (extraSealDropdownOpen && extraSealDropdownRef.current && !extraSealDropdownRef.current.contains(e.target)) {
                setExtraSealDropdownOpen(false);
            }
        };

        const runReposition = () => {
            if (dropdownOpen) updateIfChanged(setContainerDropPos, dropdownRef, 210);
            if (extraDropdownOpen) updateIfChanged(setExtraDropPos, extraDropdownRef, 210);
            if (komoditiDropdownOpen) updateIfChanged(setKomoditiDropPos, komoditiDropdownRef, 105);
            if (vesselDropdownOpen) updateIfChanged(setVesselDropPos, vesselDropdownRef, 105);
            if (nopolDropdownOpen) updateIfChanged(setNopolDropPos, nopolDropdownRef, 105);
            if (roDropdownOpen) updateIfChanged(setRoDropPos, roDropdownRef, 150);
            if (shipperDropdownOpen) updateIfChanged(setShipperDropPos, shipperDropdownRef, 150);
            if (polDropdownOpen) updateIfChanged(setPolDropPos, polDropdownRef, 150);
            if (podDropdownOpen) updateIfChanged(setPodDropPos, podDropdownRef, 150);
            if (doActiveDropdown) updateIfChanged(setDoDropPos, doDropdownRef, 150);
            if (sealDropdownOpen) updateIfChanged(setSealDropPos, sealDropdownRef, 150);
            if (extraSealDropdownOpen) updateIfChanged(setExtraSealDropPos, extraSealDropdownRef, 150);
        };

        let rafId = 0;
        const scheduleReposition = (e) => {
            if (e?.type === 'scroll' && e.target && e.target !== document && e.target !== window) {
                for (const ref of wrapperRefs) {
                    if (ref.current && ref.current.contains(e.target)) {
                        return;
                    }
                }
            }
            if (rafId) return;
            rafId = requestAnimationFrame(() => {
                rafId = 0;
                runReposition();
            });
        };

        rafId = requestAnimationFrame(() => {
            rafId = 0;
            runReposition();
        });
        document.addEventListener('mousedown', handleClickOutside);
        window.addEventListener('resize', scheduleReposition, { passive: true });
        window.addEventListener('scroll', scheduleReposition, { capture: true, passive: true });
        return () => {
            if (rafId) cancelAnimationFrame(rafId);
            document.removeEventListener('mousedown', handleClickOutside);
            window.removeEventListener('resize', scheduleReposition);
            window.removeEventListener('scroll', scheduleReposition, true);
        };
    }, [anyDropdownOpen, dropdownOpen, extraDropdownOpen, komoditiDropdownOpen, vesselDropdownOpen, nopolDropdownOpen, roDropdownOpen, shipperDropdownOpen, polDropdownOpen, podDropdownOpen, doActiveDropdown, sealDropdownOpen, extraSealDropdownOpen]);

    const isRelokasi = form.movement_type === 'relokasi';
    const isReceiving = form.movement_type === 'receiving';
    const isDelivery = form.movement_type === 'delivery';
    const directionLabel = isDelivery || isRelokasi ? 'Out' : 'In';
    const isSealShown = form.status === 'Full';
    const isRoShown = isDelivery && form.status === 'Empty';
    const isDoShown = isDelivery && form.status === 'Full';
    const isShipperShown = isDelivery;
    const isKomoditiShown = isRoShown && form.ro_number.trim() !== '';
    const isPolPodShown = isKomoditiShown;

    useEffect(() => {
        if (isRoShown && !String(roParts.seq || '').trim() && !String(roParts.year || '').trim()) {
            const defaultYear = getDefaultRoYear(form.tanggal_shift);
            setRoParts((prev) => ({
                prefix: prev.prefix || 'RO',
                seq: prev.seq || '',
                suffix: prev.suffix || 'SPPSBY/',
                year: defaultYear,
            }));
        }
    }, [isRoShown, roParts.seq, roParts.year, form.tanggal_shift]);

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

    const localSealsSet = useMemo(() => new Set(localSeals.map((item) => String(item).toUpperCase())), [localSeals]);
    const localRoNumbersSet = useMemo(() => new Set(localRoNumbers.map((item) => String(item))), [localRoNumbers]);
    const localDoCodesSet = useMemo(() => new Set(localDoCodes.map((item) => String(item).toUpperCase())), [localDoCodes]);
    const localDoNumbersSet = useMemo(() => new Set(localDoNumbers.map((item) => String(item))), [localDoNumbers]);
    const commoditiesSet = useMemo(() => new Set(commodities.map((item) => getCommodityName(item).trim().toLowerCase())), [commodities]);
    const localVesselsSet = useMemo(() => new Set(localVessels.map((item) => String(item).trim().toLowerCase())), [localVessels]);
    const localPolsSet = useMemo(() => new Set(localPols.map((item) => String(item).toUpperCase())), [localPols]);
    const localPodsSet = useMemo(() => new Set(localPods.map((item) => String(item).toUpperCase())), [localPods]);
    const localNopolsSet = useMemo(() => new Set(localNopols.map((item) => String(item).toUpperCase().replace(/\s+/g, ''))), [localNopols]);
    const localShippersSet = useMemo(() => new Set(localShippers.map((item) => String(item).trim().toLowerCase())), [localShippers]);

    const isContainerExact = Boolean(selectedContainer);
    const isExtraContainerExact = !canMultiContainer || !showSecondContainer || Boolean(selectedExtraContainer);
    const isSealValid = (() => {
        if (!isSealShown) return true;
        const q = String(form.seal || '').trim().toUpperCase();
        if (!q) return true;
        return localSealsSet.has(q);
    })();
    const isExtraSealValid = (() => {
        if (!canMultiContainer || !showSecondContainer || form.extra_status !== 'Full') return true;
        const q = String(form.extra_seal || '').trim().toUpperCase();
        if (!q) return true;
        return localSealsSet.has(q);
    })();
    const isRoValid = (() => {
        if (!isRoShown) return true;
        const seqQ = String(roParts.seq || '').replace(/\D/g, '');
        if (!seqQ) return false;
        return localRoNumbersSet.has(seqQ);
    })();
    const isDoCodeValid = (() => {
        if (!isDoShown) return true;
        const codeQ = String(doParts.code || '').trim().toUpperCase();
        if (!codeQ) return false;
        return localDoCodesSet.has(codeQ);
    })();
    const isDoSeqValid = (() => {
        if (!isDoShown) return true;
        const seqQ = String(doParts.seq || '').replace(/\D/g, '');
        if (!seqQ) return false;
        return localDoNumbersSet.has(seqQ);
    })();
    const isKomoditiValid = (() => {
        if (!isKomoditiShown) return true;
        const q = String(form.komoditi || '').trim().toLowerCase();
        if (!q) return false;
        return commoditiesSet.has(q);
    })();
    const isVesselValid = (() => {
        if (isRelokasi) return true;
        const q = String(form.vessel || '').trim().toLowerCase();
        if (!q) return true;
        return localVesselsSet.has(q);
    })();
    const isPolValid = (() => {
        if (!isPolPodShown) return true;
        const q = String(form.pol || '').trim().toUpperCase();
        if (!q) return false;
        return localPolsSet.has(q);
    })();
    const isPodValid = (() => {
        if (!isPolPodShown) return true;
        const q = String(form.pod || '').trim().toUpperCase();
        if (!q) return false;
        return localPodsSet.has(q);
    })();
    const isNopolValid = (() => {
        const qCompact = String(form.nomor_polisi || '').trim().toUpperCase().replace(/\s+/g, '');
        if (!qCompact) return true;
        return localNopolsSet.has(qCompact);
    })();
    const isShipperValid = (() => {
        if (!isShipperShown) return true;
        const q = String(form.shipper || '').trim().toLowerCase();
        if (!q) return true;
        return localShippersSet.has(q);
    })();

    const UNREGISTERED_MSG = "Belum ada di database. Pilih dari daftar atau klik 'Buat Data Baru'.";
    const CONTAINER_NOT_FOUND_MSG = 'No. Kontainer tidak ditemukan di database master. Pilih dari daftar kontainer yang tersedia.';
    const KOMODITI_NOT_FOUND_MSG = 'Komoditi tidak ditemukan di database master. Pilih dari daftar komoditi yang tersedia.';

    const renderCreateNewButton = (labelText, onCreate, isFooter = false) => (
        <button
            type="button"
            onMouseDown={(e) => {
                e.preventDefault();
                onCreate();
            }}
            className={`btn btn-sm surface-soft-indigo text-indigo border border-primary-subtle rounded-3 fs-xs fw-semibold d-inline-flex align-items-center justify-content-center gap-1 cursor-pointer ${isFooter ? 'w-100 rounded-0 border-0 border-top py-2' : 'mt-2'}`}
        >
            <i className="fa-solid fa-plus fs-2xs" aria-hidden="true"></i>
            <span>Buat Data Baru &ldquo;{labelText}&rdquo;</span>
        </button>
    );

    const isFormComplete =
        (form.movement_type === 'receiving' || form.movement_type === 'delivery' || form.movement_type === 'relokasi') &&
        Boolean(String(form.tanggal_shift || '').trim()) &&
        Boolean(String(form.shift || '').trim()) &&
        Boolean(String(form.jam_in_out || '').trim()) &&
        Boolean(String(form.container_number || '').trim()) &&
        isContainerExact &&
        Boolean(String(form.size || '').trim()) &&
        Boolean(String(form.container_grade_id || '').trim()) &&
        Boolean(String(form.container_ownership_id || '').trim()) &&
        (containerCategories.length === 0 || Boolean(String(form.container_category_id || '').trim())) &&
        (form.status === 'Empty' || form.status === 'Full') &&
        isTonaseValid &&
        isSealValid &&
        (!isRoShown || (Boolean(String(form.ro_number || '').trim()) && isRoValid)) &&
        (!isDoShown || (Boolean(String(form.do_number || '').trim()) && isDoCodeValid && isDoSeqValid)) &&
        (!isKomoditiShown || (Boolean(String(form.komoditi || '').trim()) && isKomoditiValid)) &&
        (!isPolPodShown || (Boolean(String(form.pol || '').trim()) && isPolValid && Boolean(String(form.pod || '').trim()) && isPodValid)) &&
        isVesselValid &&
        isNopolValid &&
        isShipperValid &&
        (!isRelokasi || (Boolean(String(form.tujuan_kepada || '').trim()) && Boolean(String(form.tujuan_kota || '').trim()))) &&
        Boolean(String(form.tally || '').trim()) &&
        !isDeliveryCategoryBlocked &&
        !isDuplicateExtraContainer &&
        isExtraContainerExact &&
        isExtraSealValid &&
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
            container_id: form.container_id || '',
            vessel: isRelokasi ? '' : form.vessel,
            ro_number: isRoShown ? form.ro_number : '',
            do_number: isDoShown ? form.do_number : '',
            komoditi: isKomoditiShown ? form.komoditi : '',
            commodity_id: isKomoditiShown ? form.commodity_id : '',
            pol: isPolPodShown ? form.pol : '',
            pod: isPolPodShown ? form.pod : '',
            shipper: isShipperShown ? form.shipper : '',
            seal: form.status === 'Full' ? form.seal.trim().toUpperCase() : '',
            extra_container_id: includeExtra ? (form.extra_container_id || '') : '',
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
                    const freshForm = createInitialForm(authUserId);
                    setForm(freshForm);
                    setRoParts({ prefix: 'RO', seq: '', suffix: 'SPPSBY/', year: getDefaultRoYear(freshForm.tanggal_shift) });
                    setDoParts({ prefix: 'DO-', code: '', seq: '' });
                    setShowSecondContainer(false);
                    setTonaseError('');
                    setDropdownOpen(false);
                    setExtraDropdownOpen(false);
                    setRoDropdownOpen(false);
                    setShipperDropdownOpen(false);
                    setPolDropdownOpen(false);
                    setPodDropdownOpen(false);
                    setDoActiveDropdown(null);
                    setSealDropdownOpen(false);
                    setExtraSealDropdownOpen(false);
                },
            }
        );
    };

    const handleReset = () => {
        const init = buildInitialState();
        setForm(init);
        setRoParts(buildInitialRoParts());
        setDoParts(buildInitialDoParts());
        setShowSecondContainer(Boolean(init.extra_container_number));
        setTonaseError('');
        setDropdownOpen(false);
        setExtraDropdownOpen(false);
        setKomoditiDropdownOpen(false);
        setVesselDropdownOpen(false);
        setNopolDropdownOpen(false);
        setRoDropdownOpen(false);
        setShipperDropdownOpen(false);
        setPolDropdownOpen(false);
        setPodDropdownOpen(false);
        setDoActiveDropdown(null);
        setSealDropdownOpen(false);
        setExtraSealDropdownOpen(false);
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

                                <div className="col-12 col-md-4">
                                    <label
                                        htmlFor="lolo-container-number"
                                        className="form-label fs-xs fw-semibold w-100 d-inline-flex align-items-center justify-content-between gap-2"
                                    >
                                        <span>
                                            No. Kontainer <span className="text-danger">*</span>
                                        </span>
                                        {selectedContainer && (
                                            <span className="d-inline-flex align-items-center gap-1 fs-2xs text-success fw-medium text-truncate">
                                                <i className="fa-solid fa-circle-check flex-shrink-0" aria-hidden="true"></i>
                                                <span className="text-truncate">
                                                    {selectedContainer.size} • {selectedContainer.customer}
                                                </span>
                                            </span>
                                        )}
                                    </label>
                                    <div className="position-relative" ref={dropdownRef}>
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
                                                const exact = eligibleContainers.find(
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
                                            className={`form-control font-monospace pe-4 ${form.container_number.trim() && !dropdownOpen && !isContainerExact ? 'is-invalid' : ''}`}
                                            style={{ backgroundImage: 'none' }}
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

                                        {dropdownOpen && (
                                            <div
                                                style={{ maxHeight: `${containerDropPos.maxHeight}px` }}
                                                className={`position-absolute start-0 end-0 ${containerDropPos.openUp ? 'bottom-100' : 'top-100'
                                                    } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                            >
                                                {searchingContainers && filteredContainers.length === 0 ? (
                                                    <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                        <i className="fa-solid fa-spinner fa-spin me-1" aria-hidden="true"></i>
                                                        Mencari kontainer...
                                                    </div>
                                                ) : filteredContainers.length === 0 ? (
                                                    <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                        {form.movement_type === 'receiving'
                                                            ? 'Kontainer berstatus OUT tidak ditemukan.'
                                                            : 'Kontainer yang sedang IN (masuk stok) tidak ditemukan.'}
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
                                    </div>
                                    {form.container_number.trim() && !dropdownOpen && !searchingContainers && !isContainerExact && (
                                        <div className="invalid-feedback d-block fs-2xs">{getContainerNotFoundMessage(form.container_number, primaryMismatch)}</div>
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
                                        <div className="position-relative" ref={sealDropdownRef}>
                                            <input
                                                id="lolo-seal"
                                                type="text"
                                                autoComplete="off"
                                                value={form.seal}
                                                onFocus={openSealDropdown}
                                                onBlur={handleSealBlur}
                                                onChange={(e) => {
                                                    handleChange('seal', e.target.value.toUpperCase());
                                                    openSealDropdown();
                                                }}
                                                className={`form-control font-monospace pe-4 ${form.seal.trim() && !sealDropdownOpen && !isSealValid ? 'is-invalid' : ''}`}
                                                style={{ backgroundImage: 'none' }}
                                                placeholder="Nomor Seal Kontainer"
                                            />
                                            {form.seal && (
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        handleChange('seal', '');
                                                        openSealDropdown();
                                                    }}
                                                    className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                    aria-label="Hapus nomor seal"
                                                >
                                                    <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                </button>
                                            )}

                                            {sealDropdownOpen && (
                                                <div
                                                    style={{ maxHeight: `${sealDropPos.maxHeight}px` }}
                                                    className={`position-absolute start-0 end-0 ${sealDropPos.openUp ? 'bottom-100' : 'top-100'
                                                        } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                >
                                                    {filteredSeals.length === 0 ? (
                                                        <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                            <div>Nomor seal tidak ditemukan di riwayat LOLO.</div>
                                                            {form.seal.trim() &&
                                                                renderCreateNewButton(form.seal.trim().toUpperCase(), () => handleCreateNewSeal(form.seal))}
                                                        </div>
                                                    ) : (
                                                        <>
                                                            {filteredSeals.map((item, idx) => (
                                                                <button
                                                                    key={idx}
                                                                    type="button"
                                                                    onMouseDown={(e) => {
                                                                        e.preventDefault();
                                                                        handleSelectSeal(item);
                                                                    }}
                                                                    className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(form.seal).toUpperCase() === String(item).toUpperCase()
                                                                        ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                        : 'text-body'
                                                                        }`}
                                                                >
                                                                    {item}
                                                                </button>
                                                            ))}
                                                            {form.seal.trim() && !isSealValid &&
                                                                renderCreateNewButton(form.seal.trim().toUpperCase(), () => handleCreateNewSeal(form.seal), true)}
                                                        </>
                                                    )}
                                                </div>
                                            )}
                                        </div>
                                        {form.seal.trim() && !sealDropdownOpen && !isSealValid && (
                                            <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
                                        )}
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
                                                    <div className="col-12 col-sm-6 col-lg-4">
                                                        <label
                                                            htmlFor="lolo-extra-container-number"
                                                            className="form-label fs-xs fw-semibold w-100 d-inline-flex align-items-center justify-content-between gap-2"
                                                        >
                                                            <span>
                                                                No. Kontainer ke-2 <span className="text-danger">*</span>
                                                            </span>
                                                            {selectedExtraContainer && !(isDuplicateExtraContainer || errors.extra_container_number) && (
                                                                <span className="d-inline-flex align-items-center gap-1 fs-2xs text-success fw-medium text-truncate">
                                                                    <i className="fa-solid fa-circle-check flex-shrink-0" aria-hidden="true"></i>
                                                                    <span className="text-truncate">
                                                                        {selectedExtraContainer.size} • {selectedExtraContainer.customer}
                                                                    </span>
                                                                </span>
                                                            )}
                                                        </label>
                                                        <div className="position-relative" ref={extraDropdownRef}>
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
                                                                    const exact = eligibleContainers.find(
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
                                                                    isDuplicateExtraContainer || errors.extra_container_number || (form.extra_container_number.trim() && !extraDropdownOpen && !isExtraContainerExact) ? 'is-invalid' : ''
                                                                }`}
                                                                style={{ backgroundImage: 'none' }}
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

                                                            {extraDropdownOpen && (
                                                                <div
                                                                    style={{ maxHeight: `${extraDropPos.maxHeight}px` }}
                                                                    className={`position-absolute start-0 end-0 ${
                                                                        extraDropPos.openUp ? 'bottom-100' : 'top-100'
                                                                    } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                                >
                                                                    {searchingExtraContainers && filteredExtraContainers.length === 0 ? (
                                                                        <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                            <i className="fa-solid fa-spinner fa-spin me-1" aria-hidden="true"></i>
                                                                            Mencari kontainer...
                                                                        </div>
                                                                    ) : filteredExtraContainers.length === 0 ? (
                                                                        <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                            {form.movement_type === 'receiving'
                                                                                ? 'Kontainer OUT tidak ditemukan / sudah dipilih sebagai kontainer ke-1.'
                                                                                : 'Kontainer IN (masuk stok) tidak ditemukan / sudah dipilih sebagai kontainer ke-1.'}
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
                                                        </div>

                                                        {(isDuplicateExtraContainer || errors.extra_container_number || (form.extra_container_number.trim() && !extraDropdownOpen && !searchingExtraContainers && !isExtraContainerExact)) && (
                                                            <div className="invalid-feedback d-block fs-2xs">
                                                                {isDuplicateExtraContainer
                                                                    ? 'No. Kontainer ke-2 tidak boleh sama dengan No. Kontainer ke-1.'
                                                                    : errors.extra_container_number || getContainerNotFoundMessage(form.extra_container_number, extraMismatch)}
                                                            </div>
                                                        )}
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
                                                            <div className="position-relative" ref={extraSealDropdownRef}>
                                                                <input
                                                                    id="lolo-extra-seal"
                                                                    type="text"
                                                                    autoComplete="off"
                                                                    value={form.extra_seal}
                                                                    onFocus={openExtraSealDropdown}
                                                                    onBlur={handleExtraSealBlur}
                                                                    onChange={(e) => {
                                                                        handleExtraChange('extra_seal', e.target.value.toUpperCase());
                                                                        openExtraSealDropdown();
                                                                    }}
                                                                    className={`form-control font-monospace pe-4 ${errors.extra_seal || (form.extra_seal.trim() && !extraSealDropdownOpen && !isExtraSealValid) ? 'is-invalid' : ''}`}
                                                                    style={{ backgroundImage: 'none' }}
                                                                    placeholder="Nomor Seal Kontainer ke-2"
                                                                />
                                                                {form.extra_seal && (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => {
                                                                            handleExtraChange('extra_seal', '');
                                                                            openExtraSealDropdown();
                                                                        }}
                                                                        className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                                        aria-label="Hapus nomor seal kontainer ke-2"
                                                                    >
                                                                        <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                                    </button>
                                                                )}

                                                                {extraSealDropdownOpen && (
                                                                    <div
                                                                        style={{ maxHeight: `${extraSealDropPos.maxHeight}px` }}
                                                                        className={`position-absolute start-0 end-0 ${extraSealDropPos.openUp ? 'bottom-100' : 'top-100'
                                                                            } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                                    >
                                                                        {filteredExtraSeals.length === 0 ? (
                                                                            <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                                <div>Nomor seal tidak ditemukan di riwayat LOLO.</div>
                                                                                {form.extra_seal.trim() &&
                                                                                    renderCreateNewButton(form.extra_seal.trim().toUpperCase(), () => handleCreateNewExtraSeal(form.extra_seal))}
                                                                            </div>
                                                                        ) : (
                                                                            <>
                                                                                {filteredExtraSeals.map((item, idx) => (
                                                                                    <button
                                                                                        key={idx}
                                                                                        type="button"
                                                                                        onMouseDown={(e) => {
                                                                                            e.preventDefault();
                                                                                            handleSelectExtraSeal(item);
                                                                                        }}
                                                                                        className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(form.extra_seal).toUpperCase() === String(item).toUpperCase()
                                                                                            ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                                            : 'text-body'
                                                                                            }`}
                                                                                    >
                                                                                        {item}
                                                                                    </button>
                                                                                ))}
                                                                                {form.extra_seal.trim() && !isExtraSealValid &&
                                                                                    renderCreateNewButton(form.extra_seal.trim().toUpperCase(), () => handleCreateNewExtraSeal(form.extra_seal), true)}
                                                                            </>
                                                                        )}
                                                                    </div>
                                                                )}
                                                            </div>
                                                            {(errors.extra_seal || (form.extra_seal.trim() && !extraSealDropdownOpen && !isExtraSealValid)) && (
                                                                <div className="invalid-feedback d-block fs-2xs">{errors.extra_seal || UNREGISTERED_MSG}</div>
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
                                        <label
                                            htmlFor="lolo-ro-number"
                                            className="form-label fs-xs fw-semibold w-100 d-inline-flex align-items-center justify-content-between gap-2"
                                        >
                                            <span>
                                                No. RO <span className="text-danger">*</span>
                                            </span>
                                            {form.ro_number && (
                                                <span className="fs-2xs font-monospace fw-semibold text-body-secondary text-truncate">
                                                    {form.ro_number}
                                                </span>
                                            )}
                                        </label>
                                        <div className="position-relative" ref={roDropdownRef}>
                                            <div className="input-group">
                                                <input
                                                    type="text"
                                                    aria-label="Prefix RO"
                                                    value={roParts.prefix}
                                                    onChange={(e) => handleRoPartChange('prefix', e.target.value)}
                                                    onBlur={handleRoBlur}
                                                    className="form-control font-monospace text-center bg-body-tertiary px-1"
                                                    style={{ flex: '0 0 2.75rem', maxWidth: '2.75rem' }}
                                                    placeholder="RO"
                                                />
                                                <input
                                                    id="lolo-ro-number"
                                                    type="text"
                                                    inputMode="numeric"
                                                    autoComplete="off"
                                                    aria-label="Nomor urut RO"
                                                    value={roParts.seq}
                                                    onFocus={openRoDropdown}
                                                    onBlur={handleRoBlur}
                                                    onChange={(e) => {
                                                        handleRoPartChange('seq', e.target.value);
                                                        openRoDropdown();
                                                    }}
                                                    className={`form-control font-monospace ${roParts.seq.trim() && !roDropdownOpen && !isRoValid ? 'is-invalid' : ''}`}
                                                    style={{ minWidth: '4.5rem' }}
                                                    placeholder="Nomor..."
                                                    required
                                                />
                                                <input
                                                    type="text"
                                                    aria-label="Kode cabang RO"
                                                    value={roParts.suffix}
                                                    onChange={(e) => handleRoPartChange('suffix', e.target.value)}
                                                    onBlur={handleRoBlur}
                                                    className="form-control font-monospace text-center bg-body-tertiary px-1"
                                                    style={{ flex: '0 0 5.5rem', maxWidth: '5.5rem' }}
                                                    placeholder="SPPSBY/"
                                                />
                                                <input
                                                    type="text"
                                                    inputMode="numeric"
                                                    maxLength={2}
                                                    aria-label="Tahun RO (2 digit)"
                                                    value={roParts.year}
                                                    onChange={(e) => handleRoPartChange('year', e.target.value)}
                                                    onBlur={handleRoYearBlur}
                                                    className="form-control font-monospace text-center bg-body-tertiary px-1"
                                                    style={{ flex: '0 0 2.75rem', maxWidth: '2.75rem' }}
                                                    placeholder={getDefaultRoYear(form.tanggal_shift)}
                                                    required
                                                />
                                                {roParts.seq && (
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            const defaultYear = getDefaultRoYear(form.tanggal_shift);
                                                            setRoParts({ prefix: 'RO', seq: '', suffix: 'SPPSBY/', year: defaultYear });
                                                            handleChange('ro_number', '');
                                                            openRoDropdown();
                                                        }}
                                                        className="btn bg-body-tertiary border border-secondary-subtle text-body-secondary px-2 cursor-pointer"
                                                        aria-label="Hapus nomor RO"
                                                    >
                                                        <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                    </button>
                                                )}
                                            </div>

                                            {roDropdownOpen && (
                                                <div
                                                    style={{ maxHeight: `${roDropPos.maxHeight}px` }}
                                                    className={`position-absolute start-0 end-0 ${roDropPos.openUp ? 'bottom-100' : 'top-100'
                                                        } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                >
                                                    {filteredRoNumbers.length === 0 ? (
                                                        <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                            <div>No. RO tidak ditemukan di riwayat LOLO.</div>
                                                            {String(roParts.seq || '').replace(/\D/g, '') &&
                                                                renderCreateNewButton(
                                                                    String(roParts.seq).replace(/\D/g, ''),
                                                                    () => handleCreateNewRo(roParts.seq)
                                                                )}
                                                        </div>
                                                    ) : (
                                                        <>
                                                            {filteredRoNumbers.map((item, idx) => (
                                                                <button
                                                                    key={idx}
                                                                    type="button"
                                                                    onMouseDown={(e) => {
                                                                        e.preventDefault();
                                                                        handleSelectRo(item);
                                                                    }}
                                                                    className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(roParts.seq) === String(item)
                                                                        ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                        : 'text-body'
                                                                        }`}
                                                                >
                                                                    {item}
                                                                </button>
                                                            ))}
                                                            {String(roParts.seq || '').replace(/\D/g, '') && !isRoValid &&
                                                                renderCreateNewButton(
                                                                    String(roParts.seq).replace(/\D/g, ''),
                                                                    () => handleCreateNewRo(roParts.seq),
                                                                    true
                                                                )}
                                                        </>
                                                    )}
                                                </div>
                                            )}
                                        </div>
                                        {String(roParts.seq || '').trim() && !roDropdownOpen && !isRoValid && (
                                            <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
                                        )}
                                    </div>
                                )}

                                {isDoShown && (
                                    <div className={doColClass}>
                                        <label
                                            htmlFor="lolo-do-code"
                                            className="form-label fs-xs fw-semibold w-100 d-inline-flex align-items-center justify-content-between gap-2"
                                        >
                                            <span>
                                                No. DO <span className="text-danger">*</span>
                                            </span>
                                            {form.do_number && (
                                                <span className="fs-2xs font-monospace fw-semibold text-body-secondary text-truncate">
                                                    {form.do_number}
                                                </span>
                                            )}
                                        </label>
                                        <div className="position-relative" ref={doDropdownRef}>
                                            <div className="input-group">
                                                <input
                                                    type="text"
                                                    aria-label="Prefix DO"
                                                    value={doParts.prefix}
                                                    onChange={(e) => handleDoPartChange('prefix', e.target.value)}
                                                    onBlur={handleDoCodeBlur}
                                                    className="form-control font-monospace text-center bg-body-tertiary px-1"
                                                    style={{ flex: '0 0 3.25rem', maxWidth: '3.25rem' }}
                                                    placeholder="DO-"
                                                />
                                                <input
                                                    id="lolo-do-code"
                                                    type="text"
                                                    autoComplete="off"
                                                    aria-label="Kode DO"
                                                    value={doParts.code}
                                                    onFocus={() => openDoDropdown('code')}
                                                    onBlur={handleDoCodeBlur}
                                                    onChange={(e) => {
                                                        handleDoPartChange('code', e.target.value);
                                                        openDoDropdown('code');
                                                    }}
                                                    className={`form-control font-monospace px-2 ${doParts.code.trim() && doActiveDropdown !== 'code' && !isDoCodeValid ? 'is-invalid' : ''}`}
                                                    style={{ flex: '0 1 6.5rem', minWidth: '5.25rem' }}
                                                    placeholder="BJMSBY"
                                                    required
                                                />
                                                <input
                                                    id="lolo-do-number"
                                                    type="text"
                                                    inputMode="numeric"
                                                    autoComplete="off"
                                                    aria-label="Nomor urut DO"
                                                    value={doParts.seq}
                                                    onFocus={() => openDoDropdown('seq')}
                                                    onBlur={handleDoSeqBlur}
                                                    onChange={(e) => {
                                                        handleDoPartChange('seq', e.target.value);
                                                        openDoDropdown('seq');
                                                    }}
                                                    className={`form-control font-monospace ${doParts.seq.trim() && doActiveDropdown !== 'seq' && !isDoSeqValid ? 'is-invalid' : ''}`}
                                                    style={{ minWidth: '5rem' }}
                                                    placeholder="110264"
                                                    required
                                                />
                                                {(doParts.code || doParts.seq) && (
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            setDoParts({ prefix: 'DO-', code: '', seq: '' });
                                                            handleChange('do_number', '');
                                                            openDoDropdown('code');
                                                        }}
                                                        className="btn bg-body-tertiary border border-secondary-subtle text-body-secondary px-2 cursor-pointer"
                                                        aria-label="Hapus nomor DO"
                                                    >
                                                        <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                    </button>
                                                )}
                                            </div>

                                            {doActiveDropdown && (
                                                <div
                                                    style={{ maxHeight: `${doDropPos.maxHeight}px` }}
                                                    className={`position-absolute start-0 end-0 ${doDropPos.openUp ? 'bottom-100' : 'top-100'
                                                        } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                >
                                                    {doActiveDropdown === 'code' ? (
                                                        filteredDoCodes.length === 0 ? (
                                                            <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                <div>Kode DO tidak ditemukan di riwayat LOLO.</div>
                                                                {String(doParts.code || '').replace(/[^A-Za-z]/g, '') &&
                                                                    renderCreateNewButton(
                                                                        String(doParts.code).replace(/[^A-Za-z]/g, '').toUpperCase(),
                                                                        () => handleCreateNewDoCode(doParts.code)
                                                                    )}
                                                            </div>
                                                        ) : (
                                                            <>
                                                                {filteredDoCodes.map((item, idx) => (
                                                                    <button
                                                                        key={idx}
                                                                        type="button"
                                                                        onMouseDown={(e) => {
                                                                            e.preventDefault();
                                                                            handleSelectDoCode(item);
                                                                        }}
                                                                        className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(doParts.code).toUpperCase() === String(item).toUpperCase()
                                                                            ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                            : 'text-body'
                                                                            }`}
                                                                    >
                                                                        {item}
                                                                    </button>
                                                                ))}
                                                                {String(doParts.code || '').replace(/[^A-Za-z]/g, '') && !isDoCodeValid &&
                                                                    renderCreateNewButton(
                                                                        String(doParts.code).replace(/[^A-Za-z]/g, '').toUpperCase(),
                                                                        () => handleCreateNewDoCode(doParts.code),
                                                                        true
                                                                    )}
                                                            </>
                                                        )
                                                    ) : (
                                                        filteredDoNumbers.length === 0 ? (
                                                            <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                <div>Nomor DO tidak ditemukan di riwayat LOLO.</div>
                                                                {String(doParts.seq || '').replace(/\D/g, '') &&
                                                                    renderCreateNewButton(
                                                                        String(doParts.seq).replace(/\D/g, ''),
                                                                        () => handleCreateNewDoNumber(doParts.seq)
                                                                    )}
                                                            </div>
                                                        ) : (
                                                            <>
                                                                {filteredDoNumbers.map((item, idx) => (
                                                                    <button
                                                                        key={idx}
                                                                        type="button"
                                                                        onMouseDown={(e) => {
                                                                            e.preventDefault();
                                                                            handleSelectDoNumber(item);
                                                                        }}
                                                                        className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(doParts.seq) === String(item)
                                                                            ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                            : 'text-body'
                                                                            }`}
                                                                    >
                                                                        {item}
                                                                    </button>
                                                                ))}
                                                                {String(doParts.seq || '').replace(/\D/g, '') && !isDoSeqValid &&
                                                                    renderCreateNewButton(
                                                                        String(doParts.seq).replace(/\D/g, ''),
                                                                        () => handleCreateNewDoNumber(doParts.seq),
                                                                        true
                                                                    )}
                                                            </>
                                                        )
                                                    )}
                                                </div>
                                            )}
                                        </div>
                                        {((doParts.code.trim() && doActiveDropdown !== 'code' && !isDoCodeValid) ||
                                            (doParts.seq.trim() && doActiveDropdown !== 'seq' && !isDoSeqValid)) && (
                                            <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
                                        )}
                                    </div>
                                )}

                                {isKomoditiShown && (
                                    <div className="col-12 col-md-4">
                                        <label htmlFor="lolo-komoditi" className="form-label fs-xs fw-semibold">
                                            Komoditi <span className="text-danger">*</span>
                                        </label>
                                        <div className="position-relative" ref={komoditiDropdownRef}>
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
                                                className={`form-control pe-4 ${form.komoditi.trim() && !komoditiDropdownOpen && !isKomoditiValid ? 'is-invalid' : ''}`}
                                                style={{ backgroundImage: 'none' }}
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

                                            {komoditiDropdownOpen && (
                                                <div
                                                    style={{ maxHeight: `${komoditiDropPos.maxHeight}px` }}
                                                    className={`position-absolute start-0 end-0 ${komoditiDropPos.openUp ? 'bottom-100' : 'top-100'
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
                                        {form.komoditi.trim() && !komoditiDropdownOpen && !isKomoditiValid && (
                                            <div className="invalid-feedback d-block fs-2xs">{KOMODITI_NOT_FOUND_MSG}</div>
                                        )}
                                    </div>
                                )}

                                {!isRelokasi && (
                                    <div className={vesselColClass}>
                                        <label htmlFor="lolo-vessel" className="form-label fs-xs fw-semibold">
                                            Vessel / Kapal
                                        </label>
                                        <div className="position-relative" ref={vesselDropdownRef}>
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
                                                className={`form-control pe-4 ${form.vessel.trim() && !vesselDropdownOpen && !isVesselValid ? 'is-invalid' : ''}`}
                                                style={{ backgroundImage: 'none' }}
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

                                            {vesselDropdownOpen && (
                                                <div
                                                    style={{ maxHeight: `${vesselDropPos.maxHeight}px` }}
                                                    className={`position-absolute start-0 end-0 ${vesselDropPos.openUp ? 'bottom-100' : 'top-100'
                                                        } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                >
                                                    {filteredVessels.length === 0 ? (
                                                        <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                            <div>Vessel tidak ditemukan di riwayat LOLO.</div>
                                                            {form.vessel.trim() &&
                                                                renderCreateNewButton(form.vessel.trim(), () => handleCreateNewVessel(form.vessel))}
                                                        </div>
                                                    ) : (
                                                        <>
                                                            {filteredVessels.map((item, idx) => (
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
                                                            ))}
                                                            {form.vessel.trim() && !isVesselValid &&
                                                                renderCreateNewButton(form.vessel.trim(), () => handleCreateNewVessel(form.vessel), true)}
                                                        </>
                                                    )}
                                                </div>
                                            )}
                                        </div>
                                        {form.vessel.trim() && !vesselDropdownOpen && !isVesselValid && (
                                            <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
                                        )}
                                    </div>
                                )}

                                {isPolPodShown && (
                                    <>
                                        <div className="col-12 col-md-4">
                                            <label htmlFor="lolo-pol" className="form-label fs-xs fw-semibold">
                                                POL <span className="text-danger">*</span>
                                            </label>
                                            <div className="position-relative" ref={polDropdownRef}>
                                                <input
                                                    id="lolo-pol"
                                                    type="text"
                                                    autoComplete="off"
                                                    value={form.pol}
                                                    onFocus={openPolDropdown}
                                                    onBlur={handlePolBlur}
                                                    onChange={(e) => {
                                                        handleChange('pol', e.target.value.toUpperCase());
                                                        openPolDropdown();
                                                    }}
                                                    className={`form-control font-monospace pe-4 ${form.pol.trim() && !polDropdownOpen && !isPolValid ? 'is-invalid' : ''}`}
                                                    style={{ backgroundImage: 'none' }}
                                                    placeholder="Port of Loading (Contoh: IDSUB)"
                                                    required
                                                />
                                                {form.pol && (
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            handleChange('pol', '');
                                                            openPolDropdown();
                                                        }}
                                                        className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                        aria-label="Hapus POL"
                                                    >
                                                        <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                    </button>
                                                )}

                                                {polDropdownOpen && (
                                                    <div
                                                        style={{ maxHeight: `${polDropPos.maxHeight}px` }}
                                                        className={`position-absolute start-0 end-0 ${polDropPos.openUp ? 'bottom-100' : 'top-100'
                                                            } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                    >
                                                        {filteredPols.length === 0 ? (
                                                            <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                <div>POL tidak ditemukan di riwayat LOLO.</div>
                                                                {form.pol.trim() &&
                                                                    renderCreateNewButton(form.pol.trim().toUpperCase(), () => handleCreateNewPol(form.pol))}
                                                            </div>
                                                        ) : (
                                                            <>
                                                                {filteredPols.map((item, idx) => (
                                                                    <button
                                                                        key={idx}
                                                                        type="button"
                                                                        onMouseDown={(e) => {
                                                                            e.preventDefault();
                                                                            handleSelectPol(item);
                                                                        }}
                                                                        className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(form.pol).toUpperCase() === String(item).toUpperCase()
                                                                            ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                            : 'text-body'
                                                                            }`}
                                                                    >
                                                                        {item}
                                                                    </button>
                                                                ))}
                                                                {form.pol.trim() && !isPolValid &&
                                                                    renderCreateNewButton(form.pol.trim().toUpperCase(), () => handleCreateNewPol(form.pol), true)}
                                                            </>
                                                        )}
                                                    </div>
                                                )}
                                            </div>
                                            {form.pol.trim() && !polDropdownOpen && !isPolValid && (
                                                <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
                                            )}
                                        </div>

                                        <div className="col-12 col-md-4">
                                            <label htmlFor="lolo-pod" className="form-label fs-xs fw-semibold">
                                                POD <span className="text-danger">*</span>
                                            </label>
                                            <div className="position-relative" ref={podDropdownRef}>
                                                <input
                                                    id="lolo-pod"
                                                    type="text"
                                                    autoComplete="off"
                                                    value={form.pod}
                                                    onFocus={openPodDropdown}
                                                    onBlur={handlePodBlur}
                                                    onChange={(e) => {
                                                        handleChange('pod', e.target.value.toUpperCase());
                                                        openPodDropdown();
                                                    }}
                                                    className={`form-control font-monospace pe-4 ${form.pod.trim() && !podDropdownOpen && !isPodValid ? 'is-invalid' : ''}`}
                                                    style={{ backgroundImage: 'none' }}
                                                    placeholder="Port of Discharge (Contoh: IDJKT)"
                                                    required
                                                />
                                                {form.pod && (
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            handleChange('pod', '');
                                                            openPodDropdown();
                                                        }}
                                                        className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                        aria-label="Hapus POD"
                                                    >
                                                        <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                    </button>
                                                )}

                                                {podDropdownOpen && (
                                                    <div
                                                        style={{ maxHeight: `${podDropPos.maxHeight}px` }}
                                                        className={`position-absolute start-0 end-0 ${podDropPos.openUp ? 'bottom-100' : 'top-100'
                                                            } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                    >
                                                        {filteredPods.length === 0 ? (
                                                            <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                                <div>POD tidak ditemukan di riwayat LOLO.</div>
                                                                {form.pod.trim() &&
                                                                    renderCreateNewButton(form.pod.trim().toUpperCase(), () => handleCreateNewPod(form.pod))}
                                                            </div>
                                                        ) : (
                                                            <>
                                                                {filteredPods.map((item, idx) => (
                                                                    <button
                                                                        key={idx}
                                                                        type="button"
                                                                        onMouseDown={(e) => {
                                                                            e.preventDefault();
                                                                            handleSelectPod(item);
                                                                        }}
                                                                        className={`w-100 text-start px-3 py-2 fs-xs font-monospace bg-transparent border-0 cursor-pointer ${String(form.pod).toUpperCase() === String(item).toUpperCase()
                                                                            ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                            : 'text-body'
                                                                            }`}
                                                                    >
                                                                        {item}
                                                                    </button>
                                                                ))}
                                                                {form.pod.trim() && !isPodValid &&
                                                                    renderCreateNewButton(form.pod.trim().toUpperCase(), () => handleCreateNewPod(form.pod), true)}
                                                            </>
                                                        )}
                                                    </div>
                                                )}
                                            </div>
                                            {form.pod.trim() && !podDropdownOpen && !isPodValid && (
                                                <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
                                            )}
                                        </div>
                                    </>
                                )}

                                <div className={nopolColClass}>
                                    <label htmlFor="lolo-nopol" className="form-label fs-xs fw-semibold">
                                        Nomor Polisi Truk
                                    </label>
                                    <div className="position-relative" ref={nopolDropdownRef}>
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
                                            className={`form-control font-monospace pe-4 ${form.nomor_polisi.trim() && !nopolDropdownOpen && !isNopolValid ? 'is-invalid' : ''}`}
                                            style={{ backgroundImage: 'none' }}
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

                                        {nopolDropdownOpen && (
                                            <div
                                                style={{ maxHeight: `${nopolDropPos.maxHeight}px` }}
                                                className={`position-absolute start-0 end-0 ${nopolDropPos.openUp ? 'bottom-100' : 'top-100'
                                                    } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                            >
                                                {filteredNopols.length === 0 ? (
                                                    <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                        <div>Nomor polisi tidak ditemukan di riwayat LOLO.</div>
                                                        {form.nomor_polisi.trim() &&
                                                            renderCreateNewButton(form.nomor_polisi.trim().toUpperCase(), () => handleCreateNewNopol(form.nomor_polisi))}
                                                    </div>
                                                ) : (
                                                    <>
                                                        {filteredNopols.map((item, idx) => (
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
                                                        ))}
                                                        {form.nomor_polisi.trim() && !isNopolValid &&
                                                            renderCreateNewButton(form.nomor_polisi.trim().toUpperCase(), () => handleCreateNewNopol(form.nomor_polisi), true)}
                                                    </>
                                                )}
                                            </div>
                                        )}
                                    </div>
                                    {form.nomor_polisi.trim() && !nopolDropdownOpen && !isNopolValid && (
                                        <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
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
                                        {tallyOptions.map((u) => (
                                            <option key={u.key} value={u.name}>
                                                {u.name}
                                            </option>
                                        ))}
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
                                        <div className="position-relative" ref={shipperDropdownRef}>
                                            <input
                                                id="lolo-shipper"
                                                type="text"
                                                autoComplete="off"
                                                value={form.shipper}
                                                onFocus={openShipperDropdown}
                                                onBlur={handleShipperBlur}
                                                onChange={(e) => {
                                                    handleChange('shipper', e.target.value);
                                                    openShipperDropdown();
                                                }}
                                                className={`form-control pe-4 ${form.shipper.trim() && !shipperDropdownOpen && !isShipperValid ? 'is-invalid' : ''}`}
                                                style={{ backgroundImage: 'none' }}
                                                placeholder="Ketik atau pilih nama Shipper / EMKL..."
                                            />
                                            {form.shipper && (
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        handleChange('shipper', '');
                                                        openShipperDropdown();
                                                    }}
                                                    className="position-absolute right-3 top-1/2 text-body-secondary bg-transparent border-0 p-0 cursor-pointer"
                                                    aria-label="Hapus shipper / EMKL"
                                                >
                                                    <i className="fa-solid fa-xmark fs-xs" aria-hidden="true"></i>
                                                </button>
                                            )}

                                            {shipperDropdownOpen && (
                                                <div
                                                    style={{ maxHeight: `${shipperDropPos.maxHeight}px` }}
                                                    className={`position-absolute start-0 end-0 ${shipperDropPos.openUp ? 'bottom-100' : 'top-100'
                                                        } overflow-y-auto bg-body border border-secondary-subtle rounded-3 shadow-lg z-30 bs-divide-y`}
                                                >
                                                    {filteredShippers.length === 0 ? (
                                                        <div className="px-3 py-3 fs-xs text-body-secondary text-center">
                                                            <div>Shipper / EMKL tidak ditemukan di riwayat LOLO.</div>
                                                            {form.shipper.trim() &&
                                                                renderCreateNewButton(form.shipper.trim(), () => handleCreateNewShipper(form.shipper))}
                                                        </div>
                                                    ) : (
                                                        <>
                                                            {filteredShippers.map((item, idx) => (
                                                                <button
                                                                    key={idx}
                                                                    type="button"
                                                                    onMouseDown={(e) => {
                                                                        e.preventDefault();
                                                                        handleSelectShipper(item);
                                                                    }}
                                                                    className={`w-100 text-start px-3 py-2 fs-xs bg-transparent border-0 cursor-pointer ${String(form.shipper).toLowerCase() === String(item).toLowerCase()
                                                                        ? 'surface-soft-indigo fw-semibold text-indigo'
                                                                        : 'text-body'
                                                                        }`}
                                                                >
                                                                    {item}
                                                                </button>
                                                            ))}
                                                            {form.shipper.trim() && !isShipperValid &&
                                                                renderCreateNewButton(form.shipper.trim(), () => handleCreateNewShipper(form.shipper), true)}
                                                        </>
                                                    )}
                                                </div>
                                            )}
                                        </div>
                                        {form.shipper.trim() && !shipperDropdownOpen && !isShipperValid && (
                                            <div className="invalid-feedback d-block fs-2xs">{UNREGISTERED_MSG}</div>
                                        )}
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
