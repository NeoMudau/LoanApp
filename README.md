# LoanApp

A back office for a small lender. It takes a loan application, works out what the customer can realistically afford, and keeps every loan's balance moving forward month by month. Symfony 7.3, PostgreSQL 16, EasyAdmin.

This is a work in progress. Customer management, applications, the affordability review and the monthly rollover are built. Approving an application and turning it into a loan automatically is not, and test coverage is thin so far. The [full list](#whats-not-done-yet) is below.

![Admin dashboard](docs/screenshots/admin-dashboard.png)

## LIVE DEMO

[![LoanApp walkthrough on YouTube](docs/screenshots/homepage.png)](https://youtu.be/cIkaVLpdMxM)

A short walkthrough: applying for a loan, reviewing it as an admin, and the monthly rollover.

## How it fits together

A customer registers, completes their profile (employment, salary, monthly expenses) and applies for a loan. An admin opens the application and sees the affordability numbers next to the customer's details. Loans and payments are managed from the admin dashboard, and a scheduled job rolls every open loan forward each month.

```mermaid
flowchart LR
    A[Customer profile] --> B[Loan application]
    B --> C[Admin review<br/>SUBMITTED to UNDER_REVIEW]
    C -. not built .-> D[Approve or decline]
    D -. not built .-> E[Loan]
    E --> F[Payments]
    F --> G[Monthly rollover]
```

Dotted arrows are the gap. Today an admin creates the loan by hand once an application looks fine.

## Three things worth reading in the code

**Applications and loans are separate tables.** An application is a request and a loan is a commitment, so a declined application never touches loan data. The cost is one extra step when approving, which is the step I haven't built yet.

**The affordability check is one small service.** `LoanAffordabilityService` takes salary minus total monthly expenses to get disposable income (never negative when sizing repayments), then shows 30%, 40% and 50% of it as a monthly repayment and as total capacity over the requested term. It has no framework dependencies, so it is the first thing I plan to unit test.

**The monthly rollover handles three cases.** `Loan::rolloverMonth()` compares what the customer paid that month with that month's interest:

- Paid less than the interest: the shortfall is added to the principal and the loan is extended a month.
- Paid exactly the interest: the balance holds and the loan is extended.
- Paid more: the extra comes off the principal. If it clears the loan, the loan closes and any overpayment is flagged as a refund.

It skips loans already processed this month, so running it twice doesn't charge twice. In development the schedule fires every minute so the behaviour is easy to watch. The real monthly cron (`0 0 1 * *`) is in `LoanRolloverSchedule.php`, commented out.

## Screenshots

| Login | Customers |
|---|---|
| ![Login page](docs/screenshots/login.png) | ![Customers list](docs/screenshots/customers.png) |

| Loan details | Reports |
|---|---|
| ![Loan details](docs/screenshots/loan-details.png) | ![Reports page](docs/screenshots/reports.png) |

## Run it locally

You need PHP 8.2+, Composer and Docker.

```bash
git clone https://github.com/NeoMudau/LoanApp.git
cd LoanApp

docker compose up -d --wait                          # PostgreSQL on localhost:5434
composer install
php bin/console tailwind:build               # builds the CSS (not committed)
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load        # demo accounts (if it says it will purge say yes)
symfony serve                                 # or: php -S localhost:8000 -t public
```

Then open <http://localhost:8000/login>.

Demo logins, created by the fixtures (development only):

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | admin1234 |
| Super admin | superadmin@gmail.com | admin1234 |

The local database is `loanshark_db` with user `loan` and password `loan1234`. These are throwaway development credentials. Email goes to Mailpit, which `docker compose up` also starts. After registering a customer account, read the verification email at <http://localhost:8025>.

## What's built

- Customers with addresses, employment details, monthly expenses, history notes and archiving
- Registration with email verification, login, and a role hierarchy (user, admin, super admin)
- Applicant area: complete a profile, apply for a loan, see your own loans
- Admin area (EasyAdmin 4): customers, loans, payments, history, archived customers, users, plus a custom application list and review page
- Affordability review and the `SUBMITTED` to `UNDER_REVIEW` step
- Monthly rollover through Symfony Scheduler and Messenger, plus a console command, `app:loan:rollover`
- Reports with Chart.js, and a public site (home, contact, careers, loan terms)

## What's not done yet

- Approve and decline, and creating the loan from an approved application
- Calculating interest, total payback and instalments for a new loan. Today those figures are entered by the admin.
- Parts of the dashboard and reports still show demonstration figures instead of live queries
- Thin test coverage. PHPUnit checks that private routes redirect anonymous visitors to the login page. The affordability maths and the rollover have no tests yet; a manual console command, `app:test-loan-affordability`, is the only check on the affordability maths.
- No CI

Next up: the approval workflow, then PHPUnit tests for the affordability service and the rollover cases, then a GitHub Actions run.

## Built with

PHP 8.2, Symfony 7.3, Doctrine ORM and Migrations, PostgreSQL 16 in Docker Compose, EasyAdmin 4, Twig, Tailwind, Chart.js (Symfony UX), Symfony Scheduler and Messenger.

## About

I'm Neo Mudau. I built this to work through a real business problem in Symfony: modelling money, state changes over time, and an admin workflow.

## Connect

- **LinkedIn:** [linkedin.com/in/codecraftedneo](https://linkedin.com/in/codecraftedneo)
- **GitHub:** [github.com/NeoMudau](https://github.com/NeoMudau)
- **Portfolio:** [neomudau.github.io/neo_mudau-portfolio](https://neomudau.github.io/neo_mudau-portfolio)

<!-- TODO: add LinkedIn or portfolio link and contact email. -->
