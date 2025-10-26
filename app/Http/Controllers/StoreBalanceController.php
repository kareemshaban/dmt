<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialQuantity;
use App\Models\StoreQuantity;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class StoreBalanceController extends Controller
{
    public function updateMaterialStoreQuantity($storeId, $materialId, $quantityIn = 0, $quantityOut = 0){

        try{
            $store = MaterialQuantity::where('material_id' , '=' , $materialId)
                ->where('store_id' , '=' , $storeId)->first();

            if($store){
                $store -> update([
                    'quantity_in' => $store -> quantity_in + $quantityIn,
                    'quantity_out' => $store -> quantity_out + $quantityOut ,
                    'balance' => $store -> balance + $quantityIn - $quantityOut ,
                    'user_upd' => Auth::user() -> id
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Store quantity updated successfully.'
                ]);
            } else {
                MaterialQuantity::create([
                    'store_id' => $storeId,
                    'material_id' => $materialId,
                    'opening_quantity' => 0,
                    'quantity_in' => $quantityIn,
                    'quantity_out' => $quantityOut,
                    'balance' => $quantityIn - $quantityOut ,
                    'user_ins' => Auth::user() -> id,
                    'user_upd' => 0,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Store quantity updated successfully.'
                ]);
            }


        } catch (QueryException $exception){
            return response()->json([
                'success' => true,
                'message' => $exception->getMessage()
            ]);

        }
    }



     public function updateItemStoreQuantity($storeId, $itemId, $quantityIn = 0, $quantityOut = 0){

        try{
            $store = StoreQuantity::where('item_id' , '=' , $itemId)
                ->where('store_id' , '=' , $storeId)->first();

            if($store){
                $store -> update([
                    'quantity_in' => $store -> quantity_in + $quantityIn,
                    'quantity_out' => $store -> quantity_out + $quantityOut ,
                    'balance' => $store -> balance + $quantityIn - $quantityOut ,
                    'user_upd' => Auth::user() -> id
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Store quantity updated successfully.'
                ]);
            } else {
                StoreQuantity::create([
                    'store_id' => $storeId,
                    'item_id' => $itemId,
                    'opening_quantity' => 0,
                    'quantity_in' => $quantityIn,
                    'quantity_out' => $quantityOut,
                    'balance' => $quantityIn - $quantityOut ,
                    'user_ins' => Auth::user() -> id,
                    'user_upd' => 0,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Store quantity updated successfully.'
                ]);
            }


        } catch (QueryException $exception){
            return response()->json([
                'success' => true,
                'message' => $exception->getMessage()
            ]);

        }
    }




}
