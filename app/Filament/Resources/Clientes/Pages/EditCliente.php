<?php

namespace App\Filament\Resources\Clientes\Pages;

use App\Filament\Resources\Clientes\ClienteResource;
use App\Models\Cliente;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\QueryException;

class EditCliente extends EditRecord
{
    protected static string $resource = ClienteResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedSavedTitle(): ?string
    {
        return 'Cliente actualizado exitosamente';
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (Cliente $record, DeleteAction $action): void {
                    if ($record->detallePedido()->exists()) {
                        Notification::make()
                            ->title('No se puede eliminar')
                            ->body('Este cliente tiene pedidos asociados y no puede eliminarse.')
                            ->danger()
                            ->send();

                        $action->halt();
                    }
                })
                ->action(function (Cliente $record, DeleteAction $action): void {
                    try {
                        $record->delete();

                        Notification::make()
                            ->title('Cliente eliminado')
                            ->body('El cliente se eliminó correctamente.')
                            ->success()
                            ->send();

                        $action->success();
                    } catch (QueryException) {
                        Notification::make()
                            ->title('No se puede eliminar')
                            ->body('No es posible eliminar el cliente porque está asociado a un registro.')
                            ->danger()
                            ->send();

                        $action->halt();
                    }
                }),
        ];
    }
}