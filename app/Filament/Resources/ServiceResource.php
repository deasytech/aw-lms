<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
  protected static ?string $model = Service::class;

  protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

  protected static ?string $navigationGroup = 'Frontend';

  protected static ?int $navigationSort = 2;

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Section::make('Service Information')
          ->schema([
            Forms\Components\Grid::make(2)
              ->schema([
                Forms\Components\TextInput::make('title')
                  ->required()
                  ->maxLength(255)
                  ->live(onBlur: true)
                  ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                    if ($operation !== 'create') {
                      return;
                    }

                    $set('slug', Str::slug($state));
                  }),

                Forms\Components\TextInput::make('slug')
                  ->disabled()
                  ->dehydrated()
                  ->required()
                  ->maxLength(255)
                  ->unique(Service::class, 'slug', ignoreRecord: true),
              ]),

            Forms\Components\Textarea::make('description')
              ->maxLength(500)
              ->columnSpanFull(),

            Forms\Components\RichEditor::make('content')
              ->columnSpanFull(),

            Forms\Components\Grid::make(2)
              ->schema([
                Forms\Components\FileUpload::make('images')
                  ->image()
                  ->imageEditor()
                  ->directory('services')
                  ->multiple()
                  ->reorderable()
                  ->columnSpan(1),

                Forms\Components\FileUpload::make('thumbnail')
                  ->image()
                  ->imageEditor()
                  ->directory('services/thumbnails')
                  ->columnSpan(1),
              ]),
          ]),

        Forms\Components\Section::make('SEO & Meta')
          ->schema([
            Forms\Components\TextInput::make('meta_title')
              ->maxLength(255),

            Forms\Components\Textarea::make('meta_description')
              ->maxLength(500),
          ]),

        Forms\Components\Section::make('Settings')
          ->schema([
            Forms\Components\Grid::make(3)
              ->schema([
                Forms\Components\Toggle::make('status')
                  ->inline(false)
                  ->default(true),

                Forms\Components\Toggle::make('featured')
                  ->inline(false),

                Forms\Components\TextInput::make('order')
                  ->numeric()
                  ->default(0),
              ]),
          ]),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\ImageColumn::make('thumbnail')
          ->label('Thumbnail')
          ->size(60),

        Tables\Columns\TextColumn::make('title')
          ->searchable()
          ->sortable(),

        Tables\Columns\TextColumn::make('slug')
          ->searchable()
          ->sortable(),

        Tables\Columns\IconColumn::make('status')
          ->boolean()
          ->label('Active'),

        Tables\Columns\IconColumn::make('featured')
          ->boolean()
          ->label('Featured'),

        Tables\Columns\TextColumn::make('order')
          ->numeric()
          ->sortable(),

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
        Tables\Filters\TrashedFilter::make(),
        Tables\Filters\SelectFilter::make('status')
          ->options([
            '1' => 'Active',
            '0' => 'Inactive',
          ]),
        Tables\Filters\SelectFilter::make('featured')
          ->options([
            '1' => 'Featured',
            '0' => 'Not Featured',
          ]),
      ])
      ->actions([
        Tables\Actions\ViewAction::make(),
        Tables\Actions\EditAction::make(),
        Tables\Actions\DeleteAction::make(),
        Tables\Actions\ForceDeleteAction::make(),
        Tables\Actions\RestoreAction::make(),
      ])
      ->bulkActions([
        Tables\Actions\BulkActionGroup::make([
          Tables\Actions\DeleteBulkAction::make(),
          Tables\Actions\ForceDeleteBulkAction::make(),
          Tables\Actions\RestoreBulkAction::make(),
        ]),
      ])
      ->defaultSort('order', 'asc');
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
      'index' => Pages\ListServices::route('/'),
      'create' => Pages\CreateService::route('/create'),
      'view' => Pages\ViewService::route('/{record}'),
      'edit' => Pages\EditService::route('/{record}/edit'),
    ];
  }

  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->withoutGlobalScopes([
        SoftDeletingScope::class,
      ]);
  }
}
