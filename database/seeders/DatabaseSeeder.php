<?php

namespace Database\Seeders;

use App\Models\Capsule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo Keeper',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // A small "community" author so the public wall feels alive even before demo logs in.
        $community = User::updateOrCreate(
            ['email' => 'community@example.com'],
            [
                'name' => 'A Future Friend',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $capsules = [
            [
                'user_id' => $demo->id,
                'title' => 'A Note to My Future Self (2-Minute Test)',
                'recipient_name' => 'Future Me',
                'recipient_email' => 'demo@example.com',
                'message_body' => "Hey future me — if you're reading this, the seal worked.\n\nI hope you kept the promises we made: to build things that matter, to be kinder than necessary, and to keep curiosity alive.\n\nTake a breath. Look how far you've come.",
                'image_path' => null,
                'mood_tag' => 'Hopeful',
                'unlock_at' => now()->addMinutes(2),
                'is_public' => false,
                'share_code' => 'demo-sealed-2min',
            ],
            [
                'user_id' => $demo->id,
                'title' => 'Goals for 2028',
                'recipient_name' => 'The 2028 Version of Me',
                'recipient_email' => null,
                'message_body' => "Dear 2028 Me,\n\nBy now I hope you have:\n• Shipped something you're proud of\n• Traveled somewhere that changed you\n• Learned a skill that scared you at first\n\nRemember: small consistent steps beat grand intentions. Keep going.",
                'image_path' => null,
                'mood_tag' => 'Goal',
                'unlock_at' => now()->setYear(2028)->startOfYear()->addHours(9),
                'is_public' => false,
                'share_code' => 'demo-goals-2028',
            ],
            [
                'user_id' => $demo->id,
                'title' => 'The Day I Started This Journey',
                'recipient_name' => 'My Future Self',
                'recipient_email' => 'demo@example.com',
                'message_body' => "Today I decided to stop waiting for the 'perfect moment' and just begin.\n\nThis capsule is proof that I showed up. Whatever you're facing now, remember this version of you believed in you enough to write this down.\n\nProud of you. Always.",
                'image_path' => null,
                'mood_tag' => 'Grateful',
                'unlock_at' => now()->subDays(30),
                'is_public' => true,
                'share_code' => 'demo-unlocked-journey',
            ],
            [
                'user_id' => $demo->id,
                'title' => 'Advice I Wish I Heard Sooner',
                'recipient_name' => 'Anyone Who Needs This',
                'recipient_email' => null,
                'message_body' => "A few things I learned the hard way:\n\n1. Rest is not a reward — it's part of the work.\n2. The people who matter will make room for you.\n3. You don't have to have it all figured out to take the next step.\n\nIf this found you at the right time, pass the kindness on.",
                'image_path' => null,
                'mood_tag' => 'Advice',
                'unlock_at' => now()->subDays(7),
                'is_public' => true,
                'share_code' => 'demo-unlocked-advice',
            ],
            [
                'user_id' => $community->id,
                'title' => 'To Whoever Finds This',
                'recipient_name' => 'A Stranger from the Past',
                'recipient_email' => null,
                'message_body' => "Hello from a Tuesday that felt ordinary.\n\nI hope the world you're reading this in is a little gentler. I hope you laughed today. I hope you're being kind to yourself.\n\n— someone who cared, in advance.",
                'image_path' => null,
                'mood_tag' => 'Hopeful',
                'unlock_at' => now()->subDays(3),
                'is_public' => true,
                'share_code' => 'public-hello-future',
            ],
        ];

        foreach ($capsules as $data) {
            Capsule::updateOrCreate(
                ['share_code' => $data['share_code']],
                $data
            );
        }
    }
}