@extends('layouts.app')
@section('title', 'Admin · Add Equipment')
@section('content')
    <h2>Add equipment</h2>
    @include('admin._tabs')
    <form method="POST" action="{{ route('admin.equipment.store') }}" class="card" novalidate>
        @csrf
        @include('admin.equipment._form', ['submitLabel' => 'Create'])
    </form>
@endsection
