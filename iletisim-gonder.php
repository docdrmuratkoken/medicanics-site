<?php
// İletişim formu: mesajı e-posta ile iletir, sunucuda saklamaz.
$alici = 'iletisim@muratkoken.com';
$donus = '/iletisim.html';

function git($durum) {
    global $donus;
    header('Location: ' . $donus . '?durum=' . $durum, true, 303);
    exit;
}
function alan($ad, $azami) {
    $d = isset($_POST[$ad]) && is_string($_POST[$ad]) ? trim($_POST[$ad]) : '';
    return function_exists('mb_substr') ? mb_substr($d, 0, $azami, 'UTF-8') : substr($d, 0, $azami);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ' . $donus, true, 303);
    exit;
}
// Bot tuzağı: gerçek kullanıcı bu gizli alanı görmez, bota başarılı gibi yanıt verilir.
if (alan('website', 200) !== '') {
    git('ok');
}

$ad     = str_replace(["\r", "\n"], ' ', alan('ad', 120));
$telefon= str_replace(["\r", "\n"], ' ', alan('telefon', 40));
$eposta = alan('eposta', 160);
$konu   = alan('konu', 40);
$mesaj  = alan('mesaj', 4000);

$konular = ['Randevu talebi', 'Genel bilgi', 'Ameliyat sonrası kontrol', 'Diğer'];
if (!in_array($konu, $konular, true)) {
    $konu = 'Diğer';
}
if ($ad === '' || $mesaj === '' || empty($_POST['kvkk'])
    || !filter_var($eposta, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $eposta)) {
    git('hata');
}

$govde = "Web sitesi iletişim formu\n\n"
       . "Ad Soyad: $ad\nTelefon: $telefon\nE-posta: $eposta\nKonu: $konu\n\nMesaj:\n$mesaj\n";
$baslik = '=?UTF-8?B?' . base64_encode('Web sitesi formu: ' . $konu) . '?=';
$ekler = "From: Web Sitesi <$alici>\r\n"
       . "Reply-To: $eposta\r\n"
       . "MIME-Version: 1.0\r\n"
       . "Content-Type: text/plain; charset=UTF-8\r\n"
       . "Content-Transfer-Encoding: 8bit\r\n";

git(mail($alici, $baslik, $govde, $ekler) ? 'ok' : 'hata');
