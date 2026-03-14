<?php

namespace Database\Seeders\Installer;

use Illuminate\Database\Seeder;
use Database\Seeders\Installer\Attribute\DatabaseSeeder as AttributeSeeder;
use Database\Seeders\Installer\Category\DatabaseSeeder as CategorySeeder;
use Database\Seeders\Installer\CMS\DatabaseSeeder as CMSSeeder;
use Database\Seeders\Installer\Core\DatabaseSeeder as CoreSeeder;
use Database\Seeders\Installer\Customer\DatabaseSeeder as CustomerSeeder;
use Database\Seeders\Installer\Inventory\DatabaseSeeder as InventorySeeder;
use Database\Seeders\Installer\Shop\ThemeCustomizationTableSeeder as ShopSeeder;
use Database\Seeders\Installer\SocialLogin\DatabaseSeeder as SocialLoginSeeder;
use Database\Seeders\Installer\User\DatabaseSeeder as UserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @param  array  $parameters
     * @return void
     */
    public function run($parameters = [])
    {
        $this->call(AttributeSeeder::class, false, ['parameters' => $parameters]);
        $this->call(CategorySeeder::class, false, ['parameters' => $parameters]);
        $this->call(CoreSeeder::class, false, ['parameters' => $parameters]);
        $this->call(CustomerSeeder::class, false, ['parameters' => $parameters]);
        $this->call(CMSSeeder::class, false, ['parameters' => $parameters]);
        $this->call(InventorySeeder::class, false, ['parameters' => $parameters]);
        $this->call(SocialLoginSeeder::class, false, ['parameters' => $parameters]);
        $this->call(ShopSeeder::class, false, ['parameters' => $parameters]);
        $this->call(UserSeeder::class, false, ['parameters' => $parameters]);
    }
}
