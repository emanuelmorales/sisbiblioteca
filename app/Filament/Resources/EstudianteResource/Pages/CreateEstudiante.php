<?php

namespace App\Filament\Resources\EstudianteResource\Pages;

use App\Filament\Resources\EstudianteResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateEstudiante extends CreateRecord
{
    protected static string $resource = EstudianteResource::class;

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
            ->title('¡Estudiante creado exitosamente!')
            ->body('El estudiante ha sido creado correctamente.')
            ->success()
            ->send();
    }
    // fin personalizacion mensaje
}
