<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseContentResource\Pages;
use App\Filament\Resources\CourseContentResource\RelationManagers;
use App\Models\CourseContent;
use App\Models\Lesson;
use App\Models\CourseModule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CourseContentResource extends Resource
{
  protected static ?string $model = CourseContent::class;

  protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

  protected static ?string $navigationGroup = 'Course Management';

  protected static ?int $navigationSort = 5;

  protected static ?string $navigationLabel = 'Course Contents';

  protected static ?string $modelLabel = 'Course Content';

  protected static ?string $pluralModelLabel = 'Course Contents';

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Section::make('Content Association')
          ->description('Select the lesson or module this content belongs to')
          ->schema([
            Forms\Components\MorphToSelect::make('contentable')
              ->types([
                Forms\Components\MorphToSelect\Type::make(Lesson::class)
                  ->titleAttribute('title'),
                Forms\Components\MorphToSelect\Type::make(CourseModule::class)
                  ->titleAttribute('title'),
              ])
              ->searchable()
              ->preload()
              ->required(),
          ]),

        Forms\Components\Section::make('Content Details')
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
              ->native(false)
              ->helperText('Select the type of content'),

            Forms\Components\TextInput::make('title')
              ->maxLength(255)
              ->placeholder('Enter content title (optional for some types)')
              ->helperText('Title or heading for this content'),

            Forms\Components\TextInput::make('order')
              ->required()
              ->numeric()
              ->default(0)
              ->helperText('Order within the parent (lesson/module)'),
          ])
          ->columns(3),

        Forms\Components\Section::make('Content Body')
          ->schema([
            Forms\Components\RichEditor::make('content')
              ->required()
              ->columnSpanFull()
              ->toolbarButtons([
                'bold',
                'italic',
                'underline',
                'strike',
                'link',
                'orderedList',
                'unorderedList',
                'heading',
                'blockquote',
                'codeBlock',
                'table',
              ])
              ->helperText('The main content text'),
          ]),

        Forms\Components\Section::make('Additional Settings')
          ->schema([
            Forms\Components\KeyValue::make('metadata')
              ->label('Metadata (JSON)')
              ->keyLabel('Key')
              ->valueLabel('Value')
              ->helperText('Additional type-specific data (e.g., video duration, task difficulty)')
              ->columnSpanFull(),

            Forms\Components\Toggle::make('is_active')
              ->label('Active')
              ->default(true)
              ->helperText('Show this content to learners'),
          ])
          ->columns(2),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\TextColumn::make('contentable.title')
          ->label('Parent')
          ->searchable()
          ->sortable()
          ->weight('medium')
          ->description(fn($record) => $record->contentable_type === Lesson::class ? 'Lesson' : 'Module'),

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
          ->formatStateUsing(fn(string $state): string => str_replace('_', ' ', ucwords($state)))
          ->searchable()
          ->sortable(),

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
          ->label('Active')
          ->boolean()
          ->sortable(),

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
        Tables\Filters\SelectFilter::make('type')
          ->options([
            'lesson_overview' => 'Lesson Overview',
            'learning_objective' => 'Learning Objective',
            'lecture_note' => 'Lecture Note',
            'practical_example' => 'Practical Example',
            'key_takeaway' => 'Key Takeaway',
            'learner_task' => 'Learner Task',
            'video_idea' => 'Video Idea',
          ])
          ->native(false),
        Tables\Filters\TernaryFilter::make('is_active')
          ->label('Active'),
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

  public static function getPages(): array
  {
    return [
      'index' => Pages\ListCourseContents::route('/'),
      'create' => Pages\CreateCourseContent::route('/create'),
      'edit' => Pages\EditCourseContent::route('/{record}/edit'),
    ];
  }

  public static function getNavigationBadge(): ?string
  {
    return static::getModel()::count();
  }

  public static function getNavigationBadgeColor(): ?string
  {
    return 'primary';
  }
}
