import { __ } from '@wordpress/i18n';

// Plan data of the Pricing and Feature Comparison pages. Bundled, so the dashboard requests nothing from another server.
const freeFeatures = [
	{ title: __('Shortcode to show popular products anywhere', 'popular-products-block'), description: null },
	{ title: __('Filter products by stock and category', 'popular-products-block'), description: null },
	{ title: __('Responsive columns and gaps', 'popular-products-block'), description: null },
	{ title: __('Show or hide product elements', 'popular-products-block'), description: null },
	{ title: __('Typography and colors for title, price and button', 'popular-products-block'), description: null },
	{ title: __('Product background, border and shadow', 'popular-products-block'), description: null },
	{ title: __('Rating and sale tag colors', 'popular-products-block'), description: null }
];

const proFeatures = [
	...freeFeatures,
	{ title: __('2+ ready-made templates', 'popular-products-block'), description: null },
	{ title: __('Price and discount controls', 'popular-products-block'), description: null },
	{ title: __('Image size and object-fit', 'popular-products-block'), description: null },
	{ title: __('Section spacing and background', 'popular-products-block'), description: null },
	{ title: __('Review count display', 'popular-products-block'), description: null },
	{ title: __('Typography for rating, category and sale tag', 'popular-products-block'), description: null }
];

export default {
	id: '23435',
	title: 'Popular Products Block',
	plans: [
		{
			id: '39274',
			name: 'free',
			title: __('Free', 'popular-products-block'),
			description: null,
			features: freeFeatures
		},
		{
			id: '39275',
			name: 'pro',
			title: __('Pro', 'popular-products-block'),
			description: null,
			pricing: [
				{ licenses: 1, lifetime: 29 },
				{ licenses: 3, lifetime: 79 },
				{ licenses: null, lifetime: 199 }
			],
			features: proFeatures
		}
	]
};
