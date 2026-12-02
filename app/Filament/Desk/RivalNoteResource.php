<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RivalNoteResource\Pages;
use App\Models\RivalNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RivalNoteResource extends Resource
{
    protected static ?string $model = RivalNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-eye';

    protected static ?string $navigationLabel = 'Rivals';

    protected static ?string $modelLabel = 'Competitor Watch';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('rival')->label('Rival')->required()->maxLength(180),
                Forms\Components\Textarea::make('changed')->label('Changed')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\Toggle::make('matters')->label('Matters'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rival')->label('Rival')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('changed')->label('Changed')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('matters')->label('Matters')->boolean(),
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
