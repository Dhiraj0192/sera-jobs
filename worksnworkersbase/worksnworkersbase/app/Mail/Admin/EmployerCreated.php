<?php

namespace App\Mail\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmployerCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $setting, $user, $password;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($setting, $user, $password)
    {
        $this->setting = $setting;
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->setting->site_name . ': Employer Account Created';

        return $this->view('admin.email.employer-created', ['setting' => $this->setting, 'user' => $this->user, 'password' => $this->password])->subject($subject);
    }
}
