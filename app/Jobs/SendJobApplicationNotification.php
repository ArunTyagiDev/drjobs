<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendJobApplicationNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $jobId,
        public ?int $userId,
        public ?string $applicantEmail = null,
    ) {}

    public function handle(): void
    {
        Log::info('Job application processed', [
            'job_id' => $this->jobId,
            'user_id' => $this->userId,
            'email' => $this->applicantEmail,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }
}


