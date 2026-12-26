import { __ } from '@wordpress/i18n';

import pluginIcon from '../images/icon-128x128.png';
import pluginThumbnail from '../images/icon.svg';

const slug = 'popular-products-block';
const demoUrl = 'https://bblockswp.com/demo/woocommerce-popular-products/';

export const dashboardInfo = (info) => {
	const { version, adminUrl = '', googleFonts = false, googleFontsNonce = '' } = info;

	return {
		name: __('Popular Products Block', 'popular-products-block'),
		description: __('Show your best-selling WooCommerce products in the block editor, or anywhere with a shortcode.', 'popular-products-block'),
		slug,
		version,
		displayOurPlugins: false,
		// Bundled with the plugin, so the dashboard loads nothing from WordPress.org.
		media: {
			logo: pluginIcon,
			thumbnail: pluginThumbnail
		},
		pages: {
			org: `https://wordpress.org/plugins/${slug}/`,
			landing: demoUrl,
			docs: `https://wordpress.org/plugins/${slug}/#installation`
		},
		freemius: {
			product_id: 23435,
			plan_id: 39275
		},
		startButton: {
			label: __('Start Now', 'popular-products-block'),
			url: `${adminUrl}post-new.php?post_type=wppb`
		},
		adminUrl,
		googleFonts,
		googleFontsNonce
	};
};

export const welcomeInfo = (adminUrl = '') => ({
	keywords: [__('Popular Products', 'popular-products-block'), __('Shortcode', 'popular-products-block'), __('WooCommerce', 'popular-products-block')],
	keywordsLabel: __('Features', 'popular-products-block'),

	// Getting Started tabbed steps
	gettingStarted: {
		tabs: [
			{
				key: "gutenberg",
				label: "Gutenberg",
				steps: [
					{
						num: 1,
						title: "Add the Block",
						body: "Open the block editor. Click <strong>+</strong> or type <strong>/Popular Products</strong>.",
						link: { url: `${adminUrl}post-new.php`, label: "Open Editor" },
					},
					{
						num: 2,
						title: "Set the Columns",
						body: "Choose the columns for desktop, tablet and mobile, and the column and row gaps.",
					},
					{
						num: 3,
						title: "Configure Products",
						body: "Set the number of products, filter by stock or category, and choose the elements to display.",
					},
					{
						num: 4,
						title: "Style & Publish",
						body: "Adjust colors, typography, spacing, and card styling, then publish.",
					},
				],
			},
			{
				key: "shortcode",
				label: "Shortcode",
				steps: [
					{
						num: 1,
						title: "Create a Popular Products Block",
						body: "Go to <strong>Popular Products -> Add New</strong> in your admin menu.",
						link: { url: `${adminUrl}post-new.php?post_type=wppb`, label: "Add New" },
					},
					{
						num: 2,
						title: "Build & Publish",
						body: "Configure the layout and product options, then <strong>Publish</strong> the post.",
					},
					{
						num: 3,
						title: "Copy the Shortcode",
						body: "Go to <strong>Popular Products -> ShortCodes</strong> to find and copy the shortcode (e.g. <code>[wppb id=\"123\"]</code>).",
						link: { url: `${adminUrl}edit.php?post_type=wppb`, label: "All ShortCodes" },
					},
					{
						num: 4,
						title: "Paste & Display",
						body: "Paste the shortcode into any post, page, widget, or page builder layout.",
					},
				],
			},
			{
				key: "elementor",
				label: "Elementor",
				steps: [
					{
						num: 1,
						title: "Create a Popular Products Block",
						body: "Go to <strong>Popular Products -> Add New</strong> to build and publish a block, then copy its shortcode.",
						link: { url: `${adminUrl}post-new.php?post_type=wppb`, label: "Add New" },
					},
					{
						num: 2,
						title: "Edit with Elementor",
						body: "Open any post or page in the <strong>Elementor</strong> editor.",
					},
					{
						num: 3,
						title: "Add Shortcode Widget",
						body: "Search for the <strong>Shortcode</strong> widget in the Elementor elements panel and drag it into your layout.",
					},
					{
						num: 4,
						title: "Paste Shortcode",
						body: "Paste your shortcode (e.g., <code>[wppb id=\"123\"]</code>) into the widget input field and save your changes.",
					},
				],
			},
			{
				key: "php",
				label: "PHP",
				steps: [
					{
						num: 1,
						title: "Get the ID",
						body: "Go to <strong>Popular Products -> ShortCodes</strong> and note the <strong>ID</strong> of the block you want to embed.",
						link: { url: `${adminUrl}edit.php?post_type=wppb`, label: "All ShortCodes" },
					},
					{
						num: 2,
						title: "Copy PHP Function",
						body: "Copy the WordPress <code>do_shortcode</code> function: <pre><code>&lt;?php echo do_shortcode('[wppb id=\"YOUR_ID\"]'); ?&gt;</code></pre>",
					},
					{
						num: 3,
						title: "Insert in Template",
						body: "Open your theme or template files (e.g., <code>single.php</code>, <code>page.php</code>) in an editor.",
					},
					{
						num: 4,
						title: "Replace ID & Save",
						body: "Paste the code into your PHP file and replace <code>YOUR_ID</code> with the actual ID of your block.",
					},
				],
			},
		],
	},

	// Changelogs: each list item starts with <strong>Type:</strong> for badges
	changelogs: [
		{
			version: '2.0.4 - 26 December, 2026',
			type: 'new',
			list: [
				'<strong>Security:</strong> Draft, private and hidden products no longer appear in the block. Block style values are now validated.',
				'<strong>New:</strong> "Load Google Fonts" setting, off by default. The plugin asks before it loads a Google font.',
				'<strong>Fixed:</strong> Fatal error on pages with the block when WooCommerce is not active.',
				'<strong>Update:</strong> Core blocks can be added to a ShortCode.',
				'<strong>Update:</strong> The dashboard no longer loads prices, fonts or demos from other sites.',
				'<strong>Remove:</strong> Freemius opt-in, promotional banner, Black Friday deal page and Our Plugins page.'
			]
		},
		{
			version: '2.0.3 - 02 December, 2026',
			type: 'new',
			list: ['<strong>New:</strong> Added a Black Friday deal page.']
		},
		{
			version: '2.0.2',
			type: 'update',
			list: ['<strong>Update:</strong> Added Black Friday & Cyber Monday (BFCM) promotional banner.']
		},
		{
			version: '2.0.1 - 08 July, 2026',
			type: 'update',
			list: ['<strong>Update:</strong> Added a modern and intuitive dashboard layout.']
		},
		{
			version: '2.0.0 - 24 June, 2026',
			type: 'fixed',
			list: ['<strong>Fixed:</strong> CDN loading issue on page load.']
		}
	],
	changelogsLimit: 6,
	changelogsReadMoreLabel: __('View More Changelogs', 'popular-products-block')
});

export const demoInfo = {
	demos: [
		{
			title: __('Popular Products', 'popular-products-block'),
			description: __('The free design and the Pro templates.', 'popular-products-block'),
			url: demoUrl
		}
	]
};

export const pricingInfo = {
	pluginId: 23435,
	planId: 39275,
	licenses: [1, 3, null],
	button: {
		label: __('Buy Now ➜', 'popular-products-block')
	},
	featured: {
		selected: 3 // choose from licenses item
	}
};
