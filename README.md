# Corey Ervin Personal Site

Personal WordPress site — a custom block theme based on [Frost](https://frostwp.com).

**Live:** [coreyervin.com](https://coreyervin.com) · **Local:** http://coreyervin.local

---

## This repo is the working directory

There is one place to work: this repo. The Local by Flywheel install
(`~/Local Sites/coreyervin`) owns WordPress core, the plugins and `wp-config.php`,
and it reaches into this repo by symlink for the two things that are actually
yours:

```
~/Code/coreyervin-site/            <- edit here, push here
├── coreyervin/                    <- the theme      ──┐
├── uploads/                       <- media library  ──┤ symlinked into Local
├── mu-plugins/site-meta.php       <- tab title, meta description, real hyphens ──┤
├── context/                       <- source copy / research
├── bin/                           <- helper scripts
└── README.md
                                                       │
~/Local Sites/coreyervin/app/public/wp-content/        │
├── themes/coreyervin  ─────────────────────────────────┘
└── uploads            ─────────────────────────────────┘
```

Edit a theme file here and reload http://coreyervin.local — no copying, no sync step.

### Reconnecting the link

After a fresh clone, or if Local ever recreates the site:

```bash
./bin/link-local.sh
```

Safe to re-run. It moves any real directory it finds out of the way first.

---

## Everyday commands

```bash
./bin/wp option get home          # wp-cli against the Local site, from anywhere in the repo
./bin/wp post list --post_type=page
./bin/db-dump.sh                  # snapshot the DB to ./db/  (gitignored — see below)
source bin/local-env.sh           # put Local's php / mysql / wp on your PATH
```

Local's site id is `YT8iV88fW`; `bin/local-env.sh` holds the paths and is the one
place to update if Local's PHP or MySQL version changes.

---

## What is and isn't tracked

Tracked: the theme, the uploads directory, `mu-plugins/site-meta.php`, the context docs, these scripts.

`mu-plugins/site-meta.php` is a must-use plugin, kept out of the theme on purpose: it sets the tab title
separator to a plain hyphen, adds the homepage meta description, and turns off `wptexturize` so text shows
exactly as written (no automatic en dashes or curly quotes). The tab title's "Director of Engineering" is
the site tagline, stored in the database.

**Not tracked, deliberately: the database.** `./db/` and `*.sql` are gitignored.
A WordPress dump contains `wp_users` password hashes, email addresses and auth
salts, and **this repo is public**. `bin/db-dump.sh` writes there for local
snapshots only. Never commit its output.

Also untracked: WordPress core, plugins, and `wp-config.php` — Local owns those.

---

## Where the page copy lives

Most pages render from theme files, so editing the file changes the page. **Home
is the exception:** `page_on_front` is page ID 7 and there is no `front-page.html`,
so WordPress falls back to `templates/page.html`, which renders `wp:post-content`
— the content stored in the database.

| Page | Source | To change it |
|---|---|---|
| Home | Database, page ID 7 | WP editor, or `./bin/wp post get 7 --field=content` |
| About | `patterns/page-about.php` | Edit the file |
| Work | `patterns/page-work.php` | Edit the file |
| Fun | `patterns/page-fun.php` | Edit the file |
| Home hero / timeline / highlights | `patterns/hero-portfolio.php`, `career-timeline.php`, `projects-grid.php` | Edit the file **and** update page 7 — they must be kept in sync |
| Writing header | `templates/home.html`, `templates/archive.html` | Edit the file |
| 404 | `patterns/404.php` | Edit the file |

The Home patterns and page 7 hold the same markup in two places. Change one,
change the other.

---

## Deploying

`main` mirrors production. The site is self-hosted (moved off SiteGround in November 2026), and deploys
are manual: changed files in `coreyervin/` and `mu-plugins/` are copied to the server, then committed here
so the repo stays current. Uploads and the database do not deploy from here.

---

## Requirements

WordPress 6.x+, PHP 8.0+ (Local runs 8.2), MySQL 5.7+ / MariaDB 10.3+.
Self-hosted, fronted by Cloudflare.

---

## License

Frost theme (original): GPL. Custom modifications: MIT.

## Author

Corey Ervin — [coreyervin.com](https://coreyervin.com)
