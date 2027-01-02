const path = require('path');
const webpack = require('webpack');
const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const ESLintPlugin = require('eslint-webpack-plugin');
const CopyWebpackPlugin = require('copy-webpack-plugin');
const AssetPhpGuardPlugin = require('./tools/asset-php-guard-plugin');
const ScopeEditorCssPlugin = require('./tools/scope-editor-css-plugin');
const StyleOnlyEntryPlugin = require('./tools/style-only-entry-plugin');

const bplTools = path.resolve(__dirname, '../bpl-tools');
const tool = name => path.resolve(__dirname, 'tools', name);

const plugins = defaultConfig.plugins.filter(p => {
	if (Object.values(p).length === 2 && Object.values(p)?.[1]['filename'] && Object.values(p)?.[1]['filename'] === '[name]-rtl.css') {
		return false;
	}
	return true;
});

module.exports = {
	...defaultConfig,
	entry: {
		...defaultConfig.entry(),
		view: './src/style.scss',
		'admin-dashboard': './src/admin/dashboard.js',
		'admin-post': './src/admin/post.js'
	},
	resolve: {
		...defaultConfig.resolve,
		// bpl-tools (../bpl-tools, outside this folder) resolves its packages from this plugin's node_modules first,
		// so package-lock.json fixes their versions (immer) and every build is the same.
		modules: [path.resolve(__dirname, 'node_modules'), 'node_modules'],
		alias: {
			...defaultConfig.resolve?.alias,
			immer: path.resolve(__dirname, 'node_modules/immer')
		}
	},
	module: {
		...defaultConfig.module,
		rules: [
			...defaultConfig.module.rules.map(rule => {
				if (String(rule.test) !== String(/\.(sc|sa)ss$/) || !Array.isArray(rule.use)) {
					return rule;
				}
				// The dashboard fonts (Lato, Roboto) are bundled (src/admin/fonts.scss): any Google Fonts
				// @import in the compiled Sass is dropped.
				const use = [...rule.use];
				use.splice(use.length - 1, 0, tool('strip-google-fonts-loader.js'));
				return { ...rule, use };
			}),
			// bpl-tools strings have no text domain: add 'popular-products-block' to each call that lacks one.
			{
				test: /\.js$/,
				include: bplTools,
				exclude: /node_modules/,
				enforce: 'pre',
				use: [tool('add-text-domain-loader.js')]
			},
			// Unused padlock, key and crown icons stay out of the bundle: nothing in this plugin is locked.
			{
				test: /[\\/]bpl-tools[\\/](Admin[\\/])?utils[\\/]icons\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('drop-lock-icons-loader.js')]
			},
			// The translated steps of the Welcome page are not printed as raw HTML.
			{
				test: /[\\/]Admin[\\/]Welcome[\\/]GettingStarted[\\/]index\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('safe-step-body-loader.js')]
			},
			// The names of the device buttons can be translated.
			{
				test: /[\\/]Components[\\/]Device[\\/]Device\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('translate-device-labels-loader.js')]
			},
			// An unused method that would request an address.
			{
				test: /[\\/]bpl-tools[\\/]utils[\\/]common\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('drop-sanitize-file-loader.js')]
			},
			// Saved colours are checked before the ColorsControl swatches show them.
			{
				test: /[\\/]Components[\\/]ColorsControl[\\/]ColorsControl\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('safe-color-indicator-loader.js')]
			}
		]
	},
	plugins: [
		...plugins,
		new ESLintPlugin(),
		// Parts of bpl-tools this block never renders: the Ace code editor, the icon library and
		// SelectPureControl (src/Components/Backend/Settings/CategorySelect.js is used instead).
		new webpack.NormalModuleReplacementPlugin(/[\\/]CustomCodeEditor[\\/]CustomCodeEditor(\.js)?$/, tool('empty-component.js')),
		new webpack.NormalModuleReplacementPlugin(/[\\/]IconLibrary[\\/]IconLibrary(\.js)?$/, tool('empty-component.js')),
		new webpack.NormalModuleReplacementPlugin(/[\\/]SelectPureControl[\\/]SelectPureControl(\.js)?$/, tool('empty-component.js')),
		// ABSPATH guard in every generated *.asset.php.
		new AssetPhpGuardPlugin(),
		// bpl-tools' global editor rules scoped to this block; unused rules dropped.
		new ScopeEditorCssPlugin(),
		// build/view.css is the front-end stylesheet; there is no front-end script.
		new StyleOnlyEntryPlugin('view'),
		// Licence texts of the bundled dashboard fonts, next to the font files.
		new CopyWebpackPlugin({ patterns: [{ from: 'src/admin/fonts/OFL-*.txt', to: 'fonts/[name][ext]' }] })
	],
	optimization: {}
};
