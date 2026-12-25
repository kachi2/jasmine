<?php

namespace App\Mail;

class ContactUs extends SiteMailable
{
    protected function subjectLine(): string
    {
        return 'Contact Form submitted';
    }

    protected function viewName(): string
    {
        return 'emails.contact-us';
    }
}
