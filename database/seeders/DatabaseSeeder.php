<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            OrganisationSeeder::class,
            UserSeeder::class,
            SiteSettingSeeder::class,
            WebsiteContentSeeder::class,
            OperationsSeeder::class,
            EnterpriseSeeder::class,
            HomeSectionSeeder::class,
            PageBuilderSeeder::class,
        ]);
    }
}
