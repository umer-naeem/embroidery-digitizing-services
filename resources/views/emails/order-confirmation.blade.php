<div style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h1 style="margin-bottom: 12px;">Order Confirmation</h1>
    <p>Thank you for your order. We have received your embroidery request and will review it shortly.</p>
    <p><strong>Reference:</strong> {{ $order->reference }}</p>
    <p><strong>Service:</strong> {{ config("embroidery.services.{$order->service}.name", $order->service) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p>You will receive another email when the order status is updated.</p>
</div>
