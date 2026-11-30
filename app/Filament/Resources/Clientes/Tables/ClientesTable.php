<?php

namespace App\Filament\Resources\Clientes\Tables;

use App\Models\Cliente;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\QueryException;

class ClientesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_cliente')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('nombre_pila')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('primer_apellido')
                    ->label('Primer Apellido')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('segundo_apellido')
                    ->label('Segundo Apellido')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('telefono')
                    ->label('Teléfono')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}