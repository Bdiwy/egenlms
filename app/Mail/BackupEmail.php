<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BackupEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    private $dbFile;

    public function __construct($dbFile)
    {
        $this->dbFile = $dbFile;
        $this->onQueue('default');
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            from: new Address(env('CLASS_REMINDER', 'no-reply@egensolve.com'), "Database Backup"),
            subject: 'System Backup',
        // replyTo: [
        //     new Address('taylor@example.com', 'Taylor Otwell'),
        // ],
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content() 
    {
        return new Content(
            view: 'management.emails.dbbackup',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [
            $this->dbFile,
        ];
    }
}
