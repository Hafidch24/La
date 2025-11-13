<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class forgetPassword extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
     public $user;
     
    public function __construct($user)
    {
        $this->user = $user;
    }
    
    
    
    
     public function build()
    {
        return $this->markdown('email.for_mail')->subject(config('app.name').' - Forgot Password');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Forget Password',
        );
    }
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'email.for_mail',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
