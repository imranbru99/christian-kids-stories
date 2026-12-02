<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ChildStory::query()->updateOrCreate(
            ['story_title' => 'Story 1'],
            [
                'story_title' => 'Story 1',
                'told_on' => '2026-12-02',
                'moral_line' => 'Moral 1',
                'age_band' => '3to5',
                'told' => true,
                'teller' => 'Teller 1',
                'script' => 'Notes for script on record 1.'
            ]
        );
        \App\Models\ChildStory::query()->updateOrCreate(
            ['story_title' => 'Story 2'],
            [
                'story_title' => 'Story 2',
                'told_on' => '2026-12-03',
                'moral_line' => 'Moral 2',
                'age_band' => '6to8',
                'told' => false,
                'teller' => 'Teller 2',
                'script' => 'Notes for script on record 2.'
            ]
        );
        \App\Models\ChildStory::query()->updateOrCreate(
            ['story_title' => 'Story 3'],
            [
                'story_title' => 'Story 3',
                'told_on' => '2026-12-04',
                'moral_line' => 'Moral 3',
                'age_band' => '9to12',
                'told' => true,
                'teller' => 'Teller 3',
                'script' => 'Notes for script on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Storyseed Ministry',
                'reach' => 'desk1@christian-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Storyseed Ministry',
                'reach' => 'desk2@christian-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Storyseed Ministry',
                'reach' => 'desk3@christian-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
