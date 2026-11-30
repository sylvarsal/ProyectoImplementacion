<?php

namespace App\Filament\Widgets;
use App\Models\Producto;
use Filament\Widgets\ChartWidget;

class PizzasPorSaborChart extends ChartWidget
{
    protected ?string $heading = 'Existencias por sabor de pizza';

    protected function getData(): array
    {
        $productos = Producto::withSum('detallePedido', 'cantidad')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Pizzas vendidas',
                    'data' => $productos->map(fn ($producto) => (int) ($producto->detalle_pedido_sum_cantidad ?? 0))->toArray(),
                    'backgroundColor' => [
                        '#f472b6',
                        '#fbcfe8',
                        '#fb7185',
                        '#db2777',
                        '#d6b4b4',
                        '#f9a8d4',
                        '#be185d',
                        '#fda4af',
                    ],
                ],
            ],
            'labels' => $productos->pluck('nombre')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}