<?php

namespace App\Support\LaravelSettings;

use Illuminate\Support\Facades\Schema;
use Spatie\LaravelSettings\SettingsRepositories\DatabaseSettingsRepository as SpatieDatabaseSettingsRepository;

class DatabaseSettingsRepository extends SpatieDatabaseSettingsRepository
{
    public function getPropertiesInGroup(string $group): array
    {
        try {
            $command = app(\Symfony\Component\Console\Input\ArgvInput::class)->getFirstArgument();
            if ($command && (
                str_starts_with($command, 'migrate') ||
                in_array($command, ['package:discover', 'filament:upgrade', 'key:generate', 'db:seed'])
            )) {
                return [];
            }

            return parent::getPropertiesInGroup($group);
        } catch (\Throwable $e) {
            return [];
        }
    }
}
