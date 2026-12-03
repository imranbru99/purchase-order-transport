<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0471_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->string('role_title');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->date('hired_on')->nullable();
            $table->date('review_on')->nullable();
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0471_crew');
    }
};
