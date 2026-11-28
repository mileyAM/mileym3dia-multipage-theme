# MILEYM3DIA — Multi-Page Studio & Creator Hub WordPress Theme

Custom dark cinema & street-studio WordPress theme featuring **per-page signature color accents**, integrated M3 graphic banners, 35mm film sprocket HUD seams, Editorial White contrast bands, and a **Live HTML/CSS M3 Tactical Banner Engine** for unlimited future pages.

## Multi-Page Signature Color Architecture

Each page sets a single CSS custom property (`--page-accent`) so bold colors never clash on the same screen:

| Page / Template | Slug | Signature Accent | Banner Source |
| :--- | :--- | :--- | :--- |
| **Home** (`front-page.php`) | `/` | `#EE242B` (M3 Studio Red) | Uploaded `banner-1-red.jpg` |
| **About** (`page-about.php`) | `/about/` | `#00D4FF` (Anamorphic Cyan) | Live HTML/CSS M3 Banner Engine |
| **Services** (`page-services.php`) | `/services/` | `#027DEE` (Royal Cobalt Blue) | Uploaded `banner-4-blue.jpg` |
| **Portfolio** (`page-portfolio.php`) | `/portfolio/` | `#9D2BFF` (Electric Purple) | Uploaded `banner-2-purple.jpg` |
| **Resources** (`page-resources.php`) | `/resources/` | `#CCEA08` (Acid Volt) | Uploaded `banner-3-volt.jpg` |
| **Creator Hub** (`page-creator-hub.php`) | `/creator-hub/` | `#00FF66` (Signal Neon Green) | Live HTML/CSS M3 Banner Engine |
| **Blog / Insights** (`index.php`) | `/blog/` | `#FF7A00` (Signal Orange) | Live HTML/CSS M3 Banner Engine |
| **Contact** (`page-contact.php`) | `/contact/` | `#027DEE` (Royal Cobalt Blue) | Live HTML/CSS M3 Banner Engine |

> **Custom Pages:** Every page in WordPress Admin includes the **M3 Page Signature Color & Banner Engine** meta box so you can pick *any* hex color and custom banner headline without Photoshop or code edits.

## Installation

1. Upload `mileym3dia-theme.zip` in **WordPress Admin → Appearance → Themes → Add New → Upload Theme** (or place the `mileym3dia` directory inside `wp-content/themes/`).
2. Click **Activate** — on activation, the theme automatically seeds `Home`, `About`, `Services`, `Portfolio`, `Resources`, `Creator Hub`, `Blog`, and `Contact` pages and assigns their templates!

## Design System Prototypes Included

- `design-system.html` / `design-system-multipage.html` — Interactive standalone HTML/CSS multi-page design system & banner showcase.
