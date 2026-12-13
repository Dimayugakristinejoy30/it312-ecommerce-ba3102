@csrf
<div>
    <label for="recipient">Recipient Name</label>
    <input id="recipient" type="text" name="recipient" value="{{ old('recipient', $address->recipient ?? '') }}" required>
    @error('recipient') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label for="phone">Phone</label>
    <input id="phone" type="text" name="phone" value="{{ old('phone', $address->phone ?? '') }}" required>
    @error('phone') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label for="street">Street Address</label>
    <input id="street" type="text" name="street" value="{{ old('street', $address->street ?? '') }}" required>
    @error('street') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label for="barangay">Barangay</label>
    <input id="barangay" type="text" name="barangay" value="{{ old('barangay', $address->barangay ?? '') }}">
    @error('barangay') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label for="city">City</label>
    <input id="city" type="text" name="city" value="{{ old('city', $address->city ?? '') }}" required>
    @error('city') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label for="province">Province</label>
    <input id="province" type="text" name="province" value="{{ old('province', $address->province ?? '') }}" required>
    @error('province') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label for="region">Region</label>
    <input id="region" type="text" name="region" value="{{ old('region', $address->region ?? '') }}">
    @error('region') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label for="postal_code">Postal Code</label>
    <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code ?? '') }}" required>
    @error('postal_code') <span>{{ $message }}</span> @enderror
</div>
<div>
    <label>
        <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default ?? false))>
        Set as default address
    </label>
</div>
