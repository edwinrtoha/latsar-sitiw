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
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('employee_number')->nullable();
            $table->string('employee_number_type')->nullable();
            $table->foreignUuid('person_id')->constrained('people')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('division_id')->constrained('divisions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
