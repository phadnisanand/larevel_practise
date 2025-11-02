@extends('layouts.master')

@section('title', 'Edit Page')

@section('content')
<ul>
   <li> ID --- Name --- Price </li>
    @foreach($products as $product)
       <li> {{ $product->id }} --- {{$product->name }} --- {{$product->price }}  </li>
    @endforeach
</ul>
@endsection
