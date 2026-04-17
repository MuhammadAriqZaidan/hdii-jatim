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
            $table->string('sponsor_package')->nullable();
            $table->string('sponsor_logo_path')->nullable();
            $table->string('sponsor_promo_link')->nullable();
            $table->timestamp('sponsor_active_until')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'sponsor_package',
                'sponsor_logo_path',
                'sponsor_promo_link',
                'sponsor_active_until'
            ]);
        });
    }
};
