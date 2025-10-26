<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientAccount;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ClientController extends Controller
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

        if (!Gate::allows('page-access', [7, 'view'])) {
            abort(403);
        }
        $suppliers = Client::all();
        return view('admin.Client.index', compact('suppliers'));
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
                    'name' => 'required|unique:clients,name',
                    'type' => 'required',
                ]
                , [
                    'type.required' => __('main.type_required'),
                    'name.required' => __('main.name_required'),
                    'name.unique'   => __('main.name_unique'),
                ]
            );
            Client::create([
                'type' => $request -> type, // 0 client , 1 supplier , 2 both
                'name' => $request -> name,
                'phone' => $request -> phone ?? "",
                'mobile' => $request -> mobile ?? "",
                'address' => $request -> address ?? "",
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0,
            ]);
            return redirect()->route('suppliers') -> with('success', __('main.saved'));
        } else{
            return  $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $supplier = Client::find($id);
        echo json_encode($supplier);
        exit();
    }

    public function showBalance($id){
        $account = ClientAccount::where('client_id', $id) -> first();
        echo json_encode($account);
        exit();
    }

    public function updateBalance(Request $request){
        $account = ClientAccount::where('client_id', $request -> id) -> first();
        if($account){
            $account -> update([
                'opening_balance_debit' => $request -> opening_balance_debit ?? 0,
                'opening_balance_credit' => $request -> opening_balance_credit ?? 0,
                'user_upd' => Auth::user() -> id,
            ]);
        } else {
            ClientAccount::create([
                'client_id' => $request -> id ,
                'debit' => 0 ,
                'credit' => 0 ,
                'balance' => 0 ,
                'opening_balance_debit' => $request -> opening_balance_debit ?? 0,
                'opening_balance_credit' => $request -> opening_balance_credit ?? 0,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0,
            ]);

        }



        return redirect()->route('suppliers') -> with('success', __('main.updated'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function edit(Client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'type' => [
                'required'
            ],
            'name' => [
                'required',
                Rule::unique('clients', 'name')->ignore($request -> id),
            ],
        ], [
            'type.required' => __('main.type_required'),
            'name.required' => __('main.name_required'),
            'name.unique'   => __('main.name_unique'),
        ]);
        $client = Client::find($request -> id);
        if($client){
            $client -> update([
                'type' => $request -> type, // 0 client , 1 supplier , 2 both
                'name' => $request -> name,
                'phone' => $request -> phone ?? "",
                'mobile' => $request -> mobile ?? "",
                'address' => $request -> address ?? "",
                'user_upd' => Auth::user() -> id
            ]);

            return redirect()->route('suppliers') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $supplier = Client::find($id);
        if($supplier){
            $account = ClientAccount::where('client_id' , '=' , $id) -> get();
            if(count($account) == 0){
                $supplier -> delete();
                return redirect()->route('suppliers') -> with('success', __('main.deleted'));
            } else {
                return redirect()->route('suppliers') -> with('warning', __('main.can_not_delete'));
            }


        }
    }
}
