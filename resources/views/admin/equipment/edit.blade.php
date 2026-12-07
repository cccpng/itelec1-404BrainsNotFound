@extends('layouts.app')
@section('title', 'Admin · Edit Equipment')
@section('content')
    <h2>Edit equipment</h2>
    @include('admin._tabs')
    <form method="POST" action="{{ route('admin.equipment.update', $equipment) }}" class="card" novalidate>
        @csrf
        @method('PUT')
        @include('admin.equipment._form', ['submitLabel' => 'Save changes'])
    </form>
@endsection
