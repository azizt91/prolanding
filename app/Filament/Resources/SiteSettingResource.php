<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Filament\Resources\SiteSettingResource\RelationManagers;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('key')
                    ->required()
                    ->live(onBlur: true)
                    ->unique(ignoreRecord: true)
                    ->disabled(fn ($record) => $record !== null) // Disable key editing for existing records
                    ->maxLength(255),
                
                // Show FileUpload only for 'logo' key
                Forms\Components\FileUpload::make('image_value')
                    ->label('Logo Image')
                    ->image()
                    ->directory('settings')
                    ->visible(fn ($get, $record) => $record?->key === 'logo' || $get('key') === 'logo'),
                
                // Show Textarea for other keys
                Forms\Components\Textarea::make('text_value')
                    ->label('Setting Value')
                    ->rows(3)
                    ->visible(fn ($get, $record) => $record?->key !== 'logo' && $get('key') !== 'logo'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'logo' => 'Website Logo',
                        'site_title' => 'Nama Website',
                        'site_description' => 'Deskripsi Website',
                        default => ucwords(str_replace('_', ' ', $state)),
                    }),
                
                // Display Image for logo (computed state)
                Tables\Columns\ImageColumn::make('logo_preview')
                    ->label('Logo')
                    ->state(fn ($record) => $record->key === 'logo' ? $record->value : null)
                    ->placeholder(''), // Hide placeholder if null

                // Display Text for others (computed state)
                Tables\Columns\TextColumn::make('text_value')
                    ->label('Value')
                    ->state(fn ($record) => $record->key !== 'logo' ? $record->value : null)
                    ->limit(50)
                    ->placeholder(''),

                Tables\Columns\TextColumn::make('updated_at')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
