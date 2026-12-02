<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ApiCallResource\Pages;
use App\Models\ApiCall;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApiCallResource extends Resource
{
    protected static ?string $model = ApiCall::class;

    protected static ?string $navigationIcon = 'heroicon-o-command-line';

    protected static ?string $navigationLabel = 'API log';

    protected static ?string $modelLabel = 'API Logger';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('path')->label('Path')->required()->maxLength(180),
                Forms\Components\TextInput::make('status_code')->label('Status')->numeric(),
                Forms\Components\TextInput::make('ms')->label('Milliseconds')->numeric(),
                Forms\Components\DateTimePicker::make('at')->label('When'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('path')->label('Path')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('status_code')->label('Status')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('ms')->label('Milliseconds')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('at')->label('When')->date()->sortable(),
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
