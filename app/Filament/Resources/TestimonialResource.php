<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Filament\Resources\TestimonialResource\RelationManagers;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Frontend';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Basic Information Section
                Forms\Components\Section::make('Basic Information')
                    ->description('Client and company details')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Client Name')
                                    ->placeholder('Enter client full name')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon('heroicon-o-user')
                                    ->helperText('The name of the person giving the testimonial'),

                                Forms\Components\TextInput::make('company')
                                    ->label('Company/Organization')
                                    ->placeholder('Enter company name')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon('heroicon-o-building-office')
                                    ->helperText('The company or organization the client represents'),
                            ]),
                    ])
                    ->columns(1),

                // Testimonial Content Section
                Forms\Components\Section::make('Testimonial Content')
                    ->description('The testimonial text and rating')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->schema([
                        Forms\Components\Textarea::make('content')
                            ->label('Testimonial Text')
                            ->placeholder('Enter the testimonial content...')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull()
                            ->helperText('The main testimonial text. Keep it concise and impactful'),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('rating')
                                    ->label('Rating')
                                    ->options([
                                        1 => '1 Star - Poor',
                                        2 => '2 Stars - Fair',
                                        3 => '3 Stars - Good',
                                        4 => '4 Stars - Very Good',
                                        5 => '5 Stars - Excellent',
                                    ])
                                    ->default(5)
                                    ->required()
                                    ->native(false)
                                    ->helperText('Rate the testimonial quality'),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Active Status')
                                    ->inline(false)
                                    ->default(true)
                                    ->helperText('Enable to show this testimonial on the website'),
                            ]),
                    ])
                    ->columns(1),

                // Media Section
                Forms\Components\Section::make('Media & Image')
                    ->description('Optional client photo')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Client Photo')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('testimonials')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->imageResizeTargetWidth('400')
                            ->imageResizeTargetHeight('400')
                            ->helperText('Upload a professional photo of the client (optional). Maximum file size: 2MB'),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('company')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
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
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
