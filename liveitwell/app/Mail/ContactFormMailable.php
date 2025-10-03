<?php
namespace App\Mail;


use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class ContactFormMailable extends Mailable
{
use Queueable, SerializesModels;


public $data;


public function __construct($data)
{
$this->data = $data;
}


public function build()
{
return $this->subject('New contact form message')
->view('emails.contact')
->with('data', $this->data);
}
}