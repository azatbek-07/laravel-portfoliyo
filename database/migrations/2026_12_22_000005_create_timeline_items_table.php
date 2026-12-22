<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timeline_items', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('work'); // work | education | achievement
            $table->string('title');
            $table->string('organization')->nullable();
            $table->string('period')->nullable();
            $table->text('description')->nullable();
            $table->json('translations')->nullable();
            $table->boolean('is_current')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Move the two education entries that were hard-coded on the About page
        $lang = fn (string $locale) => is_file(lang_path("{$locale}.json"))
            ? json_decode(file_get_contents(lang_path("{$locale}.json")), true) : [];
        $uz = $lang('uz');
        $tr = fn (array $map) => collect(['ru', 'en', 'kaa'])->mapWithKeys(function ($loc) use ($lang, $map) {
            $strings = $lang($loc);
            return [$loc => array_filter(array_map(fn ($key) => $strings[$key] ?? null, $map))];
        })->filter()->all();

        $uni = ['title' => 'about.edu_uni_title', 'organization' => 'about.edu_uni_faculty', 'period' => 'about.edu_uni_period'];
        $school = ['title' => 'about.edu_school_title', 'organization' => 'about.edu_school_place', 'description' => 'about.edu_school_desc'];

        DB::table('timeline_items')->insert([
            [
                'type' => 'education',
                'title' => $uz['about.edu_uni_title'] ?? 'Samarqand Davlat Universiteti',
                'organization' => $uz['about.edu_uni_faculty'] ?? null,
                'period' => $uz['about.edu_uni_period'] ?? '2025 - Hozirgacha',
                'description' => null,
                'translations' => json_encode($tr($uni), JSON_UNESCAPED_UNICODE),
                'is_current' => true,
                'is_visible' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'education',
                'title' => $uz['about.edu_school_title'] ?? "O'rta maktab",
                'organization' => $uz['about.edu_school_place'] ?? null,
                'period' => null,
                'description' => $uz['about.edu_school_desc'] ?? null,
                'translations' => json_encode($tr($school), JSON_UNESCAPED_UNICODE),
                'is_current' => false,
                'is_visible' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('timeline_items');
    }
};
