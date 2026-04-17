<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanGuestAccounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'guests:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Anonymize guest accounts older than 50 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredGuests = \App\Models\User::where('is_guest', true)
            ->where('is_active', true)
            ->where('created_at', '<', now()->subDays(50))
            ->get();

        $count = $expiredGuests->count();

        foreach ($expiredGuests as $user) {
            $user->update([
                'is_active' => false,
                'name' => 'Alumni Guest',
                'phone' => null,
                'institution' => null,
                'email' => 'expired_' . $user->email,
            ]);
        }

        $this->info("Successfully anonymized {$count} guest accounts.");
    }
}
