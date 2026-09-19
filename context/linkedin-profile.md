# LinkedIn Profile — Corey Ervin

Director of Engineering, PocketHealth
Prepared September 2026 for the promotion relaunch.

**Audience:** engineers evaluating PocketHealth as a place to work, plus future career opportunities.

**Structure:** the two audiences want different things. Candidates want specifics and personality — what the problem is, what the stack is, what working here is like. Recruiters and execs want scope and outcomes. So the About does the candidate job and the Experience entries do the recruiter job.

---

## Headline

```
Director of Engineering at PocketHealth | Getting patients their medical images without the CD | DICOM, HL7, on-prem + cloud
```

Straighter alternative:

```
Director of Engineering at PocketHealth | Medical imaging interoperability | DICOM, HL7, FHIR
```

---

## About

*2,366 characters. LinkedIn cap is 2,600. Only the first ~230 show before "see more", so the opening two sentences carry the scope.*

I run engineering for PocketHealth's core products: the ones that get patients their medical images and move imaging studies between hospitals and clinics.

Your MRI stays inside the hospital that took it, on their imaging system, behind their firewall. To get a copy you call a records desk, wait, and drive across town for a CD. We make it show up on your phone instead, and we get the same study to the next clinic before your appointment. 900+ hospitals and clinics, 3 million patients. When a transfer is slow, someone is waiting on a diagnosis.

That means running software in two places at once. Inside hospital networks: C# and .NET talking to imaging archives and radiology systems from a dozen vendors. There are standards for this, DICOM and HL7, and they are older than the web. They work. The catch is that every vendor reads them a little differently. In the cloud: Go services and Angular front ends that the hospital-side fleet talks to. Both halves have to work at every site, and no two sites are configured the same. We instrument all of it into Datadog, because you cannot attach a debugger to a hospital.

What the engineering is like here:

Small squads. Everyone owns a domain end to end.
We ship in small increments, constantly.
Leadership here are player-coaches. Managers and directors still write code, still review, still own a piece of the system. The person reviewing your code is shipping their own.
AI is how we build, and that is the expectation. We write our own agent tooling and the whole team runs on it: sprint planning, code review, release notes, stakeholder decks, guided production troubleshooting. It lives in a shared repo everyone installs from, and it gets sharper every week because people bring back what worked. Getting real output out of these tools is a skill, and we treat it like one. The point is reach: there is more worth building here than a team our size could otherwise get to.

I joined eight years ago as a software engineer and never stopped shipping. This year I have merged more code than in any year since I started, while running the biggest org I have run. That is the honest argument for the tooling. Before PocketHealth, six years at Apple as a Genius.

Toronto. Usually hiring, mostly backend. If shipping code into 900 hospitals you will never set foot in sounds like a good problem, message me.

---

## Experience

### Director of Engineering
**PocketHealth** | Sep 2026 – Present | Toronto, Ontario (Hybrid)

Own engineering for PocketHealth's image exchange business: getting patients their imaging records, moving studies between providers, and pulling in records from outside hospitals automatically. These are the products the business runs on.

Two squads, including an engineering manager who reports to me. The surface runs from software installed inside 900+ hospitals and clinics, through the cloud services it talks to, out to the web apps providers and patients use. C# and .NET on the hospital side, Go and Angular in the cloud.

Accountable for roadmap, quarterly planning, hiring, reliability, on-call, and the engineering relationship with our hospital and enterprise customers. Also for bringing the two squads into one engineering group with shared planning and goals.

### Engineering Manager
**PocketHealth** | Jan 2024 – Sep 2026 | Toronto, Ontario

Ran the provider engineering team and everything it owns: the gateway software installed inside hospitals, the HL7 engine that reads their messages, and the cloud services behind getting records to patients and moving studies between providers.

Rebuilt and hired the team, and set how it works. The agent tooling we wrote expanded what a team that size could take on.

The work I would point at: reworking how the gateway finds new studies at a hospital, which sharply increased the share of records reaching patients the same day on our largest revenue line; a 14-month observability program that put OpenTelemetry and Datadog across everything we run inside hospitals and changed how the team debugs; and a long modernization of the gateway itself, a .NET Framework codebase years into production, reorganized into clear modules and moved onto a new DICOM stack. All of it incremental, because you cannot hotfix 900 hospitals.

Also enterprise SSO and EMR integrations, test infrastructure that moved hospital integration testing off live systems, and tooling that rolls updates out to hospitals in controlled waves.

### Manager, Technical Services
**PocketHealth** | Dec 2020 – Jan 2024 | Toronto, Ontario

Led the team that got PocketHealth working inside hospital networks: integrations, deployments, and the support behind both. 10+ people.

We built and deployed 500+ interfaces to hospital imaging and radiology systems - InteleRad, Sectra, Agfa, Syngo, and most of the rest of the market. Each one is a hospital with its own archive, its own radiology system, and its own rules about what is allowed to leave the building. By the end we were moving records for 1.2 million patients across 600+ healthcare organizations.

