@extends('layouts.app')
@section('title', 'Admin · Request ' . $borrowRequest->reference_no)
@section('content')
    <h2>Admin</h2>
    @include('admin._tabs')
    @error('status') <div class="alert-error">{{ $message }}</div> @enderror

    <section class="card">
        <div class="status-header">
            <h3>Reference: {{ $borrowRequest->reference_no }}</h3>
            <span class="badge badge-{{ strtolower($borrowRequest->status) }}">{{ $borrowRequest->status }}</span>
        </div>

        <form method="POST" action="{{ route('admin.requests.status', $borrowRequest) }}" class="inline-form" style="margin-bottom:16px">
            @csrf
            @method('PATCH')
            <select name="status" aria-label="Status">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($borrowRequest->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button type="submit">Update status</button>
        </form>

        <div class="status-meta">
            <div class="status-meta-item"><strong>Borrower</strong><span>{{ $borrowRequest->borrower_name }}</span></div>
            <div class="status-meta-item"><strong>Student / Employee No.</strong><span>{{ $borrowRequest->student_no }}</span></div>
            <div class="status-meta-item"><strong>Email</strong><span>{{ $borrowRequest->email }}</span></div>
            <div class="status-meta-item"><strong>Schedule</strong><span>{{ $borrowRequest->date_needed->format('M d, Y') }} to {{ $borrowRequest->return_date->format('M d, Y') }}</span></div>
        </div>

        <div class="field"><strong>Purpose:</strong><p style="margin:4px 0 0">{{ $borrowRequest->purpose }}</p></div>

        <h4 style="margin:16px 0 8px">Requested Equipment</h4>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Equipment</th><th>Category</th><th>Quantity</th></tr></thead>
                <tbody>
                    @foreach ($borrowRequest->items as $item)
                        <tr>
                            <td>{{ $item->equipment->name ?? 'Unknown Equipment' }}</td>
                            <td>{{ $item->equipment->category->name ?? 'Uncategorized' }}</td>
                            <td>{{ $item->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p style="margin-top:16px"><a href="{{ route('admin.requests.index') }}">&larr; Back to requests</a></p>
    </section>
@endsection
