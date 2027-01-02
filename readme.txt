=== Popular Products Block for WooCommerce – Show Best-Selling Products ===
Contributors: bplugins, abuhayat, shihabshamim
Donate link: https://www.buymeacoffee.com/abuhayat
Tags: block, woocommerce, popular products, best-selling products, Gutenberg block
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 2.0.4
Requires PHP: 7.4
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Show your best-selling WooCommerce products in posts and pages, or anywhere with a shortcode.

== Description ==

Popular Products Block for WooCommerce is a block plugin that shows your best-selling WooCommerce products, sorted by total sales, in the block editor or anywhere with a shortcode.

WooCommerce is required.


**[Demos](https://bblockswp.com/demo/woocommerce-popular-products/)**



= Key Features – Free Version =
- **Shortcode**: Build a product grid under Popular Products > ShortCodes > Add New and show it anywhere, in page builders too, with `[wppb id="123"]`.
- **Query**: Choose how many products to show, and filter them by stock status and category.
- **Layout**: Set the columns for desktop, tablet and mobile, and the column and row gaps.
- **Element Show/Hide**: Show or hide the product image, title, rating, price and add to cart button.
- **Product Card Styling**: Background, border and shadow.
- **Colors & Typography**: Typography and colors for the title, price and add to cart button, and colors for the rating and the sale tag.

= Pro Version =
[Popular Products Block Pro](https://checkout.freemius.com/product/23435/plan/39275/) has everything in the free version, plus:

- **Templates**: 2+ ready-made templates.
- **Price & Discount Control**: More control over prices and discount tags.
- **Image Customization**: Image width, height and object-fit.
- **Section Styling**: Section padding, margin and background.
- **Review Count**: Show the review count, with its own style.
- **More Typography**: Typography for the rating, category and sale tag.

= How to use =
- First, install the Popular Products Block plugin
- Add the Popular Products for WooCommerce block from the block category called "Widgets" in the Gutenberg editor.
- You can change block settings from the right-side settings sidebar.
- Enjoy!

* For installation help click on Installation Tab


= Feedback =
- Did you like this plugin? Dislike it? Do you have a feature request? [Please share your feedback with us](mailto:support@bplugins.com 'Send feedback')


### Check out the Parent Plugin of this plugin-

[**bBlocks**](https://bblockswp.com) – A blocks collection and page building tool for Gutenberg.


### Check out our other WordPress Plugins-

[**Html5 Video Player**](https://bplugins.com/products/html5-video-player/) – Display videos as single and playlist in multiple skins.

[**PDF Poster**](https://bplugins.com/products/pdf-poster/) – Display/Embed PDF files with different styles.

[**Html5 Audio Player**](https://bplugins.com/products/html5-audio-player/) – Listen audios with awesome visuals.

[**StreamCast**](https://bplugins.com/products/streamcast-radio-player/) – Customizable radio player with different skins.

[**3D Viewer**](https://bplugins.com/products/3d-viewer/) – Embed 3D models and 3D products with interaction.

[**Advanced Post Block**](https://bplugins.com/products/advanced-post-block/) – Show posts and custom posts in different layouts.


== Installation ==

= From Gutenberg Editor: =
1. Go to the WordPress Block/Gutenberg Editor
2. Search for **Popular Products**
3. Click on **Popular Products for WooCommerce** to add the block

= Download & Upload: =
1. Download the **Popular Products Block** plugin (*.zip file*)
2. In your admin area, go to the Plugins menu and click on **Add New**
3. Click on **Upload Plugin** and choose the **`popular-products-block.zip`** file and click on **Install Now**
4. Activate the plugin and Enjoy!

= Manually: =
1. Download and upload the **Popular Products Block** plugin to the **`/wp-content/plugins/`** directory
2. Activate the plugin through the Plugins menu in WordPress


== Frequently Asked Questions ==

= Is Popular Products Block free? =

Yes, Popular Products Block is a free Gutenberg block plugin.

= Does it work with any WordPress theme? =

Yes, it will work with any standard WordPress theme.

= Can I change block settings? =

Yes, you can change block settings from the Gutenberg block editor's right sidebar.

= How many times can I reuse a block? =

You can use unlimited times as you want.

= Does the plugin load Google Fonts? =

On a new site, only after an administrator turns on "Load Google Fonts" (Popular Products > Help And Demo > Settings). If one of your blocks already used a Google font when you updated from version 2.0.3 or older, the setting is on, so your pages keep their fonts. An administrator can turn it off there at any time.

= Where can I get support? =

You can post your questions on the [support forum here](https://wordpress.org/support/plugin/popular-products-block/)


== Screenshots ==

1. Settings
2. Default
3. Theme 1 (Pro)
4. Theme 2 (Pro)


== Changelog ==

= 2.0.4 - 26 December, 2026 =
* Security: Draft, private, hidden and password-protected products no longer appear in the block. Block style values are now validated.
* Security: ShortCodes can no longer be read through the REST API without an account that may edit them.
* New: "Load Google Fonts" setting. It is off on new sites. On sites where a block already used a Google font it stays on, and an administrator can turn it off.
* Fixed: Editors, Authors and Contributors can choose product categories, and Editors can open the list of ShortCodes.
* Fixed: Colors that use light-dark() are accepted.
* Fixed: Fatal error on pages with the block when WooCommerce is not active.
* Updated: Core blocks can be added to a ShortCode.
* Updated: The dashboard no longer loads prices, fonts or demos from other sites. Demos open in a new tab.
* Removed: Freemius opt-in, promotional banner, Black Friday deal page, Our Plugins page and the "Delete data on uninstall" option, which had no effect.

= 2.0.3 - 02 December, 2026 =
* Added a Black Friday deal page with live sale prices; the promotional banner and plugin action link now open it.

= 2.0.2 =
* Added Black Friday & Cyber Monday (BFCM) promotional banner.

= 2.0.1 - 08 July, 2026 =
* Added a modern and intuitive dashboard layout.

= 2.0.0 - 24 June, 2026 =
* Fixed CDN loading issue on page load

= 1.0.1 - 24 Mar 24 =
* Fix image size issue.

= 1.0.0 =
* Initial Release.


== External services ==

The plugin connects to other services only in the cases described here.

= Google Fonts =
Used only when "Load Google Fonts" is on. It is off on new sites until an administrator turns it on. It is on after an update from version 2.0.3 or older when a block already used a Google font, and an administrator can turn it off. When it is on, on pages that show a block with a Google font chosen in its Typography, and in the block editor, the browser of the visitor or editor requests that font from fonts.googleapis.com and fonts.gstatic.com. This sends the IP address, browser details and the font name to Google.
Terms: https://developers.google.com/terms - Privacy: https://policies.google.com/privacy

= Freemius checkout =
Only when an administrator clicks a buy or upgrade button on the plugin's Pricing or Feature Comparison page, the Freemius checkout (checkout.freemius.com) opens in a new browser tab to buy the Pro version. Nothing is sent before that click.
Terms: https://freemius.com/terms/ - Privacy: https://freemius.com/privacy/

= bPlugins demo and support pages =
The demo, support and community links open pages on bblockswp.com, bplugins.com, wordpress.org and facebook.com in a new tab, and only on a click: in the plugin's dashboard by an administrator, in the block settings by any user who can edit posts. Nothing is loaded from these sites before a click.
Terms: https://bplugins.com/terms-of-service/ - Privacy: https://bplugins.com/privacy-policy/


== Source code and build ==

The JavaScript and CSS in the `build` folder are compiled from human-readable source code that is not in the plugin zip. It is public:

* Plugin source: https://github.com/bPlugins/popular-products-free (tag v2.0.4)
* bpl-tools, the component library shared by bPlugins plugins: https://github.com/bPlugins/bpl-tools (tag v3.1.2)

To build:

1. Place the two repositories side by side: `popular-products-block/` and `bpl-tools/` in the same parent folder.
2. In `bpl-tools/`: `npm install --legacy-peer-deps`
3. In `popular-products-block/`: `npm ci && npm run build`

The source is in `src/` and the build helpers are in `tools/`.

Bundled third-party code and fonts:

* bpl-tools (bPlugins; not the Freemius SDK), GPL-2.0-or-later
* Immer 11.2.26, MIT: https://github.com/immerjs/immer
* React Router 7.18.8, MIT: https://github.com/remix-run/react-router
* Lato and Roboto fonts (dashboard only), SIL Open Font License 1.1 (licence texts in `build/fonts/`)
