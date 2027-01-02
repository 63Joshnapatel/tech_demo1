<?php
$page = 'legal';
$title = 'Privacy Policy, Terms and Conditions & Refund Policy | Techvizor';
include __DIR__ . '/include/tv_header.php';
?>
<script>window.TV_PAGE = 'legal';</script>
<template id="tpl-legal">
<?php include __DIR__ . '/sections/legal/01-hero.php'; ?>
<?php include __DIR__ . '/sections/legal/02-privacy.php'; ?>
<?php include __DIR__ . '/sections/legal/03-terms.php'; ?>
<?php include __DIR__ . '/sections/legal/04-refund.php'; ?>
</template>
<?php include __DIR__ . '/include/tv_footer.php'; ?>
