<?php

/**
 * Retired — the blog index is rendered by index.php
 *
 * This file is no longer part of the template hierarchy: inc/blog.php filters
 * it out (see scy_blog_prefer_index_template()), so WordPress serves the posts
 * index from index.php instead.
 *
 * It is safe to delete this file. The include below is only a safety net in
 * case the filter is ever removed while the file is still on disk.
 *
 * @package redapple
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

require get_template_directory() . '/index.php';
