<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EducationMarketingRecord;
use App\Models\EducationMarketingParty;
use App\Models\EducationMarketingCash;
use App\Models\EducationMarketingCrew;
use App\Models\EducationMarketingSupply;
use App\Models\EducationMarketingDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Orchardroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000391',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@education-marketing.test'],
            [
                'name' => 'Elena Berg Orchardroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000003911',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@education-marketing.test'],
            [
                'name' => 'Jonas Rossi Orchardroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000003912',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardroom',
            'legal_name' => 'Orchardroom Education Marketing',
            'tagline' => 'Education Marketing in Warsaw',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '491 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000391',
            'company_email' => 'hello@education-marketing.test',
            'whatsapp' => '4800000391',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'ORCH-0391',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EducationMarketingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Marketing record 1 · Elena Berg Orchardroom · Orchardroom'],
            [
                'student_code' => 'Education Marketing record 1 · Elena Berg Orchardroom · Orchardroom',
                'course_name' => 'Elena Berg Orchardroom',
                'session_on' => '2026-12-14',
                'reference_code' => 'Warsaw Reference 1',
                'window_end' => '2026-12-14 08:15:00',
                'tax_amount' => 2669.00
            ]
        );
        EducationMarketingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Marketing record 2 · Jonas Rossi Orchardroom · Orchardroom'],
            [
                'student_code' => 'Education Marketing record 2 · Jonas Rossi Orchardroom · Orchardroom',
                'course_name' => 'Jonas Rossi Orchardroom',
                'session_on' => '2026-12-15',
                'reference_code' => 'Warsaw Reference 2',
                'window_end' => '2026-12-15 09:15:00',
                'tax_amount' => 2693.00
            ]
        );
        EducationMarketingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Marketing record 3 · Ines Berg Orchardroom · Orchardroom'],
            [
                'student_code' => 'Education Marketing record 3 · Ines Berg Orchardroom · Orchardroom',
                'course_name' => 'Ines Berg Orchardroom',
                'session_on' => '2026-12-16',
                'reference_code' => 'Warsaw Reference 3',
                'window_end' => '2026-12-16 10:15:00',
                'tax_amount' => 2717.00
            ]
        );
        EducationMarketingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Marketing record 4 · Hugo Rossi Orchardroom · Orchardroom'],
            [
                'student_code' => 'Education Marketing record 4 · Hugo Rossi Orchardroom · Orchardroom',
                'course_name' => 'Hugo Rossi Orchardroom',
                'session_on' => '2026-12-17',
                'reference_code' => 'Warsaw Reference 4',
                'window_end' => '2026-12-17 11:15:00',
                'tax_amount' => 2741.00
            ]
        );
        EducationMarketingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Marketing party 1 · Greta Berg Orchardroom · Orchardroom'],
            [
                'learner_name' => 'Education Marketing party 1 · Greta Berg Orchardroom · Orchardroom',
                'guardian_name' => 'Greta Berg Orchardroom',
                'attendance_pct' => 33,
                'active_student' => true,
                'source_name' => 'Greta Berg Orchardroom',
                'sequence_no' => 33
            ]
        );
        EducationMarketingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Marketing party 2 · Luca Rossi Orchardroom · Orchardroom'],
            [
                'learner_name' => 'Education Marketing party 2 · Luca Rossi Orchardroom · Orchardroom',
                'guardian_name' => 'Luca Rossi Orchardroom',
                'attendance_pct' => 38,
                'active_student' => false,
                'source_name' => 'Luca Rossi Orchardroom',
                'sequence_no' => 38
            ]
        );
        EducationMarketingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Marketing party 3 · Freya Berg Orchardroom · Orchardroom'],
            [
                'learner_name' => 'Education Marketing party 3 · Freya Berg Orchardroom · Orchardroom',
                'guardian_name' => 'Freya Berg Orchardroom',
                'attendance_pct' => 43,
                'active_student' => true,
                'source_name' => 'Freya Berg Orchardroom',
                'sequence_no' => 43
            ]
        );
        EducationMarketingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Marketing party 4 · Mateo Rossi Orchardroom · Orchardroom'],
            [
                'learner_name' => 'Education Marketing party 4 · Mateo Rossi Orchardroom · Orchardroom',
                'guardian_name' => 'Mateo Rossi Orchardroom',
                'attendance_pct' => 48,
                'active_student' => false,
                'source_name' => 'Mateo Rossi Orchardroom',
                'sequence_no' => 48
            ]
        );
        EducationMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Marketing cash 1 · Clara Berg Orchardroom · Orchardroom'],
            [
                'reference_code' => 'Education Marketing cash 1 · Clara Berg Orchardroom · Orchardroom',
                'chase_on' => '2026-12-14',
                'money_note' => 'Education Marketing cash 1 · Clara Berg Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2691.00 PLN. It belongs on the Money · Orchardroom book and is not reused by another application.',
                'due_on' => '2026-12-14',
                'paid_amount' => 2691.00,
                'money_state' => 'draft'
            ]
        );
        EducationMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Marketing cash 2 · Soren Rossi Orchardroom · Orchardroom'],
            [
                'reference_code' => 'Education Marketing cash 2 · Soren Rossi Orchardroom · Orchardroom',
                'chase_on' => '2026-12-15',
                'money_note' => 'Education Marketing cash 2 · Soren Rossi Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2715.00 PLN. It belongs on the Money · Orchardroom book and is not reused by another application.',
                'due_on' => '2026-12-15',
                'paid_amount' => 2715.00,
                'money_state' => 'sent'
            ]
        );
        EducationMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Marketing cash 3 · Petra Berg Orchardroom · Orchardroom'],
            [
                'reference_code' => 'Education Marketing cash 3 · Petra Berg Orchardroom · Orchardroom',
                'chase_on' => '2026-12-16',
                'money_note' => 'Education Marketing cash 3 · Petra Berg Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2739.00 PLN. It belongs on the Money · Orchardroom book and is not reused by another application.',
                'due_on' => '2026-12-16',
                'paid_amount' => 2739.00,
                'money_state' => 'partial'
            ]
        );
        EducationMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Marketing cash 4 · Nolan Rossi Orchardroom · Orchardroom'],
            [
                'reference_code' => 'Education Marketing cash 4 · Nolan Rossi Orchardroom · Orchardroom',
                'chase_on' => '2026-12-17',
                'money_note' => 'Education Marketing cash 4 · Nolan Rossi Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2763.00 PLN. It belongs on the Money · Orchardroom book and is not reused by another application.',
                'due_on' => '2026-12-17',
                'paid_amount' => 2763.00,
                'money_state' => 'paid'
            ]
        );
        EducationMarketingCrew::query()->updateOrCreate(
            ['badge_code' => 'Education Marketing crew 1 · Elena Berg Orchardroom · Orchardroom'],
            [
                'badge_code' => 'Education Marketing crew 1 · Elena Berg Orchardroom · Orchardroom',
                'crew_note' => 'Education Marketing crew 1 · Elena Berg Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2702.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Elena Berg Orchardroom',
                'hourly_rate' => 2702.00,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        EducationMarketingCrew::query()->updateOrCreate(
            ['badge_code' => 'Education Marketing crew 2 · Jonas Rossi Orchardroom · Orchardroom'],
            [
                'badge_code' => 'Education Marketing crew 2 · Jonas Rossi Orchardroom · Orchardroom',
                'crew_note' => 'Education Marketing crew 2 · Jonas Rossi Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2726.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Jonas Rossi Orchardroom',
                'hourly_rate' => 2726.00,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        EducationMarketingCrew::query()->updateOrCreate(
            ['badge_code' => 'Education Marketing crew 3 · Ines Berg Orchardroom · Orchardroom'],
            [
                'badge_code' => 'Education Marketing crew 3 · Ines Berg Orchardroom · Orchardroom',
                'crew_note' => 'Education Marketing crew 3 · Ines Berg Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2750.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Ines Berg Orchardroom',
                'hourly_rate' => 2750.00,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        EducationMarketingCrew::query()->updateOrCreate(
            ['badge_code' => 'Education Marketing crew 4 · Hugo Rossi Orchardroom · Orchardroom'],
            [
                'badge_code' => 'Education Marketing crew 4 · Hugo Rossi Orchardroom · Orchardroom',
                'crew_note' => 'Education Marketing crew 4 · Hugo Rossi Orchardroom · Orchardroom is a education row for Orchardroom in Warsaw, Poland. The amount on this row is 2774.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Hugo Rossi Orchardroom',
                'hourly_rate' => 2774.00,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        EducationMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Marketing supply 1 · Greta Berg Orchardroom · Orchardroom'],
            [
                'warehouse_name' => 'Education Marketing supply 1 · Greta Berg Orchardroom · Orchardroom',
                'currency_code' => 'Warsaw Currency 1',
                'last_cost' => 2713.00,
                'lead_days' => 33,
                'next_delivery' => '2026-12-14',
                'contract_until' => '2026-12-14'
            ]
        );
        EducationMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Marketing supply 2 · Luca Rossi Orchardroom · Orchardroom'],
            [
                'warehouse_name' => 'Education Marketing supply 2 · Luca Rossi Orchardroom · Orchardroom',
                'currency_code' => 'Warsaw Currency 2',
                'last_cost' => 2737.00,
                'lead_days' => 38,
                'next_delivery' => '2026-12-15',
                'contract_until' => '2026-12-15'
            ]
        );
        EducationMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Marketing supply 3 · Freya Berg Orchardroom · Orchardroom'],
            [
                'warehouse_name' => 'Education Marketing supply 3 · Freya Berg Orchardroom · Orchardroom',
                'currency_code' => 'Warsaw Currency 3',
                'last_cost' => 2761.00,
                'lead_days' => 43,
                'next_delivery' => '2026-12-16',
                'contract_until' => '2026-12-16'
            ]
        );
        EducationMarketingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Marketing supply 4 · Mateo Rossi Orchardroom · Orchardroom'],
            [
                'warehouse_name' => 'Education Marketing supply 4 · Mateo Rossi Orchardroom · Orchardroom',
                'currency_code' => 'Warsaw Currency 4',
                'last_cost' => 2785.00,
                'lead_days' => 48,
                'next_delivery' => '2026-12-17',
                'contract_until' => '2026-12-17'
            ]
        );
        EducationMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Marketing diary 1 · Clara Berg Orchardroom · Orchardroom'],
            [
                'location_name' => 'Education Marketing diary 1 · Clara Berg Orchardroom · Orchardroom',
                'follow_up_on' => '2026-12-14',
                'attachment_ref' => 'Warsaw File reference 1',
                'cost_impact' => 2724.00,
                'public_flag' => true,
                'next_step' => 'Warsaw Next step 1'
            ]
        );
        EducationMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Marketing diary 2 · Soren Rossi Orchardroom · Orchardroom'],
            [
                'location_name' => 'Education Marketing diary 2 · Soren Rossi Orchardroom · Orchardroom',
                'follow_up_on' => '2026-12-15',
                'attachment_ref' => 'Warsaw File reference 2',
                'cost_impact' => 2748.00,
                'public_flag' => false,
                'next_step' => 'Warsaw Next step 2'
            ]
        );
        EducationMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Marketing diary 3 · Petra Berg Orchardroom · Orchardroom'],
            [
                'location_name' => 'Education Marketing diary 3 · Petra Berg Orchardroom · Orchardroom',
                'follow_up_on' => '2026-12-16',
                'attachment_ref' => 'Warsaw File reference 3',
                'cost_impact' => 2772.00,
                'public_flag' => true,
                'next_step' => 'Warsaw Next step 3'
            ]
        );
        EducationMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Marketing diary 4 · Nolan Rossi Orchardroom · Orchardroom'],
            [
                'location_name' => 'Education Marketing diary 4 · Nolan Rossi Orchardroom · Orchardroom',
                'follow_up_on' => '2026-12-17',
                'attachment_ref' => 'Warsaw File reference 4',
                'cost_impact' => 2796.00,
                'public_flag' => false,
                'next_step' => 'Warsaw Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'education-marketing-open'],
            [
                'title' => 'How Orchardroom opens Education Marketing',
                'excerpt' => 'Orchardroom\'s Education Marketing is the education record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Orchardroom in Warsaw runs Education Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'education-marketing-monday'],
            [
                'title' => 'Education Marketing Monday checklist',
                'category' => 'education',
                'body' => 'Open Education Marketing, then Money · Orchardroom, then Diary · Orchardroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
