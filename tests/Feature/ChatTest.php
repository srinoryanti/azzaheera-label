<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ChatTest extends TestCase
{
    protected function makeBuyer(string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '-', $name)).'-'.uniqid().'@chat.test',
            'mobile' => '0812'.random_int(1000000, 9999999),
            'password' => 'password',
            'utype' => 'USER',
        ]);
    }

    public function test_buyer_starts_chat_from_product_and_sends_message()
    {
        DB::beginTransaction();
        try {
            $buyer = $this->makeBuyer('Pembeli Satu');
            $product = Product::firstOrFail();

            $this->actingAs($buyer);

            // 1. Mulai chat dari halaman produk (tombol "Chat dengan Penjual")
            $this->post(route('user.chat.start'), [
                'product_id' => $product->id,
                'body' => 'Halo, apakah masih ready?',
            ])->assertRedirect();

            $conversation = Conversation::where('user_id', $buyer->id)->firstOrFail();
            $this->assertEquals($product->id, $conversation->product_id);
            $this->assertDatabaseHas('messages', [
                'conversation_id' => $conversation->id,
                'user_id' => $buyer->id,
                'body' => 'Halo, apakah masih ready?',
            ]);

            // 2. Ruang chat menampilkan pesan
            $this->get(route('user.chat.show', $conversation))
                ->assertOk()
                ->assertSee('Halo, apakah masih ready?');

            // 3. Kirim pesan via AJAX
            $this->postJson(route('user.chat.store', $conversation), ['body' => 'Pesan kedua'])
                ->assertOk()
                ->assertJsonPath('success', true);

            $this->assertDatabaseHas('messages', [
                'conversation_id' => $conversation->id,
                'user_id' => $buyer->id,
                'body' => 'Pesan kedua',
            ]);

            // 4. Daftar percakapan menampilkan preview pesan terakhir
            $this->get(route('user.chat.index'))
                ->assertOk()
                ->assertSee('Pesan kedua');
        } finally {
            DB::rollBack();
        }
    }

    public function test_conversation_is_private_between_buyers()
    {
        DB::beginTransaction();
        try {
            $buyerA = $this->makeBuyer('Pembeli A');
            $buyerB = $this->makeBuyer('Pembeli B');
            $conversation = Conversation::create([
                'user_id' => $buyerA->id,
                'subject' => 'Privat',
            ]);

            $this->actingAs($buyerB);
            $this->get(route('user.chat.show', $conversation))->assertForbidden();
            $this->postJson(route('user.chat.store', $conversation), ['body' => 'nyasar'])->assertForbidden();
            $this->post(route('user.chat.read', $conversation))->assertForbidden();
        } finally {
            DB::rollBack();
        }
    }

    public function test_guest_is_redirected_to_login()
    {
        $this->get(route('user.chat.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_open_inbox_and_reply()
    {
        DB::beginTransaction();
        try {
            $admin = User::where('utype', 'ADMIN')->firstOrFail();
            $buyer = $this->makeBuyer('Pembeli Admin Chat');
            $conversation = Conversation::create([
                'user_id' => $buyer->id,
                'subject' => 'Tes Admin',
            ]);
            $conversation->messages()->create([
                'user_id' => $buyer->id,
                'body' => 'Permintaan buyer',
            ]);

            $this->actingAs($admin);

            // 1. Inbox admin menampilkan percakapan
            $this->get(route('admin.chats'))
                ->assertOk()
                ->assertSee('Permintaan buyer');

            // 2. Balasan admin tersimpan
            $this->postJson(route('admin.chats.store', $conversation), ['body' => 'Balasan penjual'])
                ->assertOk()
                ->assertJsonPath('success', true);

            $this->assertDatabaseHas('messages', [
                'conversation_id' => $conversation->id,
                'user_id' => $admin->id,
                'body' => 'Balasan penjual',
            ]);

            // 3. Tandai sudah dibaca + buka room
            $this->post(route('admin.chats.read', $conversation))->assertOk();

            $this->get(route('admin.chats.show', $conversation))
                ->assertOk()
                ->assertSee('Balasan penjual');
        } finally {
            DB::rollBack();
        }
    }

    public function test_non_admin_cannot_access_chat_inbox()
    {
        DB::beginTransaction();
        try {
            $buyer = $this->makeBuyer('Pembeli Bukan Admin');
            $this->actingAs($buyer);
            $this->get(route('admin.chats'))->assertForbidden();
        } finally {
            DB::rollBack();
        }
    }

    public function test_broadcast_channel_authorization()
    {
        DB::beginTransaction();
        try {
            $buyer = $this->makeBuyer('Pembeli Channel');
            $other = $this->makeBuyer('Pembeli Channel Dua');
            $conversation = Conversation::create([
                'user_id' => $buyer->id,
                'subject' => 'Channel',
            ]);

            $payload = [
                'channel_name' => 'private-conversation.'.$conversation->id,
                'socket_id' => '123.456',
            ];

            // Peserta diizinkan
            $this->actingAs($buyer);
            $this->post('/broadcasting/auth', $payload)->assertOk();

            // Bukan peserta ditolak
            $this->actingAs($other);
            $this->post('/broadcasting/auth', $payload)->assertForbidden();
        } finally {
            DB::rollBack();
        }
    }

    public function test_list_refresh_endpoints_return_updated_rows()
    {
        DB::beginTransaction();
        try {
            $admin = User::where('utype', 'ADMIN')->firstOrFail();
            $buyer = $this->makeBuyer('Pembeli Refresh');
            $conversation = Conversation::create([
                'user_id' => $buyer->id,
                'subject' => 'Refresh',
            ]);
            $conversation->messages()->create([
                'user_id' => $admin->id,
                'body' => 'Pesan untuk refresh',
            ]);

            $this->actingAs($buyer);
            $this->getJson(route('user.chat.refresh'))
                ->assertOk()
                ->assertJsonStructure(['rows', 'unread'])
                ->assertJsonPath('unread', 1)
                ->assertJsonPath('rows', fn ($rows) => str_contains($rows, 'Pesan untuk refresh'));

            $this->actingAs($admin);
            $this->getJson(route('admin.chats.refresh'))
                ->assertOk()
                ->assertJsonStructure(['rows', 'unread'])
                ->assertJsonPath('rows', fn ($rows) => str_contains($rows, 'Pesan untuk refresh'));

            $this->actingAs($buyer);
            $this->get(route('admin.chats.refresh'))->assertForbidden();
        } finally {
            DB::rollBack();
        }
    }

    public function test_inbox_and_user_list_channel_authorization()
    {
        DB::beginTransaction();
        try {
            $admin = User::where('utype', 'ADMIN')->firstOrFail();
            $buyer = $this->makeBuyer('Pembeli List Channel');
            $other = $this->makeBuyer('Pembeli List Dua');

            // Admin boleh subscribe inbox, pembeli tidak
            $this->actingAs($admin);
            $this->post('/broadcasting/auth', [
                'channel_name' => 'private-admin-chats',
                'socket_id' => '123.456',
            ])->assertOk();

            $this->actingAs($buyer);
            $this->post('/broadcasting/auth', [
                'channel_name' => 'private-admin-chats',
                'socket_id' => '123.456',
            ])->assertForbidden();

            // Pembeli hanya boleh subscribe daftar pesannya sendiri
            $this->actingAs($buyer);
            $this->post('/broadcasting/auth', [
                'channel_name' => 'private-user-chats.'.$buyer->id,
                'socket_id' => '123.456',
            ])->assertOk();

            $this->actingAs($other);
            $this->post('/broadcasting/auth', [
                'channel_name' => 'private-user-chats.'.$buyer->id,
                'socket_id' => '123.456',
            ])->assertForbidden();
        } finally {
            DB::rollBack();
        }
    }
}
