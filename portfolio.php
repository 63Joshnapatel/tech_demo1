<?php
$page = 'portfolio';
$title = 'Portfolio – Techvizor';
include __DIR__ . '/include/tv_header.php';
?>
<script>window.TV_PAGE = 'portfolio';</script>
<template id="tpl-portfolio">
<?php include __DIR__ . '/sections/portfolio/01-hero.php'; ?>
<?php include __DIR__ . '/sections/portfolio/02-viewer.php'; ?>
</template>
<?php include __DIR__ . '/include/tv_footer.php'; ?>
