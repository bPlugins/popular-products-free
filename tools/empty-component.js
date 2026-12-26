/**
 * Stand-in for bpl-tools' CustomCodeEditor and IconLibrary (see webpack.config.js).
 *
 * This block renders neither, but the shared bpl-tools Components barrel re-exports both, which bundled
 * the Ace editor into build/index.js and emitted three icon files (3.2 MB) that nothing loads.
 */
const EmptyComponent = () => null;

export default EmptyComponent;
