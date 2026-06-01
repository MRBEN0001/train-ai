<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Livewire\Component;
use Filament\Resources\Form;
use App\Models\CompanyWallet;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\CompanyWalletResource\Pages;
use Illuminate\Database\Eloquent\Model;

class CompanyWalletResource extends Resource
{
    protected static ?string $model = CompanyWallet::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationGroup = 'Company Management';

    protected static ?string $navigationLabel = 'Company Accounts';

    protected static ?string $modelLabel = 'Company Account';

    protected static ?string $pluralModelLabel = 'Company Accounts';

    public static function form(Form $form): Form
    {
        return $form
            ->schema(
                [
                    Forms\Components\TextInput::make('coin')
                        ->label('Account Label')
                        ->required()
                        ->unique(ignoreRecord: true, table: 'company_wallets', column: 'coin')
                        ->default('Naira Account')
                        ->helperText('A short label users will see when choosing where to pay, e.g. Naira Account.'),
                    Forms\Components\TextInput::make('abbr')
                        ->label('Currency Code')
                        ->required()
                        ->default('NGN')
                        ->helperText('Use NGN for naira.'),
                    Forms\Components\TextInput::make('bank_name')
                        ->required()
                        ->label('Bank Name')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('account_name')
                        ->required()
                        ->label('Account Name')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('account_number')
                        ->required()
                        ->label('Account Number')
                        ->maxLength(50)
                        ->helperText('Users will pay for AI packages into this account.'),
                ]
            );
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('coin')->label('Account Label')->searchable(),
                Tables\Columns\TextColumn::make('abbr')->label('Currency'),
                Tables\Columns\TextColumn::make('bank_name')->label('Bank Name')->searchable(),
                Tables\Columns\TextColumn::make('account_name')->label('Account Name')->searchable(),
                Tables\Columns\TextColumn::make('account_number')->label('Account Number')->searchable(),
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
            'index' => Pages\ListCompanyWallets::route('/'),
            'create' => Pages\CreateCompanyWallet::route('/create'),
            'edit' => Pages\EditCompanyWallet::route('/{record}/edit'),
        ];
    }
    public static function canDelete(Model $record): bool
    {
        // Allow deletion if no user accounts are using this company account.
        return $record->coins()->count() === 0;
    }
}
