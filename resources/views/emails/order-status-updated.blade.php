<div style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h1 style="margin-bottom: 12px;">Order Status Updated</h1>
    <p>Your embroidery order has been updated.</p>
    <p><strong>Reference:</strong> {{ $order->reference }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    @if ($order->quoted_price)
        <p><strong>Quoted Price:</strong> ${{ number_format((float) $order->quoted_price, 2) }}</p>
    @endif
    @if ($order->admin_notes)
        <p><strong>Notes:</strong> {{ $order->admin_notes }}</p>
    @endif
</div>
