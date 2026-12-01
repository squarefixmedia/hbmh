<?php
// Contact form handler for Hostinger (PHP). Sends website messages to the hospital inbox.
// Change $to if messages should go to a different address.
$to   = 'lalitpur@eha-health.org';
$from = 'website@' . preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');

$lang = (($_POST['lang'] ?? 'en') === 'hi') ? 'hi' : 'en';
$back = ($lang === 'hi') ? 'hi/contact.html' : 'contact.html';

function done($back, $ok) {
    header('Location: ' . $back . '?sent=' . ($ok ? '1' : '0') . '#formnote');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { done($back, false); }
if (!empty($_POST['website'])) { done($back, true); } // spam trap: real visitors never fill this

$clean = function ($v, $max) {
    $v = trim((string)$v);
    $v = str_replace(["\r", "\n", "%0a", "%0d"], ' ', $v);
    return mb_substr(strip_tags($v), 0, $max);
};
$name    = $clean($_POST['name'] ?? '', 100);
$phone   = $clean($_POST['phone'] ?? '', 20);
$message = mb_substr(strip_tags(trim((string)($_POST['message'] ?? ''))), 0, 2000);

if ($name === '' || $phone === '' || $message === '' || !preg_match('/^[0-9+\-\s()]{6,20}$/', $phone)) {
    done($back, false);
}

$subject = 'Website enquiry from ' . $name;
$body    = "New message from the HBMH website\n\n"
         . "Name: $name\nPhone: $phone\nLanguage: " . strtoupper($lang) . "\n\nMessage:\n$message\n";
$headers = "From: HBMH Website <$from>\r\nContent-Type: text/plain; charset=UTF-8\r\n";

$ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
done($back, $ok);
