<?php
session_start();
// Destroying All Sessions
if (session_destroy()) {
	// Redirecting To Home Page
	$_SESSION['pesan'] = 'Berhasil Logout';
	header('Location: login.php');
	exit;
}
