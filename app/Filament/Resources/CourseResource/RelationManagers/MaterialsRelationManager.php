<?php

namespace App\Filament\Resources\CourseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MaterialsRelationManager extends RelationManager
{
  protected static string $relationship = 'materials';

  public function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\TextInput::make('title')
          ->required()
          ->maxLength(255),
        Forms\Components\Textarea::make('description')
          ->columnSpanFull()
          ->rows(3),
        Forms\Components\FileUpload::make('file_path')
          ->required()
          ->directory('course-materials')
          ->maxSize(10240)
          ->helperText('Maximum file size: 10MB'),
        Forms\Components\TextInput::make('file_size')
          ->numeric()
          ->disabled()
          ->helperText('File size will be calculated automatically'),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('title')
      ->columns([
        Tables\Columns\TextColumn::make('title')
          ->searchable()
          ->sortable(),
        Tables\Columns\TextColumn::make('description')
          ->limit(50)
          ->toggleable(),
        Tables\Columns\TextColumn::make('file_size')
          ->label('File Size')
          ->formatStateUsing(fn($state) => $state ? number_format($state / 1024, 2) . ' KB' : 'N/A')
          ->sortable(),
        Tables\Columns\TextColumn::make('created_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        //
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
        ]),
      ]);
  }
}
