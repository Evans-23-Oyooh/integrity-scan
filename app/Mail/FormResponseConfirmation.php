<?php

namespace App\Mail;

use App\Models\Form;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FormResponseConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $form;
    public $responses;

    public function __construct(Form $form, array $responses)
    {
        $this->form = $form;
        $this->responses = $responses;
    }

    public function build()
    {
        return $this->subject('Form Submission Confirmation - ' . $this->form->title)
                    ->view('emails.form-response-confirmation');
    }
}
