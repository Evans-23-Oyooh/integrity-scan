<?php

namespace App\Mail;

use App\Models\Form;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FormResponseNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $form;
    public $responses;
    public $respondentEmail;

    public function __construct(Form $form, array $responses, $respondentEmail = null)
    {
        $this->form = $form;
        $this->responses = $responses;
        $this->respondentEmail = $respondentEmail;
    }

    public function build()
    {
        return $this->subject('New Form Response - ' . $this->form->title)
                    ->view('emails.form-response-notification');
    }
}
