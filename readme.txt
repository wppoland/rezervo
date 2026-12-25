=== Rezervo - Pre-Orders for WooCommerce ===
Contributors: motylanogha
Tags: woocommerce, preorder, pre-order, backorder, out of stock
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.1.14
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let customers pre-order upcoming or out-of-stock WooCommerce products with a custom add-to-cart button.

== Description ==

Rezervo lets you sell WooCommerce products before they are in stock. Tick a box
on the product and it stays purchasable even when its stock status is out of
stock, so a customer can reserve an upcoming release or a restock instead of
landing on a dead "out of stock" page.

On the storefront, pre-order products get a custom add-to-cart label (for example
"Pre-order now"), and each pre-order line is flagged in the cart and copied onto
the order, so you can tell pre-orders apart when you pack and ship.

= Documentation and links =

* **Documentation**: [plogins.com/rezervo/docs/](https://plogins.com/rezervo/docs/)
* **Plugin page**: [plogins.com/rezervo/](https://plogins.com/rezervo/)
* **Source code**: [github.com/wppoland/rezervo](https://github.com/wppoland/rezervo)
* **Bug reports and feature requests**: [github.com/wppoland/rezervo/issues](https://github.com/wppoland/rezervo/issues)


= Features =

* A **Pre-order** checkbox on every product, under **Product data > General**.
* A custom add-to-cart label for pre-order products, set store-wide.
* Pre-order products stay purchasable while their stock status is out of stock.
* The cart and checkout show a "Pre-order: Yes" row on each pre-order line.
* That flag is copied onto the order line item, so it shows on the order screen and packing slips.
* A **WooCommerce > Pre-orders** screen with a store-wide on/off switch and the default button text.
* Pausing the on/off switch makes flagged products behave like normal products again, without editing each one.
* Forms are nonce-checked and limited to users who can manage WooCommerce; output is escaped and input sanitised.
* Ships with a translation template (rezervo.pot) and a Polish translation; removing the plugin deletes its setting.
* Works with WooCommerce HPOS and the cart and checkout blocks.

= Works with other Plogins plugins =

* [Waitlist - Back in Stock for WooCommerce](https://plogins.com/plogins-waitlist/) - pre-order products and variations show no waitlist form beside the Pre-order button (Waitlist 1.1.5 or later).
* [Klepsidro - Countdown Timer for WooCommerce](https://plogins.com/klepsidro/) - a pre-order with a future release date counts down to 00:00 on the release day and reads "Releases in" (Klepsidro 1.1.5 or later).

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Rezervo Pro ==

Rezervo Pro is a separate paid plugin that extends Rezervo.

Included in Rezervo:

* Pre-order flag
* Reservation note
* Custom button label
* Purchasable when out of stock
* Cart and checkout flagging

Rezervo Pro adds:

* Incentive discount
* Checkout deposit
* Per-variation pre-orders
* Release emails
* Discount and deposit settings

The free edition is not a trial and its features stay available without a time limit.

* **Rezervo Pro** - [plogins.com/rezervo-pro/](https://plogins.com/rezervo-pro/)
* **Compare editions and pricing** - [plogins.com/rezervo-pro/pricing/](https://plogins.com/rezervo-pro/pricing/)
* **PRO documentation** - [plogins.com/rezervo-pro/docs/](https://plogins.com/rezervo-pro/docs/)

== Installation ==

1. Upload the plugin to `/wp-content/plugins/rezervo`, or install via Plugins > Add New.
2. Activate it. WooCommerce must be active.
3. Edit a product, open **Product data > General**, and tick **Pre-order**.
4. Adjust store-wide defaults under **WooCommerce > Pre-orders**.

== Frequently Asked Questions ==

= Does it require WooCommerce? =

Yes. WooCommerce must be installed and active.

= What happens when a product is marked as a pre-order? =

It becomes purchasable even when out of stock, its add-to-cart button label
changes, and the cart and order lines are flagged as pre-orders.

= Can I pause pre-orders without editing every product? =

Yes. Turn off the global toggle under **WooCommerce > Pre-orders** and flagged
products behave like normal products until you turn it back on.

= Can guests buy pre-order products? =

Yes, when the product is purchasable and your store allows guest checkout.

= How are pre-orders shown in the cart? =

Cart and order line items are flagged so you and the customer can see which lines are pre-orders.


= Does it work with Waitlist and Klepsidro? =

Yes, with no setting, while pre-orders are enabled. Waitlist shows no sign-up form on pre-order products or variations. Klepsidro counts down to the release date you already set, so you do not enter it twice; the release date takes precedence over a sale end.

= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. Pre-order notice with the expected release date and a Pre-order now button.
2. Settings under WooCommerce > Pre-orders.
3. A pre-order product on a phone.

== External Services ==

Rezervo does not connect to any external services. It makes no outbound HTTP
requests, loads no remote scripts, fonts, or analytics, and sends no data off
your site. Everything runs on your own WordPress install: the store-wide button
text and on/off switch live in the `preorder_settings` option, the per-product
flag is stored as the `_preorder_enabled` product meta, and each pre-order order
line carries a "Pre-order: Yes" line item meta value. No email is sent by the
plugin.

== Translations ==

Rezervo is fully translatable and ships the `rezervo.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Rezervo stores its settings and the pre-order flag and release date you set per product in your WordPress database, and marks pre-order order lines; it sets no cookies, stores no customer data and sends nothing off-site. Deleting the plugin removes its options and the internal marker on order lines; the pre-order settings you typed on products and the visible "Pre-order: Yes" line on orders stay.

Full details: [plogins.com/rezervo/privacy/](https://plogins.com/rezervo/privacy/)

== Changelog ==

= 1.1.14 =
* Security (medium): visitors, including guests, could add draft, private, pending or scheduled pre-order products to the cart and buy them before they were published.

= 1.1.13 =
* Fixed: deleting the plugin now also removes the internal pre-order marker it saved on order lines.
* The privacy note now says what stays after deletion: the pre-order settings on products and the visible "Pre-order: Yes" line on orders.

= 1.1.12 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.1.11 =
* PRO notice on the settings screen: cards corrected to what the PRO plugin does, and plainer wording.

= 1.1.10 =
* PRO notice: the deposit card says the balance is stored on the order for the shop to collect.

= 1.1.9 =
* Fixed: the admin order screen no longer shows the internal `_preorder_line` row under "Pre-order: Yes". The flag is still stored on the line.

= 1.1.8 =
* Changed: a variation now always follows its parent product. It is a pre-order when the parent is, with the parent's expected release date, and the stub shows from the moment the product page opens. Pre-order values stored on a variation itself are no longer read; add-ons can still decide per variation through the `preorder/is_preorder` and `preorder/release_date` filters.

= 1.1.7 =
* Translations: Polish, German and Spanish cover the newest interface strings.

= 1.1.6 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one.

= 1.1.5 =
* Added: with Plogins Waitlist 1.1.5 or later active, a pre-order product or variation no longer shows a "Notify me" form next to its Pre-order button. Variations that are not pre-orders keep the waitlist.
* Added: with Klepsidro 1.1.5 or later active, the countdown on a pre-order product runs to the start of its release day (store timezone) and reads "Releases in", with no date to enter twice. A variable product counts down to its first pre-order variation still to come out. The release date takes precedence over a sale end; a past or missing release date leaves the countdown as Klepsidro sets it.

= 1.1.4 =
* Links point at the new plogins.com address and the renamed GitHub repository.

= 1.1.3 =
* The upgrade notice's "Coming soon" and "Get notified" labels are English source strings for every language; Polish sites used to get their own Polish source text, which translators in other languages then saw untranslated.

= 1.1.2 =
* Saving the pre-order fields on a product now also checks that the user may edit that product.
* The settings saved notice only shows for the exact flag the save redirect sets.

= 1.1.1 =
* The sidebar upgrade promo now follows the same dismissal as the banner. Dismissing the banner used to leave a full-height advert on the settings screen for good, which is not what the WordPress.org guideline on upgrade prompts means by used with moderation.

= 1.1.0 =
* Renamed to Rezervo. The WordPress.org review team asks a plugin name to lead with a distinctive, coined identifier rather than a generic descriptive word. Rezervo is Esperanto for a reservation. The text domain follows the name; the stored data, the settings and every hook are unchanged.

= 1.0.12 =
* Fixed: a variable product asked whether anything in it pre-orders by loading a full product object per variation, and the single product page asks that question twice, so a product with fifty variations built a hundred product objects on every view to be told no. The answer no longer builds a product object per variation. A plugin filtering `preorder/is_preorder` is still shown every variation.

= 1.0.11 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.0.10 =
* Fixed: on a variable product the expected release date was missing from the pre-order stub on the product page.
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.0.9 =
* Fixed: the pre-order button always read "Pre-order now" in English, whatever language the shop ran in. The label shipped as a plain English sentence in a config file, and that value reached the storefront before the translated one was ever considered, so the Polish, German and Spanish translations of it were never used. Opening the settings screen showed the same English text in the field, and saving wrote it into the database, where it stayed English for good.
* The default label is now a translated string resolved at the moment the button is drawn, never written back to the database. It follows the site language as soon as a translation for it exists. Translations arrive as WordPress.org language packs and are not bundled in this download, so the label stays English until a pack is published. A label you typed yourself is still used exactly as typed.
* On update, a label left byte for byte as the old English default is cleared so the translated one takes over. Anything you edited, including a hand translation, is matched exactly and kept.

= 1.0.8 =
* Renamed to Plogins Preorder - Pre-Orders for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.0.7 =
* Tested against WordPress 7.1. Verified by activating this build on a clean 7.1 install with WooCommerce 11.1, not by editing the header.

= 1.0.6 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.4 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.0.3 =
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.1.3 =
* Renamed to Plogins Preorder for WooCommerce for a more distinctive plugin name.

= 0.1.2 =
* Expected release date field on products (`ProductMeta::META_RELEASE_DATE`, `preorder/release_date` filter).
* Release date shown on the storefront pre-order stub and in variation JSON.
* Hidden `_preorder_line` order item meta for add-on queries.

= 0.1.1 =
* Add `preorder/is_preorder` filter and variation inheritance in `ProductMeta`.
* Expose per-variation pre-order state on the variations form for add-ons.

= 0.1.0 =
* Initial release: per-product pre-order flag, custom button text, out-of-stock purchasability, and cart and order flagging, with a settings screen.

== Upgrade Notice ==

= 1.1.14 =
Security release. Default installs were exposed only if a pre-order product with a price was kept unpublished (draft, private, pending or scheduled). Nothing beyond updating is needed.
