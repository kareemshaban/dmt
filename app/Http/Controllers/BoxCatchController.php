<?php

namespace App\Http\Controllers;

use App\Models\BoxCatch;
use App\Models\CatchType;
use App\Models\Safe;
use App\Models\SafeBalance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BoxCatchController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth']);
    }

        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!Gate::allows('page-access', [17, 'view'])) {
            abort(403);
        }
        $docs = DB::table('box_catches')
            ->join('catch_types', 'box_catches.catch_type', '=', 'catch_types.id')
            ->join('safes', 'box_catches.safe_id', '=', 'safes.id')
            -> select('box_catches.*', 'catch_types.name' , 'safes.name as safe')
            ->get();

        $types = CatchType::all();
        $safes = Safe::all();
        return view('admin.BoxCatches.index', compact('docs' , 'types' , 'safes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request -> id == 0){
            $request->validate([
                    'bill_number' => 'required|unique:box_catches,bill_number',
                    'catch_type' => 'required',
                    'amount' => 'required',
                    'safe_id' => 'required',
                ]
                , [
                    'bill_number.required' => __('main.bill_number_required'),
                    'catch_type.required' => __('main.catch_type_required'),
                    'bill_number.unique'   => __('main.bill_number_unique'),
                    'amount.required' => __('main.amount_required'),
                    'safe_id.required' => __('main.safe_id_required'),
                ]
            );
            BoxCatch::create([
                'date' => Carbon::parse($request -> date),
                'bill_number' => $request -> bill_number,
                'catch_type' => $request -> catch_type,
                'amount' => $request -> amount,
                'safe_id' => $request -> safe_id,
                'notes' => $request -> notes ?? "",
                'state' => 0 ,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0,
            ]);

         //   $this -> updateSafeBalance(0 , $request -> amount , $request -> safe_id);

            return redirect()->route('boxCatches') -> with('success', __('main.saved'));
        } else{
            return  $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BoxRecipit  $boxRecipit
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
         $doc = BoxCatch::find($id);
         echo json_encode($doc);
         exit();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BoxRecipit  $boxRecipit
     * @return \Illuminate\Http\Response
     */
    public function edit(BoxCatch $boxRecipit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BoxRecipit  $boxRecipit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $doc = BoxCatch::find($request -> id);
        if($doc != null){
            $oldAmount = $doc -> amount;
            $doc -> update([
                'date' => Carbon::parse($request -> date),
                'bill_number' => $request -> bill_number,
                'catch_type' => $request -> catch_type,
                'amount' => $request -> amount,
                'safe_id' => $request -> safe_id,
                'notes' => $request -> notes ?? "",
                'state' => 0 ,
                'user_upd' => Auth::user() -> id
            ]);
            $netAmount = $request -> amount - $oldAmount;
         //   $this -> updateSafeBalance(0 , $netAmount , $request -> safe_id);
        }
        return redirect()->route('boxCatches') -> with('success', __('main.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BoxRecipit  $boxRecipit
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $doc = BoxCatch::find($id);
        if($doc != null){
                if($doc -> state == 1){
                    return redirect()->route('boxCatches') -> with('error', __('main.cannot_delete_posted_doc'));
                }


                $doc -> delete();
                return redirect()->route('boxCatches') -> with('success', __('main.deleted'));

            }
    }

    public function getCode(){
        $docs = BoxCatch::all();
        $dId = 0;
        if (count($docs) > 0) {
            $dId = count($docs)  + 1;
        } else {
            $dId = 1;
        }

        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'BC' . $padded;
        echo json_encode($code);
        exit();
    }

    public function updateSafeBalance($income , $outcome , $safe_id)
    {
        $balance = SafeBalance::where('safe_id' , $safe_id)->first();
        if($balance){
            $balance->update([
                'income' => $balance -> income + $income ,
                'outcome' => $balance -> outcome + $outcome,
                'balance' => $balance -> balance + $income - $outcome,
            ]);
        }
    }

    public function post($id)
    {
        $doc = BoxCatch::find($id);
        if($doc != null){

             $clientAccountController = new ClientBalanceController();
             $clientAccountController -> updateSafeAccount($doc -> safe_id   ,     $doc -> amount  , 0 );

            $doc -> update([
                'state' => 1 ,
            ]);

            return redirect()->route('boxCatches') -> with('success', __('main.posted'));


        }

    }

    public function unPost($id){
        $doc = BoxCatch::find($id);
        if($doc != null){

            $clientAccountController = new ClientBalanceController();
            $clientAccountController -> updateSafeAccount($doc -> safe_id   , 0 ,$doc -> amount );


             $doc -> update([
                'state' => 0 ,
            ]);

            return redirect()->route('boxCatches') -> with('success', __('main.unposted'));

        }
    }

     public function print($id){
        $payment = DB::table('box_catches')
            ->join('catch_types', 'box_catches.catch_type', '=', 'catch_types.id')
            ->join('safes', 'box_catches.safe_id', '=', 'safes.id')
            ->select('box_catches.*', 'catch_types.name as supplier_name', 'safes.name as safe_name')
            ->where('box_catches.id', $id)
            ->first();
          return view('admin.BoxCatches.print', compact('payment'));


    }
}
