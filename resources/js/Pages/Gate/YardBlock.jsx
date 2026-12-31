import React, { useMemo, useState } from 'react';
import GateLayout from '../../Layouts/GateLayout';
import YardBlockSlotMap from '../../Components/YardBlockSlotMap';

export default function YardBlock({
    title = 'Detail Blok | Gate - Cipta Sinergi Sejahtera',
    blockKey = 'A',
    blockName = '-',
    slots = 4,
    rows = 6,
    maxTier = 4,
    slotMap = {},
    containers = [],
}) {
    const [searchQuery, setSearchQuery] = useState('');

    const filtered = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return containers;
        return containers.filter((c) =>
            [c.container_number, c.customer, c.size, c.slot, c.row, c.tier, c.status]
                .filter(Boolean)
                .join(' ')
                .toLowerCase()
        );
    }, [containers, searchQuery]);

    return (
        <GateLayout title={title}>
            <div className="bs-stack-4 w-100 pb-4">
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 p-md-4 shadow-sm d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
                    <div className="d-flex align-items-center gap-3">
                        <div className="w-10 h-10 rounded-3 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-center text-indigo flex-shrink-0">
                            <i className="fa-solid fa-cubes-stacked fs-5" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div className="fs-2xs fw-bold text-uppercase text-indigo">Kontainer</div>
                            <h1 className="fs-4 fw-bold text-body mb-0">{blockName}</h1>
                            <p className="fs-xs text-body-secondary mt-1 mb-0">
                                Daftar kontainer yang berada di {blockName}. Kontainer 40ft ke atas memakai 2 slot 20ft berurutan.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={() => window.goBackRealtime('/gate/container/yard')}
                        className="btn bg-body-tertiary border border-secondary-subtle text-body-secondary rounded-3 px-3 py-2 fs-xs fw-semibold"
                    >
                        <i className="fa-solid fa-arrow-left me-1"></i>
                        Kembali ke Daftar Blok
                    </button>
                </div>

                {/* Visual Slot x Row Map */}
                <div className="bg-body rounded-4 border border-secondary-subtle p-3 shadow-sm">
                    <div className="fs-xs fw-bold text-body mb-1">Denah Slot × Row ({blockName})</div>
                    <YardBlockSlotMap
                        blockKey={blockKey}
                        slots={slots}
                        rows={rows}
                        maxTier={maxTier}
                        slotMap={slotMap}
                    />
                </div>

                <div className="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                    <div className="p-3 border-bottom border-secondary-subtle d-flex align-items-center justify-content-between gap-2">
                        <div className="position-relative flex-grow-1" style={{ maxWidth: '360px' }}>
                            <i className="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 fs-xs text-body-secondary"></i>
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                placeholder="Cari no. kontainer, customer, slot..."
                                className="form-control form-control-sm ps-5 py-2 rounded-3 fs-xs"
                            />
                        </div>
                        <span className="badge surface-soft-indigo text-indigo fs-2xs fw-bold">
                            {filtered.length} Kontainer
                        </span>
                    </div>

                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0 fs-xs text-nowrap">
                            <thead className="bg-body-tertiary">
                                <tr>
                                    <th className="py-3 ps-3">No. Kontainer</th>
                                    <th className="py-3 px-3">Customer</th>
                                    <th className="py-3 px-3">Ukuran</th>
                                    <th className="py-3 px-3">Slot / Row / Tier</th>
                                    <th className="py-3 pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {filtered.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="text-center py-5 text-body-secondary">
                                            Tidak ada kontainer di blok ini.
                                        </td>
                                    </tr>
                                ) : (
                                    filtered.map((c, idx) => (
                                        <tr key={c.id || idx}>
                                            <td className="ps-3 fw-bold font-monospace text-indigo">{c.container_number || '-'}</td>
                                            <td className="px-3">{c.customer || '-'}</td>
                                            <td className="px-3">
                                                <span>{c.size || '-'}</span>
                                                {Number(c.slot_span) === 2 && (
                                                    <span className="ms-1 badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-2xs">
                                                        2 Slot
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-3 font-monospace">
                                                {Number(c.slot_span) === 2 && c.slot_end
                                                    ? `Slot ${c.slot}–${c.slot_end}`
                                                    : `Slot ${c.slot || '-'}`}{' '}
                                                / Row {c.row || '-'} / Tier {c.tier || '-'}
                                            </td>
                                            <td className="pe-3">
                                                <span className="badge surface-soft-cyan text-primary border border-info-subtle fs-2xs">
                                                    {c.status || '-'}
                                                </span>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </GateLayout>
    );
}
