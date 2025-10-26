<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Items;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UnitController extends Controller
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
        $units = Unit::all();
        return view('admin.units.index', compact('units'));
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
                    'code' => 'required|unique:units,code',
                    'name' => 'required|unique:units,name',
                ]
                , [
                    'code.required' => __('main.code_required'),
                    'code.unique'   => __('main.code_unique'),
                    'name.required' => __('main.name_required'),
                    'name.unique'   => __('main.name_unique'),
                ]
            );
            Unit::create([
                'code' => $request -> code,
                'name' => $request -> name,
                'user_ins' => Auth::user()->id,
                'user_upd' => 0
            ]);

            return redirect()->route('units') -> with('success', __('main.saved'));

        } else {
            return $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $unit = Unit::find($id);
        echo json_encode($unit);
        exit();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $units = Unit::all();
        $dId = 0;
        if (count($units) > 0) {
            $dId = count($units)  + 1;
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
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'code' => [
                'required',
                Rule::unique('units', 'code')->ignore($request -> id),
            ],
            'name' => [
                'required',
                Rule::unique('units', 'name')->ignore($request -> id),
            ],
        ], [
            'code.required' => __('main.code_required'),
            'code.unique'   => __('main.code_unique'),
            'name.required' => __('main.name_required'),
            'name.unique'   => __('main.name_unique'),
        ]);

        $unit = Unit::find($request -> id) ;
        if($unit){
            $unit -> update([
                'code' => $request -> code,
                'name' => $request -> name,
                'user_upd' => Auth::user()->id
            ]);
            return redirect()->route('units') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $unit = Unit::find($id);
        if($unit){
            $items = Items::where('unit_id', $id) -> get();
            if(count($items ) == 0){
                $unit -> delete();
                return redirect()->route('items') -> with('success', __('main.deleted'));
            } else {
                return redirect()->route('items') -> with('warning', __('main.can_not_delete'));
            }

        }
    }
}
