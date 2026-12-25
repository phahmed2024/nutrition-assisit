<?php
// database/migrations/2026_09_06_000000_create_all_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ==================== LOOKUP TABLES ====================

        Schema::create('activity_levels', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->timestamps();
        });

        Schema::create('ascitis_levels', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->timestamps();
        });

        Schema::create('ckd_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('dose_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('ar_name', 45);
            $table->timestamps();
        });

        Schema::create('edema_levels', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->timestamps();
        });

        Schema::create('lactating_periods', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->timestamps();
        });

        Schema::create('pregnant_periods', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->timestamps();
        });

        Schema::create('races', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('obesity_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45);
            $table->string('ar_name', 45)->nullable();
            $table->timestamps();
        });

        // ==================== FOOD RELATED TABLES ====================

        Schema::create('main_food_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->nullable();
            $table->string('ar_name', 45)->nullable();
            $table->decimal('starch_serv_count', 2, 1)->default(0.0);
            $table->decimal('veg_serv_count', 2, 1)->default(0.0);
            $table->decimal('fruits_serv_count', 2, 1)->default(0.0);
            $table->decimal('legumes_serv_count', 2, 1)->default(0.0);
            $table->decimal('meat_serv_count', 2, 1)->default(0.0);
            $table->decimal('milk_serv_count', 2, 1)->default(0.0);
            $table->decimal('fat_serv_count', 2, 1)->default(0.0);
            $table->timestamps();
        });

        Schema::create('food_categories', function (Blueprint $table) {
            $table->id();
            $table->integer('main_food_category_id');
            $table->text('name');
            $table->text('ar_name')->nullable();
            $table->integer('carb_factor')->nullable();
            $table->integer('protien_factor')->nullable();
            $table->integer('fat_factor')->nullable();
            $table->integer('fiber_factor')->nullable();
            $table->integer('serv_calories')->nullable();
            $table->integer('exch_list_calories')->nullable();
            $table->timestamps();

            $table->foreign('main_food_category_id')
                ->references('id')
                ->on('main_food_categories');
        });

        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->unique();
            $table->string('ar_name', 45)->nullable()->unique();
            $table->unsignedInteger('food_category_id');
            $table->integer('carbohydrates_g');
            $table->integer('protein_g');
            $table->integer('fat_g');
            $table->integer('ash_g');
            $table->integer('fiber_g');
            $table->integer('energy_kcal');
            $table->integer('water_g');
            $table->integer('sod_mg');
            $table->integer('pot_mg');
            $table->integer('calc_mg');
            $table->integer('phosp_mg');
            $table->integer('mag_mg');
            $table->integer('iron_mg');
            $table->integer('zinc_mg');
            $table->integer('cu_mg');
            $table->integer('vit_a_ugRE');
            $table->integer('vit_c_mg');
            $table->integer('thiamin_mg');
            $table->integer('riboflavin_mg');
            $table->integer('cholesterol_mg');
            $table->timestamps();

            $table->foreign('food_category_id')
                ->references('id')
                ->on('food_categories');
        });

        Schema::create('food_doses', function (Blueprint $table) {
            $table->id();
            $table->integer('food_id')->nullable();
            $table->integer('dose_form_id')->nullable();
            $table->decimal('amount', 4, 2)->nullable();
            $table->timestamps();

            $table->foreign('food_id')
                ->references('id')
                ->on('foods');
            $table->foreign('dose_form_id')
                ->references('id')
                ->on('dose_forms');
        });

        Schema::create('exchange_list_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->nullable()->unique();
            $table->string('ar_name', 45)->nullable()->unique();
            $table->integer('food_category_id')->default(0);
            $table->decimal('starch_serv_count', 2, 1)->default(0.0);
            $table->decimal('veg_serv_count', 2, 1)->default(0.0);
            $table->decimal('fruits_serv_count', 2, 1)->default(0.0);
            $table->decimal('legumes_serv_count', 2, 1)->default(0.0);
            $table->decimal('meat_serv_count', 2, 1)->default(0.0);
            $table->decimal('milk_serv_count', 2, 1)->default(0.0);
            $table->decimal('fat_serv_count', 2, 1)->default(0.0);
            $table->timestamps();

            $table->foreign('food_category_id')
                ->references('id')
                ->on('food_categories');
        });

        Schema::create('food_doses', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('food_id');
            $table->unsignedInteger('dose_form_id');
            $table->decimal('amount', 4, 2);
            $table->timestamps();

            $table->foreign('food_id')
                ->references('id')
                ->on('foods');
            $table->foreign('dose_form_id')
                ->references('id')
                ->on('dose_forms');
        });

        // ==================== THERAPUTIC DIETS ====================

        Schema::create('theraputic_diets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->decimal('carb_percentage', 8, 2);
            $table->decimal('fat_percentage', 8, 2);
            $table->decimal('protein_percentage', 8, 2);
            $table->timestamps();
        });

        Schema::create('serving_presets', function (Blueprint $table) {
            $table->id();
            $table->integer('total_cal');
            $table->unsignedInteger('theraputic_diet_id');
            $table->timestamps();

            $table->unique(['theraputic_diet_id', 'total_cal'], 'unique_cal_per_diet');
            $table->foreign('theraputic_diet_id')
                ->references('id')
                ->on('theraputic_diets');
        });

        Schema::create('preset_details', function (Blueprint $table) {
            $table->id();
            $table->integer('serving_preset_id');
            $table->integer('food_category_id');
            $table->integer('serving_units');
            $table->timestamps();

            $table->foreign('serving_preset_id')
                ->references('id')
                ->on('serving_presets');
            $table->foreign('food_category_id')
                ->references('id')
                ->on('food_categories');
        });

        // ==================== PATIENTS & VISITS ====================

        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->text('name');
            $table->date('date_of_birth');
            $table->integer('age')->nullable();
            $table->integer('race_id');
            $table->text('mobile');
            $table->string('sex', 255);
            $table->boolean('diabetic')->default(false);
            $table->boolean('blood_pressure')->default(false);
            $table->boolean('hyper_thyroid')->default(false);
            $table->boolean('hypo_thyroid')->default(false);
            $table->boolean('ckd')->default(false);
            $table->boolean('heart_faliure')->default(false);
            $table->boolean('hepatic_patient')->default(false);
            $table->boolean('git_disorders')->default(false);
            $table->boolean('pre_sergery')->default(false);
            $table->text('notes')->nullable();
            $table->boolean('akd')->default(false);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users');
            $table->foreign('race_id')
                ->references('id')
                ->on('races');
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('filename', 255);
            $table->string('filepath', 255);
            $table->bigInteger('filesize')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->integer('visit_id')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->integer('height_cm');
            $table->decimal('weight_kg', 5, 2);
            $table->integer('target_weight')->nullable();
            $table->integer('waist_circum')->nullable();
            $table->integer('hip_circum')->nullable();
            $table->integer('mid_upper_circm')->nullable();
            $table->unsignedInteger('pregnant_period_id');
            $table->unsignedInteger('activity_level_id');
            $table->unsignedInteger('lactating_period_id');
            $table->unsignedInteger('ascitis_level_id');
            $table->unsignedInteger('edema_level_id');
            $table->integer('skinfold_thick')->nullable();
            $table->integer('fat_mass')->nullable();
            $table->integer('muscle_mass')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('creatinine', 4, 2)->nullable();
            $table->decimal('bmi', 4, 2)->nullable();
            $table->decimal('dry_weight', 5, 2)->nullable();
            $table->integer('ckd_level_id')->nullable();
            $table->boolean('infection')->default(false);
            $table->boolean('drain_wound')->default(false);
            $table->boolean('dialysis_patient')->default(false);
            $table->integer('fluid_needs')->default(0);
            $table->decimal('eGFR', 5, 2)->nullable();
            $table->decimal('usual_weight', 5, 2)->nullable();
            $table->decimal('adjusted_weight', 5, 2)->nullable();
            $table->decimal('ideal_weight', 5, 2)->nullable();
            $table->integer('target_calories')->nullable();
            $table->integer('obesity_status_id')->nullable();
            $table->softDeletes();
            $table->timestamps();

            // Foreign keys
            $table->foreign('patient_id')
                ->references('id')
                ->on('patients');

            $table->foreign('pregnant_period_id')
                ->references('id')
                ->on('pregnant_periods');
            $table->foreign('activity_level_id')
                ->references('id')
                ->on('activity_levels');
            $table->foreign('ascitis_level_id')
                ->references('id')
                ->on('ascitis_levels');
            $table->foreign('edema_level_id')
                ->references('id')
                ->on('edema_levels');
            $table->foreign('lactating_period_id')
                ->references('id')
                ->on('lactating_periods');
            $table->foreign('ckd_level_id')
                ->references('id')
                ->on('ckd_levels');
            $table->foreign('obesity_status_id')
                ->references('id')
                ->on('obesity_statuses');
        });

        // ==================== DIET PLANS ====================

        Schema::create('diet_plans', function (Blueprint $table) {
            $table->id();
            $table->integer('visit_id');
            $table->string('type', 20)->nullable();
            $table->string('entry_type', 45)->nullable();
            $table->integer('theraputic_diet_id')->nullable();
            $table->integer('target_cal')->nullable();
            $table->integer('total_cal')->nullable();
            $table->timestamps();
            $table->json('serving_counts')->nullable();
            $table->foreign('visit_id')
                ->references('id')
                ->on('visits');
            $table->foreign('theraputic_diet_id')
                ->references('id')
                ->on('theraputic_diets');
        });

        Schema::create('diet_plan_details', function (Blueprint $table) {
            $table->id();
            $table->integer('diet_plan_id');
            $table->integer('item_id');
            $table->integer('dose_form_id');
            $table->decimal('quant', 8, 2);
            $table->integer('meal_id');
            $table->integer('day_no');
            $table->timestamps();

            $table->foreign('diet_plan_id')
                ->references('id')
                ->on('diet_plans');
            $table->foreign('item_id')
                ->references('id')
                ->on('exchange_list_items');
            $table->foreign('dose_form_id')
                ->references('id')
                ->on('dose_forms');
            $table->foreign('meal_id')
                ->references('id')
                ->on('meals');
        });
