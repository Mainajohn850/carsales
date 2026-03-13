SecondHand Marketplace - Basic PHP + MySQL scaffold
--------------------------------------------------
How to run locally (XAMPP / PHP & MySQL):
1. Copy the project folder into your XAMPP htdocs (or use /var/www/html for Linux).
2. Create a MySQL database, e.g. `secondhand`.
3. Import the SQL schema from `sql/schema.sql` into the database.
4. Update `db.php` with your DB credentials.
5. Start Apache and MySQL, then open `http://localhost/secondhand_marketplace/index.php`.
6. Ensure the `uploads/` folder is writable by the web server.
7. This is a basic scaffold intended for learning and extension. Do not use in production without security hardening.

What's included:
- User registration & login (passwords hashed using password_hash)
- Post an item with one photo
- View items with search and simple filters
- My Listings page
- Basic responsive layout using Bootstrap CDN (internet required for icons/CSS)
