<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ChildStoryResource\Pages;
use App\Models\ChildStory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChildStoryResource extends Resource
{
    protected static ?string $model = ChildStory::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Stories';

    protected static ?string $modelLabel = 'Christian Kids Stories';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('story_title')->label('Story')->required()->maxLength(180),
                Forms\Components\DatePicker::make('told_on')->label('Told'),
                Forms\Components\TextInput::make('moral_line')->label('Moral')->required()->maxLength(180),
                Forms\Components\Select::make('age_band')->label('Age')->options(['3to5' => '3To5', '6to8' => '6To8', '9to12' => '9To12'])->required(),
                Forms\Components\Toggle::make('told')->label('Told this month'),
                Forms\Components\TextInput::make('teller')->label('Teller')->required()->maxLength(180),
                Forms\Components\Textarea::make('script')->label('Script')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('story_title')->label('Story')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('told_on')->label('Told')->date()->sortable(),
                Tables\Columns\TextColumn::make('moral_line')->label('Moral')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('age_band')->label('Age')->badge()->searchable(),
                Tables\Columns\IconColumn::make('told')->label('Told this month')->boolean(),
                Tables\Columns\TextColumn::make('teller')->label('Teller')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('script')->label('Script')->limit(40)->toggleable(),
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
