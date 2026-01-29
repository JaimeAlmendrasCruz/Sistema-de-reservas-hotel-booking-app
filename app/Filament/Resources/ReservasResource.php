<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservasResource\Pages;
use App\Filament\Resources\ReservasResource\RelationManagers;
use App\Models\Reserva;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Get;

class ReservasResource extends Resource
{
    protected static ?string $model = Reserva::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('usuarioId')
                    ->label('Usuario')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('habitacionId')
                    ->label('Habitación')
                    ->relationship('room', 'codigo')
                    ->searchable()
                    ->preload(),
                Forms\Components\DatePicker::make('fecha_entrada')
                    ->minDate(now()->toDateString())
                    ->rules(['after_or_equal:today']),
                Forms\Components\DatePicker::make('fecha_salida')
                    ->label('Fecha de salida')
                    ->minDate(function ($get) {  // Así se hace en Filament 2.x
                        return $get('fecha_entrada') ?: now()->toDateString();
                    })
                    ->rules([
                        'required',
                        'after_or_equal:fecha_entrada'
                    ])
                    ->required(),
                Forms\Components\Hidden::make('fecha_creacion')
                    ->default(now()),
                Forms\Components\Select::make('estado_reserva')
                    ->label('Estado reserva')
                    ->relationship('reserva_state', 'estado')->searchable()->preload(),
                Forms\Components\TextInput::make('monto_total')  // Nombre del campo en la base de datos
                    ->label('Monto Total')     // Etiqueta que se mostrará
                    ->numeric()            // Asegura que solo se ingresen números
                    ->inputMode('decimal') // Especifica que es un campo decimal
                    ->step(0.01)           // Permite incrementos/decrementos de 0.01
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
                    ->label('Usuario')
                    ->searchable(),
                Tables\Columns\TextColumn::make('room.codigo')
                    ->label('Habitacion'),
                Tables\Columns\TextColumn::make('fecha_entrada')
                    ->date('j M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_salida')
                    ->date('j M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creacion')
                    ->date('j M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('monto_total')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reserva_state.estado')
                    ->label('Estado')
                    ->searchable(),
            ])
            ->filters([
                //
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
            'index' => Pages\ListReservas::route('/'),
            'create' => Pages\CreateReservas::route('/create'),
            'edit' => Pages\EditReservas::route('/{record}/edit'),
        ];
    }
}
