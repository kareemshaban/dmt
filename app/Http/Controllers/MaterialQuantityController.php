<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialQuantity;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MaterialQuantityController extends Controller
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
        $data = DB::table('materials')
            ->join('units', 'materials.unit_id', '=', 'units.id')
            ->join('material_quantities', 'materials.id', '=', 'material_quantities.material_id')
            ->join('stores', 'material_quantities.store_id', '=', 'stores.id')
            ->select('materials.name as material_name', 'materials.id as material_id' , 'units.name as unit_name',
                'material_quantities.*', 'stores.name as store_name' , 'material_quantities.id as material_quantity_id')
            ->get();

        $stores = Store::all();
        $materials = Material::all();
        return  view('admin.material-quantity.index', compact('data' , 'stores' , 'materials'));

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
                    'store_id' => 'required',
                    'material_id' => 'required',
                    'opening_quantity' => 'required',
                ]
                , [
                    'store_id.required' => __('main.store_required'),
                    'material_id.required' => __('main.material_required'),
                    'opening_quantity.required' => __('main.opening_quantity_required'),
                ]
            );

            $sameRecord = MaterialQuantity::where('store_id' , '=' , $request -> store_id)
                -> where('material_id' , '=' , $request -> material_id) -> get();
            if($sameRecord->count() > 0){
                return redirect()->route('materials-quantity') -> with('warning', 'عفوا لا يمكن انشاء كمية افتتاحية بنفس الصنف و نفس المخزن ');


            }
            MaterialQuantity::create([
                'store_id' => $request -> store_id,
                'material_id' => $request -> material_id,
                'opening_quantity' => $request -> opening_quantity,
                'quantity_in' => $request -> quantity_in,
                'quantity_out' => $request -> quantity_out,
                'balance'  => $request -> balance,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);

            return redirect()->route('materials-quantity') -> with('success', __('main.saved'));

        } else {
            return $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MaterialQuantity  $materialQuantity
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $materialQuantity = MaterialQuantity::find($id);
        echo json_encode($materialQuantity);
        exit();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MaterialQuantity  $materialQuantity
     * @return \Illuminate\Http\Response
     */
    public function edit(MaterialQuantity $materialQuantity)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MaterialQuantity  $materialQuantity
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'm_store_id' => 'required',
            'm_material_id' => 'required',
            'opening_quantity' => 'required',
        ], [
            'store_id.required' => __('main.store_required'),
            'material_id.required' => __('main.material_required'),
            'opening_quantity.required' => __('main.opening_quantity_required'),
        ]);

        $mQuantity = MaterialQuantity::find($request -> id);
        $mQuantity -> update([
            'store_id' => $request -> m_store_id,
            'material_id' => $request -> m_material_id,
            'opening_quantity' => $request -> opening_quantity,
            'user_upd' => Auth::user() -> id
        ]);

        return redirect()->route('materials-quantity') -> with('success', __('main.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MaterialQuantity  $materialQuantity
     * @return \Illuminate\Http\Response
     */
    public function destroy(MaterialQuantity $materialQuantity)
    {
        //
    }
}
