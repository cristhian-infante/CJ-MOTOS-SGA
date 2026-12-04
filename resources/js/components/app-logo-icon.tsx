// resources/js/components/app-logo-icon.tsx

import { SVGAttributes, useEffect, useState } from 'react';

const API_URL = import.meta.env.VITE_API_URL;

interface AppLogoIconProps extends SVGAttributes<SVGElement> {
    isDark?: boolean;
}

export default function AppLogoIcon({ isDark = false, ...props }: AppLogoIconProps) {
    // Si quieres seguir usando imagen
    if (isDark) {
        // Modo oscuro - usar logo con colores claros o aplicar filtro
        return (
            <img 
                className="size-5 object-contain" 
                src={`${API_URL}/storage/images/sistema/ico.png`} 
                alt="Logo"
                style={{ filter: 'brightness(0) invert(1)' }}
            />
        );
    }
    
    // Modo claro - logo original
    return (
        <img 
            className="size-5 object-contain" 
            src={`${API_URL}/storage/images/sistema/ico.png`} 
            alt="Logo"
        />
    );
}