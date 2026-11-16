<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Filament\Resources\InvoiceResource\RelationManagers;
use App\Models\Invoice;
use App\Models\User;
use App\Services\InvoiceService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Financial Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'invoice_number';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Customer Information')
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('customer_email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('customer_phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('customer_company')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('customer_address')
                            ->rows(3)
                            ->maxLength(65535),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Invoice Details')
                    ->schema([
                        Forms\Components\TextInput::make('invoice_number')
                            ->disabled()
                            ->dehydrated()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Will be generated automatically'),
                        Forms\Components\DatePicker::make('invoice_date')
                            ->required()
                            ->default(now()),
                        Forms\Components\DatePicker::make('due_date')
                            ->minDate(fn($get) => $get('invoice_date') ?? now()),
                        Forms\Components\Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'sent' => 'Sent',
                                'paid' => 'Paid',
                                'overdue' => 'Overdue',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required()
                            ->default('draft'),
                        Forms\Components\Select::make('payment_method')
                            ->options([
                                'bank_transfer' => 'Bank Transfer',
                                'cash' => 'Cash',
                                'card' => 'Card',
                                'other' => 'Other',
                            ]),
                        Forms\Components\Select::make('currency')
                            ->options([
                                'NGN' => 'NGN (₦)',
                                'USD' => 'USD ($)',
                            ])
                            ->default('NGN')
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Invoice Items')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                Forms\Components\TextInput::make('description')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('quantity')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->reactive()
                                    ->afterStateUpdated(fn($state, $set, $get) => self::calculateItemTotal($get, $set)),
                                Forms\Components\TextInput::make('unit_price')
                                    ->numeric()
                                    ->required()
                                    ->prefix(function ($get) {
                                        $currency = $get('../../../currency');
                                        return $currency === 'USD' ? '$' : '₦';
                                    })
                                    ->reactive()
                                    ->afterStateUpdated(fn($state, $set, $get) => self::calculateItemTotal($get, $set)),
                                Forms\Components\TextInput::make('total_price')
                                    ->numeric()
                                    ->disabled()
                                    ->prefix(function ($get) {
                                        $currency = $get('../../../currency');
                                        return $currency === 'USD' ? '$' : '₦';
                                    }),
                            ])
                            ->columns(4)
                            ->addActionLabel('Add Item')
                            ->reactive()
                            ->afterStateUpdated(fn($state, $set, $get) => self::updateTotals($get, $set)),
                    ]),

                Forms\Components\Section::make('Pricing')
                    ->schema([
                        Forms\Components\TextInput::make('tax_amount')
                            ->numeric()
                            ->default(0)
                            ->prefix(fn($get) => $get('currency') === 'USD' ? '$' : '₦')
                            ->reactive()
                            ->afterStateUpdated(fn($state, $set, $get) => self::updateTotals($get, $set)),
                        Forms\Components\TextInput::make('discount_amount')
                            ->numeric()
                            ->default(0)
                            ->prefix(fn($get) => $get('currency') === 'USD' ? '$' : '₦')
                            ->reactive()
                            ->afterStateUpdated(fn($state, $set, $get) => self::updateTotals($get, $set)),
                        Forms\Components\TextInput::make('subtotal')
                            ->numeric()
                            ->disabled()
                            ->prefix(fn($get) => $get('currency') === 'USD' ? '$' : '₦'),
                        Forms\Components\TextInput::make('total_amount')
                            ->numeric()
                            ->disabled()
                            ->prefix(fn($get) => $get('currency') === 'USD' ? '$' : '₦'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Additional Information')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->rows(3)
                            ->maxLength(65535),
                        Forms\Components\Textarea::make('terms')
                            ->rows(3)
                            ->maxLength(65535)
                            ->placeholder('Payment terms and conditions'),
                    ]),
            ]);
    }

    protected static function calculateItemTotal($get, $set): void
    {
        $quantity = $get('quantity') ?? 0;
        $unitPrice = $get('unit_price') ?? 0;
        $total = $quantity * $unitPrice;
        $set('total_price', $total);
    }

    protected static function updateTotals($get, $set): void
    {
        $items = $get('items') ?? [];
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += ($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0);
        }

        $taxAmount = $get('tax_amount') ?? 0;
        $discountAmount = $get('discount_amount') ?? 0;
        $total = $subtotal + $taxAmount - $discountAmount;

        $set('subtotal', $subtotal);
        $set('total_amount', $total);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->copyable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->customer_email),
                Tables\Columns\TextColumn::make('customer_company')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->money(fn($record) => $record?->currency ?? 'NGN')
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'gray' => 'draft',
                        'info' => 'sent',
                        'success' => 'paid',
                        'danger' => 'overdue',
                        'warning' => 'cancelled',
                    ])
                    ->icons([
                        'heroicon-o-pencil' => 'draft',
                        'heroicon-o-paper-airplane' => 'sent',
                        'heroicon-o-check-circle' => 'paid',
                        'heroicon-o-exclamation-triangle' => 'overdue',
                        'heroicon-o-x-circle' => 'cancelled',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('invoice_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('receipt_uploaded_at')
                    ->label('Receipt')
                    ->placeholder('None')
                    ->dateTime()
                    ->badge()
                    ->color(fn($record) => $record->receipt_path ? 'warning' : 'gray')
                    ->url(fn($record) => $record->receipt_path ? route('course.invoice.receipt.show', $record->invoice_number) : null, true)
                    ->sortable(),
                Tables\Columns\IconColumn::make('pdf_path')
                    ->boolean(fn($record) => !empty($record->pdf_path))
                    ->label('PDF')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('confirmedBy.name')
                    ->label('Confirmed By')
                    ->toggleable()
                    ->visible(fn($record) => $record && $record->confirmedBy && $record->bank_payment_confirmed_at !== null),
                Tables\Columns\TextColumn::make('bank_payment_confirmed_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->visible(fn($record) => $record && $record->bank_payment_confirmed_at !== null),
                Tables\Columns\TextColumn::make('sent_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'sent' => 'Sent',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('from_date'),
                        Forms\Components\DatePicker::make('to_date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from_date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('invoice_date', '>=', $date),
                            )
                            ->when(
                                $data['to_date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('invoice_date', '<=', $date),
                            );
                    }),
                Tables\Filters\SelectFilter::make('payment_method')
                    ->options([
                        'bank_transfer' => 'Bank Transfer',
                        'cash' => 'Cash',
                        'card' => 'Card',
                        'other' => 'Other',
                    ]),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
                Action::make('generatePdf')
                    ->label('Generate PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('primary')
                    ->action(function (Invoice $record) {
                        try {
                            $pdfPath = InvoiceService::generatePdf($record);

                            Notification::make()
                                ->title('Invoice Generated')
                                ->body("Invoice PDF has been generated and saved to: {$pdfPath}")
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Generation Failed')
                                ->body("Failed to generate invoice PDF: " . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('downloadPdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->visible(fn($record) => !empty($record->pdf_path))
                    ->action(function (Invoice $record) {
                        if (empty($record->pdf_path)) {
                            Notification::make()
                                ->title('PDF Not Available')
                                ->body("No PDF file found for this invoice")
                                ->danger()
                                ->send();
                            return;
                        }

                        $filePath = storage_path("app/private/public/{$record->pdf_path}");

                        if (!file_exists($filePath)) {
                            Notification::make()
                                ->title('File Not Found')
                                ->body("The PDF file could not be found on the server")
                                ->danger()
                                ->send();
                            return;
                        }

                        return response()->download($filePath, "invoice_{$record->invoice_number}.html");
                    }),
                Action::make('viewReceipt')
                    ->label('View Receipt')
                    ->icon('heroicon-o-document-magnifying-glass')
                    ->color('info')
                    ->visible(fn($record) => !empty($record->receipt_path))
                    ->url(fn($record) => route('course.invoice.receipt.show', $record->invoice_number), true),
                Action::make('sendToCustomer')
                    ->label('Send to Customer')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === 'draft')
                    ->action(function (Invoice $record) {
                        $sent = InvoiceService::sendToCustomer($record);

                        if ($sent) {
                            Notification::make()
                                ->title('Invoice Sent')
                                ->body("Invoice has been sent to customer and marked as sent")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Send Failed')
                                ->body("Failed to send invoice")
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('confirmBankPayment')
                    ->label('Confirm Bank Payment')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn($record) => in_array($record->status, ['draft', 'sent']) && $record->payment_method === 'bank_transfer')
                    ->action(function (Invoice $record) {
                        $user = Auth::user();
                        $record->confirmBankPayment($user);

                        Notification::make()
                            ->title('Payment Confirmed')
                            ->body("Bank transfer payment has been confirmed")
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
                Tables\Actions\BulkAction::make('markAsSent')
                    ->label('Mark as Sent')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {
                        $records->each->markAsSent();

                        Notification::make()
                            ->title('Invoices Updated')
                            ->body("Selected invoices have been marked as sent")
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
