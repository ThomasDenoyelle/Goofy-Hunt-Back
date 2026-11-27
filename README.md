# SAE 5.01 - Treasure Hunt (Backend & Web App)

A Symfony 8.1 web application (Symfony + Twig) and REST API (powered by API Platform) designed for creating and managing interactive treasure hunts as a team.

## Authors

| Name | Login |
| :--- | :--- |
| Betry Eliott | `betr0003` |
| Denoyelle Thomas | `deno0021` |
| Lor Anthony | `lor0041` |
| Lyfoung Constantin | `lyfo0002` |
| Gerardin Raphaël | `gera0109` |

---

## Tech Stack & Prerequisites

Before installing the project, ensure your environment meets the following requirements:
* **PHP**: `>= 8.4` (with `ctype` and `iconv` extensions)
* **Composer**: Latest version
* **Symfony CLI**: Required to run the local development server
* **Docker & Docker Compose**: Required for the database and mailer services

---

## Installation

1. **Clone the repository:**
   ```bash
   git clone https://iut-info.univ-reims.fr/gitlab/lor0041/sae5-01-back.git
   cd sae5-01-back
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```
3. **Start Docker containers (Database & Mailer):**
   ```bash
   docker compose up -d
   ```

4. **Generate JWT authentication keypair (Required for using the api):**
   ```bash
   composer jwt
   ```

7. **Initialize the database and load fixtures:**
   ```bash
   composer db
   ```

7. **Start the local web server and Tailwind watcher:**
   ```bash
   composer start
   ```

---

## Composer Scripts

### Main & Environment Scripts
| Command | Description                                                                                                                   |
| :--- |:------------------------------------------------------------------------------------------------------------------------------|
| `composer start` | Stops any running Symfony server, starts a new server without TLS, and watches/compiles Tailwind CSS assets.                  |
| `composer db` | Drops the existing database, creates a fresh one, executes all Doctrine migrations, and loads the data fixtures.              |
| `composer jwt` | Generates (or overwrites) the public/private SSL keypair required for JWT authentication (`lexik/jwt-authentication-bundle`). |

### Quality Assurance & Test Scripts
| Command | Description |
| :--- | :--- |
| `composer test` | **Full suite:** Sequentially runs `test:csfixer`, `test:twigcs`, `test:yaml`, `test:phpstan`, and `test:codeception`. |
| `composer test:csfixer` | Checks PHP code style compliance using PHP CS Fixer (`--dry-run`). |
| `composer test:twigcs` | Lints Twig templates for coding standard violations using Twig CS Fixer. |
| `composer test:yaml` | Validates syntax across all YAML configuration files in `config/`. |
| `composer test:phpstan` | Generates Codeception tester classes and runs PHPStan static analysis. |
| `composer test:codeception` | Cleans previous builds, resets the SQLite test database (`var/data_test.db`), and runs Codeception functional/unit test suites. |

### Code Formatting & Fix Scripts
| Command | Description |
| :--- | :--- |
| `composer fix` | **Full fixer:** Sequentially runs `fix:csfixer`, `fix:twigcs`, and `fix:phpstan`. |
| `composer fix:csfixer` | Automatically fixes PHP coding style issues using PHP CS Fixer. |
| `composer fix:twigcs` | Automatically fixes formatting issues in Twig templates. |
| `composer fix:phpstan` | Runs PHPStan static analysis to verify remaining type or logic errors. |

---

## Default Test Accounts

Once the fixtures are loaded (`composer db`), you can log in using the following credentials:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Standard User** | `user@user.com` | `test` |
| **Administrator** | `admin@admin.com` | `test` |

---

## Application Features

Once authenticated, users have access to the following features:

* **Profile Management:** Update personal information (first name, last name, email, password) and upload a custom profile avatar.
* **User Directory (*Utilisateurs*):** Browse, search, and view detailed profiles of registered users.
* **Team Management (*Équipes*):**
    * Browse and search existing teams.
    * Create a new team or join an existing one.
    * Delete a team (available exclusively to the team owner).
* **Treasure Hunt Creation:** Team members can design and publish custom treasure hunts featuring multiple riddle types:
    * Multiple-choice questions (MCQ)
    * Free text-field riddles
    * QR Code scanning riddles
* **Administration & API:** Back-office management via EasyAdmin and RESTful endpoints exposed via API Platform secured with JWT & refresh tokens.



## Link for the production application

**Back** : http://10.31.32.65:8000

**Front** : http://10.31.32.65

**Mailpit** (pour le mail de vérification) : http://10.31.32.65:8025
