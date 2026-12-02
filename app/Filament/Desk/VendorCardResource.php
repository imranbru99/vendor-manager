<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VendorCardResource\Pages;
use App\Models\VendorCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VendorCardResource extends Resource
{
    protected static ?string $model = VendorCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Vendors';

    protected static ?string $modelLabel = 'Vendor Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('vendor')->label('Vendor')->required()->maxLength(180),
                Forms\Components\TextInput::make('supplies')->label('Supplies')->required()->maxLength(180),
                Forms\Components\TextInput::make('terms_days')->label('Terms days')->numeric(),
                Forms\Components\Toggle::make('active')->label('Active'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vendor')->label('Vendor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('supplies')->label('Supplies')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('terms_days')->label('Terms days')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active')->label('Active')->boolean(),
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
