<?php

namespace App\Mail;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BlogPostNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $post;
    public $user;

    public function __construct(BlogPost $post, User $user)
    {
        $this->post = $post;
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('New Post: ' . $this->post->title . ' - IntegrityScan')
                    ->view('emails.blog-post-notification');
    }
}
