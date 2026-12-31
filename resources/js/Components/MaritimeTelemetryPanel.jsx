import React, { useEffect, useId, useMemo, useRef, useState } from 'react';
import { INDONESIA_POLYGONS } from '../Data/indonesiaGeo';

const SVG_W = 960;
const SVG_H = 540;
const LON_MIN = 93.2;
const LON_MAX = 142.8;
const LAT_MIN = -12.6;
const LAT_MAX = 7.6;

function project2D(lon, lat) {
    const x = ((lon - LON_MIN) / (LON_MAX - LON_MIN)) * SVG_W;
    const y = ((LAT_MAX - lat) / (LAT_MAX - LAT_MIN)) * SVG_H;
    return [x, y];
}

function getArcControlGeo(lon1, lat1, lon2, lat2) {
    const mx = (lon1 + lon2) / 2;
    const my = (lat1 + lat2) / 2;
    const dx = lon2 - lon1;
    const dy = lat2 - lat1;
    const dist = Math.hypot(dx, dy) || 1;
    let nx = -dy / dist;
    let ny = dx / dist;
    if (ny < 0) {
        nx = -nx;
        ny = -ny;
    }
    const lift = Math.min(2.4, dist * 0.22);
    return { lon: mx + nx * lift, lat: my + ny * lift };
}

function evalQuadGeo(lon1, lat1, lon2, lat2, t) {
    const ctrl = getArcControlGeo(lon1, lat1, lon2, lat2);
    const inv = 1 - t;
    return {
        lon: inv * inv * lon1 + 2 * inv * t * ctrl.lon + t * t * lon2,
        lat: inv * inv * lat1 + 2 * inv * t * ctrl.lat + t * t * lat2,
    };
}

function formatWibClock(dateObj) {
    try {
        const formatted = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
        }).format(dateObj);
        return `${formatted} WIB`;
    } catch {
        const pad = (n) => String(n).padStart(2, '0');
        return `${pad(dateObj.getHours())}.${pad(dateObj.getMinutes())}.${pad(dateObj.getSeconds())} WIB`;
    }
}

function clamp(val, min, max) {
    return Math.min(max, Math.max(min, val));
}

function offsetGeoByBearing(lon, lat, bearingDeg, distDeg) {
    const rad = (bearingDeg * Math.PI) / 180;
    return {
        lon: lon + Math.sin(rad) * distDeg,
        lat: lat + Math.cos(rad) * distDeg,
    };
}

function projectOrtho(lonDeg, latDeg, rotLonDeg, rotLatDeg, radius, cx, cy) {
    const deg = Math.PI / 180;
    const lam = lonDeg * deg;
    const phi = latDeg * deg;
    const lam0 = rotLonDeg * deg;
    const phi0 = rotLatDeg * deg;
    const dLam = lam - lam0;
    const cosPhi = Math.cos(phi);
    const sinPhi = Math.sin(phi);
    const cosPhi0 = Math.cos(phi0);
    const sinPhi0 = Math.sin(phi0);
    const cosC = sinPhi0 * sinPhi + cosPhi0 * cosPhi * Math.cos(dLam);
    return {
        x: cx + radius * cosPhi * Math.sin(dLam),
        y: cy - radius * (cosPhi0 * sinPhi - sinPhi0 * cosPhi * Math.cos(dLam)),
        visible: cosC > 0,
        depth: cosC,
    };
}

