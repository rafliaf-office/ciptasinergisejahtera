import React from 'react';

export default function YardBlockSlotMap({
    blockKey = 'A',
    slots = 4,
    rows = 6,
    maxTier = 4,
    slotMap = {},
    onCellClick,
}) {
    const safeSlots = Math.max(1, Math.min(30, Number(slots) || 4));
    const safeRows = Math.max(1, Math.min(30, Number(rows) || 6));
    const safeTier = Math.max(1, Number(maxTier) || 4);
    const map = slotMap && typeof slotMap === 'object' ? slotMap : {};

    const cells = [];
    for (let r = 1; r <= safeRows; r += 1) {
        for (let s = 1; s <= safeSlots; s += 1) {
            const coordKey = `${r}_${s}`;
            const entry = map[coordKey] || null;
            const count = Number(entry?.count || 0);
            const occupied = count > 0;
            const span = Number(entry?.span || 1);
            const ranges = Array.isArray(entry?.ranges) ? entry.ranges : [];
            const containers = Array.isArray(entry?.containers) ? entry.containers : [];
            const label = `R${r}S${s}`;
            const spanText = span >= 2 && ranges.length > 0 ? ` • 2 Slot (Slot ${ranges.join(', ')})` : '';
            const titleText = occupied
                ? `Blok ${blockKey} • Row ${r}, Slot ${s}${spanText} — ${count}/${safeTier} Tier (${containers.join(', ')})`
                : `Blok ${blockKey} • Row ${r}, Slot ${s} — Kosong (0/${safeTier} Tier)`;

            cells.push(
                <button
                    key={coordKey}
                    type="button"
                    title={titleText}
                    onClick={() => onCellClick?.(r, s, entry)}
                    className={`yard-slot-cell ${occupied ? 'is-occupied' : 'is-empty'}`}
                >
                    {label}
                </button>
            );
        }
    }

    return (
        <div className="yard-slot-map-box mt-2">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2" style={{ fontSize: '11px' }}>
                <div className="d-flex align-items-center gap-3 text-body-secondary fw-semibold">
                    <span className="d-inline-flex align-items-center gap-1">
                        <span className="yard-slot-swatch is-occupied" aria-hidden="true"></span>
                        Terisi
                    </span>
                    <span className="d-inline-flex align-items-center gap-1">
                        <span className="yard-slot-swatch is-empty" aria-hidden="true"></span>
                        Kosong
                    </span>
                </div>
                <span className="text-body-secondary font-monospace fw-semibold">
                    {safeSlots} Slot × {safeRows} Row • 40ft+ = 2 Slot
                </span>
            </div>

            <div className="yard-slot-map-scroll">
                <div
                    className="yard-slot-grid"
                    style={{ gridTemplateColumns: `repeat(${safeSlots}, minmax(38px, 1fr))` }}
                >
                    {cells}
                </div>
            </div>
        </div>
    );
}
