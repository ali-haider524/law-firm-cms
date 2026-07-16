# Popup Layout Update v19

This update changes only the CMS-controlled website popup feature.

## New controls
- Content type: image with text, image only, or text only
- Image display: full image, contain, or cover
- Size: small, medium, large, or responsive image size
- Positions: exact center, top right, bottom right, top banner, bottom banner

## Recommended complete-poster settings
- Content Type: Image Only
- Image Display: Show Full Image
- Popup Size: Responsive Image Size
- Position: Exact Center
- Overlay: No Overlay or Soft Dim

Run `php artisan migrate` and `php artisan optimize:clear` after applying.
