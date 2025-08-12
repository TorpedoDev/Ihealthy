@extends('back.layouts.master')
@section('title', 'Add Patient')
@section('content')

<div class="container-fluid px-4">



    <div class="card mt-4">
        <div class="card-header">
            <h4> Add Patient <a class="btn btn-danger float-end" href="{{ route('all_patients') }}" >Back</a></h4>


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


<form action="{{ route('store_patient') }}" method="POST">
@csrf
    <div class="mb-3">
 <label class="form-label">Name</label>
  <input type="text" class="form-control"  value="{{ old('name') }}" name="name">
    </div>

    <div class="mb-3">
        <label class="form-label">Age</label>
         <input type="text" class="form-control" value="{{ old('age') }}" name="age" >
           </div>

           <div class="mb-3">
            <label class="form-label">Sex</label>
            <select class="form-control" name="sex" >
                <option value=""">--- Please Choose Sex ---</option>
                <option value="1">Male</option>
                <option value="0">Female</option>
            </select>
               </div>

           <div class="mb-3">
            <label class="form-label">Address</label>
             <input type="text" class="form-control" value="{{ old('address') }}" name="address" >
               </div>

               <div class="mb-3">
                <label class="form-label">Phone</label>
                 <input type="text" class="form-control" value="{{ old('phone') }}" name="phone"" >
                   </div>

                   <div class="col-md-6">

                    <button type="submit" class="btn btn-info ">Add Patient</button>
                </div>

</form>


 </div>
    </div>
@endsection