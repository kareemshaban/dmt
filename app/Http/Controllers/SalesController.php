<?php

namespace App\Http\Controllers;

use App\Models\CheeseMeal;
use App\Models\Client;
use App\Models\ClientAccount;
use App\Models\Items;
use App\Models\Sales;
use App\Models\SalesDetails;
use App\Models\Store;
use App\Models\StoreQuantity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;


class SalesController extends Controller
{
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

        $docs = DB::table('sales')
            -> join('clients' , 'clients.id', '=', 'sales.client_id')
            -> join('stores' , 'stores.id', '=', 'sales.store_id')
            -> select('sales.*', 'clients.name as client_name', 'stores.name as store_name')
            ->get();

        return view('admin.Sales.index', compact('docs'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $clients = Client::where('type' , '<>' , 1) -> get();
        $stores = Store::all();
        $items = Items::all();

        return view('admin.Sales.create', compact('clients', 'stores' , 'items'));
    }

    function getStoreMeals($store_id)
    {
        $meals = DB::table('store_quantities')
            ->join('cheese_meals', 'cheese_meals.id', '=', 'store_quantities.cheese_meal_id')
            ->select('cheese_meals.id', 'cheese_meals.code as meal_code')
            -> where ('store_quantities.store_id' , $store_id)
            ->groupBy('cheese_meals.id', 'cheese_meals.code')
            ->get();

        echo json_encode($meals);
        exit();
    }

    public function getMealItems($meal_id , $store_id )
    {
        $meals = DB::table('store_quantities')
            ->join('items', 'items.id', '=', 'store_quantities.item_id')
            ->select('items.*', 'store_quantities.balance as balance' , 'store_quantities.cheese_meal_id')
            -> where ('store_quantities.cheese_meal_id' , $meal_id)
            -> where ('store_quantities.store_id' , $store_id)
            -> where ('store_quantities.balance' , '>' , 0)
            ->get();

        echo json_encode($meals);
        exit();
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
                'bill_number' => 'required|unique:sales,bill_number',
                'client_id' => 'required',
                'store_id' => 'required',
            ]
            , [
                'bill_number.required' => __('main.bill_number_required'),
                'bill_number.unique'   => __('main.bill_number_unique'),
                'client_id.required' => __('main.client_required'),
                'store_id.required'   => __('main.store_required'),
            ]
        );
        //create invoice header
        $id = Sales::create([
            'bill_number' => $request -> bill_number,
            'date' => Carbon::parse($request -> date),
            'client_id' => $request -> client_id,
            'store_id' => $request -> store_id,
            'total' => $request -> billTotal,
            'discount' => $request ->discount ?? 0 ,
            'shipping' => $request -> shipping ?? 0 ,
            'net' => $request -> net,
            'notes' => $request -> notes ?? "",
            'state' => 0 ,
            'total_items_qnt' => $request -> total_items_qnt ?? 0,
            'discount_percent' => $request -> discount_percent ?? 0,
            'user_ins' => Auth::user() -> id,
            'user_upd' => 0
        ]) -> id;

         $client = Client::find($request -> client_id);
         if($client){
             $client -> update ([
                 'phone' => $request -> client_phone
             ]);
         }
        //store invoice details
        $this -> storeDetails($request , $id) ;

        // return redirect()
        // ->route('sales.print-after-save', ['id' => $id])
        // ->with('success', __('main.saved'));

