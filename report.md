# Deployment, CI/CD & Disaster Recovery Report

## 1. Two-Tier Server Setup & Security
- **Web Tier (`app-vm`)**: Configured Nginx virtual host for `bashirkhan.duckdns.org`, blocked bare IP access, secured `.env` file permissions (`600`), and verified `/health` returning `200 OK` with active database connectivity.
- **Database Tier (`db-vm`)**: Provisioned MySQL (`logbook_db`), restricted TCP port `3306` in the security group / firewall to `app-vm`'s private IP (`172.31.6.34`), configured restricted application user credentials, migrated data from `app-vm`, and stopped/disabled local MySQL on `app-vm`.

## 2. GitHub Actions CI/CD & Rollout Verification
- Configured SSH deploy authentication and repository secrets (`APP_VM_HOST`, `APP_VM_USER`, `APP_VM_SSH_KEY`).
- Executed automated deployments on `push` to `main`, including schema updates (`environment` column via Laravel migration).
- **Broken Update Test**: Added `php -l` syntax validation to the workflow, pushed an intentional PHP syntax error to verify pipeline failure (`red`), and restored valid syntax via Git to verify recovery (`green`).

## 3. Scheduled Verified Backups & Disaster Drill
- Created `/usr/local/bin/backup-logbook.sh` and `/etc/logbook-backup.env` (`chmod 600`) on `db-vm`, scheduled via `cron` to write compressed dumps to `/var/backups/mysql`, verify integrity (`gzip -t` and non-empty byte check), and prune files older than 7 days.
- **Disaster Drill**: Dropped the `incidents` table in `logbook_db`, restored from the latest `.sql.gz` backup (`gunzip -c ... | sudo mysql logbook_db`), and confirmed `incidents` table existence and row count (`1`) were restored.

## 4. Reflection & Lessons Learned
- Keeping database traffic strictly over private VPC IPs (`172.31.6.34` to `172.31.5.60`) and locking `.env` / credential files prevents accidental exposure.
- Catching syntax errors early in CI (`php -l`) prevents broken code from reaching production servers.
- Unverified backups give false confidence—checking file size and `gzip -t` plus running a real drop-and-restore drill proves recovery works.
