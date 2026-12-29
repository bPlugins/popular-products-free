/**
 * Webpack loader (see webpack.config.js) for bpl-tools Admin/Welcome/GettingStarted/index.js.
 *
 * The steps of the Welcome page (src/admin/utils/data.js) are translatable texts with a little formatting,
 * and GettingStarted prints them as raw HTML, so a translation could add any HTML to the dashboard. This
 * loader renders them with bpl-tools' SafeHTML instead: the formatting below stays, everything else in a
 * translation is dropped. The texts look exactly the same.
 *
 * bpl-tools is shared by several bPlugins products and is not edited. If GettingStarted changes so the text
 * is no longer found, the build fails, so the fix can never be lost silently.
 */
const BODY = "<p dangerouslySetInnerHTML={{ __html: step.body }} />";
const SAFE = "<PPBlockSafeHTML as='p' html={step.body} tags={PPBLOCK_STEP_TAGS} />";
const HEAD = "import PPBlockSafeHTML from '../../../Components/SafeHTML/SafeHTML';\nconst PPBLOCK_STEP_TAGS = ['strong', 'b', 'em', 'i', 'code', 'pre', 'br', 'span', 'a'];\n";

module.exports = function safeStepBodyLoader(source) {
	if (2 !== source.split(BODY).length) {
		throw new Error(`safe-step-body-loader: the step text was not found in ${this.resourcePath}. Check bpl-tools GettingStarted.`);
	}

	return HEAD + source.replace(BODY, SAFE);
};
