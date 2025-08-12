<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;

class UserController extends Controller
{
    public function index(){
        $users = User::all();
        return view('back.users.index' , compact('users'));
    }

    public function create(){
        return view('back.users.create');
    }

    public function store(Request $request){

    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string',
        'address' => 'required|string',
        'phone' => 'required|string',
        'role' => 'required',
    ]);

    $user = new User;
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = bcrypt($request->password);
    $user->address = $request->address;
    $user->phone = $request->phone;
    $user->role = $request->role;

    $user->save();
    return redirect('admin/users')->with('message' , 'User created successfully');
    }

    public function edit($id){
        $user = User::find($id);
        $password = $user->password;
      return view('back.users.edit' , compact('user'));
    }

    public function update($id , Request $request){



        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
            'role' => 'required',
        ]);
    

        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->address = $request->address;
        $user->phone = $request->phone;
        $user->role = $request->role;
    
        $user->update();
        return redirect('admin/users')->with('message' , 'User Data Updated Successfully');


    }

    public function destroy($id){
        $user = User::find($id);
        $user->delete();
        return redirect('admin/users')->with('message' , 'User Data Deleted Successfully');

    }
}
