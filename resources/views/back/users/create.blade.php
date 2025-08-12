@extends('back.layouts.master')
@section('title', 'Create User')
@section('content')

<div class="container-fluid px-4">



    <div class="card mt-4">
        <div class="card-header">
            <h4> Create User <a class="btn btn-danger float-end" href="{{ route('all_users') }}" >Back</a></h4>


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


<form action="{{ route('store_user') }}" method="POST">
@csrf
    <div class="mb-3">
 <label class="form-label">Name</label>
  <input type="text" class="form-control"   name="name">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
         <input type="text" class="form-control" name="email" autocomplete="false" required>
           </div>

           <div class="mb-3">
            <label class="form-label">Password</label>
             <input type="password" class="form-control"  name="password" autocomplete="new-password" required >
               </div>

           <div class="mb-3">
            <label class="form-label">Address</label>
             <input type="text" class="form-control"  name="address" >
               </div>

               <div class="mb-3">
                <label class="form-label">Phone</label>
                 <input type="text" class="form-control"  name="phone" >
                   </div>


                   <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-control" name="role" id="">
                        <option value="1">Admin</option>
                        <option value="0">Doctor</option>
                    </select>
                       </div>


                   <div class="col-md-6">

                    <button type="submit" class="btn btn-info ">Save</button>
                </div>

</form>


 </div>
    </div>
@endsection

