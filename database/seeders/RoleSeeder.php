<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
      public function run(): void
      {
            Role::insert([
                  [
                        'role_id' => 'a41cee08-4468-470a-92a4-bed9cb95b311',
                        'role_name' => 'Admin',
                  ],
                  [
                        'role_id' => 'bab7152a-ad86-4f0e-84d4-ea50a3ba5118',
                        'role_name' => 'Student',
                  ],
            ]);
      }
}
