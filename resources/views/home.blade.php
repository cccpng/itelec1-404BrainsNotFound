@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <h2>Borrow CCS laboratory equipment, hassle-free</h2>
    <p>Browse projectors, cables, extension cords and activity kits available at the College of Computer Studies, and see what is in stock before you visit.</p>
    <p><a class="btn" style="padding:10px 16px;display:inline-block;text-decoration:none;width:auto" href="{{ route('catalog') }}">View the catalog</a></p>
@endsection