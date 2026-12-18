<?php

namespace App\Console\Commands;

use App\Support\WebPush\WebPushCrypto;
use Illuminate\Console\Command;

class GenerateVapidKeys extends Command
{
    protected $signature = 'webpush:vapid';

    protected $description = 'Print a new VAPID key pair for dashboard browser alerts (add it to .env once)';

    public function handle(): int
    {
        if (config('webpush.public_key')) {
            $this->warn('VAPID keys are already set. Replacing them turns alerts off in every browser until each user turns them on again.');
        }

        $keys = WebPushCrypto::createVapidKeys();

        $this->line('Add these to .env, then run php artisan config:cache:');
        $this->newLine();
        $this->line('VAPID_PUBLIC_KEY=' . $keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY=' . $keys['privateKey']);

        return self::SUCCESS;
    }
}
