<?php fireblade_extends('layouts.app'); ?>
<?php fireblade_section('title', 'Home Page'); ?>
<?php ob_start(); ?><?php $__section='content'; ?>
    <h1>Welcome to home</h1>
<?php fireblade_section($__section, ob_get_clean()); ?>
