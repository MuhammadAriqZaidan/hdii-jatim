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
            $table->boolean('is_default_password')->default(true);
            $table->boolean('is_paid')->default(false);
            $table->string('registration_step')->nullable();
            
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->string('membership_type')->nullable();
            $table->string('education')->nullable();
            $table->text('experience')->nullable();
            $table->string('portfolio_link')->nullable();
            $table->string('doc_link')->nullable();
            $table->text('extra_message')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_default_password',
                'is_paid',
                'registration_step',
                'phone',
                'city',
                'membership_type',
                'education',
                'experience',
                'portfolio_link',
                'doc_link',
                'extra_message'
            ]);
        });
    }
};
