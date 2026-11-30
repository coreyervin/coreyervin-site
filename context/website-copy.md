# coreyervin.com — Full Copy Rewrite

September 2026, for the Director relaunch. Voice matched to the LinkedIn profile
in this folder: plain, first person, short sentences, no marketing register.

**Updated November 2026** to match the rewritten LinkedIn profile: new About and Work copy,
tab title "Corey Ervin - Director of Engineering", homepage meta description, and real hyphens
site-wide (see `mu-plugins/site-meta.php`). Home and Fun copy unchanged.

---

## IMPORTANT: two different places the copy lives

The site is a WordPress block theme at
`~/Local Sites/coreyervin/app/public/wp-content/themes/coreyervin/`.

**Pages driven by theme files.** About, Work and Fun each have a template
(`templates/page-about.html`, etc.) that pulls its pattern in live. Editing the
pattern file changes the page. These are already updated in your local theme —
deploy the theme and they go live.

**The Home page is NOT.** `page_on_front` is set to page ID 7, there is no
`front-page.html`, so WordPress falls back to `templates/page.html`, which
renders `wp:post-content` — the content stored in the database. The old hero
copy is sitting in `app/sql/local.sql` three times over.

So the Home page copy below has to be pasted into the WordPress editor by hand.
Editing `patterns/hero-portfolio.php`, `career-timeline.php` and
`projects-grid.php` will not change it. Those pattern files are updated too, so
they match, but they are only the source you would insert from.

| Page | Where the copy lives | Action |
|---|---|---|
| Home | Database (page ID 7) | **Paste manually in WP editor** |
| About | `patterns/page-about.php` | Deploy theme (done) |
| Work | `patterns/page-work.php` | Deploy theme (done) |
| Fun | `patterns/page-fun.php` | Deploy theme (done) |
| Writing header | `templates/archive.html`, `templates/home.html` | Deploy theme (done) |
| 404 | `patterns/404.php` | Deploy theme (done) |

---

# HOME PAGE

*Paste this one into WordPress by hand.*

## Tab title and meta description

**Tab title:** Corey Ervin - Director of Engineering (tagline "Director of Engineering")

**Meta description:** Corey Ervin, Director of Engineering at PocketHealth. I lead the products that help patients access their medical imaging and move imaging studies between hospitals and clinics.

## Hero

**Heading**

I'm Corey. I lead the engineering behind how patients get their medical images.

**Subheading**

Director of Engineering at PocketHealth. I own the products that get patients their imaging records and move studies between hospitals without a CD in the middle. 900+ hospitals and clinics, 3 million patients.

## Experience (timeline block)

| Company | Role | Dates |
|---|---|---|
| PocketHealth | Director of Engineering | 2026 – Present |
| PocketHealth | Engineering Manager | 2024 – 2026 |
| PocketHealth | Manager, Technical Services | 2020 – 2024 |
| PocketHealth | Software Engineer | 2018 – 2020 |

The old version was missing the Director row and still showed Engineering
Manager as "2024 - Present".

## Highlights (2x2 grid)

| Title | Line 2 | Line 3 |
|---|---|---|
| Healthcare Interoperability | PocketHealth | 500+ integrations |
| FIVE Studios | Co-Founder | 2018 – 2022 |
| 3M+ Patients Served | North America | 900+ hospitals & clinics |
| AI-Native Engineering | PocketHealth | Agent tooling in daily use |

Two changes: patients 2M → 3M, hospitals 800+ → 900+ to match what
pockethealth.com publishes. And the fourth tile was "Starter Company Grant /
Ontario / 2018" — an eight-year-old small business grant, which is the weakest
thing on a director's homepage. Swapped for the AI-native tile, which is the
strongest differentiator you have. The grant is still on the Work page under
FIVE Studios, so nothing is lost.

---

# ABOUT PAGE

**Heading:** About

Hey, I'm Corey.

I'm Director of Engineering at PocketHealth in Toronto. I lead the products that help patients access their medical imaging and move imaging studies between hospitals and clinics.

Most people still get a copy of their MRI by calling a records department and picking up a CD. We deliver it to their phone instead, and send it to their next provider before the appointment. We're now in over 900 hospitals and clinics, and when a transfer is slow, someone is waiting on a diagnosis.

A big part of the challenge is that much of our software runs inside hospital networks we never have direct access to. Every site is configured differently and every imaging vendor interprets the standards in its own way. Making that reliable at scale is a problem most engineers never get to work on.

I joined PocketHealth eight years ago as a software engineer, then led our technical services and provider engineering teams before stepping into the Director role. I still build every week, and I don't plan to stop. Before that, I spent over six years at Apple, mostly at the Genius Bar, where I first saw what strong people leadership looks like.

I believe agentic workflows are the future of software engineering, and AI drives almost everything I do, from writing code to hiring and team planning. It's let us build things that never would have made sense for a team our size, and more importantly, actually finish them. We get work into production, then measure whether it's solving the problem for patients and providers.

What I care about most is the outcome. What we build reaches people during some of the most stressful moments of their lives, so whether it actually works for them matters a lot more than how clever the solution is.

I studied Computer Science at the University of Toronto, with minors in Applied Statistics and Philosophy. Outside of work, you'll find me snowboarding, playing baseball, out on my gravel bike, or digging through new music.

**Connect block** — unchanged: LinkedIn, GitHub, Instagram, Email, Download Resume.

---

# WORK PAGE

**Heading:** Work

**Intro:** Eight years building healthcare technology at PocketHealth, from writing the code to leading engineering. Before that, consumer tech at Apple.

## Experience

