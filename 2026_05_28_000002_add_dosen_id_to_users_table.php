<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('dosen_id')->nullable()->after('id');
            $table->index('dosen_id');
            $table->foreign('dosen_id')->references('id')->on('dosens')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['dosen_id']);
            $table->dropIndex(['dosen_id']);
            $table->dropColumn('dosen_id');
        });
    }
};

