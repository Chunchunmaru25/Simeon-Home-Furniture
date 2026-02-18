<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GenericMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $Subject;
    public $Title;
    public $Message;
    public $Link;
    public $BtnTxt;

    public function __construct($Subject, $Title, $Message, $Link = null, $BtnTxt = null)
    {
        $this->Subject = $Subject;
        $this->Title = $Title;
        $this->Message = $Message;
        $this->Link = $Link;
        $this->BtnTxt = $BtnTxt;
    }

    public function build()
    {
        return $this->subject($this->Subject)
                    ->view('layouts.email.generic')
                    ->with([
                        'Title'  => $this->Title,
                        'Message' => $this->Message,
                        'Link' => $this->Link,
                        'BtnTxt' => $this->BtnTxt,
                    ]);

    }
}
