/**
 * GrapesJS Editor — bundled locally (no CDN dependency)
 *
 * grapesjs        exports { init, ... } directly (no .default)
 * grapesjs-preset-webpage exports { default: fn }
 * grapesjs-blocks-basic   exports { default: fn }
 */
import * as grapejsModule from 'grapesjs';
import gjsPresetWebpageModule from 'grapesjs-preset-webpage';
import gjsBlocksBasicModule from 'grapesjs-blocks-basic';
import 'grapesjs/dist/css/grapes.min.css';

// grapesjs: use the module directly (has .init)
const grapesjs = grapejsModule.default ?? grapejsModule;

// plugins: each has a .default function
const gjsPresetWebpage = gjsPresetWebpageModule.default ?? gjsPresetWebpageModule;
const gjsBlocksBasic   = gjsBlocksBasicModule.default   ?? gjsBlocksBasicModule;

window.grapesjs         = grapesjs;
window.gjsPresetWebpage = gjsPresetWebpage;
window.gjsBlocksBasic   = gjsBlocksBasic;
