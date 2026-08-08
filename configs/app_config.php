<?php
// date_default_timezone_set("Asia/Dhaka");
// $now = date("Y-m-d H:i:s");
//  $base_url = "https://ns.naimulhoque.xyz";

// Company / sender details shown on the printable invoice header.
// Edit these to match your business - used in views/pages/invoice/show.php
define("COMPANY_NAME", "NS Sports International");
define("COMPANY_LOGO", "assets/images/icon/logo.png");
define("COMPANY_ADDRESS_LINE1", "House-552, Road-07, Avenue-06");
define("COMPANY_ADDRESS_LINE2", "Mirpur DOHS, Dhaka-1216, Bangladesh");
define("COMPANY_PHONE", "+8801516543546");
define("COMPANY_EMAIL", "info@nssportsinternational.com");
define("COMPANY_FACEBOOK", "facebook.com/nssportsinternational");
define("SENDER_NAME", "Naimul Houque");
define("SENDER_ADDRESS_LINE1", "HOUSE-552, ROAD-07, AVENUE-06");
define("SENDER_ADDRESS_LINE2", "MIRPUR DOHS, DHAKA 1216.");
define("SENDER_PHONE", "+880 1323-175778");
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') ? 'https' : 'http';
$base_url = $protocol . '://' . $_SERVER['HTTP_HOST'].
  dirname($_SERVER['SCRIPT_NAME']) . '';

