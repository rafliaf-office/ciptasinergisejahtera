import React from 'react';
import Container from './Container';

export default function ContainerStock(props) {
    return <Container {...props} mode="stock" defaultTab="active" />;
}
