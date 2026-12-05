<?php
$lang=($_GET['lang']??'')==='ar'?'ar':'en';header('Location: index.php?lang='.$lang.'#contact',true,302);exit;
