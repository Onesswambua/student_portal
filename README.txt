SETUP
1. Copy this folder to your web root (XAMPP: C:\xampp\htdocs\portal, Linux: /var/www/html/portal).
2. Import database.sql in phpMyAdmin.
3. Edit DB_USER / DB_PASS in config.php.
4. Open http://localhost/portal/ and register an account.
5. Make yourself admin:  UPDATE students SET role='admin' WHERE email='you@example.com';
6. Deployment: upload via FTP/SFTP, create the DB on the host, update config.php, enable HTTPS.
