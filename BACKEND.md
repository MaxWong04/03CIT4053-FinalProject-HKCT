# PHP and XML backend

The site uses PHP with XML files as its data store; it does not use MySQL.

## Run locally

- Use PHP 8.0 or later with the SimpleXML extension enabled.
- Serve this directory through XAMPP/Apache or run `php -S 127.0.0.1:8000` from this directory.
- Ensure the PHP process can write to `data/`. The `data/.htaccess` file blocks direct requests to the XML files on Apache.

## XML data

- `data/events.xml` is the event catalogue rendered on the home, listing, and detail pages.
- `data/members.xml` stores registration details and password hashes.
- `data/inquiries.xml` stores contact form submissions.
- `data/reservations.xml` stores event reservations.
- `data/recovery-requests.xml` stores account recovery requests.

Writes are serialized with a file lock and saved through a temporary file before replacement. Member passwords are hashed with PHP's `password_hash`; registration and login forms use session-backed CSRF tokens. Do not expose the XML files on a production server; store them outside the public web root and configure an actual mail/reset-token service before offering password recovery to real users.
