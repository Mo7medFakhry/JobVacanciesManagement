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
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('salary');
            $table->enum('type', ['full-time', 'hybrid', 'contract', 'remote'])->default('full-time');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('companyId')->constrained('companies')->onDelete('restrict');
            $table->foreignId('jobCategoryId')->constrained('job_categories')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