function GlobeCanvas({
    ports,
    portMap,
    routes,
    vessels,
    selectedPortId,
    zoom,
    animTimeSec,
    reducedMotion,
    onSelectPort,
    onSelectVessel,
}) {
    const canvasRef = useRef(null);
    const rotRef = useRef({ lon: 115.5, lat: -2.8 });
    const targetRotRef = useRef({ lon: 115.5, lat: -2.8 });
    const dragRef = useRef({ active: false, startX: 0, startY: 0, startLon: 115.5, startLat: -2.8, moved: false });
    const hitTargetsRef = useRef([]);
    const sizeRef = useRef({ w: 800, h: 480 });

    useEffect(() => {
        const port = portMap[selectedPortId];
        if (port) {
            targetRotRef.current = {
                lon: clamp(port.lon + 2.5, 95, 138),
                lat: clamp(port.lat * 0.65, -24, 24),
            };
        }
    }, [selectedPortId, portMap]);

    useEffect(() => {
        const canvas = canvasRef.current;
        if (!canvas) return undefined;

        const updateSize = () => {
            const rect = canvas.parentElement?.getBoundingClientRect();
            const w = Math.max(300, Math.round(rect?.width || 800));
            const h = Math.max(320, Math.round(rect?.height || 480));
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = Math.round(w * dpr);
            canvas.height = Math.round(h * dpr);
            sizeRef.current = { w, h, dpr };
        };

        updateSize();
        const ro = typeof ResizeObserver !== 'undefined' ? new ResizeObserver(updateSize) : null;
        if (ro && canvas.parentElement) ro.observe(canvas.parentElement);
        window.addEventListener('resize', updateSize);
        return () => {
            if (ro) ro.disconnect();
            window.removeEventListener('resize', updateSize);
        };
    }, []);

    useEffect(() => {
        const canvas = canvasRef.current;
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        // Smooth ease toward target rotation when not dragging
        if (!dragRef.current.active) {
            rotRef.current.lon += (targetRotRef.current.lon - rotRef.current.lon) * (reducedMotion ? 1 : 0.14);
            rotRef.current.lat += (targetRotRef.current.lat - rotRef.current.lat) * (reducedMotion ? 1 : 0.14);
        }

        const { w, h, dpr = 1 } = sizeRef.current;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, w, h);

        const cx = w * 0.5;
        const cy = h * 0.53;
        const radius = Math.min(w, h) * 0.56 * zoom;
        const rotLon = rotRef.current.lon;
        const rotLat = rotRef.current.lat;

        // Atmospheric glow
        const atmo = ctx.createRadialGradient(cx, cy, radius * 0.88, cx, cy, radius * 1.18);
        atmo.addColorStop(0, 'rgba(99, 102, 241, 0.24)');
        atmo.addColorStop(0.5, 'rgba(56, 48, 128, 0.12)');
        atmo.addColorStop(1, 'rgba(6, 7, 17, 0)');
        ctx.fillStyle = atmo;
        ctx.beginPath();
        ctx.arc(cx, cy, radius * 1.18, 0, Math.PI * 2);
        ctx.fill();

        // Ocean sphere fill
        const sphereGrad = ctx.createRadialGradient(cx - radius * 0.25, cy - radius * 0.25, radius * 0.1, cx, cy, radius);
        sphereGrad.addColorStop(0, '#14122b');
        sphereGrad.addColorStop(0.72, '#0a0b19');
        sphereGrad.addColorStop(1, '#060711');
        ctx.fillStyle = sphereGrad;
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.fill();

        // Clip globe interior
        ctx.save();
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.clip();

        // Subtle graticules
        ctx.strokeStyle = 'rgba(148, 163, 184, 0.10)';
        ctx.lineWidth = 0.75;
        for (let lon = -180; lon <= 180; lon += 15) {
            ctx.beginPath();
            let started = false;
            for (let lat = -75; lat <= 75; lat += 4) {
                const p = projectOrtho(lon, lat, rotLon, rotLat, radius, cx, cy);
                if (p.visible) {
                    if (!started) {
                        ctx.moveTo(p.x, p.y);
                        started = true;
                    } else {
                        ctx.lineTo(p.x, p.y);
                    }
                } else {
                    started = false;
                }
            }
            ctx.stroke();
        }
        for (let lat = -60; lat <= 60; lat += 15) {
            ctx.beginPath();
            let started = false;
            for (let lon = -180; lon <= 180; lon += 4) {
                const p = projectOrtho(lon, lat, rotLon, rotLat, radius, cx, cy);
                if (p.visible) {
                    if (!started) {
                        ctx.moveTo(p.x, p.y);
                        started = true;
                    } else {
                        ctx.lineTo(p.x, p.y);
                    }
                } else {
                    started = false;
                }
            }
            ctx.stroke();
        }

        // Real Indonesia coastlines
        ctx.fillStyle = '#1b1639';
        ctx.strokeStyle = 'rgba(143, 134, 212, 0.65)';
        ctx.lineWidth = 0.9;
        for (const ring of INDONESIA_POLYGONS) {
            ctx.beginPath();
            let anyVisible = false;
            let started = false;
            for (let i = 0; i < ring.length; i++) {
                const p = projectOrtho(ring[i][0], ring[i][1], rotLon, rotLat, radius, cx, cy);
                if (p.visible) {
                    anyVisible = true;
                    if (!started) {
                        ctx.moveTo(p.x, p.y);
                        started = true;
                    } else {
                        ctx.lineTo(p.x, p.y);
                    }
                } else {
                    started = false;
                }
            }
            if (anyVisible) {
                ctx.closePath();
                ctx.fill();
                ctx.stroke();
            }
        }

        // Elevated route arcs
        for (const rt of routes) {
            const p1 = portMap[rt.from];
            const p2 = portMap[rt.to];
            if (!p1 || !p2) continue;
            const active = rt.from === selectedPortId || rt.to === selectedPortId;
            ctx.beginPath();
            let started = false;
            const steps = 28;
            for (let s = 0; s <= steps; s++) {
                const t = s / steps;
                const g = evalQuadGeo(p1.lon, p1.lat, p2.lon, p2.lat, t);
                const lift = Math.sin(t * Math.PI) * 0.035;
                const pt = projectOrtho(g.lon, g.lat, rotLon, rotLat, radius * (1 + lift), cx, cy);
                if (pt.visible) {
                    if (!started) {
                        ctx.moveTo(pt.x, pt.y);
                        started = true;
                    } else {
                        ctx.lineTo(pt.x, pt.y);
                    }
                } else {
                    started = false;
                }
            }
            ctx.strokeStyle = active ? 'rgba(251, 191, 36, 0.55)' : 'rgba(196, 181, 253, 0.22)';
            ctx.lineWidth = active ? 1.5 : 0.9;
            ctx.stroke();
        }

        ctx.restore();

        // Rim stroke
        ctx.strokeStyle = 'rgba(129, 140, 248, 0.32)';
        ctx.lineWidth = 1.25;
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.stroke();

        const hits = [];

        // Port beacons
        for (const port of ports) {
            const pt = projectOrtho(port.lon, port.lat, rotLon, rotLat, radius, cx, cy);
            if (!pt.visible) continue;
            const isSelected = port.id === selectedPortId;
            const hasShips = (port.vessel_count || 0) > 0;
            const glowR = isSelected ? 22 : (hasShips ? 14 : 7);

            if (isSelected || hasShips) {
                const g = ctx.createRadialGradient(pt.x, pt.y, 1, pt.x, pt.y, glowR);
                g.addColorStop(0, isSelected ? 'rgba(254, 240, 138, 0.95)' : 'rgba(251, 191, 36, 0.7)');
                g.addColorStop(0.45, 'rgba(245, 158, 11, 0.28)');
                g.addColorStop(1, 'rgba(245, 158, 11, 0)');
                ctx.fillStyle = g;
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, glowR, 0, Math.PI * 2);
                ctx.fill();
            }

            ctx.fillStyle = isSelected ? '#fef08a' : (hasShips ? '#fbbf24' : '#c4b5fd');
            ctx.beginPath();
            ctx.arc(pt.x, pt.y, isSelected ? 4.2 : (hasShips ? 2.8 : 1.9), 0, Math.PI * 2);
            ctx.fill();

            if (isSelected) {
                ctx.font = '700 11px Inter, system-ui, sans-serif';
                ctx.fillStyle = '#f8fafc';
                ctx.fillText(port.name.toUpperCase(), pt.x + 11, pt.y + 4);
            }

            hits.push({ type: 'port', id: port.id, x: pt.x, y: pt.y, r: 12 });
        }

        // Sailing vessels with directional wake/comet trail
        for (const v of vessels) {
            if (v.status !== 'sailing') continue;
            const orig = portMap[v.origin_id];
            const dest = portMap[v.destination_id];

            let hLon = v.lon;
            let hLat = v.lat;
            const ptsGeo = [];

            if (v.is_live_ais && Number.isFinite(v.lat) && Number.isFinite(v.lon)) {
                const backBearing = ((Number(v.course_deg) || 0) + 180) % 360;
                const wakeLen = Math.min(2.6, Math.max(0.9, (Number(v.speed_knots) || 10) * 0.14));
                for (let s = 8; s >= 0; s--) {
                    ptsGeo.push(offsetGeoByBearing(hLon, hLat, backBearing, wakeLen * (s / 8)));
                }
            } else if (orig && dest) {
                const tHead = reducedMotion
                    ? v.progress
                    : (((animTimeSec / (v.cycle_sec || 44)) + (v.phase || 0)) % 1);
                const tTail = Math.max(0, tHead - 0.14);
                for (let s = 0; s <= 10; s++) {
                    const ts = tTail + (tHead - tTail) * (s / 10);
                    ptsGeo.push(evalQuadGeo(orig.lon, orig.lat, dest.lon, dest.lat, ts));
                }
                const head = ptsGeo[ptsGeo.length - 1];
                hLon = head.lon;
                hLat = head.lat;
            } else {
                continue;
            }

            ctx.beginPath();
            let started = false;
            for (const g of ptsGeo) {
                const lift = v.is_live_ais ? 0.01 : 0.03;
                const pt = projectOrtho(g.lon, g.lat, rotLon, rotLat, radius * (1 + lift), cx, cy);
                if (pt.visible) {
                    if (!started) {
                        ctx.moveTo(pt.x, pt.y);
                        started = true;
                    } else {
                        ctx.lineTo(pt.x, pt.y);
                    }
                }
            }
            ctx.strokeStyle = v.is_live_ais ? 'rgba(52, 211, 153, 0.9)' : 'rgba(244, 114, 182, 0.85)';
            ctx.lineWidth = 2;
            ctx.stroke();

            const hLift = v.is_live_ais ? 0.01 : 0.03;
            const hPt = projectOrtho(hLon, hLat, rotLon, rotLat, radius * (1 + hLift), cx, cy);
            if (hPt.visible) {
                ctx.fillStyle = '#ffffff';
                ctx.beginPath();
                ctx.arc(hPt.x, hPt.y, 2.8, 0, Math.PI * 2);
                ctx.fill();
                hits.push({ type: 'vessel', id: v.id, x: hPt.x, y: hPt.y, r: 11 });
            }
        }

        hitTargetsRef.current = hits;
    }, [ports, portMap, routes, vessels, selectedPortId, zoom, animTimeSec, reducedMotion]);

    const handlePointerDown = (e) => {
        dragRef.current = {
            active: true,
            startX: e.clientX,
            startY: e.clientY,
            startLon: rotRef.current.lon,
            startLat: rotRef.current.lat,
            moved: false,
        };
        e.currentTarget.setPointerCapture?.(e.pointerId);
    };

    const handlePointerMove = (e) => {
        if (!dragRef.current.active) return;
        const dx = e.clientX - dragRef.current.startX;
        const dy = e.clientY - dragRef.current.startY;
        if (Math.hypot(dx, dy) > 4) dragRef.current.moved = true;
        const nextLon = clamp(dragRef.current.startLon - dx * 0.22, 60, 175);
        const nextLat = clamp(dragRef.current.startLat + dy * 0.22, -45, 45);
        rotRef.current = { lon: nextLon, lat: nextLat };
        targetRotRef.current = { lon: nextLon, lat: nextLat };
    };

    const handlePointerUp = (e) => {
        const wasMoved = dragRef.current.moved;
        dragRef.current.active = false;
        e.currentTarget.releasePointerCapture?.(e.pointerId);
        if (!wasMoved && canvasRef.current) {
            const rect = canvasRef.current.getBoundingClientRect();
            const px = e.clientX - rect.left;
            const py = e.clientY - rect.top;
            const hit = hitTargetsRef.current.find((t) => Math.hypot(t.x - px, t.y - py) <= t.r);
            if (hit?.type === 'vessel') onSelectVessel(hit.id);
            else if (hit?.type === 'port') onSelectPort(hit.id);
        }
    };

    return (
        <canvas
            ref={canvasRef}
            className="mt-globe-canvas"
            role="img"
            aria-label="Globe 3D pelacakan kapal di perairan Indonesia"
            onPointerDown={handlePointerDown}
            onPointerMove={handlePointerMove}
            onPointerUp={handlePointerUp}
            onPointerCancel={handlePointerUp}
        />
    );
}

