<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OttPlatform;
use App\Models\User;

class OttPlatformSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing users
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->info('No users found. Please create users first.');
            return;
        }

        foreach ($users as $user) {

            OttPlatform::create([
                'user_id'          => $user->id,
                'platform_name'    => $user->name . ' OTT',
                'subdomain'        => strtolower(str_replace(' ', '', $user->name)) . '.yourott.com',
                'custom_domain'    => null,
                'web_enabled'      => true,
                'android_enabled'  => true,
                'ios_enabled'      => false,
                'smart_tv_enabled' => false,
                'default_language' => 'English',
                'content_category' => 'Movies',
            ]);

        }

        // Extra sample platform
        OttPlatform::create([
            'user_id'          => 1,
            'platform_name'    => 'Devotional World',
            'subdomain'        => 'devotional.yourott.com',
            'custom_domain'    => 'devotionalworld.com',
            'web_enabled'      => true,
            'android_enabled'  => true,
            'ios_enabled'      => true,
            'smart_tv_enabled' => true,
            'default_language' => 'Hindi',
            'content_category' => 'Devotional',
        ]);

        $this->command->info('OTT Platforms Seeded Successfully 🚀');
    }
}

