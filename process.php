<?php
// Form gönderilmiş mi kontrol et
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Verileri al ve boşlukları temizle
    $name = trim($_POST["name"] ?? '');
    $surname = trim($_POST["surname"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $message = trim($_POST["message"] ?? '');

    // Alanlar boş mu kontrol et
    if (empty($name) || empty($surname) || empty($email) || empty($message)) {
        echo '
        <html lang="tr">
        <head>
            <meta charset="UTF-8">
            <title>Eksik Bilgi</title>
            <style>
                body { 
                    font-family: "Poppins", sans-serif;
                    background: linear-gradient(135deg, #f0f2f5, #e3e7eb);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }
                .box {
                    background: #fff;
                    padding: 40px;
                    border-radius: 16px;
                    text-align: center;
                    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
                }
                h2 {
                    color: #d9534f;
                }
                a {
                    display: inline-block;
                    margin-top: 20px;
                    color: #007bff;
                    text-decoration: none;
                }
                a:hover {
                    text-decoration: underline;
                }
            </style>
        </head>
        <body>
            <div class="box">
                <h2>Lütfen tüm alanları doldurunuz.</h2>
                <a href="index.html">Geri dön</a>
            </div>
        </body>
        </html>
        ';
        exit;
    }

    // teşekkür kısmı //
    echo "
    <html lang='tr'>
    <head>
        <meta charset='UTF-8'>
        <title>Teşekkürler</title>
        <style>
            body { 
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #f0f2f5, #e3e7eb);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .box {
                background: #fff;
                padding: 40px;
                border-radius: 16px;
                text-align: center;
                box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
                max-width: 430px;
            }
            h2 {
                color: #007bff;
                font-weight: 600;
                margin-bottom: 15px;
            }
            p {
                color: #333;
                font-size: 1rem;
            }
            a {
                display: inline-block;
                margin-top: 20px;
                color: #007bff;
                text-decoration: none;
            }
            a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>Teşekkürler, {$name} {$surname}!</h2>
            <p>Mesajınız alınmıştır. En kısa sürede sizinle iletişime geçeceğiz. İyi Günler.</p>
            <a href='index.html'>Geri dön</a>
        </div>
    </body>
    </html>
    ";
}
?>
