
<div align="center">

# Personal Portfolio

### Mahmoud Abu Abdou
### Full Stack Web Developer

A modern, responsive, and bilingual portfolio website
with an integrated content management system.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

[![Portfolio](https://img.shields.io/badge/Visit_Portfolio-2563EB?style=for-the-badge&logo=googlechrome&logoColor=white)](https://mahmoudabuabdou.xo.je)
[![GitHub](https://img.shields.io/badge/GitHub_Profile-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/mahmoudabuabdou)

</div>

---

## 📖 Project Overview

Personal Portfolio is a full-stack web application
designed to showcase professional skills, services,
projects, certificates, and freelance experience.

The project combines a modern user interface with
a PHP backend, MySQL database integration, and
an administrative dashboard for managing website
content without modifying source code.

---

---

## 📸 Project Screenshots

### 🌙 Dark Mode

<details>
<summary>View full website</summary>

![Dark Mode](screenshots/home-dark.jpeg)

</details>

### ☀️ Light Mode

<details>
<summary>View full website</summary>

![Light Mode](screenshots/home-light.webp)

</details>

### 🌐 Arabic Interface — RTL

<details>
<summary>View Arabic interface</summary>

![Arabic Interface](screenshots/arabic.webp)

</details>

### 📊 Admin Dashboard

![Admin Dashboard](screenshots/dashboard.jpeg)

---

## ✨ Key Features

### User Interface

- Modern and responsive design
- Arabic and English language support
- RTL and LTR layouts
- Dark and light themes
- Interactive navigation
- Animated gradient text
- Mouse spotlight effects
- 3D portrait tilt effects
- Scroll entrance animations
- Scroll progress indicator
- Reduced motion support
- Manrope and Cairo typography

### Portfolio Management

- Dynamic project showcase
- Project filtering by technology
- Individual project details pages
- Services and skills management
- Certificates and courses
- Downloadable PDF resume
- Social media integration
- WhatsApp contact integration

### Contact System

- Interactive AJAX contact form
- Standard POST fallback
- Server-side input validation
- Contact message storage
- Read and unread message status
- Message deletion
- Email reply integration
- Spam protection and rate limiting

### Admin Dashboard

- Secure administrator account creation
- Administrator authentication
- Profile and website settings
- Project management
- Services management
- Skills management
- Certificates management
- Arabic and English content editing
- Client message management
- Visitor statistics
- Image and CV uploads
- Account password management

### SEO and Performance

- Dynamic XML sitemap
- Dynamic robots.txt
- Canonical URLs
- Hreflang language support
- Custom 404 error page
- WebP image support
- Responsive layouts
- System font fallbacks
- No external analytics dependency

---

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Interactivity and animations |
| PHP 8.x | Backend development |
| PDO | Database access |
| MySQL | Database management |
| Apache | Web server and rewrite rules |
| AJAX | Asynchronous requests |
| Git | Version control |
| GitHub | Source code management |
| XAMPP | Local development environment |
| InfinityFree | Intended web hosting platform |

---

## 📂 Project Structure

```text
personal-portfolio/
│
├── admin/              # Administration dashboard
├── api/                # API endpoints
├── assets/             # CSS, JavaScript and images
├── data/               # Default website content
├── database/           # SQL schema and configuration
├── includes/           # Shared PHP functions
├── sections/           # Website sections
│
├── .gitignore          # Git exclusion rules
├── .htaccess           # Apache configuration
├── index.php           # Main portfolio page
├── project.php         # Project details page
├── contact.php         # Contact handler
├── 404.php             # Custom error page
├── robots.php          # Robots configuration
├── sitemap.php         # Dynamic sitemap
└── README.md           # Project documentation
```

---

## 🚀 Live Website

**Portfolio URL:**

https://mahmoudabuabdou.xo.je

Deployment verification is currently pending.

---

## 💻 Local Installation

### Requirements

- PHP 8.x
- Apache web server
- MySQL for database storage mode
- XAMPP or an equivalent local environment
- Web browser

No npm build or Composer installation is required.

### Step 1 — Clone the Repository

```bash
git clone https://github.com/mahmoudabuabdou/personal-portfolio.git
```

Access to the repository is required while it is private.

### Step 2 — Configure the Project

Place the project folder inside the XAMPP htdocs
directory.

For example:

```text
C:\xampp\htdocs\portfolio_final
```

Copy the example configuration file:

```text
database/config.example.php
```

Name the copied file:

```text
database/config.php
```

Do not overwrite an existing working configuration.

### Step 3 — Start XAMPP

Start Apache using the XAMPP Control Panel.

MySQL is not required when using the default local
file-storage development mode.

### Step 4 — Open the Website

```text
http://localhost/portfolio_final/
```

Adjust the URL if your project folder has a
different name.

### Step 5 — Create Administrator Account

Visit:

```text
http://localhost/portfolio_final/admin/setup.php
```

Create your own administrator username and password.

- Minimum password length: 12 characters
- Maximum password length: 72 bytes
- No default administrator account is included

### Step 6 — Access the Admin Dashboard

Visit:

```text
http://localhost/portfolio_final/admin/login.php
```

Use your administrator account to access the dashboard.

### Step 7 — Configure Website Content

Use Profile & Settings to configure:

- Personal information
- Profile image
- Contact details
- WhatsApp number in international digits-only format
- Social media links
- Website URL
- PDF resume

Use the other dashboard sections to manage projects,
services, skills, certificates, messages, and bilingual
website content.

The admin interface is in English.
The public website supports Arabic and English.

Submit a test message through the contact form and
verify that it appears in the dashboard inbox.

Messages are stored in the application and are not
automatically emailed.

---

## 🗄️ Database Configuration

The project supports two storage modes.

| Storage Mode | Intended Use |
|---|---|
| Local File Storage | Local development and testing |
| MySQL Database | Production deployment |

### Local File Storage

Local development data is stored in:

```text
database/local-state.php
```

This mode is restricted to local loopback requests
using a localhost hostname.

The local-state file is excluded from Git.

Important:

- Do not upload local-state.php to a public server.
- Do not use file storage as production storage.
- Local content does not automatically migrate to MySQL.
- Re-enter verified content or arrange a data migration
  before production deployment.

### MySQL Storage

Create a MySQL database and import:

```text
database/portfolio.sql
```

Open:

```text
database/config.php
```

Configure your database connection.

```php
<?php

return [
    'driver' => 'mysql',
    'host' => 'localhost',
    'name' => 'portfolio',
    'user' => 'root',
    'password' => '',
    'setup_key' => '',
];
```

These are example local settings only.

Use your actual database name and credentials.
Never use local root credentials on a public host.

Database tables use the `pf_` prefix.

The SQL schema does not use CREATE DATABASE or USE,
allowing it to be imported into a hosting-assigned
database without deleting existing legacy tables.

---

## 🌐 Production Deployment

### InfinityFree or PHP Shared Hosting

1. Create a MySQL database and database user using
   the hosting control panel.

2. Open phpMyAdmin, select the database, and import
   `database/portfolio.sql`.

3. Configure `database/config.php` with the correct
   database host, database name, username, and password.

4. Set the storage driver to `mysql`.

5. Generate a private setup key with at least
   24 characters.

```bash
php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"
```

6. Store the setup key securely in your configuration.
   Never share it or commit it to Git.

7. Upload the website files to the hosting document root,
   including the required hidden .htaccess files.

8. Ensure `assets/uploads/` is writable by PHP.

9. Do not upload the .git directory, local storage files,
   private backups, or development configuration.

10. Enable HTTPS using the hosting provider's
    supported method.

11. Visit `/admin/setup.php`, enter the setup key,
    and create the administrator account.

12. Remove the setup key from the configuration after
    successful administrator account creation.

13. Sign in through `/admin/login.php`.

14. Configure the final HTTPS website URL and verified
    profile information from the dashboard.

15. Test the contact form, message inbox, image uploads,
    CV downloads, sitemap, robots.txt, and 404 page.

16. Verify the public website using another browser.

17. Submit the sitemap to Google Search Console
    if desired. Search engine indexing is not guaranteed.

---

## 🔐 Security

The application implements the following security
measures:

- Password hashing
- PHP PDO prepared statements
- CSRF protection
- Input validation
- Honeypot spam protection
- Rate limiting
- Session regeneration
- Two-hour session inactivity expiration
- Administrator authentication
- Upload file validation
- Restricted configuration directories
- Private setup key for production initialization

### Sensitive Files

The following files must never be committed
or exposed publicly:

```text
database/config.php
database/local-state.php
.env
Private backups
Administrator credentials
Private client messages
```

A .gitignore file is included to help exclude
sensitive local files.

Review all source files before public publication.
Git exclusion rules alone do not guarantee security.

### Production Security Checks

Confirm that the following paths return HTTP 403
or 404 when accessed directly:

```text
/database/config.php
/database/portfolio.sql
/database/local-state.php
/data/ar.json
/includes/bootstrap.php
```

Apache .htaccess, rewrite rules, and header directives
must be supported by the hosting environment.

Do not publish the application if sensitive paths
are publicly accessible.

Consult the hosting documentation before modifying
security-related Apache directives.

---

## 📊 Visitor Statistics and Privacy

The administration dashboard provides approximate
website visitor statistics.

- Page views
- Daily browser-session counts

Statistics can include automated traffic.
Dates are stored in UTC.

No third-party analytics platform is required.

The application retains short-lived hashed source
keys for rate limiting.

Contact messages remain stored until they are
deleted by the administrator.

---

## 📤 File Uploads

### Supported Images

- JPEG
- PNG
- WebP

Maximum image size: 2 MB.

Maximum image dimensions: 5000 pixels in either
dimension.

Compressed WebP images are recommended for
better performance.

### Resume Upload

- Supported format: PDF
- Maximum application file size: 5 MB
- Hosting and PHP limits may also apply

Removed uploads are not automatically deleted
from physical storage.

Delete unused files manually only after verifying
that no website content references them.

---

## 🔎 SEO Configuration

After configuring the website URL, verify:

```text
/sitemap.xml
/robots.txt
```

The website supports:

- Dynamic sitemap generation
- Robots configuration
- Canonical links
- Hreflang attributes
- Custom 404 handling through Apache rewrite rules

Replace illustrative project previews with real
screenshots and add verified project information
before promoting the website.

---

## ✅ Testing and Quality Assurance

The development package has been tested for:

- PHP syntax
- JavaScript syntax
- Responsive layouts
- Arabic and English interfaces
- Dark and light themes
- Navigation and project filtering
- Local administrator account creation
- Local administrator authentication
- CSRF validation
- Contact message submission
- Message management and deletion
- CMS content updates
- Sitemap generation
- Logout functionality
- Custom 404 page

### Testing Limitations

Local storage integration was tested through
PHP HTTP requests.

Browser restrictions in the development environment
prevented direct navigation to the local PHP server.

Visual and interaction testing used rendered HTML,
local assets, and simulated fetch responses for
the contact interface.

The actual contact endpoint was tested independently.

External font downloads, live MySQL integration,
and the production hosting configuration require
additional verification.

No default credentials, test messages, fabricated
statistics, or unverified contact data are included.

This project is a development package and is not
a guarantee of production security or hosting
compatibility without further testing.

Always maintain backups before updating
a production installation.

---

## 📌 Future Improvements

- Advanced analytics dashboard
- Additional automated tests
- Improved accessibility
- Enhanced project case studies
- Additional SEO improvements
- Production security verification
- Database migration tools
- Additional performance optimization

---

## 👨‍💻 Developer

**Mahmoud Abu Abdou**

Full Stack Web Developer

Computer Systems Engineering Student
at Al-Azhar University - Gaza.

Freelance developer interested in building
responsive web applications, backend systems,
and content management platforms.

### Connect With Me

[![GitHub](https://img.shields.io/badge/GitHub-mahmoudabuabdou-181717?style=for-the-badge&logo=github)](https://github.com/mahmoudabuabdou)

[![Portfolio](https://img.shields.io/badge/Portfolio-Visit_Website-2563EB?style=for-the-badge&logo=googlechrome&logoColor=white)](https://mahmoudabuabdou.xo.je)

[![Email](https://img.shields.io/badge/Gmail-Contact_Me-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:moh.aboabdo2006@gmail.com)

---

<div align="center">

### Building today. Improving tomorrow.

Designed and developed by **Mahmoud Abu Abdou**

⭐ Thank you for visiting this repository.

</div>
