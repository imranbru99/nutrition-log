<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PlateLogResource\Pages;
use App\Models\PlateLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlateLogResource extends Resource
{
    protected static ?string $model = PlateLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-cake';

    protected static ?string $navigationLabel = 'Plate';

    protected static ?string $modelLabel = 'Nutrition Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('meal')->label('Meal')->required()->maxLength(180),
                Forms\Components\TextInput::make('protein')->label('Protein')->required()->maxLength(180),
                Forms\Components\Toggle::make('plants')->label('Had plants'),
                Forms\Components\Toggle::make('home_cooked')->label('Cooked at home'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('meal')->label('Meal')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('protein')->label('Protein')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('plants')->label('Had plants')->boolean(),
                Tables\Columns\IconColumn::make('home_cooked')->label('Cooked at home')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
