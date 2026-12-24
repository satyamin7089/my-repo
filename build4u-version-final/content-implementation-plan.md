# Content Implementation Plan — Build4U Website

**Source of truth:** `https://build4u.in` (captured in full at `site-reference/build4u.in.md`).
**Applies to:** the WordPress theme in `build4u-version-final/`.
**Status:** implemented in this branch.

---

## 1. The two rules this plan enforces

1. **build4u.in is the only content source.** Every headline, description, inclusion, benefit,
   plan, checklist item and FAQ on the website now traces to a line on build4u.in. Nothing is
   invented to fill space.
2. **These are solutions, not services.** build4u.in calls them a *"five-service digital
   ecosystem"* but sells them as outcomes — *"Choose the outcome you want. We combine the right
   services to get there."* The website now uses **solution** language throughout
   (navigation, headings, footer, schema, CTAs).

### What was deliberately removed (and why)

| Removed | Why |
|---|---|
| **CRM4U** as a solution pillar, page, menu item, footer link, form option and schema entity | build4u.in has no CRM offering. It has exactly five solutions: Website4U, WhatsApp4U, SEO4U, SMO4U, Marketing4U. CRM4U was a sixth pillar invented for this theme. |
| **10 fabricated "case studies" per solution page** (with invented challenge/solution copy and SVG art) | build4u.in states: *"We publish case studies with client approval and verified numbers."* Illustrative case studies contradict that principle. Replaced with a **Verified results only** placeholder. |
| **Invented performance statistics** in hero diagrams and bento cards ("98.6% delivered", "99.4% inbox", "0.8s LCP", "14 KB core", "1.2s ping") | None of these appear on build4u.in. Numbers that cannot be verified are not published. |
| **CRM-centric home positioning** ("captures every lead in one CRM", "every lead, one brain", "CRM4U Deal") | Replaced with build4u.in's actual positioning: *"One digital partner for your website, WhatsApp communication, search visibility, social presence and email marketing."* |

---

## 2. Section-by-section mapping

### 2.1 Home page — `page-templates/home.php`

| # | build4u.in section | Repo location | Action |
|---|---|---|---|
| 1 | Hero: "Build. Connect. Get Found. Engage. Grow." + sub-line | `#top` hero | **Rewritten** to the exact build4u.in headline and sub-line |
| 2 | Trust strip: free assessment · audits on request · SME-sized plans · support after launch | new `.hero-trust` under hero CTAs | **Added** |
| 3 | Ecosystem: "Your business at the centre, connected to Website4U, WhatsApp4U, SEO4U, SMO4U and Marketing4U" | hero SVG diagram | **Updated** — hub sub-line, all five node descriptions, aria-labels, "5 IN 1 SOLUTION" node |
| 4 | "One ecosystem. Five ways to grow." | `#pillars-title` section head | **Rewritten** |
| 5 | Five solution cards (Website4U, WhatsApp4U, SEO4U, SMO4U, Marketing4U) | `.tech-pillars` | **Rewritten** — badge = solution category, copy = build4u.in description |
| 6 | Service details for Website4U (12 inclusions, 5 benefits, 7-step process) | `#website4u` stack section | **Rewritten** — exact 12 inclusions, benefits, and the Discovery→UX→Design→Development→Testing→Launch→Optimisation process |
| 7 | WhatsApp4U / SEO4U / SMO4U / Marketing4U descriptions | `#whatsapp4u`, `#seo4u`, `#smo4u`, `#marketing4u` | **Rewritten** to build4u.in copy |
| 8 | "Solutions built around business goals" (5 goals + combinations) | **new** `#goals` | **Added** |
| 9 | "Industry solutions" — Manufacturing (challenge / solution / benefit) | **new** `#industries` | **Added** |
| 10 | "Why businesses choose us" (6 points) | **new** `#why` | **Added** |
| 11 | "How it works" (Discover, Plan, Build & Launch, Optimise & Grow) | **new** `#process` | **Added** |
| 12 | "Case studies — verified results only" | **new** `#case-studies` | **Added** as an honest placeholder |
| 13 | "Flexible plans" — Starter / Growth / Scale + quote components | **new** `#plans` | **Added** |
| 14 | "Free Digital Presence Checklist for SMEs" (12 items) | **new** `#checklist` | **Added** with a working 0-of-12 counter |
| 15 | General FAQs (10 questions) | **new** `#faq` | **Added** as an accordion |
| 16 | "Technology + Marketing + Business Growth" (who we are / what we do / who we help / how we work / principles / technology approach) | **new** `#technology` | **Added** |
| 17 | "Let's Talk About Your Business" + 3-step process + contact details | **new** `#contact` | **Added** |

### 2.2 Solution pages — `page-templates/services-{website4u,whatsapp4u,seo4u,smo4u,marketing4u}.php`

All five keep their existing 8-section architecture. Only the content changed:

| Section | Change |
|---|---|
| Hero | New eyebrow (solution category), headline, lead paragraph, two CTAs and three proof points — all from build4u.in |
| 01 Split showcase | New eyebrow, headline, copy and two proof points |
| 02 Flowchart | Kept (visual). WhatsApp4U's "CRM configuration" stage renamed to "Consent & Templates" |
| 03 Split showcase | New eyebrow, headline, copy and two proof points |
| 04 Bento matrix | New header and five cards, drawn from build4u.in's inclusions |
| 05 Case studies | **Replaced** the 10 fabricated cards with a "Verified results only" placeholder |
| 06 Craft & standards | New three standards per solution, grounded in build4u.in's principles |
| 07 Handover bento | New ownership copy and blueprint labels (no CRM nodes) |
| 08 FAQ + CTA | New six-question FAQ per solution, answers consistent with build4u.in's stated principles (honest advice, no guaranteed rankings, consent-based data, official platforms) |

