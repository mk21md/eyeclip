# Lightweight eCommerce Dashboard (Pure PHP + MySQL + AJAX)

## Stack
- PHP 8.x (no heavy framework)
- MySQL (InnoDB + indexed reporting queries)
- jQuery AJAX + Bootstrap UI
- PhpSpreadsheet for bulk `.xlsx` imports

## Deliverables Included
1. **Database schema**: `database/schema.sql`
2. **Bulk upload endpoint**: `public/api/bulk_upload.php`
3. **Dashboard UI**: `public/admin/dashboard.php`

## Notes
- `public/api/products.php` handles product CRUD + image resizing using Imagick (preferred) or GD fallback.
- Product images stored physically in `public/uploads/products/` and path references stored in MySQL.
- Poster Manager endpoint: `public/api/promotions.php` with range-based banner activation support.
- Traffic logger endpoint: `public/api/track.php`; reporting endpoint: `public/api/traffic_reports.php`.
- Delivery workflow status updates are done asynchronously via AJAX (`PATCH /api/orders.php`).

## Setup
1. Install dependencies:
   ```bash
   composer require phpoffice/phpspreadsheet
   ```
2. Import schema:
   ```bash
   mysql -u root -p eyeclip < database/schema.sql
   ```
3. Configure database environment variables:
   - `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`
4. Serve `public/` as the web root.
