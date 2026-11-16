<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LiveTrainingRegistrationResource\Pages;
use App\Filament\Resources\LiveTrainingRegistrationResource\RelationManagers;
use App\Models\LiveTrainingRegistration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LiveTrainingRegistrationResource extends Resource
{
    protected static ?string $model = LiveTrainingRegistration::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Live Training';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Registration Details')
                    ->schema([
                        Forms\Components\Select::make('live_training_id')
                            ->relationship('liveTraining', 'title')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Select the live training session'),
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->helperText('Optional: link a website account. Guests have none.'),
                        Forms\Components\TextInput::make('name')->required()->maxLength(255),
                        Forms\Components\TextInput::make('email')->email()->required()->maxLength(255),
                        Forms\Components\TextInput::make('phone')->tel()->maxLength(30),
                        Forms\Components\TextInput::make('company')->maxLength(255),
                        Forms\Components\Select::make('payment_id')
                            ->relationship('payment', 'reference')
                            ->searchable()
                            ->preload()
                            ->helperText('Associated payment (if applicable)'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Attendance')
                    ->schema([
                        Forms\Components\Toggle::make('attendance_status')
                            ->label('Attended')
                            ->default(false)
                            ->inline(false)
                            ->helperText('Mark if participant attended the training'),
                        Forms\Components\DateTimePicker::make('attendance_time')
                            ->label('Attendance Time')
                            ->helperText('When the participant attended'),
                        Forms\Components\Textarea::make('attendance_note')
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Additional notes about the registration'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('liveTraining.title')
                    ->label('Training')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn($record) => $record->liveTraining->start_time->format('M d, Y H:i')),
                Tables\Columns\TextColumn::make('name')
                    ->label('Participant')
                    ->searchable(['name', 'email'])
                    ->sortable()
                    ->formatStateUsing(fn($record) => $record->participant_name)
                    ->description(fn($record) => $record->participant_email),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('company')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('liveTraining.price')
                    ->label('Price')
                    ->money('NGN')
                    ->sortable()
                    ->badge()
                    ->color(fn($record) => $record->liveTraining->price > 0 ? 'warning' : 'success'),
                Tables\Columns\IconColumn::make('attendance_status')
                    ->label('Attended')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('attendance_time')
                    ->label('Attended At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('payment.reference')
                    ->label('Payment Reference')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('payment.status')
                    ->label('Payment Status')
                    ->badge()
                    ->color(fn($record) => match ($record->payment?->status) {
                        'success' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    })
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
                Tables\Filters\SelectFilter::make('live_training')
                    ->relationship('liveTraining', 'title')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'pending' => 'Pending',
                        'success' => 'Success',
                        'failed' => 'Failed',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['value'])) {
                            return $query;
                        }
                        return $query->whereHas('payment', fn(Builder $query) => $query->where('status', $data['value']));
                    }),
                Tables\Filters\TernaryFilter::make('attended')
                    ->label('Attended'),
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
            ->defaultSort('created_at', 'desc');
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
        return 'warning';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLiveTrainingRegistrations::route('/'),
            'create' => Pages\CreateLiveTrainingRegistration::route('/create'),
            'edit' => Pages\EditLiveTrainingRegistration::route('/{record}/edit'),
        ];
    }
}
