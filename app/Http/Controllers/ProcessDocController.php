<?php

namespace App\Http\Controllers;

use App\Models\ProcessDoc;
use App\Models\ProcessDocItems;
use App\Models\ProcessDocMaterials;
use App\Models\StockTransactionOut;
use App\Models\StockTransactionOutDetails;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProcessDocController extends Controller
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
        $docs = DB::table('process_docs')
            -> join('stock_transaction_outs' , 'stock_transaction_outs.id' , '=' , 'process_docs.stock_transaction_out_id')
            -> join('stores' , 'process_docs.store_id' , '=' , 'stores.id')
            -> select('process_docs.*', 'stock_transaction_outs.bill_number as stock_doc_number' , 'stores.name as store_name')
            -> get();

        return view('admin.processes.index', compact('docs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $stores = Store::all();
        $stockDocs = StockTransactionOut::where('state' , '=' , 1)
            -> where ('isProcessed' , '=' ,0)
            -> get();

        return view('admin.processes.create', compact('stores', 'stockDocs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      //  return $request ;

        //create processDoc

      $id =  ProcessDoc::create([
            'doc_number' => $request -> doc_number,
            'stock_transaction_out_id' => $request -> stock_transaction_out_id,
            'date' => Carbon::parse($request -> date),
            'store_id' => $request -> store_id,
            'total_materials_amount' => $request -> total_materials_amount ?? 0,
            'total_items_amount' => $request -> total_items_amount ?? 0,
            'other_cost_amount' => $request -> other_cost_amount ?? 0,
            'notes'  => $request -> notes ?? "",
            'state' => 0,
            'user_ins' => Auth::user() -> id

        ]) -> id;

        //create ProcessDocMaterials

        if($id > 0){
            $this -> storeDocMaterials($request , $id);
            $this -> storeDocItems($request , $id);

        }

        return redirect() -> route('processes') -> with('success', __('main.saved'));
    }

    public function storeDocMaterials(Request $request , $id)
    {
        $details = ProcessDocMaterials::where('process_id' , $id) -> get();
        foreach ($details as $detail) {
            $detail -> delete();
        }
        for ($i = 0 ; $i < count($request -> material_id ) ; $i++) {
            ProcessDocMaterials::create([
                'process_id' => $id,
                'material_id' => $request -> material_id[$i],
                'quantity' => $request -> mquantity[$i],
                'price' => $request -> mprice[$i]  ?? 0,
                'total' => $request -> mTotal[$i]  ?? 0,
                'user_ins' => Auth::user()->id,
            ]);
        }
    }
     public function storeDocItems(Request $request , $id)
    {
        $details = ProcessDocItems::where('process_id' , $id) -> get();
        foreach ($details as $detail) {
            $detail -> delete();
        }
        for ($i = 0 ; $i < count($request -> item_id ) ; $i++) {
            ProcessDocItems::create([
                'process_id' => $id,
                'item_id' => $request -> item_id[$i],
                'quantity' => $request -> quantity[$i],
                'cost' => $request -> total_items_amount ?? 0,
                'price' => 0,
                'service' => $request -> other_cost_amount / $request -> quantity[$i],
                'total' => $request -> total_items_amount ?? 0,
                'notes' => $request -> dnotes[$i] ?? "",
                'user_ins' => Auth::user()->id,

            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProcessDoc  $processDoc
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $doc = DB::table('process_docs')
          -> where('process_docs.id' , '=' , $id)
          -> join('stores' , 'stores.id' , '=' , 'process_docs.store_id')
          -> join('stock_transaction_outs' , 'stock_transaction_outs.id' , '=' , 'process_docs.stock_transaction_out_id')
          -> select('process_docs.*' , 'stores.name as store_name' ,
          'stock_transaction_outs.bill_number as stock_out')
          -> first();

         $docMaterials = DB::table('process_doc_materials')
            -> where('process_id' , '=' , $id)
            -> join('materials' , 'materials.id' , '=' , 'process_doc_materials.material_id')
            -> select('process_doc_materials.*' , 'materials.name as material_name' , 'materials.code as material_code')
            -> get();

        $docItems = DB::table('process_doc_items')
        -> where('process_id' , '=' , $id)
        -> join('items' , 'items.id' , '=' , 'process_doc_items.item_id')
        -> select('process_doc_items.*' , 'items.name as item_name' , 'items.code as item_code')
        -> get();

        return view('admin.processes.view', compact( 'doc' , 'docMaterials', 'docItems' ));
    }

    public function printInvoice($id){
        $doc = DB::table('process_docs')
          -> where('process_docs.id' , '=' , $id)
          -> join('stores' , 'stores.id' , '=' , 'process_docs.store_id')
          -> join('stock_transaction_outs' , 'stock_transaction_outs.id' , '=' , 'process_docs.stock_transaction_out_id')
          -> select('process_docs.*' , 'stores.name as store_name' ,
          'stock_transaction_outs.bill_number as stock_out')
          -> first();

         $docMaterials = DB::table('process_doc_materials')
            -> where('process_id' , '=' , $id)
            -> join('materials' , 'materials.id' , '=' , 'process_doc_materials.material_id')
            -> select('process_doc_materials.*' , 'materials.name as material_name' , 'materials.code as material_code')
            -> get();

        $docItems = DB::table('process_doc_items')
        -> where('process_id' , '=' , $id)
        -> join('items' , 'items.id' , '=' , 'process_doc_items.item_id')
        -> select('process_doc_items.*' , 'items.name as item_name' , 'items.code as item_code')
        -> get();

        return view('admin.processes.print', compact( 'doc' , 'docMaterials', 'docItems' ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProcessDoc  $processDoc
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $stores = Store::all();
        $doc = ProcessDoc::find($id);
        $stockDocs = StockTransactionOut::where('state' , '=' , 1)
            -> where ('isProcessed' , '=' ,0)
            -> get();

         $docMaterials = DB::table('process_doc_materials')
            -> where('process_id' , '=' , $id)
            -> join('materials' , 'materials.id' , '=' , 'process_doc_materials.material_id')
            -> select('process_doc_materials.*' , 'materials.name as material_name' , 'materials.code as material_code')
            -> get();

        $docItems = DB::table('process_doc_items')
        -> where('process_id' , '=' , $id)
        -> join('items' , 'items.id' , '=' , 'process_doc_items.item_id')
        -> select('process_doc_items.*' , 'items.name as item_name' , 'items.code as item_code')
        -> get();

        return view('admin.processes.edit', compact('stores', 'doc' , 'docMaterials', 'docItems' , 'stockDocs'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ProcessDoc  $processDoc
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        //return $request ;
        $doc = ProcessDoc::find($request -> id);
        if($doc){

           $doc -> update([
            'doc_number' => $request -> doc_number,
            'stock_transaction_out_id' => $request -> stock_transaction_out_id,
            'date' => Carbon::parse($request -> date),
            'store_id' => $request -> store_id,
            'total_materials_amount' => $request -> total_materials_amount ?? 0,
            'total_items_amount' => $request -> total_items_amount ?? 0,
            'other_cost_amount' => $request -> other_cost_amount ?? 0,
            'notes'  => $request -> notes ?? "",
            'state' => 0,
            'user_upd' => Auth::user() -> id

        ]);

        //create ProcessDocMaterials

            $this -> storeDocMaterials($request , $request -> id);
            $this -> storeDocItems($request , $request -> id);


      }
      return redirect() -> route('processes') -> with('success', __('main.updated'));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProcessDoc  $processDoc
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $doc = ProcessDoc::find($id);
        if($doc){
            if($doc -> state == 0){
                $docMaterials = ProcessDocMaterials::where('process_id' , '=' , $id) -> get();
                $docItems = ProcessDocItems::where('process_id' , '=' , $id) -> get();

                foreach($docMaterials as $m){
                    $m -> delete();
                }
                 foreach($docItems as $i){
                    $i -> delete();
                }
                $doc -> delete() ;
                 return redirect() -> route('processes') -> with('success', __('main.deleted'));

            } else {
                return redirect() -> route('processes') -> with('warning', __('main.can_not_delete'));
            }
        }
    }

    public function getCode()
    {
        $docs = ProcessDoc::all();
        $dId = 0;
        if (count($docs) > 0) {
            $dId = count($docs)  + 1;
        } else {
            $dId = 1;
        }

        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'PD' . $padded;
        echo json_encode($code);
        exit();
    }

    public function postDoc($id){
        $doc = ProcessDoc::find($id);
        if($doc) {
            //update the item store by adding the quantity of each item
            $storeController = new StoreBalanceController();

            $docItems = ProcessDocItems::where('process_id' , '=' , $id) -> get();

                    foreach ($docItems as $detail) {
                        $storeController->updateItemStoreQuantity($doc -> store_id, $detail -> item_id,
                            $detail -> quantity , 0);

                    }

            //update stockoutdoc to be processed

            $stockOutDoc = StockTransactionOut::find($doc -> stock_transaction_out_id);
            if($stockOutDoc){
                $stockOutDoc -> update([
                    'isProcessed' => 1

                ])  ;
            }

            //update doc to be posted
            $doc -> update([
                'state' => 1

            ]);

             return redirect() -> route('processes') -> with('success', __('main.posted'));




        }
    }
}
