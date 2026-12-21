<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EIR - <?php echo e($record['lolo_code'] ?? ('EIR-' . ($record['lolo_id'] ?? '')), false); ?></title>
    <style>
        @page {
            size: A5 landscape;
            margin: 5mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 7.5px;
            color: #111827;
        }
        table.eir-header,
        table.eir-body {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.eir-header td {
            border: 1px solid #111827;
            padding: 4px 6px;
            vertical-align: middle;
        }
        table.eir-body td {
            border: 1px solid #111827;
            padding: 2.5px 5px;
            vertical-align: middle;
        }
        table.eir-body tr.first-row td {
            border-top: none;
        }
        table.inner-plain {
            width: 100%;
            border-collapse: collapse;
        }
        table.inner-plain td {
            border: none !important;
            padding: 0 !important;
            vertical-align: middle;
        }
        .company-name {
            font-size: 7.5px;
            font-weight: bold;
            color: #1e2a78;
        }
        .eir-title {
            text-align: center;
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 0.2px;
        }
        .eir-no {
            font-size: 8px;
            font-weight: bold;
        }
        .box {
            display: inline-block;
            width: 11px;
            height: 11px;
            border: 1px solid #111827;
            text-align: center;
            line-height: 10px;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 8.5px;
            font-weight: bold;
            vertical-align: middle;
        }
        .chk-label {
            display: inline-block;
            font-weight: bold;
            font-size: 8px;
            vertical-align: middle;
            margin-left: 3px;
        }
        .lbl {
            font-weight: bold;
            text-align: center;
            font-size: 7.5px;
        }
        .val {
            font-size: 7.5px;
            font-weight: bold;
            color: #111827;
        }
        .val-mono {
            font-family: "Courier New", Courier, monospace;
            font-weight: bold;
        }
        .diagram-cell {
            vertical-align: top !important;
            padding: 5px 7px !important;
        }
        .diagram-heading {
            text-align: center;
            font-size: 8px;
            letter-spacing: 0.6px;
            margin-bottom: 2px;
            color: #475569;
        }
        .damage-grid {
            margin-top: 4px;
            font-family: "Courier New", Courier, monospace;
            font-size: 6.8px;
            line-height: 1.3;
            font-weight: bold;
            color: #1e293b;
        }
        .remark-cell {
            vertical-align: top !important;
            padding: 5px 7px !important;
            height: 118px;
        }
        .remark-line {
            border-bottom: 1px dotted #111827;
            height: 13px;
            font-size: 7.5px;
            line-height: 13px;
            color: #111827;
        }
        .sign-cell {
            padding: 5px 8px !important;
            height: 66px;
            vertical-align: top !important;
        }
        .sign-title {
            font-weight: bold;
            font-size: 8px;
            text-align: center;
        }
        .sign-name {
            font-size: 7.5px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
<?php
    $movementRaw = strtolower((string) ($record['movement_type'] ?? 'receiving'));
    $isDelivery = str_contains($movementRaw, 'delivery') || str_contains($movementRaw, 'dlv') || str_contains($movementRaw, 'out');
    $isReceiving = !$isDelivery;

    $bkgNumber = '-';
    if (!empty($record['ro_number']) && $record['ro_number'] !== '-') {
        $bkgNumber = $record['ro_number'];
    } elseif (!empty($record['do_number']) && $record['do_number'] !== '-') {
        $bkgNumber = $record['do_number'];
    }

    $dateFormatted = '-';
    if (!empty($record['tanggal']) && $record['tanggal'] !== '-') {
        $ts = strtotime($record['tanggal']);
        $dateFormatted = $ts ? date('d/m/Y', $ts) : $record['tanggal'];
    }

    $admIn = $isReceiving && !empty($record['jam_in_out']) && $record['jam_in_out'] !== '-' ? $record['jam_in_out'] : '-';
    $admOut = $isDelivery && !empty($record['jam_in_out']) && $record['jam_in_out'] !== '-' ? $record['jam_in_out'] : '-';
    $fieldShift = !empty($record['shift']) && $record['shift'] !== '-' ? $record['shift'] : '-';

    $activityText = !empty($record['status_activity']) && $record['status_activity'] !== '-'
        ? $record['status_activity']
        : ($isDelivery ? 'GATE OUT' : 'GATE IN');
    if (!empty($record['status']) && $record['status'] !== '-') {
        $activityText .= ' (' . strtoupper($record['status']) . ')';
    }

    $weightText = (!empty($record['tonase']) && $record['tonase'] !== '-') ? $record['tonase'] : '';
    $remarkParts = [];
    if (!empty($record['keterangan'])) {
        $remarkParts[] = $record['keterangan'];
    }
    if (!empty($record['grade_name']) && $record['grade_name'] !== '-') {
        $remarkParts[] = 'Grade: ' . $record['grade_name'];
    }
    $remarkFull = implode(' | ', $remarkParts);
    $remarkWrapped = $remarkFull !== '' ? explode("\n", wordwrap($remarkFull, 64, "\n", true)) : [];

    $logoPath = public_path('images/css-logo.png');
    $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;

    $diagramSvg = '<svg viewBox="0 0 420 228" width="420" height="228" xmlns="http://www.w3.org/2000/svg">'
        . '<text x="82" y="14" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Left Side</text>'
        . '<text x="208" y="34" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Door</text>'
        . '<text x="332" y="14" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Right Side</text>'
        . '<rect x="26" y="20" width="115" height="44" fill="#cbd5e1" stroke="#334155" stroke-width="1.2"/>'
        . '<g stroke="#64748b" stroke-width="0.8">'
        . '<line x1="36" y1="20" x2="36" y2="64"/><line x1="46" y1="20" x2="46" y2="64"/>'
        . '<line x1="56" y1="20" x2="56" y2="64"/><line x1="66" y1="20" x2="66" y2="64"/>'
        . '<line x1="76" y1="20" x2="76" y2="64"/><line x1="86" y1="20" x2="86" y2="64"/>'
        . '<line x1="96" y1="20" x2="96" y2="64"/><line x1="106" y1="20" x2="106" y2="64"/>'
        . '<line x1="116" y1="20" x2="116" y2="64"/><line x1="126" y1="20" x2="126" y2="64"/>'
        . '</g>'
        . '<rect x="20" y="64" width="128" height="6" fill="#94a3b8" stroke="#334155" stroke-width="1"/>'
        . '<circle cx="102" cy="76" r="8" fill="#e2e8f0" stroke="#334155" stroke-width="1.5"/>'
        . '<circle cx="102" cy="76" r="3" fill="#475569"/>'
        . '<circle cx="124" cy="76" r="8" fill="#e2e8f0" stroke="#334155" stroke-width="1.5"/>'
        . '<circle cx="124" cy="76" r="3" fill="#475569"/>'
        . '<rect x="272" y="20" width="115" height="44" fill="#cbd5e1" stroke="#334155" stroke-width="1.2"/>'
        . '<g stroke="#64748b" stroke-width="0.8">'
        . '<line x1="282" y1="20" x2="282" y2="64"/><line x1="292" y1="20" x2="292" y2="64"/>'
        . '<line x1="302" y1="20" x2="302" y2="64"/><line x1="312" y1="20" x2="312" y2="64"/>'
        . '<line x1="322" y1="20" x2="322" y2="64"/><line x1="332" y1="20" x2="332" y2="64"/>'
        . '<line x1="342" y1="20" x2="342" y2="64"/><line x1="352" y1="20" x2="352" y2="64"/>'
        . '<line x1="362" y1="20" x2="362" y2="64"/><line x1="372" y1="20" x2="372" y2="64"/>'
        . '</g>'
        . '<rect x="266" y="64" width="128" height="6" fill="#94a3b8" stroke="#334155" stroke-width="1"/>'
        . '<circle cx="290" cy="76" r="8" fill="#e2e8f0" stroke="#334155" stroke-width="1.5"/>'
        . '<circle cx="290" cy="76" r="3" fill="#475569"/>'
        . '<circle cx="312" cy="76" r="8" fill="#e2e8f0" stroke="#334155" stroke-width="1.5"/>'
        . '<circle cx="312" cy="76" r="3" fill="#475569"/>'
        . '<text x="96" y="99" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Understructure</text>'
        . '<rect x="36" y="104" width="122" height="32" fill="#cbd5e1" stroke="#334155" stroke-width="1.2"/>'
        . '<g stroke="#64748b" stroke-width="0.8">'
        . '<line x1="52" y1="104" x2="52" y2="136"/><line x1="68" y1="104" x2="68" y2="136"/>'
        . '<line x1="84" y1="104" x2="84" y2="136"/><line x1="100" y1="104" x2="100" y2="136"/>'
        . '<line x1="116" y1="104" x2="116" y2="136"/><line x1="132" y1="104" x2="132" y2="136"/>'
        . '<line x1="148" y1="104" x2="148" y2="136"/>'
        . '</g>'
        . '<text x="242" y="99" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Roof</text>'
        . '<rect x="218" y="104" width="136" height="32" fill="#cbd5e1" stroke="#334155" stroke-width="1.2"/>'
        . '<g stroke="#64748b" stroke-width="0.8">'
        . '<line x1="234" y1="104" x2="234" y2="136"/><line x1="250" y1="104" x2="250" y2="136"/>'
        . '<line x1="266" y1="104" x2="266" y2="136"/><line x1="282" y1="104" x2="282" y2="136"/>'
        . '<line x1="298" y1="104" x2="298" y2="136"/><line x1="314" y1="104" x2="314" y2="136"/>'
        . '<line x1="330" y1="104" x2="330" y2="136"/><line x1="346" y1="104" x2="346" y2="136"/>'
        . '</g>'
        . '<text x="56" y="153" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Rear</text>'
        . '<rect x="28" y="159" width="56" height="52" fill="#cbd5e1" stroke="#334155" stroke-width="1.2"/>'
        . '<line x1="56" y1="159" x2="56" y2="211" stroke="#334155" stroke-width="1.2"/>'
        . '<line x1="28" y1="185" x2="84" y2="185" stroke="#334155" stroke-width="0.9"/>'
        . '<text x="190" y="153" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">In side</text>'
        . '<rect x="118" y="159" width="144" height="56" fill="#e2e8f0" stroke="#334155" stroke-width="1.2"/>'
        . '<polygon points="118,159 150,174 150,200 118,215" fill="#cbd5e1" stroke="#475569" stroke-width="0.9"/>'
        . '<polygon points="262,159 230,174 230,200 262,215" fill="#cbd5e1" stroke="#475569" stroke-width="0.9"/>'
        . '<rect x="150" y="174" width="80" height="26" fill="#cbd5e1" stroke="#475569" stroke-width="0.9"/>'
        . '<text x="344" y="153" font-family="Helvetica, Arial, sans-serif" font-size="11" fill="#475569" text-anchor="middle">Front</text>'
        . '<rect x="316" y="159" width="56" height="52" fill="#cbd5e1" stroke="#334155" stroke-width="1.2"/>'
        . '<g stroke="#64748b" stroke-width="0.8">'
        . '<line x1="326" y1="159" x2="326" y2="211"/><line x1="336" y1="159" x2="336" y2="211"/>'
        . '<line x1="346" y1="159" x2="346" y2="211"/><line x1="356" y1="159" x2="356" y2="211"/>'
        . '<line x1="366" y1="159" x2="366" y2="211"/>'
        . '</g>'
        . '</svg>';
    $diagramBase64 = 'data:image/svg+xml;base64,' . base64_encode($diagramSvg);
?>

    <!-- Header Table (4 columns matching template) -->
    <table class="eir-header">
        <colgroup>
            <col style="width: 23%;">
            <col style="width: 38%;">
            <col style="width: 20%;">
            <col style="width: 19%;">
        </colgroup>
        <tr>
            <td style="height: 28px;">
                <table class="inner-plain">
                    <tr>
                        <?php if($logoBase64): ?>
                            <td style="width: 18px;">
                                <img src="<?php echo e($logoBase64, false); ?>" alt="CSS" style="height: 14px; width: auto;">
                            </td>
                        <?php endif; ?>
                        <td class="company-name">PT. CIPTA SINERGI SEJAHTERA</td>
                    </tr>
                </table>
            </td>
            <td class="eir-title">
                EQUIPMENT INTERCHANGE RECEIPT (EIR)
            </td>
            <td>
                <span class="eir-no">EIR :</span>
                <span class="val-mono" style="font-size:8px;"><?php echo e($record['lolo_code'] ?? ('EIR-' . $record['lolo_id']), false); ?></span>
            </td>
            <td style="text-align: center;">
                <span class="box"><?php echo $isReceiving ? '&#10003;' : '&nbsp;'; ?></span><span class="chk-label" style="margin-right: 10px;">IN</span>
                <span class="box"><?php echo $isDelivery ? '&#10003;' : '&nbsp;'; ?></span><span class="chk-label">OUT</span>
            </td>
        </tr>
    </table>

    <!-- Body Table (6 columns matching template) -->
    <table class="eir-body">
        <colgroup>
            <col style="width: 12%;">
            <col style="width: 36%;">
            <col style="width: 13%;">
            <col style="width: 14%;">
            <col style="width: 10%;">
            <col style="width: 15%;">
        </colgroup>

        <tr class="first-row">
            <td class="lbl" style="height: 17px;">BKG / BL/JO #</td>
            <td class="val val-mono"><?php echo e($bkgNumber, false); ?></td>
            <td rowspan="2" class="lbl">Release Time</td>
            <td class="lbl">Adm In</td>
            <td class="lbl">Field</td>
            <td class="lbl">Adm Out</td>
        </tr>

        <tr>
            <td class="lbl" style="height: 17px;">Container No.</td>
            <td class="val val-mono" style="font-size:8.5px;"><?php echo e($record['container_number'] ?? '-', false); ?></td>
            <td class="val" style="text-align:center;"><?php echo e($admIn, false); ?></td>
            <td class="val" style="text-align:center; font-size:7px;"><?php echo e($fieldShift, false); ?></td>
            <td class="val" style="text-align:center;"><?php echo e($admOut, false); ?></td>
        </tr>

        <tr>
            <td class="lbl" style="height: 16px;">Size / Type</td>
            <td class="val val-mono"><?php echo e($record['size'] ?? '-', false); ?></td>
            <td class="lbl">Ownership</td>
            <td class="val"><?php echo e($record['ownership_name'] ?? '-', false); ?></td>
            <td class="lbl">POL</td>
            <td class="val">-</td>
        </tr>

        <tr>
            <td class="lbl" style="height: 16px;">Vessel</td>
            <td class="val"><?php echo e($record['vessel'] ?? '-', false); ?></td>
            <td class="lbl">Commodity</td>
            <td class="val"><?php echo e($record['komoditi'] ?? '-', false); ?></td>
            <td class="lbl">POD</td>
            <td class="val">-</td>
        </tr>

        <tr>
            <td class="lbl" style="height: 16px;">Date</td>
            <td class="val"><?php echo e($dateFormatted, false); ?></td>
            <td class="lbl">Activity Code</td>
            <td class="val"><?php echo e($activityText, false); ?></td>
            <td class="lbl">Weight</td>
            <td class="val">
                <table class="inner-plain">
                    <tr>
                        <td class="val-mono" style="text-align:left;"><?php echo e($weightText, false); ?></td>
                        <td class="lbl" style="text-align:right; width:20px;">Ton</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Lower Section -->
        <tr>
            <td colspan="2" rowspan="4" class="diagram-cell">
                <div class="diagram-heading">CONTAINER</div>
                <div style="text-align:center;">
                    <img src="<?php echo e($diagramBase64, false); ?>" alt="Container Inspection Diagram" style="width:94%; height:auto;">
                </div>

                <div class="damage-grid">
                    <div style="margin-bottom: 1px;">Damage Code</div>
                    <table class="inner-plain" style="font-family: 'Courier New', Courier, monospace; font-size: 6.8px; line-height: 1.3;">
                        <tr>
                            <td style="width: 38%; vertical-align: top;">
                                BT = Bent<br>
                                BR = Broken<br>
                                CR = Crack<br>
                                CT = Contamination
                            </td>
                            <td style="width: 31%; vertical-align: top;">
                                CU = Cut<br>
                                DT = Dent<br>
                                HL = Hole<br>
                                MS = Missing
                            </td>
                            <td style="width: 31%; vertical-align: top;">
                                CO = Corroded<br>
                                OR = Odor
                            </td>
                        </tr>
                    </table>
                </div>
            </td>

            <td class="lbl" style="height: 17px;">Depot / Terminal</td>
            <td class="val">Yard Depo CSS</td>
            <td class="lbl">H. Eq #</td>
            <td class="val val-mono"><?php echo e($record['nomor_polisi'] ?? '-', false); ?></td>
        </tr>

        <tr>
            <td colspan="4" class="remark-cell">
                <table class="inner-plain">
                    <tr>
                        <td style="width: 44px; vertical-align: top; padding-top: 2px !important; font-size: 7.5px;">
                            Remark
                        </td>
                        <td style="vertical-align: top;">
                            <?php for($i = 0; $i < 8; $i++): ?>
                                <div class="remark-line"><?php echo e($remarkWrapped[$i] ?? '', false); ?></div>
                            <?php endfor; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td class="lbl" style="height: 18px;">Seal No.</td>
            <td class="val val-mono"><?php echo e($record['seal'] ?? '-', false); ?></td>
            <td colspan="2" style="text-align: center;">
                <span class="chk-label" style="margin-left:0; margin-right:4px;">Padlock</span><span class="box" style="margin-right:10px;">&nbsp;</span>
                <span class="chk-label" style="margin-left:0; margin-right:4px;">Screw</span><span class="box">&nbsp;</span>
            </td>
        </tr>

        <tr>
            <td colspan="4" class="sign-cell">
                <table class="inner-plain">
                    <tr>
                        <td style="width: 50%; text-align: center; vertical-align: top;">
                            <div class="sign-title">CUSTOMER</div>
                            <div style="height: 38px;"></div>
                            <div class="sign-name">( <?php echo e(($record['customer_name'] ?? '-') !== '-' ? $record['customer_name'] : '                              ', false); ?> )</div>
                        </td>
                        <td style="width: 50%; text-align: center; vertical-align: top;">
                            <div class="sign-title">CIPTA SINERGI SEJAHTERA</div>
                            <div style="height: 38px;"></div>
                            <div class="sign-name">( <?php echo e(($record['staff'] ?? '-') !== '-' ? $record['staff'] : '                              ', false); ?> )</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\depo\resources\views/super/container_lolo_eir.blade.php ENDPATH**/ ?>