@extends('back.layouts.master')
@section('title', 'All Patients')
@section('content')

<div class="container-fluid px-4">

    <div class="card mt-4">
    
        <div class="card-header">
    <h4>All Patients <a class="btn btn-primary float-end" href="{{ route('create_patient') }}" >Add Patient</a></h4>
        </div>
    
        <div class="card-body">
            @if(session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
    
     <div class="table-responsive">
    
    <table id="myTable" class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient Name</th>
                <th>Age</th>
                <th>Sex</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
    
        <tbody>
            @foreach($patients as $key => $patient)
            <tr>
                <td>{{ ++$key }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->age }}</td>
                <td>{{ $patient->sex == 1 ? 'Male' : 'Female' }}</td>
                <td>{{ $patient->address}}</td>
                <td>{{ $patient->phone}}</td>
                <td> <a class="btn btn-success" href="{{ url('admin/patient/' . $patient->id) }}">Edit</a> </td>
                <td> <a class="btn btn-danger" href="{{ url('admin/delete-patient/'.$patient->id) }}">Delete</a> </td>
            </tr>
            @endforeach
           
        </tbody>
    </table>
    
    </div>
    
        </div>
    
    </div>
    
    </div>



@endsection