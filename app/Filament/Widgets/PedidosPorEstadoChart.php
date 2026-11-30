<?php
namespace App\Filament\Widgets;
use App\Models\EstadoPedido;

use Filament\Widgets\ChartWidget;

class PedidosPorEstadoChart extends ChartWidget
{
    
    protected ?string $heading = 'Estado de los pedidos';

    protected function getData(): array
    {
        $estados = EstadoPedido::withCount('pedido')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Pedidos',
                    'data' => $estados->pluck('pedido_count')->toArray(),
                    'backgroundColor' => [
                        '#ec4899', 
                        '#fbcfe8', 
                        '#f87171', 
                        '#db2777', 
                    ],
                ],
            ],
            'labels' => $estados->pluck('nombre_estado')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
