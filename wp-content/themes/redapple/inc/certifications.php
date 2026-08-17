<?php

/**
 * Certifications page — first-run content import
 *
 * Builds the CERTIFICATIONS page out of the blocks in
 * page-templates/pages-block/certifications/, filled with the copy and the
 * artwork from /scyavuru/certificazioni.html.
 *
 * Every graphic on the page — the banner photograph, the three certificate
 * logos, the five process icons, the download icon, the laboratory photo and
 * the world map — is imported into the Media Library first and referenced by
 * attachment ID. The blocks then read those IDs through ACF, so nothing on the
 * rendered page points at a file inside the theme folder and every image can be
 * swapped from the editor.
 *
 * Runs once, guarded by the `scy_certifications_import` option. Bump
 * SCY_CERT_IMPORT_VERSION to re-apply it; the page is only rewritten while it
 * is still empty, so an edited page is never overwritten.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

if (! defined('SCY_CERT_IMPORT_VERSION')) {
    define('SCY_CERT_IMPORT_VERSION', '5');
}

if (! function_exists('scy_cert_asset')) {
    /**
     * Import one of the page's graphics into the Media Library.
     *
     * @param string $file  File name inside assets/images/certificazioni/.
     * @param string $title Attachment title, also used as its alt text.
     * @return int Attachment ID, or 0 when the file is missing.
     */
    function scy_cert_asset($file, $title)
    {
        if (! function_exists('scy_import_theme_asset')) {
            return 0;
        }

        return (int) scy_import_theme_asset('assets/images/certificazioni/' . $file, $title);
    }
}

