@extends('back.layouts.master')
@section('title', 'Edit Patient Data')
@section('content')

<div class="container-fluid px-4">



    <div class="card mt-4">
        <div class="card-header">
            <h4> Edit Patient Data <a class="btn btn-danger float-end" href="{{ route('all_patients') }}" >Back</a></h4>

            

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


<form action="{{ route('update_patient' , $patient->id) }}" method="POST">
@csrf
@method('PUT')
    <div class="mb-3">
 <label class="form-label">Name</label>
  <input type="text" class="form-control"  value="{{ $patient->name }}" name="name">
    </div>

    <div class="mb-3">
        <label class="form-label">Age</label>
         <input type="text" class="form-control" value="{{ $patient->age }}" name="age" >
           </div>

           <div class="mb-3">
            <label class="form-label">Sex</label>
            <select class="form-control" name="sex" >
                <option value=""">--- Please Choose Sex ---</option>
                <option value="1" {{ $patient->sex == 1 ? 'selected' : '' }}>Male</option>
                <option value="0" {{ $patient->sex == 0 ? 'selected' : '' }}>Female</option>
            </select>
               </div>

           <div class="mb-3">
            <label class="form-label">Address</label>
             <input type="text" class="form-control" value="{{ $patient->address }}" name="address" >
               </div>

               <div class="mb-3">
                <label class="form-label">Phone</label>
                 <input type="text" class="form-control" value="{{ $patient->phone }}" name="phone"" >
                   </div>

                   <div class="col-md-6">

                    <button type="submit" class="btn btn-info ">Update</button>
                </div>

</form>


 </div>
    </div>
@endsection