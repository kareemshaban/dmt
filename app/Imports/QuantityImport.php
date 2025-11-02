<?php

namespace App\Imports;

use App\Models\Items;
use App\Models\Store;
use App\Models\StoreQuantity;
use Maatwebsite\Excel\Concerns\ToModel;

class QuantityImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $name = ($row[1] ?? '');
        $quantity = $row[11] ?? 0;
        $quantity = is_numeric($quantity) ? $quantity : 0;

        // تخطي الصف إذا كانت الكمية صفر
        if ($quantity == 0) {
            return null; // DataTables Excel Import يتخطى الصفوف اللي ترجع null
        }

        $item = Items::where('name', $name)->first();
        if(!$item){
            return null;
        }
        $store = Store::first();
        if(!$store){
            return null;
        }

        return new StoreQuantity([
            'store_id' => $store -> id,
            'item_id' => $item -> id,
            'opening_quantity' => $quantity,
            'quantity_in' => 0,
            'quantity_out' => 0,
            'balance'  => $quantity,
            'user_ins' => auth()->id(),
            'user_upd' => auth()->id(),
        ]);
    }
}
