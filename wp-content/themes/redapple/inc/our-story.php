<?php

/**
 * Our Story page — first-run content import
 *
 * Builds the OUR STORY page out of the blocks in
 * page-templates/pages-block/our-story/, filled with the copy and the artwork
 * from /scyavuru/our-story.html.
 *
 * Every graphic — the banner, the facility photograph, the world map and its
 * three stat icons, the sustainability banner and its four icons, the
 * certification logos and laboratory photo, the five timeline icons, the five
 * gallery photographs and the two card backgrounds — is imported into the Media
 * Library first and referenced by attachment ID, so nothing on the rendered
 * page points at a file inside the theme folder.
 *
 * Runs once, guarded by the `scy_our_story_import` option. Bump
 * SCY_STORY_IMPORT_VERSION to re-apply it; scy_block_import_page() refuses to
 * touch a page an editor has worked on.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! defined('SCY_STORY_IMPORT_VERSION')) {
    define('SCY_STORY_IMPORT_VERSION', '2');
}

if (! function_exists('scy_story_asset')) {
    /**
     * Import one of the page's graphics into the Media Library.
     *
     * @param string $path  Path under assets/images/.
     * @param string $title Attachment title, also used as its alt text.
     * @return int Attachment ID, or 0 when the file is missing.
     */
    function scy_story_asset($path, $title)
    {
        if (! function_exists('scy_import_theme_asset')) {
            return 0;
        }

        return (int) scy_import_theme_asset('assets/images/' . $path, $title);
    }
}

