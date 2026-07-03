# Section 8 Airsoft — WordPress Theme

Premium tactical WordPress theme for Section 8 Airsoft skirmish field.

## Installation

1. Copy this repository into `wp-content/themes/section8-airsoft/`
2. Activate **Section 8 Airsoft** in **Appearance → Themes**
3. Set a static front page in **Settings → Reading**
4. Configure game-day intel in **Appearance → Customize → Game Day Intel**

## Theme Structure

```
section8-airsoft/
├── style.css              # Theme header + tactical design system
├── functions.php          # Enqueues, customizer, theme setup
├── theme.json             # Gutenberg block editor integration
├── header.php             # Semantic site header
├── footer.php             # Site footer
├── front-page.php         # Homepage (hero, countdown, player path, field grid)
├── index.php              # Blog/archive fallback
└── assets/js/main.js      # Countdown timer + mobile nav
```

## Customizer Settings

- Next game date & label
- Field status (open/closed)
- FPS limits
- Hero background video URL
- Booking, first-timer, rental, and private event URLs
