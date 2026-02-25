<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaktifan Akaun PMO</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <p>Salam Sejahtera,</p>
    <p><strong>{{ $pmo->name }}</strong>,</p>
    
    <p><strong>PENGAKTIFAN AKAUN PMO SISTEM PERKHIDMATAN PERUNDINGAN</strong></p>
    
    <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p>
    <p>Akaun anda telah didaftarkan. Berikut adalah maklumat log masuk anda:</p>
    
    <div style="background-color: #f4f4f4; padding: 15px; border-radius: 5px; margin: 20px 0;">
        <p style="margin: 0;"><strong>ID Pengguna:</strong> {{ $pmo->username }}</p>
    </div>

    <p>Sila klik pautan di bawah untuk mengaktifkan akaun anda. Pautan ini sah sehingga <strong>{{ $pmo->activation_token_expires_at->format('d/m/Y h:i A') }}</strong>.</p>
    
    <p style="margin-top: 25px;">
        <a href="{{ $activationLink }}" 
           style="background-color: #4F46E5; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">
           Aktifkan Akaun Sekarang
        </a>
    </p>

    <p style="font-size: 0.9em; color: #666; margin-top: 20px;">
        Selepas pengaktifan, anda digalakkan untuk menukar kata laluan anda melalui menu Profil atau menggunakan fungsi "Lupa Kata Laluan" jika perlu.
    </p>
    
    <br>
    <p>Sekian, terima kasih.</p>
    <p><strong>Pentadbir Sistem Perkhidmatan Perundingan</strong><br>
    Jabatan Digital Negara</p>

</body>
</html>