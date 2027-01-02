<?php
$page = 'about';
$title = 'About Us | Techvizor, Surat';
include __DIR__ . '/include/tv_header.php';
?>
<script>window.TV_PAGE = 'about';</script>
<template id="tpl-about">
<?php include __DIR__ . '/sections/about/01-hero.php'; ?>
<?php include __DIR__ . '/sections/about/02-who.php'; ?>
<?php include __DIR__ . '/sections/about/03-what.php'; ?>
<?php include __DIR__ . '/sections/about/04-block.php'; ?>
<?php include __DIR__ . '/sections/about/05-block-2.php'; ?>
<?php include __DIR__ . '/sections/about/06-block-3.php'; ?>
<?php include __DIR__ . '/sections/about/07-why.php'; ?>
<?php include __DIR__ . '/sections/about/08-block-4.php'; ?>
</template>
<?php include __DIR__ . '/include/tv_footer.php'; ?>
