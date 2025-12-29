<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('plan')
                    ->options([
                        'free' => 'Free',
                        'pro' => 'Pro',
                        'enterprise' => 'Enterprise',
                    ])
                    ->required(),
                Forms\Components\DateTimePicker::make('email_verified_at'),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => \Illuminate\Support\Facades\Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('plan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'free' => 'gray',
                        'pro' => 'info',
                        'enterprise' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('models_quota')
                    ->label('Modèles')
                    ->getStateUsing(function ($record) {
                        $usage = $record->getUsage();
                        $limit = $usage['models']['limit'] === -1 ? '∞' : $usage['models']['limit'];
                        return $usage['models']['used'] . ' / ' . $limit;
                    })
                    ->badge()
                    ->color(function ($record) {
                        $usage = $record->getUsage();
                        if ($usage['models']['limit'] === -1) return 'success';
                        $percentage = $usage['models']['used'] / max(1, $usage['models']['limit']);
                        return $percentage >= 1 ? 'danger' : ($percentage >= 0.8 ? 'warning' : 'success');
                    }),
                Tables\Columns\TextColumn::make('collections_quota')
                    ->label('Collections')
                    ->getStateUsing(function ($record) {
                        $usage = $record->getUsage();
                        $limit = $usage['collections']['limit'] === -1 ? '∞' : $usage['collections']['limit'];
                        return $usage['collections']['used'] . ' / ' . $limit;
                    })
                    ->badge()
                    ->color(function ($record) {
                        $usage = $record->getUsage();
                        if ($usage['collections']['limit'] === -1) return 'success';
                        $percentage = $usage['collections']['used'] / max(1, $usage['collections']['limit']);
                        return $percentage >= 1 ? 'danger' : ($percentage >= 0.8 ? 'warning' : 'success');
                    }),
                Tables\Columns\TextColumn::make('views_quota')
                    ->label('Vues/mois')
                    ->getStateUsing(function ($record) {
                        $usage = $record->getUsage();
                        $limit = $usage['views']['limit'] === -1 ? '∞' : $usage['views']['limit'];
                        return $usage['views']['used'] . ' / ' . $limit;
                    })
                    ->badge()
                    ->color(function ($record) {
                        $usage = $record->getUsage();
                        if ($usage['views']['limit'] === -1) return 'success';
                        $percentage = $usage['views']['used'] / max(1, $usage['views']['limit']);
                        return $percentage >= 1 ? 'danger' : ($percentage >= 0.8 ? 'warning' : 'success');
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('plan')
                    ->options([
                        'free' => 'Free',
                        'pro' => 'Pro',
                        'enterprise' => 'Enterprise',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
