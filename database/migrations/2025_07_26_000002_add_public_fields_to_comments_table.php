<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // $table->string('author_name')->nullable(); // Ya existe en la tabla
            $table->string('author_email')->nullable();
            $table->boolean('is_public')->default(true);
            $table->boolean('is_approved')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // $table->dropColumn('author_name'); // Ya existe en la tabla
            $table->dropColumn(['author_email', 'is_public', 'is_approved']);
        });
    }
};
