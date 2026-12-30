/**
 * Stand-in for bpl-tools' CustomCodeEditor, IconLibrary and SelectPureControl (see webpack.config.js).
 *
 * This block renders none of them, but the shared bpl-tools Components barrel re-exports them all, which bundled
 * the Ace editor into build/index.js and emitted three icon files (3.2 MB) that nothing loads.
 */
const EmptyComponent = () => null;

export default EmptyComponent;
