<?php

namespace App\Mail;

class RequestServiceMail extends SiteMailable
{
    protected function subjectLine(): string
    {
        return 'Request Service Mail';
    }

    protected function viewName(): string
    {
        return 'emails.requestservice';
    }
}
