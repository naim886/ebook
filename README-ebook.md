Ebook store (lightweight)

Quick setup:

1. Configure your database in `.env`.
2. (Optional) set `ADMIN_EMAIL` in `.env` to receive new-order notifications.
3. Run migrations:

```bash
php artisan migrate
```

Files:
- Basic Bootstrap + jQuery Blade layout in `resources/views/layouts/app.blade.php`.
- Landing, category, book, order-success, download views in `resources/views`.
- Models: `Book`, `Category`, `Order`, `DownloadToken`.
- Simple admin approve endpoint: `/admin/orders/{id}/approve` — visits this URL to approve and email customer.

Notes:
- Uses Bootstrap CDN and jQuery CDN only (no npm needed).
- Mail must be configured in `.env` (SMTP) for emails to work.
- For production, protect admin endpoints with authentication.
