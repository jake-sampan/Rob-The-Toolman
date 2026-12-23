# Rob The Toolman

WordPress theme and product data for Rob The Tool Man. No WooCommerce: every product is a normal page, and customers order by phone or email.

- `theme/rob-the-toolman`: the theme. No build step.
- `data/products.csv`: the 16 products, used once by the import to make their pages.
- `data/images`, `data/pages`: product photos, logo and policy pages.
- `bin`: sets up the local copy and imports the pages.

## Run it locally

Needs Docker.

    docker compose up -d
    docker compose run --rm cli /project-bin/setup.sh

Open http://localhost:8088. The admin login is `admin` / `admin` and only works on your machine.
In Git Bash, put `MSYS_NO_PATHCONV=1` before the second command.

## Edit a product

Pages > open the product.

- Description: edit the page text.
- Photos: edit the gallery at the top of the page. The first gallery becomes the photo panel.
- Card photo: the page's featured image. Ladder-only cards use the plain shots in `assets/img/size-4.webp`, `size-5.webp` and `size-6.webp`.
- Price, group and specs: the "Product details" box below the text (open the "Meta Boxes" bar at the bottom of the editor).

To add a product: new page, set Parent to "Products" and Template to "Product", save, then reload to see the details box. Order within a group follows the page's Order number.

## Public preview

https://jake-sampan.github.io/Rob-The-Toolman/ is a plain HTML snapshot of the local site, without search. It is served from the `gh-pages` branch and does not update by itself.

To refresh it, start the local site, run `python bin/preview.py <empty folder>`, and push that folder's contents to `gh-pages`.

## Put it on the existing site

Try this on a staging copy first, and take a backup. Finish or export any open WooCommerce orders before you start.

1. Build the zip: `git archive --format=zip -o rob-the-toolman.zip HEAD:theme`
2. Deactivate WooCommerce. Do not delete it yet: its orders and products stay in the database.
3. Appearance > Themes > Add New > Upload Theme: upload the zip and activate it.
4. Copy `bin` and `data` to the server, outside the public folder, and run `wp eval-file bin/import.php data --user=<admin>`. It makes the product pages at their old `/product/...` addresses and reuses photos already in the media library. It also resets the Shop, Contact and policy pages to the versions in `data/pages`.
5. Move the old Cart, Checkout and My account pages to the trash. Their addresses then go to the shop page.

The moving ladder is drawn in `parts/scene.php` (1 unit = 1 cm) and moved by `assets/ladder.js`, using each ladder's own lengths. The advice for each job is in `front-page.php` (home), `page-contact.php` (contact) and `product.php` (ladder pages). Phone, email and address are at the top of `functions.php`.
