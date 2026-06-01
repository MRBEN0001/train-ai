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
                Forms\Components\FileUpload::make('plan_image')
                    ->label('AI Image')
                    ->image()
                    ->disk('public')
                    ->directory('plan-images')
                    ->visibility('public')
                    ->maxSize(4096)
                    ->helperText('Upload the AI image that should show before this package name.'),
                Forms\Components\TextInput::make('name')
                    ->label('AI Package Name')
                    ->required()
                    ->helperText('Enter the AI package name (e.g., Bronze, Silver, Gold)'),
                Forms\Components\TextInput::make('min')
                    ->label('Minimum Investment Amount')
                    ->required()
                    ->placeholder('E.g., 1000 for ₦1000')
                    ->numeric()
                    ->helperText('Minimum amount users can invest in this plan'),
                Forms\Components\TextInput::make('max')
                    ->label('Maximum Investment Amount')
                    ->required()
                    ->placeholder('E.g., 10000 for ₦10000')
                    ->numeric()
                    ->helperText('Maximum amount users can invest in this plan'),
                Forms\Components\Placeholder::make('return_info')
                    ->label('Return Information')
                    ->content('All AI packages have a flat 50% ROI over 30 days. Capital plus ROI is paid into the user balance daily.'),
                Forms\Components\Placeholder::make('referral_info')
                    ->label('Referral Information')
                    ->content('Referral bonus is 20% of each AI package bought by a referred user. It is credited after the referred user buys.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('plan_image')
                    ->label('AI Image')
                    ->getStateUsing(fn (Plan $record) => $record->plan_image ? route('plans.image', $record) : null)
                    ->size(48)
                    ->square(),
                Tables\Columns\TextColumn::make('name')
                    ->label('AI Package')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('min')
                    ->label('Min Amount')
                    ->formatStateUsing(fn ($state) => config('app.currency') . number_format($state, 2))
                    ->sortable(),
                Tables\Columns\TextColumn::make('max')
                    ->label('Max Amount')
                    ->formatStateUsing(fn ($state) => config('app.currency') . number_format($state, 2))
                    ->sortable(),
                Tables\Columns\TextColumn::make('return_info')
                    ->label('Return')
                    ->default('50% ROI / 30 days'),
                Tables\Columns\TextColumn::make('referral_info')
                    ->label('Referral Bonus')
                    ->default('20% of referred AI purchase'),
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
