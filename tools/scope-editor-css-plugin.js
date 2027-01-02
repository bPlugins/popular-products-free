/**
 * Scopes the shared bpl-tools editor rules in the block's editor stylesheet to this plugin, and drops
 * rules for bpl-tools parts this plugin never renders (pattern from click-to-copy / chart-block).
 *
 * build/index.css is the block's editorStyle, so it loads on every block editor screen. bpl-tools'
 * Components/style.scss brings rules with generic or global selectors. bpl-tools itself is not
 * changed (other products use it); the emitted index.css is rewritten instead:
 *
 * - `svg.bPlBlockIcon` (block icon colour) only for this block's icon (`.ppblockIcon`, src/utils/icons.js).
 * - `.edit-post-visual-editor .editor-styles-wrapper { max-width }` is dropped (it changed every post's canvas).
 * - `[data-align=full]` max-width only for this block's wrapper (`.wp-block-wpp-popular-products`).
 * - The `.gap*` / `.mt*` / `.mb*` / `.ml*` / `.mr*` utilities and `.components-button.has-icon .dashicon`
 *   only inside the block's inspector tabs and bpl-tools popovers. `:where()` keeps their specificity.
 *
 * Unused rules: a rule whose selector names one of the CANDIDATE classes is dropped **only when that
 * class name appears nowhere in the JavaScript of the same build** (build/index.js for index.css,
 * build/admin-dashboard.js for admin-dashboard.css). So a class this plugin or a bpl-tools component it uses
 * renders is always kept, also when a later change starts using it.
 *
 * The same goes for a @keyframes that neither the stylesheet nor that JavaScript uses. The one that is left in
 * index.css gets the plugin's prefix, because @keyframes names are global.
 *
 * Runs after minification.
 */
const postcss = require('postcss');

const BLOCK_WRAPPER = '.wp-block-wpp-popular-products';
const BLOCK_ICON = '.ppblockIcon';
const INSIDE = ':where(.bPlTabPanel,.bPlDropdownPopover)';
const UTILITY = /^\.(gap|mt|mb|ml|mr)\d+$/;

// Classes that may be unused; each is kept if the bundle mentions it (see above).
const CANDIDATE = /\.(components-datetime[\w-]*|CalendarDay\w*|DayPickerNavigation\w*|helpItem|helpTooltip|rateUs|bPlAutoTab|bPlToolbar|bPlColorPopover|bPlCustomPopover\w*|flex[1-6]|onSale|bPlNowEditing|gap\d+|m[tblr]\d+|dangerBadge|bPlVideoModal\w*|closeModal|settingsStatus\w*|dangerZone|isArmed|settingsCardBody|cleanup\w*|settingsWarn|settingsConfirmModal|confirm\w*|pricingLicense\w*|pricingMultiPlanFeatures|pricingFeatureCheck|pricingLoadingSpinner|bPlDashboardPricingLoading|bPlDashboardFeatureCompareLoading|fcSpinner|bPlDashboardButtons|bPlDashboardContainer|bPlDashboardDemosGallery|bPlInspectorInfo|bPlMediaArea\w*|bPlMediaPlaceholder\w*|bPlUrlInput\w*|badge|bplItemTitle|addItem|itemAction|removeItem|duplicateItem|linkButton|actions|variant-danger|white|outline)(?![\w-])/g;

const FILES = { 'index.css': 'index.js', 'index-rtl.css': 'index.js', 'admin-dashboard.css': 'admin-dashboard.js', 'dashboard-rtl.css': 'admin-dashboard.js' };

const isUnused = (sel, js) => {
	const names = [...sel.matchAll(CANDIDATE)].map((m) => m[1]);
	return names.some((name) => !new RegExp(`(^|[^\\w-])${name}($|[^\\w-])`).test(js));
};

const editorSelector = (js) => (sel) => {
	const s = sel.trim();
	if (isUnused(s, js)) return null;
	if (/svg\.bPlBlockIcon$/.test(s)) return `${s}${BLOCK_ICON}`;
	if (s === '.edit-post-visual-editor .editor-styles-wrapper') return null;
	if (s === '.block-editor-block-list__block[data-align=full]' || s === '.wp-block[data-align=full]') return `${BLOCK_WRAPPER}[data-align=full]`;
	if (UTILITY.test(s) || s === '.components-button.has-icon .dashicon') return `${INSIDE} ${s}`;
	return s;
};

const dashboardSelector = (js) => (sel) => (isUnused(sel, js) ? null : sel.trim());

const KEYFRAMES = { bPlDeviceControlReveal: 'ppblockDeviceControlReveal' };

const rewriteCss = (css, map, js, isEditor) => {
	const root = postcss.parse(css);
	root.walkRules((rule) => {
		if (rule.parent?.type === 'atrule' && /keyframes/i.test(rule.parent.name)) return;
		const next = [...new Set(rule.selectors.map(map).filter(Boolean))];
		if (!next.length) rule.remove();
		else rule.selectors = next;
	});

	const animations = [];
	root.walkDecls(/^animation(-name)?$/, (decl) => {
		if (isEditor) decl.value = decl.value.split(' ').map((part) => KEYFRAMES[part] || part).join(' ');
		animations.push(decl.value);
	});
	root.walkAtRules(/keyframes$/i, (rule) => {
		if (isEditor) rule.params = KEYFRAMES[rule.params] || rule.params;
		if (!animations.some((value) => value.split(/[\s,]+/).includes(rule.params)) && !js.includes(rule.params)) rule.remove();
	});

	return root.toString();
};

class ScopeEditorCssPlugin {
	apply(compiler) {
		const { Compilation, sources } = compiler.webpack;
		compiler.hooks.thisCompilation.tap('ScopeEditorCssPlugin', (compilation) => {
			compilation.hooks.processAssets.tap(
				{ name: 'ScopeEditorCssPlugin', stage: Compilation.PROCESS_ASSETS_STAGE_OPTIMIZE_INLINE },
				(assets) => {
					Object.entries(FILES).filter(([name, jsName]) => assets[name] && assets[jsName]).forEach(([name, jsName]) => {
						const js = assets[jsName].source().toString();
						const isEditor = name.startsWith('index');
						const map = isEditor ? editorSelector(js) : dashboardSelector(js);
						const css = assets[name].source().toString();
						const next = rewriteCss(css, map, js, isEditor);
						if (next !== css) compilation.updateAsset(name, new sources.RawSource(next));
					});
				}
			);
		});
	}
}

module.exports = ScopeEditorCssPlugin;
