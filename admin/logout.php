<?php
require __DIR__.'/_common.php';secure_post();unset($_SESSION['admin_id'],$_SESSION['admin_activity'],$_SESSION['csrf']);session_regenerate_id(true);redirect_admin('login.php');
