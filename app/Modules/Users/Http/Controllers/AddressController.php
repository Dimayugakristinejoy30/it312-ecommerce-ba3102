<?php

namespace App\Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Users\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        return view('users::account.addresses.index', compact('addresses'));
    }

    public function create(): View
    {
        return view('users::account.addresses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $this->validateAddress($request);

        DB::transaction(function () use ($user, $validated) {
            $shouldBeDefault = ! empty($validated['is_default'])
                || $user->addresses()->count() === 0;

            if ($shouldBeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                ...$validated,
                'is_default' => $shouldBeDefault,
            ]);
        });

        return redirect()->route('addresses.index')->with('status', 'Address added.');
    }

    public function edit(Request $request, Address $address): View
    {
        $this->authorizeAddress($request, $address);

        return view('users::account.addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);
        $validated = $this->validateAddress($request);
        $user = $request->user();

        DB::transaction(function () use ($user, $address, $validated) {
            $wantsDefault = ! empty($validated['is_default']);

            if ($wantsDefault) {
                $user->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update([
                ...$validated,
                'is_default' => $address->is_default || $wantsDefault,
            ]);
        });

        return redirect()->route('addresses.index')->with('status', 'Address updated.');
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);

        if ($address->is_default) {
            return back()->withErrors([
                'address' => 'Cannot delete your default address. Set another address as default first.',
            ]);
        }

        $address->delete();

        return redirect()->route('addresses.index')->with('status', 'Address deleted.');
    }

    public function setDefault(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);
        $user = $request->user();

        DB::transaction(function () use ($user, $address) {
            $user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return redirect()->route('addresses.index')->with('status', 'Default address updated.');
    }

    private function authorizeAddress(Request $request, Address $address): void
    {
        abort_if($address->user_id !== $request->user()->id, 403);
    }

    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'recipient' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'street' => ['required', 'string', 'max:255'],
            'barangay' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'is_default' => ['sometimes', 'boolean'],
        ]);
    }
}
