<?php

namespace App\Filament\Resources\QuizResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Get;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $recordTitleAttribute = 'question';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('question')
                    ->required()
                    ->columnSpanFull()
                    ->rows(3)
                    ->placeholder('Enter the question text'),

                Forms\Components\TextInput::make('option_a')
                    ->required()
                    ->label('Option A')
                    ->placeholder('First answer option'),
                Forms\Components\TextInput::make('option_b')
                    ->required()
                    ->label('Option B')
                    ->placeholder('Second answer option'),
                Forms\Components\TextInput::make('option_c')
                    ->required(fn(Get $get): bool => $get('correct_option') === 'option_c')
                    ->label('Option C')
                    ->placeholder('Third answer option (optional)'),
                Forms\Components\TextInput::make('option_d')
                    ->required(fn(Get $get): bool => $get('correct_option') === 'option_d')
                    ->label('Option D')
                    ->placeholder('Fourth answer option (optional)'),

                Forms\Components\Select::make('correct_option')
                    ->required()
                    ->options([
                        'option_a' => 'Option A',
                        'option_b' => 'Option B',
                        'option_c' => 'Option C',
                        'option_d' => 'Option D',
                    ])
                    ->label('Correct Answer'),

                Forms\Components\TextInput::make('explanation')
                    ->columnSpanFull()
                    ->placeholder('Explanation for the correct answer (optional)'),

                Forms\Components\TextInput::make('points')
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->label('Points'),
                Forms\Components\TextInput::make('order')
                    ->numeric()
                    ->default(0)
                    ->label('Order'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question')
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->sortable()
                    ->badge()
                    ->label('#'),
                Tables\Columns\TextColumn::make('question')
                    ->searchable()
                    ->limit(60)
                    ->tooltip(fn($record) => $record->question),
                Tables\Columns\TextColumn::make('correct_option')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn(string $state): string => str($state)->replace('option_', 'Option ')->upper()),
                Tables\Columns\TextColumn::make('points')
                    ->badge()
                    ->color('primary'),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
