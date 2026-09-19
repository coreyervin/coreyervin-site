# coreyervin.com — Full Copy Rewrite

September 2026, for the Director relaunch. Voice matched to the LinkedIn profile
in this folder: plain, first person, short sentences, no marketing register.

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

I'm Director of Engineering at PocketHealth in Toronto. I own the products that get patients their medical images, move imaging studies between hospitals and clinics, and pull outside records in automatically. Two engineering squads report into me, covering the on-prem software that runs inside hospitals and the cloud services behind it.

The work is medical imaging interoperability: software inside hospital networks talking to imaging archives and radiology systems from a dozen vendors, plus the cloud services that fleet talks to. There are standards for this, DICOM and HL7, and they are older than the web. They work. The catch is that every vendor reads them a little differently. When it works, a patient opens their scan on their phone, and the next clinic already has the study before the appointment. That runs across 900+ hospitals and clinics and 3 million patients. We instrument all of it into Datadog, because you cannot attach a debugger to a hospital.

Leadership at PocketHealth are player-coaches. Managers and directors still write code, still review, still own a piece of the system. I started here as a software engineer 8 years ago and never stopped shipping. This year I have merged more code than in any year since I joined, while running the biggest org I have run. That is down to the agent tooling we write and now run the team on: sprint planning, code review, release notes, stakeholder decks, guided production troubleshooting. It lives in a shared repo everyone installs from, and it gets sharper every week because people bring back what worked. Getting real output out of these tools is a skill, and we treat it like one. The point is reach. There is far more worth building here than a team our size could otherwise get to.

Before healthcare tech, I spent 6+ years at Apple as a Genius. That is where I learned to explain hard technical things to people who did not ask for them.

I studied Computer Science at the University of Toronto, with minors in Applied Statistics and Philosophy.

When I'm not working, you'll find me snowboarding, at a baseball game, cycling, or discovering new music.

**Connect block** — unchanged: LinkedIn, GitHub, Instagram, Email, Download Resume.

---

# WORK PAGE

**Heading:** Work

**Intro:** Eight years building healthcare technology at PocketHealth, from writing the code to owning the product line. Plus a background in consumer tech at Apple.

## Experience

### PocketHealth — Director of Engineering — Sep 2026 – Present

Own engineering for PocketHealth's image exchange business: getting patients their imaging records, moving studies between providers, and pulling in records from outside hospitals automatically. Two squads, including an engineering manager who reports to me, spanning software installed inside 900+ hospitals and clinics, the cloud services it talks to, and the web apps providers and patients use. Accountable for roadmap, quarterly planning, hiring, reliability, on-call, the engineering relationship with our hospital and enterprise customers, and for bringing the two squads together into one engineering group.

### PocketHealth — Engineering Manager — Jan 2024 – Sep 2026

Ran the provider engineering team and everything it owns: the gateway software installed inside hospitals, the HL7 engine that reads their messages, and the cloud services that get records to patients, move studies between providers, and pull in outside records automatically. Rebuilt and hired the team, and set how it works. Reworked how the gateway discovers new studies at a hospital, sharply increasing the share of records that reach patients the same day on our largest revenue line. Led a 14-month observability program across six services: OpenTelemetry end to end into Datadog, dashboards version-controlled next to the code, patient data kept out of all of it. It is how the team debugs hospital-side failures today. Ran a long modernization of the gateway, a .NET Framework codebase years into production: feature modules with clear boundaries, one 80-branch startup conditional broken into per-integration modules, the DICOM layer pulled into its own library, and the DICOM library swapped under the whole fleet behind flags before deleting the old one. All incremental, all shipped live to sites we do not control, because you cannot hotfix 900 hospitals.

### PocketHealth — Manager, Technical Services — Dec 2020 – Jan 2024

Led the team that got PocketHealth working inside hospital networks: integrations, deployments, and the support behind both. 10+ people. We built and deployed 500+ interfaces to hospital imaging and radiology systems, across InteleRad, Sectra, Agfa, Syngo, and most of the rest of the market. Each one is a hospital with its own archive, its own radiology system, and its own rules about what is allowed to leave the building. By the end we were moving records for 1.2 million patients across 600+ healthcare organizations.

### PocketHealth — Software Engineer — Apr 2018 – Dec 2020

Wrote the software that runs inside hospitals and gets imaging out: pulling scans from the imaging archive, pulling reports from the radiology system, and matching both to the right patient. C#, .NET and Angular. This is where I learned that software running in someone else's building fails in ways you cannot reproduce at your desk.

### FIVE Studios — Co-Founder & Software Engineer — Jan 2018 – Jan 2022

A small web studio I ran on the side. E-commerce and event booking for small businesses, mostly. Won Ontario's Starter Company PLUS grant in 2018. Good training in scoping work honestly, because there was nobody else to hand it to.

### Apple — Genius & Specialist — Aug 2011 – Feb 2018

Six years at Apple, most of it behind the Genius Bar. Back-to-back appointments, a fixed window to diagnose each one, and someone standing on the other side of the counter who was usually having a bad day about it. Apple trains the human half of that as hard as the technical half: work out what is actually wrong, be right, then explain it to a stressed person who did not ask for the detail. I still use it every week, in incident reviews, exec updates, and most of the hard conversations I have as a manager. Apple Certified Mac and iOS Technician.

### Geek Squad — Computer Technician — Sep 2009 – Apr 2011

Where the diagnosing started. CompTIA A+.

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
