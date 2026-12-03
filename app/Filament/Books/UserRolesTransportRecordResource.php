<?php

namespace App\Filament\Books;

use App\Filament\Books\UserRolesTransportRecordResource\Pages;
use App\Models\UserRolesTransportRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserRolesTransportRecordResource extends Resource
{
    protected static ?string $model = UserRolesTransportRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'User Roles Transport';

    protected static ?string $modelLabel = 'User Roles Transport';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('unit_code')->label('Unit')->required()->maxLength(180),
                Forms\Components\TextInput::make('plate_no')->label('Plate')->required()->maxLength(180),
                Forms\Components\Toggle::make('delivered')->label('Delivered'),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('unit_code')->label('Unit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('plate_no')->label('Plate')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('delivered')->label('Delivered')->boolean(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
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
