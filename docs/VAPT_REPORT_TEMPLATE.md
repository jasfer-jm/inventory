# VAPT Report

**Tester group:** ____________  **Target group / URL:** ____________
**Testing window:** ____________  **Scope:** assigned staging app only, no DoS / no data deletion

## Summary
| # | Title | Severity | Status |
|---|-------|----------|--------|
| 1 |       |          |        |

## Finding 1 — <title>
- **Severity:** Critical / High / Medium / Low / Info (CVSS: ___)
- **Category (OWASP):** e.g. A01 Broken Access Control
- **Affected URL / parameter:**
- **Description:**
- **Steps to reproduce:**
  1.
  2.
- **Proof of Concept:** (screenshot / log / request-response)
- **Impact:**
- **Recommended fix:**

## Test checklist
- [ ] IDOR on /items/{id} (view / edit / delete / attachment)
- [ ] Admin pages reachable by standard user (/admin)
- [ ] Register with role=admin (mass assignment)
- [ ] SQL injection in search (q, status)
- [ ] Stored / reflected XSS (item fields, search box)
- [ ] File upload bypass (.php, double extension, MIME mismatch, oversize)
- [ ] CSRF on state-changing forms
- [ ] Login rate limiting
- [ ] Weak password accepted
- [ ] Debug page / stack trace exposure, /.env, /storage
- [ ] Cookie flags (HttpOnly, Secure, SameSite), security headers
