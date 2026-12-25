<?php

namespace App\Mail;

class Check2faMail extends SiteMailable
{
    protected function subjectLine(): string
    {
        return $this->data['subject'];
    }

    protected function viewName(): string
    {
        return 'emails.check2fa';
    }
}
