<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizQuestionResource\Pages;
use App\Filament\Resources\QuizQuestionResource\RelationManagers;
use App\Models\QuizQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QuizQuestionResource extends Resource
{
    protected static ?string $model = QuizQuestion::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Course Management';

    protected static ?int $navigationSort = 8;

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Question Details')
                    ->schema([
                        Forms\Components\Select::make('quiz_id')
                            ->relationship('quiz', 'title')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Select the quiz this question belongs to'),
                        Forms\Components\Textarea::make('question')
                            ->required()
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Enter the question text'),
                        Forms\Components\TextInput::make('explanation')
                            ->columnSpanFull()
                            ->placeholder('Explanation for the correct answer (optional)')
                            ->helperText('This will be shown to students after they answer'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Answer Options')
                    ->schema([
                        Forms\Components\TextInput::make('option_a')
                            ->required()
                            ->maxLength(255)
                            ->label('Option A')
                            ->placeholder('First answer option'),
                        Forms\Components\TextInput::make('option_b')
                            ->required()
                            ->maxLength(255)
                            ->label('Option B')
                            ->placeholder('Second answer option'),
                        Forms\Components\TextInput::make('option_c')
                            ->maxLength(255)
                            ->label('Option C')
                            ->placeholder('Third answer option (optional)'),
                        Forms\Components\TextInput::make('option_d')
                            ->maxLength(255)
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
                            ->label('Correct Answer')
                            ->helperText('Select the correct answer option'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Question Settings')
                    ->schema([
                        Forms\Components\TextInput::make('points')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->helperText('Points awarded for correct answer'),
                        Forms\Components\TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Question order within the quiz'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->limit(50)
                    ->tooltip(fn($record) => $record->question),
                Tables\Columns\TextColumn::make('quiz.title')
                    ->label('Quiz')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->quiz->lesson->title),
                Tables\Columns\TextColumn::make('correct_option')
                    ->searchable()
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn(string $state): string => str($state)->replace('option_', 'Option ')->upper()),
                Tables\Columns\TextColumn::make('points')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('explanation')
                    ->boolean(fn($record) => !empty($record->explanation))
                    ->label('Has Explanation')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('quiz')
                    ->relationship('quiz', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuizQuestions::route('/'),
            'create' => Pages\CreateQuizQuestion::route('/create'),
            'edit' => Pages\EditQuizQuestion::route('/{record}/edit'),
        ];
    }
}
