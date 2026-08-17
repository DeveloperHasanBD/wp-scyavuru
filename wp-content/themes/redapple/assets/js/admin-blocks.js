/**
 * Block editor tweaks for the redapple theme.
 *
 * Keeps every ACF block open in EDIT mode (fields visible inline) instead of
 * PREVIEW mode. ACF stores the chosen mode as a `mode` attribute inside each
 * block's comment in post_content, and a stored "preview" wins over the
 * 'mode' => 'edit' default used when the blocks are registered — so a block
 * that was ever saved in preview mode keeps reopening that way.
 *
 * This filters the attribute as the block is parsed out of post_content, which
 * happens before the editor store is populated. Two things follow from that:
 *
 *   1. Opening any page always shows the block's fields, whatever is stored.
 *   2. The post is NOT marked as having unsaved changes, because nothing is
 *      dispatched — the block simply parses as edit mode to begin with.
 *
 * The toolbar's edit/preview toggle still works normally during a session;
 * the next time the page is opened it starts on edit mode again.
 *
 * @package redapple
 */
(function (wp) {
	'use strict';

	if (!wp || !wp.hooks || typeof wp.hooks.addFilter !== 'function') {
		return;
	}

	wp.hooks.addFilter(
		'blocks.getBlockAttributes',
		'redapple/force-acf-edit-mode',
		function (blockAttributes, blockType) {
			if (
				!blockType ||
				typeof blockType.name !== 'string' ||
				blockType.name.indexOf('acf/') !== 0
			) {
				return blockAttributes;
			}

			if (blockAttributes && blockAttributes.mode === 'edit') {
				return blockAttributes;
			}

			return Object.assign({}, blockAttributes, { mode: 'edit' });
		}
	);
})(window.wp);
