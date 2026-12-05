@extends('layouts.app')

@section('title', 'Borrow Equipment')

@section('content')
    <h2>Borrow CCS Laboratory Equipment</h2>
    <p>Submit a borrow request below. Available stock is reserved immediately upon submission.</p>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <strong>Please fix the errors below before submitting:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('last_reference_no'))
        <div class="alert-info">
            Last submitted request: <strong>{{ session('last_reference_no') }}</strong> —
            <a href="{{ route('borrow.status', session('last_reference_no')) }}">View request status</a>
        </div>
    @endif

    <form method="POST" action="{{ route('borrow.store') }}" class="card" novalidate>
        @csrf

        <div class="form-grid">
            <div class="field">
                <label for="borrower_name">Borrower Full Name</label>
                <input
                    id="borrower_name"
                    type="text"
                    name="borrower_name"
                    value="{{ old('borrower_name', session('last_borrower_name')) }}"
                    class="@error('borrower_name') invalid @enderror"
                    placeholder="e.g. Juan Dela Cruz"
                    required
                >
                @error('borrower_name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="student_no">Student / Employee No.</label>
                <input
                    id="student_no"
                    type="text"
                    name="student_no"
                    value="{{ old('student_no') }}"
                    class="@error('student_no') invalid @enderror"
                    placeholder="e.g. 2024-00123"
                    required
                >
                @error('student_no') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="@error('email') invalid @enderror"
                    placeholder="e.g. student@ccs.edu.ph"
                    required
                >
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="date_needed">Date Needed</label>
                <input
                    id="date_needed"
                    type="date"
                    name="date_needed"
                    value="{{ old('date_needed') }}"
                    class="@error('date_needed') invalid @enderror"
                    required
                >
                @error('date_needed') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="return_date">Return Date</label>
                <input
                    id="return_date"
                    type="date"
                    name="return_date"
                    value="{{ old('return_date') }}"
                    class="@error('return_date') invalid @enderror"
                    required
                >
                @error('return_date') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="field">
            <label for="purpose">Purpose</label>
            <textarea
                id="purpose"
                name="purpose"
                rows="3"
                class="@error('purpose') invalid @enderror"
                placeholder="Describe the class, laboratory activity, or defense where the equipment will be used."
                required
            >{{ old('purpose') }}</textarea>
            @error('purpose') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="items-section">
            <div class="items-header">
                <h3>Requested Equipment Items</h3>
                <button type="button" id="add-item-btn" class="btn-secondary">+ Add another item</button>
            </div>

            @error('items') <div class="error" style="margin-bottom: 10px;">{{ $message }}</div> @enderror

            @php
                $oldItems = old('items', [['equipment_id' => '', 'quantity' => 1]]);
                if (!is_array($oldItems) || count($oldItems) === 0) {
                    $oldItems = [['equipment_id' => '', 'quantity' => 1]];
                }
            @endphp

            <div id="items-container">
                @foreach ($oldItems as $index => $oldItem)
                    <div class="item-row">
                        <div>
                            <label for="equipment_{{ $index }}">Equipment</label>
                            <select
                                id="equipment_{{ $index }}"
                                name="items[{{ $index }}][equipment_id]"
                                class="@error("items.$index.equipment_id") invalid @enderror"
                                required
                            >
                                <option value="">-- Select equipment --</option>
                                @foreach ($equipment as $eq)
                                    <option
                                        value="{{ $eq->id }}"
                                        @selected((string) ($oldItem['equipment_id'] ?? '') === (string) $eq->id)
                                    >
                                        {{ $eq->name }} ({{ $eq->category->name ?? 'General' }} — {{ $eq->quantity_on_hand }} available)
                                    </option>
                                @endforeach
                            </select>
                            @error("items.$index.equipment_id") <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label for="quantity_{{ $index }}">Quantity</label>
                            <input
                                id="quantity_{{ $index }}"
                                type="number"
                                min="1"
                                name="items[{{ $index }}][quantity]"
                                value="{{ $oldItem['quantity'] ?? 1 }}"
                                class="@error("items.$index.quantity") invalid @enderror"
                                required
                            >
                            @error("items.$index.quantity") <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <button type="button" class="btn-danger remove-item-btn">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit">Submit Borrow Request</button>
    </form>

    <template id="item-row-template">
        <div class="item-row">
            <div>
                <label>Equipment</label>
                <select name="items[__INDEX__][equipment_id]" required>
                    <option value="">-- Select equipment --</option>
                    @foreach ($equipment as $eq)
                        <option value="{{ $eq->id }}">
                            {{ $eq->name }} ({{ $eq->category->name ?? 'General' }} — {{ $eq->quantity_on_hand }} available)
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" min="1" name="items[__INDEX__][quantity]" value="1" required>
            </div>
            <div>
                <button type="button" class="btn-danger remove-item-btn">Remove</button>
            </div>
        </div>
    </template>

    <script>
        (function () {
            const container = document.getElementById('items-container');
            const template = document.getElementById('item-row-template');
            const addBtn = document.getElementById('add-item-btn');
            if (!container || !template || !addBtn) return;

            let nextIndex = container.querySelectorAll('.item-row').length;

            function syncRemoveButtons() {
                const buttons = container.querySelectorAll('.remove-item-btn');
                buttons.forEach((btn) => {
                    btn.disabled = buttons.length <= 1;
                });
            }

            addBtn.addEventListener('click', function () {
                const html = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
                const wrapper = document.createElement('div');
                wrapper.innerHTML = html.trim();
                container.appendChild(wrapper.firstElementChild);
                syncRemoveButtons();
            });

            container.addEventListener('click', function (event) {
                if (!event.target.classList.contains('remove-item-btn')) return;
                const rows = container.querySelectorAll('.item-row');
                if (rows.length <= 1) return;
                event.target.closest('.item-row').remove();
                syncRemoveButtons();
            });

            syncRemoveButtons();
        })();
    </script>
@endsection
