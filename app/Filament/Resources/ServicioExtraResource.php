<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServicioExtraResource\Pages;
use App\Filament\Resources\ServicioExtraResource\RelationManagers;
use App\Models\ServicioExtra;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServicioExtraResource extends Resource
{
    protected static ?string $model = ServicioExtra::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nombre_servicio')
                    ->label('Nombre del servicio')
                    ->placeholder('Ingrese el nombre del servicio')
                    // ->helperText('Máximo 30 caracteres')
                    ->required()
                    ->maxLength(30),
                Forms\Components\TextInput::make('precio')  // Nombre del campo en la base de datos
                    ->label('Precio')     // Etiqueta que se mostrará
                    ->numeric()            // Asegura que solo se ingresen números
                    ->inputMode('decimal') // Especifica que es un campo decimal
                    ->step(0.01)           // Permite incrementos/decrementos de 0.01
                    ->required(),
                Forms\Components\Textarea::make('descripcion')
                    ->label('Descripción')
                    ->placeholder('Escribe aquí la descripcion...')
                    ->columnSpanFull() // Ocupa todo el ancho disponible
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre_servicio')
                    ->searchable(),
                Tables\Columns\TextColumn::make('precio')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('descripcion'),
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
            'index' => Pages\ListServicioExtras::route('/'),
            'create' => Pages\CreateServicioExtra::route('/create'),
            'edit' => Pages\EditServicioExtra::route('/{record}/edit'),
        ];
    }
}
