<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VoiceCardResource\Pages;
use App\Models\VoiceCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VoiceCardResource extends Resource
{
    protected static ?string $model = VoiceCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationLabel = 'Voices';

    protected static ?string $modelLabel = 'Feedback Collector';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Textarea::make('comment')->label('Comment')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('score')->label('Score')->numeric(),
                Forms\Components\TextInput::make('page')->label('Page')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('comment')->label('Comment')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('score')->label('Score')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('page')->label('Page')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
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
