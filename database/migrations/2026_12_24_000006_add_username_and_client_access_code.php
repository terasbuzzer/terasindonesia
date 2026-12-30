<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 60)->unique()->nullable()->after('name');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('access_code', 20)->unique()->nullable()->after('notes');
            $table->timestamp('access_code_generated_at')->nullable()->after('access_code');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['access_code', 'access_code_generated_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};
