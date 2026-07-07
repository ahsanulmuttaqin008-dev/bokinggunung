<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket | Mount-Book</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Outfit', sans-serif; background: #cbd5e1; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        .ticket-card { background: white; width: 100%; max-width: 400px; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); position: relative; }
        .header { background: #10b981; color: white; text-align: center; padding: 30px 20px; }
        .header h1 { margin: 0; font-size: 1.8rem; }
        .header p { margin: 5px 0 0; opacity: 0.9; }
        .content { padding: 30px; text-align: center; }
        .qr-box { background: #f8fafc; padding: 20px; border-radius: 12px; display: inline-block; margin-bottom: 20px; border: 1px dashed #cbd5e1; }
        .qr-box img { display: block; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 15px; text-align: left; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
        .info-label { color: #64748b; font-size: 0.9rem; }
        .info-value { font-weight: 600; color: #0f172a; }
        .btn-back { display: block; text-align: center; margin-top: 20px; color: #10b981; text-decoration: none; font-weight: 600; padding: 10px; border-radius: 8px; border: 2px solid #10b981; transition: 0.3s; }
        .btn-back:hover { background: #10b981; color: white; }
        
        /* Zigzag cut effect */
        .ticket-card::before, .ticket-card::after { content: ''; position: absolute; left: 0; width: 100%; height: 10px; background-size: 20px 20px; }
    </style>
</head>
<body>
    <div class="ticket-card">
        <div class="header">
            <h1>Mount-Book Pass</h1>
            <p>E-Ticket Digital Simaksi</p>
        </div>
        <div class="content">
            @if(session('success'))
                <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="qr-box">
                {!! $qrCode !!}
            </div>
            
            <div class="info-row">
                <span class="info-label">Booking ID</span>
                <span class="info-value">#{{ str_pad($booking->id_booking, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Gunung</span>
                <span class="info-value">{{ $booking->jalur->gunung->nama_gunung }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Jalur</span>
                <span class="info-value">{{ $booking->jalur->nama_jalur }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ date('d M Y', strtotime($booking->tgl_mendaki)) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Ketua Rombongan</span>
                <span class="info-value">{{ $booking->user->full_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Jumlah Rombongan</span>
                <span class="info-value">{{ $booking->jml_orang }} Orang</span>
            </div>
            
            <a href="{{ route('user.dashboard') }}#riwayat" class="btn-back">Kembali ke Riwayat Dashboard</a>
        </div>
    </div>
</body>
</html>
