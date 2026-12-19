import React from 'react';
import { router, useForm } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';

export default function DeliveryCreate({
    title = 'Input Delivery (Gate-Out) | Gate - Cipta Sinergi Sejahtera',
    customersList = [],
    activeContainers = [],
    sizes = [],
    grades = [],
}) {
    const form = useForm({
        container_number: '',
        customer: customersList[0] || '',
        size: sizes[0]?.code || '20GP',
        status: 'Empty',
        grade: grades[0]?.name || 'Grade A',
        nomor_polisi: '',
        ro_number: '',
        do_number: '',
        seal: '',
        blok: '',
        slot: '',
        row: '',
        tier: '',
        driver_name: '',
        remarks: '',
    });

    const isFull = /full|load|muat/i.test(form.data.status);

    const handleContainerChange = (val) => {
        const upper = val.toUpperCase();
        const match = activeContainers.find(
            (c) => String(c.container_number || '').toUpperCase() === upper
        );
        if (match) {
            form.setData((prev) => ({
                ...prev,
                container_number: upper,
                customer: match.customer || prev.customer,
                size: match.size || prev.size,
                grade: match.container_grade_name || match.grade || prev.grade,
                blok: match.blok || match.block || prev.blok,
                slot: match.slot || prev.slot,
                row: match.row || prev.row,
                tier: match.tier || prev.tier,
            }));
        } else {
            form.setData('container_number', upper);
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post('/gate/container/delivery', {
            preserveScroll: true,
        });
    };

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div>
                        <div className="fs-2xs fw-bold text-uppercase text-success">Level Gate • Gate-Out</div>
                        <h1 className="fs-3 fw-bold text-body mb-0">Input Delivery (Gate-Out)</h1>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Catat kontainer keluar dari area depo.</p>
                    </div>
                    <button
                        type="button"
                        onClick={() => window.goBackRealtime('/gate/container/delivery')}
                        className="btn bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                    >
                        <i className="fa-solid fa-arrow-left me-1"></i>
                        Kembali
                    </button>
                </div>

                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <form onSubmit={handleSubmit}>
                        <div className="p-3 p-md-4">
                            <div className="row g-3">
                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">No. Kontainer <span className="text-danger">*</span></label>
                                    <input
                                        list="gate-del-containers"
                                        required
                                        value={form.data.container_number}
                                        onChange={(e) => handleContainerChange(e.target.value)}
                                        className={`form-control font-monospace ${form.errors.container_number ? 'is-invalid' : ''}`}
                                        placeholder="Pilih atau ketik no. kontainer"
                                    />
                                    <datalist id="gate-del-containers">
                                        {activeContainers.map((c, idx) => (
                                            <option key={c.id || idx} value={c.container_number} />
                                        ))}
                                    </datalist>
                                    {form.errors.container_number && <div className="invalid-feedback d-block fs-2xs">{form.errors.container_number}</div>}
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Customer <span className="text-danger">*</span></label>
                                    <input
                                        list="gate-del-customers"
                                        required
                                        value={form.data.customer}
                                        onChange={(e) => form.setData('customer', e.target.value)}
                                        className={`form-control ${form.errors.customer ? 'is-invalid' : ''}`}
                                        placeholder="Customer"
                                    />
                                    <datalist id="gate-del-customers">
                                        {customersList.map((c, idx) => (
                                            <option key={idx} value={c} />
                                        ))}
                                    </datalist>
                                    {form.errors.customer && <div className="invalid-feedback d-block fs-2xs">{form.errors.customer}</div>}
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Nomor Polisi Truk <span className="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        required
                                        value={form.data.nomor_polisi}
                                        onChange={(e) => form.setData('nomor_polisi', e.target.value.toUpperCase())}
                                        className={`form-control font-monospace ${form.errors.nomor_polisi ? 'is-invalid' : ''}`}
                                        placeholder="Contoh: L 1234 AB"
                                    />
                                    {form.errors.nomor_polisi && <div className="invalid-feedback d-block fs-2xs">{form.errors.nomor_polisi}</div>}
                                </div>

                                <div className="col-12 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">Ukuran <span className="text-danger">*</span></label>
                                    <select
                                        value={form.data.size}
                                        onChange={(e) => form.setData('size', e.target.value)}
                                        className="form-select"
                                    >
                                        {sizes.length > 0 ? (
                                            sizes.map((s) => (
                                                <option key={s.container_size_id || s.code} value={s.code}>
                                                    {s.code} {s.name ? `- ${s.name}` : ''}
                                                </option>
                                            ))
                                        ) : (
                                            <>
                                                <option value="20GP">20GP</option>
                                                <option value="40GP">40GP</option>
                                                <option value="40HC">40HC</option>
                                            </>
                                        )}
                                    </select>
                                </div>

                                <div className="col-12 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">Status Muatan <span className="text-danger">*</span></label>
                                    <select
                                        value={form.data.status}
                                        onChange={(e) => form.setData('status', e.target.value)}
                                        className="form-select"
                                    >
                                        <option value="Empty">Empty (Kosong)</option>
                                        <option value="Full / Loaded">Full / Loaded (Isi)</option>
                                    </select>
                                </div>

                                <div className="col-12 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">
                                        {isFull ? 'No. DO' : 'No. RO'} <span className="text-danger">*</span>
                                    </label>
                                    {isFull ? (
                                        <input
                                            type="text"
                                            required
                                            value={form.data.do_number}
                                            onChange={(e) => form.setData('do_number', e.target.value.toUpperCase())}
                                            className={`form-control font-monospace ${form.errors.do_number ? 'is-invalid' : ''}`}
                                            placeholder="Masukkan No. DO"
                                        />
                                    ) : (
                                        <input
                                            type="text"
                                            required
                                            value={form.data.ro_number}
                                            onChange={(e) => form.setData('ro_number', e.target.value.toUpperCase())}
                                            className={`form-control font-monospace ${form.errors.ro_number ? 'is-invalid' : ''}`}
                                            placeholder="Masukkan No. RO"
                                        />
                                    )}
                                </div>

                                <div className="col-12 col-md-3">
                                    <label className="form-label fs-xs fw-semibold">
                                        No. Seal {isFull && <span className="text-danger">*</span>}
                                    </label>
                                    <input
                                        type="text"
                                        required={isFull}
                                        value={form.data.seal}
                                        onChange={(e) => form.setData('seal', e.target.value.toUpperCase())}
                                        className={`form-control font-monospace ${form.errors.seal ? 'is-invalid' : ''}`}
                                        placeholder="Opsional jika Empty"
                                    />
                                </div>

                                <div className="col-12 col-md-6">
                                    <label className="form-label fs-xs fw-semibold">Nama Supir</label>
                                    <input
                                        type="text"
                                        value={form.data.driver_name}
                                        onChange={(e) => form.setData('driver_name', e.target.value)}
                                        className="form-control"
                                        placeholder="Opsional"
                                    />
                                </div>

                                <div className="col-12 col-md-6">
                                    <label className="form-label fs-xs fw-semibold">Keterangan</label>
                                    <input
                                        type="text"
                                        value={form.data.remarks}
                                        onChange={(e) => form.setData('remarks', e.target.value)}
                                        className="form-control"
                                        placeholder="Catatan tambahan"
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex justify-content-end gap-2">
                            <button
                                type="button"
                                onClick={() => router.visit('/gate/container/delivery')}
                                className="btn btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                disabled={form.processing}
                                className="btn btn-success text-white rounded-3 px-4 py-2 fs-xs fw-semibold"
                            >
                                {form.processing ? 'Menyimpan...' : 'Simpan Delivery'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </GateLayout>
    );
}
