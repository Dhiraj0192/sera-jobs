<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactSubmission extends Mailable
{
    use Queueable, SerializesModels;

    protected $setting;
    public $name, $email, $phone, $title, $body;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($setting, $request)
    {
        $this->setting = $setting;
        $this->name = $request->name;
        $this->email = $request->email;
        $this->phone = $request->phone;
        $this->title = $request->subject;
        $this->body = $request->message;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->setting->site_name . ': New Message From Visitor';

        return $this->view('email.contact', ['name' => $this->name, 'email' => $this->email, 'phone' => $this->phone, 'title' => $this->title, 'body' => $this->body])->subject($subject);
    }
}
