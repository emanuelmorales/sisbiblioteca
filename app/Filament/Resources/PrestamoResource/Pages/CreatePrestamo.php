<?php

namespace App\Filament\Resources\PrestamoResource\Pages;

use App\Filament\Resources\PrestamoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreatePrestamo extends CreateRecord
{
    protected static string $resource = PrestamoResource::class;

    // funcion creada para redireccionar a la lista de estudiantes despues de crear uno nuevo
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    //fin función creada

    // deshabilitar notificación por defecto
    protected function getCreatedNotification(): ?Notification
    {
        return null;
    }
    // fin deshabilitar notificación por defecto

    //personalizar el mensaje despues de crear un estudiante
    protected function afterCreate(): void
    {
        Notification::make()
            ->title('¡Préstamo registrado exitosamente!')
            ->body('El préstamo ha sido registrado correctamente.')
            ->success()
            ->send();
    }
    // fin personalizacion mensaje
}
