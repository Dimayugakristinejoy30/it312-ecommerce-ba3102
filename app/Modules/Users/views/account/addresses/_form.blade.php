@csrf
<div class="space-y-1">
    <label for="recipient" class="block text-sm font-medium">Recipient Name</label>
    <input id="recipient" type="text" name="recipient" value="{{ old('recipient', $address->recipient ?? '') }}" required autocomplete="name" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('recipient') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div class="space-y-1">
    <label for="phone" class="block text-sm font-medium">Phone</label>
    <input id="phone" type="tel" name="phone" value="{{ old('phone', $address->phone ?? '') }}" required autocomplete="tel" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('phone') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div class="space-y-1">
    <label for="street" class="block text-sm font-medium">Street Address</label>
    <input id="street" type="text" name="street" value="{{ old('street', $address->street ?? '') }}" required autocomplete="street-address" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('street') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div class="space-y-1">
    <label for="barangay" class="block text-sm font-medium">Barangay</label>
    <input id="barangay" type="text" name="barangay" value="{{ old('barangay', $address->barangay ?? '') }}" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('barangay') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div class="space-y-1">
    <label for="city" class="block text-sm font-medium">City</label>
    <input id="city" type="text" name="city" value="{{ old('city', $address->city ?? '') }}" required autocomplete="address-level2" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('city') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div class="space-y-1">
    <label for="province" class="block text-sm font-medium">Province</label>
    <input id="province" type="text" name="province" value="{{ old('province', $address->province ?? '') }}" required autocomplete="address-level1" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('province') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div class="space-y-1">
    <label for="region" class="block text-sm font-medium">Region</label>
    <input id="region" type="text" name="region" value="{{ old('region', $address->region ?? '') }}" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('region') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div class="space-y-1">
    <label for="postal_code" class="block text-sm font-medium">Postal Code</label>
    <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code ?? '') }}" autocomplete="postal-code" class="w-full rounded border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    @error('postal_code') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</div>
<div>
    <label class="inline-flex items-center gap-2 text-sm font-medium">
        <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default ?? false)) class="rounded border-gray-300 text-gray-900 focus:ring-gray-500">
        Set as default address
    </label>
</div>
