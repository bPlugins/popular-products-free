import { __ } from '@wordpress/i18n';

import '../../../../bpl-tools/Admin/Welcome/Changelog/style.scss';
import Button from '../../../../bpl-tools/Components/Button/Button';

const badges = {
	new: __('New', 'popular-products-block'),
	update: __('Update', 'popular-products-block'),
	fix: __('Fixed', 'popular-products-block'),
	remove: __('Remove', 'popular-products-block'),
	security: __('Security', 'popular-products-block')
};

/**
 * Release notes of the Welcome page: bpl-tools' Changelog, but it prints each line as HTML. The lines here are
 * translated, so they are printed as text, and a translation cannot add HTML to the dashboard.
 *
 * @props changelogs: [{ type, version, list: [[badge, text]] }], badge is a key of `badges` (Array)
 */
const Changelog = ({ slug, changelogs, limit, loadMoreLabel }) => <div className='bPlDashboardChangelog bPlDashboardCard'>
	<h3>{__('Release Notes(Changelog)...', 'popular-products-block')}</h3>

	<div className='allChangelogs'>
		{changelogs.slice(0, limit).map(({ type, version, list }) => <div key={version} className={`changelog ${type}`}>
			<ul className='list'>
				{list.map(([badge, text]) => <li key={text}>
					<strong className={`changelogBadge ${'remove' === badge ? 'fix' : badge}`}>{badges[badge]}</strong> {text}
				</li>)}
			</ul>

			<p className='time'>{version}</p>
		</div>)}
	</div>

	<br />
	<Button className='mt20' target='_blank' rel='noopener noreferrer' href={`https://wordpress.org/plugins/${slug}/#developers`}>{loadMoreLabel}</Button>
</div>;
export default Changelog;
