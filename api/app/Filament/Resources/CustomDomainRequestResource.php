<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomDomainRequestResource\Pages;
use App\Models\CustomDomainRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;
use App\Mail\CustomDomainActivated;

class CustomDomainRequestResource extends Resource
{
    protected static ?string $model = CustomDomainRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'Domaines personnalisés';

    protected static ?string $navigationGroup = 'Entreprise';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Client')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->required()
                    ->disabled(),
                Forms\Components\TextInput::make('domain')
                    ->label('Domaine demandé')
                    ->required()
                    ->disabled(),
                Forms\Components\Select::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => '⏳ En attente',
                        'active' => '✅ Actif',
                        'rejected' => '❌ Rejeté',
                    ])
                    ->required()
                    ->live(),
                Forms\Components\Textarea::make('notes')
                    ->label('Notes admin')
                    ->placeholder('Notes internes ou instructions pour le client...')
                    ->rows(3),
                Forms\Components\DateTimePicker::make('activated_at')
                    ->label('Date d\'activation')
                    ->visible(fn ($get) => $get('status') === 'active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('domain')
                    ->label('Domaine')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'active',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'pending' => 'En attente',
                        'active' => 'Actif',
                        'rejected' => 'Rejeté',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Demandé le')
                    ->dateTime('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('activated_at')
                    ->label('Activé le')
                    ->dateTime('d/m/Y')
                    ->placeholder('-'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'active' => 'Actif',
                        'rejected' => 'Rejeté',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function (CustomDomainRequest $record) {
                        // Send email when activated
                        if ($record->status === 'active' && $record->wasChanged('status')) {
                            $record->update(['activated_at' => now()]);
                            Mail::to($record->user->email)->send(new CustomDomainActivated($record));
                        }
                    }),
                Tables\Actions\Action::make('activate')
                    ->label('Activer')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (CustomDomainRequest $record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Activer le domaine')
                    ->modalDescription('Avez-vous configuré le domaine sur le serveur ? Un email sera envoyé au client.')
                    ->action(function (CustomDomainRequest $record) {
                        $record->update([
                            'status' => 'active',
                            'activated_at' => now(),
                        ]);
                        Mail::to($record->user->email)->send(new CustomDomainActivated($record));
                    }),
            ])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomDomainRequests::route('/'),
            'edit' => Pages\EditCustomDomainRequest::route('/{record}/edit'),
        ];
    }
}
