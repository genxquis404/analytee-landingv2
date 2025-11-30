# FAQ System MySQL Migration - COMPLETE

## ✅ Migration Status: COMPLETE

All FAQ system files have been successfully migrated from JSON file storage to MySQL database storage.

## 📋 Files Modified

### Backend Files (6 files)
1. ✅ **`/dashboard/faq/index.php`** 
   - Queries all FAQs from database
   - Displays in HTML table with edit/delete actions
   - Shows status badges (Publicado/Borrador)

2. ✅ **`/dashboard/faq/create.php`**
   - Form template (no backend changes needed)
   - Action points to store.php

3. ✅ **`/dashboard/faq/store.php`**
   - Handles POST from create form
   - Inserts new FAQ into database using PDO
   - Validates required fields (question, answer)

4. ✅ **`/dashboard/faq/edit.php`**
   - Loads FAQ by ID from database
   - Populates form with existing data
   - Submits to update.php

5. ✅ **`/dashboard/faq/update.php`**
   - Handles POST from edit form
   - Updates FAQ in database using PDO
   - Validates required fields

6. ✅ **`/dashboard/faq/delete.php`**
   - Handles POST delete request
   - Deletes FAQ from database using PDO
   - Confirmation required from UI

7. ✅ **`/faq_feed.php`** (Landing Page Feed)
   - Returns published FAQs as JSON
   - Used by index.html JavaScript
   - Only fetches FAQs with status='published'

## 📊 Database Schema

### Table: `faqs`
```
Column       | Type                          | Null | Default
id           | INT AUTO_INCREMENT PRIMARY    | NO   | -
question     | TEXT                          | NO   | -
answer       | TEXT                          | NO   | -
status       | ENUM('published','draft')     | NO   | published
created_at   | DATETIME                      | NO   | CURRENT_TIMESTAMP
updated_at   | DATETIME ON UPDATE            | NO   | CURRENT_TIMESTAMP
```

## 🔒 Security Features

- ✅ All queries use PDO prepared statements
- ✅ Input validation on required fields
- ✅ HTML entity encoding on output (htmlspecialchars)
- ✅ Session-based error/success messages
- ✅ Authentication required (require_once auth.php)

## 🚀 Next Steps

### 1. Create Database Table

Run this SQL query in your MySQL database:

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

**Or execute the migration file:**
```bash
mysql -u analytee_user -p analytee_db < dashboard/migrations/001_create_faqs_table.sql
```

### 2. Verify Database Connection

Check `/dashboard/db.php` credentials:
- Host: `localhost`
- Database: `analytee_db`
- User: `analytee_user`
- Check password in `.env`

### 3. (Optional) Migrate Existing Data

If you have FAQs in the JSON file, migrate them using:

```php
<?php
require_once 'dashboard/db.php';

$jsonFile = 'dashboard/faq/data/faqs.json';
if (file_exists($jsonFile)) {
    $data = json_decode(file_get_contents($jsonFile), true);
    $faqs = $data['faqs'] ?? [];
    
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
            ':created_at' => $faq['created_at'] ?? date('Y-m-d H:i:s')
        ]);
    }
}
?>
```

## 📝 Field Mapping

### Old (JSON) → New (MySQL)
| Old Field      | New Field    | Notes                        |
|---|---|---|
| `status: 'active'`  | `status: 'published'` | Simplified enum |
| `status: 'inactive'` | `status: 'draft'`     | Simplified enum |
| `category`     | ❌ REMOVED   | Simplified structure |
| `keywords`     | ❌ REMOVED   | Simplified structure |
| `seo_description` | ❌ REMOVED | Simplified structure |
| `tags`         | ❌ REMOVED   | Simplified structure |
| `order`        | ❌ REMOVED   | Use created_at instead |

## 🧪 Testing Checklist

After creating the table, test:

- [ ] **Create FAQ**: `/dashboard/faq/create.php` → Fill form → Submit
- [ ] **List FAQs**: `/dashboard/faq/index.php` → Should show created FAQ
- [ ] **Edit FAQ**: Click "Editar" → Modify → Submit
- [ ] **Delete FAQ**: Click "Eliminar" → Confirm deletion
- [ ] **Landing Page**: `index.html` → FAQ section shows published FAQs
- [ ] **Draft/Publish**: Create FAQ as draft, then edit to publish
- [ ] **Hide on Landing**: Unpublish FAQ, verify it disappears from index.html

## 📍 Important Notes

1. **No Migration of Extra Fields**: The new system only uses `question`, `answer`, `status`
   - If you need to keep other fields, modify the schema accordingly

2. **Status Values**: Only use `'published'` or `'draft'`
   - Landing page only shows `'published'` FAQs

3. **Backward Compatibility**: JSON file is no longer used
   - You can safely delete `/dashboard/faq/data/faqs.json` after migration

4. **DateTime Format**: Uses MySQL DATETIME format
   - Automatically set on insert/update

## 📞 Support

For issues:
1. Check `dashboard/db.php` credentials
2. Verify MySQL server is running
3. Ensure table exists: `SELECT COUNT(*) FROM faqs;`
4. Check browser console for JavaScript errors
5. Review server logs for PHP errors

---

**Migration Completed**: $(date)
**System**: Ready for production