        // $this -> print($id) ;
         return redirect() -> route('sales') -> with('success', __('main.saved'));
    }
    public function printAfterSave($id)
        {
            $printUrl = route('sales_print', ['id' => $id]); // this should return the print blade
            $redirectUrl = route('sales');

            return view('admin.sales.print-after-save', compact('printUrl', 'redirectUrl'));
        }

    public function storeDetails(Request $request , $id)
    {

        $details = SalesDetails::where('bill_id' , '=' , $id) -> get();
        foreach ($details as $detail) {
            $detail -> delete();
        }
        for ($i = 0 ; $i < count($request -> item_id ) ; $i++){
            SalesDetails::create([
                'bill_id' => $id,
                'date' => Carbon::parse($request ->date),
                'item_id' => $request -> item_id[$i],
                'serial_number' => $request -> serial_number[$i] ?? '' ,
                'warranty' => $request -> warranty[$i] ?? 0 ,
                'quantity' => $request -> quantity[$i] ,
                'price' => $request -> price[$i],
                'total' => $request -> total[$i],
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);


        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Sales  $sales
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //view
        $doc = DB::table('sales') -> join('clients' , 'clients.id', '=', 'sales.client_id')
        -> join('stores' , 'stores.id', '=', 'sales.store_id')
            -> select('sales.*', 'clients.name as client_name', 'stores.name as store_name')
            -> where('sales.id' , $id) -> first();

      //  return $doc ;

        $details = DB::table('sales_details')
            -> join('items' , 'items.id', '=', 'sales_details.item_id')
            -> select('sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('sales_details.bill_id' , $id) -> get();

        $clients = Client::where('type' , '<>' , 1) -> get();
        $stores = Store::all();
        $items = Items::all();

        $client = Client::find($id);
        return view('admin.Sales.view', compact('clients', 'stores' , 'doc' , 'details' , 'items' , 'client'));
    }

    public function print($id){
          //view
        $doc = DB::table('sales') -> join('clients' , 'clients.id', '=', 'sales.client_id')
        -> join('stores' , 'stores.id', '=', 'sales.store_id')
            -> select('sales.*', 'clients.name as client_name', 'stores.name as store_name')
            -> where('sales.id' , $id) -> first();

      //  return $doc ;

        $details = DB::table('sales_details')
            -> join('items' , 'items.id', '=', 'sales_details.item_id')
            -> select('sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('sales_details.bill_id' , $id) -> get();

        $clients = Client::where('type' , '<>' , 1) -> get();
        $stores = Store::all();
        $items = Items::all();
        $client = Client::find($doc -> client_id);


        return view('admin.Sales.print', compact('clients', 'stores' , 'doc' , 'details' , 'items' , 'client'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Sales  $sales
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $doc = Sales::find($id);
        $details = DB::table('sales_details')
            -> join('items' , 'items.id', '=', 'sales_details.item_id')
            -> select('sales_details.*' , 'items.name as item_name' , 'items.code as item_code')
            -> where('sales_details.bill_id' , $id) -> get();

        foreach ($details as $detail) {
            $balance = StoreQuantity::where('store_id', $doc->store_id)
                ->where('item_id', $detail->item_id)
                ->first();

            if ($balance) {
                $detail->available_quantity = $balance->balance + $balance -> opening_quantity ; // fixed typo here
            } else {
                $detail->available_quantity = 0; // fallback if no balance found
            }
        }

        $clients = Client::where('type' , '<>' , 1) -> get();
        $stores = Store::all();

        $client = Client::find($doc -> client_id);

        $items = Items::all();

       // return $details ;
        return view('admin.Sales.edit', compact('clients', 'stores' , 'doc' , 'details' , 'items' , 'client'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Sales  $sales
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

      //  return $request ;
        $sale = Sales::find($request -> id);
        if($sale != null) {
            if($sale -> state == 0){
                $sale -> update([
                    'bill_number' => $request -> bill_number,
                    'date' => Carbon::parse($request -> date),
                    'client_id' => $request -> client_id,
                    'store_id' => $request -> store_id,
                    'total' => $request -> billTotal,
                    'discount' => $request ->discount ?? 0 ,
                    'shipping' => $request -> shipping ?? 0 ,
                    'net' => $request -> net,
                    'notes' => $request -> notes ?? "",
                    'state' => 0 ,
                    'total_items_qnt' => $request -> total_items_qnt ?? 0,
                    'discount_percent' => $request -> discount_percent ?? 0,
                    'user_upd' => Auth::user() -> id
                ]);

                $client = Client::find($request -> client_id);
                if($client){
                    $client -> update ([
                        'phone' => $request -> client_phone
                    ]);
                }

                $this -> storeDetails($request , $sale -> id) ;

                return redirect() -> route('sales') -> with('success', __('main.updated'));

            } else {
                return redirect('sales') -> with('warning', __('main.can_not_edit_posted_invoice'));
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sales  $sales
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $sales = Sales::find($id);
        if($sales != null) {
            if($sales -> state == 0){
                $details = SalesDetails::where('bill_id' , '=' , $id) -> get();
                foreach ($details as $detail) {
                    $detail -> delete();
                }
                $sales -> delete();

                return redirect('sales') -> with('success', __('main.deleted'));

            } else {
                return redirect('sales') -> with('warning', __('main.can_not_delete_posted_invoice'));
            }
        }
    }

    public function getCode(){
        $docs = Sales::all();
        $dId = 0;
        if (count($docs) > 0) {
            $dId = count($docs)  + 1;
        } else {
            $dId = 1;
        }

        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'SI' . $padded;
        echo json_encode($code);
        exit();
    }


    public function post($id)
    {
        $doc = Sales::find($id);
        if($doc != null){
            //update store quantity

            $storeController = new StoreBalanceController();

            $details = SalesDetails::where('bill_id' , $id) -> get() ;
            foreach ($details as $detail) {
                $storeController->updateItemStoreQuantity($doc -> store_id, $detail -> item_id,
                   0 , $detail -> quantity);
            }


            //update supplier account

            $clientAccountController = new ClientBalanceController();
            $clientAccountController -> updateClientAccount($doc -> client_id , 0 ,  $doc -> net );

            $doc -> update([
                'state' => 1,
            ]);
            return redirect()->route('sales') -> with('success', __('main.updated'));
        }
    }

    public function unPostDoc($id)
    {
        $doc = Sales::find($id);
        if($doc != null){
            if($doc -> state == 1){
                //update store quantity
                $storeController = new StoreBalanceController();

                $details = SalesDetails::where('bill_id' , $id) -> get() ;
                foreach ($details as $detail) {
                    $storeController->updateItemStoreQuantity($doc -> store_id, $detail -> item_id,
                        $detail -> quantity , 0);
                }

                //update client account
                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($doc -> client_id , $doc -> net , 0);

                $doc -> update([
                    'state' => 0,
                ]);
                return redirect()->route('sales') -> with('success', __('main.unposted'));
            } else {
                return redirect()->route('sales') -> with('warning', __('main.can_not_unpost_unposted_invoice'));
            }
        }
    }



}
