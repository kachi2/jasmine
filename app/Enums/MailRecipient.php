<?php

namespace App\Enums;

/**
 * Company inboxes that receive mail from the site.
 */
enum MailRecipient: string
{
    case Applications = 'info@greatjasmine.com.ng';
    case Enquiries = 'contact@greatjasmine.com.ng';
    case LoginCodes = 'c.okoli@greatjasmine.com.ng';
}
