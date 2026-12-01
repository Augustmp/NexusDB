<?php

namespace FrostProof\NexusDB;

use App\Contracts\Plugins\HasPluginSettings;
use App\Traits\EnvironmentWriterTrait;
use Filament\Contracts\Plugin;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Panel;

class NexusDBPlugin implements HasPluginSettings, Plugin
{
    use EnvironmentWriterTrait;

    public function getId(): string
    {
        return 'nexusdb';
    }

    public function register(Panel $panel): void
    {
        // NexusDB extends Pelican's native Database page through its supported
        // custom-header-action extension point. No core files are modified.
    }

    public function boot(Panel $panel): void
    {
    }

    public function getSettingsFormData(): array
    {
        return config('nexusdb', []);
    }

    public function getSettingsForm(): array
    {
        return [
            TextInput::make('phpmyadmin_url')
                ->label('phpMyAdmin URL')
                ->placeholder('https://db.example.com/')
                ->url()
                ->maxLength(2048)
                ->helperText('The phpMyAdmin base URL for this hosting provider. Use HTTPS. Leave blank to hide the customer shortcut.')
                ->columnSpanFull(),
        ];
    }

    public function saveSettings(array $data): void
    {
        $url = trim((string) ($data['phpmyadmin_url'] ?? ''));

        if ($url !== '') {
            $parts = parse_url($url);

            if (
                $parts === false ||
                !isset($parts['scheme'], $parts['host']) ||
                !in_array(strtolower($parts['scheme']), ['https', 'http'], true) ||
                isset($parts['user']) ||
                isset($parts['pass'])
            ) {
                Notification::make()
                    ->title('Invalid phpMyAdmin URL')
                    ->body('Enter a complete HTTP or HTTPS URL without embedded credentials.')
                    ->danger()
                    ->send();

                return;
            }

            $url = rtrim($url, '/') . '/';
        }

        $this->writeToEnvironment([
            'NEXUSDB_PHPMYADMIN_URL' => $url,
        ]);

        Notification::make()
            ->title('NexusDB settings saved')
            ->success()
            ->send();
    }
}