### Software Engineer
**PocketHealth** | Apr 2018 – Dec 2020 | Toronto, Ontario

Wrote the software that runs inside hospitals and gets imaging out: pulling scans from the imaging archive, pulling reports from the radiology system, and matching both to the right patient. C#, .NET and Angular.

This is where I learned that software running in someone else's building fails in ways you cannot reproduce at your desk.

### Co-Founder
**FIVE Studios** | Jan 2018 – Jan 2022

A small web studio I ran on the side. E-commerce and event booking for small businesses, mostly. Won Ontario's Starter Company PLUS grant in 2018.

Good training in scoping and shipping on your own, because there was nobody else to hand it to.

### Genius & Specialist
**Apple** | Aug 2011 – Feb 2018

Six years at Apple, most of it behind the Genius Bar. Back-to-back appointments, a fixed window to diagnose each one, and someone standing on the other side of the counter who was usually having a bad day about it.

Apple trains the human half of that as hard as the technical half: work out what is actually wrong, be right, then explain it to a stressed person who did not ask for the detail. I still use it every week, in incident reviews, exec updates, and most of the hard conversations I have as a manager. Apple Certified Mac and iOS Technician.

### Computer Technician
**Geek Squad** | Sep 2009 – Apr 2011

Where the diagnosing started. CompTIA A+.

---

---

## Skills to tag per position

LinkedIn allows **5 skills per position** and 50 in the Skills section overall.
Recruiter search reads both. The strategy here is to spread rather than repeat,
so the profile covers more search terms in total, and to weight the recent roles
toward what you want to be hired for next.

### Director of Engineering
1. Engineering Management
2. Engineering Leadership
3. Technical Strategy
4. Cross-functional Team Leadership
5. Healthcare Interoperability

The org-scope terms a recruiter filling a Director or VP role actually searches.
Healthcare Interoperability rides along here because it is the domain
differentiator and belongs on your current role.

### Engineering Manager
1. Software Architecture
2. Observability
3. Datadog
4. .NET
5. Team Leadership

Four technical, one people. The title already says "Manager", so spending slots
on management terms would be redundant; these back the three programs the entry
describes. Swap Observability for OpenTelemetry if you would rather have the
tool name than the concept. You cannot have both without dropping .NET.

### Manager, Technical Services
1. HL7
2. DICOM
3. FHIR
4. Systems Integration
5. Team Management

The three standards in one place. This is the entry that says 500+ interfaces,
so it is the most credible home for them, and it keeps the Director role free
for leadership terms.

### Software Engineer
1. C#
2. Angular
3. PACS
4. SQL
5. Software Development

### Co-Founder, FIVE Studios
1. Entrepreneurship
2. Web Development
3. E-Commerce

Three is enough. Nobody is hiring you for this, it is there for the arc.

### Genius & Specialist, Apple
1. Troubleshooting
2. Technical Support

**Keep this one short and technical.** Do not tag Customer Service, Retail, or
Sales here. LinkedIn weights position skills into how it categorises you, and
retail-service terms on an eight-year role will pull your profile toward the
wrong matches. Two is plenty.

### Computer Technician, Geek Squad
None. Leave it untagged.

---

## Skills section housekeeping

- **Pin as Top Skills:** Engineering Management, Healthcare Interoperability, DICOM.
  These are the three that show above the fold.
- **Delete anything stale** left over from the Apple and Geek Squad years:
  iPhone, iOS troubleshooting, Retail, Customer Satisfaction, Sales, Microsoft
  Office, Windows 7, and similar. They are dead weight and they skew what
  LinkedIn thinks you do.
- **Worth adding to the Skills section** even if they do not fit in a position's
  five: OpenTelemetry, Go, Distributed Systems, On-Premises Software, Technical
  Hiring, Incident Management, Software Development Life Cycle (SDLC).
- **Endorsements follow tagging.** Skills attached to your current position are
  the ones colleagues are prompted to endorse, so the Director five will
  accumulate social proof fastest. That is another reason to put the leadership
  terms there rather than on an older role.

## Profile settings

- **Top Skills** — pin three: Engineering Management, Healthcare Interoperability, DICOM
- **Featured** — the promotion post, the open Senior Software Engineer req, coreyervin.com. Two or three items, not five. The req is the point for the candidate audience: one click from the profile.
- **Certifications** — drop Apple Certified iOS Technician (2013). Thirteen years old and reads junior on a director profile.
- **Custom URL** — already clean at /in/coreyervin. Nothing to do.

---

## Character counts

| Section | Chars | LinkedIn cap |
|---|---|---|
| About | 2,366 | 2,600 |
| Director of Engineering | 772 | 2,000 |
| Engineering Manager | 1,656 | 2,000 |
| Manager, Technical Services | 516 | 2,000 |
| Software Engineer | 333 | 2,000 |
| Co-Founder | 241 | 2,000 |
| Genius & Specialist | 550 | 2,000 |
| Computer Technician | 41 | 2,000 |

---

## Naming rule applied

No internal product names anywhere. Mapped to how pockethealth.com describes the same things to customers:

