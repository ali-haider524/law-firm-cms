# Typography refinement

This update changes presentation only and preserves routes, models, migrations, forms, admin resources, security middleware, and public functionality.

Changes:
- Standardized public font weights to 400, 500, 600, and 700.
- Reduced overly heavy heading/card/button weights.
- Added separate body and heading font stacks.
- Fixed Site Settings value dehydration so the selected font/theme/input value is the one saved.
- Added reliable system-font fallbacks and removed build-time remote font dependency.
- Rebuilt Vite production assets.
- Softened selected admin labels, tables, and dashboard typography.
