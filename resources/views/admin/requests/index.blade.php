@extends('layouts.app')
@section('title', 'Admin · Borrow Requests')
@section('content')
    <h2>Admin</h2>
    @include('admin._tabs')

    <form method="GET" action="{{ route('admin.requests.index') }}" class="filters">
        <select name="status">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Reference</th><th>Borrower</th><th>Items</th><th>Status</th><th>Update status</th></tr>
                </thead>
                <tbody>
                    @forelse ($requests as $r)
                        <tr>
                            <td><a href="{{ route('admin.requests.show', $r) }}">{{ $r->reference_no }}</a></td>
                            <td>{{ $r->borrower_name }}</td>
                            <td>{{ $r->items_count }}</td>
                            <td><span class="badge badge-{{ strtolower($r->status) }}">{{ $r->status }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.requests.status', $r) }}" class="inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" aria-label="Status">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" @selected($r->status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-secondary">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No borrow requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:16px">{{ $requests->links() }}</div>
@endsection
