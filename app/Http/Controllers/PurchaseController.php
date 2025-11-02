<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Purchase;
use App\Models\PurchaseDetails;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseController extends Controller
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
        $docs = DB::table('purchases')
            -> join('clients' , 'clients.id', '=', 'purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'purchases.store_id')
            -> select('purchases.*' , 'clients.name as client_name' , 'stores.name as store_name')
            -> get();

        return view('admin.purchase.index', compact('docs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $stores = Store::all();
        $suppliers = Client::where('type' , '<>' , 0) -> get();
        return view('admin.purchase.create', compact('stores', 'suppliers'));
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
                'bill_number' => 'required|unique:purchases,bill_number',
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

        $id = Purchase::create([
            'bill_number' => $request -> bill_number,
            'date' => Carbon::parse($request -> date) ,
            'store_id' => $request -> store_id,
            'supplier_id' => $request -> supplier_id,
            'notes' => $request -> notes ?? "",
            'total' => $request -> billTotal,
            'discount' => $request -> discount,
            'net' => $request -> net ,
            'paid' => 0,
            'remain' => $request -> net,
            'state' => 0,
            'total_items_qnt' => $request -> total_items_qnt ?? 0,
            'discount_percent' => $request -> discount_percent ?? 0,
            'user_ins' => Auth::user() -> id ,
            'user_upd' => 0
        ]) -> id;

        $this -> storeDetails($request , $id);

        return redirect() -> route('purchases') -> with('success', __('main.saved'));


    }

    public function storeDetails(Request $request , $id)
    {
        $details = PurchaseDetails::where('bill_id' , $id) -> get() ;
        foreach ($details as $detail) {
            $detail -> delete();
        }
        for ($i = 0 ; $i < count($request -> material_id ) ; $i++){
            PurchaseDetails::create([
                'bill_id' => $id,
                'material_id' =>  $request -> material_id[$i],
                'quantity' => $request -> quantity[$i],
                'price'  => $request -> price[$i],
                'total'  => $request -> total[$i],
                'serial_number' => $request -> serial_number[$i] ?? ''
            ]);


        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $invoice = DB::table('purchases')
            -> join('clients' , 'clients.id', '=', 'purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'purchases.store_id')
            -> select('purchases.*' , 'clients.name as client_name' , 'stores.name as store_name')
            -> where('purchases.id' , $id) -> first();
        $details = DB::table('purchase_details')
            -> join('items' , 'purchase_details.material_id' , '=' , 'items.id')
            -> select('purchase_details.*' , 'items.name as material_name' , 'items.code as material_code')
            -> where('purchase_details.bill_id' , $id) -> get() ;
        return view('admin.purchase.view', compact('invoice' , 'details'));
    }

    public function printInvoice($id)
    {
        $invoice = DB::table('purchases')
            -> join('clients' , 'clients.id', '=', 'purchases.supplier_id')
            -> join('stores' , 'stores.id', '=', 'purchases.store_id')
            -> select('purchases.*' , 'clients.name as client_name' , 'stores.name as store_name')
            -> where('purchases.id' , $id) -> first();
        $details = DB::table('purchase_details')
            -> join('items' , 'purchase_details.material_id' , '=' , 'items.id')
            -> select('purchase_details.*' , 'items.name as material_name' , 'items.code as material_code')
            -> where('purchase_details.bill_id' , $id) -> get() ;


        return view('admin.purchase.print', compact('invoice' , 'details'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $invoice = Purchase::find($id);
        $stores = Store::all();
        $suppliers = Client::all();
        $details = DB::table('purchase_details')
            -> join('items' , 'purchase_details.material_id' , '=' , 'items.id')
            -> select('purchase_details.*' , 'items.name as material_name' , 'items.code as material_code')
            -> where('purchase_details.bill_id' , $id) -> get() ;
        return view('admin.purchase.edit', compact('invoice', 'stores', 'suppliers' , 'details'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'bill_number' => [
                'required',
                Rule::unique('purchases', 'bill_number')->ignore($request -> id),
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

        $purchase = Purchase::find($request -> id);
        if($purchase){
            $purchase -> update([
                'bill_number' => $request -> bill_number,
                'date' => Carbon::parse($request -> date) ,
                'store_id' => $request -> store_id,
                'supplier_id' => $request -> supplier_id,
                'notes' => $request -> notes ?? "",
                'total' => $request -> billTotal,
                'discount' => $request -> discount,
                'net' => $request -> net ,
                'paid' => 0,
                'remain' => $request -> net,
                'state' => 0,
                'total_items_qnt' => $request -> total_items_qnt ?? 0,
                'discount_percent' => $request -> discount_percent ?? 0,
                'user_upd' => Auth::user() -> id

            ]);

            $this -> storeDetails($request , $purchase -> id);

            return redirect() -> route('purchases') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $purchase = Purchase::find($id);
        if($purchase){
            if($purchase -> state == 0){
                $details = PurchaseDetails::where('bill_id' , $id) -> get() ;
                foreach ($details as $detail) {
                    $detail -> delete();
                }
                $purchase -> delete();
                return redirect() -> route('purchases') -> with('success', __('main.deleted'));
            } else {
                return redirect() -> route('purchases') -> with('success', __('main.can_not_delete'));
            }
        }
    }

    public function getCode()
    {
        $docs = Purchase::all();
        $dId = 0;
        if (count($docs) > 0) {
            $dId = $docs[count($docs) -1] -> id + 1 ;
        } else {
            $dId = 1;
        }

        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'PI' . $padded;
        echo json_encode($code);
        exit();
    }

    public function postDoc($id)
    {
        try {
        $purchase = Purchase::find($id);

        if($purchase) {
            //update store quantity

            $storeController = new StoreBalanceController();

            $details = PurchaseDetails::where('bill_id' , $id) -> get() ;
            foreach ($details as $detail) {
                $storeController->updateItemStoreQuantity($purchase -> store_id, $detail -> material_id,
                    $detail -> quantity, 0);
            }


            //update supplier account

            $clientAccountController = new ClientBalanceController();
            $clientAccountController -> updateClientAccount($purchase -> supplier_id , $purchase -> net , 0);

            //update purchase object

            $purchase -> update([
                'state' => 1
            ]);
            return redirect() -> route('purchases') -> with('success', __('main.posted'));
        }
        }catch (QueryException $e){
            return redirect() -> route('purchases') -> with('error', $e -> getMessage());
        }

    }

    public function unPostDoc($id)
    {
        try {
            $purchase = Purchase::find($id);

            if($purchase) {
                //update store quantity

                $storeController = new StoreBalanceController();

                $details = PurchaseDetails::where('bill_id' , $id) -> get() ;
                foreach ($details as $detail) {
                    $storeController->updateMaterialStoreQuantity($purchase -> store_id, $detail -> material_id,
                        0 , $detail -> quantity );
                }

                //update supplier account

                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($purchase -> supplier_id , 0 , $purchase -> net );

                //update purchase object

                $purchase -> update([
                    'state' => 0
                ]);
                return redirect() -> route('purchases') -> with('success', __('main.unposted'));
            }
        }catch (QueryException $e){
            return redirect() -> route('purchases') -> with('error', $e -> getMessage());
        }
    }
}
