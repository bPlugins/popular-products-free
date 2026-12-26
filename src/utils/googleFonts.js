/**
 * Google Fonts follow the "Load Google Fonts" setting (Popular Products > Help And Demo > Settings), which
 * is off until an administrator turns it on (WordPress.org guideline 7: no request to another server without
 * consent). PHP prints window.ppblockGoogleFonts ({ enabled, settingsUrl }) before the editor script.
 *
 * Here the setting only decides what the Typography control shows: the block's CSS and its fonts come from
 * PHP (inc/class-ppblock-block.php), in the editor preview too.
 */
import { setGoogleFonts } from '../../../bpl-tools/utils/googleFonts';

const { enabled = false, settingsUrl = '' } = ('undefined' !== typeof window && window.ppblockGoogleFonts) || {};

setGoogleFonts({ enabled, settingsUrl });
