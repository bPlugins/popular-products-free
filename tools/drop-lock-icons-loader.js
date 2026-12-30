/**
 * Webpack loader (see webpack.config.js) for bpl-tools Admin/utils/icons.js and utils/icons.js.
 *
 * The padlock, key and crown icons mark locked, licensed or Pro features in other bPlugins products. This
 * free plugin renders none of the icons below, but webpack keeps them in the bundle because the icons of a
 * file share one module.
 * Fails the build when an icon is no longer found, so the removal can never stop working silently.
 */
const { sep } = require('path');

// The dashboard icons. Nothing in the bundle imports them.
const ADMIN_ICONS = ['crownIcon', 'upgradeProIcon', 'keyIcon'];
// Only named by the default trust rows of bpl-tools' Pricing page, which src/admin/utils/data.js replaces.
const EMPTY_ADMIN_ICONS = ['lockIcon'];
// The editor icons. The bpl-tools Notice (not used here either) imports the crown, so its name stays, empty.
const EDITOR_ICONS = ['crownIcon'];

module.exports = function dropLockIconsLoader(source) {
	const isAdmin = this.resourcePath.split(sep).join('/').endsWith('/Admin/utils/icons.js');

	return (isAdmin ? [...ADMIN_ICONS, ...EMPTY_ADMIN_ICONS] : EDITOR_ICONS).reduce((code, name) => {
		const icon = new RegExp(`export const ${name} = <svg[\\s\\S]*?</svg>;?`);

		if (!icon.test(code)) {
			throw new Error(`drop-lock-icons-loader: "${name}" not found in ${this.resourcePath}. Check the bpl-tools icons.`);
		}

		return code.replace(icon, ADMIN_ICONS.includes(name) && isAdmin ? '' : `export const ${name} = null;`);
	}, source);
};
