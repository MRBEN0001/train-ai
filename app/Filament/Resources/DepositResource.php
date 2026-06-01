<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepositResource\Pages;
use App\Filament\Resources\DepositResource\RelationManagers;
use App\Mail\DepositApprovalMail;
use App\Mail\DepositDeclineMail;
use App\Models\Account;
use App\Models\Coin;
use App\Models\Deposit;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class DepositResource extends Resource
{
    protected static ?string $model = Deposit::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('user_name')
                    ->label('User')
                    ->content(fn (?Deposit $record) => $record?->user?->name ?? 'N/A'),
                Forms\Components\Placeholder::make('user_email')
                    ->label('Email')
                    ->content(fn (?Deposit $record) => $record?->user?->email ?? 'N/A'),
                Forms\Components\TextInput::make('amount')
                    ->label('Amount')
                    ->disabled(),
                Forms\Components\Placeholder::make('payment_receipt_preview')
                    ->label('Payment Receipt')
                    ->content(function (?Deposit $record) {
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
                Tables\Columns\TextColumn::make('user.name')->searchable(),
                Tables\Columns\TextColumn::make('user.email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->formatStateUsing(fn ($state) => config('app.currency') . number_format($state, 2)),
                Tables\Columns\TextColumn::make('payment_receipt')
                    ->label('Receipt')
                    ->formatStateUsing(function ($state, Deposit $record) {
                        $url = $record->payment_receipt ? route('deposits.receipt', $record) : null;

                        return new HtmlString(view('filament.components.payment-receipt-modal', [
                            'receiptUrl' => $url,
                            'thumbnailStyle' => 'width: 48px; height: 48px; object-fit: cover; border-radius: 8px;',
                        ])->render());
                    }),
                Tables\Columns\TextColumn::make('status')->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('View'),
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(fn (Deposit $record) => static::approveDeposit($record)),
                Tables\Actions\Action::make('decline')
                    ->label('Decline')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(fn (Deposit $record) => static::declineDeposit($record)),
            ]);
    }

    public static function approveDeposit(Deposit $deposit): void
    {
        DB::transaction(function () use ($deposit) {
            $deposit->refresh();

            if ($deposit->status === 'approved') {
                return;
            }

            $user = $deposit->user;
            $account = $user->account ?: Account::create(['user_id' => $user->id]);

            $account->update([
                'balance' => $account->balance + $deposit->amount,
            ]);

            $coin = Coin::firstOrCreate(
                [
                    'user_id' => $deposit->user_id,
                    'company_wallet_id' => $deposit->company_wallet_id,
                ],
                [
                    'wallet_address' => '',
                    'balance' => 0,
                ]
            );

            $coin->update([
                'balance' => $coin->balance + $deposit->amount,
            ]);

            $deposit->update([
                'status' => 'approved',
            ]);
        });

        static::sendDepositStatusMail($deposit->fresh(), 'approved');

        Notification::make()
            ->title('Deposit approved and balance credited')
            ->success()
            ->send();
    }

    public static function declineDeposit(Deposit $deposit): void
    {
        $deposit->update([
            'status' => 'declined',
        ]);

        static::sendDepositStatusMail($deposit->fresh(), 'declined');

        Notification::make()
            ->title('Deposit declined')
            ->danger()
            ->send();
    }

    private static function sendDepositStatusMail(Deposit $deposit, string $status): void
    {
        try {
            $mailData = [
                'name' => $deposit->user->name,
                'amount' => $deposit->amount,
                'coin' => $deposit->companyWallet->coin,
            ];

            $mailable = $status === 'approved'
                ? new DepositApprovalMail($mailData)
                : new DepositDeclineMail($mailData);

            Mail::to($deposit->user->email)->send($mailable);
        } catch (\Throwable $error) {
            Log::error('SMTP network error:' . $error->getMessage());
        }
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
            'index' => Pages\ListDeposits::route('/'),
            'create' => Pages\CreateDeposit::route('/create'),
            'edit' => Pages\EditDeposit::route('/{record}/edit'),
        ];
    }
}
