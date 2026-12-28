import React from 'react';
import GateLayout from '../../Layouts/GateLayout';
import ContainerDetailView from '../../Components/ContainerDetailView';

export default function ContainerDetail(props) {
    const title = props.title || `Kontainer - ${props.item?.container_number || '-'} | Admin Gate`;
    return (
        <GateLayout title={title}>
            <ContainerDetailView {...props} backUrl="/gate/master-data/container" canManage={false} />
        </GateLayout>
    );
}
