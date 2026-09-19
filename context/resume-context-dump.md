# Corey Ervin — Resume Context Dump

Source material for generating a resume. Everything here is either verified
against git history and Linear, or flagged as approximate. Last updated
2026-09-16.

---

## HOW TO USE THIS FILE

You are generating a resume for Corey Ervin, Director of Engineering at
PocketHealth. Read the whole file before writing.

**Voice rules, non-negotiable:**
- Plain, direct, first person implied (resume bullets drop the "I").
- Short sentences. No marketing register.
- Never use the "we do X, not Y" construction. State things positively.
- Never use the word "legacy" for the systems he works on. The standards work;
  the difficulty is vendor variance.
- No em-dashes.
- No corporate verbs: spearheaded, leveraged, synergized, high-performing,
  seamless, passionate, results-driven.
- Concrete over abstract. "You cannot hotfix 900 hospitals" beats "managed
  complex deployment constraints."

**Hard content rules:**
- **Never use internal product names.** Not Patient Sharing, Provider Sharing,
  Record Retrieval, Physician Hub, PHG, PHHub, Velox, Conductor. See the mapping
  table below for what to say instead.
- **Never name customers.** No hospital or health-system names appear anywhere.
  Integration vendor names (InteleRad, Sectra, Agfa, Syngo, Carestream, RamSoft)
  are fine.
- **Never use internal ticket IDs** (PROC-, PRA-, MIS-, SGT-).
- Internal-only metrics are marked below. Do not put them on a public resume
  without checking with Corey first.

---

## IDENTITY

- **Name:** Corey Ervin
- **Title:** Director of Engineering, PocketHealth
- **Location:** Toronto, Ontario, Canada. Hybrid, 2 days/week in office.
- **Email:** corey@pocket.health (work), coreyervin@me.com (personal)
- **LinkedIn:** linkedin.com/in/coreyervin
- **GitHub:** github.com/coreyervin
- **Website:** coreyervin.com
- **Pronouns:** he/him

---

## COMPANY CONTEXT

PocketHealth is a Toronto health-tech company doing medical imaging exchange.
Patients get their imaging records; hospitals and clinics exchange studies with
each other; outside records get pulled in automatically.

**Public scale figures (from pockethealth.com, safe to use):**
- 3 million patients
- 900+ hospitals and clinics / healthcare organizations
- Integrates with Epic, Cerner, MEDITECH and six other EMR/RIS platforms
- SOC 2, PHIPA and PIPEDA compliant
- Canadian owned and operated

**Public product language:** the company calls this category "image exchange."
Provider-side capability is described publicly as "automates image release and
proactively retrieves and ingests external records," with "100% elimination of
CDs at deployed sites."

**Org shape:** two divisions. "Core" (established revenue products, Corey's
scope) and a separate division building Conductor, an agentic AI operations
platform. Corey does NOT own Conductor. Do not imply he does.

---

## INTERNAL NAME → PUBLIC PHRASING

| Internal | Use instead |
|---|---|
| Patient Sharing | patient access to imaging records |
| Provider Sharing | provider-to-provider image / study sharing |
| Record Retrieval (v1 and Reloaded) | automated retrieval and ingestion of outside records; B2B DICOM ingestion |
| Physician Hub | referring physician access to studies and reports |
| All four together | image exchange |
| PocketHealthGateway / PHG | the on-prem gateway; software installed inside hospitals |
| PocketHealthHub / PHHub | the HL7 interface engine |
| ClericalInterface | the web app provider staff use |
| PocketHealthMonitor / PHM | the on-prem update and monitoring agent |
| ProvidersService / PHMService / coreapi | cloud services / cloud APIs |
| Velox | a RIS/PACS integration partner |

---

## CAREER HISTORY

### Director of Engineering — PocketHealth — Sep 2026 to present
Effective 2026-09-08.

Owns engineering for PocketHealth's core/established products: patient access to
imaging records, provider-to-provider study sharing, automated retrieval and
ingestion of outside records, and referring-physician access. These are the
revenue-generating product lines, distinct from the company's 0-to-1 AI bets.

- **Two squads.** Runs one directly (the provider squad). The other has an
  engineering manager, Nathan, who reports to Corey.
