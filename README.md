# Local Charm Boutique — Week 4

1. In XAMPP, start Apache and MySQL. Put these files in C:\xampp\htdocs\local-charm-boutique.
2. Open http://localhost/phpmyadmin. Create the local_charm_boutique database and import database/local_charm_boutique.sql if the Week 2 products table is missing. The Week 4 code uses the same schema.
3. Open http://localhost/local-charm-boutique/index.php. The default connection uses the local XAMPP root account with a blank password. If your settings differ, create the Git-ignored includes/database.local.php file returning a PHP array with your dsn, username, and password. Keep real credentials out of GitHub.
4. Add two Canvas Tote Bags and one Beaded Bracelet. The subtotal should be $48.50. Change the bracelet quantity to two ($61.00), then remove the tote bags ($25.00). Simulate checkout and confirm the cart empties.
5. Sample products use icons until you add the optional photos at the exact paths listed in the products table. Checkout is simulated and does not process payments or save orders.

## MVC structure

- `models/` reads the product database and manages cart state and totals.
- `views/` contains the catalog, cart, checkout confirmation, and shared page layout.
- `controllers/` handles requests, checks inputs, and passes data to the views.
- `index.php` and `cart.php` are the existing entry points.

When replacing Week 3, remove the old includes/database.php, includes/header.php, and includes/footer.php files. Keep any local database settings file and previous SQL export from your own setup.

Commit the Week 4 files to the existing course repository and follow the course tagging instructions for **Phase #3**. If using GitHub Releases, use `phase-3` as the tag and **Phase #3** as the release title. Submit the URL for the tag or release as directed and upload the Week 4 Word plan separately. Verify instructor access.
