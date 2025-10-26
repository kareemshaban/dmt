<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ManualDoc;
use App\Models\Safe;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManualDocController extends Controller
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
        $docs = DB::table('manual_docs')->get();

        foreach ($docs as $doc) {
            if ($doc->document_type === 'client_to_safe') {
                $client = DB::table('clients')->where('id', $doc->creditor_id)->first();
                $safe = DB::table('safes')->where('id', $doc->debitor_id)->first();
                $doc->debitor_name = $safe->name ?? null;
                $doc->creditor_name = $client->name ?? null;
            } elseif ($doc->document_type === 'safe_to_client') {
                $safe = DB::table('safes')->where('id', $doc->creditor_id)->first();
                $client = DB::table('clients')->where('id', $doc-> debitor_id)->first();
                $doc->debitor_name = $client->name ?? null;
                $doc->creditor_name = $safe->name ?? null;
            }
            // add more types as needed
        }

        $clients = Client::where('type' ,'<>' , 1) -> get();
        $suppliers = Client::where('type' ,'<>' , 0) -> get();
        $safes = Safe::all();


      //  return $docs ;

        return view('admin.manualDocs.index', compact('docs' , 'clients', 'safes' , 'suppliers'));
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

        // return $request ;
        if($request -> id == 0){
            $request->validate([
                    'bill_number' => 'required|unique:manual_docs,bill_number',
                    'document_type' => 'required',
                    'amount' => 'required',
                    'debitor_id' => 'required',
                    'creditor_id' => 'required',
                ]
                , [
                    'bill_number.required' => __('main.bill_number_required'),
                    'document_type.required' => __('main.document_type_required'),
                    'bill_number.unique'   => __('main.bill_number_unique'),
                    'amount.required' => __('main.amount_required'),
                    'debitor_id.required' => __('main.debitor_id_required'),
                    'creditorr_id.required' => __('main.creditorr_id_required'),
                ]
            );
            ManualDoc::create([
                'date' => Carbon::parse($request -> date),
                'bill_number' => $request -> bill_number,
                'document_type' => $request -> document_type,
                'debitor_id' => $request -> debitor_id,
                'creditor_id' => $request -> creditor_id,
                'amount' => $request -> amount,
                'notes' => $request -> notes ?? "",
                'state' => 0 ,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0,
            ]);

         //   $this -> updateSafeBalance(0 , $request -> amount , $request -> safe_id);

            return redirect()->route('manual_docs') -> with('success', __('main.saved'));
        } else{
            return  $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ManualDoc  $manualDoc
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $doc = ManualDoc::find($id);
         echo json_encode($doc);
         exit();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ManualDoc  $manualDoc
     * @return \Illuminate\Http\Response
     */
    public function edit(ManualDoc $manualDoc)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ManualDoc  $manualDoc
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
         $doc = ManualDoc::find($request -> id);
        if($doc != null){
            $oldAmount = $doc -> amount;
            $doc -> update([
                'date' => Carbon::parse($request -> date),
                'bill_number' => $request -> bill_number,
                'document_type' => $request -> document_type,
                'debitor_id' => $request -> debitor_id,
                'creditor_id' => $request -> creditor_id,
                'amount' => $request -> amount,
                'notes' => $request -> notes ?? "",
                'state' => 0 ,
                'user_upd' => Auth::user() -> id
            ]);
            $netAmount = $request -> amount - $oldAmount;
         //   $this -> updateSafeBalance(0 , $netAmount , $request -> safe_id);
        }
        return redirect()->route('manual_docs') -> with('success', __('main.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ManualDoc  $manualDoc
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $doc = ManualDoc::find($id);
        if($doc != null){

            $doc -> delete();
        }
        return redirect()->route('manual_docs') -> with('success', __('main.deleted'));
    }


       public function getCode(){
        $docs = ManualDoc::all();
        $dId = 0;
        if (count($docs) > 0) {
            $dId = count($docs)  + 1;
        } else {
            $dId = 1;
        }

        $padded = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        $code =  'MD' . $padded;
        echo json_encode($code);
        exit();
    }


     public function post($id)
    {
        $doc = ManualDoc::find($id);
        if($doc != null){

            if($doc -> document_type == 'safe_to_client'){
                // from safe to supplier

                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($doc -> debitor_id , 0 , $doc -> amount  );
                $clientAccountController -> updateSafeAccount($doc -> creditor_id , 0  , $doc -> amount );
            } else if($doc -> document_type == 'client_to_safe'){
                //from client to safe

                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($doc -> creditor_id ,  $doc -> amount  , 0 );
                $clientAccountController -> updateSafeAccount($doc -> debitor_id   , $doc -> amount , 0 );

            }


            $doc -> update([
                'state' => 1 ,
            ]);

            return redirect()->route('manual_docs') -> with('success', __('main.posted'));


        }

    }

    public function unPost($id){
         $doc = ManualDoc::find($id);
        if($doc != null){

            if($doc -> document_type == 'safe_to_client'){
                // from safe to supplier

                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($doc -> debitor_id ,  $doc -> amount , 0 );
                $clientAccountController -> updateSafeAccount($doc -> creditor_id , $doc -> amount , 0  );
            } else if($doc -> document_type == 'client_to_safe'){
                //from client to safe

                $clientAccountController = new ClientBalanceController();
                $clientAccountController -> updateClientAccount($doc -> creditor_id ,    0 , $doc -> amount );
                $clientAccountController -> updateSafeAccount($doc -> debitor_id   , 0 , $doc -> amount  );

            }


            $doc -> update([
                'state' => 0 ,
            ]);

            return redirect()->route('manual_docs') -> with('success', __('main.unposted'));


        }
    }

     public function print($id){
        $docs = DB::table('manual_docs')->where('id', $id)->get();

        foreach ($docs as $doc) {
            if ($doc->document_type === 'client_to_safe') {
                $client = DB::table('clients')->where('id', $doc->creditor_id)->first();
                $safe = DB::table('safes')->where('id', $doc->debitor_id)->first();
                $doc->debitor_name = $safe->name ?? null;
                $doc->creditor_name = $client->name ?? null;
            } elseif ($doc->document_type === 'safe_to_client') {
                $safe = DB::table('safes')->where('id', $doc->creditor_id)->first();
                $client = DB::table('clients')->where('id', $doc-> debitor_id)->first();
                $doc->debitor_name = $client->name ?? null;
                $doc->creditor_name = $safe->name ?? null;
            }
            // add more types as needed
        }

        $doc = $docs[0] ;
          return view('admin.manualDocs.print', compact('doc'));


    }
}
