<div class="mb-3">
    <label class="form-label">Company Name</label>
    <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $installer->company_name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">City</label>
    <select name="city_id" class="form-select" required>
        <option value="" disabled {{ old('city_id', $installer->city_id ?? '') ? '' : 'selected' }}>Select City</option>
        @foreach($cities as $city)
            <option value="{{ $city->id }}" {{ old('city_id', $installer->city_id ?? '') == $city->id ? 'selected' : '' }}>{{ $city->city_name }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $installer->phone ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" value="{{ old('address', $installer->address ?? '') }}" required>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Rating (0-5)</label>
        <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="{{ old('rating', $installer->rating ?? 4.0) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Starting Price (₹)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $installer->price ?? '') }}" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $installer->description ?? '') }}</textarea>
</div>
