<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutUsResource\Pages;
use App\Filament\Resources\AboutUsResource\RelationManagers;
use App\Models\AboutUs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AboutUsResource extends Resource
{
    protected static ?string $model = AboutUs::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Frontend';
    protected static ?string $navigationLabel = 'About Us';
    protected static ?string $modelLabel = 'About Us';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('About Us Content')
                    ->description('Manage the main content for your about us page')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Page Title')
                                    ->maxLength(255)
                                    ->placeholder('About Our Company')
                                    ->columnSpan(2),

                                Forms\Components\FileUpload::make('image')
                                    ->label('Hero Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('about-us')
                                    ->imageEditor()
                                    ->columnSpan(1),

                                Forms\Components\RichEditor::make('content')
                                    ->label('Main Content')
                                    ->required()
                                    ->placeholder('Tell your story here...')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Vision & Mission')
                    ->description('Optional sections to showcase your company philosophy')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Section::make()
                                    ->schema([
                                        Forms\Components\TextInput::make('vision_title')
                                            ->label('Vision Title')
                                            ->maxLength(255)
                                            ->placeholder('Vision'),
                                        Forms\Components\Textarea::make('vision_content')
                                            ->label('Vision Statement')
                                            ->rows(4)
                                            ->placeholder('Where we see ourselves in the future...'),
                                    ])
                                    ->columnSpan(1),

                                Forms\Components\Section::make()
                                    ->schema([
                                        Forms\Components\TextInput::make('mission_title')
                                            ->label('Mission Title')
                                            ->maxLength(255)
                                            ->placeholder('Mission'),
                                        Forms\Components\Textarea::make('mission_content')
                                            ->label('Mission Statement')
                                            ->rows(4)
                                            ->placeholder('What drives us every day...'),
                                    ])
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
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
            'index' => Pages\ListAboutUs::route('/'),
            'create' => Pages\CreateAboutUs::route('/create'),
            'edit' => Pages\EditAboutUs::route('/{record}/edit'),
        ];
    }
}
