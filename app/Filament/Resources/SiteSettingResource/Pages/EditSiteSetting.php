<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Map actual model attribute to virtual fields for display
        if (($data['key'] ?? '') === 'logo') {
            $data['image_value'] = $data['value'];
        } else {
            $data['text_value'] = $data['value'];
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Map virtual fields back to actual model attribute for saving
        if (($data['key'] ?? '') === 'logo') {
            $data['value'] = $data['image_value'] ?? null;
        } else {
            $data['value'] = $data['text_value'] ?? null;
        }

        // Clean up virtual fields
        unset($data['image_value']);
        unset($data['text_value']);

        return $data;
    }
}
