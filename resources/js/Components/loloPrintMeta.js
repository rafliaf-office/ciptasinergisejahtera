const cleanDocValue = (value) => {
    const text = String(value ?? '').trim();
    if (text === '' || text === '-' || text === ':') {
        return '';
    }
    return text;
};

export function resolveLoloPrintType(record = {}) {
    if (record?.print_type === 'surat_jalan' || record?.print_type === 'eir') {
        return record.print_type;
    }

    const movementRaw = String(record?.movement_type ?? '').trim().toLowerCase();
    const loloCodeRaw = String(record?.lolo_code ?? '').trim().toLowerCase();

    if (movementRaw.includes('relokasi') || loloCodeRaw.includes('_rel_')) {
        return 'surat_jalan';
    }

    if (movementRaw.includes('receiving') || movementRaw.includes('rcv') || loloCodeRaw.includes('_rcv_')) {
        return 'surat_jalan';
    }

    const isDelivery =
        movementRaw.includes('delivery') ||
        movementRaw.includes('dlv') ||
        movementRaw.includes('out') ||
        loloCodeRaw.includes('_dlv_');

    if (isDelivery) {
        const hasDo = cleanDocValue(record?.do_number) !== '';
        const hasRo = cleanDocValue(record?.ro_number) !== '';
        const primaryStatus = Array.isArray(record?.containers_list) && record.containers_list[0]?.status
            ? record.containers_list[0].status
            : record?.status;
        const statusNorm = cleanDocValue(primaryStatus).toLowerCase();

        if (hasDo && !hasRo) return 'surat_jalan';
        if (hasRo && !hasDo) return 'eir';
        if (statusNorm === 'full') return 'surat_jalan';
        if (statusNorm === 'empty') return 'eir';
        if (hasDo) return 'surat_jalan';
        return 'eir';
    }

    return 'surat_jalan';
}

export function getLoloPrintMeta(record, basePath) {
    const type = resolveLoloPrintType(record);
    const id = record?.lolo_id ?? '';
    return {
        type,
        url: `${basePath}/${id}/${type === 'surat_jalan' ? 'surat-jalan' : 'eir'}`,
        label: type === 'surat_jalan' ? 'Cetak Surat Jalan' : 'Cetak EIR',
    };
}
