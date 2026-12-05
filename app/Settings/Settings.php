<?php

namespace App\Settings;

use Spatie\LaravelSettings\Exceptions\MissingSettings;

abstract class Settings extends \Spatie\LaravelSettings\Settings
{
    abstract public static function group(): string;

    public function __get($name)
    {
        try {
            return parent::__get($name);
        } catch (\Throwable $e) {
            try {
                $command = app(\Symfony\Component\Console\Input\ArgvInput::class)->getFirstArgument();
                if (
                    app()->runningInConsole() ||
                    ($command && (str_starts_with($command, 'migrate') || in_array($command, ['package:discover', 'filament:upgrade', 'key:generate', 'db:seed'])))
                ) {
                    return '';
                }
            } catch (\Throwable $ignored) {
                return '';
            }

            throw $e;
        }
    }
}
