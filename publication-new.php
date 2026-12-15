<?php
/**
 * 301 Permanent Redirect from legacy publication-new.php to publication.php
 */
$query = $_SERVER['QUERY_STRING'] ?? '';
$target = 'publication.php' . ($query !== '' ? '?' . $query : '');
header('Location: ' . $target, true, 301);
exit;
