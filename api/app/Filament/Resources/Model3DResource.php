<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Model3DResource\Pages;
use App\Filament\Resources\Model3DResource\RelationManagers;
use App\Models\Model3D;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Model3DResource extends Resource
{
    protected static ?string $model = Model3D::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // User: Only selectable on create, read-only on edit
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'email')
                    ->label('Propriétaire')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->disabled(fn ($record) => $record !== null) // Disabled on edit
                    ->helperText(fn ($record) => $record !== null ? 'Le propriétaire ne peut pas être modifié' : null),
                    
                Forms\Components\TextInput::make('name')
                    ->label('Nom du modèle')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->label('Description'),
                Forms\Components\FileUpload::make('file_path')
                    ->label('Fichier 3D (.glb, .gltf)')
                    ->disk(config('filesystems.default'))
                    ->directory('models')
                    ->visibility('public')
                    ->required(),
                Forms\Components\Select::make('visibility')
                    ->label('Visibilité')
                    ->options([
                        'private' => 'Privé',
                        'public' => 'Public',
                        'featured' => 'Mis en avant',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Owner')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email copié'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Model Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('visibility')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'private' => 'gray',
                        'public' => 'info',
                        'featured' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('conversion_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'processing' => 'info',
                        'failed' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Filtrer par utilisateur')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListModel3DS::route('/'),
            'create' => Pages\CreateModel3D::route('/create'),
            'edit' => Pages\EditModel3D::route('/{record}/edit'),
        ];
    }
}
