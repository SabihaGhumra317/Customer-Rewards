# BoxRewards — Customer Loyalty Rewards System

A beginner-friendly MCA Assignment 2 application built with HTML, CSS, PHP 8, vanilla JavaScript, PDO, MySQL and WAMP. Two roles: admin and customer.

## Features

- Customer registration, login, points dashboard, sealed-box code claiming, points history, rewards catalog, redemption requests and profile editing.
- Admin dashboard, product/reward CRUD (create/edit/activate), cryptographically random codes, code usage tracking, customers, approvals, refunds, reports and fraud attempt logs.
- Server-side sessions, passwords hashed with PHP, PDO prepared statements, CSRF checks, roles and transactional balance changes.

## WAMP setup (Windows)

1. Start WAMP and confirm Apache + MySQL are running. Enable `pdo_mysql` PHP extension if necessary.
2. Extract the ZIP and copy the `customer_rewards` folder into `C:\wamp64\www\` (or your WAMP `www` directory).
3. Open `http://localhost/phpmyadmin/` and import `database/customer_rewards.sql`. This creates `customer_rewards_db` and sample products/rewards.
4. If your MySQL credentials differ from root with an empty password, copy the sample below into `config/local.php` and adjust. Never commit this file.
5. Open `http://localhost/customer_rewards/setup/create_admin.php` from the same PC. The initial admin username is **sabiha**; enter your chosen password in the setup form (for this assignment, use the password you selected privately). The setup page is disabled after an admin account exists. Remove `setup/` before any public deployment.
6. Open `http://localhost/customer_rewards/login.php` and sign in as admin. Create some codes via **Admin > Generate Codes**; copy the displayed codes immediately. Register a separate customer and claim one code to test.

### config/local.php example (do NOT publish)

```php
<?php
return [
 'db_host' => '127.0.0.1',
 'db_name' => 'customer_rewards_db',
 'db_user' => 'root',
 'db_pass' => '',
 'base_url' => '/customer_rewards',
];
```

If you change the folder name, adjust `base_url`. These settings are optional if WAMP uses the defaults above.

## Verification checklist

1. Register a customer; confirm a duplicate username/email is rejected.
2. Generate two reward codes for an active product as admin; **copy them now** because only hashes are stored.
3. Log in as customer; claim one code; verify the point balance and history.
4. Claim the same code again; it should be rejected with no additional points.
5. Redeem a reward when enough points exist; verify balance decreases and request is pending.
6. Reject from admin; verify customer balance and stock are restored once only. Repeat for approval.
7. Attempt opening an admin URL as customer; verify access is denied.
8. See `tests/TEST_PLAN.md` for other tests; record actual outcomes yourself.

## Notes and limitations

- This prototype **assumes codes are concealed inside sealed boxes**. Code possession approximates proof of purchase; it is not a definitive proof and does not stop somebody with physical access from stealing the code.
- Factory staff must print/package codes offline. Codes are not recoverable from the DB; a lost code must be replaced using a new code.
- Redemption approval is recorded internally; delivering physical gifts/coupons is an **offline manual factory process**. No shipping or payment integration.
- Admin account is created once locally through a protected setup form, not seeded in SQL.
- Local WAMP is not a public hosting environment. A public GitHub repository publishes source, not a hosted working PHP site.
- For public deployment: require HTTPS, stricter IP and rate limits, server protections, audit retention limits, SMTP verification, pagination and admin password reset.

## GitHub

Exclude `config/local.php`, `.env`, logs and credentials. Suggested commits: initial structure; database schema; authentication; code claims; reward redemption; admin dashboard; testing/docs. Actual Git commits and actual AI interactions must be created/recorded during development; this ZIP cannot manufacture a legitimate history.

## Assignment files

See `ASSUMPTIONS.md`, `ARCHITECTURE.md`, `AI_LOG.md` and `tests/TEST_PLAN.md`. Update results and AI log honestly before submitting. Public repository link: _add when created_. Live demo: run on your WAMP machine.
