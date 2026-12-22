<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VillageStatusResource\Pages;
use App\Models\VillageStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VillageStatusResource extends Resource
{
    protected static ?string $model = VillageStatus::class;

    protected static ?string $navigationIcon = 'heroicon-o-signal';

    protected static ?string $navigationGroup = 'Оформление';

    protected static ?string $modelLabel = 'строка';

    protected static ?string $pluralModelLabel = 'Шаманка сегодня';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Что')->required()->maxLength(100)->placeholder('Лыжня'),
            Forms\Components\TextInput::make('value')->label('Сейчас')->maxLength(100)->placeholder('Открыта, 3 км')
                ->helperText('Пусто — на сайте будет «Уточняется».'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Что'),
                Tables\Columns\TextInputColumn::make('value')->label('Сейчас')->rules(['nullable', 'max:100']),
                Tables\Columns\TextColumn::make('updated_at')->label('Обновлено')->dateTime('d.m.Y H:i', config('app.site_timezone')),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageVillageStatuses::route('/')];
    }
}
