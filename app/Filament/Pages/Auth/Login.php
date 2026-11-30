<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class Login extends BaseLogin
{
    /**
     * Personaliza el título de la página
     */
    public function getTitle(): string
    {
        return 'Ingresar';
    }

    /**
     * Personaliza el encabezado de la página
     */
    public function getHeading(): string
    {
        return 'Bienvenido Serenity';
    }

    /**
     * Personaliza la descripción de la página
     */
    public function getSubHeading(): ?string
    {
        return 'Ingresa tus credenciales para acceder al sistema';
    }
}
