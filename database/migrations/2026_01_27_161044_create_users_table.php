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
        Schema::create('users', function (Blueprint $table) {
           $table->id();
            $table->timestamps();
            $table->string('username',40);
            $table->string('password');
            $table->string('icon')->default('https://designbundles.net/designstudio/1323217-user-avatar-in-circle-person-silhouette-avatar-in-');
            $table->string('email');
            $table->string('role',15)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