- **Scope of surface:** on-prem C#/.NET software deployed inside 900+ hospitals
  and clinics, the Go cloud services it talks to, and the Angular front ends
  providers and patients use.
- **Accountabilities:** roadmap, quarterly planning, hiring, reliability,
  on-call, and the engineering relationship with hospital and enterprise
  customers.
- **Additional mandate (Sept 2026):** bring the two squads into one engineering
  group. Model agreed: day-to-day execution stays split by squad; project
  planning, quarterly planning and goals move under one umbrella.
- Currently hiring two Senior Software Engineers, one per squad.
- Reports to the CTO.
- Still writes and merges production code. This is a deliberate player-coach
  model; leadership at PocketHealth are expected to stay hands-on.

### Engineering Manager — PocketHealth — Jan 2024 to Sep 2026

Ran the provider engineering team: the on-prem gateway, the HL7 interface
engine, and the cloud APIs behind patient record access, provider-to-provider
sharing, and outside-record retrieval.

**Team leadership**
- Took the team through a hard reset: exits of poor culture fits plus several
  departures (a tech lead, a senior engineer, three interns). Rebuilt team
  identity around three rules: bias for action, AI-first by default, small and
  fast iterations.
- Output rose while headcount fell.
- Ran the full hiring loop: sourcing partnership, screening, interview design,
  offer.
- Made org-design calls during a 2026 restructure: moved one product line to the
  sibling squad, established a boundary rule for what moves between teams
  (ownership follows the domain, not the hosting surface), killed one project,
  protected another mid-rollout.
- Rebuilt the team's onboarding to a 1-week ramp, AI-first from day one.

**Flagship technical programs**

1. **Imaging discovery rework.** Reworked how the on-prem gateway discovers new
   studies at a hospital: paginated queries, a local enrollment cache, and
   issuer-aware patient matching. Sharply increased the share of records
   reaching patients the same day. This sits on the company's largest revenue
   line (Canadian patient sharing).
   - *Internal metric, do not publish without checking:* same-day transfers went
     from 47% to 87% in one pilot deployment.

2. **Observability program.** 14-month build, July 2025 to September 2026,
   across six services. OpenTelemetry instrumentation end to end through the
   gateway, HL7 engine, monitor agent and integration services, exported into
   Datadog. Notable details:
   - Datadog dashboards version-controlled as JSON in the repo, next to the code.
   - PHI kept out of telemetry: structured log properties prefixed and scrubbed.
     This was the hard part.
   - Collector-level work: attribute processors to promote tags into Datadog,
     fixes for Datadog host-attribute overriding.
   - Instrumentation distinguishes PACS timeouts from refusals and tags duration
     by outcome so hangs are not masked by successes.
   - Outcome: the team now debugs hospital-side failures from traces instead of
     scheduling screen shares with site IT.
   - *Verified:* 112 telemetry/Datadog commits across 6 repositories.

3. **Gateway modernization.** Ongoing multi-year effort on a .NET Framework
   codebase years into production, deployed at 900+ sites the company does not
   control.
   - Reorganized into vertical feature slices with explicit Contracts folders;
     dissolved the old service layer.
   - Broke a single ~80-branch startup conditional over RIS/PACS site types into
     ~82 per-integration service registrars, grouped by vendor family.
   - Extracted the DICOM layer into its own Core library with proper layering
     (domain stopped importing infrastructure).
   - Migrated the DICOM library (fo-dicom v4 to v5) across the entire fleet:
     ran dark behind two feature flags, then removed v4 entirely.
   - Made clean architecture and vertical slices a written, documented rule.
   - Everything incremental, every rollout behind a config flag.
   - *Verified:* 138 refactor commits in the gateway repo.
   - *Caution:* the ~82 are site config types, NOT 82 distinct vendors. Do not
     let this become "82 integrations."

4. **AI-first engineering practice.** Built the agent tooling the team runs on,
   in a shared repo everyone installs from:
   - Automated weekly cycle/sprint planning (multi-team capable)
   - Release note generation
   - Weekly stakeholder update decks (Linear to plain language to rendered deck)
   - A tiered MR review engine
   - Guided production troubleshooting runbooks
   - Ticket start/execute workflows
   - Resume screening and interview scoring
   - *Verified:* 61 commits to the shared skills repo, Mar–Sep 2026.
   - Recognized internally as the leader of the company's agentic-AI adoption
     for both coding and operations.

