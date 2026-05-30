<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Filament\Resources\PatientResource\RelationManagers;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
public static function canAccess(): bool
{
    return auth()->user()->canAny([
        'voir patients',
        'créer patients',
        'modifier patients',
        'supprimer patients',
    ]);
}

public static function canCreate(): bool
{
    return auth()->user()->can('créer patients');
}

public static function canEdit($record): bool
{
    return auth()->user()->can('modifier patients');
}

public static function canDelete($record): bool
{
    return auth()->user()->can('supprimer patients');
}
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('prenom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('date_naissance')
                    ->required(),
                Forms\Components\TextInput::make('sexe')
                    ->required(),
                Forms\Components\TextInput::make('telephone')
                    ->tel()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\Textarea::make('adresse')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('prenom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_naissance')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sexe'),
                Tables\Columns\TextColumn::make('telephone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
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
                Action::make('create_user_account')
    ->label('Créer un compte web')
    ->icon('heroicon-o-user-plus')
    ->color('success')
    // Hide this button if the patient already has a linked user account
    ->hidden(fn ($record) => $record->user_id !== null) 
    ->form([
        TextInput::make('email')
            ->email()
            ->required()
            ->unique(User::class, 'email'),
        TextInput::make('password')
            ->password()
            ->required()
            ->minLength(8),
        TextInput::make('password_confirmation')
            ->password()
            ->required()
            ->same('password')
            ->minLength(8),
    ])
    ->action(function ($record, array $data) {
        // 1. Create the user
        $user = User::create([
            'name' => $record->nom, // Automatically uses the Patient's existing name
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // $user->assignRole('patient');

        // 2. Link the new user to this patient record
        $record->update([
            'user_id' => $user->id
        ]);
    }),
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

    public static function getEloquentQuery(): Builder
{
    $user = auth()->user();

    // Médecin
    if ($user->hasRole('medecin')) {

        return parent::getEloquentQuery()
            ->whereHas('rendezVous', function ($q) use ($user) {

                $q->where('medecin_id', $user->id);
            });
    }

    // Patient
    if ($user->hasRole('patient')) {

        return parent::getEloquentQuery()
            ->where('user_id', $user->id);
    }

    // Admin + réceptionniste
    return parent::getEloquentQuery();
}
    public function rendezvous()
{
    return $this->hasMany(Rendezvous::class);
}
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }
}
