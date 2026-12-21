# DeshAloof Inquiry Desk — PHP + MySQL CRUD

A full-stack CRUD app for DeshAloof Productions. Clients send project inquiries through a public form, and the admin manages them in a dashboard. It replaces the "demo only" contact form on the portfolio site with one that actually stores messages.

| CRUD | Page | What it does |
|---|---|---|
| **C**reate | `inquire.php` (public), `create.php` (admin) | Save a new inquiry |
| **R**ead | `index.php`, `read.php` | List with search, status filter and pagination; single-record view |
| **U**pdate | `update.php` | Edit details or change status (New → Contacted → Booked …) |
| **D**elete | `delete.php` | POST-only delete with confirmation prompt |

**Security built in:** PDO prepared statements, output escaping, CSRF tokens, session login for the admin area, honeypot spam field, server-side validation.

## Structure
```
deshaloof-crud/
├── index.php  read.php  create.php  update.php  delete.php
├── inquire.php  login.php  logout.php
├── inc/        config, db, helpers, header, footer, form partial
├── assets/     style.css, app.js
├── sql/        deshaloof_crud.sql   ← exported database
├── certs/      ca.pem (for Aiven SSL)
└── Dockerfile  (optional deployment)
```

## 1. Run locally (XAMPP / MAMP)
1. Copy the folder into `htdocs` (XAMPP) or `htdocs` (MAMP). Start Apache and MySQL.
2. Open phpMyAdmin → create a database named `deshaloof_crud` → **Import** → choose `sql/deshaloof_crud.sql`.
3. Visit `http://localhost/deshaloof-crud/inquire.php` (public) or `login.php` (admin).
4. Default admin: `admin` / `ChangeMe123!` — change it with the `ADMIN_USER` / `ADMIN_PASSWORD` environment variables for any online deployment.

Local defaults (`inc/config.php`): host `127.0.0.1`, user `root`, empty password. MAMP uses password `root` and often port `8889`; set `DB_PASS`/`DB_PORT` or edit the defaults.

## 2. Git workflow (Step 1)
```bash
git clone https://github.com/<you>/<repo>.git && cd <repo>
git switch -c feature/crud-app
# add files, then commit in logical steps
git add inc sql && git commit -m "feat: database schema and connection"
git add create.php inquire.php inc/form.php && git commit -m "feat: create inquiries"
git add index.php read.php && git commit -m "feat: read, search and paginate"
git add update.php && git commit -m "feat: update inquiries"
git add delete.php assets && git commit -m "feat: delete with confirmation"
git push -u origin feature/crud-app
```
Open a Pull Request into `main`, review it, merge. Make commits that reflect real work as you do it.

## 3. Export the database (Step 3)
Already included at `sql/deshaloof_crud.sql`. If you change the data or schema, re-export from phpMyAdmin (Export → SQL) or:
```bash
mysqldump -u root -p deshaloof_crud > sql/deshaloof_crud.sql
```
Commit and push it.

## 4. Deploy the database — Aiven (Step 4)
1. Create a free MySQL service at aiven.io. Wait until it shows **Running**.
2. From the service overview copy **Host, Port, User, Password**, and download the **CA certificate** → save it as `certs/ca.pem`.
3. Import the SQL (the default database is `defaultdb`):
   ```bash
   mysql -h <HOST> -P <PORT> -u avnadmin -p --ssl-ca=certs/ca.pem defaultdb < sql/deshaloof_crud.sql
   ```
   (or use any MySQL client such as MySQL Workbench / DBeaver and run the file.)
4. Environment variables for the app:

| Variable | Value |
|---|---|
| `DB_HOST` | Aiven host |
| `DB_PORT` | Aiven port |
| `DB_NAME` | `defaultdb` |
| `DB_USER` / `DB_PASS` | from Aiven |
| `DB_SSL` | `true` |
| `ADMIN_USER` / `ADMIN_PASSWORD` | your own strong login |

Never commit passwords. `certs/ca.pem` is safe to commit.

## 5. Deploy the app — AWS Elastic Beanstalk (Step 4)
1. Zip the **contents** of this folder (files at the zip root, not inside a sub-folder).
2. Elastic Beanstalk → Create application → Platform **PHP** (latest) → Upload your code → the zip.
3. Do **not** add an RDS database inside Beanstalk when using Aiven.
4. Configuration → Updates, monitoring and logging → **Environment properties**: add every variable from the table above.
5. Open the environment URL: `/inquire.php` and `/login.php`. That URL is your **Live Application URL**.

Alternative PHP hosts work too; any Apache + PHP 8 host with `pdo_mysql` is fine.

### Optional: Docker / Render
```bash
docker build -t deshaloof-crud .
docker run -p 8080:80 -e DB_HOST=... -e DB_PORT=... -e DB_NAME=defaultdb -e DB_USER=... -e DB_PASS=... -e DB_SSL=true -e ADMIN_PASSWORD=... deshaloof-crud
```
On Render choose **New → Web Service → Docker**, point to the repo and add the same environment variables.

## Submission checklist
- [ ] GitHub repo link (code + `sql/deshaloof_crud.sql` + commit history + PR)
- [ ] Live application URL
- [ ] Tested online: create, read, update, delete all work against the Aiven database
- [ ] Admin password changed from the default
