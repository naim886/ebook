<h3>Your Ebook is Ready</h3>
<p>Thank you. Your payment has been approved.</p>
<p>Download here: <a href="{{ route('download.show', $download->token) }}">Download Ebook</a></p>
<p>This link expires on {{ $download->expires_at ? $download->expires_at->toDayDateTimeString() : 'soon' }}.</p>
