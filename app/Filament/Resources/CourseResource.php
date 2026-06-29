<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers;
use App\Filament\Resources\CourseResource\RelationManagers\CertificatesRelationManager;
use App\Filament\Resources\CourseResource\RelationManagers\EnrollmentsRelationManager;
use App\Filament\Resources\CourseResource\RelationManagers\ModulesRelationManager;
use App\Filament\Resources\CourseResource\RelationManagers\PaymentsRelationManager;
use App\Models\Course;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\RichEditor;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class CourseResource extends Resource
{
    protected const CATEGORY_OPTIONS = [
        'Bespoke Courses' => 'Bespoke Courses',
        'Online Courses' => 'Online Courses',
        'Calendar Courses' => 'Calendar Courses',
    ];

    protected const DELIVERY_TYPE_OPTIONS = [
        'In house' => 'In house',
        'E Learning' => 'E Learning',
        'Public Course' => 'Public Course',
    ];

    protected const SUB_CATEGORY_OPTIONS = [
        'Administrative Course' => 'Administrative Course',
        'Leadership Course' => 'Leadership Course',
        'Oil and Gas Course' => 'Oil and Gas Course',
        'AI Course' => 'AI Course',
        'Tax and Finance Course' => 'Tax and Finance Course',
    ];

    protected const LEARNING_OPTION_OPTIONS = [
        'Team Coaching' => 'Team Coaching',
        'Workshops' => 'Workshops',
        'Study Visits' => 'Study Visits',
        'Webinar Workshop' => 'Webinar Workshop',
        'Action Learning' => 'Action Learning',
        'Instructional Videos' => 'Instructional Videos',
        'Slides' => 'Slides',
        'Quizz' => 'Quizz',
    ];

    protected static ?string $model = Course::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Course Management';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', str()->slug($state)) : null),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\RichEditor::make('description')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Course Content')
                    ->schema([
                        Forms\Components\Repeater::make('content')
                            ->label('Course Content')
                            ->collapsible()
                            ->collapsed(false)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Content Title')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\RichEditor::make('description')
                                    ->label('Content Description')
                                    ->required(),
                            ])
                            ->collapsed(false),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Curriculum')
                    ->schema([
                        Forms\Components\Toggle::make('has_curriculum')
                            ->label('Enable Curriculum')
                            ->inline(false)
                            ->helperText('Turn on to add a structured curriculum to this course')
                            ->live(),
                        Forms\Components\RichEditor::make('curriculum')
                            ->label('Curriculum')
                            ->nullable()
                            ->columnSpanFull()
                            ->visible(fn(Forms\Get $get): bool => $get('has_curriculum') === true),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Media & Pricing')
                    ->schema([
                        Forms\Components\FileUpload::make('thumbnail')
                            ->image()
                            ->directory('courses/thumbnails')
                            ->maxSize(2048)
                            ->helperText('Recommended size: 1200x800px, max 2MB'),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->default(0.00),
                        Forms\Components\Select::make('currency')
                            ->options([
                                'NGN' => 'NGN - Nigerian Naira (₦)',
                                'USD' => 'USD - US Dollar ($)',
                            ])
                            ->default('NGN')
                            ->required()
                            ->helperText('Select the currency for this course'),
                        Forms\Components\Toggle::make('is_free')
                            ->required()
                            ->inline(false)
                            ->helperText('Mark as free to allow access without payment'),
                    ])
                    ->columns(4),

                Forms\Components\Section::make('Course Media')
                    ->schema([
                        Forms\Components\FileUpload::make('intro_video')
                            ->label('Course Introduction Video')
                            ->acceptedFileTypes(['video/mp4', 'video/mpeg', 'video/quicktime', 'video/x-msvideo', 'video/webm'])
                            ->directory('courses/videos')
                            ->maxSize(512000)
                            ->helperText('Upload an intro video for this course (MP4, MOV, AVI, WebM — max 500MB)')
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('course_pdf')
                            ->label('Course Lesson PDF')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('courses/pdfs')
                            ->maxSize(20480)
                            ->downloadable()
                            ->helperText('Upload a PDF containing the full course lessons (max 20MB)')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Course Details')
                    ->schema([
                        Forms\Components\Select::make('category')
                            ->options(self::CATEGORY_OPTIONS)
                            ->required()
                            ->default('Bespoke Courses')
                            ->live()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('delivery_type')
                            ->label('Delivery Type')
                            ->options(self::DELIVERY_TYPE_OPTIONS)
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('sub_category')
                            ->label('Subject Area')
                            ->options(self::SUB_CATEGORY_OPTIONS)
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('learning_option')
                            ->options(self::LEARNING_OPTION_OPTIONS)
                            ->label('Learning Option')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        Forms\Components\DatePicker::make('course_date')
                            ->label('Course Date')
                            ->native(false)
                            ->helperText('Select the training date for calendar courses'),
                        // ->visible(fn(Forms\Get $get) => $get('category') === 'Calendar Courses'),
                        Forms\Components\TextInput::make('venue')
                            ->label('Course Venue')
                            ->maxLength(255)
                            ->helperText('Enter the venue for calendar courses'),
                        // ->visible(fn(Forms\Get $get) => $get('category') === 'Calendar Courses'),
                        Forms\Components\Select::make('level')
                            ->options([
                                'Beginner' => 'Beginner',
                                'Intermediate' => 'Intermediate',
                                'Advanced' => 'Advanced',
                                'Expert' => 'Expert',
                            ])
                            ->required()
                            ->default('Beginner'),
                        Forms\Components\Select::make('language')
                            ->options([
                                'English' => 'English',
                                'Spanish' => 'Spanish',
                                'French' => 'French',
                                'German' => 'German',
                                'Chinese' => 'Chinese',
                                'Arabic' => 'Arabic',
                                'Portuguese' => 'Portuguese',
                                'Russian' => 'Russian',
                                'Japanese' => 'Japanese',
                                'Hindi' => 'Hindi',
                            ])
                            ->required()
                            ->default('English'),
                        Forms\Components\TextInput::make('duration')
                            ->maxLength(255)
                            ->helperText('e.g., "8 weeks", "3 months", "40 hours"'),
                        Forms\Components\Toggle::make('international_certificate')
                            ->inline(false),
                    ])
                    ->columns(4),

                Forms\Components\Section::make('Instructor Information')
                    ->schema([
                        Forms\Components\TextInput::make('instructor_name')
                            ->maxLength(255)
                            ->helperText('Name of the course instructor'),
                        Forms\Components\FileUpload::make('instructor_avatar')
                            ->image()
                            ->directory('instructors/avatars')
                            ->maxSize(1024)
                            ->helperText('Instructor profile picture, max 1MB'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Course Statistics')
                    ->schema([
                        Forms\Components\TextInput::make('rating')
                            ->numeric()
                            ->step(0.1)
                            ->minValue(0)
                            ->maxValue(5)
                            ->default(0)
                            ->helperText('Course rating out of 5.0'),
                        Forms\Components\TextInput::make('students_count')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Number of enrolled students'),
                        Forms\Components\TextInput::make('lessons_count')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Number of lessons in the course'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Settings')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                            ])
                            ->required()
                            ->default('draft')
                            ->helperText('Draft courses are not visible to students'),
                        Forms\Components\Select::make('created_by')
                            ->relationship('creator', 'name')
                            ->default(fn() => Auth::id())
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->circular()
                    ->size(40),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn(Course $record): string => str($record->description)->limit(50)),
                Tables\Columns\TextColumn::make('category')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('sub_category')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('level')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Beginner' => 'success',
                        'Intermediate' => 'warning',
                        'Advanced' => 'danger',
                        'Expert' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('language')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->formatStateUsing(fn($state, Course $record) => $record->is_free ? 'Free' : $record->formatted_price)
                    ->sortable()
                    ->badge()
                    ->color(fn(Course $record): string => $record->is_free ? 'success' : 'primary'),
                Tables\Columns\TextColumn::make('currency')
                    ->label('Currency')
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_free')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ImageColumn::make('instructor_avatar')
                    ->circular()
                    ->size(30)
                    ->label('Instructor')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('instructor_name')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn(float $state): string => match (true) {
                        $state >= 4.5 => 'success',
                        $state >= 4.0 => 'warning',
                        $state >= 3.0 => 'danger',
                        default => 'gray',
                    })
                    ->suffix('/5.0')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('students_count')
                    ->numeric()
                    ->sortable()
                    ->label('Students')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('lessons_count')
                    ->numeric()
                    ->sortable()
                    ->label('Lessons')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('duration')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('learning_option')
                    ->formatStateUsing(fn($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('course_date')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('venue')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('creator.name')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('enrollments_count')
                    ->counts('enrollments')
                    ->label('Enrollments')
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
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ]),
                Tables\Filters\SelectFilter::make('category')
                    ->options(self::CATEGORY_OPTIONS)
                    ->searchable(),
                Tables\Filters\SelectFilter::make('sub_category')
                    ->options(self::SUB_CATEGORY_OPTIONS)
                    ->searchable(),
                Tables\Filters\SelectFilter::make('level')
                    ->options([
                        'Beginner' => 'Beginner',
                        'Intermediate' => 'Intermediate',
                        'Advanced' => 'Advanced',
                        'Expert' => 'Expert',
                    ]),
                Tables\Filters\SelectFilter::make('language')
                    ->options([
                        'English' => 'English',
                        'Spanish' => 'Spanish',
                        'French' => 'French',
                        'German' => 'German',
                        'Chinese' => 'Chinese',
                        'Arabic' => 'Arabic',
                        'Portuguese' => 'Portuguese',
                        'Russian' => 'Russian',
                        'Japanese' => 'Japanese',
                        'Hindi' => 'Hindi',
                    ])
                    ->searchable(),
                Tables\Filters\TernaryFilter::make('is_free')
                    ->label('Free courses'),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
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
            ModulesRelationManager::class,
            EnrollmentsRelationManager::class,
            CertificatesRelationManager::class,
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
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
