import React from 'react';
import { router, useForm } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';

export default function ReceivingCreate({
    title = 'Input Receiving (Gate-In) | Gate - Cipta Sinergi Sejahtera',
    customersList = [],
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
        seal: '',
        driver_name: '',
        remarks: '',
    });

    const isFull = /full|load|muat/i.test(form.data.status);

    const handleSubmit = (e) => {
        e.preventDefault();
        form.post('/gate/container/receiving', {
            preserveScroll: true,
        });
    };

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div>
                        <div className="fs-2xs fw-bold text-uppercase text-indigo">Level Gate • Gate-In</div>
                        <h1 className="fs-3 fw-bold text-body mb-0">Input Receiving (Gate-In)</h1>
                        <p className="fs-xs text-body-secondary mt-1 mb-0">Catat kontainer masuk ke area depo.</p>
                    </div>
                    <button
                        type="button"
                        onClick={() => window.goBackRealtime('/gate/container/receiving')}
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
                                        type="text"
                                        required
                                        value={form.data.container_number}
                                        onChange={(e) => form.setData('container_number', e.target.value.toUpperCase())}
                                        className={`form-control font-monospace ${form.errors.container_number ? 'is-invalid' : ''}`}
                                        placeholder="Contoh: CSSU1234567"
                                    />
                                    {form.errors.container_number && <div className="invalid-feedback d-block fs-2xs">{form.errors.container_number}</div>}
                                </div>

                                <div className="col-12 col-md-4">
                                    <label className="form-label fs-xs fw-semibold">Customer <span className="text-danger">*</span></label>
                                    <input
                                        list="gate-rec-customers"
                                        required
                                        value={form.data.customer}
                                        onChange={(e) => form.setData('customer', e.target.value)}
                                        className={`form-control ${form.errors.customer ? 'is-invalid' : ''}`}
                                        placeholder="Pilih atau ketik customer"
                                    />
                                    <datalist id="gate-rec-customers">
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
                                    <label className="form-label fs-xs fw-semibold">Grade <span className="text-danger">*</span></label>
                                    <select
                                        value={form.data.grade}
                                        onChange={(e) => form.setData('grade', e.target.value)}
                                        className="form-select"
                                    >
                                        {grades.length > 0 ? (
                                            grades.map((g) => (
                                                <option key={g.container_grade_id || g.name} value={g.name}>
                                                    {g.name}
                                                </option>
                                            ))
                                        ) : (
                                            <>
                                                <option value="Grade A">Grade A</option>
                                                <option value="Grade B">Grade B</option>
                                                <option value="Grade C">Grade C</option>
                                            </>
                                        )}
                                    </select>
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
                                    {form.errors.seal && <div className="invalid-feedback d-block fs-2xs">{form.errors.seal}</div>}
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
                                        placeholder="Catatan kondisi atau tambahan"
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="px-3 px-md-4 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex justify-content-end gap-2">
                            <button
                                type="button"
                                onClick={() => router.visit('/gate/container/receiving')}
                                className="btn btn-outline-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                disabled={form.processing}
                                className="btn btn-indigo text-white rounded-3 px-4 py-2 fs-xs fw-semibold"
                            >
                                {form.processing ? 'Menyimpan...' : 'Simpan Receiving'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </GateLayout>
    );
}
