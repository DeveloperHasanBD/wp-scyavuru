<?php

/**
 * Collections — shared rendering helpers
 *
 * The alternating image / copy list from /scyavuru/collections.html appears in
 * two places:
 *
 *   - taxonomy-collection.php  → every /collection/<slug>/ archive
 *   - the "Collections Sec 2" block → the COLLECTIONS page
 *
 * Both read the same term meta (see page-templates/acf-fields/taxonomy/
 * collection.php), so the list lives here once instead of being duplicated.
 *
 * Every image comes from the Media Library via term meta. A collection with no
 * image and no text is skipped rather than rendered empty — nothing here ever
 * falls back to a static theme file.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('scy_collections_cleanup_intro_meta')) {
    /**
     * One-time removal of the retired per-term intro fields.
     *
     * The "Our Collections" intro used to be stored on every collection term.
     * It is page chrome, not per-collection content, so it now lives once on
     * the COLLECTIONS page. Dropping the fields from the ACF group stops them
     * being edited, but leaves their rows behind in wp_termmeta — this clears
     * them so nothing stale is left in the database.
     *
     * Guarded by an option, so it runs once and then costs nothing.
     */
    function scy_collections_cleanup_intro_meta()
    {
        if (get_option('scy_collections_intro_meta_cleared')) {
            return;
        }

        if (! taxonomy_exists('collection')) {
            return;
        }

        $terms = get_terms(array(
            'taxonomy'   => 'collection',
            'hide_empty' => false,
            'fields'     => 'ids',
        ));

        if (is_wp_error($terms)) {
            return;
        }

        $retired = array(
            'intro_eyebrow',
            'intro_title',
            'intro_text',
        );

        foreach ($terms as $term_id) {
            foreach ($retired as $key) {
                delete_term_meta($term_id, $key);
                delete_term_meta($term_id, '_' . $key); // ACF's field-key pointer.
            }
        }

        update_option('scy_collections_intro_meta_cleared', 1, false);
    }
}

add_action('admin_init', 'scy_collections_cleanup_intro_meta');

if (! function_exists('scy_get_collection_blocks')) {
    /**
     * Every collection that should appear in the list, ready to render.
     *
     * Ordered by the term's "Order" field, then alphabetically for anything
     * sharing a number.
     *
     * @return array List of blocks: term, order, number, image, title, text,
     *               button_label, button_link.
     */
    function scy_get_collection_blocks()
    {
        if (! taxonomy_exists('collection')) {
            return array();
        }

        $terms = get_terms(array(
            'taxonomy'   => 'collection',
            'hide_empty' => false,
        ));

        if (is_wp_error($terms) || empty($terms)) {
            return array();
        }

        $has_acf = function_exists('get_field');
        $blocks  = array();

        foreach ($terms as $term) {

            $show = $has_acf ? get_field('show_in_list', $term) : true;

            // A term that has never been saved returns null — treat as "show".
            if (null !== $show && '' !== $show && ! $show) {
                continue;
            }

            $image = $has_acf ? get_field('block_image', $term) : '';
            $text  = $has_acf ? get_field('block_text', $term) : '';

            if (! $text) {
                $text = $term->description;
            }

            // Nothing authored for this collection yet.
            if (! $image && ! $text) {
                continue;
            }

            $title = $has_acf ? get_field('block_title', $term) : '';
            if (! $title) {
                $title = $term->name;
            }

            $blocks[] = array(
                'term'         => $term,
                'order'        => $has_acf ? (int) get_field('block_order', $term) : 0,
                'number'       => $has_acf ? get_field('block_number', $term) : '',
                'image'        => $image,
                'title'        => $title,
                'text'         => $text,
                'button_label' => $has_acf ? get_field('block_button_label', $term) : '',
                'button_link'  => $has_acf ? get_field('block_button_link', $term) : '',
            );
        }

        usort($blocks, function ($a, $b) {
            if ($a['order'] === $b['order']) {
                return strcasecmp($a['term']->name, $b['term']->name);
            }
            return ($a['order'] < $b['order']) ? -1 : 1;
        });

        return $blocks;
    }
}

if (! function_exists('scy_collection_button_url')) {
    /**
     * Where a collection's "Explore Collection" button points.
     *
     * An explicit link set on the term wins; otherwise it is that collection's
     * own archive — /collection/<slug>/ — so the button goes straight to the
     * real term page rather than bouncing through a filtered shop listing.
     *
     * @param array $block One entry from scy_get_collection_blocks().
     * @return array { url, target, label }
     */
    function scy_collection_button_url($block)
    {
        $label  = isset($block['button_label']) ? $block['button_label'] : '';
        $link   = isset($block['button_link']) ? $block['button_link'] : '';
        $url    = '';
        $target = '';

        if (is_array($link) && ! empty($link['url'])) {
            $url    = $link['url'];
            $target = ! empty($link['target']) ? $link['target'] : '';
            if (! $label && ! empty($link['title'])) {
                $label = $link['title'];
            }
        } elseif (is_string($link) && '' !== $link) {
            $url = $link;
        } else {
            $term_link = get_term_link($block['term']);
            $url       = is_wp_error($term_link) ? '' : $term_link;
        }

        return array('url' => $url, 'target' => $target, 'label' => $label);
    }
}

if (! function_exists('scy_render_collection_blocks')) {
    /**
     * Print the alternating collection list.
     *
     * @param int $current_term_id Term whose page is being viewed, so its row
     *                             can be marked. 0 on a normal page.
     */
    function scy_render_collection_blocks($current_term_id = 0)
    {
        $blocks = scy_get_collection_blocks();

        if (empty($blocks)) {
            return;
        }

        $current_term_id = (int) $current_term_id;
        $index           = 0;
        ?>
        <section class="coll-section">
            <div class="container-1440">
                <?php
                foreach ($blocks as $block) :
                    $index++;

                    $term   = $block['term'];
                    $number = $block['number'] ? $block['number'] : $index . '.';
                    $button = scy_collection_button_url($block);

                    $classes = 'coll-block';
                    if (0 === $index % 2) {
                        // Every other row flips the image to the opposite side.
                        $classes .= ' reverse';
                    }
                    if ($current_term_id && (int) $term->term_id === $current_term_id) {
                        $classes .= ' is-current';
                    }
                    ?>
                    <article class="<?php echo esc_attr($classes); ?>" id="collection-<?php echo esc_attr($term->slug); ?>">
                        <?php if ($block['image']) : ?>
                            <div class="coll-media">
                                <img src="<?php echo esc_url($block['image']); ?>"
                                    alt="<?php echo esc_attr($block['title']); ?>" loading="lazy" />
                            </div>
                        <?php endif; ?>

                        <div class="coll-copy">
                            <div class="coll-num"><?php echo esc_html($number); ?></div>
                            <h3 class="coll-title"><?php echo esc_html($block['title']); ?></h3>

                            <?php if ($block['text']) : ?>
                                <p class="coll-text"><?php echo esc_html($block['text']); ?></p>
                            <?php endif; ?>

                            <?php if ($button['label'] && $button['url']) : ?>
                                <a href="<?php echo esc_url($button['url']); ?>" class="coll-btn"<?php echo $button['target'] ? ' target="' . esc_attr($button['target']) . '"' : ''; ?>><?php echo esc_html($button['label']); ?></a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php
    }
}
