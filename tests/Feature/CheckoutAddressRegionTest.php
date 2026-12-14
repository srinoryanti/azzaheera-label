<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CheckoutAddressRegionTest extends TestCase
{
    protected function makeBuyer(): User
    {
        return User::create([
            'name' => 'Pembeli Wilayah',
            'email' => 'wilayah-'.uniqid().'@test.local',
            'mobile' => '0812'.random_int(1000000, 9999999),
            'password' => 'password',
            'utype' => 'USER',
        ]);
    }

    protected function makeAddress(User $user): Address
    {
        return Address::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'phone' => '081234567890',
            'address' => 'Jl. Test No. 1',
            'locality' => 'kota',
            'city' => 'kudus',
            'state' => 'jawa tengah',
            'zip' => '0000',
            'country' => 'Indonesia',
            'isdefault' => true,
        ]);
    }

    protected function regionPayload(int $addressId): array
    {
        return [
            'address_choice' => $addressId,
            'province_code' => '33',
            'province_name' => 'Jawa Tengah',
            'regency_code' => '33.19',
            'regency_name' => 'Kabupaten Kudus',
            'district_code' => '33.19.02',
            'district_name' => 'Kota Kudus',
            'village_code' => '33.19.02.2001',
            'village_name' => 'Kraton',
        ];
    }

    public function test_owner_saves_region_to_legacy_address()
    {
        DB::beginTransaction();
        try {
            $buyer = $this->makeBuyer();
            $address = $this->makeAddress($buyer);
            $this->assertNull($address->province_code);

            $this->actingAs($buyer);
            $this->postJson(route('cart.address.region'), $this->regionPayload($address->id))
                ->assertOk()
                ->assertJsonPath('success', true);

            $address->refresh();
            $this->assertSame('33', $address->province_code);
            $this->assertSame('33.19', $address->regency_code);
            $this->assertSame('33.19.02', $address->district_code);
            $this->assertSame('33.19.02.2001', $address->village_code);
            $this->assertSame('Kraton', $address->village_name);
            $this->assertSame('Jawa Tengah', $address->state);
            $this->assertSame('Kabupaten Kudus', $address->city);
            $this->assertSame('Kota Kudus, Kraton', $address->locality);
        } finally {
            DB::rollBack();
        }
    }

    public function test_cannot_save_region_to_other_users_address()
    {
        DB::beginTransaction();
        try {
            $owner = $this->makeBuyer();
            $intruder = $this->makeBuyer();
            $address = $this->makeAddress($owner);

            $this->actingAs($intruder);
            $this->postJson(route('cart.address.region'), $this->regionPayload($address->id))
                ->assertNotFound();

            $this->assertNull($address->refresh()->province_code);
        } finally {
            DB::rollBack();
        }
    }

    public function test_invalid_region_codes_are_rejected()
    {
        DB::beginTransaction();
        try {
            $buyer = $this->makeBuyer();
            $address = $this->makeAddress($buyer);

            $payload = $this->regionPayload($address->id);
            $payload['village_code'] = 'bukan-kode';

            $this->actingAs($buyer);
            $this->postJson(route('cart.address.region'), $payload)->assertUnprocessable();

            $this->assertNull($address->refresh()->province_code);
        } finally {
            DB::rollBack();
        }
    }

    public function test_guest_is_redirected_to_login()
    {
        $buyer = User::where('utype', 'USER')->first();
        $addressId = $buyer ? (Address::where('user_id', $buyer->id)->value('id') ?? 1) : 1;

        $this->post(route('cart.address.region'), $this->regionPayload($addressId))
            ->assertRedirect(route('login'));
    }
}
