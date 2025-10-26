<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Items;
use App\Models\Material;
use App\Models\MaterialQuantity;
use App\Models\Purchase;
use App\Models\PurchaseDetails;
use App\Models\RetuenPurchase;
use App\Models\RetuenPurchaseDetails;
use App\Models\Store;
use App\Models\StoreQuantity;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RetuenPurchaseController extends Controller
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
        //purchaseReturn

        $docs = DB::table('retuen_purchases')
            -> leftJoin('purchases', 'purchases.id', '=', 'retuen_purchases.purchase_id')
            -> join('clients' , 'clients.id', '=', 'retuen_purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'retuen_purchases.store_id')
            -> select('retuen_purchases.*' , 'clients.name as client_name' ,
                'stores.name as store_name' , 'purchases.bill_number as original_invoice')
            -> get();

        return view('admin.purchaseReturn.index', compact('docs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($purchase_id)
    {
        if($purchase_id > 0){
        $purchase = DB::table('purchases')
            -> join('clients' , 'clients.id', '=', 'purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'purchases.store_id')
            -> select('purchases.*' , 'clients.name as client_name' , 'stores.name as store_name')
            -> where('purchases.id' , $purchase_id) -> first();

        $purchaseDetails = DB::table('purchase_details')
            -> join('items' , 'purchase_details.material_id' , '=' , 'items.id')
            -> select('purchase_details.*' , 'items.name as material_name' , 'items.code as material_code')
            -> where('purchase_details.bill_id' , $purchase_id) -> get() ;
        return view('admin.purchaseReturn.create', compact( 'purchase' , 'purchaseDetails' ));
        } else {
              $stores = Store::all();
        $suppliers = Client::where('type' , '<>' , 0) -> get();
           return view('admin.purchaseReturn.create2' , compact('stores' , 'suppliers'));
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
                'bill_number' => 'required|unique:retuen_purchases,bill_number',
                'date' => 'required',
                'store_id' => 'required',
                'supplier_id' => 'required',
            ]
            , [
                'bill_number.required' => __('main.bill_number_required'),
                'bill_number.unique'   => __('main.bill_number_unique'),
                'date.required' => __('main.date_required'),
                'store_id.required'   => __('main.store_required'),
                'supplier_id.required'   => __('main.supplier_required'),
            ]
        );

        //create purchase
        //create purchase details
        // no store effect
        // no supplier account effect


        if($request -> purchase_id > 0){
        foreach ($request->material_id as $index => $materialId) {
            $returnQty = floatval($request->returnedQuantity[$index]);

            if ($returnQty <= 0) continue; // Ignore zero quantities

            $materialStock = StoreQuantity::where('store_id', $request->store_id)
                ->where('item_id', $materialId)
                ->first();

            $availableQty = 0;

            if ($materialStock) {
                $availableQty = floatval($materialStock->opening_quantity) + floatval($materialStock->balance);
            }

            if ($returnQty > $availableQty) {
                $itemName = Items::find($materialId)->name ;
                return redirect()->back()
                    ->with('error', "الكمية المرتجعة للصنف ($itemName) أكبر من الكمية الموجودة في المخزن ($availableQty)");
            }
        }
    }


        $id = RetuenPurchase::create([
            'bill_number' => $request -> bill_number,
            'purchase_id' => $request -> purchase_id ,
            'date' => Carbon::parse($request -> date) ,
            'store_id' => $request -> store_id,
            'supplier_id' => $request -> supplier_id,
            'notes' => $request -> notes ?? "",
            'net' => $request -> net ,
            'state' => 0,
            'user_ins' => Auth::user() -> id ,
            'user_upd' => 0
        ]) -> id;

        $this -> storeDetails($request , $id);

        return redirect() -> route('return-purchases') -> with('success', __('main.saved'));
    }

    public function storeDetails(Request $request , $id)
    {
        $details = RetuenPurchaseDetails::where('bill_id' , $id) -> get() ;
        foreach ($details as $detail) {
            $detail -> delete();
        }
        for ($i = 0 ; $i < count($request -> material_id ) ; $i++){
            //we create details for the items only has returnedQuantity > 0
            if($request -> returnedQuantity[$i] > 0){
                RetuenPurchaseDetails::create([
                    'bill_id' => $id,
                    'material_id' =>  $request -> material_id[$i],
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
     * @param  \App\Models\RetuenPurchase  $retuenPurchase
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $invoice = DB::table('retuen_purchases')
            -> leftJoin('purchases', 'purchases.id', '=', 'retuen_purchases.purchase_id')
            -> join('clients' , 'clients.id', '=', 'retuen_purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'retuen_purchases.store_id')
            -> select('retuen_purchases.*' , 'clients.name as client_name' ,
                'stores.name as store_name' , 'purchases.bill_number as original_invoice')
            -> where('retuen_purchases.id' , $id) -> first();



        $details = DB::table('retuen_purchase_details')
            -> join('items' , 'retuen_purchase_details.material_id' , '=' , 'items.id')
            -> select('retuen_purchase_details.*' , 'items.name as material_name' , 'items.code as material_code')
            -> where('retuen_purchase_details.bill_id' , $id) -> get() ;

        $purchase = DB::table('purchases')
            -> join('clients' , 'clients.id', '=', 'purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'purchases.store_id')
            -> select('purchases.*' , 'clients.name as client_name' , 'stores.name as store_name' )
            -> where('purchases.id' , $invoice -> purchase_id) -> first();

      //  return $purchase ;

        return view('admin.purchaseReturn.view', compact('invoice' , 'details' , 'purchase'));
    }


    public function printInvoice($id)
    {
        $invoice = DB::table('retuen_purchases')
            -> join('clients' , 'clients.id', '=', 'retuen_purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'retuen_purchases.store_id')
            -> select('retuen_purchases.*' , 'clients.name as client_name' , 'stores.name as store_name')
            -> where('retuen_purchases.id' , $id) -> first();
        $details = DB::table('retuen_purchase_details')
            -> join('items' , 'retuen_purchase_details.material_id' , '=' , 'items.id')
            -> select('retuen_purchase_details.*' , 'items.name as material_name' , 'items.code as material_code')
            -> where('retuen_purchase_details.bill_id' , $id) -> get() ;
        return view('admin.purchaseReturn.print', compact('invoice' , 'details'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RetuenPurchase  $retuenPurchase
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $rP = RetuenPurchase::find($id);
        if($rP -> purchase_id > 0 ){
        $invoice = DB::table('retuen_purchases')
            -> join('purchases', 'purchases.id', '=', 'retuen_purchases.purchase_id')
            -> join('clients' , 'clients.id', '=', 'retuen_purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'retuen_purchases.store_id')
            -> select('retuen_purchases.*' , 'clients.name as client_name' ,
                'stores.name as store_name' , 'purchases.bill_number as original_invoice')
            -> where('retuen_purchases.id' , $id) -> first();


        $details = DB::table('retuen_purchase_details')
            -> join('items' , 'retuen_purchase_details.material_id' , '=' , 'items.id')
            -> select('retuen_purchase_details.*' , 'items.name as material_name' , 'items.code as material_code')
            -> where('retuen_purchase_details.bill_id' , $id) -> get() ;

        $originals = PurchaseDetails::where('bill_id' , '=' , $invoice -> purchase_id ) -> get() ;

        foreach ($details as $detail) {
            $original = $originals->firstWhere('material_id', $detail->material_id);

            if ($original) {
                $detail->original_qnt = $original->quantity;
            } else {
                $detail->original_qnt = 0; // fallback if not found
            }
        }

        $purchase = DB::table('purchases')
            -> join('clients' , 'clients.id', '=', 'purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'purchases.store_id')
            -> select('purchases.*' , 'clients.name as client_name' , 'stores.name as store_name' )
            -> where('purchases.id' , $invoice -> purchase_id) -> first();


        return view('admin.purchaseReturn.edit', compact('invoice', 'details' , 'purchase'));
    } else {

        $invoice = RetuenPurchase::find($id);
        $stores = Store::all();
         $suppliers = Client::where('type' , '<>' , 0) -> get();
        $details = DB::table('retuen_purchase_details')
            -> join('materials' , 'retuen_purchase_details.material_id' , '=' , 'materials.id')
            -> select('retuen_purchase_details.*' , 'materials.name as material_name' , 'materials.code as material_code')
            -> where('retuen_purchase_details.bill_id' , $id) -> get() ;

        return view('admin.purchaseReturn.edit2', compact('invoice', 'stores', 'suppliers' , 'details'));

    }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\RetuenPurchase  $retuenPurchase
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'bill_number' => [
                'required',
                Rule::unique('retuen_purchases', 'bill_number')->ignore($request -> id),
            ],
            'date' => 'required',
            'store_id' => 'required',
            'supplier_id' => 'required',
        ], [
            'bill_number.required' => __('main.bill_number_required'),
            'bill_number.unique'   => __('main.bill_number_unique'),
            'date.required' => __('main.date_required'),
            'store_id.required'   => __('main.store_required'),
            'supplier_id.required'   => __('main.supplier_required'),
        ]);

        $purchase = RetuenPurchase::find($request -> id);
        if($purchase){
            $purchase -> update([
                'bill_number' => $request -> bill_number,
                'purchase_id' => $request -> purchase_id ,
                'date' => Carbon::parse($request -> date) ,
                'store_id' => $request -> store_id,
                'supplier_id' => $request -> supplier_id,
                'notes' => $request -> notes ?? "",
                'net' => $request -> net ,
                'state' => 0,
                'user_ins' => Auth::user() -> id ,
                'user_upd' => 0

            ]);

            $this -> storeDetails($request , $purchase -> id);

            return redirect() -> route('return-purchases') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RetuenPurchase  $retuenPurchase
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $purchase = RetuenPurchase::find($id);
        if($purchase){
            if($purchase -> state == 0){
                $details = RetuenPurchaseDetails::where('bill_id' , $id) -> get() ;
                foreach ($details as $detail) {
                    $detail -> delete();
                }
                $purchase -> delete();
                return redirect() -> route('return-purchases') -> with('success', __('main.deleted'));
            } else {
                return redirect() -> route('return-purchases') -> with('success', __('main.can_not_delete'));
            }
        }
    }


    public function getCode()
    {
        $docs = RetuenPurchase::all();

        $dId = 0;
        if (count($docs) > 0) {
            $dId = count($docs)  + 1;
        } else {
            $dId = 1;
        }


        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'RPI' . $padded;
        echo json_encode($code);
        exit();
    }

    public function postDoc($id)
    {
        try {
            $invoice = RetuenPurchase::find($id);
            if($invoice){

                //update store quantity

                $storeController = new StoreBalanceController();

                $details = RetuenPurchaseDetails::where('bill_id' , $id) -> get() ;
                foreach ($details as $detail) {
                    $storeController->updateItemStoreQuantity($invoice -> store_id, $detail -> material_id,
                        0, $detail -> quantity);

                    //update original invoice details returned_qnt

                    $originalDetails = PurchaseDetails::where('bill_id' , $invoice -> purchase_id)
                        -> where('material_id' , $detail -> material_id)
                        -> first() ;
                    if ($originalDetails) {
                        $originalDetails -> update([
                           'returnedQuantity' => $originalDetails -> returnedQuantity + $detail -> quantity,
                        ]);
                    }
                }

                //update supplier account

                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($invoice -> supplier_id , 0 , $invoice -> net);

                //update invoice state
                $invoice -> update([
                    'state' => 1
                ]);

                //update original invoice isReturned flag

                $purchase = Purchase::find($invoice->purchase_id);
                if($purchase){
                    $purchase -> update([
                        'isReturned' => 1 ,
                        'total_returned_amount' => $invoice -> net
                    ]);
                }

                return redirect() -> route('return-purchases') -> with('success', __('main.posted'));




            }
        }catch (QueryException $e){
            return redirect() -> route('return-purchases') -> with('error', $e -> getMessage());

        }
    }
}
