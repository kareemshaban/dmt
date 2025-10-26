<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialQuantity;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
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
        $materials = DB::table('materials') ->
        join('units', 'materials.unit_id', '=', 'units.id')
            -> select('materials.*', 'units.name as unit') -> get();
        $units = Unit::all();
        return view('admin.material.index', compact('materials' , 'units'));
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
                    'code' => 'required|unique:materials,code',
                    'name' => 'required|unique:materials,name',
                    'unit_id' => 'required',
                ]
                , [
                    'code.required' => __('main.code_required'),
                    'code.unique'   => __('main.code_unique'),
                    'name.required' => __('main.name'),
                    'name.unique'   => __('main.name'),
                    'unit_id.required' => __('main.unit_required'),
                ]
            );
            Material::create([
                'code' => $request -> code,
                'name' => $request -> name,
                'unit_id' => $request -> unit_id ,
                'description' => $request -> description ?? "",
                'price' => $request -> price ?? 0,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);

            return  redirect() ->route('materials') -> with('success', __('main.saved'));
        } else {
            return $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function show($id , $store_id = null)
    {
        if($store_id == null){
            $material = Material::find($id);

        } else {

            $material = DB::table('material_quantities')
                ->join('materials', 'material_quantities.material_id', '=', 'materials.id')
                ->where('material_quantities.store_id', $store_id)
                ->where('material_quantities.material_id', $id)
                ->get([
                    'materials.*' ,
                    'material_quantities.store_id as store_id',
                    DB::raw('material_quantities.balance + material_quantities.opening_quantity as total_quantity')
                ]) -> first();

        }


        echo json_encode($material);
        exit();

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $cats = Material::all();
        $dId = 0;
        if (count($cats) > 0) {
            $dId = count($cats)  + 1;
        } else {
            $dId = 1;
        }

        $code = str_pad($dId, 4, '0', STR_PAD_LEFT); // Result: "0001"    }
        echo json_encode($code);
        exit();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                Rule::unique('categories', 'name')->ignore($request -> id),
            ],
            'code' => [
                'required',
                Rule::unique('categories', 'code')->ignore($request -> id),
            ],
            'unit_id' => 'required',
        ], [
            'code.required' => __('main.code_required'),
            'code.unique' => __('main.code_unique'),
            'name.required' => __('main.name_required'),
            'name.unique'   => __('main.name_unique'),
            'unit_id.required' => __('main.unit_required'),
        ]);

        $material = Material::find($request -> id);
        if($material){
            $material -> update([
                'code' => $request -> code,
                'name' => $request -> name,
                'unit_id' => $request -> unit_id ,
                'price' => $request -> price ?? $material->price,
                'description' => $request -> description ?? $material->description,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);
            return  redirect() ->route('categories') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Material  $material
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $material = Material::find($id);
        if($material){
            $quantity = MaterialQuantity::where('material_id', $id) -> get();
            if(count($quantity) > 0){
                return redirect() ->route('materials') -> with('warning', __('main.can_not_delete'));
            } else {
                $material -> delete();
                return  redirect() ->route('materials') -> with('success', __('main.deleted'));
            }

        }
    }

    public function balance($id)
    {
        $balance = MaterialQuantity::where('material_id', $id) -> first();
        echo json_encode($balance);
        exit();
    }

    public function search(Request $request)
    {
        $query = $request->input('q');


        if ($request->has('store')) {
            $store = $request->input('store');

            $results = DB::table('material_quantities')
                ->join('materials', 'material_quantities.material_id', '=', 'materials.id')
                ->where('material_quantities.store_id', $store)
                ->where(function ($queryBuilder) use ($query) {
                    $queryBuilder->where('materials.name', 'like', "%{$query}%")
                        ->orWhere('materials.code', 'like', "%{$query}%");
                })
                ->limit(10)
                ->get([
                    'materials.id',
                    'materials.name',
                    'materials.code',
                    DB::raw('material_quantities.balance + material_quantities.opening_quantity as total_quantity')
                ]);


        } else {
            $results = Material::where('name', 'like', "%{$query}%")
                ->orWhere('code', 'like', "%{$query}%")
                ->limit(10)
                ->get(['id', 'name', 'code']);
        }



        return response()->json($results);
    }
}
