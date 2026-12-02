<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\NitnemMark::query()->updateOrCreate(
            ['bani_label' => 'Bani 1'],
            [
                'bani_label' => 'Bani 1',
                'kept_on' => '2026-12-02',
                'bani_name' => 'japji',
                'finished' => true,
                'place_name' => 'Place 1',
                'minutes' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\NitnemMark::query()->updateOrCreate(
            ['bani_label' => 'Bani 2'],
            [
                'bani_label' => 'Bani 2',
                'kept_on' => '2026-12-03',
                'bani_name' => 'jaap',
                'finished' => false,
                'place_name' => 'Place 2',
                'minutes' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\NitnemMark::query()->updateOrCreate(
            ['bani_label' => 'Bani 3'],
            [
                'bani_label' => 'Bani 3',
                'kept_on' => '2026-12-04',
                'bani_name' => 'tav prasad',
                'finished' => true,
                'place_name' => 'Place 3',
                'minutes' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Nitnembell Gurdwara',
                'reach' => 'desk1@sikh-prayer-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Nitnembell Gurdwara',
                'reach' => 'desk2@sikh-prayer-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Nitnembell Gurdwara',
                'reach' => 'desk3@sikh-prayer-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
