<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SitLog::query()->updateOrCreate(
            ['week_label' => 'Week 1'],
            [
                'week_label' => 'Week 1',
                'week_of' => '2026-12-02',
                'total_minutes' => 3,
                'sits' => 3,
                'hindrance' => 'desire',
                'retreat_week' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SitLog::query()->updateOrCreate(
            ['week_label' => 'Week 2'],
            [
                'week_label' => 'Week 2',
                'week_of' => '2026-12-03',
                'total_minutes' => 7,
                'sits' => 7,
                'hindrance' => 'aversion',
                'retreat_week' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SitLog::query()->updateOrCreate(
            ['week_label' => 'Week 3'],
            [
                'week_label' => 'Week 3',
                'week_of' => '2026-12-04',
                'total_minutes' => 11,
                'sits' => 11,
                'hindrance' => 'sloth',
                'retreat_week' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Sitprogress Center',
                'reach' => 'desk1@meditation-progress.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Sitprogress Center',
                'reach' => 'desk2@meditation-progress.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Sitprogress Center',
                'reach' => 'desk3@meditation-progress.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
