<?php

namespace App\Http\Controllers;
use Yajra\DataTables\Facades\DataTables;
use App\Models\ContactInfo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Imports\ContactInfoImport;
use Maatwebsite\Excel\Facades\Excel;

class ContactInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$contacts = ContactInfo::all();
        return view('admin.contacts.index');
    }

    public function getContactsData()
    {
        $query = ContactInfo::query();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('actions', function($contact){
                return '<div style="display: flex; gap: 10px; justify-content: center;">
                        <i class="bx bxs-edit-alt text-success editBtn" data-toggle="tooltip" title="'.__('main.edit_action').'" id="'.$contact->id.'" style="font-size:25px; cursor:pointer;"></i>
                        <i class="bx bxs-trash text-danger deleteBtn" data-toggle="tooltip" title="'.__('main.delete_action').'" id="'.$contact->id.'" style="font-size:25px; cursor:pointer;"></i>
                    </div>';
            })
            ->rawColumns(['actions']) // مهم عشان HTML في عمود actions يظهر
            ->make(true);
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
                    'phone' => 'required|unique:contact_infos,phone',
                ]
                , [
                    'phone.required' => __('main.phone_required'),
                    'phone.unique'   => __('main.phone_unique')
                ]
            );
            ContactInfo::create([
                'phone' => $request -> phone,
                'name' => $request -> name ?? "new contact",
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);

            return  redirect() ->route('contacts') -> with('success', __('main.saved'));
        } else {
            return $this -> update($request);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ContactInfo  $contactInfo
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $contact = ContactInfo::find($id);
        echo json_encode($contact);
        exit();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ContactInfo  $contactInfo
     * @return \Illuminate\Http\Response
     */
    public function edit(ContactInfo $contactInfo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ContactInfo  $contactInfo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'phone' => [
                'required',
                Rule::unique('contact_infos', 'phone')->ignore($request -> id),
            ]
        ], [
            'phone.required' => __('main.phone_required'),
            'phone.unique'   => __('main.phone_unique'),
        ]);

        $contact = ContactInfo::find($request -> id);
        if($contact){
            $contact -> update([
                'phone' => $request -> phone,
                'name' => $request -> name,
                'user_ins' => Auth::user() -> id,
                'user_upd' => 0
            ]);
            return  redirect() ->route('contacts') -> with('success', __('main.updated'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ContactInfo  $contactInfo
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $contact = ContactInfo::find($id);
        if($contact){
            $contact -> delete();
            return  redirect() ->route('contacts') -> with('success', __('main.deleted'));
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new ContactInfoImport, $request->file('file'));

        return back()->with('success', 'Contacts imported successfully!');
    }
}
