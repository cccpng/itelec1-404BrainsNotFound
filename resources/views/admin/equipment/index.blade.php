@extends('layouts.app')
@section('title', 'Admin · Catalog')
@section('content')
    <h2>Admin</h2>
    @include('admin._tabs')

    <div class="admin-bar">
        <form method="GET" action="{{ route('admin.equipment.index') }}" class="filters" style="margin:0;flex:1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search equipment...">
            <button type="submit">Search</button>
        </form>
        <a href="{{ route('admin.equipment.create') }}" class="btn">+ Add equipment</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Name</th><th>Category</th><th>Stock</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($equipment as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td><span class="badge">{{ $item->category->name }}</span></td>
                            <td>{{ $item->quantity_on_hand }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.equipment.edit', $item) }}" class="btn btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('admin.equipment.destroy', $item) }}"
                                          onsubmit="return confirm('Delete &quot;{{ e($item->name) }}&quot;? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No equipment found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:16px">{{ $equipment->links() }}</div>
@endsection
