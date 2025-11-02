@extends('layouts.master')

@section('title', 'Home Page')

@section('content')
     <ul>
      @foreach ($todos as $todo)
             <li>{{ $todo }}</li>
      @endforeach
     </ul>
@endsection
