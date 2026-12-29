import React from 'react';
import GateLayout from '../../Layouts/GateLayout';
import ContainerMloView from '../../Components/ContainerMloView';

export default function ContainerMlo({
    title = 'Daftar MLO Kontainer | Admin Gate - Cipta Sinergi Sejahtera',
    items = [],
}) {
    return (
        <GateLayout title={title}>
            <ContainerMloView
                items={items}
                canManage={false}
                detailBaseUrl="/gate/container/mlo"
                headingTitle="Daftar MLO Kontainer"
                cardTitle="Daftar MLO Kontainer"
                tabLabel="Daftar MLO Kontainer"
                showContainersCount={true}
                showSlugAndUpdated={false}
                containersBaseUrl="/gate/container/mlo"
            />
        </GateLayout>
    );
}
