import { Outlet, Link, useLocation } from 'react-router-dom';
import { __ } from '@wordpress/i18n';

import Header from '../../../../bpl-tools/Admin/Header/Free';

const navigation = [
	{ name: __('Welcome', 'popular-products-block'), href: '/welcome' },
	{ name: __('Demos', 'popular-products-block'), href: '/demos' },
	{ name: __('Pricing', 'popular-products-block'), href: '/pricing' },
	{ name: __('Feature Comparison', 'popular-products-block'), href: '/feature-comparison' },
	{ name: __('Settings', 'popular-products-block'), href: '/settings' }
];

const Layout = (props) => {
	const location = useLocation();

	return <div className='bPlDashboard'>
		<Header {...props}>
			<nav className='bPlDashboardNav'>
				{navigation
					?.map((item, index) => <Link
						key={index}
						to={item.href}
						className={`navLink ${location.pathname === item.href ? 'active' : ''}`}
					>
						{item.name}
					</Link>)}
			</nav>
		</Header>

		<main className='bPlDashboardMain'>
			<Outlet />
		</main>
	</div>
}
export default Layout;
