<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('support_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Organization name
            $table->enum('type', ['ngo', 'police', 'helpline', 'legal_aid', 'medical']); // Contact type
            $table->string('contact_person')->nullable(); // Person in charge
            $table->string('phone_primary'); // Primary phone number
            $table->string('phone_secondary')->nullable(); // Secondary phone
            $table->string('email')->nullable(); // Email address
            $table->text('address'); // Physical address
            $table->string('area'); // Area/district (Dhaka, Chittagong, etc.)
            $table->text('services_offered'); // What services they provide
            $table->string('availability')->default('24/7'); // When available
            $table->boolean('is_verified')->default(false); // Admin verification
            $table->boolean('is_active')->default(true); // Active status
            $table->text('description')->nullable(); // Additional info
            $table->string('website')->nullable(); // Website URL
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('support_contacts');
    }
};
