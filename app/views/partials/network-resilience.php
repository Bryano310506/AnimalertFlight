<?php
$netNonceValue = $csp_nonce ?? (class_exists('Flight', false) ? \Flight::app()->get('csp_nonce') : '');
$netNonce = htmlspecialchars((string) $netNonceValue, ENT_QUOTES, 'UTF-8');
?>
<link rel="stylesheet" href="/assets/network-resilience.css">
<script nonce="<?= $netNonce ?>" src="/assets/network-resilience.js" defer></script>
