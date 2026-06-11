<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseModuleDetailsResource\Pages;
use App\Models\CourseModuleDetails;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;

class CourseModuleDetailsResource extends Resource
{
  protected static ?string $model = CourseModuleDetails::class;

  protected static ?string $navigationIcon = 'heroicon-o-document-text';

  protected static ?string $navigationGroup = 'Frontend';

  protected static ?int $navigationSort = 4;

  protected static ?string $navigationLabel = 'Course Module Detail';

  protected static ?string $modelLabel = 'Course Module Detail';

  protected static ?string $pluralModelLabel = 'Course Module Details';

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Section::make('Course Module Detail Information')
          ->schema([
            Forms\Components\Select::make('course_module_id')
              ->relationship('courseModule', 'title')
              ->searchable()
              ->preload()
              ->required()
              ->helperText('Select the course module this detail belongs to'),

            Forms\Components\TextInput::make('title')
              ->nullable()
              ->maxLength(255),

            Forms\Components\Toggle::make('is_active')
              ->label('Active')
              ->default(true)
              ->inline(false),

            Forms\Components\RichEditor::make('content')
              ->required()
              ->columnSpanFull(),

            Forms\Components\FileUpload::make('image')
              ->image()
              ->imageEditor()
              ->disk('public')
              ->directory('course-module-details')
              ->columnSpanFull(),
          ])
          ->columns(2),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\TextColumn::make('courseModule.title')
          ->label('Module')
          ->searchable()
          ->sortable()
          ->weight('medium'),

        Tables\Columns\ImageColumn::make('image')
          ->label('Image')
          ->disk('public')
          ->size(60),

        Tables\Columns\TextColumn::make('title')
          ->searchable()
          ->sortable(),

        Tables\Columns\IconColumn::make('is_active')
          ->label('Active')
          ->boolean()
          ->sortable(),

        Tables\Columns\TextColumn::make('updated_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),

        Tables\Columns\TextColumn::make('created_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        Tables\Filters\SelectFilter::make('course_module')
          ->relationship('courseModule', 'title')
          ->searchable()
          ->preload(),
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
      ]);
  }

  public static function getRelations(): array
  {
    return [];
  }

  public static function getPages(): array
  {
    return [
      'index' => Pages\ListCourseModuleDetails::route('/'),
      'create' => Pages\CreateCourseModuleDetails::route('/create'),
      'edit' => Pages\EditCourseModuleDetails::route('/{record}/edit'),
    ];
  }
}
