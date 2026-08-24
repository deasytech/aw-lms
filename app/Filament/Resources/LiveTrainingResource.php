<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LiveTrainingResource\Pages;
use App\Filament\Resources\LiveTrainingResource\RelationManagers;
use App\Models\LiveTraining;
use App\Services\GoogleCalendarService;
use App\Services\ZoomService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LiveTrainingResource extends Resource
{
    protected static ?string $model = LiveTraining::class;

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $navigationGroup = 'Live Training';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    /**
     * Create or update the remote Zoom/Google Meet meeting for a training and
     * persist the returned join details back onto the record.
     */
    public static function generateMeeting(LiveTraining $record): array
    {
        $isUpdate = filled($record->provider_event_id) || filled($record->meeting_id);

        if ($record->provider === 'zoom') {
            $service = app(ZoomService::class);
            $result = $isUpdate ? $service->updateMeeting($record) : $service->createMeeting($record);
        } elseif ($record->provider === 'google_meet') {
            $service = app(GoogleCalendarService::class);
            $result = $isUpdate ? $service->updateEvent($record) : $service->createEvent($record);
        } else {
            return ['status' => false, 'message' => 'This training uses a manual meeting link.'];
        }

        if ($result['status']) {
            $record->update(collect($result)->only([
                'meeting_link',
                'meeting_id',
                'meeting_password',
                'provider_event_id',
            ])->toArray());
        }

        return $result;
    }

    /**
     * Remove the remote Zoom/Google Meet meeting for a training, if one exists.
     */
    public static function deleteMeeting(LiveTraining $record): array
    {
        if (!in_array($record->provider, ['zoom', 'google_meet']) || (!$record->provider_event_id && !$record->meeting_id)) {
            return ['status' => true];
        }

        return $record->provider === 'zoom'
            ? app(ZoomService::class)->deleteMeeting($record)
            : app(GoogleCalendarService::class)->deleteEvent($record);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Training Details')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter training title'),
                        Forms\Components\Textarea::make('description')
                            ->columnSpanFull()
                            ->rows(4)
                            ->placeholder('Detailed description of the training'),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Schedule')
                    ->schema([
                        Forms\Components\DateTimePicker::make('start_time')
                            ->required()
                            ->seconds(false)
                            ->helperText('Training start date and time')
                            ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                // Auto-calculate duration when start time changes
                                $endTime = $get('end_time');
                                $duration = $get('duration');

                                if ($state && $endTime && (!$duration || $duration == 0)) {
                                    $start = \Carbon\Carbon::parse($state);
                                    $end = \Carbon\Carbon::parse($endTime);
                                    $calculatedDuration = $start->diffInMinutes($end);
                                    $set('duration', $calculatedDuration);
                                }
                            }),
                        Forms\Components\DateTimePicker::make('end_time')
                            ->seconds(false)
                            ->afterOrEqual('start_time')
                            ->helperText('Training end date and time')
                            ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                // Auto-calculate duration when end time changes
                                $startTime = $get('start_time');
                                $duration = $get('duration');

                                if ($state && $startTime && (!$duration || $duration == 0)) {
                                    $start = \Carbon\Carbon::parse($startTime);
                                    $end = \Carbon\Carbon::parse($state);
                                    $calculatedDuration = $start->diffInMinutes($end);
                                    $set('duration', $calculatedDuration);
                                }
                            }),
                        Forms\Components\TextInput::make('duration')
                            ->numeric()
                            ->suffix('minutes')
                            ->minValue(0)
                            ->helperText('Estimated duration (auto-calculated if start and end times are set)')
                            ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                // If duration is manually entered, don't auto-calculate
                                if ($state !== null && $state > 0) {
                                    return;
                                }

                                // Auto-calculate duration from start and end times
                                $startTime = $get('start_time');
                                $endTime = $get('end_time');

                                if ($startTime && $endTime) {
                                    $start = \Carbon\Carbon::parse($startTime);
                                    $end = \Carbon\Carbon::parse($endTime);
                                    $duration = $start->diffInMinutes($end);
                                    $set('duration', $duration);
                                }
                            }),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Meeting & Access')
                    ->schema([
                        Forms\Components\Select::make('provider')
                            ->label('Meeting Provider')
                            ->options([
                                'manual' => 'Manual (paste your own link)',
                                'zoom' => 'Zoom (auto-generated)',
                                'google_meet' => 'Google Meet (auto-generated)',
                            ])
                            ->default('manual')
                            ->required()
                            ->live()
                            ->columnSpanFull(),
                        Forms\Components\Placeholder::make('google_not_connected_notice')
                            ->label('')
                            ->content('Google Calendar is not connected yet. Connect it from the Integrations page before generating a meeting.')
                            ->extraAttributes(['class' => 'text-danger-600 text-sm'])
                            ->visible(fn(Forms\Get $get) => $get('provider') === 'google_meet' && !\App\Models\GoogleCalendarToken::query()->exists())
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('meeting_link')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://zoom.us/j/123456789')
                            ->helperText(fn(Forms\Get $get) => $get('provider') === 'manual' ? 'Meeting link for the training' : 'Auto-generated once you save and click "Generate Meeting"')
                            ->disabled(fn(Forms\Get $get) => $get('provider') !== 'manual')
                            ->dehydrated(),
                        Forms\Components\TextInput::make('meeting_id')
                            ->maxLength(255)
                            ->placeholder('123 456 789')
                            ->helperText('Meeting ID (if applicable)')
                            ->disabled(fn(Forms\Get $get) => $get('provider') !== 'manual')
                            ->dehydrated(),
                        Forms\Components\TextInput::make('meeting_password')
                            ->maxLength(255)
                            ->placeholder('Enter password')
                            ->helperText('Meeting password (if applicable)')
                            ->disabled(fn(Forms\Get $get) => $get('provider') !== 'manual')
                            ->dehydrated(),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Pricing & Status')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->default(0.00)
                            ->prefix('₦')
                            ->suffix('NGN')
                            ->minValue(0)
                            ->helperText('Training price (0 for free)'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'upcoming' => 'Upcoming',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('upcoming')
                            ->required(),
                        Forms\Components\TextInput::make('max_participants')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Maximum number of participants (0 for unlimited)'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn($record) => str($record->description)->limit(25)),
                Tables\Columns\TextColumn::make('start_time')
                    ->dateTime()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('end_time')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('duration')
                    ->numeric()
                    ->sortable()
                    ->suffix(' min')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('NGN')
                    ->sortable()
                    ->badge()
                    ->color(fn($record) => $record->price > 0 ? 'warning' : 'success'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'upcoming' => 'primary',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('max_participants')
                    ->numeric()
                    ->sortable()
                    ->formatStateUsing(fn(int $state): string => $state === 0 ? 'Unlimited' : (string) $state)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('registrations_count')
                    ->counts('registrations')
                    ->label('Registrations')
                    ->sortable()
                    ->badge(),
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
                        'upcoming' => 'Upcoming',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\TernaryFilter::make('is_free')
                    ->label('Free Training')
                    ->queries(
                        true: fn(Builder $query) => $query->where('price', 0),
                        false: fn(Builder $query) => $query->where('price', '>', 0),
                    ),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('generateMeeting')
                        ->label(fn(LiveTraining $record) => $record->provider_event_id || $record->meeting_id ? 'Regenerate Meeting' : 'Generate Meeting')
                        ->icon('heroicon-o-video-camera')
                        ->visible(fn(LiveTraining $record) => in_array($record->provider, ['zoom', 'google_meet']))
                        ->requiresConfirmation()
                        ->action(function (LiveTraining $record) {
                            $result = static::generateMeeting($record);

                            $result['status']
                                ? Notification::make()->title('Meeting generated successfully')->success()->send()
                                : Notification::make()->title('Meeting generation failed')->body($result['message'] ?? 'Unknown error')->danger()->send();
                        }),
                    Tables\Actions\Action::make('cancelTraining')
                        ->label('Cancel Training')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn(LiveTraining $record) => $record->status !== 'cancelled')
                        ->requiresConfirmation()
                        ->action(function (LiveTraining $record) {
                            $result = static::deleteMeeting($record);
                            $record->update(['status' => 'cancelled']);

                            $result['status']
                                ? Notification::make()->title('Training cancelled')->success()->send()
                                : Notification::make()->title('Training cancelled, but removing the remote meeting failed')->body($result['message'] ?? 'Unknown error')->warning()->send();
                        }),
                    Tables\Actions\DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('start_time', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\LiveTrainingRegistrationsRelationManager::class,
            RelationManagers\PaymentsRelationManager::class,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'upcoming')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLiveTrainings::route('/'),
            'create' => Pages\CreateLiveTraining::route('/create'),
            'edit' => Pages\EditLiveTraining::route('/{record}/edit'),
        ];
    }
}
