<?php

namespace App\Filament\Pages;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;

class AccountPage extends Page implements HasForms
{
    use InteractsWithForms;
    public static ?string $title = 'Tài khoản';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    public ?array $data = [];

    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('update')
                ->color('primary')
                ->submit('Cập nhật'),
        ];
    }

    public function update()
    {
        auth()->user()->update(
            $this->form->getState()
        );
        Notification::make()
            ->title('Tài khoản đã được cập nhật!')
            ->success()
            ->send();
        return redirect()->route('filament.admin.auth.login');
    }
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Already used cast for password in User model
                TextInput::make('password')->label('Mật khẩu')
                    ->confirmed()->password(),
                TextInput::make('password_confirmation')->label("Xác nhận mật khẩu")->password(),
            ])->columns(2)
            ->statePath('data')
            ->model(auth()->user());
    }
    public function mount(): void
    {
        $this->form->fill(
            auth()->user()->attributesToArray()
        );
    }
    protected static string $view = 'filament.pages.account-page';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
