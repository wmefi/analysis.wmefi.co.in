<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentMail extends Mailable {

    use Queueable,SerializesModels;

protected $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($user,$utr) {
        $this->user = $user;
        $this->utr = $utr;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() {
        
        return $this->subject("Thank you for participation in Survey – UTR No. ".$this->utr)
                    ->view('mails.paymentMail')
                    ->with('user', $this->user);
    }

}
