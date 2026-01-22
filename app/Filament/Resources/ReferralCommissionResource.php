<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferralCommissionResource\Pages;
use App\Filament\Resources\ReferralCommissionResource\RelationManagers;
use App\Models\ReferralCommission;
use App\Models\AgToken;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReferralCommissionResource extends Resource
{
    protected static ?string $model = ReferralCommission::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationGroup = 'Manage User';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->searchable(),
                Tables\Columns\TextColumn::make('commission')
                    ->label('Reward')
                    ->formatStateUsing(function ($record) {
                        // Check what commission was actually given
                        $commissionAmount = $record->commission ?? 0;
                        $commissionDisplay = $commissionAmount > 0 
                            ? '$' . number_format($commissionAmount, 2) 
                            : '$0';
                        
                        // Find the AG tokens actually given for this referral commission
                        $investment = $record->investment;
                        $agTokenAmount = 0;
                        
                        if ($investment) {
                            // Find AG token created for this referral (same referrer, same referred user, same day)
                            $agToken = AgToken::where('user_id', $record->user_id)
                                ->where('source', 'referral')
                                ->where('referral_id', $investment->user_id)
                                ->whereDate('created_at', $record->created_at->toDateString())
                                ->first();
                            
                            if ($agToken) {
                                $agTokenAmount = $agToken->amount ?? 0;
                            }
                        }
                        
                        $agTokenDisplay = $agTokenAmount > 0 
                            ? number_format($agTokenAmount) . ' AG Tokens' 
                            : '0 AG Tokens';
                        
                        // Show both rewards
                        return $commissionDisplay . ' + ' . $agTokenDisplay;
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('is_paid')
                    ->label('Paid')
                    ->formatStateUsing(function ($record) {
                        // Check commission payment status
                        $commissionPaid = $record->is_paid ?? false;
                        $commissionAmount = $record->commission ?? 0;
                        $hasCommission = $commissionAmount > 0;
                        
                        // Check AG token payment status (if token was actually given)
                        $investment = $record->investment;
                        $agTokenGiven = false;
                        
                        if ($investment) {
                            $agToken = AgToken::where('user_id', $record->user_id)
                                ->where('source', 'referral')
                                ->where('referral_id', $investment->user_id)
                                ->whereDate('created_at', $record->created_at->toDateString())
                                ->first();
                            
                            $agTokenGiven = $agToken !== null;
                        }
                        
                        // If both rewards were given and commission is paid, show "Paid"
                        if ($hasCommission && $agTokenGiven && $commissionPaid) {
                            return 'Paid';
                        }
                        
                        // Otherwise show which one(s) were paid
                        $statusParts = [];
                        
                        if ($hasCommission && $commissionPaid) {
                            $statusParts[] = 'Commission: Paid';
                        }
                        
                        if ($agTokenGiven) {
                            // AG tokens are considered "paid" if they were given (created in database)
                            $statusParts[] = 'AG Tokens: Paid';
                        }
                        
                        // If neither was paid, show both as unpaid
                        if (empty($statusParts)) {
                            if ($hasCommission) {
                                $statusParts[] = 'Commission: Unpaid';
                            }
                            if ($agTokenGiven) {
                                $statusParts[] = 'AG Tokens: Unpaid';
                            }
                        }
                        
                        return empty($statusParts) ? 'No rewards given' : implode(', ', $statusParts);
                    })
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListReferralCommissions::route('/'),
            'create' => Pages\CreateReferralCommission::route('/create'),
            'edit' => Pages\EditReferralCommission::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }
}
