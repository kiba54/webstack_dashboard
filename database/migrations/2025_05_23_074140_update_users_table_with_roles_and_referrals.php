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
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['admin', 'tutor', 'marketer', 'student'])->default('student');
        $table->string('referral_code')->unique()->nullable(); // Marketer's referral code
        $table->string('referred_by')->nullable();              // Code used during registration
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
