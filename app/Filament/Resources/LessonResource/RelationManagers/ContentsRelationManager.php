<?php

namespace App\Filament\Resources\LessonResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContentsRelationManager extends RelationManager
{
  protected static string $relationship = 'contents';

  protected static ?string $title = 'Course Contents';

  public function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('type')
          ->required()
          ->options([
            'lesson_overview' => 'Lesson Overview',
            'learning_objective' => 'Learning Objective',
            'lecture_note' => 'Lecture Note',
            'practical_example' => 'Practical Example',
            'key_takeaway' => 'Key Takeaway',
            'learner_task' => 'Learner Task',
            'video_idea' => 'Video Idea',
          ])
          ->searchable()
          ->native(false),

        Forms\Components\TextInput::make('title')
          ->maxLength(255),

        Forms\Components\TextInput::make('order')
          ->required()
          ->numeric()
          ->default(0),

        Forms\Components\RichEditor::make('content')
          ->required()
          ->columnSpanFull(),

        Forms\Components\KeyValue::make('metadata')
          ->label('Metadata')
          ->keyLabel('Key')
          ->valueLabel('Value')
          ->columnSpanFull(),

        Forms\Components\Toggle::make('is_active')
          ->label('Active')
          ->default(true),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('title')
      ->columns([
        Tables\Columns\TextColumn::make('type')
          ->badge()
          ->color(fn(string $state): string => match ($state) {
            'lesson_overview' => 'info',
            'learning_objective' => 'success',
            'lecture_note' => 'primary',
            'practical_example' => 'warning',
            'key_takeaway' => 'danger',
            'learner_task' => 'secondary',
            'video_idea' => 'gray',
            default => 'gray',
          })
          ->formatStateUsing(fn(string $state): string => str_replace('_', ' ', ucwords($state))),

        Tables\Columns\TextColumn::make('title')
          ->searchable()
          ->sortable()
          ->limit(40)
          ->placeholder('No title'),

        Tables\Columns\TextColumn::make('order')
          ->numeric()
          ->sortable()
          ->badge(),

        Tables\Columns\IconColumn::make('is_active')
          ->boolean(),
      ])
      ->filters([
        Tables\Filters\SelectFilter::make('type')
          ->options([
            'lesson_overview' => 'Lesson Overview',
            'learning_objective' => 'Learning Objective',
            'lecture_note' => 'Lecture Note',
            'practical_example' => 'Practical Example',
            'key_takeaway' => 'Key Takeaway',
            'learner_task' => 'Learner Task',
            'video_idea' => 'Video Idea',
          ]),
      ])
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
      ])
      ->defaultSort('order', 'asc');
  }
}
