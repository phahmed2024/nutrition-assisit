<?php

namespace Database\Seeders;

use App\Models\ActivityLevel;
use App\Models\AscitisLevel;
use App\Models\EdemaLevel;
use App\Models\FoodCategory;
use App\Models\LactatingPeriod;
use App\Models\PregnantPeriod;
use App\Models\Race;
use App\Models\SubscriptionType;
use App\Models\TheraputicDiet;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ActivityLevel::truncate();
        AscitisLevel::truncate();
        EdemaLevel::truncate();
        FoodCategory::truncate();
        LactatingPeriod::truncate();
        PregnantPeriod::truncate();
        SubscriptionType::truncate();
        TheraputicDiet::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $ActivityLevels = [
            'SEDENTARY كسول ',
            'LIGHT_ACTIVE نشاط خفيف sports 1–3 days/week',
            'MODERATE_ACTIVE نشاط متوسط sports 3–5 days/week',
            'VERY_ACTIVE نشاط عالي sports 6–7 days/week',
            'EXTREMELY_ACTIVE نشاط قوي training twice a day'
        ];


        foreach ($ActivityLevels as $level) {
            ActivityLevel::create([
                'name' => $level,
            ]);
        }
        $ascitisLevels = [
            'NONE لا يوجد',
            'Mild خفيف',
            'Moderate متوسط',
            'Severe شديد'
        ];

        foreach ($ascitisLevels as $level) {
            AscitisLevel::create([
                'name' => $level,
            ]);
        }

        $edemaLevels = [
            'NONE لا يوجد',
            'Mild خفيف',
            'Moderate متوسط',
            'Severe شديد'
        ];

        foreach ($edemaLevels as $level) {
            EdemaLevel::create([
                'name' => $level,
            ]);
        }
        $foodcategories = [
            'STARCH النشويات',
            'VEGETABLES الخضروات',
            'FRUITS الفواكه',
            'SKIMMED Dairy لبنيات خالي الدسم',
            'HALF-FAT Dairy لبنيات نصف دسم',
            'Full-FAT Dairy لبنيات كامل الدسم',
            'LEAN-MEAT  اللحوم قليل الدهن',
            'MEDIUM-FAT MEAT اللحوم متوسط الدهن',
            'HIGH-FAT MEAT اللحوم عالي الدهن',
            'LEGUMES البقوليات',
            'SFA دهون مشبعة',
            'MUFA دهون غير مشبعة أحادية',
            'PUFA دهون غير مشبعة متعددة',
            'OTHER اخرى'

        ];

        foreach ($foodcategories as $category) {
            FoodCategory::create([
                'name' => $category,
            ]);
        }
        $lactatingPeriods = [
            '0-6 months',
            '6-12 months',
            '12-24 months'
        ];

        foreach ($lactatingPeriods as $l_period) {
            LactatingPeriod::create([
                'name' => $l_period,
            ]);
        }
        $pregnantPeriods = [
            'First Trimester',
            'Second Trimester',
            'Third Trimester'
        ];

        foreach ($pregnantPeriods as $p_period) {
            PregnantPeriod::create([
                'name' => $p_period,
            ]);
        }
        $subscriptionTypes = [
            'Free',
            'Standard',
            'Premium'
        ];

        foreach ($subscriptionTypes as $type) {
            SubscriptionType::create([
                'type' => $type,
            ]);
        }
        $therapeuticDiets = [
            [
                'name' => 'BALANCED DIET',
                'carb_percentage' => 50,
                'protein_percentage' => 20,
                'fat_percentage' => 30,
            ],
            [
                'name' => 'DASH DIET',
                'carb_percentage' => 50,
                'protein_percentage' => 18,
                'fat_percentage' => 32,
            ],
            [
                'name' => 'HIGH CARB VEGAN DIET',
                'carb_percentage' => 60,
                'protein_percentage' => 20,
                'fat_percentage' => 20,
            ],
            [
                'name' => 'HIGH PROTEIN DIET',
                'carb_percentage' => 40,
                'protein_percentage' => 25,
                'fat_percentage' => 35,
            ],
            [
                'name' => 'INTERMEDIATE CARB DIET',
                'carb_percentage' => 40,
                'protein_percentage' => 20,
                'fat_percentage' => 40,
            ],
            [
                'name' => 'LOW CARB DIET',
                'carb_percentage' => 25,
                'protein_percentage' => 20,
                'fat_percentage' => 55,
            ],
            [
                'name' => 'MEDITERRANEAN DIET',
                'carb_percentage' => 45,
                'protein_percentage' => 20,
                'fat_percentage' => 35,
            ],
            [
                'name' => 'ZONE DIET',
                'carb_percentage' => 40,
                'protein_percentage' => 30,
                'fat_percentage' => 30,
            ],
        ];

        foreach ($therapeuticDiets as $diet) {
            TheraputicDiet::create($diet);
        }
        $races = [
            'White / Caucasian - أبيض / قوقازي',
            'Black / African descent - أسود / من أصل إفريقي',
            'Asian - آسيوي',
            'Hispanic / Latino - لاتيني / من أصل إسباني',
            'Middle Eastern - شرق أوسطي',
            'Native American / Indigenous - أمريكي أصلي / من السكان الأصليين',
            'Pacific Islander - من جزر المحيط الهادئ',
            'Mixed Race / Multiracial - متعدد الأعراق',
            'Other - أخرى',
        ];

        foreach ($races as $race) {
            Race::create(['name' => $race]);
        }


        // User::create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        //     'password' => bcrypt('password'),
        //     'mobile' => '01234567890',
        //     'tel' => '0987654321',
        //     'prof_tittle' => 'Nutritionist',
        //     'clinic_name' => 'Health Clinic',
        //     'clinic_address' => '123 Main St',
        //     'clinic_contact' => '01234567890',
        //     'whatsapp' => '01234567890',
        //     'clinic_slogan' => 'Your health, our priority',
        //     'clinic_logo_path' => 'path/to/logo.png',


        // ]);

    }
}
