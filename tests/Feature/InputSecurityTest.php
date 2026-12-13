<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class InputSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function makeUser(): User
    {
        return User::factory()->create();
    }

    private function validData(array $override = []): array
    {
        return array_merge([
            'name' => 'Monitor',
            'category' => 'Electronics',
            'quantity' => 2,
            'status' => 'available',
        ], $override);
    }

    public function test_search_with_sql_injection_payload_is_harmless(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $owner->items()->create($this->validData(['name' => 'MineItem']));
        $other->items()->create($this->validData(['name' => 'SecretItem']));

        $this->actingAs($owner)
            ->get(route('items.index', ['q' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('SecretItem')
            ->assertDontSee('MineItem');
    }

    public function test_user_only_sees_own_items_in_list(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $owner->items()->create($this->validData(['name' => 'MineItem']));
        $other->items()->create($this->validData(['name' => 'SecretItem']));

        $this->actingAs($owner)->get(route('items.index'))
            ->assertSee('MineItem')
            ->assertDontSee('SecretItem');
    }

    public function test_stored_xss_payload_is_escaped_on_output(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->post(route('items.store'), $this->validData([
            'name' => '<script>alert(1)</script>',
        ]))->assertRedirect();

        $this->actingAs($user)->get(route('items.index'))
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_php_file_upload_is_rejected(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->post(route('items.store'), $this->validData([
            'attachment' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
        ]))->assertSessionHasErrors('attachment');

        $this->assertDatabaseCount('items', 0);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->actingAs($this->makeUser())
            ->post(route('items.store'), $this->validData(['status' => 'hacked']))
            ->assertSessionHasErrors('status');
    }
}
