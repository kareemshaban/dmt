<?php

namespace App\Imports;

use App\Models\Items;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ItemsImport implements ToModel, WithChunkReading, WithBatchInserts, WithHeadingRow
{
    protected static $lastId = null;

    public function model(array $row)
    {
        // Skip empty or invalid rows
        if (empty($row['title'])) {
            return null;
        }

        if (self::$lastId === null) {
            self::$lastId = Items::max('id') ?? 0;
        }
        self::$lastId++;

        $code = str_pad(self::$lastId, 4, '0', STR_PAD_LEFT);

        $time = now()->format('ymdHis');
        $rand = mt_rand(10, 99);
        $barcode = substr($time . $rand, 0, 12);

        $price = is_numeric($row['variant_price'] ?? null) ? $row['variant_price'] : 0;

        return new Items([
            'code'        => $code,
            'name'        => $row['title'] ?? '',
            'unit_id'     => 0,
            'barcode'     => $barcode,
            'category_id' => 1,
            'cost'        => 0,
            'price'       => $price,
            'sku'         => $row['variant_sku'] ?? '',
            'img'         => $row['image_src'] ?? '',
            'details'     => '',
            'user_ins'    => Auth::id() ?? 1,
            'user_upd'    => Auth::id() ?? 1,
        ]);
    }

    /**
     * Process 200 rows per chunk to avoid memory/time issues.
     */
    public function chunkSize(): int
    {
        return 200;
    }

    /**
     * Batch insert 100 rows at a time.
     */
    public function batchSize(): int
    {
        return 100;
    }
}
