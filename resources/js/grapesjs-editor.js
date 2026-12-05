/**
 * GrapesJS Editor — bundled locally (no CDN dependency)
 * Exposes grapesjs, gjsPresetWebpage, gjsBlocksBasic as globals
 * so the existing grapesjs.blade.php init code works unchanged.
 */
import grapesjs from 'grapesjs';
import gjsPresetWebpage from 'grapesjs-preset-webpage';
import gjsBlocksBasic from 'grapesjs-blocks-basic';
import 'grapesjs/dist/css/grapes.min.css';

window.grapesjs       = grapesjs;
window.gjsPresetWebpage = gjsPresetWebpage;
window.gjsBlocksBasic   = gjsBlocksBasic;
