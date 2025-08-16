<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('course_completions', function (Blueprint $table) {
        $table->string('certificate_path')->nullable(); // Removed ->after()
    });
}

public function down()
{
    Schema::table('course_completions', function (Blueprint $table) {
        $table->dropColumn('certificate_path');
    });
}

};
