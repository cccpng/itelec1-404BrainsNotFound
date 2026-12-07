@if ($errors->any())
    <div class="alert-error">
        <strong>Please fix the errors below:</strong>
        <ul style="margin: 6px 0 0 18px; padding: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="field">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" class="@error('category_id') invalid @enderror" required>
        <option value="">— Select category —</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $equipment->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $equipment->name) }}"
           class="@error('name') invalid @enderror" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"
              class="@error('description') invalid @enderror">{{ old('description', $equipment->description) }}</textarea>
    @error('description') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="quantity_on_hand">Quantity on hand</label>
    <input id="quantity_on_hand" type="number" min="0" name="quantity_on_hand"
           value="{{ old('quantity_on_hand', $equipment->quantity_on_hand ?? 0) }}"
           class="@error('quantity_on_hand') invalid @enderror" required>
    @error('quantity_on_hand') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="actions">
    <button type="submit" class="btn" style="width:auto">{{ $submitLabel }}</button>
    <a href="{{ route('admin.equipment.index') }}" class="btn btn-secondary">Cancel</a>
</div>
