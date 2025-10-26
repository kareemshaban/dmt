<?php

namespace App\Http\Controllers;

use App\Models\CarDailyMeal;
use App\Models\Cars;
use App\Models\Category;
use App\Models\Items;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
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
        $categories = DB::table('categories as c')
            ->leftJoin('categories as p', 'c.parent_id', '=', 'p.id')
            ->select(
                'c.id',
                'c.name as category_name',
                'p.id as parent_id',
                'p.name as parent_name',
                'c.code',
                'c.description'
            )
            ->get();

       // return $categories ;


        return view('admin.category.index', compact('categories'));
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
                    'code' => 'required|unique:categories,code',
                    'name' => 'required|unique:categories,name',
                ]
                , [
                    'code.required' => __('main.code_required'),
                    'code.unique'   => __('main.code_unique'),
                    'name.required' => __('main.name'),
                    'name.unique'   => __('main.name'),
                ]
            );
            Category::create([
                'code' => $request -> code,
                'name' => $request -> name,
                'parent_id' => $request -> parent_id ,
                'description' => $request -> description ?? "",
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);

            return  redirect() ->route('categories') -> with('success', __('main.saved'));
        } else {
            return $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $category = Category::find($id);
        echo json_encode($category);
        exit();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $cats = Category::all();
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
     * @param  \App\Models\Category  $category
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
        ], [
            'code.required' => __('main.code_required'),
            'code.unique' => __('main.code_unique'),
            'name.required' => __('main.name_required'),
            'name.unique'   => __('main.name_unique'),
        ]);

        $cat = Category::find($request -> id);
        if($cat){
            $cat -> update([
                'code' => $request -> code,
                'name' => $request -> name,
                 'parent_id' => $request -> parent_id ,
                'description' => $request -> description ?? $cat->description,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);
            return  redirect() ->route('categories') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = Category::find($id);
        if($category){
            $items = Items::where('category_id', $id)->get();
            if(count($items) == 0 ){
                $category -> delete();
                return  redirect() ->route('categories') -> with('success', __('main.deleted'));
            } else {
                return  redirect() ->route('categories') -> with('warning', __('main.can_not_delete'));
            }
        }
    }
}
