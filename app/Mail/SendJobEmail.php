<?php

namespace App\Mail;

class SendJobEmail extends SiteMailable
{
    protected function subjectLine(): string
    {
        return $this->data['subject'];
    }

    protected function viewName(): string
    {
        return 'emails.clientJobEmail';
    }
}
