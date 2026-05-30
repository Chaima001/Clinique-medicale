<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RendezvousResource\Pages;
use App\Filament\Resources\RendezvousResource\RelationManagers;
use App\Models\Rendezvous;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RendezvousResource extends Resource
{
    protected static ?string $model = Rendezvous::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function canAccess(): bool
{
    return auth()->user()->canAny([
        'voir rendezvous',
        'créer rendezvous',
        'modifier rendezvous',
        'supprimer rendezvous',
    ]);
}
public static function getEloquentQuery(): Builder
{
    $user = auth()->user();
    if ($user->hasRole('medecin')) {

        return parent::getEloquentQuery()
            ->where('medecin_id', $user->id);
    }
    if($user->hasRole('patient')){
        return parent::getEloquentQuery()
        ->where('patient_id',$user->id);
    }
    // Admin + réceptionniste
    return parent::getEloquentQuery();
}

public static function canCreate(): bool
{
    return auth()->user()->role !=='medecin';
}

public static function canEdit($record): bool
{
    return auth()->user()->role !== 'medecin';
    }

public static function canDelete($record): bool
{
    return auth()->user()->role !== 'medecin';
}
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Forms\Components\Select::make('patient_id')
                ->label('Patient')
                ->relationship('patient', 'nom')
                ->searchable()
                ->required(),
            Forms\Components\Select::make('medecin_id')
                ->label('Médecin')
                ->relationship('medecin', 'name')
                ->searchable()
                ->required(),
            Forms\Components\DatePicker::make('date')
                ->label('Date')
                ->required(),
            Forms\Components\TimePicker::make('heure')
                ->label('Heure')
                ->required(),
            Forms\Components\Select::make('statut')
                ->label('Statut')
                ->options([
                    'en_attente' => 'En attente',
                    'confirme' => 'Confirmé',
                    'annule' => 'Annulé',
                ])
                ->default('en_attente')
                ->required(),
            Forms\Components\Textarea::make('motif')
                ->label('Motif')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
        ->label('Date')
        ->date('d/m/Y'),
        Tables\Columns\TextColumn::make('heure')
        ->label('Heure'),
        Tables\Columns\TextColumn::make('motif')
        ->label('Motif')
        ->limit(30),
        Tables\Columns\BadgeColumn::make('statut')
        ->label('Statut')
        ->colors([
            'warning' => 'en_attente',
            'success' => 'confirme',
            'danger' => 'annule',
               

        ]),
            ])
            ->filters([
                //
            ])
          ->actions([
         Tables\Actions\EditAction::make()
        ->visible(fn() => auth()->user()->can('modifier rendezvous')),
        Tables\Actions\Action::make('approuver')
        ->label('Approuver')
        ->color('success')
        ->action(fn($record) => $record->update(['statut' => 'confirme']))
        ->visible(fn($record) => 
            $record->statut === 'en_attente' && 
            auth()->user()->can('approuver rendezvous')),
        Tables\Actions\Action::make('annuler')
        ->label('Annuler')
        ->color('danger')
        ->action(fn($record) => $record->update(['statut' => 'annule']))
        ->visible(fn($record) => 
            $record->statut === 'en_attente' && 
            auth()->user()->can('approuver rendezvous')),
        Tables\Actions\DeleteAction::make()
        ->visible(fn() => auth()->user()->can('supprimer rendezvous')),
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
            'index' => Pages\ListRendezvouses::route('/'),
            'create' => Pages\CreateRendezvous::route('/create'),
            'edit' => Pages\EditRendezvous::route('/{record}/edit'),
        ];
    }
}
