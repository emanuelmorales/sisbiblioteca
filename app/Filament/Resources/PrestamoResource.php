<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrestamoResource\Pages;
use App\Filament\Resources\PrestamoResource\RelationManagers;
use App\Models\Prestamo;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PrestamoResource extends Resource
{
    protected static ?string $model = Prestamo::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                // agregamos un section para mejorar la vista del formulartio, como contenido en un card. Para ello agregamos Section y dentro schema y dentro agregamos los campos
                Section::make('Información del Préstamo')
                    ->schema([

                        // modificar el campo para que sea un select relacionado con el modelo estudiantes
                        Forms\Components\Select::make('estudiante_id')
                            ->label('Estudiante')
                            // indica que se mostrara el campo nombre del modelo estudiante
                            ->relationship('estudiante', 'nombre')
                            // habilita la busqueda en el select
                            ->searchable()
                            // carga previa de los datos para mejorar el rendimiento
                            ->preload()
                            ->required(),
                        // modificar el campo para que sea un select relacionado con el modelo libro
                        Forms\Components\Select::make('libro_id')
                            ->label('Libro')
                            // indica que se mostrara el campo titulo del modelo libro
                            ->relationship('libro', 'titulo')
                            // habilita la busqueda en el select
                            ->searchable()
                            // carga previa de los datos para mejorar el rendimiento
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('fecha_prestamo')
                            ->required(),
                        Forms\Components\DatePicker::make('fecha_devolucion'),
                        Forms\Components\TextInput::make('estado')
                            ->maxLength(255)
                            ->default(null),

                    ])->columns(3), //nos indica la cantidad de columnas que tendra el formulario. Por defecto se presenta en 2 columnas

            ]); //nos indica la cantidad de columnas que tendra el formulario. Por defecto se presenta en 2 columnas
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('estudiante.nombre') // hacemos referencia al campo nombre del modelo estudiante
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('libro.titulo') //hacemos referencia al campo titulo del modelo libro
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_prestamo')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_devolucion')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('estado')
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
                Tables\Actions\DeleteAction::make(), //permite visualizar el boton de eliminar en la tabla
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
            'index' => Pages\ListPrestamos::route('/'),
            'create' => Pages\CreatePrestamo::route('/create'),
            'edit' => Pages\EditPrestamo::route('/{record}/edit'),
        ];
    }
}