| Internal | Public phrasing used |
|---|---|
| Patient Sharing | patient access to imaging records |
| Provider Sharing | provider-to-provider image / study sharing |
| Record Retrieval (all versions) | automated retrieval and ingestion of outside records |
| Physician Hub | referring physician access to studies and reports |
| All four together | image exchange (their public category name) |

Public stats match the company site: 3 million patients, 900+ hospitals and clinics.

---

## Before you publish

**Verified from git.** The 2018–2020 claim holds. The first PocketHealthGateway commits (Apr–Aug 2019) are InteleRad report services, Esphinx and Syngo patient lookup, PACS query/retrieve config testing, OHIP-to-MRN matching, and modality-based report blocking. Note the git record starts 2019-04-26, not 2018, which looks like a migration off Stash. There is no 2018 artifact in these repos if anyone asks.

**Numbers behind the claims**, if challenged:

- "More code than any year since I started" = 1,011 commits in 2026 against a prior peak of 489 in 2023, across all PocketHealth repos.
- Observability program = 112 telemetry/Datadog commits across 6 repos, Jul 2025 – Sep 2026.
- Gateway modernization = 138 refactor commits; the 80-branch startup conditional became roughly 82 per-type registrars.

**Two to watch.** Those ~82 are site config types, not 82 vendors. Do not let it get restated as "82 integrations" in conversation. And the vendor names on the profile (InteleRad, Sectra, Agfa, Syngo) are integration partners rather than customers, so this should be fine, but confirm nobody treats that list as confidential. Named customers are deliberately absent throughout.

**Player-coach claim.** "Leadership here are player-coaches" is now a statement about PocketHealth leadership generally, not just you. You are clearly the proof case. Worth a gut-check that it holds for the other managers too, since a candidate may test it in an interview.

**Still true?** "Usually hiring, mostly backend" holds with two reqs open. Soften if they close.

**Internal numbers stay off this profile:** the 47-to-87-percent LXA pilot figure, the provider-ask resolution rate, and the Velox signup lift. None of them appear here.

**Conductor confusion.** pockethealth.com leads its provider page with Conductor, the agentic AI platform from the other division. The AI-first line on this profile is about how the teams build, not about that product. Candidates will conflate them. Worth one clarifying sentence in screens.

---

## How to publish all of this

You are making a lot of edits at once. If you make them with profile sharing
switched on, your network gets a drip of "Corey updated his profile" cards for
two days and the actual promotion lands as one more piece of noise. Do it in
this order instead.

### 1. Go quiet first

Settings & Privacy > Visibility > Share profile updates with your network >
**Off**.

### 2. Make every edit while it is off

Headline, About, all seven experience descriptions, skills per position, delete
the stale certs, fix the Skills section, update Featured. None of it notifies
anyone. Take your time and get it right.

### 3. Turn sharing back on

Same setting, back to **On**. Easy to forget, and if you leave it off the
promotion never announces.

### 4. Add the Director role as a NEW position

Experience section > **+** > **Add role**. Do not edit the existing Engineering
Manager entry and change its title. Adding a separate role is what makes
LinkedIn nest them under PocketHealth, show the progression, and fire the
career-update card to your network.

- Pick PocketHealth from the autocomplete dropdown so it links to the company
  page. If the name does not match exactly, LinkedIn treats it as a different
  employer and the nesting breaks.
- Start date September 2026, "I am currently working in this role" on.
- Leave **Notify network** on.

### 5. Then end-date the Engineering Manager role

Pencil icon on the old entry, end date September 2026, uncheck "currently
working in this role". Do this after step 4 so you are never showing no current
position.

### 6. Post the announcement the same day

The auto-generated card is small and most people scroll past it. The written
post is the actual announcement and gets far more reach. Post it a couple of
hours after the position change, so anyone who clicks through already sees
Director on the profile.

The post text is in `linkedin-relaunch-2026-09.md`.

### Post mechanics worth knowing

- **Put the job req link in the first comment, not the post.** LinkedIn
  suppresses reach on posts with external links. The post already says "link in
  the comments".
- **Tag the PocketHealth company page**, it extends reach to their followers.
  Tag individual people sparingly and only ones who will actually reply, since
  tags that get no engagement work against you.
- **The first hour decides the rest.** Reply to every comment as it comes in.
  Author replies count as engagement and keep it circulating.
- **Tuesday to Thursday morning** is the strongest window. Avoid Friday.
- **Do not edit the post after publishing** if you can help it. Edits can reset
  its distribution.

### Order of operations, short version

Sharing off > all edits > sharing on > add Director role with notify > end-date
EM role > wait two hours > post > work the comments for an hour.

Sources: [LinkedIn Help: share profile updates](https://www.linkedin.com/help/linkedin/answer/a529062/share-profile-updates-with-your-network),
[Teal: how to add a promotion](https://www.tealhq.com/post/how-to-add-promotion-on-linkedin),
[Kondo: notify your network](https://www.trykondo.com/blog/promotion-on-linkedin-notify-your-network)
