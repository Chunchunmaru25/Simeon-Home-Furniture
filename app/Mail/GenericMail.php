<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GenericMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $title;
    public $body;
    public $buttonText;
    public $buttonUrl;

    public function __construct($subjectText, $title, $body, $buttonText = null, $buttonUrl = null)
    {
        $this->subjectText = $subjectText;
        $this->title = $title;
        $this->body = $body;
        $this->buttonText = $buttonText;
        $this->buttonUrl = $buttonUrl;
    }

    public function build()
    {
        return $this->subject($this->subjectText)
                    ->view('layouts.email.generic')
                    ->with([
                        'heroTitle'  => $this->title,
                        'body'       => $this->body,
                        'buttonText' => $this->buttonText,
                        'buttonUrl'  => $this->buttonUrl,
                    ]);
    }
}
