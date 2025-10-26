<?php

namespace App\Http\Controllers;

use App\Models\BoxRecipit;
use App\Models\StockTransactionOut;
use App\Models\StockTransactionOutDetails;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockTransactionOutController extends Controller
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
        $docs = DB::table('stock_transaction_outs')
            -> join('stores' , 'stock_transaction_outs.store_id' , '=' , 'stores.id')
            -> select('stock_transaction_outs.*', 'stores.name as store_name') -> get();

       return view('admin.stockTransactionOut.index', compact('docs'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $stores = Store::all();
        return view('admin.stockTransactionOut.create', compact('stores'));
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
                'bill_number' => 'required|unique:stock_transaction_outs,bill_number',
                'store_id' => 'required',
                'date' => 'required',
            ]
            , [
                'bill_number.required' => __('main.bill_number_required'),
                'store_id.required' => __('main.store_id_required'),
                'bill_number.unique'   => __('main.bill_number_unique'),
                'date.required' => __('main.date_required'),
            ]
        );
       $id = StockTransactionOut::create([
            'date' => Carbon::parse($request -> date),
            'bill_number' => $request -> bill_number,
            'store_id' => $request -> store_id,
            'state' => 0,
            'notes' => $request -> notes ?? "",
            'user_ins' => Auth::user() -> id,
            'user_upd' => 0,
        ]) -> id;
        $this -> storeDetail($request , $id);

        return redirect() -> route('stock_out') -> with('success', __('main.saved'));

    }

    public function storeDetail(Request $request , $id)
    {
        $details = StockTransactionOutDetails::where('transaction_id' , $id) -> get();
        foreach ($details as $detail) {
            $detail -> delete();
        }
        for ($i = 0 ; $i < count($request -> material_id ) ; $i++) {
            StockTransactionOutDetails::create([
                'transaction_id' => $id,
                'material_id' => $request -> material_id[$i],
                'quantity' => $request -> quantity[$i],
                'notes' => $request -> dnotes[$i] ?? "",
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\StockTransactionOut  $stockTransactionOut
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $doc = DB::table('stock_transaction_outs')
            -> join('stores' , 'stock_transaction_outs.store_id' , '=' , 'stores.id')
            -> select('stock_transaction_outs.*', 'stores.name as store_name')
            -> where('stock_transaction_outs.id' , $id)
            -> first();


        $details = DB::table('stock_transaction_out_details')
            -> join('materials' , 'stock_transaction_out_details.material_id' , '=' , 'materials.id')
            -> select('stock_transaction_out_details.*', 'materials.name as material_name' , 'materials.code as material_code')
            -> where('stock_transaction_out_details.transaction_id' , $id)
            -> get();


        return view('admin.stockTransactionOut.view', compact('doc' , 'details'));

    }

    public function printInvoice($id){
        $invoice = DB::table('stock_transaction_outs')
            -> join('stores' , 'stock_transaction_outs.store_id' , '=' , 'stores.id')
            -> select('stock_transaction_outs.*', 'stores.name as store_name')
            -> where('stock_transaction_outs.id' , $id)
            -> first();


        $details = DB::table('stock_transaction_out_details')
            -> join('materials' , 'stock_transaction_out_details.material_id' , '=' , 'materials.id')
            -> select('stock_transaction_out_details.*', 'materials.name as material_name' , 'materials.code as material_code')
            -> where('stock_transaction_out_details.transaction_id' , $id)
            -> get();


        return view('admin.stockTransactionOut.print', compact('invoice' , 'details'));
    }

    public function getMaterials($id)
    {
        $details = DB::table('stock_transaction_out_details')
            -> join('materials' , 'stock_transaction_out_details.material_id' , '=' , 'materials.id')
            -> select('stock_transaction_out_details.*', 'materials.name as material_name' ,
                'materials.code as material_code' , 'materials.price as price')
            -> where('stock_transaction_out_details.transaction_id' , $id)
            -> get();

        echo json_encode($details);
        exit();
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\StockTransactionOut  $stockTransactionOut
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $doc = StockTransactionOut::find($id);
        $stores = Store::all();
        $details = DB::table('stock_transaction_out_details')
            ->join('stock_transaction_outs', 'stock_transaction_outs.id', '=', 'stock_transaction_out_details.transaction_id')
            ->join('materials', 'stock_transaction_out_details.material_id', '=', 'materials.id')
            ->join('material_quantities', function ($join) {
                $join->on('material_quantities.material_id', '=', 'materials.id')
                    ->on('material_quantities.store_id', '=', 'stock_transaction_outs.store_id');
            })
            ->select(
                'stock_transaction_out_details.*',
                'materials.name as material_name',
                'materials.code as material_code',
                'material_quantities.store_id',
                DB::raw('material_quantities.balance + material_quantities.opening_quantity as total_quantity')

            )
            ->get();

        //return $details ;

        return view('admin.stockTransactionOut.edit', compact('stores' , 'doc' , 'details'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StockTransactionOut  $stockTransactionOut
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

       // return $request ;
        $doc = StockTransactionOut::find($request -> id);
        if ($doc) {
            $doc -> update([
                'date' => Carbon::parse($request -> date),
                'bill_number' => $request -> bill_number,
                'store_id' => $request -> store_id,
                'state' => 0,
                'notes' => $request -> notes ?? "",
                'user_upd' => Auth::user() -> id
            ]);

            $this -> storeDetail($request , $doc -> id);
            return redirect() -> route('stock_out') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\StockTransactionOut  $stockTransactionOut
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $doc = StockTransactionOut::find($id);
        if($doc){
            if($doc -> state == 0){
                $details = StockTransactionOutDetails::where('transaction_id' , '=' , $id) -> get();
                foreach ($details as $detail) {
                    $detail -> delete();
                }
                $doc -> delete();
                return redirect() -> route('stock_out') -> with('success', __('main.deleted'));

            } else {
                return redirect() -> route('stock_out') -> with('warning', __('main.can_not_delete'));
            }
        }
    }

    public function getCode()
    {
        $docs = StockTransactionOut::all();
        $dId = 0;
        if (count($docs) > 0) {
            $dId = count($docs)  + 1;
        } else {
            $dId = 1;
        }

        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'STO' . $padded;
        echo json_encode($code);
        exit();
    }

  public function postDoc($id)
  {
      try {
          $doc = StockTransactionOut::find($id);

          //update stock
          $storeController = new StoreBalanceController();

          $details = StockTransactionOutDetails::where('transaction_id' , $id) -> get() ;
          foreach ($details as $detail) {
              $storeController->updateMaterialStoreQuantity($doc -> store_id, $detail -> material_id,
                  0, $detail -> quantity);

          }

          $doc -> update([
              'state' => 1,
          ]);
          return redirect() -> route('stock_out') -> with('success', __('main.posted'));

      } catch (QueryException $qex) {
          $msg = $qex->getMessage();
          return redirect() -> route('stock_out') -> with('error', $msg);
      }
  }
}
