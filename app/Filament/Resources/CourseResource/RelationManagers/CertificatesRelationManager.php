<?php

namespace App\Filament\Resources\CourseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CertificatesRelationManager extends RelationManager
{
  protected static string $relationship = 'certificates';

  public function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('user_id')
          ->relationship('user', 'name')
          ->searchable()
          ->preload()
          ->required(),
        Forms\Components\TextInput::make('certificate_code')
          ->required()
          ->maxLength(255)
          ->unique(ignoreRecord: true)
          ->helperText('Unique certificate code'),
        Forms\Components\DateTimePicker::make('issued_at')
          ->required()
          ->default(now()),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('certificate_code')
      ->columns([
        Tables\Columns\TextColumn::make('user.name')
          ->label('Student')
          ->searchable()
          ->sortable(),
        Tables\Columns\TextColumn::make('certificate_code')
          ->searchable()
          ->copyable()
          ->badge(),
        Tables\Columns\TextColumn::make('issued_at')
          ->dateTime()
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
