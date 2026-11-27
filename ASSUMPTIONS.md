# Assumptions and rationale

1. **Factory sells sealed physical boxes**: necessary to attach individual codes and limit casual visibility before purchase.
2. **One unique secret code per box**: simple purchase proxy the assignment allows; does not guarantee a receipt or prove actual purchase.
3. **Customer registers before claiming**: permits auditable assignment of points and redemption history.
4. **Each code is claimable once globally**: prevents repeated rewards from the same box.
5. **Product determines points at claim time**: a small factory owner can change point values centrally. Changing points before claim also affects unclaimed boxes; a production system could snapshot points when codes are created.
6. **Rewards have fixed costs and limited stock**: supports basic loyalty gifts without payments.
7. **Points are deducted at request time, returned on rejection**: reserves the points; stock is reserved similarly and restored on rejection.
8. **Approvals are administrative only**: gift shipping/voucher dispatch takes place offline outside this prototype.
9. **No expiration dates for codes or reward points**: requirements do not specify them; simplifies class demonstration.
10. **Single initial admin**: established by localhost-only setup; additional admin lifecycle is outside prototype scope.
11. **English UI and single local factory**: no localization or multi-tenant features requested.
12. **Local WAMP demo**: a hosted deployment is optional if available; repository source stays public.
13. **Code guessing limits**: after 10 invalid or reused attempts in 15 minutes per account, claims are blocked. This is only basic protection and would need IP/device limits for internet use.
