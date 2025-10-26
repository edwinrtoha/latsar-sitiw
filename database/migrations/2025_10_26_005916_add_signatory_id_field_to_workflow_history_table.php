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
        Schema::table('workflow_histories', function (Blueprint $table) {
            $table->foreignUuid('signatory_id')->nullable()->constrained('employees')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workflow_histories', function (Blueprint $table) {
            $table->dropForeign(['signatory_id']);
            $table->dropColumn('signatory_id');
        });
    }
};
