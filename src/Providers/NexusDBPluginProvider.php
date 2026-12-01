<?php

namespace FrostProof\NexusDB\Providers;

use App\Enums\HeaderActionPosition;
use App\Enums\SubuserPermission;
use App\Filament\Server\Resources\Databases\Pages\ListDatabases;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;

class NexusDBPluginProvider extends ServiceProvider
{
    public function register(): void
    {
        ListDatabases::registerCustomHeaderActions(
            HeaderActionPosition::After,
            Action::make('nexusdb_open_phpmyadmin')
                ->label('Open phpMyAdmin')
                ->icon('tabler-external-link')
                ->color('gray')
                ->url(function (): ?string {
                    $baseUrl = trim((string) config('nexusdb.phpmyadmin_url', ''));

                    if ($baseUrl === '') {
                        return null;
                    }

                    $server = Filament::getTenant();
                    if (!$server) {
                        return $baseUrl;
                    }

                    // phpMyAdmin supports the "db" query parameter to open a
                    // selected database. Only the first assigned database is
                    // preselected; customers can choose other assigned databases
                    // from phpMyAdmin's database selector.
                    $database = $server->databases()
                        ->orderBy('id')
                        ->value('database');

                    if (!$database) {
                        return $baseUrl;
                    }

                    $separator = str_contains($baseUrl, '?') ? '&' : '?';

                    return $baseUrl . $separator . http_build_query(['db' => $database]);
                })
                ->openUrlInNewTab()
                ->visible(function (): bool {
                    $server = Filament::getTenant();

                    return filled(config('nexusdb.phpmyadmin_url'))
                        && $server !== null
                        && (bool) user()?->can(SubuserPermission::DatabaseRead, $server);
                })
        );
    }

    public function boot(): void
    {
    }
}
