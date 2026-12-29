import React from 'react';
import SuperLayout from '../../Layouts/SuperLayout';
import ContainerMloView from '../../Components/ContainerMloView';

export default function ContainerMlo({
    title = 'Daftar MLO Kontainer | Super Admin - Cipta Sinergi Sejahtera',
    items = [],
}) {
    return (
        <SuperLayout title={title}>
            <ContainerMloView
                items={items}
                canManage={true}
                detailBaseUrl="/super/container/mlo"
                editBaseUrl="/super/container/mlo"
                headingTitle="Daftar MLO Kontainer"
                cardTitle="Daftar MLO Kontainer"
                tabLabel="Daftar MLO Kontainer"
                showContainersCount={true}
                showSlugAndUpdated={false}
                containersBaseUrl="/super/container/mlo"
            />
        </SuperLayout>
    );
}
