<?php

namespace App\Filament\Resources\LiveTrainingResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaymentsRelationManager extends RelationManager
{
  protected static string $relationship = 'payments';

  public function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('user_id')
          ->relationship('user', 'name')
          ->searchable()
          ->preload()
          ->required(),
        Forms\Components\TextInput::make('amount')
          ->required()
          ->numeric()
          ->prefix('₦')
          ->minValue(0),
        Forms\Components\Select::make('currency')
          ->options([
            'NGN' => 'Nigerian Naira (NGN)',
            'USD' => 'US Dollar (USD)',
            'EUR' => 'Euro (EUR)',
            'GBP' => 'British Pound (GBP)',
          ])
          ->default('NGN')
          ->required(),
        Forms\Components\TextInput::make('reference')
          ->required()
          ->maxLength(255)
          ->unique(ignoreRecord: true)
          ->placeholder('PAY-20260126-ABC123'),
        Forms\Components\Select::make('gateway')
          ->options([
            'paystack' => 'Paystack',
            'flutterwave' => 'Flutterwave',
            'stripe' => 'Stripe',
            'paypal' => 'PayPal',
            'bank_transfer' => 'Bank Transfer',
            'cash' => 'Cash',
            'other' => 'Other',
          ])
          ->default('paystack')
          ->required(),
        Forms\Components\Select::make('status')
          ->options([
            'pending' => 'Pending',
            'processing' => 'Processing',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
          ])
          ->default('pending')
          ->required(),
        Forms\Components\DateTimePicker::make('paid_at')
          ->seconds(false),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('reference')
      ->columns([
        Tables\Columns\TextColumn::make('reference')
          ->searchable()
          ->sortable()
          ->weight('medium')
          ->copyable()
          ->badge()
          ->color('primary'),
        Tables\Columns\TextColumn::make('user.name')
          ->searchable()
          ->sortable()
          ->description(fn($record) => $record->user->email),
        Tables\Columns\TextColumn::make('amount')
          ->money('NGN')
          ->sortable()
          ->badge()
          ->color(fn($record) => match ($record->status) {
            'completed' => 'success',
            'pending', 'processing' => 'warning',
            'failed', 'cancelled' => 'danger',
            'refunded' => 'gray',
            default => 'gray',
          }),
        Tables\Columns\TextColumn::make('currency')
          ->badge()
          ->color('gray')
          ->toggleable(),
        Tables\Columns\TextColumn::make('gateway')
          ->badge()
          ->color('info')
          ->toggleable(),
        Tables\Columns\TextColumn::make('status')
          ->badge()
          ->color(fn(string $state): string => match ($state) {
            'completed' => 'success',
            'pending' => 'warning',
            'processing' => 'primary',
            'failed' => 'danger',
            'cancelled' => 'gray',
            'refunded' => 'gray',
            default => 'gray',
          }),
        Tables\Columns\TextColumn::make('paid_at')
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
        Tables\Filters\SelectFilter::make('status')
          ->options([
            'pending' => 'Pending',
            'processing' => 'Processing',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
          ]),
        Tables\Filters\SelectFilter::make('gateway')
          ->options([
            'paystack' => 'Paystack',
            'flutterwave' => 'Flutterwave',
            'stripe' => 'Stripe',
            'paypal' => 'PayPal',
            'bank_transfer' => 'Bank Transfer',
            'cash' => 'Cash',
            'other' => 'Other',
          ]),
        Tables\Filters\SelectFilter::make('user')
          ->relationship('user', 'name')
          ->searchable()
          ->preload(),
        Tables\Filters\TernaryFilter::make('is_completed')
          ->label('Completed Payments')
          ->queries(
            true: fn(Builder $query) => $query->where('status', 'completed'),
            false: fn(Builder $query) => $query->where('status', '!=', 'completed'),
          ),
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
