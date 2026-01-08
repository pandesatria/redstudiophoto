<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;
use App\Filament\Resources\PortfolioResource\RelationManagers;
use App\Models\Portfolio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;

class PortfolioResource extends Resource
{
    protected static ?string $model = \App\Models\Portfolio::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Forms\Components\FileUpload::make('image')
                ->directory('portfolio')
                ->image()
                ->required(),

            Forms\Components\Select::make('page')
                ->options([
                    'works'  => 'Works',
                    'works2' => 'Works 2',
                    'works3' => 'Works 3',
                    'works4' => 'Works 4',
                ])
                ->required(),

            Forms\Components\Select::make('slot')
                ->options([
                    'main'   => 'Main',
                    'grid_1' => 'Grid 1',
                    'grid_2' => 'Grid 2',
                    'grid_3' => 'Grid 3',
                    'grid_4' => 'Grid 4',
                    'grid_5' => 'Grid 5',
                    'grid_6' => 'Grid 6',
                    'grid_7' => 'Grid 7',
                    'grid_8' => 'Grid 8',
                ])
                ->required(),
        ]);
}

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            ImageColumn::make('image')
                ->disk('public')
                ->label('Image'),

            TextColumn::make('page')
                ->sortable()
                ->searchable(),

            TextColumn::make('slot')
                ->sortable()
                ->searchable(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit' => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
    
}
