<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Filament\Resources\DepositResource;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Support\HtmlString;

class DepositsRelationManager extends RelationManager
{
    protected static string $relationship = 'deposits';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('payment_receipt_preview')
                    ->label('Payment Receipt')
                    ->content(function ($record) {
                        if (!$record?->payment_receipt) {
                            return 'No receipt uploaded';
                        }

                        $url = route('deposits.receipt', $record);

                        return new HtmlString(view('filament.components.payment-receipt-modal', [
                            'receiptUrl' => $url,
                            'thumbnailStyle' => 'max-width: 320px; max-height: 320px; border-radius: 8px;',
                        ])->render());
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name'),
                Tables\Columns\TextColumn::make('user.email')->label('Email'),
                Tables\Columns\TextColumn::make('amount')
                    ->formatStateUsing(fn ($state) => config('app.currency') . number_format($state, 2)),
                Tables\Columns\TextColumn::make('payment_receipt')
                    ->label('Receipt')
                    ->formatStateUsing(function ($state, $record) {
                        $url = $record->payment_receipt ? route('deposits.receipt', $record) : null;

                        return new HtmlString(view('filament.components.payment-receipt-modal', [
                            'receiptUrl' => $url,
                            'thumbnailStyle' => 'width: 48px; height: 48px; object-fit: cover; border-radius: 8px;',
                        ])->render());
                    }),
                Tables\Columns\TextColumn::make('status'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(fn ($record) => DepositResource::approveDeposit($record)),
                Action::make('decline')
                    ->label('Decline')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(fn ($record) => DepositResource::declineDeposit($record)),
            ])
            ->bulkActions([
                // Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
