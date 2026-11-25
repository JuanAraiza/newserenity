<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('path')
                    ->label('Imagen')
                    ->disk('public')
                    ->directory('properties')
                    ->image()
                    ->imageEditor()
                    ->required(),
                TextInput::make('sort_order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Toggle::make('is_cover')
                    ->label('Portada')
                    ->default(false)
                    ->required()
                    ->inline(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('path')
            ->columns([
                ImageColumn::make('path')
                    ->label('Preview')
                    ->disk('public')
                    ->square(),
                TextColumn::make('sort_order')
                    ->label('Orden')
                    ->sortable(),
                IconColumn::make('is_cover')
                    ->label('Portada')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Actualizada')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->after(function ($record, array $data): void {
                        if (!empty($data['is_cover'])) {
                            $record->property->images()
                                ->where('id', '!=', $record->id)
                                ->update(['is_cover' => false]);
                        }
                    }),
            ])
            ->recordActions([
                Action::make('set_cover')
                    ->label('Marcar portada')
                    ->icon('heroicon-o-star')
                    ->visible(fn ($record): bool => !$record->is_cover)
                    ->action(function ($record): void {
                        $record->property->images()->update(['is_cover' => false]);
                        $record->update(['is_cover' => true]);
                    }),
                EditAction::make()
                    ->after(function ($record, array $data): void {
                        if (!empty($data['is_cover'])) {
                            $record->property->images()
                                ->where('id', '!=', $record->id)
                                ->update(['is_cover' => false]);
                        }
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('normalize_order')
                        ->label('Reasignar orden')
                        ->icon('heroicon-o-bars-3-bottom-left')
                        ->requiresConfirmation()
                        ->action(function ($records): void {
                            $records
                                ->sortBy([
                                    ['sort_order', 'asc'],
                                    ['id', 'asc'],
                                ])
                                ->values()
                                ->each(function ($record, int $index): void {
                                    $record->update(['sort_order' => $index + 1]);
                                });
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }
}
