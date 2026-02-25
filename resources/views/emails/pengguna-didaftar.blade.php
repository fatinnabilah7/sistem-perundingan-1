<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaktifan Akaun SPP</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">

    <p>Assalamualaikum dan Salam Sejahtera.</p>
    <p>Tuan/Puan,</p>
    <p><strong>PENGAKTIFAN AKAUN SISTEM PERKHIDMATAN PERUNDINGAN (SPP)</strong></p>
    <br>
    <p>Dengan segala hormatnya perkara di atas adalah dirujuk.</p>
    <p>2. Adalah dimaklumkan bahawa akaun pengguna Tuan/Puan telah diwujudkan bagi tujuan capaian kepada Sistem Perkhidmatan Perundingan.</p>
    <p>Sistem permohonan perkhidmatan perundingan adalah platform bagi agensi sektor awam untuk memohon perkhidmatan perundingan digital, mengemukakan pertanyaan berhubung perkhidmatan perundingan digital yang ditawarkan oleh Bahagian Perundingan Digital, Jabatan Digital Negara.</p>
    <p>Berikut adalah butiran akaun Tuan/Puan:</p>
    <p><strong>ID Pengguna:</strong> {{ $user->email }}</p>
    <p><strong>Kata Laluan Sementara:</strong> {{ $password }}</p>
    <p>3. Tuan/Puan adalah dipohon untuk log masuk dan menukar kata laluan kepada kata laluan yang selamat.</p>
    <p>Sila klik di pautan berikut untuk log masuk: <a href="{{ route('agency.login') }}">{{ route('agency.login') }}</a></p>
    <p>4. Perhatian Tuan/Puan atas perkara ini didahului dengan ucapan terima kasih.</p>
    <p>Sekian.</p>
    <br>
    <p><strong>Pentadbir Sistem Perkhidmatan Perundingan</strong></p>
    <p>Bahagian Perundingan Digital</p>
    <p>Jabatan Digital Negara</p>

</body>
</html>
