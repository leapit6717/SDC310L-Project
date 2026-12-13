# Local Charm Boutique — Week 5

1. In XAMPP, start Apache and MySQL. Put these files in C:\xampp\htdocs\local-charm-boutique.
2. Open http://localhost/phpmyadmin. Create the local_charm_boutique database and import database/local_charm_boutique.sql if the Week 2 products table is missing. The Week 5 code uses the same schema.
3. Open http://localhost/local-charm-boutique/index.php. The default connection uses the local XAMPP root account with a blank password. If your settings differ, create the Git-ignored includes/database.local.php file returning a PHP array with your dsn, username, and password. Keep real credentials out of GitHub.
4. Add two Canvas Tote Bags and one Beaded Bracelet. The subtotal should be $48.50. Change the bracelet quantity to two ($61.00), then remove the tote bags ($25.00). Simulate checkout and confirm the cart empties.
5. Sample products use icons until you add the optional photos at the exact paths listed in the products table. Checkout is simulated and does not process payments or save orders.

## MVC structure

- `models/` reads the product database and manages cart state and totals.
- `views/` contains the catalog, cart, checkout confirmation, and shared page layout.
- `controllers/` handles requests, checks inputs, and passes data to the views.
- `index.php` and `cart.php` are the existing entry points.

Update the existing Week 4 project folder with these files. Keep your local database settings and existing SQL export if you already have them.

Commit the Week 5 files to the existing course repository and follow the course tagging instructions for **Phase #4**. If using GitHub Releases, use `phase-4` as the tag and **Phase #4** as the release title. Submit the URL for the tag or release as directed and upload the Week 5 Word plan separately. Verify instructor access.


## Project Summary

Local Charm Boutique is a PHP storefront that loads its product catalog from a MySQL-compatible database. Shoppers can add products to a session cart, change quantities, remove items, and see the subtotal before completing a simulated checkout. Checkout confirms the action and empties the cart.

I built the project in stages, starting with the database and page layout, then adding cart features and organizing the application into models, views, and controllers. MVC made it easier to find the code responsible for a particular task. For example, I can check the cart model when a subtotal is wrong and check the cart view when the amount needs to display differently. If I started over, I would set up XAMPP during the first week and test each feature as I added it.
