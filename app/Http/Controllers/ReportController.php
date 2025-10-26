<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientAccount;
use App\Models\Items;
use App\Models\Material;
use App\Models\Purchase;
use App\Models\Recipit;
use App\Models\Safe;
use App\Models\SafeBalance;
use App\Models\Store;
use App\Models\WeaklyMilkMeal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{

   public function materialStockSearch(){

       if (!Gate::allows('page-access', [19, 'view'])) {
            abort(403);
        }


        $items = Material::all();
        $stores = Store::all();
        return view('admin.Reports.materialStockSearch', compact('items' , 'stores'));

   }

   public function materialStockReport(Request $request){

       $type =  $request -> report_type  ;
       if($request -> report_type == 0) {
            $stock = DB::table('material_quantities')
                ->join('materials', 'material_quantities.material_id', '=', 'materials.id')
                ->join('stores', 'material_quantities.store_id', '=', 'stores.id')
                ->select('material_quantities.*', 'materials.name as itemName', 'stores.name as storeName')
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->material_id != "") {
                        $query->where('material_quantities.material_id', '=', $request->material_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('material_quantities.store_id', '=', $request->store_id);
                    }
                })
                ->get();


            return view('admin.Reports.materialStockReportTotal', compact('stock' , 'type'));
        } else {

            $stock = DB::table('material_quantities')
                ->join('materials', 'material_quantities.material_id', '=', 'materials.id')
                ->join('stores', 'material_quantities.store_id', '=', 'stores.id')
                -> select(
                    'stores.name as store',
                    'materials.name as item',
                    DB::raw('2 as type'),
                   'material_quantities.opening_quantity as quantity_in',
                    DB::raw('0 as quantity_out'),
                    'material_quantities.created_at as date',

                )
                -> where('material_quantities.opening_quantity' , '>' , 0 )
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->material_id != "") {
                        $query->where('material_quantities.material_id', '=', $request->material_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('material_quantities.store_id', '=', $request->store_id);
                    }
                });

            $purchases = DB::table('purchases')
                -> join('stores', 'purchases.store_id', '=', 'stores.id')
                -> join('purchase_details', 'purchases.id', '=', 'purchase_details.bill_id')
                -> join('materials', 'purchase_details.material_id', '=', 'materials.id')
               -> select(
                    'stores.name as store',
                    'materials.name as item',
                    DB::raw('0 as type'),
                   'purchase_details.quantity as quantity_in',
                    DB::raw('0 as quantity_out'),
                    'purchases.date'

                )
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->material_id != "") {
                        $query->where('purchase_details.material_id', '=', $request->material_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('purchases.store_id', '=', $request->store_id);
                    }
                })
                -> where('purchases.state' , '=' , 1);


                $stockTransactionOut = DB::table('stock_transaction_outs')
                ->join('stores', 'stock_transaction_outs.store_id', '=', 'stores.id')
                -> join('stock_transaction_out_details', 'stock_transaction_outs.id', '=', 'stock_transaction_out_details.transaction_id')
                -> join('materials', 'stock_transaction_out_details.material_id', '=', 'materials.id')
                -> select(
                    'stores.name as store',
                    'materials.name as item',
                    DB::raw('1 as type'),
                    DB::raw('0 as quantity_in'),
                    'stock_transaction_out_details.quantity as quantity_out',
                    'stock_transaction_outs.date'

                )->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->material_id != "") {
                        $query->where('stock_transaction_out_details.material_id', '=', $request->material_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('stock_transaction_outs.store_id', '=', $request->store_id);
                    }
                })
                -> where('stock_transaction_outs.state' , '=' , 1)
                -> where('stock_transaction_outs.isProcessed' , '=' , 1);


                $union = $purchases -> unionAll($stockTransactionOut) -> unionAll($stock);

              $data = DB::query()
            ->fromSub($union, 't')
            ->orderBy('date', 'asc') // or 'desc' if you want latest first
            ->get();


            return view('admin.Reports.materialStockReport', compact('data' , 'type'));




        }


   }





    public function stockMovementSearch()
    {

        if (!Gate::allows('page-access', [19, 'view'])) {
            abort(403);
        }


        $items = Items::all();
        $stores = Store::all();
        return view('admin.Reports.stockMovementSearch', compact('items' , 'stores'));
    }

    public function stockMovementReport(Request $request){

        $type =  $request -> report_type  ;
        if($request -> report_type == 0) {
            $stock = DB::table('store_quantities')
                ->join('items', 'store_quantities.item_id', '=', 'items.id')
                ->join('stores', 'store_quantities.store_id', '=', 'stores.id')
                ->select('store_quantities.*', 'items.name as itemName', 'stores.name as storeName')
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->item_id != "") {
                        $query->where('store_quantities.item_id', '=', $request->item_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('store_quantities.store_id', '=', $request->store_id);
                    }
                })
                ->get();


            return view('admin.Reports.stockMovementReportTotal', compact('stock' , 'type'));
        } else {

            $stock = DB::table('store_quantities')
                ->join('items', 'store_quantities.item_id', '=', 'items.id')
                ->join('stores', 'store_quantities.store_id', '=', 'stores.id')
                -> select(
                    'stores.name as store',
                    'items.name as item',
                    DB::raw('2 as type'),
                   'store_quantities.opening_quantity as quantity_in',
                    DB::raw('0 as quantity_out'),
                    'store_quantities.created_at as date',

                )
                -> where('store_quantities.opening_quantity' , '>' , 0 )
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->item_id != "") {
                        $query->where('store_quantities.item_id', '=', $request->item_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('store_quantities.store_id', '=', $request->store_id);
                    }
                });



                $purchases = DB::table('purchases')
                -> join('stores', 'purchases.store_id', '=', 'stores.id')
                -> join('purchase_details', 'purchases.id', '=', 'purchase_details.bill_id')
                -> join('items', 'purchase_details.material_id', '=', 'items.id')
               -> select(
                    'stores.name as store',
                    'items.name as item',
                    DB::raw('0 as type'),
                    'purchase_details.quantity as quantity_in',
                    DB::raw('0 as quantity_out'),
                    'purchases.date'

                )
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->item_id != "") {
                        $query->where('purchase_details.material_id', '=', $request->item_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('purchases.store_id', '=', $request->store_id);
                    }
                })
                -> where('purchases.state' , '=' , 1);


                $purchasesReturn = DB::table('retuen_purchases')
                -> join('stores', 'retuen_purchases.store_id', '=', 'stores.id')
                -> join('retuen_purchase_details', 'retuen_purchases.id', '=', 'retuen_purchase_details.bill_id')
                -> join('items', 'retuen_purchase_details.material_id', '=', 'items.id')
               -> select(
                    'stores.name as store',
                    'items.name as item',
                    DB::raw('9 as type'),
                    DB::raw('0 as quantity_in'),
                    'retuen_purchase_details.quantity as quantity_out',
                    'retuen_purchases.date'

                )
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->item_id != "") {
                        $query->where('retuen_purchase_details.material_id', '=', $request->item_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('retuen_purchases.store_id', '=', $request->store_id);
                    }
                })
                -> where('retuen_purchases.state' , '=' , 1);


            $sales = DB::table('sales')
                -> join('stores', 'sales.store_id', '=', 'stores.id')
                -> join('sales_details', 'sales.id', '=', 'sales_details.bill_id')
                -> join('items', 'sales_details.item_id', '=', 'items.id')
               -> select(
                    'stores.name as store',
                    'items.name as item',
                    DB::raw('3 as type'),
                    DB::raw('0 as quantity_in'),
                   'sales_details.quantity as quantity_out',
                    'sales.date'

                )
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->item_id != "") {
                        $query->where('sales_details.item_id', '=', $request->item_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('sales.store_id', '=', $request->store_id);
                    }
                })
                -> where('sales.state' , '=' , 1);

                $salesReturn = DB::table('return_sales')
                -> join('stores', 'return_sales.store_id', '=', 'stores.id')
                -> join('return_sales_details', 'return_sales.id', '=', 'return_sales_details.bill_id')
                -> join('items', 'return_sales_details.item_id', '=', 'items.id')
               -> select(
                    'stores.name as store',
                    'items.name as item',
                    DB::raw('8 as type'),
                    'return_sales_details.quantity as quantity_in',
                    DB::raw('0 as quantity_out'),
                    'return_sales.date'

                )
                ->where(function ($query) use ($request) {
                    // Apply condition for item_id based on request
                    if ($request->item_id != "") {
                        $query->where('return_sales_details.item_id', '=', $request->item_id);
                    }
                })
                ->where(function ($query) use ($request) {
                    // Apply condition for store_id based on request
                    if ($request->store_id != "") {
                        $query->where('return_sales.store_id', '=', $request->store_id);
                    }
                })
                -> where('return_sales.state' , '=' , 1);





            $union = $stock -> unionAll($sales) -> unionAll($purchases) -> unionAll($purchasesReturn) -> unionAll($salesReturn) ;

             $data = DB::query()
            ->fromSub($union, 't')
            ->orderBy('date', 'asc') // or 'desc' if you want latest first
            ->get();




            return view('admin.Reports.stockMovementReport', compact('data' , 'type'));



        }



    }


     public function clientAccountSearch()
    {

        if (!Gate::allows('page-access', [19, 'view'])) {
            abort(403);
        }
        $clients = Client::all();
        return view('admin.Reports.clientAccountSearch', compact('clients'));
    }
    public function clientAccountReport(Request $request){


        $client = Client::find($request -> client_id);
        $brfors = [];
        $before = [
            'client_name' => '',
            'debit' => 0 ,
            'credit' => 0
        ];

        if($request -> has('isDateFrom')){
            $from_date = $request -> from_date ;
        } else {
            $from_date = "" ;
        }
        if($request -> has('isDateTo')){
            $to_date = $request -> to_date ;
        } else {
            $to_date = "" ;
        }

        //debit
        $recipits = DB::table('recipits')
            ->join('clients', 'recipits.supplier_id', '=', 'clients.id')
            -> where('recipits.supplier_id' , '=' , $request -> client_id)
            ->select(
                'recipits.id as docId',
                'recipits.bill_number as docNumber',
                'recipits.date as docDate',
                'recipits.amount as amount',
                'clients.name as client',
                DB::raw('5 as type')  // Static column
            );


        //credit
        $catchs = DB::table('catch_recipits')
            ->join('clients', 'catch_recipits.client_id', '=', 'clients.id')
            ->where('catch_recipits.client_id', '=', $request->client_id)
            ->select(
                'catch_recipits.id as docId',
                'catch_recipits.bill_number as docNumber',
                'catch_recipits.date as docDate',
                'catch_recipits.amount as amount',
                'clients.name as client',
                DB::raw("6 as type")
            );



        //debit
        $sales = DB::table('sales')
            ->join('clients', 'sales.client_id', '=', 'clients.id')
            -> where('sales.client_id' , '=' , $request -> client_id)
            ->select(
                'sales.id as docId',
                'sales.bill_number as docNumber',
                'sales.date as docDate',
                'sales.net as amount',
                'clients.name as client',
                DB::raw('3 as type'));



    //credit
        $purchases = DB::table('purchases')
            ->join('clients', 'purchases.supplier_id', '=', 'clients.id')
            -> where('purchases.supplier_id' , '=' , $request -> client_id)
            ->select(
                'purchases.id as docId',
                'purchases.bill_number as docNumber',
                'purchases.date as docDate',
                'purchases.net as amount',
                'clients.name as client',
                DB::raw('7 as type'));


        //credit

        $return_sales = DB::table('return_sales')
            ->join('clients', 'return_sales.client_id', '=', 'clients.id')
            -> where('return_sales.client_id' , '=' , $request -> client_id)
            ->select(
                'return_sales.id as docId',
                'return_sales.bill_number as docNumber',
                'return_sales.date as docDate',
                'return_sales.net as amount',
                'clients.name as client',
                DB::raw('8 as type'));


                //debit

        $return_purchases = DB::table('retuen_purchases')
            ->join('clients', 'retuen_purchases.supplier_id', '=', 'clients.id')
            -> where('retuen_purchases.supplier_id' , '=' , $request -> client_id)
            ->select(
                'retuen_purchases.id as docId',
                'retuen_purchases.bill_number as docNumber',
                'retuen_purchases.date as docDate',
                'retuen_purchases.net as amount',
                'clients.name as client',
                DB::raw('9 as type'));

              //  return $return_purchases -> get() ;

         $account = ClientAccount::where('client_id' , '=' , $request -> client_id) -> first();

        // return $account -> opening_balance_debit ;

         $client = Client::find($request -> client_id) ;







        if ($request->has('isDateFrom')) {
            $recipitsBeriod = clone $recipits;
            $catchsBeriod = clone $catchs;
            $salesBeriod = clone $sales;
            $purchasesBeriod = clone $purchases;
            $salesReturnsBeriod = clone $return_sales;
            $purchaseReturnsBeriod = clone $return_purchases;

           // return $catchsBeriod -> get();


            $recipitsBeriod = $recipitsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));


            $catchsBeriod = $catchsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));


            $salesBeriod = $salesBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));

            $purchasesBeriod = $purchasesBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));

            $salesReturnsBeriod = $salesReturnsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));

            $purchaseReturnsBeriod = $purchaseReturnsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));






            $recipitsBefore = $recipits->whereDate('date', '<', Carbon::parse($request->from_date));

            $catchsBefore = $catchs->whereDate('date', '<', Carbon::parse($request->from_date));

           // return $catchsBeriod -> get() ;

            $salesBefore = $sales->whereDate('date', '<', Carbon::parse($request->from_date));

            $purchasesBefore = $purchases->whereDate('date', '<', Carbon::parse($request->from_date));

            $salesReturnBefore = $return_sales->whereDate('date', '<', Carbon::parse($request->from_date));

            $purchasesReturnBefore = $return_purchases->whereDate('date', '<', Carbon::parse($request->from_date));


            $dataBefore =$recipitsBefore -> unionAll($catchsBefore) -> unionAll($salesBefore) -> unionAll($purchasesBefore)
                -> unionAll($salesReturnBefore) -> unionAll($purchasesReturnBefore)  ;

            $debit = 0 ;
            $credit = 0 ;

            //debit => 5 , 3 , 9
            // credit => 6 , 7 , 8
            foreach($dataBefore -> get() as $item){
                if($item -> type == 5 ||  $item -> type == 3 || $item -> type == 9 ){
                    $debit += $item -> amount ;
                } else {
                    $credit += $item -> amount ;
                }

            }
            $before = [
                'debit' => $debit ,
                'credit' => $credit
            ];
           // array_push($brfors , $before);


            $data = $recipitsBeriod -> unionAll($catchsBeriod) -> unionAll($salesBeriod) -> unionAll($purchasesBeriod)
                -> unionAll($salesReturnsBeriod) -> unionAll($purchaseReturnsBeriod) ;

        } else {
            $before = [
                'debit' => 0,
                'credit' => 0
            ];
          //  array_push($brfors, $before);

            $data = $recipits->unionAll($catchs) -> unionAll($sales) -> unionAll($purchases)
                -> unionAll($return_sales) -> unionAll($return_purchases) ;



        }
            $type = $request -> report_type ;


            if($request -> report_type == 1 ){
                $data = $data->orderBy('docDate', 'ASC')->get();

               // return $data ;
                return view('admin.Reports.clientAccountReport', compact('data', 'before' , 'account' , 'client' , 'type' , 'from_date' , 'to_date'));
            }

            else if ($request -> report_type == 0) {

                $result = [];
                $data  = $data->orderBy('docDate', 'ASC')->get();
                $total = [
                    'debit' => 0,
                    'credit' => 0
                ];
                    foreach ($data as $row) {
                        $amount = (float)$row->amount;
                        $mtype = (int)$row->type;

                        if (in_array($mtype, [5, 3, 9])) {
                            $total['debit'] += $amount;
                        } else {
                            $total['credit'] += $amount;
                        }
                    }

                    //return $data ;




                return view('admin.Reports.clientAccountReportTotal', compact('total' , 'before' , 'account' , 'client' ,  'type' , 'from_date' , 'to_date' ));


            }


    }

    public function clientAccountPrint(Request $request){

     $client = Client::find($request -> client_id);
        $brfors = [];
        $before = [
            'client_name' => '',
            'debit' => 0 ,
            'credit' => 0
        ];


            $from_date = $request -> from_date ;
            $to_date = $request -> to_date ;


        //debit
        $recipits = DB::table('recipits')
            ->join('clients', 'recipits.supplier_id', '=', 'clients.id')
            -> where('recipits.supplier_id' , '=' , $request -> client_id)
            ->select(
                'recipits.id as docId',
                'recipits.bill_number as docNumber',
                'recipits.date as docDate',
                'recipits.amount as amount',
                'clients.name as client',
                DB::raw('5 as type')  // Static column
            );


        //credit
        $catchs = DB::table('catch_recipits')
            ->join('clients', 'catch_recipits.client_id', '=', 'clients.id')
            ->where('catch_recipits.client_id', '=', $request->client_id)
            ->select(
                'catch_recipits.id as docId',
                'catch_recipits.bill_number as docNumber',
                'catch_recipits.date as docDate',
                'catch_recipits.amount as amount',
                'clients.name as client',
                DB::raw("6 as type")
            );



        //debit
        $sales = DB::table('sales')
            ->join('clients', 'sales.client_id', '=', 'clients.id')
            -> where('sales.client_id' , '=' , $request -> client_id)
            ->select(
                'sales.id as docId',
                'sales.bill_number as docNumber',
                'sales.date as docDate',
                'sales.net as amount',
                'clients.name as client',
                DB::raw('3 as type'));



    //credit
        $purchases = DB::table('purchases')
            ->join('clients', 'purchases.supplier_id', '=', 'clients.id')
            -> where('purchases.supplier_id' , '=' , $request -> client_id)
            ->select(
                'purchases.id as docId',
                'purchases.bill_number as docNumber',
                'purchases.date as docDate',
                'purchases.net as amount',
                'clients.name as client',
                DB::raw('7 as type'));


        //credit

        $return_sales = DB::table('return_sales')
            ->join('clients', 'return_sales.client_id', '=', 'clients.id')
            -> where('return_sales.client_id' , '=' , $request -> client_id)
            ->select(
                'return_sales.id as docId',
                'return_sales.bill_number as docNumber',
                'return_sales.date as docDate',
                'return_sales.net as amount',
                'clients.name as client',
                DB::raw('8 as type'));


                //debit

        $return_purchases = DB::table('retuen_purchases')
            ->join('clients', 'retuen_purchases.supplier_id', '=', 'clients.id')
            -> where('retuen_purchases.supplier_id' , '=' , $request -> client_id)
            ->select(
                'retuen_purchases.id as docId',
                'retuen_purchases.bill_number as docNumber',
                'retuen_purchases.date as docDate',
                'retuen_purchases.net as amount',
                'clients.name as client',
                DB::raw('9 as type'));

              //  return $return_purchases -> get() ;

         $account = ClientAccount::where('client_id' , '=' , $request -> client_id) -> first();

        // return $account -> opening_balance_debit ;

         $client = Client::find($request -> client_id) ;







        if ($from_date != "") {
            $recipitsBeriod = clone $recipits;
            $catchsBeriod = clone $catchs;
            $salesBeriod = clone $sales;
            $purchasesBeriod = clone $purchases;
            $salesReturnsBeriod = clone $return_sales;
            $purchaseReturnsBeriod = clone $return_purchases;

           // return $catchsBeriod -> get();


            $recipitsBeriod = $recipitsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));


            $catchsBeriod = $catchsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));


            $salesBeriod = $salesBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));

            $purchasesBeriod = $purchasesBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));

            $salesReturnsBeriod = $salesReturnsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));

            $purchaseReturnsBeriod = $purchaseReturnsBeriod->whereDate('date', '>=', Carbon::parse($request->from_date))
                ->whereDate('date', '<=', Carbon::parse($request->to_date));






            $recipitsBefore = $recipits->whereDate('date', '<', Carbon::parse($request->from_date));

            $catchsBefore = $catchs->whereDate('date', '<', Carbon::parse($request->from_date));

           // return $catchsBeriod -> get() ;

            $salesBefore = $sales->whereDate('date', '<', Carbon::parse($request->from_date));

            $purchasesBefore = $purchases->whereDate('date', '<', Carbon::parse($request->from_date));

            $salesReturnBefore = $return_sales->whereDate('date', '<', Carbon::parse($request->from_date));

            $purchasesReturnBefore = $return_purchases->whereDate('date', '<', Carbon::parse($request->from_date));


            $dataBefore =$recipitsBefore -> unionAll($catchsBefore) -> unionAll($salesBefore) -> unionAll($purchasesBefore)
                -> unionAll($salesReturnBefore) -> unionAll($purchasesReturnBefore)  ;

            $debit = 0 ;
            $credit = 0 ;

            //debit => 5 , 3 , 9
            // credit => 6 , 7 , 8
            foreach($dataBefore -> get() as $item){
                if($item -> type == 5 ||  $item -> type == 3 || $item -> type == 9 ){
                    $debit += $item -> amount ;
                } else {
                    $credit += $item -> amount ;
                }

            }
            $before = [
                'debit' => $debit ,
                'credit' => $credit
            ];
           // array_push($brfors , $before);


            $data = $recipitsBeriod -> unionAll($catchsBeriod) -> unionAll($salesBeriod) -> unionAll($purchasesBeriod)
                -> unionAll($salesReturnsBeriod) -> unionAll($purchaseReturnsBeriod) ;

        } else {
            $before = [
                'debit' => 0,
                'credit' => 0
            ];
          //  array_push($brfors, $before);

            $data = $recipits->unionAll($catchs) -> unionAll($sales) -> unionAll($purchases)
                -> unionAll($return_sales) -> unionAll($return_purchases) ;



        }
            $type = $request -> type ;

          //  return $request ;
            if($request -> type == 1 ){
                $data = $data->orderBy('docDate', 'ASC')->get();

               // return $data ;
                return view('admin.Reports.clientAccountPrint', compact('data', 'before' , 'account' , 'client' , 'type' , 'from_date' , 'to_date'));
            }

            else if ($request -> type == 0) {

                $result = [];
                $data  = $data->orderBy('docDate', 'ASC')->get();
                $total = [
                    'debit' => 0,
                    'credit' => 0
                ];
                    foreach ($data as $row) {
                        $amount = (float)$row->amount;
                        $type = (int)$row->type;

                        if (in_array($type, [5, 3, 9])) {
                            $total['debit'] += $amount;
                        } else {
                            $total['credit'] += $amount;
                        }
                    }

                    //return $data ;




                return view('admin.Reports.clientAccountTotalPrint', compact('total' , 'before' , 'account' , 'client' ,  'type' , 'from_date' , 'to_date' ));


            }

    }

    public function safeMovementSearch()
    {

        if (!Gate::allows('page-access', [19, 'view'])) {
            abort(403);
        }


        $safes = Safe::all();
        return view('admin.Reports.safeMovementSearch', compact('safes' ));

    }

    public function safeMovementReport(Request $request)
    {
        //credit
        $recipits = DB::table('recipits')
            ->join('clients', 'recipits.supplier_id', '=', 'clients.id')
            ->join('safes', 'recipits.safe_id', '=', 'safes.id')
            -> where('recipits.safe_id' , '=' , $request -> safe_id)
            ->select(
                'recipits.id as docId',
                'recipits.bill_number as docNumber',
                'recipits.date as docDate',
                'recipits.amount as amount',
                'clients.name as client',
                'safes.name as safe',
                DB::raw('5 as type')  // Static column
            );
            //credit

        $boxes = DB::table('box_recipits')
            ->join('recipit_types', 'box_recipits.recipit_type', '=', 'recipit_types.id')
            ->join('safes', 'box_recipits.safe_id', '=', 'safes.id')
            -> where('box_recipits.safe_id' , '=' , $request -> safe_id)
            ->select(
                'box_recipits.id as docId',
                'box_recipits.bill_number as docNumber',
                'box_recipits.date as docDate',
                'box_recipits.amount as amount',
                'recipit_types.name as client',
                'safes.name as safe',
                DB::raw('10 as type')  // Static column
            );

            //debit
        $catchs = DB::table('catch_recipits')
            ->join('clients', 'catch_recipits.client_id', '=', 'clients.id')
            ->join('safes', 'catch_recipits.safe_id', '=', 'safes.id')
            -> where('catch_recipits.safe_id' , '=' , $request -> safe_id)
            ->select(
                'catch_recipits.id as docId',
                'catch_recipits.bill_number as docNumber',
                'catch_recipits.date as docDate',
                'catch_recipits.amount as amount',
                'clients.name as client',
                'safes.name as safe',
                DB::raw("6 as type")
            );

            //debit
            $boxesCath = DB::table('box_catches')
            ->join('catch_types', 'box_catches.catch_type', '=', 'catch_types.id')
            ->join('safes', 'box_catches.safe_id', '=', 'safes.id')
            -> where('box_catches.safe_id' , '=' , $request -> safe_id)
            ->select(
                'box_catches.id as docId',
                'box_catches.bill_number as docNumber',
                'box_catches.date as docDate',
                'box_catches.amount as amount',
                'catch_types.name as client',
                'safes.name as safe',
                DB::raw('11 as type')  // Static column
            );

            $account = SafeBalance::where('safe_id' , '=' , $request -> safe_id) -> first();






        $isSearchByDate = 0 ;

        if ($request->has('isFromDate') && $request->filled('fromDate')) {

            $isSearchByDate = 1 ;
            $recipits = $recipits->whereDate('recipits.date', '>=', Carbon::parse($request->fromDate) );
            $boxes = $boxes->whereDate('box_recipits.date', '>=', Carbon::parse($request->fromDate) );
            $catchs = $catchs->whereDate('catch_recipits.date', '>=', Carbon::parse($request->fromDate) );
            $boxesCath = $boxesCath->whereDate('box_catches.date', '>=', Carbon::parse($request->fromDate) );


        } else {
            $request->fromDate = "" ;
        }



        if ($request->has('isToDate') && $request->filled('toDate')) {
            $isSearchByDate = 1 ;
            $recipits = $recipits->whereDate('recipits.date', '<=', Carbon::parse($request->toDate) );
            $boxes = $boxes->whereDate('box_recipits.date', '<=', Carbon::parse($request->toDate) );
            $catchs = $catchs->whereDate('catch_recipits.date', '<=', Carbon::parse($request->toDate) );
            $boxesCath = $boxesCath->whereDate('box_catches.date', '<=', Carbon::parse($request->toDate) );
        } else {
            $request->toDate = "" ;
        }



        $data = $recipits -> unionAll($boxes) -> unionAll($catchs) -> unionAll($boxesCath) ;
        $data = $data->orderBy('docDate', 'ASC')->get();


       // return $data ;

        $fromDate = $request -> fromDate ;
        $toDate = $request -> toDate ;
        $safe = Safe::find($request -> safe_id);

        $type = $request -> reportType ;


        if($request -> reportType == 1){

            $totalDebit = 0;
            $totalCredit = 0;

                foreach ($data as $doc) {
                    if (in_array($doc->type, [6, 11])) {
                        $totalDebit += $doc->amount;
                    } elseif (in_array($doc->type, [5, 10, 4])) {
                        $totalCredit += $doc->amount;
                    }
                }

                $netBalance = $totalDebit - $totalCredit;


            return view('admin.Reports.safeMovementReport', compact('data' ,'isSearchByDate' , 'account' ,'fromDate' , 'toDate' , 'safe' , 'type' ,
            'totalDebit' , 'totalCredit' , 'netBalance'
            ));

        } else {
            $total = [
                        'credit' => 0,
                        'debit' => 0
                    ];

            $safe = Safe::find($request -> safe_id);
          //  return $safe ;
            foreach ($data as $row) {
                $amount = (float)$row->amount;

                $type =(int)$row->type;



                // Determine category
                if (in_array($type, [5, 10])) {
                    $total['credit'] += $amount;
                } elseif (in_array($type, [6, 11])) {
                    $total['debit'] += $amount;
                }
            }





            return view('admin.Reports.safeMovementReportTotal', compact('safe','total', 'account','isSearchByDate' , 'fromDate' , 'toDate' , 'type'));
        }




    }

    public function safeMovementPrint(Request $request){
        //credit
        $recipits = DB::table('recipits')
            ->join('clients', 'recipits.supplier_id', '=', 'clients.id')
            ->join('safes', 'recipits.safe_id', '=', 'safes.id')
            -> where('recipits.safe_id' , '=' , $request -> safe_id)
            ->select(
                'recipits.id as docId',
                'recipits.bill_number as docNumber',
                'recipits.date as docDate',
                'recipits.amount as amount',
                'clients.name as client',
                'safes.name as safe',
                DB::raw('5 as type')  // Static column
            );
            //credit

        $boxes = DB::table('box_recipits')
            ->join('recipit_types', 'box_recipits.recipit_type', '=', 'recipit_types.id')
            ->join('safes', 'box_recipits.safe_id', '=', 'safes.id')
            -> where('box_recipits.safe_id' , '=' , $request -> safe_id)
            ->select(
                'box_recipits.id as docId',
                'box_recipits.bill_number as docNumber',
                'box_recipits.date as docDate',
                'box_recipits.amount as amount',
                'recipit_types.name as client',
                'safes.name as safe',
                DB::raw('10 as type')  // Static column
            );

            //debit
        $catchs = DB::table('catch_recipits')
            ->join('clients', 'catch_recipits.client_id', '=', 'clients.id')
            ->join('safes', 'catch_recipits.safe_id', '=', 'safes.id')
            -> where('catch_recipits.safe_id' , '=' , $request -> safe_id)
            ->select(
                'catch_recipits.id as docId',
                'catch_recipits.bill_number as docNumber',
                'catch_recipits.date as docDate',
                'catch_recipits.amount as amount',
                'clients.name as client',
                'safes.name as safe',
                DB::raw("6 as type")
            );

            //debit
            $boxesCath = DB::table('box_catches')
            ->join('catch_types', 'box_catches.catch_type', '=', 'catch_types.id')
            ->join('safes', 'box_catches.safe_id', '=', 'safes.id')
            -> where('box_catches.safe_id' , '=' , $request -> safe_id)
            ->select(
                'box_catches.id as docId',
                'box_catches.bill_number as docNumber',
                'box_catches.date as docDate',
                'box_catches.amount as amount',
                'catch_types.name as client',
                'safes.name as safe',
                DB::raw('11 as type')  // Static column
            );

            $account = SafeBalance::where('safe_id' , '=' , $request -> safe_id) -> first();






        $isSearchByDate = $request ->  isSearchByDate  ;

        if ($request ->  isSearchByDate > 0) {


            $recipits = $recipits->whereDate('recipits.date', '>=', Carbon::parse($request->fromDate) )
            -> whereDate('recipits.date', '<=', Carbon::parse($request->toDate));
            $boxes = $boxes->whereDate('box_recipits.date', '>=', Carbon::parse($request->fromDate) )
            ->whereDate('box_recipits.date', '<=', Carbon::parse($request->toDate) );
            $catchs = $catchs->whereDate('catch_recipits.date', '>=', Carbon::parse($request->fromDate) )
            ->whereDate('catch_recipits.date', '<=', Carbon::parse($request->toDate) );
            $boxesCath = $boxesCath->whereDate('box_catches.date', '>=', Carbon::parse($request->fromDate) )
            ->whereDate('box_catches.date', '<=', Carbon::parse($request->toDate) );


        } else {
            $request-> fromDate = "" ;
            $request-> toDate = "" ;
        }







        $data = $recipits -> unionAll($boxes) -> unionAll($catchs) -> unionAll($boxesCath) ;
        $data = $data->orderBy('docDate', 'ASC')->get();


       // return $data ;

        $fromDate = $request -> fromDate ;
        $toDate = $request -> toDate ;
        $safe = Safe::find($request -> safe_id);

        $type = $request -> type ;


        if($request -> type == 1){
              $totalDebit = 0;
            $totalCredit = 0;

                foreach ($data as $doc) {
                    if (in_array($doc->type, [6, 11])) {
                        $totalDebit += $doc->amount;
                    } elseif (in_array($doc->type, [5, 10, 4])) {
                        $totalCredit += $doc->amount;
                    }
                }

                $netBalance = $totalDebit - $totalCredit;

            return view('admin.Reports.safeMovementPrint', compact('data' ,'isSearchByDate' , 'account' ,'fromDate' ,
             'toDate' , 'safe' , 'type' , 'totalDebit' , 'totalCredit' , 'netBalance'));

        } else {
            $total = [
                        'credit' => 0,
                        'debit' => 0
                    ];

            $safe = Safe::find($request -> safe_id);
          //  return $safe ;
            foreach ($data as $row) {
                $amount = (float)$row->amount;

                $type =(int)$row->type;



                // Determine category
                if (in_array($type, [5, 10])) {
                    $total['credit'] += $amount;
                } elseif (in_array($type, [6, 11])) {
                    $total['debit'] += $amount;
                }
            }





            return view('admin.Reports.safeMovementTotalPrint', compact('safe','total', 'account','isSearchByDate' , 'fromDate' , 'toDate' , 'type'));
        }
    }


    public function supplierAccountSettlementSearch()
    {
        $dayTranslations = [
            'Sunday'    => 'الأحد',
            'Monday'    => 'الإثنين',
            'Tuesday'   => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday'  => 'الخميس',
            'Friday'    => 'الجمعة',
            'Saturday'  => 'السبت',
        ];

        $suppliers = Client::where('type' , '<>' , 0 ) -> get();
        $weaklyMeals = DB::table('weakly_milk_meals')
            -> select(
                'weakly_milk_meals.id',
                DB::raw('DAYNAME(weakly_milk_meals.start_date) as from_day_name_en'),
                DB::raw('DAYNAME(weakly_milk_meals.end_date) as to_day_name_en'),
                DB::raw('DATE(weakly_milk_meals.start_date) as start_date'),
                DB::raw('DATE(weakly_milk_meals.end_date) as end_date'),

            ) -> where('weakly_milk_meals.state' , '=' , 1) -> get();

        foreach ($weaklyMeals as $meal) {
            $meal->from_day_name_ar = $dayTranslations[$meal->from_day_name_en] ?? $meal->from_day_name_en;
            $meal->to_day_name_ar = $dayTranslations[$meal->to_day_name_en] ?? $meal->to_day_name_en;
        }

        return view('admin.Reports.supplierSettlementSearch', compact('suppliers'  , 'weaklyMeals'));

    }

    public function supplierAccountSettlementReport(Request $request)
    {

        $dayTranslations = [
            'Sunday'    => 'الأحد',
            'Monday'    => 'الإثنين',
            'Tuesday'   => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday'  => 'الخميس',
            'Friday'    => 'الجمعة',
            'Saturday'  => 'السبت',
        ];
        $meals = DB::table('daily_milk_meals')
            ->join('clients', 'daily_milk_meals.supplier_id', '=', 'clients.id')
            ->join('weakly_milk_meals', 'weakly_milk_meals.id', '=', 'daily_milk_meals.weakly_meal_id')
            ->select(
                'clients.name as client_name',
                'weakly_milk_meals.code as weakly_meal_code',
                'weakly_milk_meals.start_date',
                'weakly_milk_meals.end_date',

                DB::raw('MIN(daily_milk_meals.id) as meal_id'),

                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 0 THEN daily_milk_meals.buffalo_weight END) as morning_buffalo_weight'),
                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 0 THEN daily_milk_meals.bovine_weight END) as morning_bovine_weight'),

                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 1 THEN daily_milk_meals.buffalo_weight END) as evening_buffalo_weight'),
                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 1 THEN daily_milk_meals.bovine_weight END) as evening_bovine_weight'),

                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 0 THEN daily_milk_meals.total END) as morning_total'),
                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 1 THEN daily_milk_meals.total END) as evening_total'),

                // Meal code by type
                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 0 THEN daily_milk_meals.code END) as morning_meal'),
                DB::raw('MAX(CASE WHEN daily_milk_meals.type = 1 THEN daily_milk_meals.code END) as evening_meal'),

                DB::raw("DAYNAME(MIN(daily_milk_meals.date)) as day_name"),

            )
            ->where('daily_milk_meals.weakly_meal_id', '=', $request -> meal_id)
            ->where('daily_milk_meals.supplier_id', '=', $request -> supplier_id)
            ->groupBy(
                'clients.name',
                'weakly_milk_meals.code',
                'weakly_milk_meals.start_date',
                'weakly_milk_meals.end_date'
            )
            ->orderBy('meal_id', 'asc')
            ->get();

        $wmeal = DB::table('weakly_milk_meals')
            -> select(
                'weakly_milk_meals.id',
                DB::raw('DAYNAME(weakly_milk_meals.start_date) as from_day_name_en'),
                DB::raw('DAYNAME(weakly_milk_meals.end_date) as to_day_name_en'),
                DB::raw('DATE(weakly_milk_meals.start_date) as start_date'),
                DB::raw('DATE(weakly_milk_meals.end_date) as end_date'),

            ) -> where('weakly_milk_meals.id' , '=' , $request -> meal_id)

            -> get() -> first();

        if($wmeal){
            $wmeal->from_day_name_ar = $dayTranslations[$wmeal->from_day_name_en] ?? $wmeal->from_day_name_en;
            $wmeal->to_day_name_ar = $dayTranslations[$wmeal->to_day_name_en] ?? $wmeal->to_day_name_en;
        }

        $supplier_id = $request -> supplier_id ;

        $totalMorning = $meals->sum('morning_total');
        $totalEvening = $meals->sum('evening_total');

        $amount = $totalMorning + $totalEvening;

        $suppliers = Client::where('type' , '<>' , 0 ) -> get();
        $safes = Safe::all();
        return view('admin.Reports.supplierSettlementReport', compact('meals' , 'wmeal' , 'supplier_id' , 'amount' , 'suppliers' , 'safes'));

    }

    public function dailyMealsSearch()
    {
        $dayTranslations = [
            'Sunday'    => 'الأحد',
            'Monday'    => 'الإثنين',
            'Tuesday'   => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday'  => 'الخميس',
            'Friday'    => 'الجمعة',
            'Saturday'  => 'السبت',
        ];
        //dailyMealsSearch
        $suppliers = Client::where('type' , '<>' , 0 ) -> get();
        $meals = DB::table('weakly_milk_meals')
            -> select(
                'weakly_milk_meals.id',
                DB::raw('DAYNAME(weakly_milk_meals.start_date) as from_day_name_en'),
                DB::raw('DAYNAME(weakly_milk_meals.end_date) as to_day_name_en'),
                DB::raw('DATE(weakly_milk_meals.start_date) as start_date'),
                DB::raw('DATE(weakly_milk_meals.end_date) as end_date'),

            )

            -> get() ;



            foreach ($meals as $meal) {
                $meal->from_day_name_ar = $dayTranslations[$meal->from_day_name_en] ?? $meal->from_day_name_en;
                $meal->to_day_name_ar = $dayTranslations[$meal->to_day_name_en] ?? $meal->to_day_name_en;
            }



        return view('admin.Reports.dailyMealsSearch', compact('suppliers'  , 'meals'));

    }
}
