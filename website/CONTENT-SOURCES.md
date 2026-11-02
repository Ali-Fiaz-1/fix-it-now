# Content and asset provenance

## Business sources

- `../New Text Document.txt`: original website URL; (480) 858-0170; fixitnowgaragedoors@gmail.com; 2401 W Southern Ave, Suite/Unit 250, Tempe, AZ 85282; Google share URL. Presentation uses “Suite 250” without changing the location.
- `../Fix It Now Garage Door.xlsx`, `Urls Structure`: overall future page hierarchy and location pages. `Landing Pages Keywords`: service terminology, residential/commercial installation, repair, spring repair, and loading dock equipment.
- `../SIS Clients - All Info & GMB Sheet.xlsx`, `Fix It Now Garage Door`, rows 1–15: client services and Tempe, Mesa, Chandler, Scottsdale, Gilbert, Phoenix, Glendale, Peoria, Goodyear, Avondale, and Paradise Valley coverage. Only the relevant client sheet was used for content. Other client information is not included in the application.
- https://fixitnowgaragedoors.com/ (reviewed September 21, 2026): confirms residential and commercial doors, emergency services at no extra emergency fee, 24/7 availability, spring repair, dock levelers, pumps, forklift armor/service, welding, steel entry doors, and the quality/fair-price/customer-respect mission.

No ratings, fabricated testimonials, license numbers, guarantees, arrival times, years in business, or job counts were added. The emergency-fee claim is not a claim that repairs are free. Availability and service-area language invites customers to call to confirm their needs.

## URL reconciliation

The workbook's `Urls Structure` sheet is the source for the site's 28 canonical paths. It contains defects that had to be resolved before routing. Each decision below is applied in `config/business.php`:

| Workbook value | Issue | Canonical path |
| --- | --- | --- |
| `/services//residential-garage-doors/` (R14) | double slash | `/services/residential-garage-doors/` |
| `/services//commercial-garage-doors/` (R15) | double slash, and duplicates R4 | `/services/commercial-garage-doors/` |
| `/services/commercial-garage-doors` (R4) | no trailing slash | `/services/commercial-garage-doors/` |
| `commercial-services/dock-levelers/` (R5–R7) | no leading slash | `/commercial-services/dock-levelers/` etc. |
| `service-areas`, `about-us`, `contact-us` (R16–R18) | no leading or trailing slash | `/service-areas/`, `/about-us/`, `/contact-us/` |
| `Blog` (R19), `Faqs` (R20) | label in the permalink column | `/blogs/`, `/faqs/` (from column E) |
| `…/glendale-az`, `…/peoria-az` (R26–R27) | no trailing slash | `/glendale-az/`, `/peoria-az/` |

Rows 4 and 15 both describe Commercial Garage Doors, so they collapse to one page. Column E (`Suggested URL`) was treated as authoritative wherever it disagreed with column D (`Permanlink`).

The workbook has no `/commercial-services/` hub page. The header's Commercial menu is therefore a submenu trigger only; no hub URL was invented for it. Tempe has no location page because it is the base city, which matches the workbook's ten `*-az` entries.

Still outstanding: redirects from the existing live URLs to these canonical paths must be defined before launch, including the live `/services/commercial-garage-doors` (no trailing slash) form.

## Interior page copy

Each of the 27 interior pages is written from the verified service list, the contact details above, and the per-page terminology in the workbook's `Landing Pages Keywords` sheet. Page copy repeats only claims already confirmed by the live site: 24/7 availability, no extra emergency-service fee, residential and commercial work, spring repair, dock levelers, dock pumps, forklift armor and service, steel entry doors, and welding. Pricing is described as assessed per job, never quoted.

Location pages state that the business is based in Tempe and serves the named city. Each carries the focus service the workbook assigns it in rows 37–46. They do not claim a physical location, service radius, arrival time, or local project history in that city.

`/blogs/` has no posts and says so rather than displaying placeholder articles.

## Generated image

Built-in image generation was used because direct downloads of the existing site's photographs were blocked. The output is illustrative architectural inspiration, not evidence of an actual completed project.

Original generated file: `public/images/garage-architecture.png` (archived outside the public directory in `../research/garage-architecture-original.png`).
Optimized site asset: `public/images/garage-architecture.webp` (1536 × 1024; approximately 209 KB).

Prompt:

> Use case: photorealistic-natural. Asset type: wide architectural hero photograph for an Arizona garage door company website. A beautiful contemporary single-story desert home in Tempe Arizona, with a very large elegant charcoal black sectional double garage door as the prominent central subject, tan sandstone and warm ivory stucco walls, flat roof with clean architectural lines, a small olive tree and desert agave planting at edges, broad concrete driveway foreground, subtle palm shadow, late afternoon desert sunshine, warm natural colors. High-end architectural editorial photography, realistic materials, crisp precise garage-door panels and glazing, wide landscape composition, straight verticals, human eye level, entire garage door visible. No people, cars, logos, text, watermarks, or signage. Image is illustrative architectural inspiration, not a real business project.

Compression changes file encoding only. The composition was not retouched. Fonts (Manrope and DM Sans) are self-hosted through their Fontsource packages. The brand wordmark and door illustrations are original HTML/CSS artwork.
