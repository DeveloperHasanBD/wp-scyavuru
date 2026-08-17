<?php

/**
 * Page block import — shared helpers
 *
 * The page importers (inc/certifications.php, inc/our-story.php) build a page
 * out of ACF blocks by writing the block markup straight into post_content.
 * ACF stores a block's field values in that markup as a flat map of
 * `name => value` plus `_name => field_key` pairs, with repeaters flattened to
 * `rows_0_subfield`, so these helpers do that flattening once instead of every
 * importer inventing its own.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! function_exists('scy_block_markup')) {
    /**
     * Serialise one ACF block into post content.
     *
     * @param string $name Block name without the `acf/` prefix.
     * @param array  $data Flat ACF data map.
     * @return string
     */
    function scy_block_markup($name, $data)
    {
        $attributes = array(
            'name' => 'acf/' . $name,
            'data' => $data,
            'mode' => 'edit',
        );

        return '<!-- wp:acf/' . $name . ' ' . wp_json_encode($attributes) . ' /-->';
    }
}

if (! function_exists('scy_block_fields')) {
    /**
     * Flatten simple fields into ACF's block-data shape.
     *
     * @param array $fields name => array( field_key, value ).
     * @return array
     */
    function scy_block_fields($fields)
    {
        $data = array();

        foreach ($fields as $name => $pair) {
            $data[$name]       = $pair[1];
            $data['_' . $name] = $pair[0];
        }

        return $data;
    }
}

if (! function_exists('scy_block_repeater')) {
    /**
     * Flatten a repeater into ACF's block-data shape.
     *
     * Nested repeaters work by calling this again with the child's full prefix
     * (for example `cards_0_meta`) and merging the result.
     *
     * @param string $prefix    Field name, or the full prefix when nested.
     * @param string $key       Field key of the repeater itself.
     * @param array  $rows      List of rows: sub-field name => value.
     * @param array  $subfields sub-field name => field key.
     * @return array
     */
    function scy_block_repeater($prefix, $key, $rows, $subfields)
    {
        $data = array(
            $prefix       => count($rows),
            '_' . $prefix => $key,
        );

        foreach ($rows as $index => $row) {
            foreach ($subfields as $sub => $sub_key) {
                if (! array_key_exists($sub, $row)) {
                    continue;
                }

                $data[$prefix . '_' . $index . '_' . $sub]       = $row[$sub];
                $data['_' . $prefix . '_' . $index . '_' . $sub] = $sub_key;
            }
        }

        return $data;
    }
}

if (! function_exists('scy_block_content_is_generated')) {
    /**
     * Whether a page still holds nothing but the blocks an importer creates.
     *
     * Used instead of "is the page empty?" so a seeding bug can be corrected by
     * bumping a version, while a page an editor has actually worked on — one
     * carrying any other block, or any free text — is left untouched.
     *
     * @param string   $content  Raw post content.
     * @param string[] $expected Block names the importer writes.
     * @return bool
     */
    function scy_block_content_is_generated($content, $expected)
    {
        $content = trim((string) $content);

        if ('' === $content) {
            return true;
        }

        foreach (parse_blocks($content) as $block) {

            // The parser emits nameless blocks for the whitespace between them.
            if (empty($block['blockName'])) {
                if ('' !== trim((string) $block['innerHTML'])) {
                    return false;
                }
                continue;
            }

            if (! in_array($block['blockName'], $expected, true)) {
                return false;
            }
        }

        return true;
    }
}

if (! function_exists('scy_block_import_page')) {
    /**
     * Write generated block markup onto a page, once.
     *
     * The page is only (re)written while it is empty, while it still holds
     * exactly the content a previous run put there, or while it holds nothing
     * but this importer's own blocks — so a bug can be fixed by bumping the
     * version without ever discarding an editor's work.
     *
     * @param int      $page_id  Page to write to.
     * @param string   $content  Serialised block markup.
     * @param string   $option   Option name holding the applied version.
     * @param string   $version  Version being applied.
     * @param string[] $expected Block names this importer writes.
     * @return bool True when the page was written.
     */
    function scy_block_import_page($page_id, $content, $option, $version, $expected)
    {
        $page = get_post($page_id);

        if (! $page instanceof WP_Post) {
            return false;
        }

        $current = trim((string) $page->post_content);
        $seeded  = (string) get_option($option . '_hash');

        if ('' !== $current
            && md5($current) !== $seeded
            && ! scy_block_content_is_generated($current, $expected)
        ) {
            update_option($option, $version, false);
            return false;
        }

        /*
         * wp_update_post() unslashes what it is given, and the block markup is
         * JSON — its "\n" escapes would lose their backslash and turn line
         * breaks into stray "n" characters. Slash it back first.
         */
        wp_update_post(array(
            'ID'           => (int) $page->ID,
            'post_content' => wp_slash($content),
        ));

        update_option($option . '_hash', md5(trim($content)), false);
        update_option($option, $version, false);

        return true;
    }
}

if (! function_exists('scy_block_image')) {
    /**
     * Resolve an ACF image value (array, ID or URL) to a URL + alt pair.
     *
     * Blocks receive whatever shape the field was saved in, so every template
     * normalises through here rather than assuming one of them.
     *
     * @param mixed  $image    Field value.
     * @param string $fallback Alt text to use when the attachment has none.
     * @return array { url, alt }
     */
    function scy_block_image($image, $fallback = '')
    {
        $url = '';
        $alt = $fallback;

        if (is_array($image)) {
            $url = isset($image['url']) ? $image['url'] : '';
            if (! $alt && ! empty($image['alt'])) {
                $alt = $image['alt'];
            }
        } elseif (is_numeric($image)) {
            $url = (string) wp_get_attachment_image_url((int) $image, 'large');
            if (! $alt) {
                $alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true);
            }
        } elseif (is_string($image)) {
            $url = $image;
        }

        return array('url' => $url, 'alt' => $alt);
    }
}

if (! function_exists('scy_block_link')) {
    /**
     * Normalise an ACF link value.
     *
     * @param mixed  $link  Field value (array, URL string or empty).
     * @param string $label Fallback label.
     * @return array { url, title, target }
     */
    function scy_block_link($link, $label = '')
    {
        $url    = '';
        $title  = $label;
        $target = '';

        if (is_array($link)) {
            $url    = isset($link['url']) ? $link['url'] : '';
            $target = ! empty($link['target']) ? $link['target'] : '';
            if (! $title && ! empty($link['title'])) {
                $title = $link['title'];
            }
        } elseif (is_string($link)) {
            $url = $link;
        }

        return array('url' => $url, 'title' => $title, 'target' => $target);
    }
}

if (! function_exists('scy_block_paragraphs')) {
    /**
     * Split a textarea value into paragraphs on blank lines.
     *
     * @param string $text Raw field value.
     * @return string[]
     */
    function scy_block_paragraphs($text)
    {
        if (! $text) {
            return array();
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\R\s*\R/', (string) $text)),
            'strlen'
        ));
    }
}
