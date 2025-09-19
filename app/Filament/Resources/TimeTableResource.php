<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimeTableResource\Pages;
use App\Filament\Resources\TimeTableResource\RelationManagers;
use App\Models\TimeTable;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TimeTableResource extends Resource
{
    protected static ?string $model = TimeTable::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serial_no')->label('No.')->rowIndex(),
                TextColumn::make('day')->searchable()->sortable(),
                TextColumn::make('period')->searchable()->sortable()->numeric(),
                TextColumn::make('subject.name')->searchable()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),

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
            'index' => Pages\ListTimeTables::route('/'),
            'create' => Pages\CreateTimeTable::route('/create'),
            'edit' => Pages\EditTimeTable::route('/{record}/edit'),
        ];
    }
}
