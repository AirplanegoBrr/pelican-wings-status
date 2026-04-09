<?php

namespace AirplaneGobrr\WingsStatus;

use App\Contracts\Plugins\HasPluginSettings;
use App\Traits\EnvironmentWriterTrait;
use Filament\Contracts\Plugin;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Panel;

class WingsStatusPlugin implements HasPluginSettings, Plugin
{
    use EnvironmentWriterTrait;

    public function getId(): string
    {
        return 'wings-status';
    }

    public function register(Panel $panel): void {}

    public function boot(Panel $panel): void {}

    public function getSettingsForm(): array
    {
        return [
            Toggle::make('show_node_name')
                ->label('Show Node Name')
                ->hintIcon('tabler-question-mark')
                ->hintIconTooltip('Include the node\'s display name in the response.')
                ->inline(false)
                ->default(fn () => config('wings-status.show_node_name')),

            Toggle::make('show_node_fqdn')
                ->label('Show Node FQDN')
                ->hintIcon('tabler-question-mark')
                ->hintIconTooltip('Include the node\'s fully qualified domain name (e.g. wings.example.com) in the response.')
                ->inline(false)
                ->default(fn () => config('wings-status.show_node_fqdn')),

            Toggle::make('show_version')
                ->label('Show Wings Version')
                ->hintIcon('tabler-question-mark')
                ->hintIconTooltip('Include the Wings daemon version in the response.')
                ->inline(false)
                ->default(fn () => config('wings-status.show_version')),

            Toggle::make('show_system_info')
                ->label('Show System Info')
                ->hintIcon('tabler-question-mark')
                ->hintIconTooltip('Include OS, architecture, CPU threads, and kernel version reported by Wings.')
                ->inline(false)
                ->default(fn () => config('wings-status.show_system_info')),

            Toggle::make('show_response_time')
                ->label('Show Response Time')
                ->hintIcon('tabler-question-mark')
                ->hintIconTooltip('Include how long Wings took to respond, in milliseconds.')
                ->inline(false)
                ->default(fn () => config('wings-status.show_response_time')),
        ];
    }

    public function saveSettings(array $data): void
    {
        $this->writeToEnvironment([
            'WINGS_STATUS_SHOW_NODE_NAME' => $data['show_node_name'] ? 'true' : 'false',
            'WINGS_STATUS_SHOW_NODE_FQDN' => $data['show_node_fqdn'] ? 'true' : 'false',
            'WINGS_STATUS_SHOW_VERSION' => $data['show_version'] ? 'true' : 'false',
            'WINGS_STATUS_SHOW_SYSTEM_INFO' => $data['show_system_info'] ? 'true' : 'false',
            'WINGS_STATUS_SHOW_RESPONSE_TIME' => $data['show_response_time'] ? 'true' : 'false',
        ]);

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}
