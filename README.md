# Section 8 Airsoft Housing Theme

Accessible WordPress theme for Housing Choice Voucher (Section 8) programs at [s8airsoft.com](https://s8airsoft.com).

## File Structure

```
├── style.css                    # Theme headers + design system (CSS variables)
├── theme.json                   # Gutenberg / Block Editor sync
├── functions.php                # Asset enqueue, theme support, template helpers
├── header.php                   # Semantic site header + primary nav
├── footer.php                   # Semantic site footer
├── index.php                    # Blog listing / fallback template
├── front-page.php               # Homepage with civic sections
├── page.php                     # Static page template
├── single.php                   # Single post template
├── inc/
│   └── theme-options.php        # Customizer settings, income thresholds, helpers
├── assets/
│   └── js/
│       ├── navigation.js        # Mobile nav toggle
│       ├── pre-eligibility.js   # Income threshold highlighter
│       └── alert-banner.js      # Dismissible alert banner
└── template-parts/
    ├── alert-banner.php         # Critical program update banner
    ├── hero.php                 # Hero + waitlist status indicator
    ├── audience-router.php      # Three-path audience grid
    └── pre-eligibility.php      # Income eligibility checklist
```

## Installation

1. Copy this directory into `wp-content/themes/` (or deploy as the site root theme).
2. Activate **Section 8 Airsoft Housing** in WordPress Admin → Appearance → Themes.
3. Set a static front page under Settings → Reading.
4. Configure program settings under Appearance → Customize → Housing Program Settings.

## Customizer Options

- **Waitlist Status** — Open / Closed badge in hero
- **Status Stamp** — Locality label (e.g., "Metro Housing Authority")
- **Alert Banner** — Title, message, enable/disable
- **Locality Name** — Used in eligibility income table

## Design System

| Token | Value | Usage |
|-------|-------|-------|
| Navy 900 | `#0a1a2e` | Authority, headers |
| Teal 600 | `#118787` | Primary actions |
| Off White | `#f5f7fa` | Page background |

Built with native CSS Grid/Flexbox — no external frameworks. WCAG 2.1 AA focus states and semantic landmarks throughout.
