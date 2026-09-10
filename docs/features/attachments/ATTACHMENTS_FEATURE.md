# File Attachments Feature

## Overview
The ticketing system now supports file attachments for both ticket creation and replies. Users can attach images (JPG, PNG, GIF) and PDF files to provide additional context or documentation.

## Features

### Supported File Types
- **Images**: JPG, JPEG, PNG, GIF
- **Documents**: PDF

### File Size Limit
- Maximum file size per file: **5MB**

### Security Features
1. File type validation (MIME type and extension check)
2. File size validation
3. Secure file storage with unique filenames
4. Authorization checks for downloads
5. Direct file access blocked via .htaccess

## Implementation Details

### Database Structure

**Table: `attachments`**
```sql
- id (INT, Primary Key, Auto Increment)
- ticket_id (INT, Foreign Key -> tickets.id)
- reply_id (INT, Nullable, Foreign Key -> replies.id)
- user_id (INT, Foreign Key -> users.id)
- filename (VARCHAR 255) - Unique hashed filename
- original_filename (VARCHAR 255) - Original upload name
- file_path (VARCHAR 500) - Server file path
- file_type (VARCHAR 100) - File extension
- file_size (INT) - Size in bytes
- mime_type (VARCHAR 100) - MIME type
- created_at (TIMESTAMP)
```

### Files Modified/Created

#### New Files
1. **database/attachments-migration.sql** - Database schema
2. **app/models/Attachment.php** - Attachment model
3. **uploads/attachments/.htaccess** - Security protection
4. **uploads/attachments/** - Upload directory

#### Modified Files
1. **app/controllers/TicketController.php**
   - Updated `store()` to handle ticket attachments
   - Updated `view()` to load attachments
   - Updated `addReply()` to handle reply attachments
   - Added `downloadAttachment()` method

2. **app/views/tickets/create.php**
   - Added file input field
   - Added enctype="multipart/form-data"
   - Added file input styling

3. **app/views/tickets/view.php**
   - Added file input for replies
   - Added attachment display sections
   - Added attachment styling
   - Display attachments for tickets and replies

4. **public/index.php**
   - Added 'download-attachment' route

## Usage

### Creating a Ticket with Attachments
1. Navigate to Create Ticket page
2. Fill in ticket details
3. Click "Choose Files" in the Attachments field
4. Select one or more files (max 5MB each)
5. Submit the form

### Adding Attachments to Replies
1. Open any ticket
2. Scroll to "Add Reply" section
3. Enter your reply message
4. Click "Choose Files" in the Attachments field
5. Select files to attach
6. Submit reply

### Viewing/Downloading Attachments
- Attachments are displayed under ticket description and each reply
- Click on any attachment to download it
- File icon indicates file type (image or PDF)
- File size is shown next to filename

## Code Examples

### Validating a File
```php
require_once '../app/models/Attachment.php';

$validation = Attachment::validateFile($_FILES['file']);
if ($validation['valid']) {
    // File is valid
} else {
    // Show errors: $validation['errors']
}
```

### Uploading Multiple Files
```php
$result = Attachment::uploadMultipleFiles(
    $_FILES['attachments'],
    $ticketId,
    $userId,
    $replyId // Optional, null for ticket attachments
);

if ($result['success']) {
    $attachmentIds = $result['attachment_ids'];
} else {
    $errors = $result['errors'];
}
```

### Loading Ticket Attachments
```php
$attachmentModel = new Attachment();
$attachments = $attachmentModel->getByTicketId($ticketId);

foreach ($attachments as $attachment) {
    echo $attachment['original_filename'];
}
```

### Loading Reply Attachments
```php
$attachmentModel = new Attachment();
$attachments = $attachmentModel->getByReplyId($replyId);
```

## Security Considerations

1. **File Type Validation**: Both MIME type and file extension are checked
2. **File Size Limits**: 5MB maximum per file prevents server overload
3. **Unique Filenames**: Files stored with hashed names to prevent conflicts
4. **Authorization**: Only ticket owner and staff can download attachments
5. **Direct Access Prevention**: .htaccess blocks direct file access
6. **Secure Downloads**: Files served through controller with auth checks

## File Storage

Files are stored in: `uploads/attachments/`

Filename format: `{uniqid}_{timestamp}.{extension}`

Example: `65f3a2b1c4d5e_1710345678.pdf`

## Error Handling

Common errors and messages:
- "File size must not exceed 5MB"
- "Only images (JPG, PNG, GIF) and PDF files are allowed"
- "File upload error: [error code]"
- "Failed to upload file"
- "Failed to save attachment record"

## Display Features

### Attachment Icons
- Images: 📷 (fa-image)
- PDF: 📄 (fa-file-pdf)

### Attachment Information Shown
- Original filename
- File size (formatted: KB, MB)
- File type icon
- Download link

## Future Enhancements

Potential improvements:
1. Image preview/thumbnail generation
2. Inline image display for image files
3. Drag-and-drop file upload
4. Progress bar for large files
5. Attachment deletion by users
6. Admin attachment management
7. File type expansion (Word, Excel, etc.)
8. Virus scanning integration
9. Cloud storage integration (S3, etc.)
10. Attachment search functionality

## Troubleshooting

### Upload Failures
1. Check PHP upload settings in php.ini:
   - `upload_max_filesize = 10M`
   - `post_max_size = 10M`
   - `max_file_uploads = 20`

2. Verify directory permissions:
   - `uploads/attachments/` should be writable (755 or 775)

3. Check Apache/PHP error logs for detailed errors

### Download Issues
1. Verify file exists on server
2. Check user authorization
3. Ensure .htaccess is properly configured
4. Check Apache mod_rewrite is enabled

## Maintenance

### Cleaning Up Orphaned Files
```php
// Example script to find orphaned files
$attachmentModel = new Attachment();
$allAttachments = $attachmentModel->getAll();
$allFiles = scandir('../uploads/attachments/');

// Compare and identify orphans
```

### Database Cleanup
```sql
-- Delete attachments for deleted tickets (should be automatic via CASCADE)
DELETE FROM attachments WHERE ticket_id NOT IN (SELECT id FROM tickets);
```

## API/Integration

The attachment system integrates seamlessly with:
- Email notifications (can list attachments in emails)
- Activity logs (attachment uploads can be logged)
- User permissions (staff vs. regular users)
- Ticket workflow (preserved through ticket lifecycle)