### 2.3 About and Contact

| File | Change |
|---|---|
| `page-templates/about.php` | Reframed from "Your Website. Your CRM." to **"Technology + Marketing + Business Growth"**; CRM4U orbit chip, bento card, pipeline copy and FAQ answers replaced with build4u.in's *who we are / what we do / who we help / how we work / principles / technology approach* |
| `page-templates/contact.php` | CRM4U removed from the solution picker and the solution bento (now exactly five); copy updated to the five-solution wording |

### 2.4 Navigation, footer, SEO

| File | Change |
|---|---|
| `inc/menus.php` | CRM4U removed from the primary menu, footer column, slug list, descriptions and icon map. "Services" → **"Solutions"** |
| `footer.php` | CRM4U removed from the enquiry form; footer blurb and newsletter copy rewritten; "Services" column → **"Solutions"** |
| `header.php` | Top bar: "Free CRM & website assessment" → **"Free digital presence assessment"** |
| `data/pages.json` | `services-crm4u` entry **deleted**; every page's title, description and JSON-LD rewritten; labels "Service:" → **"Solution:"**; home FAQ schema replaced with build4u.in's ten questions |
| `js/website4u.js` | Flowchart captions no longer reference CRM4U |

### 2.5 Files deleted

- `page-templates/services-crm4u.php`
- `css/pages/services-crm4u.css`
- `assets/images/crm4u-case-1.svg` … `crm4u-case-10.svg`, `crm4u-craft.svg`, `crm4u-scale.svg`

---

## 3. Copy deck — what is now live

### Hero
> **Build. Connect. Get Found. Engage. Grow.**
> One digital partner for your website, WhatsApp communication, search visibility, social presence and email marketing.
> ✓ Free digital presence assessment · ✓ Website & SEO audits on request · ✓ Plans sized for SMEs and startups · ✓ Ongoing support after launch

### The five solutions
| Solution | Category | Description |
|---|---|---|
| Website4U | Website Development | Professional websites designed to attract visitors and convert them into enquiries. |
| WhatsApp4U | WhatsApp Business API | Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform. |
| SEO4U | Search Engine Optimisation | Build sustainable organic visibility and attract qualified search traffic. |
| SMO4U | Social Media Optimisation | Improve your brand presence, content consistency and engagement across social channels. |
| Marketing4U | Email Marketing | Use targeted and automated email communication to engage prospects and existing customers. |

### Website4U inclusions (exact, 12)
Business websites · Corporate websites · Landing pages · E-commerce websites · Website redesign ·
Mobile-responsive development · Performance optimisation · Website maintenance · Analytics integration ·
Lead-generation forms · WhatsApp integration · SEO-ready architecture

### Business goals → solutions
| Goal | Solutions |
|---|---|
| Generate More Leads | Website4U + SEO4U + WhatsApp4U |
| Improve Customer Communication | WhatsApp4U + Marketing4U |
| Build Online Presence | Website4U + SEO4U + SMO4U |
| Grow B2B Sales | Website4U + SMO4U + SEO4U + WhatsApp4U |
| Customer Retention | WhatsApp4U + Marketing4U |

### Plans
- **Starter** — business website or landing page · Google Business Profile setup · WhatsApp chat button · basic analytics
- **Growth** *(recommended for lead generation)* — everything in Starter · ongoing SEO · social media optimisation · email newsletters and nurture · WhatsApp Business Platform setup
- **Scale** — everything in Growth · CRM and automation integrations · multi-user WhatsApp workflows · advanced segmentation · conversion optimisation

> Note: "CRM and automation integrations" is retained **only** inside the Scale plan because it is
> verbatim build4u.in copy. It is not a standalone solution.

### Principles (now published on the site)
Honest advice · no guaranteed-ranking promises · data collected only with consent · clear pricing components.

---

## 4. Verification

Run from `build4u-version-final/`:

```bash
# 1. No CRM4U anywhere in the theme
grep -rn -i "crm4u" --include=*.php --include=*.json --include=*.css --include=*.js .

# 2. Exactly five solution pages registered
node -e "console.log(Object.keys(JSON.parse(require('fs').readFileSync('data/pages.json','utf8'))).filter(k=>k.startsWith('services-')))"

# 3. Home page contains every build4u.in section
grep -o 'id="goals"\|id="industries"\|id="why"\|id="process"\|id="case-studies"\|id="plans"\|id="checklist"\|id="faq"\|id="technology"\|id="contact"' page-templates/home.php
```

In WordPress: install the theme, assign the Home template, and confirm the five solution pages
provision at `/services/website4u/`, `/services/whatsapp4u/`, `/services/seo4u/`,
`/services/smo4u/`, `/services/marketing4u/`. The theme auto-provisions pages from
`data/pages.json`; delete any stale `/services/crm4u/` page left from an earlier install.

---

## 5. Known gaps (honest status)

1. **FAQ answers on build4u.in are collapsed** in the rendered page, so only the questions were
   captured. The answers now on this site are written to be *consistent with build4u.in's stated
   principles*, not copied from it. If the real answers are supplied, they should replace them.
2. **No published case studies exist yet** on either site. Both now say so plainly.
3. **PHP is not available in this environment**, so the templates were verified structurally
   (balanced sections, valid JSON, no CRM4U references) but not rendered in a browser. A visual
   pass in WordPress at desktop, tablet and mobile widths is still required.
4. The hero ecosystem diagram and the solution-page SVG blueprints still contain decorative
   labels (e.g. "99 Vitals", "4G Fast"). They are illustrative UI, not published claims, but
   they can be neutralised further if you want zero numbers anywhere.
