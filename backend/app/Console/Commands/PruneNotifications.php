<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotificationService;

class PruneNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:prune';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete notifications older than 7 days and check for upcoming deadline alerts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Pruning old notifications...');
        $deleted = NotificationService::pruneOldNotifications();
        $this->info("Deleted old notifications.");

        $this->info('Checking for upcoming deadline alerts...');
        NotificationService::checkDeadlineAlerts();
        $this->info('Deadline alert check complete.');

        $this->info('Notifications maintenance completed!');
    }
}
