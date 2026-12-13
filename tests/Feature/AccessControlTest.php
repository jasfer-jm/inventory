<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function makeUser(string $role = 'user'): User
    {
        $user = User::factory()->create();
        $user->role = $role;
        $user->save();

        return $user;
    }

    private function makeItem(User $owner): Item
    {
        return $owner->items()->create([
            'name' => 'Laptop',
            'category' => 'Electronics',
            'quantity' => 1,
            'status' => 'available',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/items')->assertRedirect('/login');
    }

    public function test_user_cannot_access_another_users_item_idor(): void
    {
        $item = $this->makeItem($this->makeUser());
        $attacker = $this->makeUser();

        $this->actingAs($attacker)->get(route('items.show', $item))->assertForbidden();
        $this->actingAs($attacker)->get(route('items.edit', $item))->assertForbidden();
        $this->actingAs($attacker)->get(route('items.attachment', $item))->assertForbidden();
        $this->actingAs($attacker)->put(route('items.update', $item), [
            'name' => 'Hacked', 'category' => 'X', 'quantity' => 1, 'status' => 'available',
        ])->assertForbidden();
        $this->actingAs($attacker)->delete(route('items.destroy', $item))->assertForbidden();

        $this->assertDatabaseHas('items', ['id' => $item->id, 'name' => 'Laptop']);
    }

    public function test_admin_can_view_any_item(): void
    {
        $item = $this->makeItem($this->makeUser());

        $this->actingAs($this->makeUser('admin'))->get(route('items.show', $item))->assertOk();
    }

    public function test_standard_user_cannot_open_admin_area(): void
    {
        $this->actingAs($this->makeUser())->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_admin_area(): void
    {
        $this->actingAs($this->makeUser('admin'))->get('/admin')->assertOk();
    }
}
