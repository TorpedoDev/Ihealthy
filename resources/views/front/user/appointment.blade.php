@extends('layouts.app')
@section('title', 'Make Appointment')
@section('content')
<div class="container-fluid px-4 mt-20 pt-30">

<div class="card mt-4">

    <div class="card-header">
<h4> Make an appointment <a class="btn btn-danger float-end" href="{{ url('/') }}" >Back</a></h4>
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
    <form action="{{ route('store_appointment') }}" method="POST">
@csrf
    <div class="mb-3">
        <label for="">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" id="">
           
    </div>

    <div class="mb-3">
        <label for="">Email</label>
        <input type="text" name="email" value="{{ old('email') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label for="">Phone</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
    </div>

    <div class="mb-3">
        <label for="">Message</label>
        <textarea name="message"  class="form-control" rows="4">{{ old('message') }}</textarea>
    </div>

    <div class="col-md-8">
        <div class="mb-3">
            <button type="submit" class="btn btn-primary float-end">Send</button>
        </div>
    </div>
</div>
</div>
</div>
    </form>
    @endsection
