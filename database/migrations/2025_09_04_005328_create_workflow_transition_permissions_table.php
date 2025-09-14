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
        Schema::create('workflow_transition_permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workflow_transition_id')->constrained('workflow_transitions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('permission_id')->references('uuid')->on('permissions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_transition_permissions');
    }
};
