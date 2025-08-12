<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::where('checked' , '0')->orderBy('created_at' , 'ASC')->get();
        return view('back.appointments.index' , compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('front.user.appointment');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $validated_request =   $request->validate([
            'name' => 'required|string|max:70',
            'email' => 'required|email',
            'phone' => 'required|string|max:11',
            'message' => 'required|string'
        ]);


        Appointment::create([
            'name' => $validated_request['name'],
            'email' => $validated_request['email'],
            'phone' => $validated_request['phone'],
            'message' => $validated_request['message'],
        ]);

        return redirect('#')->with('message' , 'Appointment Request Sent Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        //
    }

    public function check($id){

    $appointment = Appointment::find($id);
    $appointment->checked = '1';
    $appointment->save();
    return redirect('admin/Appointments')->with('message' , 'Appointment checked successfully');
    }
}