if (! function_exists('scy_our_story_import')) {
    /**
     * Create the OUR STORY page content, once.
     */
    function scy_our_story_import()
    {
        if (SCY_STORY_IMPORT_VERSION === get_option('scy_our_story_import')) {
            return;
        }

        if (! function_exists('acf_add_local_field_group')) {
            return; // ACF still loading — try again on the next admin request.
        }

        $page = get_page_by_path('our-story', OBJECT, 'page');

        if (! $page instanceof WP_Post) {
            return;
        }

        /* ------------------------------------------------ Media Library */

        $banner   = scy_story_asset('our-story/sec-1/1.jpg', __('Our Story banner', 'redapple'));
        $facility = scy_story_asset('our-story/sec-2/1.jpg', __('Pistachio paste and granules production line', 'redapple'));
        $world    = scy_story_asset('our-story/sec-2/2.svg', __('Scyavuru global presence map', 'redapple'));

        $stat_countries  = scy_story_asset('our-story/sec-2/icons/1.svg', __('Countries', 'redapple'));
        $stat_continents = scy_story_asset('our-story/sec-2/icons/2.svg', __('Continents', 'redapple'));
        $stat_consumers  = scy_story_asset('our-story/sec-2/icons/3.svg', __('Consumers', 'redapple'));

        $eco_bg    = scy_story_asset('home/sec-8/1.jpg', __('Sustainability banner', 'redapple'));
        $eco_solar = scy_story_asset('home/sec-8/icons/1.svg', __('Solar energy', 'redapple'));
        $eco_zero  = scy_story_asset('home/sec-8/icons/2.svg', __('Zero-impact production', 'redapple'));
        $eco_nature = scy_story_asset('home/sec-8/icons/3.svg', __('Respect for nature', 'redapple'));
        $eco_ahead = scy_story_asset('home/sec-8/icons/4.svg', __('Looking ahead', 'redapple'));

        $cert_photo = scy_story_asset('home/sec-4/1.jpg', __('Certified quality control in the Scyavuru laboratory', 'redapple'));
        $cert_brcs  = scy_story_asset('home/sec-4/icons/1.svg', __('BRCS Food Safety Certificated', 'redapple'));
        $cert_ifs   = scy_story_asset('home/sec-4/icons/2.svg', __('IFS Food', 'redapple'));
        $cert_wha   = scy_story_asset('home/sec-4/icons/3.svg', __('World Halal Authority', 'redapple'));

        $tl_icons = array();
        foreach (range(1, 5) as $n) {
            $tl_icons[$n] = scy_story_asset(
                'our-story/sec-5/' . $n . '.svg',
                sprintf(/* translators: %d: milestone number. */ __('Timeline milestone %d', 'redapple'), $n)
            );
        }

        $gallery_alts = array(
            1 => __('Scyavuru heritage', 'redapple'),
            2 => __('Scyavuru cultivation', 'redapple'),
            3 => __('Scyavuru estate', 'redapple'),
            4 => __('Scyavuru production', 'redapple'),
            5 => __('Scyavuru worldwide', 'redapple'),
        );

        $gallery_ids = array();
        foreach ($gallery_alts as $n => $alt) {
            $gallery_ids[$n] = scy_story_asset('our-story/sec-5/' . $n . '.jpg', $alt);
        }

        $card_catalogue = scy_story_asset('our-story/sec-5/6.jpg', __('Scyavuru catalogue', 'redapple'));
        $card_boutique  = scy_story_asset('our-story/sec-5/7.jpg', __('Scyavuru boutique in Sicily', 'redapple'));

        $contact_bg = scy_story_asset('home/sec-10/1.jpg', __('Contact section background', 'redapple'));

        // The site already ships one sample PDF; the catalogue button points at
        // it so the link is real rather than "#".
        $sample_pdf_url = function_exists('scy_data_sheet_url') ? scy_data_sheet_url() : '';

        /* -------------------------------------------- 1. Top banner */

        $sec_1 = scy_block_markup('our-story-sec-1', scy_block_fields(array(
            'banner_image'    => array('field_story_sec_1_image', $banner),
            'crumb_label'     => array('field_story_sec_1_crumb', 'Company'),
            'banner_title'    => array('field_story_sec_1_title', 'Three Generations of Sicilian Excellence'),
            'banner_subtitle' => array('field_story_sec_1_subtitle', 'A story shaped by family, heritage, and passion—continuously evolving since 1980.'),
        )));

        /* ----------------------------------------- 2. Our production */

        $facility_text = "Our state-of-the-art production facility is dedicated to the processing of premium pistachios, where we carefully craft Pure Pistachio Paste and high-quality Pistachio Granules. Equipped with advanced technologies and strictly controlled manufacturing processes, our facility preserves the natural aroma, flavor and nutritional properties of the pistachio throughout every stage of production.\n\nDesigned to meet the highest international food safety standards, our production site guarantees fresh, fully traceable and environmentally responsible products, meeting the expectations of a continuously growing global market.";

        $sec_2_data = scy_block_fields(array(
            'separator_label' => array('field_story_sec_2_sep', 'Our Production'),
            'heading'         => array('field_story_sec_2_heading', 'Two Facilities, One Commitment to Quality.'),
            'lead'            => array('field_story_sec_2_lead', 'Two dedicated production facilities, innovative manufacturing processes and rigorous quality controls work together to ensure the excellence of every Scyavuru product.'),
            'gp_title'        => array('field_story_gp_title', 'Sicilian Excellence, Shared with the World'),
            'gp_text'         => array('field_story_gp_text', 'We proudly export our products to more than 60 countries, bringing the authentic flavors of Sicily to retailers, distributors, food professionals and consumers across the globe.'),
            'gp_map'          => array('field_story_gp_map', $world),
        ));

        $sec_2_data = array_merge(
            $sec_2_data,
            scy_block_repeater('facilities', 'field_story_facilities', array(
                array(
                    'image' => $facility,
                    'title' => 'Pure Pistachio Paste & Granules Production',
                    'text'  => $facility_text,
                ),
            ), array(
                'image' => 'field_story_facility_image',
                'title' => 'field_story_facility_title',
                'text'  => 'field_story_facility_text',
            )),
            scy_block_repeater('gp_stats', 'field_story_gp_stats', array(
                array('icon' => $stat_countries,  'number' => '+60',      'label' => 'Countries'),
                array('icon' => $stat_continents, 'number' => '5',        'label' => 'Continents'),
                array('icon' => $stat_consumers,  'number' => 'Millions', 'label' => 'of Consumers'),
            ), array(
                'icon'   => 'field_story_gp_stat_icon',
                'number' => 'field_story_gp_stat_number',
                'label'  => 'field_story_gp_stat_label',
            )),
            scy_block_repeater('gp_legend', 'field_story_gp_legend', array(
                array('color' => '#F5A623', 'label' => 'Retail Partners'),
                array('color' => '#8BC34A', 'label' => 'Distributors'),
                array('color' => '#E5322D', 'label' => 'Food Service'),
            ), array(
                'color' => 'field_story_gp_legend_color',
                'label' => 'field_story_gp_legend_label',
            ))
        );

        $sec_2 = scy_block_markup('our-story-sec-2', $sec_2_data);

        /* ----------------------------------------- 3. Sustainability */

        $sec_3_data = scy_block_fields(array(
            'separator_label' => array('field_story_sec_3_sep', 'Sustainability'),
            'bg_image'        => array('field_story_sec_3_bg', $eco_bg),
            'watermark'       => array('field_story_sec_3_watermark', 'zero.'),
            'title'           => array('field_story_sec_3_title', "Powered by Nature.\nDriven by Sustainability"),
            'text'            => array('field_story_sec_3_text', 'From cultivation to production, we believe that respect for nature is an essential part of quality. Our entire production facility is powered by solar energy, allowing us to create every product through a sustainable process with virtually zero environmental impact. For us, true excellence begins in harmony with the land that inspires it.'),
        ));

        $sec_3_data = array_merge(
            $sec_3_data,
            scy_block_repeater('features', 'field_story_eco_features', array(
                array(
                    'icon'        => $eco_solar,
                    'title'       => '100% Solar Energy',
                    'description' => 'Our entire production facility is powered by clean, renewable solar energy.',
                ),
                array(
                    'icon'        => $eco_zero,
                    'title'       => 'Zero-Impact Production',
                    'description' => 'We minimize emissions through responsible manufacturing practices and sustainable technologies.',
                ),
                array(
                    'icon'        => $eco_nature,
                    'title'       => 'Respect for Nature',
                    'description' => 'We protect the land, promote biodiversity and support the local communities that make our work possible.',
                ),
                array(
                    'icon'        => $eco_ahead,
                    'title'       => 'Looking Ahead',
                    'description' => 'Innovation, research and continuous improvement guide us toward a more sustainable future every day.',
                ),
            ), array(
                'icon'        => 'field_story_eco_icon',
                'title'       => 'field_story_eco_title',
                'description' => 'field_story_eco_desc',
            ))
        );

        $sec_3 = scy_block_markup('our-story-sec-3', $sec_3_data);

        /* ----------------------------------------- 4. Certifications */

        // The "Read more" button goes to the Certifications page when it exists.
        $cert_page = get_page_by_path('certifications', OBJECT, 'page');
        $cert_url  = ($cert_page instanceof WP_Post) ? get_permalink($cert_page) : '';

        $sec_4_data = scy_block_fields(array(
            'separator_label' => array('field_story_sec_4_sep', 'Certifications'),
            'title'           => array('field_story_sec_4_title', "Certified quality from\nfarm to table"),
            'text'            => array('field_story_sec_4_text', 'Every product we create follows a carefully controlled and internationally certified production process. From the selection of premium ingredients to the final manufacturing stage, every step is monitored and fully traceable to ensure exceptional quality, food safety and regulatory compliance. Our certifications reflect our commitment to delivering products your customers can trust.'),
            'image'           => array('field_story_sec_4_image', $cert_photo),
            'button_label'    => array('field_story_sec_4_btn_label', 'Read more'),
            'button_link'     => array('field_story_sec_4_btn_link', array(
                'title'  => 'Read more',
                'url'    => $cert_url,
                'target' => '',
            )),
        ));

        $sec_4_data = array_merge(
            $sec_4_data,
            scy_block_repeater('logos', 'field_story_cert_logos', array(
                array('image' => $cert_brcs, 'name' => 'BRCS Food Safety Certificated'),
                array('image' => $cert_ifs,  'name' => 'IFS Food'),
                array('image' => $cert_wha,  'name' => 'World Halal Authority'),
            ), array(
                'image' => 'field_story_cert_logo_image',
                'name'  => 'field_story_cert_logo_name',
            ))
        );

        $sec_4 = scy_block_markup('our-story-sec-4', $sec_4_data);

        /* --------------------------- 5. Timeline, gallery and cards */

        $sec_5_data = scy_block_fields(array(
            'separator_label' => array('field_story_sec_5_sep', 'Our Story'),
            'heading'         => array('field_story_sec_5_heading', 'Deep Roots. A Vision for the Future.'),
            'lead'            => array('field_story_sec_5_lead', 'For over three generations, the Tortorici Tornambè family has cultivated the land of Sicily with care, passion and respect, transforming its finest harvests into exceptional products enjoyed around the world.'),
        ));

        $sec_5_data = array_merge(
            $sec_5_data,
            scy_block_repeater('timeline', 'field_story_timeline', array(
                array('icon' => $tl_icons[1], 'year' => '1980', 'caption' => 'Our agricultural journey begins.'),
                array('icon' => $tl_icons[2], 'year' => '1990', 'caption' => 'Our cultivation expands.'),
                array('icon' => $tl_icons[3], 'year' => '2005', 'caption' => 'Scyavuru, our brand, is born.'),
                array('icon' => $tl_icons[4], 'year' => '2018', 'caption' => 'Our agricultural journey continues.'),
                array('icon' => $tl_icons[5], 'year' => 'Oggi', 'caption' => 'Present in over 60 countries worldwide.'),
            ), array(
                'icon'    => 'field_story_tl_icon',
                'year'    => 'field_story_tl_year',
                'caption' => 'field_story_tl_caption',
            )),
            scy_block_repeater('gallery', 'field_story_gallery', array(
                array('image' => $gallery_ids[1], 'caption' => 'Scyavuru heritage'),
                array('image' => $gallery_ids[2], 'caption' => 'Scyavuru cultivation'),
                array('image' => $gallery_ids[3], 'caption' => 'Scyavuru estate'),
                array('image' => $gallery_ids[4], 'caption' => 'Scyavuru production'),
                array('image' => $gallery_ids[5], 'caption' => 'Scyavuru worldwide'),
            ), array(
                'image'   => 'field_story_gallery_image',
                'caption' => 'field_story_gallery_caption',
            )),
            scy_block_repeater('cards', 'field_story_cards', array(
                array(
                    'image'        => $card_catalogue,
                    'title'        => 'Discover the Complete Scyavuru Collection',
                    'text'         => 'Discover the complete Scyavuru collection in one beautifully designed catalogue. Explore our gourmet specialties, product lines, packaging formats, technical information and private label solutions, all crafted with the authentic flavors and tradition of Sicily.',
                    'button_label' => 'Download Catalogue',
                    'button_link'  => array(
                        'title'  => 'Download Catalogue',
                        'url'    => $sample_pdf_url,
                        'target' => '_blank',
                    ),
                ),
                array(
                    'image'        => $card_boutique,
                    'title'        => 'Experience Scyavuru in Person',
                    'text'         => 'Experience the authentic Scyavuru world in our boutique located in Sicily. Discover our complete collection, exclusive products and seasonal specialties while enjoying a warm and personalized shopping experience.',
                    'button_label' => 'Plan Your Visit',
                    'button_link'  => array(
                        'title'  => 'Plan Your Visit',
                        'url'    => '#contact',
                        'target' => '',
                    ),
                ),
            ), array(
                'image'        => 'field_story_card_image',
                'title'        => 'field_story_card_title',
                'text'         => 'field_story_card_text',
                'button_label' => 'field_story_card_btn_label',
                'button_link'  => 'field_story_card_btn_link',
            ))
        );

        $sec_5 = scy_block_markup('our-story-sec-5', $sec_5_data);

        /* ------------------------------------------------ 6. Contact */

        // The dark contact band shared with the other pages, so there is one
        // set of form fields and one place to edit the copy.
        // Select the form explicitly rather than leaning on the block's runtime
        // fallback, so the admin dropdown shows what the page is actually using.
        $cf7_form_id = function_exists('scy_cf7_default_form_id') ? (int) scy_cf7_default_form_id() : 0;

        $contact = scy_block_markup('contact-dark', scy_block_fields(array(
            'bg_image'    => array('field_contact_dark_bg', $contact_bg),
            'label'       => array('field_contact_dark_label', 'Contact Us'),
            'title'       => array('field_contact_dark_title', "We're Here to Help"),
            'text'        => array('field_contact_dark_text', 'Have a question, a custom project, or would you like to learn more about our products? Complete the form below and a member of our team will get back to you as soon as possible.'),
            'cf7_form_id' => array('field_contact_dark_cf7', $cf7_form_id ? (string) $cf7_form_id : ''),
        )));

        /* -------------------------------------------------- Assemble */

        $content = implode("\n\n", array($sec_1, $sec_2, $sec_3, $sec_4, $sec_5, $contact));

        scy_block_import_page(
            (int) $page->ID,
            $content,
            'scy_our_story_import',
            SCY_STORY_IMPORT_VERSION,
            array(
                'acf/our-story-sec-1',
                'acf/our-story-sec-2',
                'acf/our-story-sec-3',
                'acf/our-story-sec-4',
                'acf/our-story-sec-5',
                'acf/contact-dark',
            )
        );
    }
}
add_action('admin_init', 'scy_our_story_import', 55);
