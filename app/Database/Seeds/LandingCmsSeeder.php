<?php

namespace App\Database\Seeds;

use App\Libraries\LandingCmsService;
use CodeIgniter\Database\Seeder;

class LandingCmsSeeder extends Seeder
{
    public function run(): void
    {
        (new LandingCmsService())->ensureSeeded();
    }
}
