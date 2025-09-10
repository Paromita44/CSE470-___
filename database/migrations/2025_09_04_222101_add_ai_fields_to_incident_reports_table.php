<?php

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
        Schema::table('incident_reports', function (Blueprint $table) {
            // AI outputs (all nullable so it won't break existing rows)
            $table->string('ai_category')->nullable()->after('description');      // harassment|stalking|violence|threats|other
            $table->tinyInteger('ai_severity')->nullable()->after('ai_category'); // 1..5
            $table->decimal('ai_sentiment', 3, 2)->nullable()->after('ai_severity'); // -1.00..1.00
            $table->json('ai_keywords')->nullable()->after('ai_sentiment');       // ["bus stop","night","ATM"]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incident_reports', function (Blueprint $table) {
            $table->dropColumn(['ai_category', 'ai_severity', 'ai_sentiment', 'ai_keywords']);
        });
    }
};