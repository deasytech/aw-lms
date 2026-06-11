<?php

namespace App\Filament\Resources\LiveTrainingResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LiveTrainingRegistrationsRelationManager extends RelationManager
{
  protected static string $relationship = 'registrations';

  public function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('user_id')
          ->relationship('user', 'name')
          ->searchable()
          ->preload()
          ->required(),
        Forms\Components\Select::make('payment_id')
          ->relationship('payment', 'reference')
          ->searchable()
          ->preload(),
        Forms\Components\Select::make('attendance_status')
          ->options([
            'registered' => 'Registered',
            'attended' => 'Attended',
            'absent' => 'Absent',
            'cancelled' => 'Cancelled',
          ])
          ->default('registered')
          ->required(),
        Forms\Components\DateTimePicker::make('attendance_time')
          ->seconds(false),
        Forms\Components\Textarea::make('attendance_note')
          ->rows(3)
          ->placeholder('Any notes about attendance'),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('user.name')
      ->columns([
        Tables\Columns\TextColumn::make('user.name')
          ->searchable()
          ->sortable()
          ->weight('medium')
          ->description(fn($record) => $record->user->email),
        Tables\Columns\TextColumn::make('payment.reference')
          ->searchable()
          ->sortable()
          ->badge()
          ->color('primary')
          ->copyable(),
        Tables\Columns\TextColumn::make('payment.amount')
          ->money('NGN')
          ->sortable()
          ->badge()
          ->color(fn($record) => $record->payment && $record->payment->amount > 0 ? 'warning' : 'success'),
        Tables\Columns\TextColumn::make('attendance_status')
          ->badge()
          ->color(fn(string $state): string => match ($state) {
            'registered' => 'primary',
            'attended' => 'success',
            'absent' => 'danger',
            'cancelled' => 'gray',
            default => 'gray',
          }),
        Tables\Columns\TextColumn::make('attendance_time')
          ->dateTime()
          ->sortable()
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
        Tables\Filters\SelectFilter::make('attendance_status')
          ->options([
            'registered' => 'Registered',
            'attended' => 'Attended',
            'absent' => 'Absent',
            'cancelled' => 'Cancelled',
          ]),
        Tables\Filters\SelectFilter::make('user')
          ->relationship('user', 'name')
          ->searchable()
          ->preload(),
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
      ->defaultSort('created_at', 'desc');
  }
}
