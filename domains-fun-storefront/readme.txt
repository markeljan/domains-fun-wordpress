=== Domain Storefront for domains.fun ===
Tags: domains, portfolio, domain names, marketplace, offers
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add your public domains.fun portfolio to a WordPress page. Visitors can ask for a price or make an offer on the domain they like.

== Description ==

Show up to 50 public listings on an existing website. One block or shortcode reads the same public portfolio you already manage on domains.fun.

* Choose the names in your domains.fun portfolio. Your private inventory stays out of WordPress.
* Show a description and a USD asking price, or let a visitor ask for the price.
* Buyers open the corresponding domains.fun listing to contact you. The block cannot accept a sale, take a payment, or transfer a domain.
* The same listing can appear on multiple pages. The plugin reads the portfolio once per fresh page request and never falls back to an old price if it cannot load.
* No external fonts, JavaScript on the public page, cookies or tracking pixels from this plugin.

= External services =

This plugin requires a public portfolio on [domains.fun](https://domains.fun/). Creating a portfolio is free. The service requires an account and ownership checks for listings.

Nothing is sent on activation. An administrator supplies the public portfolio URL and consents to displaying its listings and links. After connection, WordPress requests the portfolio when rendering its block, shortcode or settings screen. The request goes to https://domains.fun/p/{portfolio-id}/listings.json and contains the public portfolio ID, a plugin identifier and the server's network address. The plugin sends no visitor cookies, email addresses or browser identifiers. Only domain names, descriptions and asking prices are displayed.

When a buyer follows an offer link, their browser visits domains.fun. The link identifies WordPress as the source. Any price question or offer requires the visitor to act on that site. Disconnect under Settings to stop new requests.

[Service terms](https://domains.fun/terms) | [Privacy policy](https://domains.fun/privacy)

== Installation ==

1. Install the ZIP under Plugins → Add New Plugin → Upload Plugin, then activate it.
2. Sign in at domains.fun. In Portfolio page, select public listings, publish the page and copy its public URL.
3. Under Settings → Domain storefront, paste that URL, confirm the connection and select Connect portfolio. Check how many public listings are ready.
4. Insert the Domain storefront block or add [domains_fun_storefront] inside a Shortcode block. Preview and publish your page.
5. Exclude the storefront page from full-page caching. Purge any cached copies after changing or withdrawing a listing.

== Frequently Asked Questions ==

= Does the plugin need my registrar password or API key? =

No. Only a public portfolio URL works. Leave credentials and private account links out of WordPress.

= Can I remove a domain? =

Remove it from the selection on domains.fun or hide the sale page. WordPress reads the remaining listings on the next uncached render. Clear any WordPress, host or CDN page cache.

= What happens if the portfolio is offline? =

If the public page is empty or unavailable, there are no buttons to old offers. Disconnecting the portfolio hides the block. Deleting this plugin removes its setting for the current site.

= Does this change my DNS or renew my domains? =

No. You manage registration and renewal with your registrar.

== Changelog ==

= 1.0.0 =
* First release with one portfolio connection, a block and a shortcode.
