<?php

namespace App\Support;

use App\Models\InventoryItem;
use App\Models\InventoryUnit;

final class InventoryUnitCodeGenerator
{
    public static function prefixForItem(int $inventoryItemId): string
    {
        return sprintf('ENT-UNIT-%04d-', $inventoryItemId);
    }

    /**
     * Menghasilkan daftar kode unit fisik berikutnya secara berurutan (max + 1).
     * Wajib dipanggil di dalam DB::transaction() agar lockForUpdate efektif.
     *
     * @return list<string>
     */
    public static function generateNextCodes(int $inventoryItemId, int $quantity = 1): array
    {
        if ($quantity < 1) {
            return [];
        }

        // Kunci master jenis barang agar dua proses bersamaan pada item tanpa unit
        // tidak sama-sama mengambil nomor urut awal (-001).
        InventoryItem::whereKey($inventoryItemId)->lockForUpdate()->firstOrFail();

        $prefix = self::prefixForItem($inventoryItemId);
        $existingCodes = InventoryUnit::where('kode_unit', 'like', $prefix.'%')
            ->lockForUpdate()
            ->pluck('kode_unit');

        $maxSequence = 0;
        $pattern = '/^'.preg_quote($prefix, '/').'(\d+)$/';

        foreach ($existingCodes as $code) {
            if (preg_match($pattern, $code, $matches)) {
                $maxSequence = max($maxSequence, (int) $matches[1]);
            }
        }

        $codes = [];
        $sequence = $maxSequence + 1;

        for ($i = 0; $i < $quantity; $i++) {
            $codes[] = sprintf('%s%03d', $prefix, $sequence++);
        }

        return $codes;
    }
}
