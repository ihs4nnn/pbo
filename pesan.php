<?php

interface Notifikasi {
    public function kirim($pesan);
}

class Email implements Notifikasi {
    public function kirim($pesan) {
        echo "📧 [EMAIL]      : $pesan <br>";
    }
}

class SMS implements Notifikasi {
    public function kirim($pesan) {
        echo "📱 [SMS]        : $pesan <br>";
    }
}

class WhatsApp implements Notifikasi {
    public function kirim($pesan) {
        echo "💬 [WHATSAPP]   : $pesan <br>";
    }
}

echo "==============================<br>";
echo "     SISTEM NOTIFIKASI        <br>";
echo "==============================<br>";

$email = new Email();
$sms = new SMS();
$wa = new WhatsApp();

$email->kirim("Pesanan Anda berhasil dibuat");
$sms->kirim("Pesanan sedang diproses");
$wa->kirim("Pesanan telah dikirim");

echo "==============================";

?>