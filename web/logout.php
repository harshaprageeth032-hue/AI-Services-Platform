<?php require 'includes/lib.php'; session_destroy(); session_start(); flash('You have been logged out.'); redirect('login.php');
