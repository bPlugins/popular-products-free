/**
 * Webpack loader (see webpack.config.js) for bpl-tools utils/common.js.
 *
 * SVGSanitizer.sanitizeFile() requests the address it is given. Nothing in this plugin calls it, so the
 * method stays out of the bundle. The rest of the class is used and unchanged.
 * Fails the build when the method is no longer found.
 */
const METHOD = /\n\t\/\/ Sanitize from a File object \/ URL\r?\n\tasync sanitizeFile\(file\) \{[\s\S]*?\n\t\}\r?\n/;

module.exports = function dropSanitizeFileLoader(source) {
	if (!METHOD.test(source)) {
		throw new Error(`drop-sanitize-file-loader: sanitizeFile() not found in ${this.resourcePath}. Check bpl-tools SVGSanitizer.`);
	}

	return source.replace(METHOD, '\n');
};
