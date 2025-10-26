<?php

namespace App\Http\Controllers;

use App\Models\BoxCatch;
use App\Models\CatchType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CatchTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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

        if (!Gate::allows('page-access', [1, 'view'])) {
            abort(403);
        }

        $types = CatchType::all();
        return view('admin.CatchesType.index', compact('types'));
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
                    'code' => 'required|unique:catch_types,code',
                    'name' => 'required|unique:catch_types,name',
                ]
                , [
                    'code.required' => __('main.code_required'),
                    'code.unique'   => __('main.code_unique'),
                    'name.required' => __('main.name_required'),
                    'name.unique'   => __('main.name_unique'),
                ]
            );
            CatchType::create([
                'name' => $request -> name,
                'code' => $request -> code,
                'description' => $request -> description ?? "",
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);
            return  redirect() -> route('catches_types') -> with('success', __('main.saved'));

        } else {
            return $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RecipitType  $recipitType
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $type = CatchType::find($id);
        echo json_encode($type);
        exit();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RecipitType  $recipitType
     * @return \Illuminate\Http\Response
     */
    public function edit(CatchType $recipitType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\RecipitType  $recipitType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'code' => [
                'required',
                Rule::unique('catch_types', 'code')->ignore($request -> id),
            ],
            'name' => [
                'required',
                Rule::unique('catch_types', 'name')->ignore($request -> id),
            ],
        ], [
            'code.required' => __('main.code_required'),
            'code.unique'   => __('main.code_unique'),
            'name.required' => __('main.name_required'),
            'name.unique'   => __('main.name_unique'),
        ]);
        $type = CatchType::find($request -> id);
        if($type){
            $type -> update([
                'name' => $request -> name,
                'code' => $request -> code,
                'description' => $request -> description ?? "",
                'user_upd' => Auth::user() -> id,
            ]);
            return  redirect() -> route('catches_types') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RecipitType  $recipitType
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $type = CatchType::find($id);
        if($type){
            $boxs = BoxCatch::where('catch_type' , $id) -> get();
            if(count($boxs) > 0){
                return  redirect() -> route('catches_types') -> with('warning', __('main.can_not_delete'));

            } else {
                $type -> delete();
                return  redirect() -> route('catches_types') -> with('success', __('main.deleted'));
            }

        }
    }
}
