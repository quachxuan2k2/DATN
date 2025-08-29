<?php

namespace App\Forms\Components;

use Awcodes\Curator\Actions\MediaAction;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\View;

class CkEditor extends Field
{
    protected string $view = 'forms.components.ck-editor';

    public function setUp(): void
    {
        parent::setUp();
        $this->registerActions([
            fn($component) => $component->getPickerAction(),
        ]);
    }

    public function getPickerAction(): Action
    {
        return Action::make('open_curator_picker')
            ->label('Thêm phương tiện')
            ->button()
            ->modalWidth('screen')
            ->modalFooterActions(fn() => [])
            ->modalHeading(__('curator::views.panel.heading'))
            ->modalContent(static function ($component) {
                return View::make('curator::components.actions.picker-action', [
                    'acceptedFileTypes' => ['application/pdf'],
                    'directory' => config('curator.directory'),
                    'diskName' => config('curator.disk'),
                    'imageCropAspectRatio' => null,
                    'imageResizeMode' => null,
                    'imageResizeTargetWidth' => null,
                    'imageResizeTargetHeight' => null,
                    'isLimitedToDirectory' => false,
                    'isMultiple' => false,
                    'maxItems' => 1,
                    'maxSize' => config('curator.max_size'),
                    'maxWidth' => null,
                    'minSize' => config('curator.min_size'),
                    'modalId' => $component->getLivewire()->getId() . '-form-component-action',
                    'pathGenerator' => config('curator.path_generator'),
                    'rules' => null,
                    'selected' => [],
                    'shouldPreserveFilenames' => config('curator.should_preserve_filenames'),
                    'statePath' => $component->getStatePath(),
                    'types' => ['application/pdf'],
                    'visibility' => config('curator.visibility'),
                ]);
            });
    }
}
