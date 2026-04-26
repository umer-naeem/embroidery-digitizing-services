<div style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h1 style="margin-bottom: 12px;">Order Confirmation</h1>
    <p>Thank you for your order. We have received your embroidery request and will review it shortly.</p>
    <p><strong>Reference:</strong> {{ $order->reference }}</p>
    @if($order->design_name)
        <p><strong>Design name:</strong> {{ $order->design_name }}</p>
    @endif
    <p><strong>Service:</strong> {{ $order->serviceTypeLabel() }}</p>
    @if($order->delivery_time || $order->turnaround)
        <p><strong>Delivery:</strong> {{ $order->deliveryLabel() }}</p>
    @endif
    <p><strong>Status:</strong> {{ $order->statusLabel() }}</p>
    @if($order->relationLoaded('files'))
        <p><strong>Files uploaded:</strong> {{ $order->files->count() }}</p>
    @endif
    <p>You will receive another email when the order status is updated.</p>
</div>
