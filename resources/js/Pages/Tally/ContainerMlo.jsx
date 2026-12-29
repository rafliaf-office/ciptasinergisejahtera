import React from 'react';
import TallyLayout from '../../Layouts/TallyLayout';
import ContainerMloView from '../../Components/ContainerMloView';

export default function ContainerMlo({
    title = 'Kontainer MLO | Tally - Cipta Sinergi Sejahtera',
    items = [],
}) {
    return (
        <TallyLayout title={title}>
            <ContainerMloView items={items} canManage={false} />
        </TallyLayout>
    );
}
