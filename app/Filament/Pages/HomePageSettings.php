<?php

namespace App\Filament\Pages;

use App\Models\PostType;
use App\Models\Settings\HomePageSettings as HomePageSettingsModel;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;

class HomePageSettings extends Page
{
    use InteractsWithFormActions;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $title = 'Trang chủ';
    protected static ?string $navigationGroup = 'Cài đặt';
    protected static string $view = 'filament.pages.home-page-settings';
    public ?array $data = [];
    public function mount(): void
    {
        $this->fillForm();
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return $data;
    }

    protected function fillForm(): void
    {
        $this->callHook('beforeFill');

        $data = $this->mutateFormDataBeforeFill(
            HomePageSettingsModel::all()->mapWithKeys(function ($item, int $key) {
                return [$item['name'] => $item['payload']];
            })->toArray()
        );

        $this->form->fill($data);

        $this->callHook('afterFill');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $data;
    }

    public function save(): void
    {
        try {
            $this->callHook('beforeValidate');

            $data = $this->form->getState();

            $this->callHook('afterValidate');

            $data = $this->mutateFormDataBeforeSave($data);

            $this->callHook('beforeSave');
            foreach ($data as $key => $payload) {
                HomePageSettingsModel::set($key, $payload);
            }

            $this->callHook('afterSave');
        } catch (Halt $exception) {
            return;
        }

        $this->getSavedNotification()?->send();
    }
    public function getSavedNotification(): ?Notification
    {
        $title = $this->getSavedNotificationTitle();

        if (blank($title)) {
            return null;
        }

        return Notification::make()
            ->success()
            ->title($title);
    }

    public function getSavedNotificationTitle(): ?string
    {
        return 'Đã lưu thông tin';
    }

    /**
     * @deprecated Use `getSavedNotificationTitle()` instead.
     */
    protected function getSavedNotificationMessage(): ?string
    {
        return null;
    }

    public function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
        ];
    }

    public function getSaveFormAction(): Action
    {
        return Action::make('save')
            ->label('Lưu cài đặt')
            ->submit('save')
            ->keyBindings(['mod+s']);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Section::make([
                Repeater::make('banners')->schema([
                    CuratorPicker::make('cover')
                        ->label('Ảnh bìa')->inlineLabel()->required(),
                ])->label('Ảnh bìa')->hiddenLabel(true)->grid(4),
            ])->collapsible()->collapsed(true)->heading('Ảnh bìa'), 
            Section::make([
                Repeater::make('imageAll')->schema([
                    CuratorPicker::make('cover')
                        ->label('Ảnh giới thiệu')->inlineLabel()->required(),
                ])->label('Ảnh giới thiệu')->hiddenLabel(true)->grid(1)->maxItems(1),
            ])->collapsible()->collapsed(true)->heading('Ảnh giới thiệu'),       
        ])->statePath('data');
    }

    public function getRedirectUrl(): ?string
    {
        return null;
    }
}
