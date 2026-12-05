@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
    <h2>Contact us</h2>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}" class="card" novalidate>
        @csrf

        <div class="field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="@error('name') invalid @enderror">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="@error('email') invalid @enderror">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" class="@error('message') invalid @enderror">{{ old('message') }}</textarea>
            @error('message') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Send message</button>
    </form>
@endsection