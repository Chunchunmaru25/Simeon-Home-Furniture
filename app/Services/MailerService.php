<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Mail\GenericMail;
use Illuminate\Support\Facades\Log;
use Exception;

class MailerService
{
    public static function send(
        $to,
        $subject,
        $title,
        $message,
        $link = null,
        $BtnTxt = null
    ) {
        try {

            Mail::to($to)->send(
                new GenericMail(
                    $subject,
                    $title,
                    $message,
                    $link,
                    $BtnTxt
                )
            );

            return true;

        } catch (Exception $e) {
            Log::error('Mail Error: ' . $e->getMessage());
            return false;
        }
    }
}
