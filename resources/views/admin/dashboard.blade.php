<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Mount-Book</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --bg: #f8fafc;
            --card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --sidebar: #1e293b;
            --sidebar-text: #f1f5f9;
        }

        body { 
            margin: 0; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg); 
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            z-index: 10;
        }

        .sidebar-header {
            padding: 30px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.25rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header i { color: var(--primary); font-size: 1.5rem; }

        .nav-items { flex: 1; padding: 20px 0; }
        .nav-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }
        .nav-item.active, .nav-item:hover {
            color: white;
            background: rgba(255,255,255,0.05);
            border-left: 4px solid var(--primary);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Header */
        header {
            background: var(--card);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 5;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.2rem;
        }

        .logout-btn { 
            background: #ef4444; 
            color: white; 
            border: none; 
            padding: 8px 16px; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 600;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #dc2626; }

        /* Dashboard Container */
        .container { padding: 40px; }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.8rem;
        }
        .stat-icon.blue { background: #e0f2fe; color: #0284c7; }
        .stat-icon.green { background: #dcfce7; color: #16a34a; }
        .stat-icon.orange { background: #ffedd5; color: #ea580c; }

        .stat-info h3 { margin: 0; font-size: 0.9rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;}
        .stat-info p { margin: 5px 0 0; font-size: 1.8rem; font-weight: 800; color: var(--text-main); }

        /* Table Card */
        .card { 
            background: var(--card); 
            border-radius: 16px; 
            padding: 30px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
            border: 1px solid var(--border); 
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .card-header h2 { margin: 0; font-size: 1.25rem; font-weight: 700;}
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 16px; text-align: left; border-bottom: 1px solid var(--border); }
        th { color: var(--text-muted); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:last-child td { border-bottom: none; }
        tbody tr { transition: 0.2s; }
        tbody tr:hover { background: #f8fafc; }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
        }
        .badge.pending { background: #fef3c7; color: #d97706; }
        .badge.scanned { background: #dcfce7; color: #15803d; }
        .badge.completed { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        
        /* Media Queries for Mobile */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; flex-direction: row; overflow-x: auto; padding: 10px; box-sizing: border-box;}
            .sidebar-header { border-bottom: none; border-right: 1px solid rgba(255,255,255,0.1); padding: 10px; }
            .nav-items { display: flex; padding: 0; }
            .nav-item { padding: 10px; white-space: nowrap; border-left: none; border-bottom: 4px solid transparent;}
            .nav-item.active, .nav-item:hover { border-left: none; border-bottom: 4px solid var(--primary); }
            header { padding: 15px 20px; }
            .container { padding: 20px; }
            .stats-grid { grid-template-columns: 1fr; }
            .scan-container { flex-direction: column; align-items: stretch !important; gap: 15px;}
            .scan-container form { width: 100%; display: flex; flex-direction: column; }
            .scan-container input { width: 100% !important; }
        }
    </style>
    <!-- Include HTML5 QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-mountain-sun"></i>
            Mount-Book
        </div>
        <div class="nav-items">
            <a href="#" class="nav-item active">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
        </div>
    </div>

    <div class="main-content">
        <header>
            <div style="font-size: 1.2rem; font-weight: 600; color: var(--text-muted);">
                Overview
            </div>
            <div class="user-profile">
                <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                <span class="desktop-only">{{ Auth::user()->full_name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="margin-left: 10px;">
                    @csrf
                    <button class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
                </form>
            </div>
        </header>
        
        <div class="container">
            @if(session('error'))
                <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;"><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div style="background: #dcfce7; color: #15803d; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
            @endif

            <div class="card" style="margin-bottom: 30px; background: linear-gradient(135deg, #1e293b, #0f172a); color: white; border: none;">
                <div class="scan-container" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="margin: 0 0 10px; font-size: 1.5rem;"><i class="fa-solid fa-qrcode" style="color: var(--primary);"></i> Validasi E-Ticket / Check-In</h2>
                        <p style="margin: 0; color: #94a3b8; font-size: 0.95rem; margin-bottom: 15px;">Masukkan ID Booking atau Scan QR Code pendaki untuk memvalidasi tiket masuk basecamp.</p>
                        
                        <div id="reader" style="width: 100%; max-width: 400px; border-radius: 8px; overflow: hidden; display: none;"></div>
                        <button id="btn-scan-qr" type="button" style="background: #3b82f6; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-bottom: 10px;"><i class="fa-solid fa-camera"></i> Scan QR Code via Kamera</button>
                    </div>
                    <form action="{{ route('admin.scan') }}" method="POST" style="display: flex; gap: 10px;">
                        @csrf
                        <input type="text" id="booking_id_input" name="booking_id" placeholder="ID Booking..." required style="padding: 12px 20px; border-radius: 8px; border: none; outline: none; font-size: 1rem; width: 200px;">
                        <button type="submit" style="background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 1rem;"><i class="fa-solid fa-check"></i> Validasi Tiket</button>
                    </form>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fa-solid fa-ticket"></i></div>
                    <div class="stat-info">
                        <h3>Total Booking</h3>
                        <p>{{ count($bookings) }}</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-info">
                        <h3>Total Pendaki</h3>
                        <p>{{ $bookings->sum('jml_orang') }}</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fa-solid fa-wallet"></i></div>
                    <div class="stat-info">
                        <h3>Total Pendapatan (Scanned)</h3>
                        <p>Rp {{ number_format($bookings->where('status', 'scanned')->sum('total_bayar'), 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="card" style="overflow-x: auto;">
                <div class="card-header">
                    <h2>Riwayat Transaksi Pendakian</h2>
                    <button style="background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;"><i class="fa-solid fa-download"></i> Export</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pendaki</th>
                            <th>Gunung / Jalur</th>
                            <th>Tanggal</th>
                            <th>Rombongan</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $b)
                        <tr>
                            <td style="font-weight: 700; color: var(--primary);">#{{ str_pad($b->id_booking, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div style="font-weight: 600;">{{ $b->user->full_name }}</div>
                            </td>
                            <td>
                                <div>{{ $b->jalur->gunung->nama_gunung }}</div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);"><i class="fa-solid fa-route"></i> {{ $b->jalur->nama_jalur }}</div>
                            </td>
                            <td>{{ date('d M Y', strtotime($b->tgl_mendaki)) }}</td>
                            <td>{{ $b->jml_orang }} org</td>
                            <td style="font-weight: 600;">Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                            <td style="display: flex; gap: 10px; align-items: center;">
                                <span class="badge {{ $b->status == 'pending' ? 'pending' : ($b->status == 'completed' ? 'completed' : 'scanned') }}">
                                    {{ $b->status == 'completed' ? 'Selesai Turun' : ucfirst($b->status) }}
                                </span>
                                
                                @if($b->status === 'pending')
                                <form action="{{ route('admin.scan') }}" method="POST" onsubmit="return confirm('Validasi check-in pendaki ini secara manual?');">
                                    @csrf
                                    <input type="hidden" name="booking_id" value="MB-TICKET-{{ $b->id_booking }}">
                                    <button type="submit" style="background: none; border: none; color: #10b981; cursor: pointer; padding: 5px; opacity: 0.7; transition: 0.3s;" title="Check-In Manual" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">
                                        <i class="fa-solid fa-clipboard-check"></i>
                                    </button>
                                </form>
                                @elseif($b->status === 'scanned')
                                <form action="{{ route('admin.booking.complete', $b->id_booking) }}" method="POST" onsubmit="return confirm('Tandai pendaki ini telah turun dengan selamat?');">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; color: #0284c7; cursor: pointer; padding: 5px; opacity: 0.7; transition: 0.3s;" title="Tandai Selesai Turun" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">
                                        <i class="fa-solid fa-person-walking-arrow-right"></i>
                                    </button>
                                </form>
                                @endif
                                
                                <form action="{{ route('admin.booking.destroy', $b->id_booking) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 5px; opacity: 0.7; transition: 0.3s;" title="Hapus" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada data transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnScan = document.getElementById('btn-scan-qr');
            const readerDiv = document.getElementById('reader');
            const inputBookingId = document.getElementById('booking_id_input');
            let html5QrcodeScanner = null;

            btnScan.addEventListener('click', function() {
                if (readerDiv.style.display === 'none') {
                    readerDiv.style.display = 'block';
                    btnScan.innerHTML = '<i class="fa-solid fa-xmark"></i> Tutup Scanner';
                    btnScan.style.background = '#ef4444';
                    
                    html5QrcodeScanner = new Html5QrcodeScanner(
                        "reader", { fps: 10 }, false);
                        
                    html5QrcodeScanner.render(function(decodedText, decodedResult) {
                        // Success callback
                        inputBookingId.value = decodedText;
                        html5QrcodeScanner.clear();
                        readerDiv.style.display = 'none';
                        btnScan.innerHTML = '<i class="fa-solid fa-camera"></i> Scan QR Code via Kamera';
                        btnScan.style.background = '#3b82f6';
                        // Auto submit form
                        inputBookingId.closest('form').submit();
                    }, function(errorMessage) {
                        // Error callback (ignore)
                    });
                } else {
                    if(html5QrcodeScanner) {
                        html5QrcodeScanner.clear();
                    }
                    readerDiv.style.display = 'none';
                    btnScan.innerHTML = '<i class="fa-solid fa-camera"></i> Scan QR Code via Kamera';
                    btnScan.style.background = '#3b82f6';
                }
            });
        });
    </script>
</body>
</html>
