<?php

namespace App\Mail;

class SendClientEmail extends SiteMailable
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
