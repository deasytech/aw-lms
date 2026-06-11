<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EnrollmentsRelationManager extends RelationManager
{
  protected static string $relationship = 'enrollments';

  protected static ?string $title = 'Enrolled Courses';

  public function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('course_id')
          ->label('Course')
          ->relationship('course', 'title')
          ->required()
          ->searchable()
          ->preload(),
        Forms\Components\TextInput::make('progress')
          ->label('Progress (%)')
          ->numeric()
          ->minValue(0)
          ->maxValue(100)
          ->default(0)
          ->suffix('%'),
        Forms\Components\DatePicker::make('completed_at')
          ->label('Completed At')
          ->native(false),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('course.title')
      ->columns([
        Tables\Columns\TextColumn::make('course.title')
          ->label('Course')
          ->searchable()
          ->sortable(),
        Tables\Columns\TextColumn::make('course.category')
          ->label('Category')
          ->badge()
          ->color(fn(string $state): string => match ($state) {
            'Bespoke Courses' => 'warning',
            'Online Courses' => 'success',
            'Calendar Courses' => 'info',
            default => 'secondary',
          }),
        Tables\Columns\TextColumn::make('progress')
          ->label('Progress')
          ->numeric()
          ->sortable()
          ->suffix('%')
          ->color(fn(int $state): string => match (true) {
            $state >= 100 => 'success',
            $state >= 50 => 'warning',
            default => 'secondary',
          }),
        Tables\Columns\TextColumn::make('completed_at')
          ->label('Completed')
          ->date('M d, Y')
          ->sortable()
          ->placeholder('Not completed'),
        Tables\Columns\TextColumn::make('created_at')
          ->label('Enrolled On')
          ->date('M d, Y')
          ->sortable(),
      ])
      ->filters([
        Tables\Filters\SelectFilter::make('course.category')
          ->options([
            'Bespoke Courses' => 'Bespoke',
            'Online Courses' => 'Online',
            'Calendar Courses' => 'Calendar',
          ]),
        Tables\Filters\TernaryFilter::make('completed')
          ->label('Completion Status')
          ->queries(
            true: fn(Builder $query) => $query->whereNotNull('completed_at'),
            false: fn(Builder $query) => $query->whereNull('completed_at'),
          ),
      ])
      ->headerActions([
        Tables\Actions\CreateAction::make()
          ->label('Enroll in Course')
          ->mutateFormDataUsing(function (array $data): array {
            $data['user_id'] = $this->ownerRecord->id;
            return $data;
          })
          ->successNotificationTitle('Student enrolled successfully'),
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
