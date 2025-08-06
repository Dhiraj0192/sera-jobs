<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GuestCvUpload extends Mailable
{
    use Queueable, SerializesModels;

    public $setting, $model;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($setting, $model)
    {
        $this->setting = $setting;
        $this->model = $model;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->setting->site_name . ': CV Uploaded By Visitor';

        return $this->view('email.cv-uploaded', ['setting' => $this->setting, 'model' => $this->model])->subject($subject);
    }
}
