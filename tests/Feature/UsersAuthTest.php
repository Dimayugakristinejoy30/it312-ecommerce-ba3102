<?php

namespace Tests\Feature;

use App\Contracts\UserServiceInterface;
use App\Models\User;
use App\Modules\Users\Models\Address;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsersAuthTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_customer_can_register_log_in_and_log_out(): void
    {
        $this->post(route('register'), [
            'name' => 'New Customer',
            'email' => 'new.customer@test.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('catalog.index'));

        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('catalog.index'));
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'new.customer@test.test',
            'password' => 'password123',
        ])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_customer_can_update_profile_and_password(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();

        $this->actingAs($customer)
            ->put(route('account.update'), [
                'name' => 'Updated Customer',
                'email' => 'customer.updated@test.test',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Updated Customer',
            'email' => 'customer.updated@test.test',
        ]);

        $this->actingAs($customer)
            ->put(route('account.password'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('newpassword123', $customer->fresh()->password));
    }

    public function test_address_crud_sets_default_and_rejects_another_users_address(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();

        $this->actingAs($customer)
            ->post(route('addresses.store'), $this->addressData())
            ->assertRedirect(route('addresses.index'));

        $address = Address::where('user_id', $customer->id)->firstOrFail();
        $this->assertTrue($address->is_default);

        $this->actingAs($admin)
            ->patch(route('addresses.default', $address))
            ->assertForbidden();

        $this->actingAs($customer)
            ->put(route('addresses.update', $address), [
                ...$this->addressData(),
                'recipient' => 'Updated Recipient',
            ])
            ->assertRedirect(route('addresses.index'));

        $this->assertDatabaseHas('addresses', [
            'id' => $address->id,
            'recipient' => 'Updated Recipient',
        ]);

        $secondAddress = $customer->addresses()->create([
            ...$this->addressData(),
            'recipient' => 'Second Address',
            'is_default' => false,
        ]);

        $this->actingAs($customer)
            ->patch(route('addresses.default', $secondAddress))
            ->assertRedirect(route('addresses.index'));

        $this->actingAs($customer)
            ->delete(route('addresses.destroy', $address))
            ->assertRedirect();

        $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
    }

    public function test_default_address_falls_back_to_most_recent_address(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $older = $customer->addresses()->create([
            ...$this->addressData(),
            'recipient' => 'Older',
            'is_default' => false,
        ]);
        $newer = $customer->addresses()->create([
            ...$this->addressData(),
            'recipient' => 'Newer',
            'is_default' => false,
        ]);

        $service = app(UserServiceInterface::class);

        $this->assertSame($newer->id, $service->getDefaultAddress($customer->id)->id);
        $this->assertNotSame($older->id, $service->getDefaultAddress($customer->id)->id);
    }

    public function test_password_reset_updates_the_password_and_consumes_the_token(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $token = 'reset-token-test';

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $customer->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $customer->email,
            'password' => 'resetpassword123',
            'password_confirmation' => 'resetpassword123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('resetpassword123', $customer->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $customer->email]);
    }

    private function addressData(): array
    {
        return [
            'recipient' => 'Test Recipient',
            'phone' => '09171234567',
            'street' => '123 Test Street',
            'barangay' => 'Poblacion',
            'city' => 'Taguig',
            'province' => 'Metro Manila',
            'region' => 'NCR',
            'postal_code' => '1630',
            'is_default' => true,
        ];
    }
}
