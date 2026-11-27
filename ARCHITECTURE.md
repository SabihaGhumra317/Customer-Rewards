# Architecture and decisions

## Stack
- **HTML/CSS/vanilla JS** for simple responsive web interfaces without build tools.
- **Core PHP 8** for server-side routing, sessions and form actions on WAMP.
- **PDO + MySQL/InnoDB** for parameterized queries, constraints, row locks, and atomic point transactions.
- **WAMP** for reproducible local Apache/PHP/MySQL execution.

## Architecture diagram

```mermaid
flowchart TD
  A[Customer browser] --> C[Apache / PHP pages]
  B[Admin browser] --> C
  C --> D[Auth, CSRF, role checks]
  D --> E[Rewards and code claim services]
  E --> F[(MySQL / InnoDB)]
  F --> G[Users, products, codes, points, redemptions, logs]
```

## Data relationships
- `users` 1-to-many `product_codes` through `claimed_by`.
- `products` 1-to-many `product_codes`.
- `users` 1-to-many `reward_transactions` and `code_attempt_logs`.
- `users` and `rewards` 1-to-many `reward_redemptions`.
- `reward_transactions.reference_id` refers logically to `product_codes.id` when earning or `reward_redemptions.id` when redeeming/refunding.

## Security and consistency
- Login regenerates session IDs; requests require CSRF tokens; role authorization is server-side.
- Passwords use PHP's default adaptive hash.
- Codes are 64-bit cryptographically random hex, prefixed `BOX-`; DB stores SHA-256 and last 4 chars only. Unique index prevents collisions. Greater entropy is advisable for very large real deployments.
- Code claim locks `product_codes` row, marks used, credits points and writes transaction atomically. Logs failed attempts separately.
- Redemption locks reward stock, atomically subtracts points if sufficient, stores request and ledger entry. Rejection locks request and refunds balance/stock once.
- Admin edits do not change already recorded reward transactions. HTTPS and stronger anti-abuse are required beyond localhost.

## Business flow

```mermaid
flowchart TD
  A[Customer enters hidden code] --> B{Code valid, unused and product active?}
  B -->|No| C[Reject and log attempt]
  B -->|Yes| D[Lock code and award points atomically]
  D --> E[Customer requests reward]
  E --> F{Sufficient balance and stock?}
  F -->|No| G[Reject request]
  F -->|Yes| H[Reserve points/stock; pending approval]
  H --> I{Admin decision}
  I -->|Approve| J[Mark approved; fulfill offline]
  I -->|Reject| K[Restore points and stock once]
```
