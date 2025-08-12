@extends('back.layouts.master')
@section('title', 'All appointments requests')
@section('content')



@if(session('message'))
<div class="alert alert-success">{{ session('message') }}</div>
@endif
<table
class="table table-vcenter card-table">
              <thead>
                <tr>
                    <th>Index</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Message</th>
                  <th class="w-1">Checked</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($appointments as $index => $item )
                    
                <tr>
                    <td>{{ ++$index }}</td>
                  <td >{{ $item->name }}</td>
                  <td > {{ $item->email }} </td>
                  <td  >{{ $item->phone }}</td>
                  <td>{{ $item->message }}</td>
                  <td> <a class="text-decoration-none btn btn-info" href="{{ url('admin/Appointments/'.$item->id) }}">Check</a>  </td>
                </tr>
                @endforeach

              </tbody>
            </table>



@endsection