if (! function_exists('scy_certifications_import')) {
    /**
     * Create the CERTIFICATIONS page content, once.
     */
    function scy_certifications_import()
    {
        if (SCY_CERT_IMPORT_VERSION === get_option('scy_certifications_import')) {
            return;
        }

        if (! function_exists('acf_add_local_field_group')) {
            return; // ACF still loading — try again on the next admin request.
        }

        $page = get_page_by_path('certifications', OBJECT, 'page');

        if (! $page instanceof WP_Post) {
            return;
        }

        /* ------------------------------------------------ Media Library */

        $banner   = scy_cert_asset('sec-1/1.webp', __('Certifications banner', 'redapple'));
        $logo_ifs = scy_cert_asset('sec-3/1.svg', __('IFS Food', 'redapple'));
        $logo_brc = scy_cert_asset('sec-3/2.svg', __('BRCS Food Safety Certificated', 'redapple'));
        $logo_wha = scy_cert_asset('sec-3/3.svg', __('WHA World Halal Authority', 'redapple'));

        $icon_ingredients = scy_cert_asset('sec-4/1.svg', __('Ingredient selection', 'redapple'));
        $icon_production  = scy_cert_asset('sec-4/2.svg', __('Production', 'redapple'));
        $icon_laboratory  = scy_cert_asset('sec-4/3.svg', __('Laboratory testing', 'redapple'));
        $icon_packaging   = scy_cert_asset('sec-4/4.svg', __('Packaging', 'redapple'));
        $icon_distribution = scy_cert_asset('sec-4/5.svg', __('Worldwide distribution', 'redapple'));

        $map      = scy_cert_asset('sec-4/6.svg', __('Scyavuru export markets map', 'redapple'));
        $icon_dl  = scy_cert_asset('sec-4/7.svg', __('Download', 'redapple'));
        $lab_photo = scy_cert_asset('sec-4/8.webp', __('Scyavuru laboratory quality control', 'redapple'));

        // The site already ships one sample PDF for product data sheets; the
        // download buttons point at it so they are real links rather than "#".
        $sample_pdf = function_exists('scy_data_sheet_attachment_id')
            ? (int) scy_data_sheet_attachment_id()
            : 0;

        /* -------------------------------------------- 1. Top banner */

        $sec_1 = scy_block_markup('certifications-sec-1', scy_block_fields(array(
            'banner_image'    => array('field_cert_sec_1_image', $banner),
            'crumb_label'     => array('field_cert_sec_1_crumb', 'Certifications'),
            'banner_title'    => array('field_cert_sec_1_title', 'Certifications & Quality'),
            'banner_subtitle' => array('field_cert_sec_1_subtitle', 'International standards. Certified excellence.'),
        )));

        /* -------------------------------------------- 2. Commitment */

        $sec_2 = scy_block_markup('certifications-sec-2', scy_block_fields(array(
            'separator_label' => array('field_cert_sec_2_sep', 'Our Commitment to Quality'),
            'commitment_text' => array('field_cert_sec_2_text', 'Every Scyavuru product is crafted under strict quality and food safety standards, ensuring consistency, traceability and excellence from raw ingredients to the finished product. Quality is at the heart of everything we do. From carefully selected raw materials to advanced production technologies, every step of our process is monitored to guarantee products that meet the highest international standards.'),
        )));

        /* ------------------------------------- 3. Certificate cards */

        $card_subfields = array(
            'logo'         => 'field_cert_card_logo',
            'name'         => 'field_cert_card_name',
            'text'         => 'field_cert_card_text',
            'file'         => 'field_cert_card_file',
            'button_label' => 'field_cert_card_button',
        );

        $meta_subfields = array(
            'label' => 'field_cert_meta_label',
            'value' => 'field_cert_meta_value',
        );

        $shared_meta = array(
            array('label' => 'Issued',      'value' => 'January 2026'),
            array('label' => 'Valid Until', 'value' => 'January 2027'),
            array('label' => 'Version',     'value' => '8.0'),
        );

        $cards = array(
            array(
                'logo'         => $logo_ifs,
                'name'         => 'IFS Food',
                'text'         => 'Recognized internationally for ensuring food safety, quality and legal compliance throughout the production process.',
                'file'         => $sample_pdf,
                'button_label' => 'Download Certificate',
            ),
            array(
                'logo'         => $logo_brc,
                'name'         => 'BRCS Food Safety Certificated',
                'text'         => 'Global certification demonstrating our commitment to rigorous quality management and food safety practices.',
                'file'         => $sample_pdf,
                'button_label' => 'Download Certificate',
            ),
            array(
                'logo'         => $logo_wha,
                'name'         => 'WHA World Halal Authority',
                'text'         => 'Recognized internationally for ensuring food safety, quality and legal compliance throughout the production process.',
                'file'         => $sample_pdf,
                'button_label' => 'Download Certificate',
            ),
        );

        $sec_3_data = scy_block_fields(array(
            'separator_label' => array('field_cert_sec_3_sep', 'Our Certifications'),
        ));

        $sec_3_data = array_merge(
            $sec_3_data,
            scy_block_repeater('cards', 'field_cert_sec_3_cards', $cards, $card_subfields)
        );

        // Nested repeater: the same three details on every card.
        foreach (array_keys($cards) as $index) {
            $sec_3_data = array_merge(
                $sec_3_data,
                scy_block_repeater(
                    'cards_' . $index . '_meta',
                    'field_cert_card_meta',
                    $shared_meta,
                    $meta_subfields
                )
            );
        }

        $sec_3 = scy_block_markup('certifications-sec-3', $sec_3_data);

        /* -------------------------------------- 4. Quality process */

        $steps = array(
            array('icon' => $icon_ingredients,  'label' => "Ingredient\nSelection"),
            array('icon' => $icon_production,   'label' => 'Production'),
            array('icon' => $icon_laboratory,   'label' => "Laboratory\nTesting"),
            array('icon' => $icon_packaging,    'label' => 'Packaging'),
            array('icon' => $icon_distribution, 'label' => "Worldwide\nDistribution"),
        );

        $documents = array(
            array('name' => 'Company Profile',            'file' => $sample_pdf, 'type' => 'PDF'),
            array('name' => 'Product Catalogue',          'file' => $sample_pdf, 'type' => 'PDF'),
            array('name' => 'Technical Data Sheets',      'file' => $sample_pdf, 'type' => 'PDF'),
            array('name' => 'Nutritional Specifications', 'file' => $sample_pdf, 'type' => 'PDF'),
            array('name' => 'Private Label Brochure',     'file' => $sample_pdf, 'type' => 'PDF'),
        );

        $sec_4_data = scy_block_fields(array(
            'separator_label' => array('field_cert_sec_4_sep', 'Our Quality Process'),
            'docs_title'      => array('field_cert_docs_title', 'Technical documents'),
            'docs_intro'      => array('field_cert_docs_intro', 'Our production facilities operate under rigorous hygiene protocols, continuous quality monitoring and full product traceability, ensuring that every batch meets the expectations of international markets.'),
            'download_icon'   => array('field_cert_docs_icon', $icon_dl),
            'media_image'     => array('field_cert_docs_media', $lab_photo),
            'markets_title'   => array('field_cert_markets_title', "Certified for\nInternational Markets"),
            'markets_text'    => array('field_cert_markets_text', 'Scyavuru proudly exports to more than 60 countries, meeting the quality and regulatory requirements of customers worldwide.'),
            'markets_map'     => array('field_cert_markets_map', $map),
        ));

        $sec_4_data = array_merge(
            $sec_4_data,
            scy_block_repeater('steps', 'field_cert_sec_4_steps', $steps, array(
                'icon'  => 'field_cert_step_icon',
                'label' => 'field_cert_step_label',
            )),
            scy_block_repeater('documents', 'field_cert_documents', $documents, array(
                'name' => 'field_cert_doc_name',
                'file' => 'field_cert_doc_file',
                'type' => 'field_cert_doc_type',
            ))
        );

        $sec_4 = scy_block_markup('certifications-sec-4', $sec_4_data);

        /* ------------------------------------------------ 5. Contact */

        // The dark contact band is the block the other pages already use, so
        // there is one set of form fields and one place to edit the copy.
        //
        // Its background is a Media Library image like everything else here:
        // the block deliberately clears the stylesheet's default photo
        // (.contact-block .contact-bg { background-image: none }), so leaving
        // the field empty would render the band flat black.
        $contact_bg = function_exists('scy_import_theme_asset')
            ? (int) scy_import_theme_asset('assets/images/home/sec-10/1.jpg', __('Contact section background', 'redapple'))
            : 0;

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

        $content = implode("\n\n", array($sec_1, $sec_2, $sec_3, $sec_4, $contact));

        scy_block_import_page(
            (int) $page->ID,
            $content,
            'scy_certifications_import',
            SCY_CERT_IMPORT_VERSION,
            array(
                'acf/certifications-sec-1',
                'acf/certifications-sec-2',
                'acf/certifications-sec-3',
                'acf/certifications-sec-4',
                'acf/contact-dark',
            )
        );
    }
}
add_action('admin_init', 'scy_certifications_import', 50);
