<?php
/**
 * WordPress Search Results Fallback Template
 *
 * @package DomagHolland
 */

$_GET['q'] = get_search_query();
require __DIR__ . '/archive-domag_product.php';
