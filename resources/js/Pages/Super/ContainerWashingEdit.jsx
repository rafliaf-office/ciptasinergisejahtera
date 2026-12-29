import React from 'react';
import SuperLayout from '../../Layouts/SuperLayout';
import { ContainerWashingFormContent } from './ContainerWashingCreate';
import WashingFileManager from '../../Components/WashingFileManager';

export default function ContainerWashingEdit({
    title,
    washing,
    washingOptions = [],
    containerOptions = [],
    picOptions = [],
}) {
    return (
        <SuperLayout title={title || 'Edit Container Washing | Super Admin - Cipta Sinergi Sejahtera'}>
            <div className="bs-stack-4 pb-3">
                <ContainerWashingFormContent
                    isEdit={true}
                    washing={washing}
                    containerOptions={containerOptions}
                    picOptions={picOptions}
                    submitUrl={`/super/container/washing/${washing?.container_washing_id}/update`}
                />

                <WashingFileManager
                    washingId={washing?.container_washing_id}
                    containerNumber={washing?.container_number}
                    files={Array.isArray(washing?.files) ? washing.files : []}
                    washingOptions={washingOptions}
                />
            </div>
        </SuperLayout>
    );
}
