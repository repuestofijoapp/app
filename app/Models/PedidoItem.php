<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoItem extends Model
{
    protected $fillable = [
        'pedido_id',
        'product_id',
        'oversize',
        'provider_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Calculate unit provider/purchase cost and platform gain for an order item.
     * ZettaBot-quoted parts use the 10% markup model (precio_unitario / 1.10),
     * while direct-priced products use the product's cost_price when available.
     */
    public function financialBreakdown(?Pedido $pedido = null): array
    {
        $unitPrice = round(floatval($this->precio_unitario), 2);
        $pedido = $pedido ?? ($this->relationLoaded('pedido') ? $this->pedido : null);

        $confirmedViaZbot = $pedido
            ? $pedido->zbotQueries
                ->where('provider_id', $this->provider_id)
                ->where('status', 'confirmed')
                ->isNotEmpty()
            : ZbotQuery::where('pedido_id', $this->pedido_id)
                ->where('provider_id', $this->provider_id)
                ->where('status', 'confirmed')
                ->exists();

        $product = $this->product;
        $hasDirectPrice = $product && floatval($product->price ?? 0) > 0;

        if (!$confirmedViaZbot && $hasDirectPrice) {
            $recordedCost = floatval($product->cost_price ?? 0);
            if ($recordedCost > 0) {
                $costUnit = round($recordedCost, 2);
                return [
                    'mode' => 'direct_cost',
                    'cost_known' => true,
                    'cost_unit' => $costUnit,
                    'egreso_unit' => $costUnit,
                    'gain_unit' => round($unitPrice - $costUnit, 2),
                ];
            }

            return [
                'mode' => 'direct_no_cost',
                'cost_known' => false,
                'cost_unit' => null,
                'egreso_unit' => $unitPrice,
                'gain_unit' => 0.0,
            ];
        }

        $costUnit = round($unitPrice / 1.10, 2);
        return [
            'mode' => 'zbot',
            'cost_known' => true,
            'cost_unit' => $costUnit,
            'egreso_unit' => $costUnit,
            'gain_unit' => round($unitPrice - $costUnit, 2),
        ];
    }
}
