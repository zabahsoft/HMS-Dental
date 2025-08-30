<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use Illuminate\Console\Command;

class MarkAbsentAppointments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:mark-absent-appointments';

    /**
     * The console command description.
     *
     * @var string
     */
        protected $description = 'Mark missed appointments as absent';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $updated = Appointment::where('status', 'scheduled')
            ->where('time', '<', now())
            ->update(['status' => 'cancel']);

        $this->info("Updated $updated appointments to 'absent'.");
    }
}
