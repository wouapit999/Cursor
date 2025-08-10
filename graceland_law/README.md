# Graceland Law — Joomla 5 Template

An installable Joomla 5 site template for the Graceland Law Firm brand.

## Install
1. Zip the template folder or use the prebuilt `graceland-law-joomla-template.zip` if provided.
2. In Joomla Admin: System → Install → Extensions → Upload Package File → select the zip.
3. Go to System → Site Templates → Styles → set "Graceland Law" as Default.

## Configure Template Options
System → Site Templates → Styles → Graceland Law → Template Options:
- Brand Name: e.g., "Graceland Law"
- Address: "Opposite Lady L Church Street Limbe"
- Phone: your firm phone number
- Email: your firm email (optional)
- Accent Color: primary brand color
- Show Top Bar: On/Off

## Module Positions
- `topbar`: Optional items in the thin top bar (e.g., social links)
- `header`: Additional header modules if needed
- `menu`: Assign your main menu module here
- `banner`: Hero/banner modules (e.g., Custom module with headline)
- `breadcrumbs`: Breadcrumbs module
- `sidebar-left`: Sidebar modules (e.g., Practice Areas menu)
- `main-top`: Above-content modules
- `main-bottom`: Below-content modules
- `bottom-a`: Call-to-action or contact strip
- `footer`: Footer modules
- `debug`: Debug

## Suggested Site Structure
- Home (Single Article)
- Practice Areas (Category Blog)
- Our Team (Single Article or Category Blog)
- About (Single Article)
- Contact (Contact Component)

Assign your main menu to the `menu` position. Use the `banner` position for a hero headline and call-to-action.

## Notes
- The template prints Address/Phone/Email from Template Options in the top bar and footer.
- Styling is lightweight and easy to extend via `templates/graceland_law/css/style.css`.
- Logo placeholder lives at `templates/graceland_law/images/logo.svg` — replace with your brand logo.

## Overrides
You can create overrides under `templates/graceland_law/html` as needed (not included by default).