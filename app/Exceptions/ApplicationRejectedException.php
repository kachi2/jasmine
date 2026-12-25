<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * A job application was refused. The message is safe to show to the applicant.
 */
class ApplicationRejectedException extends RuntimeException
{
    public static function alreadyApplied(): self
    {
        return new self('You have previously applied for this job, our team will contact you as soon as possible');
    }

    public static function jobExpired(): self
    {
        return new self('Employer no longer accepting applicants');
    }

    public static function unsupportedFile(): self
    {
        return new self('File Type not accepted, Only PDF and DOC files are accepts');
    }
}
