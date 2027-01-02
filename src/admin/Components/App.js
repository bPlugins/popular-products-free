import { HashRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import { __ } from '@wordpress/i18n';

import Welcome from './Welcome';
import Demos from '../../../../bpl-tools/Admin/Demos';
// The Base components take the plan data as a prop, so these pages request nothing from another server.
import PricingBase from '../../../../bpl-tools/Admin/Pricing/Base';
import FeatureCompareBase from '../../../../bpl-tools/Admin/FeatureCompare/Base';

import Layout from './Layout';
import GoogleFontsSetting from './GoogleFontsSetting';
import product from '../utils/product-23435';
import { demoInfo, pricingInfo, welcomeInfo } from '../utils/data';

// The bpl-tools default names future updates as a Pro benefit; the free plugin gets updates too.
const ctaBanner = {
	description: __('Upgrade to Pro and get the Pro features and priority support — backed by a 14 days money-back guarantee.', 'popular-products-block')
};

const App = (props) => {
	const { adminUrl } = props;

	return <Router>
		<Routes>
			<Route path='/' element={<Layout {...props} />}>
				<Route index element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

				<Route path='welcome' element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

				<Route path='demos' element={<Demos demoInfo={demoInfo} {...props} />} />

				<Route path='pricing' element={<PricingBase pricingInfo={pricingInfo} options={{}} {...props} product={product} />} />

				<Route path='feature-comparison' element={<FeatureCompareBase plans={['free', 'pro']} ctaBanner={ctaBanner} {...props} product={product} />} />

				<Route path='settings' element={<GoogleFontsSetting {...props} />} />

				<Route path='*' element={<Navigate to='/welcome' replace />} />
			</Route>
		</Routes>
	</Router>
}
export default App;
