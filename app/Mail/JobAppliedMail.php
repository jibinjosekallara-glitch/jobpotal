<?php
namespace App\Mail;

use App\Models\Job;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobAppliedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $job;
    public $name;
    public $email;

    protected $jobId;

    public function __construct(int $jobId, string $name, string $email)
    {
        $this->jobId = $jobId;
        $this->name  = $name;
        $this->email = $email;
    }

    public function build()
    {
        $this->job = Job::findOrFail($this->jobId);

        return $this->subject('New Job Application Received')
                    ->view('emails.job_applied');
    }
}
