<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique();
            $table->text('setting_value')->nullable();
            $table->timestamps();
        });

        // Seed default values
        DB::table('form_settings')->insert([
            ['setting_key' => 'company_name', 'setting_value' => 'PT. ADMINISTRASI MEDIKA', 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'company_logo_text', 'setting_value' => 'AdMedika', 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'company_tagline', 'setting_value' => 'preferred healthcare partner', 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'company_subtitle', 'setting_value' => 'by Telkom Indonesia', 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'nomor_prefix', 'setting_value' => '/CT-HR/', 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'approved_by', 'setting_value' => 'Achmad Ridho', 'created_at' => now(), 'updated_at' => now()],
            ['setting_key' => 'known_by', 'setting_value' => 'M. Ridwan Majid', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('form_settings');
    }
};
