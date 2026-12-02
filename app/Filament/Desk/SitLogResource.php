<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SitLogResource\Pages;
use App\Models\SitLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SitLogResource extends Resource
{
    protected static ?string $model = SitLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Progress';

    protected static ?string $modelLabel = 'Meditation Progress';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('week_label')->label('Week')->required()->maxLength(180),
                Forms\Components\DatePicker::make('week_of')->label('Week of'),
                Forms\Components\TextInput::make('total_minutes')->label('Minutes')->numeric(),
                Forms\Components\TextInput::make('sits')->label('Sits')->numeric(),
                Forms\Components\Select::make('hindrance')->label('Hindrance')->options(['desire' => 'Desire', 'aversion' => 'Aversion', 'sloth' => 'Sloth', 'restlessness' => 'Restlessness', 'doubt' => 'Doubt', 'none' => 'None'])->required(),
                Forms\Components\Toggle::make('retreat_week')->label('Retreat week'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_label')->label('Week')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('week_of')->label('Week of')->date()->sortable(),
                Tables\Columns\TextColumn::make('total_minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sits')->label('Sits')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hindrance')->label('Hindrance')->badge()->searchable(),
                Tables\Columns\IconColumn::make('retreat_week')->label('Retreat week')->boolean(),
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
