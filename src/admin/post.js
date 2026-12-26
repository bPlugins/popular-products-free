import { __ } from '@wordpress/i18n';

import './post.scss';

// ShortCodes list: a click on a shortcode copies it (markup from PPBlock_Shortcode::manage_custom_column).
document.addEventListener('click', e => {
	const input = e.target?.closest?.('.ppblockAdminShortcode input');

	if (!input) {
		return;
	}

	const tooltip = input.parentElement.querySelector('.ppblockTooltip');
	const done = () => {
		tooltip.textContent = __('Copied Successfully!', 'popular-products-block');
		setTimeout(() => {
			tooltip.textContent = __('Copy To Clipboard', 'popular-products-block');
		}, 1500);
	};
	const copy = () => {
		document.execCommand('copy');
		done();
	};

	input.select();

	if (window.navigator?.clipboard?.writeText && window.isSecureContext) {
		window.navigator.clipboard.writeText(input.value).then(done, copy);
	} else {
		copy();
	}
});
