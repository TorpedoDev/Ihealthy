@extends('back.layouts.master')
@section('title', 'Edit User Data')
@section('content')

<div class="container-fluid px-4">



    <div class="card mt-4">
        <div class="card-header">
            <h4> Edit User Data <a class="btn btn-danger float-end" href="{{ route('all_users') }}" >Back</a></h4>


        </div>

        <div class="card-body">


            @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
                
            @endif

@if(session('message'))
<div class="alert alert-success">{{ session('message') }}</div>
@endif


<form action="{{ route('update_user' , $user->id) }}" method="POST">
@csrf
@method('PUT')
    <div class="mb-3">
 <label class="form-label">Name</label>
  <input type="text" class="form-control" value="{{ $user->name }}"  name="name">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
         <input type="text" class="form-control" name="email" value="{{ $user->email }}" autocomplete="false" required>
           </div>

           <div class="mb-3">
            <label class="form-label">Password</label>
             <input type="password" class="form-control"    name="password"  autocomplete="new-password" required >
               </div>

           <div class="mb-3">
            <label class="form-label">Address</label>
             <input type="text" class="form-control" value="{{ $user->address }}"  name="address" >
               </div>

               <div class="mb-3">
                <label class="form-label">Phone</label>
                 <input type="text" class="form-control" value= "{{$user->phone }}"  name="phone" >
                   </div>


                   <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-control" name="role" id="">
                        <option value="1" {{ $user->role == 1 ? 'selected' : '' }}>Admin</option>
                        <option value="0" {{ $user->role == 0 ? 'selected' : '' }}>Doctor</option>
                    </select>
                       </div>


                   <div class="col-md-6">

                    <button type="submit" class="btn btn-info ">Update</button>
                </div>

</form>


 </div>
    </div>
@endsection

