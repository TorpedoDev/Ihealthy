@extends('back.layouts.master')
@section('title', 'All Users')
@section('content')

<div class="container-fluid px-4">

    <div class="card mt-4">
    
        <div class="card-header">
    <h4>All Users <a class="btn btn-primary float-end" href="{{ route('create_user') }}" >Create User</a></h4>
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
                <th>UserName</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
    
        <tbody>
            @foreach($users as $key => $user)
            <tr>
                <td>{{ ++$key }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->address}}</td>
                <td>{{ $user->phone}}</td>
                <td class="{{ $user->role == '1' ? 'bg-primary' : 'bg-secondary' }} text-white" > <span>{{ $user->role == '1' ? 'Admin' : 'Doctor' }} </span>  </td>
                <td> <a class="btn btn-success" href="{{ url('admin/user/'. $user->id) }}">Edit</a> </td>
                <td> <a class="btn btn-danger" href="{{ url('admin/del-user/'. $user->id) }}">Delete</a> </td>
            </tr>
            @endforeach
           
        </tbody>
    </table>
    
    </div>
    
        </div>
    
    </div>
    
    </div>



@endsection