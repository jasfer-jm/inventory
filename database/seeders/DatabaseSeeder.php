<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Test accounts (for peers / teacher):
     *   admin@inventory.test  / Admin@12345678  (admin)
     *   user1@inventory.test  / User1@12345678  (standard user)
     *   user2@inventory.test  / User2@12345678  (standard user)
     */
    public function run(): void
    {
        $admin = $this->account('Admin Inventory', 'admin@inventory.test', 'Admin@12345678', 'admin');
        $user1 = $this->account('Test User One', 'user1@inventory.test', 'User1@12345678', 'user');
        $user2 = $this->account('Test User Two', 'user2@inventory.test', 'User2@12345678', 'user');

        $this->items($admin, [
            ['Spare Router', 'Networking', 3, 'Server Room', 'available', 'Admin-owned spare equipment.'],
        ]);

        $this->items($user1, [
            ['Laptop Dell 5420', 'Electronics', 1, 'Room 101', 'in_use', 'Assigned to User One.'],
            ['HDMI Cable', 'Accessories', 10, 'Cabinet A', 'available', 'Spare cables.'],
        ]);

        $this->items($user2, [
            ['Projector Epson', 'Electronics', 1, 'Room 202', 'borrowed', 'Belongs to User Two (IDOR test target).'],
            ['Whiteboard Markers', 'Supplies', 24, 'Cabinet B', 'available', 'Box of markers.'],
        ]);
    }

    private function account(string $name, string $email, string $password, string $role): User
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;          // hashed automatically by the cast
        $user->role = $role;                  // set directly (not mass-assignable)
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    private function items(User $user, array $rows): void
    {
        if ($user->items()->exists()) {
            return;
        }

        foreach ($rows as [$name, $category, $qty, $location, $status, $desc]) {
            $user->items()->create([
                'name' => $name,
                'category' => $category,
                'quantity' => $qty,
                'location' => $location,
                'status' => $status,
                'description' => $desc,
            ]);
        }
    }
}
