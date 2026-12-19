import React, { useMemo, useState } from 'react';
import { router } from '@inertiajs/react';
import GateLayout from '../../Layouts/GateLayout';

export default function Yard({
    title = 'Lihat Blok Yard | Gate - Cipta Sinergi Sejahtera',
    blocks = [],
}) {
    const [searchQuery, setSearchQuery] = useState('');

    const filteredBlocks = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return blocks;
        return blocks.filter((b) =>
            [b.name, b.code, b.yard_name, b.description]
                .filter(Boolean)
                .some((v) => String(v).toLowerCase().includes(q))
        );
    }, [blocks, searchQuery]);

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-3">
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-12 h-12 rounded-4 surface-soft-amber text-warning border border-warning-subtle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0">
                            <i className="fa-solid fa-border-all fs-4"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Level Gate • Blok Yard</div>
                            <h1 className="fs-3 fw-bold text-body mb-0">Lihat Blok &amp; Kapasitas Yard</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Pantau ketersediaan slot dan daftar kontainer pada setiap blok yard (mode hanya lihat).
                            </p>
                        </div>
                    </div>

                    <div className="position-relative" style={{ minWidth: '240px' }}>
                        <i className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"></i>
                        <input
                            type="text"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Cari blok..."
                            className="form-control form-control-sm ps-5 py-2 rounded-3 fs-xs"
                        />
                    </div>
                </div>

                {filteredBlocks.length === 0 ? (
                    <div className="bg-body rounded-4 border border-secondary-subtle p-5 text-center text-body-secondary fs-xs">
                        Belum ada data blok yard yang tersedia.
                    </div>
                ) : (
                    <div className="row g-3">
                        {filteredBlocks.map((b, idx) => {
                            const blockId = b.code || b.name || String(idx);
                            const cap = Number(b.capacity || b.max_capacity || 0);
                            const occ = Number(b.occupied || b.current_count || 0);
                            const pct = cap > 0 ? Math.min(100, Math.round((occ / cap) * 100)) : 0;

                            return (
                                <div key={blockId} className="col-12 col-sm-6 col-lg-4">
                                    <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div className="d-flex align-items-center justify-content-between mb-2">
                                                <span className="fs-sm fw-bold text-body">
                                                    {b.name || `Blok ${blockId}`}
                                                </span>
                                                <span className="badge surface-soft-indigo text-indigo fs-2xs">
                                                    {pct}% Terisi
                                                </span>
                                            </div>
                                            <div className="fs-xs text-body-secondary mb-2">
                                                Terisi: <strong className="text-body">{occ}</strong> / Kapasitas:{' '}
                                                <strong className="text-body">{cap || '-'}</strong>
                                            </div>
                                            <div className="progress mb-3" style={{ height: '6px' }}>
                                                <div
                                                    className={`progress-bar ${
                                                        pct >= 90 ? 'bg-danger' : pct >= 70 ? 'bg-warning' : 'bg-primary'
                                                    }`}
                                                    style={{ width: `${pct}%` }}
                                                />
                                            </div>
                                        </div>

                                        <button
                                            type="button"
                                            onClick={() => router.visit(`/gate/container/yard/block/${encodeURIComponent(b.code || b.name || blockId)}`)}
                                            className="btn btn-sm bg-body-tertiary border border-secondary-subtle text-indigo fw-semibold rounded-3 w-100 fs-xs"
                                        >
                                            <i className="fa-solid fa-eye me-1"></i>
                                            Lihat Detail Blok
                                        </button>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>
        </GateLayout>
    );
}
