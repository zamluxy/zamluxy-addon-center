// config.php
<?php
session_start();
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'zamluxy_addon';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Admin credentials
define('ADMIN_USERNAME', 'zamluxy');
define('ADMIN_PASSWORD', 'admin123');

// Social links (acak sesuai permintaan)
$whatsapp_links = [
    'https://whatsapp.com/channel/0029Vb6NBaz4o7qPgbiqvp16',
    'https://whatsapp.com/channel/0029Vb6NBaz4o7qPgbiqvp16'
];

$donate_links = [
    'https://saweria.co/ZamLuxyMC',
    'https://saweria.co/ZamLuxyMC'
];

// Pilih link acak
$random_whatsapp = $whatsapp_links[array_rand($whatsapp_links)];
$random_donate = $donate_links[array_rand($donate_links)];
?>