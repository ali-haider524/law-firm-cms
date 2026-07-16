# Popup Reliability Fix v20

This update isolates popup startup into a versioned, direct public script loaded after the popup markup.

Key fixes:
- Popup edits automatically reset the browser "already seen" key using the record update timestamp.
- Public popup JavaScript has its own cache-busted file.
- The script executes after the popup HTML, avoiding duplicate Vite/fallback initialization races.
- Cached failed images are detected immediately.
- Homepage detection also accepts the root `/` path.
