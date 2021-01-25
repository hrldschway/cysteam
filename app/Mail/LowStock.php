<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LowStock extends Mailable
{
    use Queueable, SerializesModels;

    public $medicines;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($medicines)
    {
        $this->medicines = $medicines;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
                ->subject('Low Stock Monitoring')
                ->from('info@sprintydigital.com')
                ->markdown('emails.LowStock');
    }
}