**Other delivery**
- A fake PACS test harness so hospital integrations are verified in CI rather
  than against live systems. Built as its own test project and slice.
- SSO and EMR integration work including Cerner, for enterprise health systems.
- Direct send: lets clinics deliver studies straight to PocketHealth.
- A wave-based update approval tool for the deployments team, built across three
  repos (Go backend, Go API, Angular frontend).
- Authenticode code signing across all on-prem Windows applications.
- Read-only configuration admin panel for on-prem settings.
- Record retrieval reliability and CD-upload performance work.

**Internal H1 2026 metrics (verified in Linear, internal-only):**
- 90 issues completed personally in H1 (Jan–Jun 2026).
- 95% of completed engineering tickets were self-authored.
- Provider asks intake: 228 created, 156 resolved (68%), ~7-day median.
- A 15% signup lift across all orgs on one integration partner.

### Manager, Technical Services — PocketHealth — Dec 2020 to Jan 2024

Led the team that got PocketHealth live inside hospital networks: integrations,
deployments, and the support behind both. 10+ people.

- Built and deployed 500+ DICOM, HL7 and FHIR interfaces across InteleRad,
  Sectra, Agfa, Carestream, Syngo, RamSoft and most of the rest of the market.
- Ran secure data flows for 1.2 million patients across 600+ healthcare
  organizations. (Period-accurate figures. Do not update these to today's 3M /
  900+; the growth is the point.)
- Stayed hands-on throughout: 481 commits in 2021, 415 in 2022, 489 in 2023.

### Software Engineer — PocketHealth — Apr 2018 to Dec 2020

Wrote the on-prem software that runs inside hospitals and extracts imaging:
DICOM query and retrieve against PACS, report extraction from RIS systems, and
the patient matching that ties the two together. C#, .NET, Angular.

- Verified from first commits (Apr–Aug 2019): InteleRad report services, Esphinx
  and Syngo patient lookup services, PACS query/retrieve configuration testing,
  OHIP-to-MRN patient matching, modality-based report blocking business rules.
- **Note:** the git record starts 2019-04-26, not 2018. Looks like a migration
  off Atlassian Stash. There is no 2018 artifact in these repos.

### Co-Founder & Software Engineer — FIVE Studios — Jan 2018 to Jan 2022

Small web studio run alongside the PocketHealth role. Web applications for small
businesses, mostly e-commerce and event booking. Won Ontario's Starter Company
PLUS grant (City of Mississauga MBEC), March 2018.

### Genius & Specialist — Apple — Aug 2011 to Feb 2018

Six years, most of it at the Genius Bar. Back-to-back diagnostic appointments
under time pressure with the customer present. Apple Certified Mac Technician
(Nov 2015), Apple Certified iOS Technician (Mar 2013).

### Computer Technician — Geek Squad — Sep 2009 to Apr 2011

CompTIA A+ certified.

---

## EDUCATION

**University of Toronto**, 2012–2017
Honours Bachelor of Science. Computer Science major, minors in Applied
Statistics and Philosophy.

---

## TECHNICAL SURFACE

**Languages, by actual volume in his commit history:**
C# (dominant, ~10,200 file touches), TypeScript (~690), Go (~530), Markdown,
HTML/CSS, YAML, SQL.

**Platforms and frameworks:** .NET Framework (net462/net472) and modern .NET,
Angular (through v21, signals/standalone/OnPush), Go, MySQL, MSSQL, Azure,
Terraform, GitLab CI, Windows Server.

**Healthcare standards and protocols:** DICOM (C-FIND, C-MOVE, C-STORE, DICOMweb,
WADO, DICOM SR), HL7 v2 (ADT, ORM, ORU, MWL), FHIR, PACS, RIS, EMR integration.

**Integration vendors worked with:** InteleRad, Sectra, Agfa (including Xero),
Carestream, Syngo, Esphinx, RamSoft, Radiant/NPACS, PowerScribe, Cerner, Epic,
MEDITECH, Keycloak, Mirth.

