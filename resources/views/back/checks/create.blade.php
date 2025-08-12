@extends('back.layouts.master')
@section('title', 'Make Check')
@section('content')

<div class="container-fluid px-4">



    <div class="card mt-4">
        <div class="card-header">
            <h4> Make Check <a class="btn btn-danger float-end" href="{{ route('all_checks') }}" >Back</a></h4>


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


<form action="{{ route('send_check') }}" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Patient Name</label>

    <select name="patient_id" class="patient_name form-control" id="">
        @foreach ($patients as $patient )
        <option value="{{ $patient->id }}">{{ $patient->name}}</option>
        @endforeach
    </select>
       </div>




       <div class="mb-3">
        <label class="form-label">Sex</label>
<select class="form-control" name="sex">
<option value="">--- Choose Sex ---</option>    
<option value="1">Male</option>    
<option value="0">Female</option>    
</select>          
 </div>


       <div class="mb-3">
        <label class="form-label">Age</label>
         <input type="text" class="form-control"  name="age">
           </div>

    <div class="mb-3">
 <label class="form-label">Chest Pain Type</label>
  <input type="text" class="form-control"   name="cp">
    </div>

    <div class="mb-3">
        <label class="form-label">Resting Blood Pressure</label>
         <input type="text" class="form-control"   name="trestbps">
           </div>

           <div class="mb-3">
            <label class="form-label">Serum Cholestoral</label>
             <input type="text" class="form-control"   name="chol">
               </div>

               <div class="mb-3">
                <label class="form-label">Fasting Blood Sugar & Gt</label>
                 <input type="text" class="form-control"   name="fbs">
                   </div>

                   <div class="mb-3">
                    <label class="form-label">Resting Electrocardiographic Results</label>
                     <input type="text" class="form-control"   name="restecg">
                       </div>

                       <div class="mb-3">
                        <label class="form-label">Maximum Heart Rate Achieved</label>
                         <input type="text" class="form-control"   name="thalach">
                           </div>

                           <div class="mb-3">
                            <label class="form-label">Exercise Induced Angina</label>
                             <input type="text" class="form-control"   name="exang">
                               </div>

                               <div class="mb-3">
                                <label class="form-label">ST Depression</label>
                                 <input type="text" class="form-control"   name="oldpeak">
                                   </div>

                                   <div class="mb-3">
                                    <label class="form-label">Slope</label>
                                     <input type="text" class="form-control"   name="slope">
                                       </div>

                                       <div class="mb-3">
                                        <label class="form-label">Ca</label>
                                         <input type="text" class="form-control"   name="ca">
                                           </div>

                                           <div class="mb-3">
                                            <label class="form-label">Thal</label>
                                             <input type="text" class="form-control"   name="thal">
                                               </div>

                                               <div class="mb-3">
                                                <label class="form-label">Target</label>
                                                 <input type="text" class="form-control"   name="target">
                                                   </div>

                                   <div class="col-md-6">

                                    <button type="submit" class="btn btn-info ">Check</button>
                                </div>



@endsection


@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $('.patient_name').select2();
    </script>

@endsection