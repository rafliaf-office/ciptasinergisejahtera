import React, { useMemo, useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import SuperLayout from '../../Layouts/SuperLayout';

function getMovementBadgeClass(movementType) {
    const mov = String(movementType || '').toLowerCase();
    if (mov.includes('relokasi')) {
        return 'bg-info-subtle text-info-emphasis border border-info-subtle';
    }
    if (mov.includes('del')) {
        return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
    }
    return 'bg-success-subtle text-success border border-success-subtle';
}

export default function ContainerDamageEdit({
    title = 'Edit Damage Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    item = {},
    loloOptions = [],
}) {
    const [loloSearch, setLoloSearch] = useState('');
    const form = useForm({
        container_lolo_id: item.container_lolo_id ? String(item.container_lolo_id) : '',
        keterangan: item.keterangan || '',
    });

    const filteredLoloOptions = useMemo(() => {
        const q = loloSearch.trim().toLowerCase();
        const selectedId = String(form.data.container_lolo_id || '');
        const matches = !q
            ? loloOptions.slice(0, 150)
            : loloOptions
                  .filter((opt) => {
                      const hay = [
                          opt.lolo_id,
                          `#${opt.lolo_id}`,
                          opt.container_number,
                          opt.customer_name,
                          opt.movement_type,
                          opt.ro_number,
                          opt.do_number,
                          opt.tanggal_shift,
                          opt.label,
                      ]
                          .filter(Boolean)
                          .join(' ')
                          .toLowerCase();
                      return hay.includes(q);
                  })
                  .slice(0, 150);

        if (selectedId && !matches.some((opt) => String(opt.lolo_id) === selectedId)) {
            const currentOpt = loloOptions.find((opt) => String(opt.lolo_id) === selectedId);
            if (currentOpt) {
                return [currentOpt, ...matches];
            }
        }
        return matches;
    }, [loloOptions, loloSearch, form.data.container_lolo_id]);

    const selectedLolo = useMemo(() => {
        return (
            loloOptions.find((o) => String(o.lolo_id) === String(form.data.container_lolo_id)) ||
            null
        );
    }, [loloOptions, form.data.container_lolo_id]);

    const handleSubmit = (e) => {
        e.preventDefault();
        form.put(`/super/container/damage/${item.container_damage_id}`, {
            preserveScroll: true,
        });
    };

    return (
        <SuperLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                {/* Header */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/damage')}
                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            style={{ width: '38px', height: '38px' }}
                            title="Kembali ke Damage Kontainer"
                            aria-label="Kembali"
                        >
                            <i className="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Damage Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">Edit Damage Kontainer</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Perbarui relasi LOLO atau keterangan untuk catatan #DMG-{item.container_damage_id}.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={() => router.visit(`/super/container/damage/${item.container_damage_id}`)}
                        className="btn btn-sm bg-info-subtle text-info-emphasis border border-info-subtle rounded-3 px-3 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm align-self-start align-self-sm-center"
                    >
                        <i className="fa-solid fa-eye" aria-hidden="true"></i>
                        <span>Lihat Detail</span>
                    </button>
                </div>

                {/* Form Card */}
                <form
                    onSubmit={handleSubmit}
                    className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden"
                >
                    <div className="p-3 p-md-4 bs-stack-3">
                        <div className="row g-3">
                            <div className="col-12">
                                <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                    <label htmlFor="lolo_search" className="form-label fs-xs fw-semibold mb-0">
                                        Cari Transaksi LOLO
                                    </label>
                                    <span className="badge rounded-pill bg-secondary-subtle text-body-secondary border border-secondary-subtle fs-2xs fw-semibold">
                                        Menampilkan {filteredLoloOptions.length} dari {loloOptions.length} transaksi LOLO
                                    </span>
                                </div>
                                <div className="position-relative">
                                    <i
                                        className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"
                                        aria-hidden="true"
                                    ></i>
                                    <input
                                        id="lolo_search"
                                        type="text"
                                        autoComplete="off"
                                        value={loloSearch}
                                        onChange={(e) => setLoloSearch(e.target.value)}
                                        placeholder="Ketik No. Kontainer, LOLO ID, Customer, RO/DO, atau tanggal..."
                                        className="form-control form-control-sm ps-5 pe-4 py-2"
                                    />
                                    {loloSearch && (
                                        <button
                                            type="button"
                                            onClick={() => setLoloSearch('')}
                                            aria-label="Hapus pencarian LOLO"
                                            className="btn btn-link position-absolute top-50 end-0 translate-middle-y p-1 me-1 text-body-secondary"
                                        >
                                            <i className="fa-solid fa-circle-xmark fs-xs" aria-hidden="true"></i>
                                        </button>
                                    )}
                                </div>
                            </div>

                            <div className="col-12">
                                <label htmlFor="container_lolo_id" className="form-label fs-xs fw-semibold">
                                    Transaksi LOLO (<code>container_lolo_id</code>){' '}
                                    <span className="text-danger">*</span>
                                </label>
                                <select
                                    id="container_lolo_id"
                                    required
                                    value={form.data.container_lolo_id}
                                    onChange={(e) => form.setData('container_lolo_id', e.target.value)}
                                    className={`form-select form-select-sm py-2 ${
                                        form.errors.container_lolo_id ? 'is-invalid' : ''
                                    }`}
                                >
                                    <option value="">-- Pilih Transaksi LOLO (Receiving / Delivery) --</option>
                                    {filteredLoloOptions.map((opt) => (
                                        <option key={opt.lolo_id} value={String(opt.lolo_id)}>
                                            {opt.label}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.container_lolo_id && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.container_lolo_id}
                                    </div>
                                )}
                                <div className="form-text fs-2xs">
                                    Terhubung melalui FK <code>container_damage.container_lolo_id</code> →{' '}
                                    <code>container_lolo.lolo_id</code>.
                                </div>
                            </div>

                            {selectedLolo && (
                                <div className="col-12">
                                    <div className="p-3 rounded-3 bg-body-tertiary border border-secondary-subtle fs-xs">
                                        <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom border-secondary-subtle">
                                            <span className="fw-bold text-body">
                                                Preview Transaksi LOLO #{selectedLolo.lolo_id}
                                            </span>
                                            <span
                                                className={`badge rounded-pill fw-semibold ${getMovementBadgeClass(
                                                    selectedLolo.movement_type
                                                )}`}
                                            >
                                                {selectedLolo.movement_type}
                                            </span>
                                        </div>
                                        <div className="row g-2">
                                            <div className="col-6 col-md-4 col-lg-2">
                                                <span className="text-body-secondary d-block fs-2xs">No. Kontainer</span>
                                                <strong className="font-monospace text-body">
                                                    {selectedLolo.container_number || '-'}
                                                </strong>
                                            </div>
                                            <div className="col-6 col-md-4 col-lg-2">
                                                <span className="text-body-secondary d-block fs-2xs">Size</span>
                                                <strong className="font-monospace text-body">
                                                    {selectedLolo.size_code || '-'}
                                                </strong>
                                            </div>
                                            <div className="col-6 col-md-4 col-lg-3">
                                                <span className="text-body-secondary d-block fs-2xs">Customer</span>
                                                <strong className="text-body">
                                                    {selectedLolo.customer_name || '-'}
                                                </strong>
                                            </div>
                                            <div className="col-6 col-md-4 col-lg-3">
                                                <span className="text-body-secondary d-block fs-2xs">Tanggal / Shift</span>
                                                <strong className="text-body">
                                                    {selectedLolo.tanggal_shift} • {selectedLolo.shift || '-'}
                                                </strong>
                                            </div>
                                            <div className="col-6 col-md-4 col-lg-2">
                                                <span className="text-body-secondary d-block fs-2xs">RO / DO</span>
                                                <strong className="font-monospace text-body">
                                                    {selectedLolo.ro_number && selectedLolo.ro_number !== '-'
                                                        ? selectedLolo.ro_number
                                                        : selectedLolo.do_number || '-'}
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            )}

                            <div className="col-12">
                                <label htmlFor="keterangan" className="form-label fs-xs fw-semibold">
                                    Catatan / Keterangan Kerusakan (Opsional)
                                </label>
                                <textarea
                                    id="keterangan"
                                    rows={4}
                                    maxLength={500}
                                    value={form.data.keterangan}
                                    onChange={(e) => form.setData('keterangan', e.target.value)}
                                    placeholder="Contoh: Pintu belakang penyok, lantai bocor, karet seal rusak..."
                                    className={`form-control form-control-sm py-2 ${
                                        form.errors.keterangan ? 'is-invalid' : ''
                                    }`}
                                />
                                {form.errors.keterangan && (
                                    <div className="invalid-feedback d-block fs-2xs">
                                        {form.errors.keterangan}
                                    </div>
                                )}
                                <div className="form-text fs-2xs">
                                    Maksimal 500 karakter ({form.data.keterangan.length}/500).
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-2">
                        <button
                            type="button"
                            onClick={() => router.visit('/super/container/damage')}
                            className="btn btn-sm bg-body border border-secondary-subtle rounded-3 px-3 py-2 fs-xs fw-semibold"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="btn btn-sm btn-primary rounded-3 px-4 py-2 fs-xs fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                        >
                            {form.processing ? (
                                <span
                                    className="spinner-border spinner-border-sm"
                                    role="status"
                                    aria-hidden="true"
                                ></span>
                            ) : (
                                <i className="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                            )}
                            <span>{form.processing ? 'Menyimpan...' : 'Simpan Perubahan'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </SuperLayout>
    );
}
