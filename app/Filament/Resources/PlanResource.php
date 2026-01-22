<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Plan;
use Filament\Tables;
use Faker\Core\Number;
use Livewire\Component;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PlanResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PlanResource\RelationManagers;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static ?string $navigationIcon = 'heroicon-o-pencil';

    protected static ?string $navigationGroup = 'Company Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Plan Name')
                    ->required()
                    ->helperText('Enter the plan name (e.g., Bronze, Silver, Gold)'),
                Forms\Components\TextInput::make('min')
                    ->label('Minimum Investment Amount')
                    ->required()
                    ->placeholder('E.g., 1000 for $1000')
                    ->numeric()
                    ->helperText('Minimum amount users can invest in this plan'),
                Forms\Components\TextInput::make('max')
                    ->label('Maximum Investment Amount')
                    ->required()
                    ->placeholder('E.g., 10000 for $10000')
                    ->numeric()
                    ->helperText('Maximum amount users can invest in this plan'),
                Forms\Components\Placeholder::make('return_info')
                    ->label('Return Information')
                    ->content('All plans have a flat 1% daily return. Investment period is 30 days. This is automatically calculated by the system.'),
                Forms\Components\Placeholder::make('referral_info')
                    ->label('Referral Information')
                    ->content('Referral bonus is fixed at $1 per referral + 100 AG tokens. This is automatically given when a referred user makes an investment.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Plan Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('min')
                    ->label('Min Amount')
                    ->formatStateUsing(fn ($state) => '$' . number_format($state, 2))
                    ->sortable(),
                Tables\Columns\TextColumn::make('max')
                    ->label('Max Amount')
                    ->formatStateUsing(fn ($state) => '$' . number_format($state, 2))
                    ->sortable(),
                Tables\Columns\TextColumn::make('return_info')
                    ->label('Daily Return')
                    ->default('1% (Fixed)'),
                Tables\Columns\TextColumn::make('referral_info')
                    ->label('Referral Bonus')
                    ->default('$1 + 100 AG Tokens'),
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
            'index' => Pages\ListPlans::route('/'),
            'create' => Pages\CreatePlan::route('/create'),
            'edit' => Pages\EditPlan::route('/{record}/edit'),
        ];
    }
}
