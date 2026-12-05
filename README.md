# Laravel Two-Server Incident Logbook (DevOps Lab)

A multi-server deployment of a Laravel Incident & Deployment Logbook across two Ubuntu 24.04 LTS AWS EC2 instances (`app-vm` and `db-vm`), automated via GitHub Actions and backed by scheduled verified MySQL dumps with a tested restore drill.

## Architecture

- **Application VM (`app-vm`)**: Ubuntu 24.04 LTS running Nginx, PHP 8.5-FPM, and Laravel (`172.31.6.34` private / `16.16.198.243` public).
- **Database VM (`db-vm`)**: Ubuntu 24.04 LTS running MySQL (`172.31.5.60` private / `13.53.186.98` public), restricting port `3306` to `app-vm`'s private IP.
- **Domain & Routing**: `bashirkhan.duckdns.org` routes to `app-vm` via Nginx; direct bare-IP requests are rejected.
- **CI/CD Pipeline**: GitHub Actions (`.github/workflows/deploy.yml`) runs a PHP syntax check (`php -l`) on push to `main` and deploys via SSH.
- **Backups & Recovery**: Daily scheduled `mysqldump` backups compressed as `.sql.gz` in `/var/backups/mysql` on `db-vm`, verified with `gzip -t` and non-empty size checks, with 7-day retention and tested disaster recovery.

## Key Endpoints & Checks

- Application UI: `http://bashirkhan.duckdns.org`
- Health check: `http://bashirkhan.duckdns.org/health` (`200 OK` after verifying database connectivity)
