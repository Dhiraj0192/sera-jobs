<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobApplicationStatus extends Mailable
{
    use Queueable, SerializesModels;

    public $setting, $candidate, $job, $jobApplication;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($setting, $candidate, $job, $jobApplication)
    {
        $this->setting = $setting;
        $this->candidate = $candidate;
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
        $subject = $this->setting->site_name . ': Job Application ';
        if($this->jobApplication->status == 1){
            $subject .= 'Accepted';
            $statusText = 'Accepted';
        }elseif($this->jobApplication->status == 0){
            $subject .= 'Declined';
            $statusText = 'Declined';
        }

        return $this->view('email.job-application-status', [
                'statusText' => $statusText,
                'setting' => $this->setting,
                'candidate' => $this->candidate,
                'job' => $this->job,
                'jobApplication' => $this->jobApplication
            ])->subject($subject);
    }
}
