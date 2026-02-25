<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <p>Assalamualaikum dan Salam Sejahtera,</p>
    <p>Tuan/Puan <strong>{{ $details['pic_name'] }}</strong>,</p>

    <p>Makluman, status permohonan perundingan anda telah dikemaskini oleh PMO JDN.</p>

    <div style="background: #f4f4f4; padding: 15px; border-left: 4px solid #f59e0b;">
        <p><strong>Butiran Kemaskini:</strong></p>
        <p><strong>Tajuk:</strong> {{ $details['tajuk'] }}</p>
        <p><strong>Status Baru:</strong> <span style="color: #4F46E5; font-weight: bold;">{{ $details['status_baru'] }}</span></p>
        <p><strong>Catatan/Ulasan:</strong> {{ $details['catatan'] ?? 'Tiada ulasan disediakan.' }}</p>
    </div>

    <p>Sila log masuk ke <a href="http://10.29.53.162/agency/login" class="btn-link">Sistem Perkhidmatan Perundingan (SPP)</a> untuk maklumat lanjut atau muat turun dokumen berkaitan.</p>

    <p>Sekian, terima kasih.</p>
</body>
</html>