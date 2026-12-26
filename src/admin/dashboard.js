import { createRoot } from 'react-dom/client';

import './dashboard.scss';
import App from './Components/App';
import { dashboardInfo } from './utils/data';

document.addEventListener('DOMContentLoaded', () => {
	const el = document.getElementById('popular-products-dashboard');

	if (!el) {
		return;
	}

	let info = {};
	try {
		info = JSON.parse(el.dataset.info || '{}');
	} catch (e) {
		// eslint-disable-next-line no-console
		console.warn('Popular Products Block: Invalid data JSON', e);
	}

	el.removeAttribute('data-info');

	createRoot(el).render(<App {...dashboardInfo(info)} />);
});
