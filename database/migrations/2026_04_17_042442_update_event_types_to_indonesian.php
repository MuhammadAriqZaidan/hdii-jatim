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
        // Change enum column to include new values
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE events MODIFY COLUMN type ENUM('activity', 'competition', 'kegiatan', 'kompetisi')");

        \Illuminate\Support\Facades\DB::table('events')
            ->where('type', 'activity')
            ->update(['type' => 'kegiatan']);

        \Illuminate\Support\Facades\DB::table('events')
            ->where('type', 'competition')
            ->update(['type' => 'kompetisi']);

        // Clean up enum to only include new values
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE events MODIFY COLUMN type ENUM('kegiatan', 'kompetisi')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore old values in enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE events MODIFY COLUMN type ENUM('activity', 'competition', 'kegiatan', 'kompetisi')");

        \Illuminate\Support\Facades\DB::table('events')
            ->where('type', 'kegiatan')
            ->update(['type' => 'activity']);

        \Illuminate\Support\Facades\DB::table('events')
            ->where('type', 'kompetisi')
            ->update(['type' => 'competition']);

        // Restore original enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE events MODIFY COLUMN type ENUM('activity', 'competition')");
    }
};
