<!DOCTYPE html>
<html>
<head>
    <style>
        .label { font-weight: bold; width: 150px; }
        .content { margin-bottom: 20px; }
    </style>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <p>Assalamualaikum dan Salam Sejahtera,</p>
    <p>Tuan/Puan <strong>{{ $details['pic_name'] }}</strong>,</p>

    <p>Makluman, satu permohonan perundingan telah didaftarkan bagi pihak agensi anda oleh <strong>PMO Jabatan Digital Negara</strong>.</p>

    <div style="background: #f9f9f9; padding: 15px; border-left: 4px solid #4F46E5;">
        <p><strong>Butiran Permohonan:</strong></p>
        <table width="100%">
            <tr>
                <td class="label">Tajuk:</td>
                <td>{{ $details['tajuk'] }}</td>
            </tr>
            <tr>
                <td class="label">Kementerian:</td>
                <td>{{ $details['kementerian'] }}</td>
            </tr>
            <tr>
                <td class="label">Status:</td>
                <td><span style="color: #4F46E5; font-weight: bold;">BARU</span></td>
            </tr>
        </table>
    </div>
    {{-- KEMASKINI DI SINI: Menambah pautan ke Sistem SPP --}}
    <p>Anda boleh menyemak status permohonan ini dengan log masuk ke 
        <a href="http://10.29.53.162/pmo/login" class="btn-link">Sistem Perkhidmatan Perundingan (SPP)</a>.
    </p>

    <p>Sekian, terima kasih.</p>
    <hr>
    <p style="font-size: 0.8em; color: #777;">Ini adalah e-mel jana otomatik. Sila jangan balas e-mel ini.</p>
</body>
</html>