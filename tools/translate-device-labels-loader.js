/**
 * Webpack loader (see webpack.config.js) for bpl-tools Components/Device/Device.js.
 *
 * The names of the Desktop, Tablet and Mobile buttons (read by screen readers and shown as a tooltip) are plain
 * English there. This loader translates what is shown. The label itself stays English, because the editor gets
 * it as the name of the preview device.
 * bpl-tools 3.2 translates the names itself; then nothing is changed.
 * Fails the build when neither is found.
 */
const ATTRIBUTES = /aria-label=\{label\}(\s+)title=\{label\}/;
const TRANSLATED = /label: __\(\s*'Desktop'/;
const HEAD = `import { __ as ppblockTranslate } from '@wordpress/i18n';
const ppblockDeviceName = name => ({
	desktop: ppblockTranslate('Desktop', 'popular-products-block'),
	tablet: ppblockTranslate('Tablet', 'popular-products-block'),
	mobile: ppblockTranslate('Mobile', 'popular-products-block')
}[name]);
`;

module.exports = function translateDeviceLabelsLoader(source) {
	if (TRANSLATED.test(source)) {
		return source;
	}

	if (!ATTRIBUTES.test(source)) {
		throw new Error(`translate-device-labels-loader: the button label was not found in ${this.resourcePath}. Check bpl-tools Device.`);
	}

	return HEAD + source.replace(ATTRIBUTES, 'aria-label={ppblockDeviceName(name)}$1title={ppblockDeviceName(name)}');
};
