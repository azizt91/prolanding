<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSectionResource\Pages;
use App\Filament\Resources\HeroSectionResource\RelationManagers;
use App\Models\HeroSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HeroSectionResource extends Resource
{
    protected static ?string $model = HeroSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('headline')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('subheadline')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('background_image')
                    ->image()
                    ->directory('hero')
                    ->required(),
                Forms\Components\FileUpload::make('background_video')
                    ->acceptedFileTypes(['video/mp4'])
                    ->directory('hero')
                    ->columnSpanFull(),
                Forms\Components\Section::make('CTA Buttons')->schema([
                    Forms\Components\TextInput::make('cta_1_text')->label('CTA 1 Text'),
                    Forms\Components\TextInput::make('cta_1_link')->label('CTA 1 Link'),
                    Forms\Components\TextInput::make('cta_2_text')->label('CTA 2 Text'),
                    Forms\Components\TextInput::make('cta_2_link')->label('CTA 2 Link'),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('background_image'),
                Tables\Columns\TextColumn::make('headline')->searchable(),
                Tables\Columns\TextColumn::make('subheadline'),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListHeroSections::route('/'),
            'create' => Pages\CreateHeroSection::route('/create'),
            'edit' => Pages\EditHeroSection::route('/{record}/edit'),
        ];
    }
}
