# LoanApp

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-7.3-000000?logo=symfony)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?logo=postgresql&logoColor=white)
![Status](https://img.shields.io/badge/status-work_in_progress-orange)

**A loan management back office: take a customer's application, work out what they can afford, and manage the loan and repayments.**

Built with Symfony and PostgreSQL. Administrators handle customers, loan applications, loans and payments from an EasyAdmin dashboard.

> **Status: work in progress.** Customer management, application intake, and the affordability review are done. Approval, loan creation, repayments and tests are next. Everything unfinished is listed under [Known limitations](#known-limitations) and the [Roadmap](#roadmap).

![Admin dashboard](docs/screenshots/admin-dashboard.png)

## What it does

A loan officer opens a submitted application and immediately sees what the customer earns, what they spend, and what they can realistically afford to repay.

```mermaid
flowchart LR
    A[Customer profile<br/>income, expenses, address] --> B[Loan application<br/>SUBMITTED]
    B --> C[Affordability review<br/>UNDER_REVIEW]
    C --> D{{Approve / Decline<br/>planned}}
    D --> E[Loan created<br/>planned]
    E --> F[Repayments and balance<br/>planned]
```

Solid boxes are built; the diamond and everything after it are on the roadmap.

## Highlights

- **Affordability assessment.** Calculates monthly income, total expenses and disposable income, then shows 30%, 40% and 50% scenarios so the reviewer can judge how much repayment is sensible.
- **Applications are separate from loans.** An application is a request, a loan is a commitment. Keeping them as different entities means a declined application never pollutes loan data, and approval becomes one explicit step.
- **Explicit status workflow.** Applications move through defined states (`SUBMITTED` → `UNDER_REVIEW`), with approval and decline to follow.
- **Customer profile completeness checks.** Addresses, employment details and monthly expenses are captured so reviews rest on complete data.
- **Security.** Registration, email verification, a custom Symfony authenticator, and a role hierarchy for users, admins and super admins.
- **Reproducible setup.** Dockerised PostgreSQL 16, Doctrine Migrations, and fixtures for demo data.

## Screenshots

| Login | Customers |
|---|---|
| ![Login page](docs/screenshots/login.png) | ![Customers list](docs/screenshots/customers.png) |

| Loan details | Reports |
|---|---|
| ![Loan details](docs/screenshots/loan-details.png) | ![Reports page](docs/screenshots/reports.png) |

> The reports page currently mixes live and demonstration figures. See [Known limitations](#known-limitations).

## Tech stack

| Area | Technology |
|---|---|
| Language and framework | PHP 8.2+, Symfony 7.3 |
| Persistence | Doctrine ORM, Doctrine Migrations, Doctrine Fixtures |
| Database | PostgreSQL 16 (Docker Compose) |
| Admin UI | EasyAdmin 4 |
| Front end | Twig, Chart.js |

## Quick start

**You need:** PHP 8.2+, Composer, Docker.

```bash
git clone https://github.com/NeoMudau/LoanApp.git
cd LoanApp

docker compose up -d                              # PostgreSQL on localhost:5434
composer install
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load            # demo data
symfony serve                                     # or: php -S localhost:8000 -t public
```

Open <http://localhost:8000/login>.

<details>
<summary>Local database details and notes</summary>

- Development database: `loanshark_db`, user `loan`, password `loan1234`, port `5434`. **Local development only. Never reuse these credentials anywhere real.**
- Do not use `doctrine:schema:create` in place of migrations. Migration coverage for the full schema is still being verified.
- Verification emails are not sent in the default development setup.

</details>

### Demo access

Demo accounts are created by the fixtures. <!-- TODO: add a demo admin email and password here, dev-only, so reviewers can log in without reading the fixture code. -->

## Known limitations

Honest list of what is not finished yet:

- Application approval and decline are not implemented, so approved applications do not yet become loans.
- Loan calculations (interest, total payback, monthly instalment) are incomplete.
- Repayment processing and automatic balance updates are not finished.
- Some dashboard and report figures are static demonstration data rather than live database records.
- Scheduled calculations such as debt accumulation run at accelerated intervals in development instead of monthly.
- Migrations need verifying against all entities and relationships.
- No automated tests yet.

## Roadmap

**Done**

- [x] Customer management, history notes and archiving
- [x] Addresses, employment details and monthly expenses
- [x] Profile completion checks
- [x] Loan application submission
- [x] Admin application list and review page
- [x] Disposable income calculation and 30/40/50% scenarios
- [x] `SUBMITTED` → `UNDER_REVIEW` workflow
- [x] Registration, email verification, login and roles

**Next**

- [ ] Approve and decline workflow
- [ ] Create loans from approved applications
- [ ] Loan calculation service (interest, total payback, instalment)
- [ ] Repayment schedule and balance updates
- [ ] Overdue loan detection
- [ ] Reports from live data
- [ ] Borrower area
- [ ] Complete migrations
- [ ] PHPUnit tests and a GitHub Actions workflow

## Tests

Not yet implemented. PHPUnit tests and a CI workflow are the next engineering priority after the approval workflow.

## About

Built by **Neo Mudau**, as a hands-on project to practise Symfony, Doctrine and relational modelling on a realistic business domain.

<!-- TODO: add LinkedIn or portfolio link and a contact email. -->
