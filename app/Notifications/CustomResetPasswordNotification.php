<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CustomResetPasswordNotification extends Notification
{
    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $actionUrl = url(config('app.url') . route('password.reset', $this->token, false));
        $email = $notifiable->email;

        DB::table('password_resets')->insert([
            'email' => $email,
            'token' => $this->token,
            'created_at' => Carbon::now(),
        ]);
        
        return (new MailMessage)
            ->subject('Redefinir senha') 
            ->view('email.reset', ['actionUrl' => $actionUrl]);
    }
}
