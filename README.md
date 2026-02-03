# Corey Ervin Personal Site

A personal WordPress website built using a custom theme based on [Frost](https://frostwp.com).  
Designed to showcase personal projects, blog posts, and contact information.

**Live Site:** [https://coreyervin.com](https://coreyervin.com)

---

## Features

- Custom WordPress theme based on Frost
- Responsive design (desktop, tablet, mobile)
- Fast performance and optimized for SEO
- Integration with Cloudflare for caching and SSL
- Custom blog, portfolio, and contact pages
- Dark mode toggle
- Portfolio grid layout
- Contact form styling

---

## Requirements

- WordPress 6.x or later
- PHP 8.0+
- MySQL 5.7+ or MariaDB 10.3+
- SiteGround hosting recommended
- Optional: Cloudflare for SSL, caching, and CDN

---

## Installation / Setup

1. Upload theme folder to `wp-content/themes/your-theme-name`
2. Activate theme in WordPress Admin
3. Import sample content (optional)
4. Configure menus, widgets, and homepage settings
5. Ensure SSL is enabled (Cloudflare or SiteGround Let’s Encrypt)
6. Clear caches after making changes

### Local Development (Optional)

- Set up a local WordPress environment using Local by Flywheel, XAMPP, or Docker
- Copy your theme folder locally
- Test changes locally before deploying to the live site

---

## Git Workflow

- Branch `main` is production
- Commit changes with clear messages
- Push to remote repository
- Pull on SiteGround server to update live site
- Recommended: create feature branches for new development

---

## Theme Customizations

- Forked from Frost
- Modified templates and files:
  - `header.php`
  - `footer.php`
  - `style.css`
  - `functions.php`
- Custom features include:
  - Dark mode toggle
  - Portfolio grid layout
  - Contact form styling

---

## Plugins Used

- Contact Form 7 – Contact forms
- WP Super Cache – Performance optimization
- Yoast SEO – SEO optimization
- Cloudflare plugin – Caching and SSL management

---

## Contributing

- Fork the repository, create a branch, submit a pull request
- Ensure changes don’t break existing functionality
- Test locally before pushing to live

---

## License

- Frost theme (original): GPL-licensed
- Custom modifications: MIT License (or GPL if preferred)

---

## Contact / Author

**Corey Ervin**  
[https://coreyervin.com](https://coreyervin.com)  
corey@example.com

---

## Screenshots (Optional)

![Homepage](./screenshots/homepage.png)
![Portfolio](./screenshots/portfolio.png)
