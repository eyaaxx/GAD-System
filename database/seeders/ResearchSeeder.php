<?php

namespace Database\Seeders;

use App\Models\Research;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class ResearchSeeder extends Seeder
{
      public function run(): void
      {
            Research::insert([
                  [
                        'r_id' => Str::uuid(),
                        'description' => ' This photo shows the official banner of the ECONNECTS Project Launching. It highlights the programâ€™s goal of bringing technical skills, resilience, and opportunities to Barangay Lulusan in partnership with Bicol University Polangui.',
                        'cover_image' => 'research/extension-1.jpg',
                        'layout' => 'Left',
                        'created_at' => now(),
                        'updated_at' => now(),
                  ],
                  [
                        'r_id' => Str::uuid(),
                        'description' => 'The photo captures a resource speaker discussing the objectives of the ECONNECTS Project to participants. It shows the active engagement of the community as they learn about electronics and computer-related skills.',
                        'cover_image' => 'research/extension-2.jpg',
                        'layout' => 'Right',
                        'created_at' => now(),
                        'updated_at' => now(),
                  ],
                  [
                        'r_id' => Str::uuid(),
                        'description' => 'This group photo features the faculty, students, and community members who joined the ECONNECTS Project Launching. It reflects the spirit of collaboration and unity in working together for community development and empowerment.',
                        'cover_image' => 'research/extension-3.jpg',
                        'layout' => 'Left',
                        'created_at' => now(),
                        'updated_at' => now(),
                  ],
            ]);
      }
}
