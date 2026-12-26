/**
 * Webpack loader (see webpack.config.js) for bpl-tools Admin/utils/icons.js.
 *
 * The padlock and crown icons mark locked or Pro features in other bPlugins products. This free plugin
 * locks nothing and shows neither, but webpack keeps them in the bundle because the icons share one file.
 * Fails the build when an icon is no longer found, so the removal can never stop working silently.
 */
const ICONS = ['crownIcon', 'upgradeProIcon'];

module.exports = function dropLockIconsLoader(source) {
	return ICONS.reduce((code, name) => {
		const icon = new RegExp(`export const ${name} = <svg[\\s\\S]*?</svg>;?`);

		if (!icon.test(code)) {
			throw new Error(`drop-lock-icons-loader: "${name}" not found in ${this.resourcePath}. Check bpl-tools Admin/utils/icons.js.`);
		}

		return code.replace(icon, '');
	}, source);
};
