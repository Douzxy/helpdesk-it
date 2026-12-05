<?php

namespace App\Settings;

class MailSettings extends Settings
{
    public ?string $mailer = 'log';

    public ?string $smtp_scheme = null;

    public ?string $smtp_host = null;

    public ?int $smtp_port = null;

    public ?string $smtp_username = null;

    public ?string $smtp_password = null;

    public ?string $smtp_localdomain = null;

    public ?string $sendmail_path = null;

    public ?string $from_address = null;

    public ?string $from_name = null;

    public static function group(): string
    {
        return 'mail';
    }
}
