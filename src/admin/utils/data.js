import { __ } from '@wordpress/i18n';

import { chatIcon, checkCircleIcon, moneyBackIcon, refreshIcon } from '../../../../bpl-tools/Admin/utils/icons';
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
				label: __('Gutenberg', 'popular-products-block'),
				steps: [
					{
						num: 1,
						title: __('Add the Block', 'popular-products-block'),
						body: __('Open the block editor. Click <strong>+</strong> or type <strong>/Popular Products</strong>.', 'popular-products-block'),
						link: { url: `${adminUrl}post-new.php`, label: __('Open Editor', 'popular-products-block') },
					},
					{
						num: 2,
						title: __('Set the Columns', 'popular-products-block'),
						body: __('Choose the columns for desktop, tablet and mobile, and the column and row gaps.', 'popular-products-block'),
					},
					{
						num: 3,
						title: __('Configure Products', 'popular-products-block'),
						body: __('Set the number of products, filter by stock or category, and choose the elements to display.', 'popular-products-block'),
					},
					{
						num: 4,
						title: __('Style & Publish', 'popular-products-block'),
						body: __('Adjust colors, typography, spacing, and card styling, then publish.', 'popular-products-block'),
					},
				],
			},
			{
				key: "shortcode",
				label: __('Shortcode', 'popular-products-block'),
				steps: [
					{
						num: 1,
						title: __('Create a Popular Products Block', 'popular-products-block'),
						body: __('Go to <strong>Popular Products -> ShortCodes -> Add New</strong> in your admin menu.', 'popular-products-block'),
						link: { url: `${adminUrl}post-new.php?post_type=wppb`, label: __('Add New', 'popular-products-block') },
					},
					{
						num: 2,
						title: __('Build & Publish', 'popular-products-block'),
						body: __('Configure the layout and product options, then <strong>Publish</strong> the post.', 'popular-products-block'),
					},
					{
						num: 3,
						title: __('Copy the Shortcode', 'popular-products-block'),
						body: __('Go to <strong>Popular Products -> ShortCodes</strong> to find and copy the shortcode (e.g. <code>[wppb id="123"]</code>).', 'popular-products-block'),
						link: { url: `${adminUrl}edit.php?post_type=wppb`, label: __('All ShortCodes', 'popular-products-block') },
					},
					{
						num: 4,
						title: __('Paste & Display', 'popular-products-block'),
						body: __('Paste the shortcode into any post, page, widget, or page builder layout.', 'popular-products-block'),
					},
				],
			},
			{
				key: "elementor",
				label: __('Elementor', 'popular-products-block'),
				steps: [
					{
						num: 1,
						title: __('Create a Popular Products Block', 'popular-products-block'),
						body: __('Go to <strong>Popular Products -> ShortCodes -> Add New</strong> to build and publish a block, then copy its shortcode.', 'popular-products-block'),
						link: { url: `${adminUrl}post-new.php?post_type=wppb`, label: __('Add New', 'popular-products-block') },
					},
					{
						num: 2,
						title: __('Edit with Elementor', 'popular-products-block'),
						body: __('Open any post or page in the <strong>Elementor</strong> editor.', 'popular-products-block'),
					},
					{
						num: 3,
						title: __('Add Shortcode Widget', 'popular-products-block'),
						body: __('Search for the <strong>Shortcode</strong> widget in the Elementor elements panel and drag it into your layout.', 'popular-products-block'),
					},
					{
						num: 4,
						title: __('Paste Shortcode', 'popular-products-block'),
						body: __('Paste your shortcode (e.g., <code>[wppb id="123"]</code>) into the widget input field and save your changes.', 'popular-products-block'),
					},
				],
			},
			{
				key: "php",
				label: __('PHP', 'popular-products-block'),
				steps: [
					{
						num: 1,
						title: __('Get the ID', 'popular-products-block'),
						body: __('Go to <strong>Popular Products -> ShortCodes</strong> and note the <strong>ID</strong> of the block you want to embed.', 'popular-products-block'),
						link: { url: `${adminUrl}edit.php?post_type=wppb`, label: __('All ShortCodes', 'popular-products-block') },
					},
					{
						num: 2,
						title: __('Copy PHP Function', 'popular-products-block'),
						body: __('Copy the WordPress <code>do_shortcode</code> function: <pre><code>&lt;?php echo do_shortcode(\'[wppb id="YOUR_ID"]\'); ?&gt;</code></pre>', 'popular-products-block'),
					},
					{
						num: 3,
						title: __('Insert in Template', 'popular-products-block'),
						body: __('Open your theme or template files (e.g., <code>single.php</code>, <code>page.php</code>) in an editor.', 'popular-products-block'),
					},
					{
						num: 4,
						title: __('Replace ID & Save', 'popular-products-block'),
						body: __('Paste the code into your PHP file and replace <code>YOUR_ID</code> with the actual ID of your block.', 'popular-products-block'),
					},
				],
			},
		],
	},

	// Changelogs: each list item is [badge, text]; the badges are in Components/Changelog.js
	changelogs: [
		{
			version: '2.0.4 - 26 December, 2026',
			type: 'new',
			list: [
				['security', __('Draft, private, hidden and password-protected products no longer appear in the block. Block style values are now validated.', 'popular-products-block')],
				['new', __('"Load Google Fonts" setting, off on new sites. It stays on where a block already used one.', 'popular-products-block')],
				['fix', __('Fatal error on pages with the block when WooCommerce is not active.', 'popular-products-block')],
				['update', __('Core blocks can be added to a ShortCode.', 'popular-products-block')],
				['update', __('The dashboard no longer loads prices, fonts or demos from other sites.', 'popular-products-block')],
				['remove', __('Freemius opt-in, promotional banner, Black Friday deal page and Our Plugins page.', 'popular-products-block')]
			]
		},
		{
			version: '2.0.3 - 02 December, 2026',
			type: 'new',
			list: [['new', __('Added a Black Friday deal page.', 'popular-products-block')]]
		},
		{
			version: '2.0.2',
			type: 'update',
			list: [['update', __('Added Black Friday & Cyber Monday (BFCM) promotional banner.', 'popular-products-block')]]
		},
		{
			version: '2.0.1 - 08 July, 2026',
			type: 'update',
			list: [['update', __('Added a modern and intuitive dashboard layout.', 'popular-products-block')]]
		},
		{
			version: '2.0.0 - 24 June, 2026',
			type: 'fixed',
			list: [['fix', __('CDN loading issue on page load.', 'popular-products-block')]]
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

// The same four rows as the bpl-tools default, with a check mark instead of a padlock: this plugin locks nothing.
const trustBadges = [
	{ title: __('14 days money back', 'popular-products-block'), body: __('Risk-free purchase', 'popular-products-block'), icon: moneyBackIcon },
	{ title: __('Lifetime updates', 'popular-products-block'), body: __('On every plan', 'popular-products-block'), icon: refreshIcon },
	{ title: __('Priority support', 'popular-products-block'), body: __('Get help when you need it', 'popular-products-block'), icon: chatIcon },
	{ title: __('Secure checkout', 'popular-products-block'), body: __('Powered by Freemius', 'popular-products-block'), icon: checkCircleIcon }
];

export const pricingInfo = {
	trustBadges,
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
