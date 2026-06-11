<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomeHeroResource\Pages;
use App\Models\HomeHero;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HomeHeroResource extends Resource
{
  protected static ?string $model = HomeHero::class;

  protected static ?string $navigationIcon = 'heroicon-o-photo';

  protected static ?string $navigationGroup = 'Frontend';

  protected static ?string $navigationLabel = 'Home Hero Banner';

  protected static ?string $modelLabel = 'Home Hero Banner';

  protected static ?string $pluralModelLabel = 'Home Hero Banners';

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Section::make('Hero Banner Content')
          ->schema([
            Forms\Components\TextInput::make('subtitle')
              ->maxLength(255)
              ->placeholder('The Leader in Online Learning'),
            Forms\Components\TextInput::make('title')
              ->maxLength(255)
              ->placeholder('Albert & Wand Consultancy'),
            Forms\Components\TextInput::make('highlight_one')
              ->label('Highlight Text 1')
              ->maxLength(255)
              ->placeholder('Consultancy'),
            Forms\Components\TextInput::make('highlight_two')
              ->label('Highlight Text 2')
              ->maxLength(255)
              ->placeholder('Procurement Services'),
            Forms\Components\Textarea::make('description')
              ->rows(4)
              ->columnSpanFull(),
            Forms\Components\FileUpload::make('background_image')
              ->image()
              ->disk('public')
              ->directory('home-hero')
              ->imageEditor()
              ->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')
              ->label('Active')
              ->default(true)
              ->inline(false),
          ])
          ->columns(2),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\ImageColumn::make('background_image')
          ->disk('public')
          ->label('Background')
          ->size(60),
        Tables\Columns\TextColumn::make('title')
          ->searchable()
          ->sortable(),
        Tables\Columns\TextColumn::make('subtitle')
          ->searchable()
          ->toggleable(),
        Tables\Columns\IconColumn::make('is_active')
          ->boolean()
          ->sortable(),
        Tables\Columns\TextColumn::make('updated_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->actions([
        Tables\Actions\EditAction::make(),
        Tables\Actions\DeleteAction::make(),
      ])
      ->bulkActions([
        Tables\Actions\BulkActionGroup::make([
          Tables\Actions\DeleteBulkAction::make(),
        ]),
      ]);
  }

  public static function getPages(): array
  {
    return [
      'index' => Pages\ListHomeHeroes::route('/'),
      'create' => Pages\CreateHomeHero::route('/create'),
      'edit' => Pages\EditHomeHero::route('/{record}/edit'),
    ];
  }
}