### PocketHealth - Director of Engineering - Sep 2026 - Present

I lead engineering for PocketHealth's image exchange business: patient access to imaging records, provider-to-provider study transfers, and automated record retrieval from outside hospitals.

Two squads, responsible for everything from the software running inside 900+ hospitals and clinics to the cloud services and web apps behind it. I own the roadmap, quarterly planning, hiring, reliability and on-call, and I'm the engineering lead for our hospital and enterprise customers.

### PocketHealth - Engineering Manager - Jan 2024 - Sep 2026

Led the provider engineering team, owning the gateway software inside hospitals, our HL7 engine, and the cloud services behind them. Rebuilt and hired the team and moved it to an AI-first way of working.
- Modernized the gateway onto .NET 10 and a new DICOM stack, incrementally and without disrupting sites
- Reworked how the gateway discovers new studies, significantly increasing same-day record delivery to patients
- Rolled out OpenTelemetry and Datadog across all software running in hospitals

### PocketHealth - Manager, Technical Services - Dec 2020 - Jan 2024

Led a team of 10+ responsible for integrating PocketHealth into hospital networks. We built 500+ interfaces into imaging and radiology systems including InteleRad, Sectra, Agfa, Epic and Cerner, growing to 1.2M patients across 600+ healthcare organizations.

### PocketHealth - Software Engineer - Apr 2018 - Dec 2020

Built the software that runs inside hospitals to retrieve imaging: pulling studies from PACS, reports from RIS, and matching both to the right patient. C#, .NET and Angular.

### FIVE Studios - Co-Founder & Software Engineer - Jan 2018 - Jan 2022

Co-founded a small web studio building e-commerce and event booking sites for small businesses. Awarded Mississauga's Starter Company PLUS grant in 2018.

### Apple - Genius & Specialist - Aug 2011 - Feb 2018

Started in retail sales, then moved to the Genius Bar, diagnosing and repairing Mac and iOS devices, often for customers under real stress. Apple retail had some of the strongest people leaders I've worked with, and their approach to coaching, feedback and empathy shaped how I manage today. Apple Certified Mac and iOS Technician.

### Geek Squad - Computer Technician - Sep 2009 - Apr 2011

Computer repair and diagnostics. CompTIA A+ certified.

## Education

**University of Toronto** — Honours Bachelor of Science — 2012 – 2017
Computer Science major with minors in Applied Statistics and Philosophy.

---

# FUN PAGE

**Heading:** Fun
**Intro:** Life outside of work.

This page was the last thing still written in the old voice. It had
"I transitioned my skateboarding roots to the slopes", "exploring the
intersection of analog and digital", and "I am actively architecting a
self-hosted environment". All rewritten below, and applied to the theme file.

### Snowboarding — Chasing Winter

I started snowboarding in 2018 after years of skateboarding, and it stuck. I live in Collingwood and ride 50+ days a season at Blue Mountain, plus a trip somewhere with better snow most years: Revelstoke, Steamboat, Tremblant. This season I am working on park and bigger jumps.

### Competitive Baseball — On the diamond

I started playing at four and made it as far as the Ontario Blue Jays before an injury ended it. I came back to the game six years ago and now pitch and play middle infield in the North Dufferin Senior Men's League.

### Gravel Cycling — Two wheels, endless trails

I bought a gravel bike in 2025, a Canyon Grizl, to get out on the trails around Georgian Bay. I am training for my first race this spring, the Turas Mór.

### Sonic Arts — Music and mixing

Clarinet in competitive bands, then drums in high school, now digital mixing. I DJ at home across whatever genres are working that week, and I keep buying CDs, which I am told is unusual.

### Home Lab — Self-hosted infrastructure

I run a self-hosted setup on Proxmox: a media stack with Plex and a NAS, and Pi-hole for network-wide ad blocking. It is mostly an excuse to break virtualization and networking things somewhere nobody is paging me about it.

---

# WRITING PAGE

**Heading:** Writing

**Subheading (was "Thoughts on tech, leadership, and life."):**

Notes on building software, running teams, and what AI actually changed about both.

The old line promised three things and delivered two posts about Claude Code.
The new one matches what is actually there and sets up what you would write next.

**This page is the weakest part of the site.** Last post is February 2026, and
both posts are on the same topic. For a Director relaunch it reads as a stale
blog. The obvious fill is the operations half of the AI-first story: what
actually changed in planning, review, release notes and troubleshooting when the
team moved onto agent tooling. Nobody else is writing that, and you have a
shared skills repo and 14 months of evidence behind it.

---

# 404 PAGE

**Heading:** Not found, error 404

**Body (was "Oops, the page you are looking for does not exist or is no longer available. Everything is still awesome. Just use the search form to find your way."):**

This page does not exist, or it moved. Try the search below.

"Everything is still awesome" was doing nothing.

---

# FOOTER

Unchanged: © Corey Ervin, with LinkedIn / GitHub / Instagram / Mail links.

---

## Language rules applied across the whole site

1. **No internal product names.** No Patient Sharing, Provider Sharing, Record
   Retrieval or Physician Hub. Described by what they do, matched to how
   pockethealth.com talks to customers.
2. **No "we do X, not Y" construction.** Everything stated positively.
3. **No "legacy."** It reads as "old and miserable" and contradicts the point
   that the standards work fine.
4. **Stats match the company site.** 3 million patients, 900+ hospitals and
   clinics. The 1.2M / 600+ figures on the 2020–2024 role are period-accurate
   and deliberately left alone.
5. **No named customers.** Vendor and integration-partner names only.
6. **No em-dashes.** The old Fun page copy was full of them.
