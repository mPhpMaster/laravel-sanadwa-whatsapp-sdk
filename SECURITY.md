# Security Policy

## Supported Versions

Security updates are provided for the current minor release line only.

| Version | Supported          |
| ------- | ------------------ |
| 0.3.x   | :white_check_mark: |
| < 0.3   | :x:                |

## Reporting a Vulnerability

**Do not report security vulnerabilities through public GitHub issues, discussions, or pull requests.**

Report them privately using one of the following channels:

1. **GitHub private vulnerability reporting** (preferred): open a private advisory from the repository Security tab, or go to [Report a vulnerability](https://github.com/mPhpMaster/laravel-sanadwa-whatsapp-sdk/security/advisories/new).
2. **Email:** [mphpmaster@gmail.com](mailto:mphpmaster@gmail.com) with the subject `[SECURITY] laravel-sanadwa-whatsapp-sdk`.

Please include:

- Affected version, tag, or commit SHA
- A description of the issue and why it is security-sensitive
- Steps to reproduce or a proof of concept
- Potential impact
- Any suggested mitigations or fixes

You can expect an acknowledgment within 3 business days. After that we will assess the report, confirm impact, and coordinate a fix and disclosure timing with you when appropriate. Validated issues may be published as a GitHub Security Advisory once a patched release is ready.

Please do not disclose the issue publicly until a fix has been released, or we have agreed that public disclosure is appropriate.

## Scope

Reports against this SDK are in scope when they affect, for example:

- Bypass or weakening of webhook HMAC-SHA256 verification (`X-Sanad-Signature`)
- Timing or comparison issues around signature checks
- Leakage of `apiKey`, `SANAD_API_KEY`, `SANAD_WEBHOOK_SECRET`, or other credentials through logs, exceptions, or error bodies
- Server-side request forgery or unexpected request routing via `baseUrl`
- Denial-of-service through crafted webhook JSON (including excessive nesting)

Out of scope:

- Vulnerabilities in the SANAD Public API, Meta, or WhatsApp itself
- Issues that require a leaked API key or webhook secret already in the attacker's possession
- Application-level misconfiguration (for example skipping webhook verification, logging raw secrets, or using a public webhook endpoint without a secret)

## Handling Secrets

- Store `SANAD_API_KEY` and `SANAD_WEBHOOK_SECRET` in environment variables or a secrets manager. Never commit them.
- Verify webhooks with `Webhooks::verify()` (or the Laravel facade) against the **raw request body bytes**. Do not decode and re-encode the body before verification.
- Treat `X-Sanad-Delivery-Id` as the canonical dedupe key so handlers are at-most-once.
- Do not log API keys, webhook secrets, or full signed payloads in production.
