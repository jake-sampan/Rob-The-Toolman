# Rob The Toolman

WooCommerce theme and product data for Rob The Tool Man.

- `theme/rob-the-toolman`: the theme. No build step.
- `data/products.csv`: all 16 shop products, for a new WooCommerce store.
- `data/live-site-update.csv`: categories and specs for the products already on robthetoolman.com.
- `data/images`, `data/pages`: product photos, logo and policy pages.
- `bin`: sets up the local copy.

## Run it locally

Needs Docker.

    docker compose up -d
    docker compose run --rm cli /project-bin/setup.sh

Open http://localhost:8088. The admin login is `admin` / `admin` and only works on your machine.
In Git Bash, put `MSYS_NO_PATHCONV=1` before the second command.

## Put it on the existing site

Try this on a staging copy first, and take a backup.

1. Build the zip: `git archive --format=zip -o rob-the-toolman.zip HEAD:theme`
2. Products > All Products > Import: upload `data/live-site-update.csv` and tick "Existing products that match by ID or SKU will be updated". It adds categories and specs. Prices, photos and descriptions are left alone.
3. Appearance > Themes > Add New > Upload Theme: upload the zip and activate it.

The job picker on the home page is drawn in `assets/scene.svg` (1 unit = 1 cm) and moved by `assets/home.js`; its poses and the advice for each job are at the top of `home.js` and `front-page.php`. The home page reads its ladders from the "Ladders" and "DIY packages" categories and their "Steps" and length attributes, so change prices and specs in WooCommerce, not in the theme. The home page wording is in `front-page.php`; phone, email and address are at the top of `functions.php`.
