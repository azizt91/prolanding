<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSiteSetting extends CreateRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Map virtual fields to actual model attribute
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
