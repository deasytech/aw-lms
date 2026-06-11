<?php

namespace App\Filament\Resources\CourseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('progress')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%')
                    ->default(0)
                    ->helperText('Progress percentage (0-100%)'),
                Forms\Components\DateTimePicker::make('completed_at')
                    ->label('Completion Date')
                    ->helperText('Leave empty if not completed'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('user.name')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('progress')
                    ->suffix('%')
                    ->sortable()
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state === 100 => 'success',
                        $state >= 75 => 'warning',
                        $state >= 50 => 'primary',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('completed_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('status')
                    ->boolean(fn($record) => $record->completed_at !== null)
                    ->label('Completed')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('completed')
                    ->label('Completed enrollments')
                    ->placeholder('All enrollments')
                    ->trueLabel('Only completed')
                    ->falseLabel('Only in progress')
                    ->queries(
                        true: fn(Builder $query) => $query->whereNotNull('completed_at'),
                        false: fn(Builder $query) => $query->whereNull('completed_at'),
                    ),
                Tables\Filters\Filter::make('progress_range')
                    ->form([
                        Forms\Components\TextInput::make('min_progress')
                            ->numeric()
                            ->placeholder('Min %'),
                        Forms\Components\TextInput::make('max_progress')
                            ->numeric()
                            ->placeholder('Max %'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min_progress'],
                                fn(Builder $query, $progress): Builder => $query->where('progress', '>=', $progress)
                            )
                            ->when(
                                $data['max_progress'],
                                fn(Builder $query, $progress): Builder => $query->where('progress', '<=', $progress)
                            );
                    }),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkActionGroup::make([
                        Tables\Actions\BulkAction::make('mark_completed')
                            ->label('Mark as completed')
                            ->icon('heroicon-o-check-circle')
                            ->requiresConfirmation()
                            ->action(fn($records) => $records->each->update(['completed_at' => now(), 'progress' => 100])),
                    ]),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
