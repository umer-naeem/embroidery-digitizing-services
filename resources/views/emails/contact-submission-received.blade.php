<div style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h1 style="margin-bottom: 12px;">New Contact Submission</h1>
    <p><strong>Name:</strong> {{ $submission->name }}</p>
    <p><strong>Email:</strong> {{ $submission->email }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $submission->message }}</p>
    @if ($submission->attachment_path)
        <p>An attachment was uploaded with this submission.</p>
    @endif
</div>
