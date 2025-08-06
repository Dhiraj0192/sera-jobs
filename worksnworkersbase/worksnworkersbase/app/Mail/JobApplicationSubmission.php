<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobApplicationSubmission extends Mailable
{
    use Queueable, SerializesModels;

    public $setting, $candidate, $employer, $job, $jobApplication;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($setting, $candidate, $employer, $job, $jobApplication)
    {
        $this->setting = $setting;
        $this->candidate = $candidate;
        $this->employer = $employer;
        $this->job = $job;
        $this->jobApplication = $jobApplication;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->setting->site_name . ': New Job Application';

        return $this->view('email.job-application', ['setting' => $this->setting, 'candidate' => $this->candidate, 'employer' => $this->employer, 'job' => $this->job, 'jobApplication' => $this->jobApplication])->subject($subject);
    }
}
