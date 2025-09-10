<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
          $table->string('phone')->nullable();
          $table->string('address')->nullable();
          $table->string('gender')->nullable();
          $table->date('dob')->nullable();
          $table->string('nid')->nullable();
          $table->string('emergency_contact_1')->nullable();
          $table->string('emergency_contact_2')->nullable();
          $table->string('emergency_contact_3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
              'phone',
              'address',
              'emergency_contact_1',
              'emergency_contact_2',
              'emergency_contact_3',
            ]);
        });
    }
}
