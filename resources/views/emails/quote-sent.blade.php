<div style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h1 style="margin-bottom: 12px;">Your quote</h1>
    <p>Hi {{ $quote->name }},</p>
    <p>We reviewed your design details and prepared the following quote.</p>
    <p><strong>Estimated (auto):</strong> @if($quote->estimated_price) ${{ number_format($quote->estimated_price, 2) }} @else — @endif</p>
    <p><strong>Quoted price:</strong> @if($quote->quoted_price) ${{ number_format($quote->quoted_price, 2) }} USD @else — @endif</p>
    @if($quote->admin_note)
        <p><strong>Note from our team:</strong><br>{{ $quote->admin_note }}</p>
    @endif
    <p>Reply to this email or sign in to your dashboard to continue.</p>
</div>
