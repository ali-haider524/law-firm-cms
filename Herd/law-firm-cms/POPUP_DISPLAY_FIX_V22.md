# Popup Display Fix v22

- Active popups are rendered visibly by Laravel, so a missing or cached JavaScript file cannot leave them permanently hidden.
- Popup JavaScript is loaded after the popup mount at the end of the page.
- Frequency and delay are applied immediately by the controller when JavaScript is available.
- Add `?popup_preview=1` to the homepage URL to bypass browser frequency memory while testing.
- AJAX recovery endpoint remains available.
