import React from 'react';
import SuperLayout from '../../Layouts/SuperLayout';
import ContainerDetailView from '../../Components/ContainerDetailView';

export default function ContainerDetail(props) {
    const title = props.title || `Kontainer - ${props.item?.container_number || '-'} | Super Admin`;
    return (
        <SuperLayout title={title}>
            <ContainerDetailView {...props} backUrl="/super/master-data/container" canManage={true} />
        </SuperLayout>
    );
}