const ID_MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const LIVE_CACHE_KEY = 'iconline_ais_live_v1';
const NAVSTAT_LABELS = {
    0: 'Under way using engine',
    1: 'At anchor',
    2: 'Not under command',
    3: 'Restricted manoeuvrability',
    4: 'Constrained by draught',
    5: 'Moored',
    6: 'Aground',
    7: 'Engaged in fishing',
    8: 'Under way sailing',
    15: 'Not defined',
};

function formatIndonesianWib(dateObj) {
    try {
        const parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Jakarta',
            day: '2-digit',
            month: 'numeric',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
        }).formatToParts(dateObj);
        const map = {};
        for (const pt of parts) map[pt.type] = pt.value;
        const mon = ID_MONTHS[Number(map.month) - 1] || map.month;
        return `${map.day} ${mon} ${map.year}, ${map.hour}.${map.minute}.${map.second} WIB`;
    } catch {
        return formatWibClock(dateObj);
    }
}

function haversineKm(lat1, lon1, lat2, lon2) {
    const R = 6371;
    const toRad = (d) => (d * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLon = toRad(lon2 - lon1);
    const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function findNearestPort(lat, lon, portsMeta) {
    let best = portsMeta[0] || null;
    let bestDist = Infinity;
    for (const p of portsMeta) {
        const d = haversineKm(lat, lon, Number(p.lat), Number(p.lon));
        if (d < bestDist) {
            bestDist = d;
            best = p;
        }
    }
    return { port: best, distanceKm: bestDist };
}

function matchPortByAlias(raw, portsMeta) {
    const clean = String(raw || '').toUpperCase().replace(/[^A-Z0-9\s]/g, ' ').replace(/\s+/g, ' ').trim();
    if (!clean || clean === '-') return null;
    for (const p of portsMeta) {
        const aliases = Array.isArray(p.aliases) ? p.aliases : [p.name.toUpperCase(), p.code];
        for (const alias of aliases) {
            if (clean === alias || clean.includes(alias)) return p;
        }
    }
    return null;
}

function getCsrfToken() {
    const meta = document.querySelector?.('meta[name="csrf-token"]');
    if (meta?.content) return meta.content;
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
}

function readLocalAisCache() {
    try {
        const raw = window.localStorage?.getItem(LIVE_CACHE_KEY);
        if (!raw) return {};
        const parsed = JSON.parse(raw);
        if (!parsed || typeof parsed !== 'object') return {};
        const now = Date.now();
        const fresh = {};
        for (const [mmsi, rec] of Object.entries(parsed)) {
            if (rec && typeof rec === 'object' && (!rec._savedAt || now - rec._savedAt < 86400000)) {
                fresh[mmsi] = rec;
            }
        }
        return fresh;
    } catch {
        return {};
    }
}

function writeLocalAisCache(map) {
    try {
        window.localStorage?.setItem(LIVE_CACHE_KEY, JSON.stringify(map));
    } catch {
        // Ignore storage quota / privacy mode errors
    }
}

function applyLiveRecordsToSnapshot(snapshot, recordsByMmsi) {
    if (!snapshot || !Array.isArray(snapshot.vessels) || !recordsByMmsi) return snapshot;
    const portsMeta = Array.isArray(snapshot.ports_meta) && snapshot.ports_meta.length > 0
        ? snapshot.ports_meta
        : (snapshot.ports || []);
    const counts = {};
    for (const p of (snapshot.ports || [])) counts[p.id] = 0;

    let liveCount = 0;
    const updatedVessels = snapshot.vessels.map((v) => {
        const mmsi = String(v.mmsi || '');
        const rec = recordsByMmsi[mmsi];
        if (!rec || !Number.isFinite(rec.lat) || !Number.isFinite(rec.lon)) {
            if (v.is_live_ais) liveCount++;
            if (v.status === 'docked' && v.port_id && v.port_id in counts) {
                counts[v.port_id]++;
            }
            return v;
        }

        liveCount++;
        const lat = Number(Number(rec.lat).toFixed(4));
        const lon = Number(Number(rec.lon).toFixed(4));
        const speed = Number.isFinite(rec.speed) ? Number(Number(rec.speed).toFixed(1)) : v.speed_knots;
        const course = Number.isFinite(rec.course) ? Math.round(rec.course) : v.course_deg;
        const navCode = Number.isFinite(rec.navstat_code) ? Number(rec.navstat_code) : null;
        const navStatus = rec.nav_status || (navCode !== null ? (NAVSTAT_LABELS[navCode] || '') : v.nav_status);

        const nearest = findNearestPort(lat, lon, portsMeta);
        const isMooredOrAnchored = navCode === 1 || navCode === 5 || /moor|anchor|berth/i.test(String(navStatus || ''));
        const isDocked = nearest.port && (isMooredOrAnchored || speed < 1.0) && nearest.distanceKm <= 45;
        const destPort = matchPortByAlias(rec.destination, portsMeta);
        const origPort = matchPortByAlias(rec.last_port, portsMeta);

        const portId = isDocked ? nearest.port.id : null;
        if (isDocked && portId in counts) counts[portId]++;

        const tsDate = rec.timestamp ? new Date(rec.timestamp) : new Date();
        const validDate = Number.isNaN(tsDate.getTime()) ? new Date() : tsDate;

        return {
            ...v,
            name: rec.name || v.name,
            imo_number: rec.imo ? `IMO ${rec.imo}` : v.imo_number,
            origin_id: origPort ? origPort.id : v.origin_id,
            origin_name: origPort ? origPort.name : v.origin_name,
            origin_code: origPort ? origPort.code : v.origin_code,
            destination_id: destPort ? destPort.id : (isDocked ? nearest.port.id : v.destination_id),
            destination_name: destPort ? destPort.name : (isDocked ? nearest.port.name : v.destination_name),
            destination_code: destPort ? destPort.code : (isDocked ? nearest.port.code : v.destination_code),
            raw_destination: rec.destination || v.raw_destination,
            port_id: portId,
            status: isDocked ? 'docked' : 'sailing',
            status_label: isDocked ? 'Docked / Sandar' : 'Under Way',
            nav_status: navStatus || (isDocked ? 'Moored' : 'Under way using engine'),
            activity_phase: isDocked ? 'DISCHARGE' : 'DEPARTURE',
            milestone: isDocked ? 'ARRIVAL_POD' : null,
            activity_at_wib: formatIndonesianWib(validDate),
            is_live_ais: true,
            lat,
            lon,
            speed_knots: speed,
            course_deg: course,
        };
    });

    const updatedPorts = (snapshot.ports || []).map((p) => ({
        ...p,
        vessel_count: counts[p.id] ?? p.vessel_count,
    }));

    return {
        ...snapshot,
        is_live: liveCount > 0 || snapshot.is_live,
        is_live_ais: liveCount > 0 || snapshot.is_live_ais,
        live_vessel_count: liveCount,
        ports: updatedPorts,
        vessels: updatedVessels,
    };
}

export default function MaritimeTelemetryPanel({
    initialData = null,
    endpointBase = '/super/maritime-telemetry',
}) {
    const uid = useId().replace(/[^a-zA-Z0-9_-]/g, '');
    const [telemetry, setTelemetry] = useState(() => {
        if (!initialData || typeof window === 'undefined') return initialData;
        const cached = readLocalAisCache();
        return Object.keys(cached).length > 0
            ? applyLiveRecordsToSnapshot(initialData, cached)
            : initialData;
    });
    const [viewMode, setViewMode] = useState('2d');
    const [selectedPortId, setSelectedPortId] = useState(initialData?.default_port || 'jakarta');
    const [selectedVesselId, setSelectedVesselId] = useState(null);
    const [showPortOverlay, setShowPortOverlay] = useState(true);
    const [zoom, setZoom] = useState(1);
    const [pan, setPan] = useState({ x: 0, y: 0 });
    const [clockWib, setClockWib] = useState(() => initialData?.updated_at_wib || formatWibClock(new Date()));
    const [animTimeSec, setAnimTimeSec] = useState(() => Date.now() / 1000);
    const [reducedMotion, setReducedMotion] = useState(false);
    const [wsState, setWsState] = useState('idle');

    const drag2DRef = useRef({ active: false, startX: 0, startY: 0, panX: 0, panY: 0 });
    const liveRecordsRef = useRef({});
    const dirtyIngestRef = useRef({});
    const streamCfg = initialData?.browser_stream;
    const mmsiListKey = useMemo(
        () => (initialData?.vessels || []).map((v) => String(v.mmsi || '')).filter(Boolean).join(','),
        [initialData]
    );

    // Hydrate ref once from localStorage
    useEffect(() => {
        liveRecordsRef.current = readLocalAisCache();
    }, []);

    // Respect prefers-reduced-motion
    useEffect(() => {
        if (typeof window === 'undefined' || !window.matchMedia) return undefined;
        const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
        setReducedMotion(mq.matches);
        const onChange = (evt) => setReducedMotion(evt.matches);
        mq.addEventListener?.('change', onChange);
        return () => mq.removeEventListener?.('change', onChange);
    }, []);

    // Live 1s WIB clock
    useEffect(() => {
        const id = window.setInterval(() => {
            setClockWib(formatWibClock(new Date()));
        }, 1000);
        return () => window.clearInterval(id);
    }, []);

    // Native browser WebSocket stream for free real-time Open Waters AIS (no API key needed)
    useEffect(() => {
        if (typeof window === 'undefined' || typeof WebSocket === 'undefined') return undefined;
        if (!streamCfg?.enabled || !streamCfg?.url || !mmsiListKey) return undefined;

        const mmsis = mmsiListKey.split(',').filter(Boolean);
        const allowedSet = new Set(mmsis);
        const maxPerConn = Math.max(1, Math.min(10, Number(streamCfg.max_mmsi_per_conn || 10)));
        const chunks = [];
        for (let i = 0; i < mmsis.length; i += maxPerConn) {
            chunks.push(mmsis.slice(i, i + maxPerConn).map((m) => Number(m)).filter(Number.isFinite));
        }

        let disposed = false;
        const sockets = [];
        const retryTimers = [];
        let openCount = 0;
        let retryDelay = 5000;

        const ingestTimer = window.setInterval(() => {
            const batch = Object.values(dirtyIngestRef.current);
            if (batch.length === 0) return;
            dirtyIngestRef.current = {};
            const csrf = getCsrfToken();
            fetch(`${endpointBase}/ingest`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf, 'X-XSRF-TOKEN': csrf } : {}),
                },
                body: JSON.stringify({ records: batch.slice(0, 30) }),
            }).catch(() => {});
        }, 5000);

        const connectChunk = (chunk, idx) => {
            if (disposed) return;
            setWsState((prev) => (prev === 'connected' ? 'connected' : 'connecting'));
            let ws;
            try {
                ws = new WebSocket(streamCfg.url);
            } catch {
                setWsState('reconnecting');
                retryTimers[idx] = window.setTimeout(() => connectChunk(chunk, idx), retryDelay);
                return;
            }
            sockets[idx] = ws;

            ws.onopen = () => {
                if (disposed) {
                    ws.close();
                    return;
                }
                openCount++;
                retryDelay = 5000;
                setWsState('connected');
                try {
                    ws.send(JSON.stringify({ type: 'subscribe', mmsi: chunk }));
                } catch {
                    // Ignore transient send error
                }
            };

            ws.onmessage = (evt) => {
                if (disposed) return;
                let data;
                try {
                    data = JSON.parse(String(evt.data));
                } catch {
                    return;
                }
                if (!data || data.type !== 'event') return;
                const mmsi = String(data.mmsi || '');
                if (!allowedSet.has(mmsi)) return;

                const msg = data.message && typeof data.message === 'object' ? data.message : {};
                const prev = liveRecordsRef.current[mmsi] || { mmsi };
                const merged = { ...prev, mmsi, _savedAt: Date.now() };

                const lat = Number.isFinite(data.lat) ? data.lat : (Number.isFinite(msg.Latitude) ? msg.Latitude : null);
                const lon = Number.isFinite(data.lon) ? data.lon : (Number.isFinite(msg.Longitude) ? msg.Longitude : null);
                if (lat !== null) merged.lat = lat;
                if (lon !== null) merged.lon = lon;
                if (data.time || data.position_at) merged.timestamp = data.time || data.position_at;

                if (data.msg_type === 'PositionReport') {
                    if (Number.isFinite(msg.Sog)) merged.speed = msg.Sog;
                    if (Number.isFinite(msg.Cog)) merged.course = msg.Cog;
                    else if (Number.isFinite(msg.TrueHeading) && msg.TrueHeading <= 360) merged.course = msg.TrueHeading;
                    if (Number.isFinite(msg.NavigationalStatus)) merged.navstat_code = msg.NavigationalStatus;
                } else if (data.msg_type === 'ShipStaticData') {
                    if (msg.ImoNumber && String(msg.ImoNumber) !== '0') merged.imo = String(msg.ImoNumber);
                    if (msg.Name && String(msg.Name).trim()) merged.name = String(msg.Name).trim();
                    if (msg.Destination && String(msg.Destination).trim()) merged.destination = String(msg.Destination).trim();
                }

                liveRecordsRef.current[mmsi] = merged;
                const { _savedAt, ...cleanForApi } = merged;
                dirtyIngestRef.current[mmsi] = cleanForApi;
                writeLocalAisCache(liveRecordsRef.current);

                setTelemetry((curr) => applyLiveRecordsToSnapshot(curr, { [mmsi]: merged }));
            };

            ws.onclose = () => {
                openCount = Math.max(0, openCount - 1);
                if (disposed) return;
                if (openCount === 0) setWsState('reconnecting');
                retryTimers[idx] = window.setTimeout(() => connectChunk(chunk, idx), retryDelay);
                retryDelay = Math.min(30000, retryDelay * 2);
            };

            ws.onerror = () => {
                try { ws.close(); } catch {}
            };
        };

        chunks.forEach((chunk, idx) => connectChunk(chunk, idx));

        return () => {
            disposed = true;
            window.clearInterval(ingestTimer);
            retryTimers.forEach((t) => window.clearTimeout(t));
            sockets.forEach((ws) => {
                try { ws?.close(); } catch {}
            });
        };
    }, [streamCfg?.enabled, streamCfg?.url, streamCfg?.max_mmsi_per_conn, mmsiListKey, endpointBase]);

    // Poll backend telemetry snapshot every 15s (preserving fresher local WebSocket fixes)
    useEffect(() => {
        const controller = new AbortController();
        const poll = async () => {
            try {
                const res = await fetch(endpointBase, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!res.ok) return;
                const json = await res.json();
                if (json && Array.isArray(json.ports) && Array.isArray(json.vessels)) {
                    const localFixes = liveRecordsRef.current;
                    setTelemetry(
                        Object.keys(localFixes).length > 0 && json.browser_stream?.enabled
                            ? applyLiveRecordsToSnapshot(json, localFixes)
                            : json
                    );
                }
            } catch {
                // Silent ignore on abort or transient network drop
            }
        };
        const timer = window.setInterval(poll, 15000);
        return () => {
            controller.abort();
            window.clearInterval(timer);
        };
    }, [endpointBase]);

    // Smooth vessel animation ticker
    useEffect(() => {
        if (reducedMotion) return undefined;
        let rafId = 0;
        let lastEmit = 0;
        const tick = (now) => {
            if (now - lastEmit >= 50) {
                setAnimTimeSec(Date.now() / 1000);
                lastEmit = now;
            }
            rafId = window.requestAnimationFrame(tick);
        };
        rafId = window.requestAnimationFrame(tick);
        return () => window.cancelAnimationFrame(rafId);
    }, [reducedMotion]);

    const ports = telemetry?.ports || [];
    const routes = telemetry?.routes || [];
    const vessels = telemetry?.vessels || [];

    const portMap = useMemo(() => {
        const map = {};
        for (const p of ports) map[p.id] = p;
        return map;
    }, [ports]);

    const activePort = portMap[selectedPortId] || ports[0] || { id: 'jakarta', name: 'Jakarta', vessel_count: 0 };

    const selectedVessel = useMemo(
        () => vessels.find((v) => v.id === selectedVesselId) || null,
        [vessels, selectedVesselId]
    );

    const activePortVessels = useMemo(() => {
        const docked = vessels.filter((v) => v.status === 'docked' && v.port_id === selectedPortId);
        if (docked.length > 0) return docked;
        return vessels.filter((v) => v.status === 'sailing' && v.destination_id === selectedPortId);
    }, [vessels, selectedPortId]);

    const sortedRouteVessels = useMemo(() => {
        return [...vessels].sort((a, b) =>
            String(a.name || '').localeCompare(String(b.name || ''), 'id', { sensitivity: 'base' })
        );
    }, [vessels]);

    const handleEscReset = () => {
        setShowPortOverlay(false);
        setSelectedVesselId(null);
        setZoom(1);
        setPan({ x: 0, y: 0 });
    };

    useEffect(() => {
        const onKeyDown = (e) => {
            if (e.key === 'Escape') {
                setShowPortOverlay(false);
                setSelectedVesselId(null);
                setZoom(1);
                setPan({ x: 0, y: 0 });
            }
        };
        window.addEventListener('keydown', onKeyDown);
        return () => window.removeEventListener('keydown', onKeyDown);
    }, []);

    // Precompute SVG coastline paths once
    const landPaths = useMemo(() => {
        return INDONESIA_POLYGONS.map((ring) => {
            let d = '';
            for (let i = 0; i < ring.length; i++) {
                const [x, y] = project2D(ring[i][0], ring[i][1]);
                d += i === 0 ? `M${x.toFixed(1)},${y.toFixed(1)}` : `L${x.toFixed(1)},${y.toFixed(1)}`;
            }
            return d + 'Z';
        });
    }, []);

    // Precompute SVG route Bezier paths
    const routeShapes = useMemo(() => {
        return routes
            .map((rt, idx) => {
                const p1 = portMap[rt.from];
                const p2 = portMap[rt.to];
                if (!p1 || !p2) return null;
                const [x1, y1] = project2D(p1.lon, p1.lat);
                const ctrl = getArcControlGeo(p1.lon, p1.lat, p2.lon, p2.lat);
                const [cx, cy] = project2D(ctrl.lon, ctrl.lat);
                const [x2, y2] = project2D(p2.lon, p2.lat);
                const isActive = rt.from === selectedPortId || rt.to === selectedPortId;
                return {
                    key: `${rt.from}-${rt.to}-${idx}`,
                    d: `M${x1.toFixed(1)},${y1.toFixed(1)} Q${cx.toFixed(1)},${cy.toFixed(1)} ${x2.toFixed(1)},${y2.toFixed(1)}`,
                    isActive,
                };
            })
            .filter(Boolean);
    }, [routes, portMap, selectedPortId]);

    const handleSelectPort = (portId) => {
        setSelectedPortId(portId);
        setSelectedVesselId(null);
        setShowPortOverlay(true);
    };

    const handlePortMarkerClick = (portId) => {
        setSelectedPortId(portId);
        setSelectedVesselId(null);
        setShowPortOverlay(true);
    };

    const handleSelectRouteVessel = (vessel) => {
        if (vessel.status === 'docked' && vessel.port_id) {
            setSelectedPortId(vessel.port_id);
            setSelectedVesselId(vessel.id);
            setShowPortOverlay(true);
        } else {
            if (vessel.destination_id) {
                setSelectedPortId(vessel.destination_id);
            }
            setSelectedVesselId(vessel.id);
            setShowPortOverlay(false);
        }
    };

    const handleZoomIn = () => setZoom((z) => Number(clamp(z + 0.35, 0.85, 3.2).toFixed(2)));
    const handleZoomOut = () => setZoom((z) => Number(clamp(z - 0.35, 0.85, 3.2).toFixed(2)));
    const handleResetView = () => {
        setZoom(1);
        setPan({ x: 0, y: 0 });
    };

    const onSvgPointerDown = (e) => {
        if (e.target.closest?.('[data-mt-interactive="true"]')) return;
        drag2DRef.current = { active: true, startX: e.clientX, startY: e.clientY, panX: pan.x, panY: pan.y };
        e.currentTarget.setPointerCapture?.(e.pointerId);
    };

    const onSvgPointerMove = (e) => {
        if (!drag2DRef.current.active) return;
        const dx = e.clientX - drag2DRef.current.startX;
        const dy = e.clientY - drag2DRef.current.startY;
        const limit = 260 * zoom;
        setPan({
            x: clamp(drag2DRef.current.panX + dx, -limit, limit),
            y: clamp(drag2DRef.current.panY + dy, -limit * 0.7, limit * 0.7),
        });
    };

    const onSvgPointerUp = (e) => {
        drag2DRef.current.active = false;
        e.currentTarget.releasePointerCapture?.(e.pointerId);
    };

    const viewTransform = `translate(${SVG_W / 2 + pan.x}, ${SVG_H / 2 + pan.y}) scale(${zoom}) translate(${-SVG_W / 2}, ${-SVG_H / 2})`;
    const dotPatternId = `mt-dots-${uid}`;
    const landClipId = `mt-land-clip-${uid}`;
    const amberGlowId = `mt-amber-glow-${uid}`;
    const amberGlowSoftId = `mt-amber-soft-${uid}`;

    if (!telemetry) return null;

    return (
        <section className="mt-card" aria-label="Maritime Telemetry ICON Vessel">
            <div className="mt-grid">
                {/* Left Interactive Map / 3D Globe Pane */}
                <div className="mt-map-pane">
                    {/* Top-Left Breadcrumb Pill */}
                    <div className="mt-hud-top-left">
                        <div className="mt-pill">
                            <span className="mt-pill-dot" aria-hidden="true"></span>
                            <span>Indonesia</span>
                            <span className="mt-pill-muted" aria-hidden="true">/</span>
                            <span className="fw-semibold text-white">{activePort.name}</span>
                        </div>
                    </div>

                    {/* Top-Right Mode Switch & Active Port Badge */}
                    <div className="mt-hud-top-right">
                        <div className="mt-mode-group" role="group" aria-label="Mode tampilan peta">
                            <button
                                type="button"
                                className={`mt-mode-btn ${viewMode === '2d' ? 'is-active' : ''}`}
                                aria-pressed={viewMode === '2d'}
                                onClick={() => setViewMode('2d')}
                            >
                                PETA 2D
                            </button>
                            <button
                                type="button"
                                className={`mt-mode-btn ${viewMode === '3d' ? 'is-active' : ''}`}
                                aria-pressed={viewMode === '3d'}
                                onClick={() => setViewMode('3d')}
                            >
                                GLOBE 3D
                            </button>
                        </div>
                        <div className="mt-pill mt-port-badge">
                            <span>PORT:</span>
                            <strong>{activePort.name.toUpperCase()}</strong>
                        </div>
                    </div>

                    {/* Bottom-Right Zoom Controls */}
                    <div className="mt-zoom-stack" role="group" aria-label="Kontrol zoom peta">
                        <button type="button" className="mt-zoom-btn" aria-label="Perbesar peta" onClick={handleZoomIn}>
                            +
                        </button>
                        <button type="button" className="mt-zoom-btn" aria-label="Perkecil peta" onClick={handleZoomOut}>
                            &minus;
                        </button>
                        <button type="button" className="mt-zoom-btn is-reset" aria-label="Reset zoom dan posisi" onClick={handleResetView}>
                            {zoom === 1 ? '1x' : `${zoom.toFixed(1)}x`}
                        </button>
                    </div>

                    {/* Bottom-Left: Sailing Vessel Inspector OR Floating "Kapal · {Port}" Card */}
                    {selectedVessel && selectedVessel.status === 'sailing' ? (
                        <div className="mt-inspector" role="region" aria-label={`Detail kapal ${selectedVessel.name}`}>
                            <div className="d-flex align-items-start justify-content-between gap-2">
                                <div>
                                    <div className="fw-bold text-white" style={{ fontSize: '0.85rem' }}>
                                        {selectedVessel.name}
                                    </div>
                                    <div style={{ fontSize: '0.68rem', color: '#cbd5e1', fontFamily: 'var(--bs-font-monospace)' }}>
                                        {selectedVessel.imo_number} • MMSI {selectedVessel.mmsi}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    className="mt-inspector-close"
                                    aria-label="Tutup detail kapal"
                                    onClick={() => {
                                        setSelectedVesselId(null);
                                        setShowPortOverlay(true);
                                    }}
                                >
                                    &times;
                                </button>
                            </div>
                            <div className="mt-inspector-grid">
                                <div>
                                    <span className="mt-inspector-label">Status</span>
                                    <span className="mt-inspector-value" style={{ color: '#fde68a' }}>
                                        {selectedVessel.activity_phase || 'DEPARTURE'}
                                    </span>
                                </div>
                                <div>
                                    <span className="mt-inspector-label">Rute</span>
                                    <span className="mt-inspector-value">
                                        {selectedVessel.origin_name} &rarr; {selectedVessel.destination_name}
                                    </span>
                                </div>
                                <div>
                                    <span className="mt-inspector-label">Kecepatan / Arah</span>
                                    <span className="mt-inspector-value">
                                        {selectedVessel.speed_knots} kn • {selectedVessel.course_deg}&deg;
                                    </span>
                                </div>
                                <div>
                                    <span className="mt-inspector-label">Koordinat AIS</span>
                                    <span className="mt-inspector-value" style={{ fontSize: '0.67rem' }}>
                                        {Number(selectedVessel.lat).toFixed(3)}, {Number(selectedVessel.lon).toFixed(3)}
                                    </span>
                                </div>
                                <div style={{ gridColumn: '1 / -1' }}>
                                    <span className="mt-inspector-label">Nav Status</span>
                                    <span className="mt-inspector-value" style={{ fontSize: '0.67rem' }}>
                                        {selectedVessel.nav_status || selectedVessel.status_label}
                                    </span>
                                </div>
                            </div>
                        </div>
                    ) : showPortOverlay ? (
                        <div className="mt-port-overlay" role="region" aria-label={`Daftar kapal di ${activePort.name}`}>
                            <div className="mt-port-overlay-head">
                                <h3 className="mt-port-overlay-title">Kapal &middot; {activePort.name}</h3>
                                <button
                                    type="button"
                                    className="mt-reset-btn"
                                    onClick={handleEscReset}
                                >
                                    Esc &middot; Reset
                                </button>
                            </div>
                            <div className="mt-port-overlay-list">
                                {activePortVessels.length === 0 ? (
                                    <div className="mt-port-empty">
                                        Tidak ada kapal di lokasi {activePort.name}.
                                    </div>
                                ) : (
                                    activePortVessels.map((v) => {
                                        const isActiveItem = v.id === selectedVesselId;
                                        return (
                                            <button
                                                key={v.id}
                                                type="button"
                                                className={`mt-port-vessel-item ${isActiveItem ? 'is-active' : ''}`}
                                                onClick={() => setSelectedVesselId(v.id)}
                                            >
                                                <div className="mt-route-card-head">
                                                    <span className="mt-vessel-name">{v.name}</span>
                                                    <span className="mt-port-phase-text">
                                                        {v.activity_phase || (v.status === 'docked' ? 'DISCHARGE' : 'DEPARTURE')}
                                                    </span>
                                                </div>
                                                <div className="mt-vessel-route">
                                                    {v.origin_name} &rarr; {v.destination_name}
                                                </div>
                                                {v.milestone && (
                                                    <div className="mt-vessel-milestone">{v.milestone}</div>
                                                )}
                                                <div className="mt-vessel-time">
                                                    {v.activity_at_wib || v.eta_wib}
                                                </div>
                                            </button>
                                        );
                                    })
                                )}
                            </div>
                        </div>
                    ) : null}

                    {/* Map Visualization */}
                    {viewMode === '2d' ? (
                        <svg
                            viewBox={`0 0 ${SVG_W} ${SVG_H}`}
                            preserveAspectRatio="xMidYMid meet"
                            className="mt-map-svg"
                            role="img"
                            aria-label="Peta 2D pelacakan kapal di kepulauan Indonesia"
                            onPointerDown={onSvgPointerDown}
                            onPointerMove={onSvgPointerMove}
                            onPointerUp={onSvgPointerUp}
                            onPointerCancel={onSvgPointerUp}
                        >
                            <defs>
                                <pattern id={dotPatternId} width="10" height="10" patternUnits="userSpaceOnUse">
                                    <circle cx="5" cy="5" r="0.95" fill="rgba(180, 168, 255, 0.24)" />
                                </pattern>
                                <clipPath id={landClipId}>
                                    {landPaths.map((d, i) => (
                                        <path key={i} d={d} />
                                    ))}
                                </clipPath>
                                <radialGradient id={amberGlowId} cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stopColor="#fef08a" stopOpacity="0.95" />
                                    <stop offset="30%" stopColor="#fbbf24" stopOpacity="0.52" />
                                    <stop offset="70%" stopColor="#f59e0b" stopOpacity="0.14" />
                                    <stop offset="100%" stopColor="#f59e0b" stopOpacity="0" />
                                </radialGradient>
                                <radialGradient id={amberGlowSoftId} cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stopColor="#fbbf24" stopOpacity="0.72" />
                                    <stop offset="45%" stopColor="#f59e0b" stopOpacity="0.24" />
                                    <stop offset="100%" stopColor="#f59e0b" stopOpacity="0" />
                                </radialGradient>
                            </defs>

                            <g transform={viewTransform}>
                                {/* 1. Indonesia Land Polygons */}
                                <g>
                                    {landPaths.map((d, i) => (
                                        <path
                                            key={`base-${i}`}
                                            d={d}
                                            fill="#181332"
                                            stroke="#524a82"
                                            strokeWidth={0.85 / zoom}
                                            strokeLinejoin="round"
                                        />
                                    ))}
                                    <rect
                                        x="0"
                                        y="0"
                                        width={SVG_W}
                                        height={SVG_H}
                                        fill={`url(#${dotPatternId})`}
                                        clipPath={`url(#${landClipId})`}
                                        pointerEvents="none"
                                    />
                                </g>

                                {/* 2. Sea-Lane Route Arcs */}
                                <g pointerEvents="none">
                                    {routeShapes.map((rt) => (
                                        <path
                                            key={rt.key}
                                            d={rt.d}
                                            fill="none"
                                            stroke={rt.isActive ? 'rgba(251, 191, 36, 0.36)' : 'rgba(196, 181, 253, 0.16)'}
                                            strokeWidth={(rt.isActive ? 1.35 : 0.85) / zoom}
                                            strokeLinecap="round"
                                        />
                                    ))}
                                </g>

                                {/* 3. Moving / Live AIS Vessels with Directional Wake Trails */}
                                <g>
                                    {vessels
                                        .filter((v) => v.status === 'sailing')
                                        .map((v) => {
                                            const orig = portMap[v.origin_id];
                                            const dest = portMap[v.destination_id];
                                            let trailPts = [];
                                            let destLine = null;

                                            if (v.is_live_ais && Number.isFinite(v.lat) && Number.isFinite(v.lon)) {
                                                const backBearing = ((Number(v.course_deg) || 0) + 180) % 360;
                                                const wakeLen = Math.min(2.6, Math.max(0.9, (Number(v.speed_knots) || 10) * 0.14));
                                                for (let s = 8; s >= 0; s--) {
                                                    const g = offsetGeoByBearing(v.lon, v.lat, backBearing, wakeLen * (s / 8));
                                                    trailPts.push(project2D(g.lon, g.lat));
                                                }
                                                if (dest) {
                                                    const [dx, dy] = project2D(dest.lon, dest.lat);
                                                    const [lx, ly] = project2D(v.lon, v.lat);
                                                    destLine = { x1: lx, y1: ly, x2: dx, y2: dy };
                                                }
                                            } else if (orig && dest) {
                                                const tHead = reducedMotion
                                                    ? v.progress
                                                    : (((animTimeSec / (v.cycle_sec || 44)) + (v.phase || 0)) % 1);
                                                const tTail = Math.max(0, tHead - 0.15);
                                                for (let s = 0; s <= 10; s++) {
                                                    const ts = tTail + (tHead - tTail) * (s / 10);
                                                    const g = evalQuadGeo(orig.lon, orig.lat, dest.lon, dest.lat, ts);
                                                    trailPts.push(project2D(g.lon, g.lat));
                                                }
                                            } else {
                                                return null;
                                            }

                                            const trailD = trailPts
                                                .map((pt, i) => `${i === 0 ? 'M' : 'L'}${pt[0].toFixed(1)},${pt[1].toFixed(1)}`)
                                                .join(' ');
                                            const [hx, hy] = trailPts[trailPts.length - 1];
                                            const [tx, ty] = trailPts[0];
                                            const gradId = `mt-trail-${uid}-${v.id}`;
                                            const isSelected = v.id === selectedVesselId;

                                            return (
                                                <g
                                                    key={v.id}
                                                    data-mt-interactive="true"
                                                    style={{ cursor: 'pointer' }}
                                                    onClick={() => setSelectedVesselId(v.id)}
                                                >
                                                    <defs>
                                                        <linearGradient
                                                            id={gradId}
                                                            gradientUnits="userSpaceOnUse"
                                                            x1={tx}
                                                            y1={ty}
                                                            x2={hx}
                                                            y2={hy}
                                                        >
                                                            <stop offset="0%" stopColor={v.is_live_ais ? '#10b981' : '#f59e0b'} stopOpacity="0" />
                                                            <stop offset="55%" stopColor={v.is_live_ais ? '#34d399' : '#f472b6'} stopOpacity="0.65" />
                                                            <stop offset="100%" stopColor="#ffffff" stopOpacity="0.98" />
                                                        </linearGradient>
                                                    </defs>
                                                    {destLine && (
                                                        <line
                                                            x1={destLine.x1}
                                                            y1={destLine.y1}
                                                            x2={destLine.x2}
                                                            y2={destLine.y2}
                                                            stroke="rgba(52, 211, 153, 0.35)"
                                                            strokeWidth={1 / zoom}
                                                            strokeDasharray={`${4 / zoom} ${4 / zoom}`}
                                                            pointerEvents="none"
                                                        />
                                                    )}
                                                    <path
                                                        d={trailD}
                                                        fill="none"
                                                        stroke={`url(#${gradId})`}
                                                        strokeWidth={(isSelected ? 2.8 : 2.1) / zoom}
                                                        strokeLinecap="round"
                                                    />
                                                    <circle cx={hx} cy={hy} r={(isSelected ? 8 : 5.5) / zoom} fill="rgba(255,255,255,0.2)" />
                                                    <circle cx={hx} cy={hy} r={(isSelected ? 3.4 : 2.4) / zoom} fill="#ffffff" />
                                                    <circle cx={hx} cy={hy} r={12 / zoom} fill="transparent">
                                                        <title>{`${v.name} (${v.origin_code} → ${v.destination_code}) • ${v.speed_knots} kn`}</title>
                                                    </circle>
                                                </g>
                                            );
                                        })}
                                </g>

                                {/* 4. Port Beacons & Active Port Label */}
                                <g>
                                    {ports.map((port) => {
                                        const [px, py] = project2D(port.lon, port.lat);
                                        const isSelected = port.id === selectedPortId;
                                        const hasShips = (port.vessel_count || 0) > 0;
                                        const glowR = (isSelected ? 28 : (hasShips ? 17 : 8)) / zoom;

                                        return (
                                            <g
                                                key={port.id}
                                                data-mt-interactive="true"
                                                style={{ cursor: 'pointer' }}
                                                onClick={() => handlePortMarkerClick(port.id)}
                                            >
                                                {(isSelected || hasShips) && (
                                                    <circle
                                                        cx={px}
                                                        cy={py}
                                                        r={glowR}
                                                        fill={`url(#${isSelected ? amberGlowId : amberGlowSoftId})`}
                                                    />
                                                )}
                                                {isSelected && (
                                                    <circle
                                                        cx={px}
                                                        cy={py}
                                                        r={9 / zoom}
                                                        fill="none"
                                                        stroke="rgba(251, 191, 36, 0.72)"
                                                        strokeWidth={1.25 / zoom}
                                                        className="mt-beacon-ring"
                                                    />
                                                )}
                                                <circle
                                                    cx={px}
                                                    cy={py}
                                                    r={(isSelected ? 4.4 : (hasShips ? 3.1 : 2.1)) / zoom}
                                                    fill={isSelected ? '#fef08a' : (hasShips ? '#fbbf24' : '#b4a8ff')}
                                                />
                                                {isSelected && (
                                                    <text
                                                        x={px + 12 / zoom}
                                                        y={py + 4 / zoom}
                                                        fill="#f8fafc"
                                                        fontSize={11.5 / zoom}
                                                        fontWeight="700"
                                                        letterSpacing={0.6 / zoom}
                                                        style={{ pointerEvents: 'none', textShadow: '0 2px 6px rgba(0,0,0,0.9)' }}
                                                    >
                                                        {port.name.toUpperCase()}
                                                    </text>
                                                )}
                                                <circle cx={px} cy={py} r={14 / zoom} fill="transparent">
                                                    <title>{`${port.name} (${port.code}) — ${port.vessel_count} kapal`}</title>
                                                </circle>
                                            </g>
                                        );
                                    })}
                                </g>
                            </g>
                        </svg>
                    ) : (
                        <GlobeCanvas
                            ports={ports}
                            portMap={portMap}
                            routes={routes}
                            vessels={vessels}
                            selectedPortId={selectedPortId}
                            zoom={zoom}
                            animTimeSec={animTimeSec}
                            reducedMotion={reducedMotion}
                            onSelectPort={handlePortMarkerClick}
                            onSelectVessel={setSelectedVesselId}
                        />
                    )}
                </div>

                {/* Right Telemetry Sidebar */}
                <aside className="mt-sidebar" aria-label="Ringkasan armada dan pelabuhan aktif">
                    <div className="d-flex align-items-start justify-content-between gap-2">
                        <div>
                            <p className="mt-eyebrow">{telemetry.eyebrow || 'MARITIME TELEMETRY'}</p>
                            <h2 className="mt-title">
                                <span className="mt-title-strong">ICON</span>{' '}
                                <span className="mt-title-light">Vessel</span>
                            </h2>
                            <p className="mt-updated">Last update: {clockWib}</p>
                            {(() => {
                                const liveCount = telemetry.live_vessel_count ?? vessels.filter((v) => v.is_live_ais).length;
                                const isStreamLive = wsState === 'connected' || telemetry.is_live_ais;
                                const statusText = telemetry.browser_stream?.enabled
                                    ? (wsState === 'connected'
                                        ? `Open Waters AIS · Live (${liveCount}/${vessels.length} kapal)`
                                        : (wsState === 'reconnecting'
                                            ? 'Open Waters AIS · Menyambung ulang...'
                                            : 'Open Waters AIS · Menghubungkan...'))
                                    : telemetry.ais_message;
                                return statusText ? (
                                    <p className={`mt-source-tag ${isStreamLive ? 'is-live' : ''}`}>
                                        {statusText}
                                    </p>
                                ) : null;
                            })()}
                        </div>
                        <span
                            className={`mt-live-badge ${(telemetry.is_live_ais || wsState === 'connected') ? '' : 'is-standby'}`}
                            aria-label={(telemetry.is_live_ais || wsState === 'connected') ? 'Status feed AIS langsung' : 'Status standby'}
                        >
                            <span className="mt-live-dot" aria-hidden="true"></span>
                            {(telemetry.is_live_ais || wsState === 'connected') ? 'LIVE' : 'STANDBY'}
                        </span>
                    </div>

                    <div className="mt-stats-row">
                        <div>
                            <p className="mt-stat-value">{telemetry.total_vessels ?? vessels.length}</p>
                            <p className="mt-stat-label">Total Kapal</p>
                        </div>
                        <div>
                            <p className="mt-stat-value">{activePort.vessel_count ?? 0}</p>
                            <p className="mt-stat-label">Kapal di Lokasi</p>
                        </div>
                    </div>

                    <div className="mt-sidebar-scroll">
                        <p className="mt-list-label">Pelabuhan Aktif</p>
                        <ul className="mt-port-list list-unstyled mb-0" aria-label="Daftar pelabuhan aktif">
                            {ports.map((port) => {
                                const isActive = port.id === selectedPortId;
                                const count = Number(port.vessel_count || 0);
                                return (
                                    <li key={port.id}>
                                        <button
                                            type="button"
                                            aria-pressed={isActive}
                                            className={`mt-port-btn ${isActive ? 'is-active' : ''} ${count === 0 ? 'is-empty' : ''}`}
                                            onClick={() => handleSelectPort(port.id)}
                                        >
                                            <span>{port.name}</span>
                                            <span className="mt-port-count">{count} kapal</span>
                                        </button>
                                    </li>
                                );
                            })}
                        </ul>

                        <p className="mt-list-label mt-list-label--spaced">Rute Kapal</p>
                        <ul className="mt-route-list list-unstyled mb-0" aria-label="Daftar rute kapal">
                            {sortedRouteVessels.map((v) => {
                                const phase = v.activity_phase || (v.status === 'docked' ? 'DISCHARGE' : 'DEPARTURE');
                                const isDischarge = phase === 'DISCHARGE';
                                const isActive = v.id === selectedVesselId;
                                return (
                                    <li key={v.id}>
                                        <button
                                            type="button"
                                            className={`mt-route-card ${isActive ? 'is-active' : ''}`}
                                            onClick={() => handleSelectRouteVessel(v)}
                                        >
                                            <div className="mt-route-card-head">
                                                <span className="mt-vessel-name">{v.name}</span>
                                                <span className={`mt-phase-pill ${isDischarge ? 'is-discharge' : 'is-departure'}`}>
                                                    {phase}
                                                </span>
                                            </div>
                                            <div className="mt-vessel-route">
                                                {v.origin_name} &rarr; {v.destination_name}
                                            </div>
                                            {v.milestone && (
                                                <div className="mt-vessel-milestone">{v.milestone}</div>
                                            )}
                                            <div className="mt-vessel-time">
                                                Aktivitas: {v.activity_at_wib || v.eta_wib}
                                            </div>
                                        </button>
                                    </li>
                                );
                            })}
                        </ul>
                    </div>
                </aside>
            </div>
        </section>
    );
}
