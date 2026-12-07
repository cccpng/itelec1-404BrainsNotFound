@extends('layouts.app')

@section('title', 'Track Borrow Request')

@section('content')
    <h2>Track Borrow Request Status</h2>
    <p>Enter your reference number (e.g., <strong>CCS-20261205-AB12</strong>) to check your request details.</p>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('borrow.status') }}" class="filters">
        <input
            type="text"
            name="reference_no"
            value="{{ $referenceNo }}"
            placeholder="Enter reference number (e.g. CCS-20261205-AB12)"
            aria-label="Reference Number"
        >
        <button type="submit">Track Request</button>
    </form>

    @if ($borrowRequest)
        <section class="card">
            <div class="status-header">
                <h3>Reference: {{ $borrowRequest->reference_no }}</h3>
                <span class="badge badge-{{ strtolower($borrowRequest->status) }}">{{ $borrowRequest->status }}</span>
            </div>

            <div class="status-meta">
                <div class="status-meta-item">
                    <strong>Borrower Name</strong>
                    <span>{{ $borrowRequest->borrower_name }}</span>
                </div>
                <div class="status-meta-item">
                    <strong>Student / Employee No.</strong>
                    <span>{{ $borrowRequest->student_no }}</span>
                </div>
                <div class="status-meta-item">
                    <strong>Email</strong>
                    <span>{{ $borrowRequest->email }}</span>
                </div>
                <div class="status-meta-item">
                    <strong>Schedule</strong>
                    <span>{{ $borrowRequest->date_needed->format('M d, Y') }} to {{ $borrowRequest->return_date->format('M d, Y') }}</span>
                </div>
            </div>

            <div class="field">
                <strong>Purpose:</strong>
                <p style="margin: 4px 0 0;">{{ $borrowRequest->purpose }}</p>
            </div>

            <h4 style="margin: 16px 0 8px;">Requested Equipment</h4>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Equipment</th>
                            <th>Category</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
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
        </section>
    @elseif ($searched)
        <div class="alert-error">
            No borrow request found for reference number <strong>{{ $referenceNo }}</strong>. Please check the code and try again.
        </div>
    @else
        <div class="card">
            <p style="margin: 0;">No reference number selected yet. Enter your reference number above or <a href="{{ route('borrow.create') }}">submit a new borrow request</a>.</p>
        </div>
    @endif
@endsection
