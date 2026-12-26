# Domain Storefront for domains.fun

Show the domain names you want to sell on a WordPress page you already own. A visitor can ask for a price or make an offer through the corresponding listing. You decide how to respond.

[Download the WordPress plugin](https://github.com/markeljan/domains-fun-wordpress/releases/latest/download/domains-fun-storefront.zip) · [Try the demo in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fmarkeljan%2Fdomains-fun-wordpress%2Fv1.0.0%2Fblueprint.json) · [Create a free sale page](https://domains.fun/domain-for-sale-page)

![Four fictional domains, two with USD asking prices and two open to offers](preview.jpg)

## Add it to your site

1. Install the **domains-fun-storefront.zip** release under **Plugins → Add New Plugin → Upload Plugin**. Activate it. The source archive includes extra files and is for development.
2. In [domains.fun](https://domains.fun/app?tab=page), publish a portfolio of up to 50 verified public listings. Copy its public page URL.
3. Open **Settings → Domain storefront** in WordPress. Paste the public URL, confirm the connection and choose **Connect portfolio**. Check the listing count.
4. Insert the **Domain storefront** block or use `[domains_fun_storefront]` in a Shortcode block. Preview the page, then publish when you’re happy with it.

Requires WordPress 6.5 or later, PHP 7.4 or later, a free domains.fun account for the public portfolio, and a WordPress site that supports plugins and outbound HTTPS. There is no API key. Keep registrar passwords out of WordPress.

## How it works

On each uncached render, the server reads the public selection from the portfolio link plus `/listings.json`. The only listing data displayed are the domain, description and optional USD asking price. Buyers click through to domains.fun to review and send a question or offer. No payment, automatic acceptance, transfer or DNS changes occur.

The plugin stores one public portfolio identifier. It does not send visitor information when rendering a page. Each listing link identifies WordPress as its source for seller reports. No WordPress visitor identifier is sent. See the [service notice](domains-fun-storefront/readme.txt), [privacy policy](https://domains.fun/privacy) and [terms](https://domains.fun/terms).

To withdraw a name, remove it from the portfolio or unpublish the listing on domains.fun. The next fresh render reflects the change. **Exclude this page from full-page caching and purge any stale copies at your host or CDN.** The plugin keeps no cross-request cache and displays no listings after a failed fetch. Disconnecting under Settings removes the local connection and keeps the original portfolio. Deleting the plugin removes its setting on the current site.

## About the demo

The [Playground Blueprint](blueprint.json) creates a disposable site with four local .example records. The demo alone adds a small filter to answer the example portfolio request locally and point its buttons to an explanation. No real inquiry is sent. The installable ZIP does not contain the demo or filter.

## Development

Run from this repository with Node.js and zip installed. This creates an uploadable ZIP and a separate local test Blueprint with synthetic responses. Test only in a disposable Playground.

```sh
node tests/package.mjs
npx --yes @wp-playground/cli@3.1.72 run-blueprint --blueprint dist/check.json --blueprint-may-read-adjacent-files --wp 7.2 --php 8.3
```

The tests cover activation, block and shortcode parity, safe output, public URL validation, pricing and offer destinations, unavailable responses and removal. The directory has no build-time dependencies for WordPress. JavaScript runs in the editor only.

[GPL v2 or later](LICENSE). Maintained by [domains.fun](https://domains.fun/contact).