**Observability and ops:** OpenTelemetry, Datadog, Serilog, Prometheus,
structured logging, distributed tracing, feature-flag rollout, on-call design,
incident review.

**AI tooling:** Claude Code, agent skill authoring, multi-agent review
pipelines, MCP servers.

---

## VERIFIED ACTIVITY METRICS

From git across 26 PocketHealth repositories, all identities, 2019–2026.

| Metric | Value |
|---|---|
| Total commits | 3,143 |
| Repositories contributed to | 26 |
| Date range | 2019-04-26 to present |
| Commits in the main on-prem gateway | 1,989 |
| Commits in the HL7 engine | 389 |
| 2021 | 481 |
| 2022 | 415 |
| 2023 | 489 |
| 2024 | 449 |
| 2025 | 131 |
| **2026** | **1,011** |

**The headline fact:** 2026 is his highest-output year in the repositories, by
more than double the previous peak, while running the largest org he has run.
This is the evidence behind the AI-first claim and behind the player-coach
positioning. Use it.

---

## POSITIONING

**Two pillars he leans on:**
1. Leader of the company's agentic-AI adoption, for coding and for operations
   (planning, stakeholder updates, hiring, troubleshooting). Sets the standard
   other teams follow.
2. Strong IC and strong manager. Owns outcomes. Still ships.

**Differentiators for a resume:**
- On-prem plus cloud. Most engineering leaders have only run cloud services.
  Shipping software into 900 buildings you do not control is a distinct skill.
- Healthcare interoperability depth. DICOM/HL7/FHIR at real scale is a narrow
  and valuable specialty.
- Turnaround credential. Took a team through heavy attrition and raised output.
- Long-horizon platform investment that paid off (the observability program).
- Genuinely hands-on at director level, with the commit history to prove it.

**Growth area he has named himself:** has been too far in the critical path;
needs to keep scaling through the team rather than personally. Also:
tighten validation before wide rollout (one integration regression required a
version rollback in 2026).

---

## TARGET ROLES AND HOW TO SLANT

- **Director of Engineering / Senior Director:** lead with scope (two squads,
  900+ sites, revenue-line ownership), the observability and modernization
  programs, and the org-design work.
- **VP Engineering / Head of Engineering:** lead with the org mandate (merging
  two squads, planning and goals under one umbrella), hiring, on-call and
  incident process, and customer-facing engineering ownership.
- **Head of Platform / Principal-adjacent:** lead with the architecture work,
  the DICOM library migration, the vertical-slice reorganization, and the
  observability build.
- **Health-tech specific:** lead with the standards depth, the 500+ interfaces,
  and the vendor list.
- **AI-forward companies:** lead with the agent tooling, the shared skills repo,
  the practice of treating output quality as a trainable skill, and the 2026
  commit number.

---

## GOOD LINES ALREADY WRITTEN

These have been through many rounds and are in his voice. Reuse or adapt.

- "You cannot hotfix 900 hospitals."
- "You cannot attach a debugger to a hospital."
- "Software running in someone else's building fails in ways you cannot
  reproduce at your desk."
- "There are standards for this, DICOM and HL7, and they are older than the web.
  They work. The catch is that every vendor reads them a little differently."
- "Getting real output out of these tools is a skill, and we treat it like one."
- "The point is reach. There is more worth building here than a team our size
  could otherwise get to."
- "The person reviewing your code is shipping their own."
- On Apple: "work out what is actually wrong, be right, then explain it to a
  stressed person who did not ask for the detail."

---

## PERSONAL (for a bio, not a resume)

Snowboards, 50+ days a season at Blue Mountain, lives in Collingwood. Plays
competitive baseball (pitcher and middle infield, North Dufferin Senior Men's
League), formerly Ontario Blue Jays. Gravel cycling around Georgian Bay. Music:
clarinet, drums, now digital mixing. Runs a Proxmox home lab with Plex, a NAS,
and Pi-hole.

---

## RELATED FILES IN THIS FOLDER

- `linkedin-profile.md` — full LinkedIn copy, skills per position, publishing steps
- `announcement-post.md` — promotion post and hiring comment
- `website-copy.md` — full coreyervin.com copy rewrite
