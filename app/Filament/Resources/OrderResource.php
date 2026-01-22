<?php

namespace App\Filament\Resources;

use App\Enums\OrderEnum;
use App\Enums\PaymentEnum;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Helpers\Auth;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Log;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationGroup = 'Order Management';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected $listeners = [
        'refresh' => '$refresh',
    ];

    public static function table(Table $table): Table
    {
        return $table
            ->headerActions([
                Action::make('refresh')
                    ->label('Refresh Orders')
                    ->icon('heroicon-o-arrow-path')
                    ->action(fn() => [
                        Notification::make()
                            ->title('Refreshed')
                            ->success()
                            ->send()
                    ]),
            ])
            ->columns([
                TextColumn::make('book.title')
                    ->label('Book Title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quantity')
                    ->label('Quantity')
                    ->alignCenter(),
                TextColumn::make('total_price')
                    ->formatStateUsing(fn(Order $order): string => 'IDR. ' . number_format($order->total_price, 0, ',', '.'))
                    ->alignCenter()
                    ->label('Total Price'),
                TextColumn::make('payment_method')
                    ->formatStateUsing(fn($state) => match ($state) {
                        'bca' => 'Bank BCA',
                        'bri' => 'Bank BRI',
                        'paypal' => 'Paypal',
                    })
                    ->alignCenter()
                    ->label('Payment Method'),
                BadgeColumn::make('payment_status')
                    ->label('Payment Status')
                    ->alignCenter()
                    ->formatStateUsing(fn(PaymentEnum $state): string => match ($state) {
                        PaymentEnum::PENDING => 'Pending',
                        PaymentEnum::PAID => 'Paid',
                        PaymentEnum::CANCELLED => 'Cancelled',
                        PaymentEnum::REFUNDED => 'Refunded',
                        PaymentEnum::FAILED => 'Failed',
                        default => 'Unknown',
                    })
                    ->colors([
                        'warning' => fn(PaymentEnum $state) => $state === PaymentEnum::PENDING,
                        'success' => fn(PaymentEnum $state) => $state === PaymentEnum::PAID,
                        'danger' => fn(PaymentEnum $state) => in_array($state, [PaymentEnum::CANCELLED, PaymentEnum::FAILED]),
                        'info' => fn(PaymentEnum $state) => $state === PaymentEnum::REFUNDED,
                    ])
                    ->sortable(),

                BadgeColumn::make('order_status')
                    ->label('Order Status')
                    ->alignCenter()
                    ->formatStateUsing(fn(OrderEnum $state): string => match ($state) {
                        OrderEnum::PENDING => 'Pending',
                        OrderEnum::CONFIRMED => 'Confirmed',
                        OrderEnum::DELIVERED => 'Delivered',
                        OrderEnum::RETURNED => 'Returned',
                        OrderEnum::CANCELLED => 'Cancelled',
                        default => 'Unknown',
                    })
                    ->colors([
                        'warning' => fn(OrderEnum $state) => $state === OrderEnum::PENDING,
                        'success' => fn(OrderEnum $state) => in_array($state, [OrderEnum::CONFIRMED, OrderEnum::DELIVERED]),
                        'danger' => fn(OrderEnum $state) => in_array($state, [OrderEnum::RETURNED, OrderEnum::CANCELLED])
                    ])
                    ->sortable()
            ])
            ->filters([
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make(),
                    Action::make('confirm_order')
                        ->label('Confirm Order')
                        ->icon('heroicon-o-check-circle')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you want to confirm this order?')
                        ->visible(fn(Order $order) => $order->order_status === OrderEnum::PENDING && (new Auth)->checkAdmin())
                        ->action(fn(Order $order) => [
                            $order->approveOrder(),
                            Notification::make()
                                ->title('Order Confirmed')
                                ->body('Order has been confirmed successfully.')
                                ->icon('heroicon-o-check-circle')
                                ->send(),
                        ]),
                    Action::make('cancel_order')
                        ->label('Cancel Order')
                        ->icon('heroicon-o-x-circle')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you want to cancel this order?')
                        ->visible(fn(Order $order) => $order->order_status === OrderEnum::PENDING && (new Auth)->checkAdmin())
                        ->action(fn(Order $order): array => [
                            $order->cancelOrder(),
                            Notification::make()
                                ->title('Cancel Confirmed')
                                ->body('Cancel has been confirmed successfully.')
                                ->icon('heroicon-o-check-circle')
                                ->send(),
                        ]),
                    Action::make('paid_order')
                        ->label('Paid Order')
                        ->icon('heroicon-o-currency-dollar')
                        ->visible(fn(Order $order): bool => $order->order_status === OrderEnum::CONFIRMED && (new Auth)->checkUser() && $order->payment_status === PaymentEnum::PENDING)
                        ->form([
                            Section::make([
                                Forms\Components\TextInput::make('total_price')
                                    ->label('Total Price')
                                    ->default(fn(Order $record): string => 'IDR. ' . number_format($record->total_price, 0, ',', '.'))
                                    ->disabled(),
                                Forms\Components\Select::make('payment_method')
                                    ->label('Payment Method')
                                    ->options([
                                        'bca' => 'Bank BCA',
                                        'bri' => 'Bank BRI',
                                        'paypal' => 'Paypal',
                                    ])
                                    ->required(),
                            ]),
                        ])
                        ->action(function (Order $order) {
                            try {
                                $order->paidOrder();
                                Notification::make()
                                    ->title('Order Paid')
                                    ->body('Order has been paid successfully.')
                                    ->icon('heroicon-o-currency-dollar')
                                    ->send();
                            } catch (\Throwable $e) {
                                Log::info($e->getMessage());
                                Notification::make()
                                    ->title('Payment Failed')
                                    ->body('Payment failed. Please try again.')
                                    ->icon('heroicon-o-x-circle')
                                    ->send();
                            }
                        })
                        ->after(fn(Order $order) => [
                            Action::make('download_invoice')
                                ->label('Download Invoice')
                                ->icon('heroicon-o-document-download')
                                ->url(route('order.invoice', $order->id))
                                ->visible(fn(Order $order) => $order->payment_status === PaymentEnum::PAID),
                        ]),
                    Action::make('download_invoice')
                        ->label('Download Invoice')
                        ->icon('heroicon-o-arrow-down-on-square')
                        ->visible(fn(Order $order) => (new Auth)->checkUser() && $order->payment_status === PaymentEnum::PAID)
                        ->url(fn (Order $order) => route('order.invoice', $order->id))
                ]),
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
            'index' => Pages\ListOrders::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        if ((new Auth)->checkUser()) {
            return parent::getEloquentQuery()->where('user_id', auth()->user()->id);
        }

        return parent::getEloquentQuery();
    }
}
