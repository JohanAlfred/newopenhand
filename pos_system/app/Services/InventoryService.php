<?php

namespace App\Services;

use App\Models\GrnItem;
use App\Models\SaleItem;
use App\Models\SaleItemGrnReference;
use App\Models\Sale;

class InventoryService
{
    /**
     * Deduct stock using FIFO - oldest batch first
     */
    public function deductStock(SaleItem $saleItem, float $quantity): array
    {
        $itemId = $saleItem->item_id;
        
        $grnItems = GrnItem::where('item_id', $itemId)
            ->where('remaining_qty', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get();

        $references = [];
        $remainingToDeduct = $quantity;

        foreach ($grnItems as $grnItem) {
            if ($remainingToDeduct <= 0) break;

            $availableQty = $grnItem->remaining_qty;
            $deductQty = min($remainingToDeduct, $availableQty);

            $reference = SaleItemGrnReference::create([
                'sale_item_id' => $saleItem->id,
                'grn_item_id' => $grnItem->id,
                'quantity_used' => $deductQty,
                'unit_cost' => $grnItem->unit_cost,
                'total_cost' => $deductQty * $grnItem->unit_cost,
            ]);

            $references[] = $reference;
            $grnItem->remaining_qty -= $deductQty;
            $grnItem->save();
            $remainingToDeduct -= $deductQty;
        }

        if ($remainingToDeduct > 0) {
            throw new \Exception("Insufficient stock for item. Short by: $remainingToDeduct");
        }

        return $references;
    }

    /**
     * Return stock to original GRN batches
     */
    public function returnStock(SaleItem $saleItem): void
    {
        $references = $saleItem->grnReferences()->get();

        foreach ($references as $reference) {
            $grnItem = $reference->grnItem;
            $grnItem->remaining_qty += $reference->quantity_used;
            $grnItem->save();
            $reference->delete();
        }
    }

    public function getAvailableStock(int $itemId): float
    {
        return GrnItem::where('item_id', $itemId)->sum('remaining_qty');
    }

    public function getStockBreakdown(int $itemId): array
    {
        return GrnItem::where('item_id', $itemId)
            ->where('remaining_qty', '>', 0)
            ->with(['grn.supplier'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->toArray();
    }

    public function calculateCostOfGoodsSold(Sale $sale): float
    {
        $totalCost = 0;
        foreach ($sale->saleItems as $saleItem) {
            foreach ($saleItem->grnReferences()->get() as $ref) {
                $totalCost += $ref->total_cost;
            }
        }
        return $totalCost;
    }
}
