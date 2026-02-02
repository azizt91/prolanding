<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterInfoResource\Pages;
use App\Filament\Resources\FooterInfoResource\RelationManagers;
use App\Models\FooterInfo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FooterInfoResource extends Resource
{
    protected static ?string $model = FooterInfo::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3-bottom-left';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('company_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('address')
                    ->maxLength(65535),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\Section::make('Social Media')->schema([
                    Forms\Components\Repeater::make('social_media')
                        ->schema([
                            Forms\Components\FileUpload::make('icon')
                                ->label('Icon (SVG/PNG)')
                                ->image()
                                ->directory('social-icons')
                                ->required(),
                            Forms\Components\TextInput::make('platform')
                                ->label('Platform Name')
                                ->required(),
                            Forms\Components\TextInput::make('url')
                                ->label('Link URL')
                                ->url()
                                ->required(),
                        ])
                        ->columns(3)
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('updated_at')->dateTime(),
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
            'index' => Pages\ListFooterInfos::route('/'),
            'create' => Pages\CreateFooterInfo::route('/create'),
            'edit' => Pages\EditFooterInfo::route('/{record}/edit'),
        ];
    }
}
