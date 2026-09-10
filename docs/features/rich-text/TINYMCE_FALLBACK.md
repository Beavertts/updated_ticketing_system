# TinyMCE CDN → Local Fallback System

## Overview
The ticketing system now uses a robust TinyMCE loading system that automatically falls back to a local copy if the CDN is unavailable.

## Architecture

### Loader Script
**Location:** `public/js/tinymce-loader.js`

This centralized loader provides the `ensureTinyMCE(callback)` function that:
1. Checks if TinyMCE is already loaded
2. If not, tries to load from CDN (cdnjs.cloudflare.com)
3. If CDN fails, automatically falls back to local copy
4. Queues multiple callbacks and executes them all when ready
5. Includes timeout protection (10 seconds)

### Local Copy
**Location:** `public/js/tinymce/tinymce.min.js`
- **Size:** ~467KB
- **Version:** TinyMCE 6
- **Source:** Downloaded from tiny.cloud CDN

## Implementation

### Views Updated
All views now include the loader script and use the unified `ensureTinyMCE()` function:

1. **Admin Tickets** (`app/views/admin/tickets.php`)
   - Modal reply editor with dynamic loading
   
2. **Guest Ticket Status** (`app/views/guest/view-ticket-status.php`)
   - Guest reply editor
   
3. **Ticket Create** (`app/views/tickets/create.php`)
   - Ticket description editor
   
4. **Ticket View** (`app/views/tickets/view.php`)
   - Reply message editor

### How to Include in a View

```html
<head>
    <!-- Include the TinyMCE loader -->
    <script src="<?php echo APP_URL; ?>js/tinymce-loader.js"></script>
</head>

<body>
    <!-- Your textarea -->
    <textarea id="my_editor"></textarea>
    
    <script>
        // Use ensureTinyMCE to initialize
        document.addEventListener('DOMContentLoaded', function() {
            ensureTinyMCE(function() {
                if (!window.tinymce) return;
                
                tinymce.init({
                    selector: '#my_editor',
                    height: 300,
                    menubar: false,
                    plugins: ['lists', 'link', 'code', 'table'],
                    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link | code',
                    branding: false,
                    statusbar: false
                });
            });
        });
    </script>
</body>
```

## Benefits

### 1. Reliability
- **No CDN Dependency:** Works even if CDN is down or blocked
- **Automatic Fallback:** Seamless transition to local copy
- **No User Disruption:** Users see no errors or delays

### 2. Performance
- **CDN First:** Leverages CDN speed and caching when available
- **Local Cache:** Local copy serves as permanent cache
- **Single Request:** Only one script load attempt needed

### 3. Maintainability
- **Centralized Logic:** All loading logic in one file
- **Easy Updates:** Update `tinymce-loader.js` once, affects all pages
- **No Duplication:** Eliminated inline loader functions

### 4. Developer Experience
- **Simple API:** Just call `ensureTinyMCE(callback)`
- **Queue Support:** Multiple callbacks handled automatically
- **Error Handling:** Built-in timeout and error recovery

## Updating TinyMCE

### Update CDN Version
Edit `public/js/tinymce-loader.js` and change the CDN URL:
```javascript
loadTinyMCE('https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.0/tinymce.min.js', ...)
```

### Update Local Copy
```powershell
# Download latest version
Invoke-WebRequest -Uri "https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" `
    -OutFile "public/js/tinymce/tinymce.min.js"
```

## Troubleshooting

### Editor Not Loading
1. **Check Console:** Open browser DevTools → Console
2. **Look for Errors:**
   - CDN timeout: Normal, should fallback to local
   - Local 404: Local file missing, re-download
   - "tinymce is not defined": Ensure `tinymce-loader.js` is loaded

### Verify Fallback Works
```javascript
// In browser console
console.log(window.tinymce ? 'TinyMCE loaded' : 'Not loaded');
```

### Force Local Copy
Temporarily comment out CDN attempt in `tinymce-loader.js`:
```javascript
// Try CDN first
// loadTinyMCE('https://cdnjs...', function(success) {
    // if (success) {
        // executeCallbacks();
    // } else {
        // CDN failed, try local fallback
        console.warn('TinyMCE CDN skipped (testing), loading from local copy...');
        loadTinyMCE('/public/js/tinymce/tinymce.min.js', function(localSuccess) {
            // ...
        });
    // }
// });
```

## Security Notes

- **No API Key Required:** Using open CDN and self-hosted copy
- **No External Dependencies:** Fallback ensures full offline capability
- **Integrity Check:** CDN version includes SRI hash (in loader comments)
- **CORS Safe:** Local copy eliminates cross-origin concerns

## File Structure
```
public/
├── js/
│   ├── tinymce-loader.js       # CDN → local fallback loader
│   └── tinymce/
│       └── tinymce.min.js      # Local TinyMCE copy (467KB)
```

## Migration Notes

### What Changed
- **Removed:** Inline CDN script tags in view headers
- **Removed:** Inline `ensureTinyMCE()` function definitions
- **Added:** Centralized `tinymce-loader.js` script
- **Added:** Local TinyMCE copy in `public/js/tinymce/`

### Backward Compatibility
- API unchanged: Still call `ensureTinyMCE(callback)`
- Initialization unchanged: Same `tinymce.init()` options
- No view template changes required beyond script tag

## Testing Checklist

- [ ] Admin modal reply editor loads
- [ ] Guest tracking reply editor loads
- [ ] Ticket creation description editor loads
- [ ] Ticket view reply editor loads
- [ ] CDN fallback works (simulate CDN failure)
- [ ] No console errors in any view
- [ ] Editors initialize within 2 seconds
- [ ] Multiple editors on same page work
- [ ] Formatting buttons function correctly
- [ ] Content saves and displays with HTML

## Future Enhancements

1. **Version Display:** Show loaded TinyMCE version in console
2. **Load Metrics:** Track CDN vs local load times
3. **Auto-Update:** Script to periodically update local copy
4. **Plugin Support:** Include common plugins locally
5. **Language Packs:** Add localization support

---

**Last Updated:** November 2, 2025
**TinyMCE Version:** 6.8.0
**Loader Version:** 1.0
