import React from 'react';
import TallyLayout from '../../Layouts/TallyLayout';
import ContainerDetailView from '../../Components/ContainerDetailView';

export default function ContainerDetail(props) {
    const title = props.title || `Kontainer - ${props.item?.container_number || '-'} | Tally`;
    return (
        <TallyLayout title={title}>
            <ContainerDetailView {...props} backUrl="/tally/master-data/container" canManage={false} />
        </TallyLayout>
    );
}
