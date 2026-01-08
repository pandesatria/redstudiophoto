<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkResource\Pages;
use App\Filament\Resources\WorkResource\RelationManagers;
use App\Models\Work;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\Select;

class WorkResource extends Resource
{
    protected static ?string $model = Work::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            TextInput::make('title')
                ->label('Judul')
                ->required(),

            Select::make('category')
                ->label('Service')
                ->options([
                    'company profile' => 'Company Profile',
                    'headshot' => 'Headshot',
                    'product photoshoot' => 'Product Photoshoot',
                    'studio rental' => 'Studio Rental',
                    'pre-wedding' => 'Pre-Wedding',
                    'pas photo' => 'Pas Photo',
                    'baby smash cake' => 'Baby Smash Cake',
                    'photobooth service' => 'Photobooth Service',
                    'event documentation' => 'Event Documentation',
                    'equipment rental' => 'Equipment Rental',
                ])
                ->required()
                ->native(false),

            FileUpload::make('image')
                ->label('Foto')
                ->image()
                ->directory('works')
                ->required(),

            Forms\Components\Textarea::make('hover_text')
                ->label('Hover Text / Deskripsi Singkat')
                ->rows(3)
                ->nullable(),
                        
            Toggle::make('is_active')
                ->label('Tampilkan')
                ->default(true),
        ]);
}


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            ImageColumn::make('image')->label('Foto'),
            TextColumn::make('title')->label('Judul'),
            TextColumn::make('category')->label('Kategori'),
            Tables\Columns\TextColumn::make('hover_text')
                ->label('Hover Text')
                ->limit(40),
            ToggleColumn::make('is_active')->label('Active'),
        ])
        ->defaultSort('created_at', 'desc')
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
            'index' => Pages\ListWorks::route('/'),
            'create' => Pages\CreateWork::route('/create'),
            'edit' => Pages\EditWork::route('/{record}/edit'),
        ];
    }
}
