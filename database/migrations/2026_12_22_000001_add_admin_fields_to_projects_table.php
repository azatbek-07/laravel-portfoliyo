<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->json('translations')->nullable()->after('description');
            $table->unsignedInteger('sort_order')->default(0)->after('demo_active');
        });

        // Move existing per-id translations from lang/*.json into the database
        $langs = [];
        foreach (['ru', 'en', 'kaa'] as $locale) {
            $file = lang_path("{$locale}.json");
            $langs[$locale] = is_file($file) ? json_decode(file_get_contents($file), true) : [];
        }

        foreach (DB::table('projects')->orderBy('id')->get() as $project) {
            $translations = [];
            foreach ($langs as $locale => $strings) {
                $title = $strings["projects.item.{$project->id}.title"] ?? null;
                $desc = $strings["projects.item.{$project->id}.description"] ?? null;
                if ($title || $desc) {
                    $translations[$locale] = array_filter(['title' => $title, 'description' => $desc]);
                }
            }

            DB::table('projects')->where('id', $project->id)->update([
                'slug' => Str::slug(Str::before($project->title, '—')) ?: 'project-' . $project->id,
                'translations' => $translations ? json_encode($translations, JSON_UNESCAPED_UNICODE) : null,
                'sort_order' => $project->id,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['slug', 'translations', 'sort_order']);
        });
    }
};
