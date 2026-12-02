<?php

namespace App\Filament\Desk;

use App\Filament\Desk\NitnemMarkResource\Pages;
use App\Models\NitnemMark;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NitnemMarkResource extends Resource
{
    protected static ?string $model = NitnemMark::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Nitnem';

    protected static ?string $modelLabel = 'Sikh Prayer Reminder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('bani_label')->label('Bani')->required()->maxLength(180),
                Forms\Components\DatePicker::make('kept_on')->label('Day'),
                Forms\Components\Select::make('bani_name')->label('Bani')->options(['japji' => 'Japji', 'jaap' => 'Jaap', 'tav_prasad' => 'Tav Prasad', 'rehras' => 'Rehras', 'sohila' => 'Sohila', 'anand' => 'Anand'])->required(),
                Forms\Components\Toggle::make('finished')->label('Finished'),
                Forms\Components\TextInput::make('place_name')->label('Place')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bani_label')->label('Bani')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kept_on')->label('Day')->date()->sortable(),
                Tables\Columns\TextColumn::make('bani_name')->label('Bani')->badge()->searchable(),
                Tables\Columns\IconColumn::make('finished')->label('Finished')->boolean(),
                Tables\Columns\TextColumn::make('place_name')->label('Place')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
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
