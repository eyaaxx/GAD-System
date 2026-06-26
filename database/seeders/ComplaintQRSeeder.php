<?php

namespace Database\Seeders;

use App\Models\QrCode;
use Illuminate\Database\Seeder;

class ComplaintQRSeeder extends Seeder
{
      public function run(): void
      {
            $appUrl = config('app.url');

            QrCode::insert([
                  [
                        'qr_id' => '7198c7e7-23d9-40a5-84bc-7af8df3c9aa4',
                        'qr_text' => $appUrl . '/engage-with-us/create/complaint',
                        'qr_code_image' => 'qr_codes/qr_default_code.png',
                        'qr_code_full_image' => 'qr_codes/qr_default_full.png',
                        'qr_cover_image' => 'qr_codes/qr_default_cover.png',
                        'qr_size' => 200,
                        'pos_x' => 122,
                        'pos_y' => 302,
                        'built_in' => true,
                  ],
            ]);
      }
}
