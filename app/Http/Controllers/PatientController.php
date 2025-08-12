<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all();
        return view('back.patients.index' , compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
           'name'=>'required|string|min:15|max:120|unique:patients,name',
           'age'=>'required|numeric',
           'address'=>'required|string|max:120',
           'phone'=>'required|string|max:11',
           'sex' => 'required'
        ]);

        Patient::create($request->all());

        return redirect('admin/patients')->with('message' , 'Patient added successfully');


    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $patient = Patient::find($id);
        return view('back.patients.edit' , compact('patient'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);
        $request->validate([
            'name'=>'required|string|min:15|max:120',
            'age'=>'required|numeric',
            'address'=>'required|string|max:120',
            'phone'=>'required|string|max:11',
            'sex' => 'required'

         ]);

         $patient->name = $request->name;
         $patient->address = $request->address;
         $patient->phone = $request->phone;
         $patient->age = $request->age;
         $patient->sex = $request->sex;

         $patient->update();
         return redirect('admin/patients')->with('message' , 'Patient data updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $patient = Patient::find($id);
        $patient->delete();
        return redirect('admin/patients')->with('message' , 'Patient data deleted successfully');
    }
}
