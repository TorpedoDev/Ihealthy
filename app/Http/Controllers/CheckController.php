<?php

namespace App\Http\Controllers;

use App\Models\Check;
use App\Models\Patient;
use App\trait\modelTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;


class CheckController extends Controller
{
    
use modelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // view all checks
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $patients = Patient::all();
        return view('back.checks.create' , compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       

        $request->validate([
            'patient_id' => 'required',
            'sex' => 'required',
            'age' => 'required|numeric',
            'cp' => 'required|numeric',
            'trestbps' => 'required|numeric',
            'chol' => 'required|numeric',
            'fbs' => 'required|numeric',
            'restecg' => 'required|numeric',
            'thalach' => 'required|numeric',
            'exang' => 'required|numeric',
            'oldpeak' => 'required|numeric',
            'slope' => 'required|numeric',
            'ca' => 'required|numeric',
            'thal' => 'required|numeric',
            'target' => 'required|numeric',
        ]);

      $check = new Check;
      $check->patient_id = $request->patient_id;
      $check->supervisor_id = Auth::user()->id;
      $check->cp = $request->cp;
      $check->trestbps = $request->trestbps;
      $check->chol = $request->chol;
      $check->fbs = $request->fbs;
      $check->restecg = $request->restecg;
      $check->thalach = $request->thalach;
      $check->exang = $request->exang;
      $check->oldpeak = $request->oldpeak;
      $check->slope = $request->slope;
      $check->ca = $request->ca;
      $check->thal = $request->thal;
      $check->target = $request->target;
      $check->age = $request->age;
      $check->sex = $request->sex;
      $check->save();


       $apiRequest =  $this -> convertStr($request);

       $apiResponse = Http::post('localhost:5000/heart', [
        "data" =>"$apiRequest"
       ]);

      dd($apiResponse);





    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $check = Check::find($id);
        $check->delete();
        return redirect()->back()->with('message' , 'Check Deleted Successfully');
    }

}
