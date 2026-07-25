# Security status

DocuRoute is a legacy workflow prototype, not a production-ready document system. Run it only on an isolated local machine with synthetic data.

## Known limitations

- Passwords are stored and compared as plaintext values.
- State-changing forms do not include CSRF tokens.
- Upload handling does not enforce an allowlist, content inspection, or robust size limits.
- Uploaded documents and the SQLite database use paths beneath the application directory.
- Several error paths expose implementation details.
- Front-end libraries are loaded from third-party CDNs without subresource-integrity metadata.

These are documented limitations, not assurances that every security issue has been identified.

## Before any deployment

1. Migrate passwords to `password_hash()` and verify them with `password_verify()`.
2. Require authorization and CSRF protection on every endpoint and mutation.
3. Move the database and uploaded documents outside the web root.
4. Validate upload type, extension, content, size, and generated storage name.
5. Set secure session-cookie attributes and regenerate the session identifier at login.
6. Validate every identifier against the authenticated user's permissions.
7. Replace detailed client-facing errors with server-side logging.
8. Pin and integrity-check browser dependencies or serve vetted local copies.
9. Add automated security, integration, and authorization tests.

## Credential handling

SMTP settings are read from process environment variables. Do not place secrets in source files, tracked configuration, the SQLite schema, issues, or logs.

Treat every committed or otherwise exposed credential as compromised. Revoke or rotate it immediately; deleting the value from a later revision is not sufficient.
