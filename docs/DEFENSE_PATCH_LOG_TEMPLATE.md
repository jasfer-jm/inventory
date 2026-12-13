# Defense & Patch Log

| # | Date/Time (from security log) | Attacker IP | Attack detected (log line) | Root cause | Fix applied (file / commit) | Verified? |
|---|-------------------------------|-------------|----------------------------|------------|-----------------------------|-----------|
| 1 |                               |             |                            |            |                             |           |

## How to collect evidence
- Open `/admin` (security log panel) or the file `storage/logs/security-YYYY-MM-DD.log`
- Search for: `Failed login attempt`, `Role check failed`, `HTTP 403`, `HTTP 419`, `HTTP 429`,
  `Rejected file upload`, `Suspicious search input`, `Suspicious input in field`
- Screenshot the log lines and paste them in the table above.
