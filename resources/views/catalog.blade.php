@extends('layouts.app')
@section('title', 'Catalog')
@section('content')
    <h2>Equipment catalog</h2>

    <form method="GET" action="{{ route('catalog') }}" class="filters">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search equipment...">
        <select name="category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <div class="grid">
        @forelse ($equipment as $item)
            <article class="card">
                <span class="badge">{{ $item->category->name }}</span>
                <h3>{{ $item->name }}</h3>
                <p>{{ $item->description }}</p>
                <strong>In stock: {{ $item->quantity_on_hand }}</strong>
            </article>
        @empty
            <p>No equipment matched your search.</p>
        @endforelse
    </div>

    <div style="margin-top:16px">{{ $equipment->links() }}</div>
@endsection