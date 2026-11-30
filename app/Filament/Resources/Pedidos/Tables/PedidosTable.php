<?php

namespace App\Filament\Resources\Pedidos\Tables;

use App\Models\Pedido;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Models\EstadoPedido;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;

class PedidosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pedido')
                    ->label('N.º')
                    ->sortable(),

                TextColumn::make('cliente')
                    ->label('Cliente')
                    ->state(fn (Pedido $record) => $record->detallePedido->first()?->cliente?->nombre_pila),

                TextColumn::make('estadoPedido.nombre_estado')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'recibido' => 'gray',
                        'en preparación' => 'warning',
                        'listo' => 'success',
                        'entregado' => 'info',
                        'cancelado' => 'danger',
                        default => 'primary',
                    }),

                TextColumn::make('fecha_hora')
                    ->label('Fecha y hora')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('MXN')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('id_estado_pedido')
                    ->label('Filtrar por Estado')
                    ->relationship('estadoPedido', 'nombre_estado'),
            ])
            ->defaultSort('fecha_hora', 'desc')
            ->actions([
                EditAction::make(),
                Action::make('preparar')
                    ->label('Preparar')
                    ->icon('heroicon-o-fire')
                    ->color('warning')
                    ->visible(fn ($record) => strtolower($record->estadoPedido->nombre_estado) === 'recibido')
                    ->action(function ($record) {
                        $estadoPreparacion = EstadoPedido::where('nombre_estado', 'En preparación')->first();
                        if ($estadoPreparacion) {
                            $record->update(['id_estado' => $estadoPreparacion->id_estado_pedido]);
                            Notification::make()
                                ->title('Pedido actualizado')
                                ->body('El pedido se encuentra en preparación')
                                ->success()
                                ->send();
                        }
                    }),

                Action::make('marcar_listo')
                    ->label('Marcar Listo')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => strtolower($record->estadoPedido->nombre_estado) === 'en preparación')
                    ->action(function ($record) {
                        $estadoListo = EstadoPedido::where('nombre_estado', 'Listo')->first();
                        if($estadoListo) {
                            $record->update(['id_estado' => $estadoListo->id_estado_pedido]);
                Notification::make()
                    ->title('Pedido actualizado')
                    ->body('El pedido se encuentra listo para ser entregado.')
                    ->success()
                    ->send();
                        }
                    }),

                Action::make('entregar')
                    ->label('Entregar')
                    ->icon('heroicon-o-truck')
                    ->color('info')
                    ->visible(fn ($record) => strtolower($record->estadoPedido->nombre_estado) === 'listo')
                    ->action(function ($record) {
                        $estadoEntregado = EstadoPedido::where('nombre_estado', 'Entregado')->first();
                        if($estadoEntregado) {
                            $record->update(['id_estado' => $estadoEntregado->id_estado_pedido]);
                Notification::make()
                    ->title('Pedido actualizado')
                    ->body('El pedido ya está en la zona de entrega.')
                    ->success()
                    ->send();
                        }
                    }),
            ]);
    }
}