Schema::create('diet_plan_templates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');

            $table->string('type', 20)->nullable();
            $table->string('entry_type', 45)->nullable();
            $table->integer('theraputic_diet_id')->nullable();
            $table->integer('target_cal')->nullable();
            $table->integer('total_cal')->nullable();
            $table->json('serving_counts')->nullable();

            $table->timestamps();

            $table->foreign('theraputic_diet_id')
                ->references('id')
                ->on('theraputic_diets')
                ->nullOnDelete();
        });
        // ==================== USERS & AUTH ====================

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('mobile', 255)->nullable();
            $table->string('email', 255)->unique();
            $table->text('password');
            $table->string('tel', 255)->nullable();
            $table->string('prof_tittle', 255)->nullable();
            $table->string('clinic_name', 255)->nullable();
            $table->string('clinic_address', 255)->nullable();
            $table->string('clinic_contact', 255)->nullable();
            $table->string('whatsapp', 255)->nullable();
            $table->string('clinic_slogan', 255)->nullable();
            $table->string('clinic_logo_path', 255)->nullable();
            $table->string('page_bkg_clr', 255)->nullable();
            $table->string('text_clr', 255)->nullable();
            $table->string('card_bkg_clr', 255)->nullable();
            $table->string('hdr_bkg_clr', 255)->nullable();
            $table->string('hdr_text_clr', 255)->nullable();
            $table->string('footer_bkg_clr', 255)->nullable();
            $table->string('footer_text_clr', 255)->nullable();
            $table->dateTime('email_verified_at')->nullable();
            $table->string('role', 45)->default('user');
            $table->rememberToken();
            $table->timestamps();
        });

        // ==================== SUBSCRIPTIONS ====================

        Schema::create('subscription_types', function (Blueprint $table) {
            $table->id();
            $table->string('type', 255);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('type');
        });

        Schema::create('subscription_packages', function (Blueprint $table) {
            $table->id();
            $table->integer('subscription_type_id');
            $table->integer('period_months');
            $table->integer('price');
            $table->timestamps();

            $table->foreign('subscription_type_id')
                ->references('id')
                ->on('subscription_types');
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('subscription_package_id');
            $table->integer('duration_months');
            $table->date('start')->nullable();
            $table->date('end')->nullable();
            $table->bigInteger('price');
            $table->text('payment_details');
            $table->boolean('active')->default(false);
            $table->boolean('paied')->default(false);
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users');
            $table->foreign('subscription_package_id')
                ->references('id')
                ->on('subscription_packages');

            $table->index('user_id', 'users_id_foreign');
            $table->index('subscription_package_id', 'subscription_package_foreign_idx');
        });

        // ==================== LARAVEL CACHE & QUEUE TABLES ====================

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->bigInteger('expiration');
            $table->index('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner', 255);
            $table->bigInteger('expiration');
            $table->index('expiration');
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue', 255);
            $table->longText('payload');
            $table->tinyInteger('attempts')->unsigned();
            $table->integer('reserved_at')->unsigned()->nullable();
            $table->integer('available_at')->unsigned();
            $table->integer('created_at')->unsigned();

            $table->index('queue');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name', 255);
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('migrations', function (Blueprint $table) {
            $table->id();
            $table->string('migration', 255);
            $table->integer('batch');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 255);
            $table->string('notifiable_type', 255);
            $table->unsignedBigInteger('notifiable_id');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['notifiable_type', 'notifiable_id']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token', 255);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('tokenable_type', 255);
            $table->unsignedBigInteger('tokenable_id');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['tokenable_type', 'tokenable_id']);
            $table->index('expires_at');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity');

            $table->index('user_id');
            $table->index('last_activity');
        });
        Schema::create('who_growth_assessments', function (Blueprint $table) {
            $table->id();

            // Link to the visit
            $table->foreignId('visit_id')
                ->unique()
                ->constrained('visits')
                ->cascadeOnDelete();

            // Assessment details
            $table->unsignedInteger('age_days');
            $table->unsignedSmallInteger('completed_months');
            $table->string('reference_standard', 20);

            // BMI values
            $table->decimal('bmi', 6, 2);
            $table->decimal('who_bmi', 6, 2);

            // Z-scores
            $table->decimal('hfa_zscore', 7, 4)->nullable();
            $table->decimal('wfa_zscore', 7, 4)->nullable();
            $table->decimal('bfa_zscore', 7, 4)->nullable();
            $table->decimal('wfl_zscore', 7, 4)->nullable();
            $table->decimal('wfh_zscore', 7, 4)->nullable();

            // Plausibility flags
            $table->boolean('hfa_flag')->nullable();
            $table->boolean('wfa_flag')->nullable();
            $table->boolean('bfa_flag')->nullable();
            $table->boolean('wfl_flag')->nullable();
            $table->boolean('wfh_flag')->nullable();

            $table->timestamps();
        });
        Schema::create('diet_plan_meal_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('diet_plan_id')
                ->constrained('diet_plans')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('meal_id');

            $table->text('note')->nullable();

            $table->timestamps();

            $table->unique(['diet_plan_id', 'meal_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tables in reverse order to handle foreign key constraints

        Schema::dropIfExists('sessions');
        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('migrations');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');

        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('subscription_packages');
        Schema::dropIfExists('subscription_types');

        Schema::dropIfExists('users');

        Schema::dropIfExists('diet_plan_details');
        Schema::dropIfExists('diet_plans');
  Schema::dropIfExists('diet_plan_templates');
        Schema::dropIfExists('visits');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('patients');

        Schema::dropIfExists('preset_details');
        Schema::dropIfExists('serving_presets');
        Schema::dropIfExists('theraputic_diets');

        Schema::dropIfExists('exchange_list_item_doses');
        Schema::dropIfExists('exchange_list_items');
        Schema::dropIfExists('food_doses');
        Schema::dropIfExists('foods');
        Schema::dropIfExists('food_categories');
        Schema::dropIfExists('main_food_categories');

        Schema::dropIfExists('meals');
        Schema::dropIfExists('obesity_statuses');
        Schema::dropIfExists('races');
        Schema::dropIfExists('pregnant_periods');
        Schema::dropIfExists('lactating_periods');
        Schema::dropIfExists('edema_levels');
        Schema::dropIfExists('dose_forms');
        Schema::dropIfExists('ckd_levels');
        Schema::dropIfExists('ascitis_levels');
        Schema::dropIfExists('activity_levels');
        Schema::dropIfExists('who_growth_assessments');
        Schema::dropIfExists('diet_plan_meal_notes');
    }
};
