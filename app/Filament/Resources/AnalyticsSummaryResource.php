<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnalyticsSummaryResource\Pages;
use App\Filament\Resources\AnalyticsSummaryResource\RelationManagers;
use App\Models\AnalyticsSummary;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AnalyticsSummaryResource extends Resource
{
    protected static ?string $model = AnalyticsSummary::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Statistiques';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('event_type')
                    ->required()
                    ->maxLength(255)
                    ->label('Type d\'événement'),
                Forms\Components\TextInput::make('daily_count')
                    ->required()
                    ->numeric()
                    ->label('Nombre quotidien'),
                Forms\Components\DatePicker::make('date')
                    ->required()
                    ->label('Date'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('event_type')
                    ->label('Type d\'événement')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('daily_count')
                    ->label('Nombre quotidien')
                    ->numeric()
                    ->sortable()
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total'),
                    ]),
                Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('event_type')
                    ->label('Type d\'événement')
                    ->options(function () {
                        return AnalyticsSummary::distinct()->pluck('event_type', 'event_type')->toArray();
                    }),
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Date à partir du'),
                        Forms\Components\DatePicker::make('date_until')
                            ->label('Date jusqu\'au'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['date_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date', '<=', $date),
                            );
                    })
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date', 'desc');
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
            'index' => Pages\ListAnalyticsSummaries::route('/'),
            'create' => Pages\CreateAnalyticsSummary::route('/create'),
            'edit' => Pages\EditAnalyticsSummary::route('/{record}/edit'),
        ];
    }
}
