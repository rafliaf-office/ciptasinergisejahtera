import React, { useEffect, useMemo, useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

export default function ContainerMovementCheck({
    title = 'Pengecekan Batch Excel Receiving & Delivery',
    token = '',
    meta = null,
    analysis: initialAnalysis = null,
    customers = [],
    back_url = '/super/container',
}) {
    const { csrf_token } = usePage().props;

    const [analysis, setAnalysis] = useState(initialAnalysis);
    const [duplicateHandling, setDuplicateHandling] = useState(meta?.duplicate_handling || 'real_data');
    const [validationMode, setValidationMode] = useState('skip_invalid');
    const [existingAction, setExistingAction] = useState('skip');
    const [editedRows, setEditedRows] = useState({});
    const [selectedRowIndices, setSelectedRowIndices] = useState([]);

    const [statusFilter, setStatusFilter] = useState('all');
    const [movementFilter, setMovementFilter] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [pageSize, setPageSize] = useState(10);
    const [currentPage, setCurrentPage] = useState(1);

    const [isAnalyzing, setIsAnalyzing] = useState(false);
    const [isSubmitting, setIsSubmitting] = useState(false);
    const [isUploading, setIsUploading] = useState(false);
    const [lastCheckedAt, setLastCheckedAt] = useState('');
    const [analyzeNotice, setAnalyzeNotice] = useState(null);

    const [editingRow, setEditingRow] = useState(null);
    const [editForm, setEditForm] = useState({
        container_number: '',
        tanggal: '',
        shift: '',
        jam_in_out: '',
        movement_type: 'Receiving',
        size: '20ft DRY',
        customer: '',
    });

    const [uploadFile, setUploadFile] = useState(null);
    const [uploadDefaultMovement, setUploadDefaultMovement] = useState(meta?.default_movement || 'auto');
    const [uploadCustomerId, setUploadCustomerId] = useState(meta?.customer_id || '');
    const [showUploadBox, setShowUploadBox] = useState(!meta || !initialAnalysis);

    useEffect(() => {
        setAnalysis(initialAnalysis);
        setDuplicateHandling(meta?.duplicate_handling || 'real_data');
        setEditedRows({});
        setShowUploadBox(!meta || !initialAnalysis);
    }, [initialAnalysis, meta]);

    const rows = useMemo(() => {
        return Array.isArray(analysis?.all_checked_rows) ? analysis.all_checked_rows : [];
    }, [analysis]);

    const summary = useMemo(() => {
        const s = analysis?.summary || {};
        const fallbackNew = rows.filter((r) => r.is_valid && !r.already_exists).length;
        const fallbackExisting = rows.filter((r) => r.already_exists).length;
        return {
            total_rows: s.total_rows ?? rows.length,
            total_receiving: s.total_receiving ?? rows.filter((r) => !r.is_delivery).length,
            total_delivery: s.total_delivery ?? rows.filter((r) => r.is_delivery).length,
            valid_rows: s.valid_rows ?? rows.filter((r) => r.is_valid).length,
            new_rows_count: s.new_rows_count ?? fallbackNew,
            new_receiving: s.new_receiving ?? rows.filter((r) => r.is_valid && !r.already_exists && !r.is_delivery).length,
            new_delivery: s.new_delivery ?? rows.filter((r) => r.is_valid && !r.already_exists && r.is_delivery).length,
            already_exists_count: s.already_exists_count ?? fallbackExisting,
            already_exists_receiving: s.already_exists_receiving ?? rows.filter((r) => r.already_exists && !r.is_delivery).length,
            already_exists_delivery: s.already_exists_delivery ?? rows.filter((r) => r.already_exists && r.is_delivery).length,
            invalid_rows: s.invalid_rows ?? rows.filter((r) => !r.is_valid).length,
            filtered_double_count: s.filtered_double_count ?? 0,
            counts: s.counts || {
                delivery_without_receiving: 0,
                receiving_after_delivery: 0,
                prefix_mismatch: 0,
                invalid_prefix: 0,
                attribute_mismatch: 0,
                missing_fields: 0,
            },
        };
    }, [analysis, rows]);

    // Default pilih hanya baris yang valid DAN merupakan data baru (belum ada di DB / batch)
    useEffect(() => {
        const selectable = rows
            .filter((r) => r.is_valid && r.is_new_data !== false && !r.already_exists)
            .map((r) => r.row_index);
        setSelectedRowIndices(selectable);
    }, [rows]);

    const filteredRows = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        return rows.filter((r) => {
            if (statusFilter === 'new' && !(r.is_valid && !r.already_exists)) return false;
            if (statusFilter === 'existing' && !r.already_exists) return false;
            if (statusFilter === 'invalid' && r.is_valid) return false;

            if (movementFilter === 'Receiving' && r.is_delivery) return false;
            if (movementFilter === 'Delivery' && !r.is_delivery) return false;

            if (q) {
                const haystack = [
                    r.container_number,
                    r.customer,
                    r.shipping_line,
                    r.tanggal,
                    r.shift,
                    r.ro_number,
                    r.do_number,
                    r.vessel,
                    r.exists_reason,
                    ...(Array.isArray(r.errors) ? r.errors.map((e) => e.message) : []),
                ]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                if (!haystack.includes(q)) return false;
            }

            return true;
        });
    }, [rows, statusFilter, movementFilter, searchQuery]);

    useEffect(() => {
        setCurrentPage(1);
    }, [statusFilter, movementFilter, searchQuery, rows]);

    const totalPages = Math.max(1, Math.ceil(filteredRows.length / pageSize));
    const safePage = Math.min(currentPage, totalPages);
    const startIndex = (safePage - 1) * pageSize;

    const paginatedRows = useMemo(() => {
        return filteredRows.slice(startIndex, startIndex + pageSize);
    }, [filteredRows, startIndex, pageSize]);

    const pageNumbers = useMemo(() => {
        if (totalPages <= 7) {
            return Array.from({ length: totalPages }, (_, i) => i + 1);
        }
        const pages = new Set([1, totalPages, safePage, safePage - 1, safePage + 1]);
        const sorted = Array.from(pages)
            .filter((p) => p >= 1 && p <= totalPages)
            .sort((a, b) => a - b);
        const result = [];
        for (let i = 0; i < sorted.length; i++) {
            if (i > 0 && sorted[i] - sorted[i - 1] > 1) {
                result.push(`ellipsis-${sorted[i - 1]}`);
            }
            result.push(sorted[i]);
        }
        return result;
    }, [totalPages, safePage]);

    const selectablePageIndices = useMemo(() => {
        return paginatedRows
            .filter((r) => r.is_valid && (!r.already_exists || existingAction === 'update'))
            .map((r) => r.row_index);
    }, [paginatedRows, existingAction]);

    const handleExistingActionChange = (nextAction) => {
        setExistingAction(nextAction);
        if (nextAction === 'update') {
            const allSelectable = rows
                .filter((r) => r.is_valid)
                .map((r) => r.row_index);
            setSelectedRowIndices(allSelectable);
        } else {
            const newOnly = rows
                .filter((r) => r.is_valid && !r.already_exists)
                .map((r) => r.row_index);
            setSelectedRowIndices(newOnly);
        }
    };

    const selectedBreakdown = useMemo(() => {
        const selectedSet = new Set(selectedRowIndices);
        let newCount = 0;
        let existingCount = 0;
        rows.forEach((r) => {
            if (!selectedSet.has(r.row_index)) return;
            if (r.already_exists) existingCount++;
            else if (r.is_valid) newCount++;
        });
        return { newCount, existingCount };
    }, [rows, selectedRowIndices]);

    const allPageSelected =
        selectablePageIndices.length > 0 &&
        selectablePageIndices.every((idx) => selectedRowIndices.includes(idx));

    const runReanalyze = async (nextDupMode = duplicateHandling, nextEdited = editedRows) => {
        if (!token) return;
        setIsAnalyzing(true);
        setAnalyzeNotice(null);
        try {
            const response = await fetch('/super/container/movement/check-analyze', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf_token,
                },
                body: JSON.stringify({
                    duplicate_handling: nextDupMode,
                    edited_rows: nextEdited,
                }),
            });

            const json = await response.json();
            if (!response.ok || !json.success) {
                setAnalyzeNotice({
                    type: 'error',
                    message: json.message || 'Gagal menganalisis ulang file Excel.',
                });
                return;
            }

            setAnalysis((prev) => ({
                ...(prev || {}),
                header_found: true,
                summary: json.summary,
                all_checked_rows: json.all_checked_rows,
            }));
            setLastCheckedAt(json.checked_at || '');
            setAnalyzeNotice({
                type: 'success',
                message: `Pengecekan ulang selesai (${json.checked_at || 'baru saja'}). Data baru siap input: ${json.summary?.new_rows_count ?? 0}, sudah ada di DB/batch: ${json.summary?.already_exists_count ?? 0}.`,
            });
        } catch (err) {
            setAnalyzeNotice({
                type: 'error',
                message: 'Koneksi gagal saat mengecek ulang batch Excel.',
            });
        } finally {
            setIsAnalyzing(false);
        }
    };

    const handleDuplicateModeChange = (mode) => {
        setDuplicateHandling(mode);
        runReanalyze(mode, editedRows);
    };

    const toggleRowSelection = (rowIndex) => {
        setSelectedRowIndices((prev) =>
            prev.includes(rowIndex) ? prev.filter((id) => id !== rowIndex) : [...prev, rowIndex]
        );
    };

    const toggleSelectAllOnPage = () => {
        if (allPageSelected) {
            setSelectedRowIndices((prev) => prev.filter((id) => !selectablePageIndices.includes(id)));
        } else {
            setSelectedRowIndices((prev) => Array.from(new Set([...prev, ...selectablePageIndices])));
        }
    };

    const openEditModal = (row) => {
        setEditingRow(row);
        setEditForm({
            container_number: row.container_number || '',
            tanggal: row.date_ymd || row.tanggal || '',
            shift: row.shift && row.shift !== '-' ? row.shift : '',
            jam_in_out: (row.jam_in_out || '').replace(/\s*WIB$/i, '').trim(),
            movement_type: row.movement_type || 'Receiving',
            size: row.size || '20ft DRY',
            customer: row.customer && row.customer !== '-' ? row.customer : '',
        });
    };

    const handleSaveEdit = async (e) => {
        e.preventDefault();
        if (!editingRow) return;
        const nextEdited = {
            ...editedRows,
            [editingRow.row_index]: { ...editForm },
        };
        setEditedRows(nextEdited);
        setEditingRow(null);
        await runReanalyze(duplicateHandling, nextEdited);
    };

    const handleStageUpload = (e) => {
        e.preventDefault();
        if (!uploadFile) return;
        setIsUploading(true);
        const formData = new FormData();
        formData.append('file', uploadFile);
        formData.append('default_movement', uploadDefaultMovement);
        formData.append('redirect_route', meta?.redirect_route || 'super.container');
        if (uploadCustomerId) {
            formData.append('customer_id', uploadCustomerId);
        }
        formData.append('duplicate_handling', duplicateHandling);

        router.post('/super/container/movement/stage', formData, {
            forceFormData: true,
            onFinish: () => {
                setIsUploading(false);
                setUploadFile(null);
            },
        });
    };

    const handleCommitImport = () => {
        if (validationMode === 'reject_all' && summary.invalid_rows > 0) {
            setAnalyzeNotice({
                type: 'error',
                message: `Mode proteksi ketat aktif: masih ada ${summary.invalid_rows} baris bermasalah. Perbaiki dulu atau gunakan mode "Simpan Valid & Baru Saja".`,
            });
            return;
        }

        if (selectedRowIndices.length === 0 && summary.already_exists_count === 0) {
            setAnalyzeNotice({
                type: 'error',
                message: 'Tidak ada baris data baru yang dipilih untuk disimpan.',
            });
            return;
        }

        setIsSubmitting(true);
        router.post(
            '/super/container/movement/commit',
            {
                token,
                default_movement: meta?.default_movement || 'auto',
                redirect_route: meta?.redirect_route || 'super.container',
                customer_id: meta?.customer_id || '',
                duplicate_handling: duplicateHandling,
                validation_mode: validationMode,
                existing_action: existingAction,
                selected_rows_json: JSON.stringify(selectedRowIndices),
                edited_rows_json: JSON.stringify(editedRows),
            },
            {
                onFinish: () => setIsSubmitting(false),
            }
        );
    };

    return (
        <SuperLayout title={title}>
            <div className="container-fluid px-0 bs-stack-4">

                {/* Top Header */}
                <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                    <div>
                        <div className="d-flex align-items-center gap-2 fs-xs text-body-secondary mb-1">
                            <Link href={back_url} className="fw-medium d-inline-flex align-items-center gap-1">
                                <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                                Kembali
                            </Link>
                            <span>/</span>
                            <span>Pengecekan Import Receiving &amp; Delivery</span>
                        </div>
                        <h1 className="fs-3 fw-bold text-body">
                            Pengecekan Data Excel Sebelum Insert Database
                        </h1>
                        <p className="fs-sm text-body-secondary mt-1">
                            Sistem memvalidasi seluruh baris dan mengecek data berdasarkan{' '}
                            <span className="fw-semibold text-body">
                                Tanggal, Shift, Container Number, &amp; Receiving/Delivery
                            </span>
                            . Data yang sudah ada otomatis dilewati — hanya data baru yang akan diinput.
                        </p>
                    </div>

                    <div className="d-flex flex-wrap align-items-center gap-2">
                        <a
                            href="/super/container/movement/template"
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold rounded-3 border border-secondary-subtle bg-body text-body-secondary"
                        >
                            <i className="fa-solid fa-file-excel text-success" aria-hidden="true"></i>
                            Download Template
                        </a>
                        <button
                            type="button"
                            onClick={() => setShowUploadBox((v) => !v)}
                            className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold rounded-3 surface-soft-indigo text-indigo border border-primary-subtle cursor-pointer"
                        >
                            <i className="fa-solid fa-upload" aria-hidden="true"></i>
                            {meta ? 'Ganti / Upload File Baru' : 'Upload File Excel'}
                        </button>
                    </div>
                </div>

                {/* Stepper */}
                <div className="bg-body border border-secondary-subtle rounded-4 p-3 shadow-sm">
                    <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3 fs-xs">
                        <div className="d-flex align-items-center gap-3 p-2 rounded-3 surface-soft-emerald border border-success-subtle">
                            <span className="w-7 h-7 rounded-pill bg-success text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0">
                                1
                            </span>
                            <div>
                                <div className="fw-bold text-success">Upload &amp; Staging Excel</div>
                                <div className="text-success text-truncate max-w-[200px]">
                                    {meta?.original_name || 'Belum ada file dipilih'}
                                </div>
                            </div>
                        </div>
                        <div className="d-flex align-items-center gap-3 p-2 rounded-3 surface-soft-indigo border border-primary-subtle">
                            <span className="w-7 h-7 rounded-pill btn-indigo text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0">
                                2
                            </span>
                            <div>
                                <div className="fw-bold text-indigo">Pengecekan &amp; Filter Data Baru</div>
                                <div className="text-indigo">
                                    Validasi alur &amp; cek duplikasi DB
                                </div>
                            </div>
                        </div>
                        <div className="d-flex align-items-center gap-3 p-2 rounded-3 bg-body-tertiary border border-secondary-subtle">
                            <span className="w-7 h-7 rounded-pill bg-secondary text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0">
                                3
                            </span>
                            <div>
                                <div className="fw-bold text-body">Insert Data Baru ke Database</div>
                                <div className="text-body-secondary">
                                    Hanya baris baru &amp; valid tersimpan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Upload Box */}
                {showUploadBox && (
                    <form
                        onSubmit={handleStageUpload}
                        className="bg-body border border-secondary-subtle rounded-4 p-3 shadow-sm bs-stack-3"
                    >
                        <div className="d-flex align-items-center justify-content-between">
                            <h2 className="fs-sm fw-bold text-body d-flex align-items-center gap-2">
                                <i className="fa-solid fa-file-arrow-up text-indigo" aria-hidden="true"></i>
                                Unggah Batch Excel Receiving / Delivery untuk Pengecekan
                            </h2>
                            {meta && (
                                <button
                                    type="button"
                                    onClick={() => setShowUploadBox(false)}
                                    className="fs-xs text-body-secondary cursor-pointer"
                                >
                                    Tutup
                                </button>
                            )}
                        </div>
                        <div className="d-grid bs-cols-1 bs-md-cols-3 gap-3">
                            <div>
                                <label className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    File Excel (.xlsx / .xls / .csv)
                                </label>
                                <input
                                    type="file"
                                    required
                                    accept=".xlsx,.xls,.csv"
                                    onChange={(e) => setUploadFile(e.target.files?.[0] || null)}
                                    className="w-100 fs-xs text-body-secondary border border-secondary-subtle rounded-3 p-2 bg-body-tertiary"
                                />
                            </div>
                            <div>
                                <label className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Default Jenis Pergerakan
                                </label>
                                <select
                                    value={uploadDefaultMovement}
                                    onChange={(e) => setUploadDefaultMovement(e.target.value)}
                                    className="w-100 fs-xs border border-secondary-subtle rounded-3 p-2 bg-body text-body"
                                >
                                    <option value="auto">Auto Deteksi dari Kolom Excel</option>
                                    <option value="receiving">Receiving (Gate-In)</option>
                                    <option value="delivery">Delivery (Gate-Out)</option>
                                </select>
                            </div>
                            <div>
                                <label className="d-block fs-xs fw-semibold text-body-secondary mb-1">
                                    Customer Default (Opsional)
                                </label>
                                <select
                                    value={uploadCustomerId}
                                    onChange={(e) => setUploadCustomerId(e.target.value)}
                                    className="w-100 fs-xs border border-secondary-subtle rounded-3 p-2 bg-body text-body"
                                >
                                    <option value="">-- Deteksi Otomatis per Baris --</option>
                                    {customers.map((c) => (
                                        <option key={c.customer_id} value={c.customer_id}>
                                            {c.name} {c.short_name ? `(${c.short_name})` : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>
                        </div>
                        <div className="d-flex justify-content-end">
                            <button
                                type="submit"
                                disabled={isUploading || !uploadFile}
                                className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 cursor-pointer"
                            >
                                <i className={`fa-solid ${isUploading ? 'fa-spinner fa-spin' : 'fa-magnifying-glass-chart'}`} aria-hidden="true"></i>
                                {isUploading ? 'Memproses & Mengecek File...' : 'Proses & Cek Batch Excel'}
                            </button>
                        </div>
                    </form>
                )}

                {analyzeNotice && (
                    <div
                        className={`p-3 rounded-3 border fs-xs fw-medium d-flex align-items-center justify-content-between gap-3 ${
                            analyzeNotice.type === 'error'
                                ? 'border surface-soft-rose border-danger-subtle text-danger'
                                : 'border surface-soft-emerald border-success-subtle text-success'
                        }`}
                    >
                        <span>{analyzeNotice.message}</span>
                        <button
                            type="button"
                            onClick={() => setAnalyzeNotice(null)}
                            className="text-current opacity-70 cursor-pointer"
                        >
                            <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                    </div>
                )}

                {!analysis || !analysis.header_found ? (
                    <div className="bg-body border border-secondary-subtle rounded-4 p-3 text-center bs-stack-3">
                        <div className="w-12 h-12 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center mx-auto fs-4">
                            <i className="fa-solid fa-file-excel" aria-hidden="true"></i>
                        </div>
                        <h3 className="fs-6 fw-bold text-body">
                            Belum Ada File Staging yang Aktif
                        </h3>
                        <p className="fs-xs text-body-secondary max-w-md mx-auto">
                            Silakan pilih file Excel Receiving atau Delivery pada form di atas untuk dilakukan pengecekan sebelum masuk ke database.
                        </p>
                    </div>
                ) : (
                    <>
                        {/* KPI Cards */}
                        <div className="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3">
                            <div className="bg-body border border-secondary-subtle rounded-4 p-3 shadow-sm">
                                <div className="fs-xs fw-semibold text-body-secondary">Total Baris Excel</div>
                                <div className="fs-3 fw-bold text-body mt-1">{summary.total_rows}</div>
                                <div className="fs-2xs text-body-secondary mt-1">
                                    Rec: <span className="fw-semibold text-primary">{summary.total_receiving}</span> • Del:{' '}
                                    <span className="fw-semibold text-success">{summary.total_delivery}</span>
                                </div>
                            </div>

                            <div className="surface-soft-emerald border border-success-subtle rounded-4 p-3 shadow-sm">
                                <div className="fs-xs fw-semibold text-success">Data Baru (Siap Input)</div>
                                <div className="fs-3 fw-bold text-success mt-1">{summary.new_rows_count}</div>
                                <div className="fs-2xs text-emerald-700/80 mt-1">
                                    Rec Baru: <span className="fw-semibold">{summary.new_receiving}</span> • Del Baru:{' '}
                                    <span className="fw-semibold">{summary.new_delivery}</span>
                                </div>
                            </div>

                            <div className="surface-soft-amber border border-warning-subtle rounded-4 p-3 shadow-sm">
                                <div className="fs-xs fw-semibold text-warning">Sudah Ada di DB / Batch (Dilewati)</div>
                                <div className="fs-3 fw-bold text-warning mt-1">{summary.already_exists_count}</div>
                                <div className="fs-2xs text-amber-800/80 mt-1">
                                    Cocok Tanggal, Shift, Container, &amp; Movement
                                </div>
                            </div>

                            <div className="surface-soft-rose border border-danger-subtle rounded-4 p-3 shadow-sm">
                                <div className="fs-xs fw-semibold text-danger">Baris Bermasalah</div>
                                <div className="fs-3 fw-bold text-danger mt-1">{summary.invalid_rows}</div>
                                <div className="fs-2xs text-rose-700/80 mt-1 text-truncate">
                                    Del Tanpa Rec: {summary.counts?.delivery_without_receiving ?? 0} • Kolom: {summary.counts?.missing_fields ?? 0}
                                </div>
                            </div>
                        </div>

                        {/* Toolbar Filter & Re-check */}
                        <div className="bg-body border border-secondary-subtle rounded-4 p-3 shadow-sm bs-stack-3">
                            <div className="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
                                <div className="d-flex flex-wrap align-items-center gap-2">
                                    {[
                                        { id: 'all', label: `Semua (${rows.length})` },
                                        { id: 'new', label: `Data Baru (${summary.new_rows_count})` },
                                        { id: 'existing', label: `Sudah Ada / Dilewati (${summary.already_exists_count})` },
                                        { id: 'invalid', label: `Bermasalah (${summary.invalid_rows})` },
                                    ].map((tab) => (
                                        <button
                                            key={tab.id}
                                            type="button"
                                            onClick={() => setStatusFilter(tab.id)}
                                            className={`px-3 py-2 fs-xs fw-semibold rounded-3 cursor-pointer ${
                                                statusFilter === tab.id
                                                    ? 'btn-indigo text-white shadow-sm'
                                                    : 'bg-body-tertiary text-body-secondary'
                                            }`}
                                        >
                                            {tab.label}
                                        </button>
                                    ))}
                                </div>

                                <div className="d-flex flex-wrap align-items-center gap-2">
                                    <select
                                        value={movementFilter}
                                        onChange={(e) => setMovementFilter(e.target.value)}
                                        className="fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body-secondary"
                                    >
                                        <option value="all">Semua Movement</option>
                                        <option value="Receiving">Receiving Saja</option>
                                        <option value="Delivery">Delivery Saja</option>
                                    </select>

                                    <input autoComplete="off"
                                        type="search"
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        placeholder="Cari no. kontainer, customer, DO/RO..."
                                        className="fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body w-56"
                                    />

                                    <button
                                        type="button"
                                        disabled={isAnalyzing}
                                        onClick={() => runReanalyze(duplicateHandling, editedRows)}
                                        className="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold rounded-3 bg-dark text-white cursor-pointer"
                                    >
                                        <i className={`fa-solid ${isAnalyzing ? 'fa-spinner fa-spin' : 'fa-rotate'}`} aria-hidden="true"></i>
                                        {isAnalyzing ? 'Mengecek...' : 'Cek Ulang'}
                                    </button>
                                </div>
                            </div>

                            {/* Table */}
                            <div className="overflow-x-auto border border-secondary-subtle rounded-3">
                                <table className="w-100 bs-divide-y fs-xs">
                                    <thead className="bg-body-tertiary text-body-secondary fw-bold text-uppercase fs-2xs">
                                        <tr>
                                            <th className="px-3 py-3 text-start w-10">
                                                <input
                                                    type="checkbox"
                                                    checked={allPageSelected}
                                                    onChange={toggleSelectAllOnPage}
                                                    disabled={selectablePageIndices.length === 0}
                                                    aria-label="Pilih semua data baru di halaman ini"
                                                    className="border rounded-2 border-secondary-subtle text-indigo cursor-pointer"
                                                />
                                            </th>
                                            <th className="px-3 py-3 text-start">Baris</th>
                                            <th className="px-3 py-3 text-start">Status Cek</th>
                                            <th className="px-3 py-3 text-start">Movement</th>
                                            <th className="px-3 py-3 text-start">Container Number</th>
                                            <th className="px-3 py-3 text-start">Tanggal &amp; Shift</th>
                                            <th className="px-3 py-3 text-start">Size / Customer</th>
                                            <th className="px-3 py-3 text-start">Catatan Pengecekan</th>
                                            <th className="px-3 py-3 text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody className="bs-divide-y bg-body">
                                        {paginatedRows.length === 0 ? (
                                            <tr>
                                                <td colSpan={9} className="px-3 py-3 text-center text-body-secondary">
                                                    Tidak ada baris yang sesuai filter.
                                                </td>
                                            </tr>
                                        ) : (
                                            paginatedRows.map((row) => {
                                                const isNew = row.is_valid && !row.already_exists;
                                                const isExisting = !!row.already_exists;
                                                const isInvalid = !row.is_valid;
                                                const isChecked = selectedRowIndices.includes(row.row_index);

                                                return (
                                                    <tr
                                                        key={row.row_index}
                                                        className={
                                                            isInvalid
                                                                ? 'surface-soft-rose'
                                                                : isExisting
                                                                ? 'surface-soft-amber opacity-90'
                                                                : ''
                                                        }
                                                    >
                                                        <td className="px-3 py-2 align-top">
                                                            <input
                                                                type="checkbox"
                                                                checked={isChecked}
                                                                disabled={!(isNew || (isExisting && row.is_valid && existingAction === 'update'))}
                                                                onChange={() => toggleRowSelection(row.row_index)}
                                                                className="border rounded-2 border-secondary-subtle text-indigo cursor-pointer"
                                                            />
                                                        </td>
                                                        <td className="px-3 py-2 align-top font-monospace text-body-secondary">
                                                            #{row.row_index}
                                                            {editedRows[row.row_index] && (
                                                                <span className="d-block fs-2xs fw-semibold text-indigo">
                                                                    Diedit
                                                                </span>
                                                            )}
                                                        </td>
                                                        <td className="px-3 py-2 align-top text-nowrap">
                                                            {isInvalid ? (
                                                                <span className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-rose text-danger">
                                                                    <i className="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                                                                    Bermasalah
                                                                </span>
                                                            ) : isExisting ? (
                                                                <span className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-amber text-warning">
                                                                    <i className="fa-solid fa-forward" aria-hidden="true"></i>
                                                                    Sudah Ada • Dilewati
                                                                </span>
                                                            ) : (
                                                                <span className="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fs-2xs fw-bold surface-soft-emerald text-success">
                                                                    <i className="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                                    Data Baru
                                                                </span>
                                                            )}
                                                        </td>
                                                        <td className="px-3 py-2 align-top text-nowrap">
                                                            <span
                                                                className={`d-inline-flex px-2 py-1 rounded-3 fs-2xs fw-bold ${
                                                                    row.is_delivery
                                                                        ? 'surface-soft-emerald text-success'
                                                                        : 'surface-soft-cyan text-primary'
                                                                }`}
                                                            >
                                                                {row.movement_type}
                                                            </span>
                                                        </td>
                                                        <td className="px-3 py-2 align-top font-monospace fw-bold text-body text-nowrap">
                                                            {row.container_number}
                                                        </td>
                                                        <td className="px-3 py-2 align-top text-nowrap">
                                                            <div className="fw-semibold text-body">{row.tanggal}</div>
                                                            <div className="fs-2xs text-body-secondary">
                                                                {row.shift} • {row.jam_in_out}
                                                            </div>
                                                        </td>
                                                        <td className="px-3 py-2 align-top">
                                                            <div className="fw-semibold text-body">{row.size || '-'}</div>
                                                            <div className="fs-2xs text-body-secondary max-w-[180px] text-truncate">
                                                                {row.customer || '-'}
                                                            </div>
                                                        </td>
                                                        <td className="px-3 py-2 align-top max-w-xs">
                                                            {isInvalid && Array.isArray(row.errors) ? (
                                                                <ul className="bs-stack-1 fs-2xs text-danger">
                                                                    {row.errors.map((err, i) => (
                                                                        <li key={i}>• {err.message}</li>
                                                                    ))}
                                                                </ul>
                                                            ) : isExisting ? (
                                                                <div className="fs-2xs text-warning">
                                                                    {row.exists_reason}
                                                                </div>
                                                            ) : (
                                                                <div className="fs-2xs text-body-secondary">
                                                                    {row.partner_status || 'Siap diinput sebagai data baru'}
                                                                </div>
                                                            )}
                                                        </td>
                                                        <td className="px-3 py-2 align-top text-end text-nowrap">
                                                            <button
                                                                type="button"
                                                                onClick={() => openEditModal(row)}
                                                                className="d-inline-flex align-items-center gap-1 px-2 py-1 fs-2xs fw-semibold rounded-3 border border-secondary-subtle text-body-secondary cursor-pointer"
                                                            >
                                                                <i className="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                                Koreksi
                                                            </button>
                                                        </td>
                                                    </tr>
                                                );
                                            })
                                        )}
                                    </tbody>
                                </table>
                            </div>

                            {/* Pagination Footer */}
                            <div className="pt-2 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 fs-xs text-body-secondary">
                                <div className="fw-medium">
                                    Menampilkan{' '}
                                    <strong className="text-body">
                                        {filteredRows.length === 0 ? 0 : startIndex + 1}
                                    </strong>{' '}
                                    sampai{' '}
                                    <strong className="text-body">
                                        {Math.min(safePage * pageSize, filteredRows.length)}
                                    </strong>{' '}
                                    dari <strong className="text-body">{filteredRows.length}</strong> baris
                                    {selectedRowIndices.length > 0 && (
                                        <span className="ms-2 text-success fw-semibold">
                                            • {selectedRowIndices.length} data baru dipilih
                                        </span>
                                    )}
                                </div>

                                <div className="d-flex flex-wrap align-items-center gap-3">
                                    <div className="d-flex align-items-center gap-1">
                                        <button
                                            type="button"
                                            disabled={safePage <= 1}
                                            onClick={() => setCurrentPage(1)}
                                            aria-label="Halaman pertama"
                                            className="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary cursor-pointer"
                                        >
                                            &laquo;
                                        </button>
                                        <button
                                            type="button"
                                            disabled={safePage <= 1}
                                            onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                            aria-label="Halaman sebelumnya"
                                            className="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary cursor-pointer"
                                        >
                                            &lt;
                                        </button>

                                        {pageNumbers.map((item) =>
                                            typeof item === 'string' ? (
                                                <span key={item} className="px-2 text-body-secondary user-select-none">
                                                    ...
                                                </span>
                                            ) : (
                                                <button
                                                    key={item}
                                                    type="button"
                                                    onClick={() => setCurrentPage(item)}
                                                    className={`min-w-[30px] px-2 py-2 rounded-3 border fs-xs fw-semibold cursor-pointer ${
                                                        item === safePage
                                                            ? 'border border-primary-subtle btn-indigo text-white shadow-sm'
                                                            : 'border border-secondary-subtle bg-body text-body-secondary'
                                                    }`}
                                                >
                                                    {item}
                                                </button>
                                            )
                                        )}

                                        <button
                                            type="button"
                                            disabled={safePage >= totalPages}
                                            onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                            aria-label="Halaman berikutnya"
                                            className="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary cursor-pointer"
                                        >
                                            &gt;
                                        </button>
                                        <button
                                            type="button"
                                            disabled={safePage >= totalPages}
                                            onClick={() => setCurrentPage(totalPages)}
                                            aria-label="Halaman terakhir"
                                            className="px-2 py-2 rounded-3 border border-secondary-subtle bg-body text-body-secondary cursor-pointer"
                                        >
                                            &raquo;
                                        </button>
                                    </div>

                                    <select
                                        value={pageSize >= 999999 ? 'all' : String(pageSize)}
                                        onChange={(e) => {
                                            const val = e.target.value;
                                            setPageSize(val === 'all' ? 999999 : parseInt(val, 10) || 10);
                                            setCurrentPage(1);
                                        }}
                                        aria-label="Jumlah baris per halaman"
                                        className="px-2 py-2 bg-body border border-secondary-subtle rounded-3 fs-xs fw-medium text-body-secondary cursor-pointer"
                                    >
                                        <option value="10">10 / halaman</option>
                                        <option value="25">25 / halaman</option>
                                        <option value="50">50 / halaman</option>
                                        <option value="100">100 / halaman</option>
                                        <option value="all">Semua</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {/* Commit Footer Card */}
                        <div className="bg-body border border-secondary-subtle rounded-4 p-3 shadow-sm d-flex flex-column flex-xl-row align-items-xl-center justify-content-xl-between gap-3">
                            <div className="d-grid bs-cols-1 bs-md-cols-3 gap-3 flex-grow-1">
                                <div>
                                    <label className="d-block fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                        Data Sudah Ada di DB (Existing)
                                    </label>
                                    <select
                                        value={existingAction}
                                        onChange={(e) => handleExistingActionChange(e.target.value)}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body fw-semibold"
                                    >
                                        <option value="skip">Lewati Data Existing (Hanya Insert Data Baru)</option>
                                        <option value="update">Update Data Existing Sesuai Excel + Insert Baru</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="d-block fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                        Duplikat Container di Batch
                                    </label>
                                    <select
                                        value={duplicateHandling}
                                        onChange={(e) => handleDuplicateModeChange(e.target.value)}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    >
                                        <option value="real_data">Sesuai Data Real Excel</option>
                                        <option value="filter_double">Filter Double dalam File</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="d-block fs-2xs fw-bold text-uppercase text-body-secondary mb-1">
                                        Kebijakan Baris Bermasalah
                                    </label>
                                    <select
                                        value={validationMode}
                                        onChange={(e) => setValidationMode(e.target.value)}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    >
                                        <option value="skip_invalid">Simpan Data Valid Saja (Lewati Bermasalah)</option>
                                        <option value="reject_all">Tolak Semua Jika Ada Baris Bermasalah</option>
                                    </select>
                                </div>
                            </div>

                            <div className="d-flex flex-wrap align-items-center gap-3 flex-shrink-0">
                                {lastCheckedAt && (
                                    <span className="fs-2xs text-body-secondary">
                                        Cek terakhir: {lastCheckedAt}
                                    </span>
                                )}
                                <Link
                                    href={back_url}
                                    className="px-3 py-2 fs-xs fw-semibold rounded-3 bg-body-tertiary text-body-secondary"
                                >
                                    Batal
                                </Link>
                                <button
                                    type="button"
                                    disabled={isSubmitting || isAnalyzing}
                                    onClick={handleCommitImport}
                                    className={`d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-bold rounded-3 text-white shadow-sm cursor-pointer ${
                                        existingAction === 'update' ? 'btn-indigo' : 'bg-success'
                                    }`}
                                >
                                    <i className={`fa-solid ${isSubmitting ? 'fa-spinner fa-spin' : 'fa-database'}`} aria-hidden="true"></i>
                                    {isSubmitting
                                        ? 'Memproses Data...'
                                        : existingAction === 'update'
                                        ? `Insert ${selectedBreakdown.newCount} & Update ${selectedBreakdown.existingCount} Data`
                                        : selectedBreakdown.newCount > 0
                                        ? `Insert ${selectedBreakdown.newCount} Data Baru ke Database`
                                        : summary.already_exists_count > 0
                                        ? 'Selesaikan Pengecekan (Semua Sudah Ada di DB)'
                                        : 'Insert Data ke Database'}
                                </button>
                            </div>
                        </div>
                    </>
                )}
            </div>

            {/* Modal Koreksi Inline Row (Full-Width Topmost Layer) */}
            {editingRow && (
                <div
                    onClick={() => setEditingRow(null)}
                    className="position-fixed inset-0 z-top app-modal-backdrop backdrop-blur-xs p-3 d-flex align-items-center justify-content-center"
                >
                    <div
                        onClick={(e) => e.stopPropagation()}
                        className="bg-body rounded-4 max-w-lg w-100 shadow-lg border border-secondary-subtle overflow-hidden"
                    >
                        <div className="px-3 py-3 bg-gradient-indigo text-white d-flex align-items-center justify-content-between">
                            <h3 className="fw-bold fs-sm">
                                Koreksi Data Baris #{editingRow.row_index}
                            </h3>
                            <button
                                type="button"
                                onClick={() => setEditingRow(null)}
                                className="text-white cursor-pointer"
                            >
                                <i className="fa-solid fa-xmark" aria-hidden="true"></i>
                            </button>
                        </div>
                        <form onSubmit={handleSaveEdit} className="p-3 bs-stack-3">
                            <div className="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                                <div>
                                    <label className="d-block fs-xs fw-bold text-body-secondary mb-1">
                                        Container Number
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={editForm.container_number}
                                        onChange={(e) => setEditForm((p) => ({ ...p, container_number: e.target.value.toUpperCase() }))}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body font-monospace"
                                    />
                                </div>
                                <div>
                                    <label className="d-block fs-xs fw-bold text-body-secondary mb-1">
                                        Receiving or Delivery
                                    </label>
                                    <select
                                        value={editForm.movement_type}
                                        onChange={(e) => setEditForm((p) => ({ ...p, movement_type: e.target.value }))}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    >
                                        <option value="Receiving">Receiving</option>
                                        <option value="Delivery">Delivery</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="d-block fs-xs fw-bold text-body-secondary mb-1">
                                        Tanggal (YYYY-MM-DD)
                                    </label>
                                    <input
                                        type="date"
                                        required
                                        value={editForm.tanggal}
                                        onChange={(e) => setEditForm((p) => ({ ...p, tanggal: e.target.value }))}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    />
                                </div>
                                <div>
                                    <label className="d-block fs-xs fw-bold text-body-secondary mb-1">
                                        Shift
                                    </label>
                                    <input
                                        type="text"
                                        value={editForm.shift}
                                        onChange={(e) => setEditForm((p) => ({ ...p, shift: e.target.value }))}
                                        placeholder="Shift 1"
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    />
                                </div>
                                <div>
                                    <label className="d-block fs-xs fw-bold text-body-secondary mb-1">
                                        Jam In/Out
                                    </label>
                                    <input
                                        type="text"
                                        value={editForm.jam_in_out}
                                        onChange={(e) => setEditForm((p) => ({ ...p, jam_in_out: e.target.value }))}
                                        placeholder="08:00:00"
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    />
                                </div>
                                <div>
                                    <label className="d-block fs-xs fw-bold text-body-secondary mb-1">
                                        Size
                                    </label>
                                    <input
                                        type="text"
                                        value={editForm.size}
                                        onChange={(e) => setEditForm((p) => ({ ...p, size: e.target.value }))}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    />
                                </div>
                                <div>
                                    <label className="d-block fs-xs fw-bold text-body-secondary mb-1">
                                        Customer
                                    </label>
                                    <input
                                        type="text"
                                        list="movement-check-customers"
                                        value={editForm.customer}
                                        onChange={(e) => setEditForm((p) => ({ ...p, customer: e.target.value }))}
                                        className="w-100 fs-xs border border-secondary-subtle rounded-3 px-3 py-2 bg-body text-body"
                                    />
                                    <datalist id="movement-check-customers">
                                        {customers.map((c) => (
                                            <option key={c.customer_id} value={c.name} />
                                        ))}
                                    </datalist>
                                </div>
                            </div>
                            <div className="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary-subtle">
                                <button
                                    type="button"
                                    onClick={() => setEditingRow(null)}
                                    className="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3 cursor-pointer"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    className="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3 cursor-pointer"
                                >
                                    Simpan &amp; Cek Ulang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </SuperLayout>
    );
}
