<div style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h1 style="margin-bottom: 12px;">Invoice {{ $invoice->reference }}</h1>
    <p>Thank you for your order <strong>{{ $invoice->order->reference }}</strong>.</p>
    <p><strong>Amount due:</strong> ${{ number_format($invoice->amount, 2) }} {{ $invoice->currency }}</p>
    <p>Sign in to your account and open <strong>Invoices</strong> to view payment options and download details.</p>
</div>
