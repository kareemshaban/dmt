<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Items;
use App\Models\ReturnSales;
use App\Models\ReturnSalesDetails;
use App\Models\Sales;
use App\Models\SalesDetails;
use App\Models\Store;
use App\Models\StoreQuantity;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReturnSalesController extends Controller
{


  public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
          if (!Gate::allows('page-access', [11, 'view'])) {
            abort(403);
        }


        $docs = DB::table('return_sales')
            -> leftJoin('sales', 'sales.id', '=', 'return_sales.sales_id')
            -> join('clients' , 'clients.id', '=', 'return_sales.client_id')
            -> join('stores' , 'stores.id', '=', 'return_sales.store_id')
            -> select('return_sales.*' , 'clients.name as client_name' ,
                'stores.name as store_name' , 'sales.bill_number as original_invoice')
            -> get();


        return view('admin.ReturnSales.index', compact('docs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($sales_id)
    {
        if($sales_id > 0){
        $sales = DB::table('sales')
            -> join('clients' , 'clients.id', '=', 'sales.client_id')
            -> join('stores' , 'stores.id', '=', 'sales.store_id')
            -> select('sales.*' , 'clients.name as client_name' , 'stores.name as store_name')
            -> where('sales.id' , $sales_id) -> first();

        $salesDetails = DB::table('sales_details')
            -> join('items' , 'sales_details.item_id' , '=' , 'items.id')
            -> select('sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('sales_details.bill_id' , $sales_id) -> get() ;
        return view('admin.ReturnSales.create', compact( 'sales' , 'salesDetails' ));
        } else {

            $clients = Client::where('type' , '<>' , 1) -> get();
            $stores = Store::all();
             return view('admin.ReturnSales.create2', compact( 'clients' , 'stores' ));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      // return $request ;
               $request->validate([
                'bill_number' => 'required|unique:return_sales,bill_number',
                'date' => 'required',
                'store_id' => 'required',
                'client_id' => 'required',
            ]
            , [
                'bill_number.required' => __('main.bill_number_required'),
                'bill_number.unique'   => __('main.bill_number_unique'),
                'date.required' => __('main.date_required'),
                'store_id.required'   => __('main.store_required'),
                'client_id.required'   => __('main.client_required'),
            ]
        );

        //create purchase
        //create purchase details
        // no store effect
        // no supplier account effect


        if($request -> sales_id > 0) {
        foreach ($request->item_id as $index => $itemId) {
            $returnQty = floatval($request->returnedQuantity[$index]);

            if ($returnQty <= 0) continue; // Ignore zero quantities

            $itemStock = StoreQuantity::where('store_id', $request->store_id)
                ->where('item_id', $itemId)
                ->first();

            $availableQty = 0;

            if ($itemStock) {
                $availableQty = floatval($itemStock->opening_quantity) + floatval($itemStock->balance);
            }

            if ($returnQty > $availableQty) {
                $itemName = Items::find($itemId)->name ;
                return redirect()->back()
                    ->with('error', "الكمية المرتجعة للصنف ($itemName) أكبر من الكمية الموجودة في المخزن ($availableQty)");
            }
        }
    }


        $id = ReturnSales::create([
            'bill_number' => $request -> bill_number,
            'sales_id' => $request -> sales_id ,
            'date' => Carbon::parse($request -> date) ,
            'store_id' => $request -> store_id,
            'client_id' => $request -> client_id,
            'notes' => $request -> notes ?? "",
            'net' => $request -> net ,
            'state' => 0,
            'total_items_qnt' => $request -> total_items_qnt ?? 0 ,
            'user_ins' => Auth::user() -> id ,
            'user_upd' => 0
        ]) -> id;

        $this -> storeDetails($request , $id);

        return redirect() -> route('return_sales') -> with('success', __('main.saved'));
    }

    public function storeDetails(Request $request , $id)
    {
        $details = ReturnSalesDetails::where('bill_id' , $id) -> get() ;
        foreach ($details as $detail) {
            $detail -> delete();
        }
        for ($i = 0 ; $i < count($request -> item_id ) ; $i++){
            //we create details for the items only has returnedQuantity > 0
            if($request -> returnedQuantity[$i] > 0){
                ReturnSalesDetails::create([
                    'bill_id' => $id,
                    'item_id' =>  $request -> item_id[$i],
                    'quantity' => $request -> returnedQuantity[$i],
                    'price'  => $request -> price[$i],
                    'total'  => $request -> total[$i]
                ]);
            }



        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ReturnSales  $returnSales
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
         $invoice = DB::table('return_sales')
            -> leftJoin('sales', 'sales.id', '=', 'return_sales.sales_id')
            -> join('clients' , 'clients.id', '=', 'return_sales.client_id')
            -> join('stores' , 'stores.id', '=', 'return_sales.store_id')
            -> select('return_sales.*' , 'clients.name as client_name' ,
                'stores.name as store_name' , 'sales.bill_number as original_invoice')
            -> where('return_sales.id' , $id) -> first();


        $details = DB::table('return_sales_details')
            -> join('items' , 'return_sales_details.item_id' , '=' , 'items.id')
            -> select('return_sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('return_sales_details.bill_id' , $id) -> get() ;

        $sales = DB::table('sales')
            -> join('clients' , 'clients.id', '=', 'sales.client_id')
            -> join('stores' , 'stores.id', '=', 'sales.store_id')
            -> select('sales.*' , 'clients.name as client_name' , 'stores.name as store_name' )
            -> where('sales.id' , $invoice -> sales_id) -> first();

      //  return $purchase ;

        return view('admin.ReturnSales.view', compact('invoice' , 'details' , 'sales'));
    }

    public function print($id)
    {
         $invoice = DB::table('return_sales')
            -> leftJoin('sales', 'sales.id', '=', 'return_sales.sales_id')
            -> join('clients' , 'clients.id', '=', 'return_sales.client_id')
            -> join('stores' , 'stores.id', '=', 'return_sales.store_id')
            -> select('return_sales.*' , 'clients.name as client_name' ,
                'stores.name as store_name' , 'sales.bill_number as original_invoice')
            -> where('return_sales.id' , $id) -> first();


        $details = DB::table('return_sales_details')
            -> join('items' , 'return_sales_details.item_id' , '=' , 'items.id')
            -> select('return_sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('return_sales_details.bill_id' , $id) -> get() ;

        $sales = DB::table('sales')
            -> join('clients' , 'clients.id', '=', 'sales.client_id')
            -> join('stores' , 'stores.id', '=', 'sales.store_id')
            -> select('sales.*' , 'clients.name as client_name' , 'stores.name as store_name' )
            -> where('sales.id' , $invoice -> sales_id) -> first();

      //  return $purchase ;

        return view('admin.ReturnSales.print', compact('invoice' , 'details' , 'sales'));
    }

     public function printInvoice($id)
    {
        $invoice = DB::table('return_sales')
            -> join('clients' , 'clients.id', '=', 'return_sales.client_id')
            -> join('stores' , 'stores.id', '=', 'return_sales.store_id')
            -> select('return_sales.*' , 'clients.name as client_name' , 'stores.name as store_name')
            -> where('return_sales.id' , $id) -> first();

        $details = DB::table('return_sales_details')
            -> join('items' , 'return_sales_details.item_id' , '=' , 'items.id')
            -> select('return_sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('return_sales_details.bill_id' , $id) -> get() ;


        return view('admin.ReturnSales.print', compact('invoice' , 'details'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ReturnSales  $returnSales
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $rS = ReturnSales::find($id);
        if($rS -> sales_id > 0 ){
        $invoice = DB::table('return_sales')
            -> join('sales', 'sales.id', '=', 'return_sales.sales_id')
            -> join('clients' , 'clients.id', '=', 'return_sales.client_id')
            -> join('stores' , 'stores.id', '=', 'return_sales.store_id')
            -> select('return_sales.*' , 'clients.name as client_name' ,
                'stores.name as store_name' , 'sales.bill_number as original_invoice')
            -> where('return_sales.id' , $id) -> first();


        $details = DB::table('return_sales_details')
            -> join('items' , 'return_sales_details.item_id' , '=' , 'items.id')
            -> select('return_sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('return_sales_details.bill_id' , $id) -> get() ;

        $originals = SalesDetails::where('bill_id' , '=' , $invoice -> sales_id ) -> get() ;

        foreach ($details as $detail) {
            $original = $originals->firstWhere('item_id', $detail->item_id);

            if ($original) {
                $detail->original_qnt = $original->quantity;
            } else {
                $detail->original_qnt = 0; // fallback if not found
            }
        }

        $sales = DB::table('sales')
            -> join('clients' , 'clients.id', '=', 'sales.client_id')
            -> join('stores' , 'stores.id', '=', 'sales.store_id')
            -> select('sales.*' , 'clients.name as client_name' , 'stores.name as store_name' )
            -> where('sales.id' , $invoice -> sales_id) -> first();
       // return $details ;

        return view('admin.ReturnSales.edit', compact('invoice', 'details' , 'sales'));
        } else {
             $doc  = ReturnSales::find($id);
            $stores = Store::all();
             $clients = Client::where('type' , '<>' , 1) -> get();
            $details = DB::table('return_sales_details')
            -> join('items' , 'return_sales_details.item_id' , '=' , 'items.id')
            -> select('return_sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('return_sales_details.bill_id' , $id) -> get() ;

        return view('admin.ReturnSales.edit2', compact('doc', 'stores', 'clients' , 'details'));


        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ReturnSales  $returnSales
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
       // return $request ;
          $request->validate([
            'bill_number' => [
                'required',
                Rule::unique('return_sales', 'bill_number')->ignore($request -> id),
            ],
            'date' => 'required',
            'store_id' => 'required',
            'client_id' => 'required',
        ], [
            'bill_number.required' => __('main.bill_number_required'),
            'bill_number.unique'   => __('main.bill_number_unique'),
            'date.required' => __('main.date_required'),
            'store_id.required'   => __('main.store_required'),
            'client_id.required'   => __('main.client_required'),
        ]);

        $sales = ReturnSales::find($request -> id);
        if($sales){
            $sales -> update([
                'bill_number' => $request -> bill_number,
                'sales_id' => $request -> sales_id ,
                'date' => Carbon::parse($request -> date) ,
                'store_id' => $request -> store_id,
                'client_id' => $request -> client_id,
                'notes' => $request -> notes ?? "",
                'net' => $request -> net ,
                'state' => 0,
                'user_ins' => Auth::user() -> id ,
                'total_items_qnt' => $request -> total_items_qnt ?? 0 ,
                'user_upd' => 0

            ]);

            $this -> storeDetails($request , $sales -> id);

            return redirect() -> route('return_sales') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ReturnSales  $returnSales
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $sales = ReturnSales::find($id);
        if($sales){
            if($sales -> state == 0){
                $details = ReturnSalesDetails::where('bill_id' , $id) -> get() ;
                foreach ($details as $detail) {
                    $detail -> delete();
                }
                $sales -> delete();
                return redirect() -> route('return_sales') -> with('success', __('main.deleted'));
            } else {
                return redirect() -> route('return_sales') -> with('success', __('main.can_not_delete'));
            }
        }
    }

     public function getCode()
    {
        $docs = ReturnSales::all();
        $dId = 0;
        if (count($docs) > 0) {
            $dId = count($docs)  + 1;
        } else {
            $dId = 1;
        }

        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'RSI' . $padded;
        echo json_encode($code);
        exit();
    }


    public function postDoc($id)
    {
        try {
            $invoice = ReturnSales::find($id);
            if($invoice){

                //update store quantity

                $storeController = new StoreBalanceController();

                $details = ReturnSalesDetails::where('bill_id' , $id) -> get() ;
                foreach ($details as $detail) {
                    $storeController->updateItemStoreQuantity($invoice -> store_id, $detail -> item_id,
                         $detail -> quantity , 0);

                    //update original invoice details returned_qnt

                    $originalDetails = SalesDetails::where('bill_id' , $invoice -> sales_id)
                        -> where('item_id' , $detail -> item_id)
                        -> first() ;
                    if ($originalDetails) {
                        $originalDetails -> update([
                           'returnedQuantity' => $originalDetails -> returnedQuantity + $detail -> quantity,
                        ]);
                    }
                }

                //update supplier account

                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($invoice -> supplier_id , $invoice -> net , 0 );

                //update invoice state
                $invoice -> update([
                    'state' => 1
                ]);

                //update original invoice isReturned flag

                $sales = Sales::find($invoice->sales_id);
                if($sales){
                    $sales -> update([
                        'isReturned' => 1 ,
                        'total_returned_amount' => $invoice -> net
                    ]);
                }

                return redirect() -> route('return_sales') -> with('success', __('main.posted'));




            }
        }catch (QueryException $e){
            return redirect() -> route('return_sales') -> with('error', $e -> getMessage());

        }
    }
}
