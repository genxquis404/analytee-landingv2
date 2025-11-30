# FAQ System MySQL Migration Setup

## Overview
The FAQ system has been migrated from JSON file storage to MySQL database storage. All dashboard operations and landing page FAQ feeds now use the MySQL database.

## Database Setup

### 1. Create the Table
Run the following SQL query in your MySQL database:

```sql
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    status ENUM('published','draft') DEFAULT 'published',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

Or execute the migration file:
```bash
mysql -u analytee_user -p analytee_db < dashboard/migrations/001_create_faqs_table.sql
```

### 2. Database Configuration
The database connection is configured in `/dashboard/db.php` using PDO:
- Host: `localhost`
- Database: `analytee_db`
- User: `analytee_user`
- Password: Check `.env` file for credentials

## Files Modified

### Backend Files
1. **`/dashboard/faq/index.php`** - FAQ list (now queries MySQL)
2. **`/dashboard/faq/create.php`** - Create form (no changes, uses store.php)
3. **`/dashboard/faq/store.php`** - Insert FAQ (now uses PDO INSERT)
4. **`/dashboard/faq/edit.php`** - Edit form (now loads from MySQL)
5. **`/dashboard/faq/update.php`** - Update FAQ (now uses PDO UPDATE)
6. **`/dashboard/faq/delete.php`** - Delete FAQ (now uses PDO DELETE)
7. **`/faq_feed.php`** - Landing page feed (now queries published FAQs from MySQL)

### Key Changes
- **Status field**: `published` | `draft` (replaces: `active` | `draft` | `inactive`)
- **Removed fields**: `category`, `keywords`, `seo_description`, `tags`, `order`
- **Kept fields**: `question`, `answer`, `status`, `created_at`, `updated_at`
- **All queries**: Use PDO prepared statements for security

## Migration from JSON

If you need to migrate existing FAQ data from the JSON file to MySQL:

```php
<?php
require_once 'dashboard/db.php';

// Read existing JSON data
$jsonFile = 'dashboard/faq/data/faqs.json';
$data = json_decode(file_get_contents($jsonFile), true);
$faqs = $data['faqs'] ?? [];

// Insert into MySQL
$stmt = $pdo->prepare('
    INSERT INTO faqs (question, answer, status, created_at)
    VALUES (:question, :answer, :status, :created_at)
');

foreach ($faqs as $faq) {
    $status = ($faq['status'] === 'active') ? 'published' : 'draft';
    $stmt->execute([
        ':question' => $faq['question'] ?? '',
        ':answer' => $faq['answer'] ?? '',
        ':status' => $status,
        ':created_at' => $faq['created_at'] ?? date('c')
    ]);
}

echo "Migration complete!";
?>
```

## Landing Page Integration

The landing page (`index.html`) automatically fetches FAQs from `/faq_feed.php`:

```javascript
fetch('/faq_feed.php')
    .then(response => response.json())
    .then(data => renderFAQs(data.faqs))
```

**Note**: Only FAQs with `status = 'published'` are shown on the landing page.

## Testing

1. **Create FAQ**: Go to `/dashboard/faq/create.php` and create a new FAQ
2. **List FAQs**: Go to `/dashboard/faq/index.php` to see all FAQs
3. **Edit FAQ**: Click "Editar" button on any FAQ
4. **Delete FAQ**: Click "Eliminar" button on any FAQ (confirmation required)
5. **View on Landing**: Published FAQs appear on `index.html` in the FAQ section

## Troubleshooting

### Connection Error
If you see "Error en la conexión MySQL", check:
- MySQL server is running
- Credentials in `dashboard/db.php` are correct
- Database `analytee_db` exists
- User `analytee_user` has appropriate permissions

### FAQ Not Showing
- Ensure `status = 'published'` in the database
- Check browser console for fetch errors
- Verify `/faq_feed.php` returns valid JSON

### Empty FAQ List
- Check if faqs table has data: `SELECT COUNT(*) FROM faqs;`
- Verify table structure: `DESCRIBE faqs;`
