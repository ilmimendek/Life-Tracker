<?php require 'config/config.php';
session_destroy(); session_start(); flash('info', 'Kamu sudah keluar.'); redirect('login.php');
