<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore | Mount-Book</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --secondary: #3b82f6;
            --bg: #f8fafc;
            --card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        body { margin: 0; font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text-main); }
        
        /* Navbar */
        nav { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px); 
            padding: 15px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary-dark); display: flex; align-items: center; gap: 10px; text-decoration: none;}
        .nav-actions { display: flex; align-items: center; gap: 20px; }
        .user-greeting { font-weight: 500; color: var(--text-muted); }
        .logout-btn { 
            background: #ef4444; color: white; border: none; padding: 10px 20px; 
            border-radius: 8px; cursor: pointer; font-weight: 600; font-family: inherit;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #dc2626; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3); }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1589307357839-974f90117498?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            padding: 80px 20px;
            text-align: center;
            color: white;
        }
        .hero h1 { font-size: 3rem; margin: 0 0 15px; font-weight: 800; letter-spacing: -1px; }
        .hero p { font-size: 1.2rem; margin: 0 0 30px; opacity: 0.9; font-weight: 300;}
        
        .search-box {
            background: white; padding: 10px; border-radius: 12px;
            display: inline-flex; max-width: 600px; width: 100%; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .search-box input {
            flex: 1; border: none; padding: 15px 20px; font-size: 1.1rem;
            outline: none; border-radius: 8px; font-family: inherit;
        }
        .search-box button {
            background: var(--primary); color: white; border: none;
            padding: 15px 30px; border-radius: 8px; font-weight: 600; cursor: pointer;
            font-size: 1.1rem; font-family: inherit; transition: 0.3s;
        }
        .search-box button:hover { background: var(--primary-dark); }

        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .section-title { font-size: 2rem; font-weight: 800; margin-bottom: 30px; color: var(--text-main); }

        .alert { padding: 15px 20px; border-radius: 10px; margin-bottom: 30px; font-weight: 500; display: flex; align-items: center; gap: 10px;}
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #f87171;}
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #4ade80;}

        /* Grid */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px; margin-bottom: 60px;}
        
        .card { 
            background: var(--card); border-radius: 16px; overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid var(--border);
            transition: 0.3s; display: flex; flex-direction: column;
        }
        .card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        
        .card-img { height: 180px; background: #e2e8f0; position: relative; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }
        .badge-wilayah { position: absolute; top: 15px; right: 15px; background: rgba(15, 23, 42, 0.8); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; backdrop-filter: blur(4px); }
        
        .card-body { padding: 25px; flex: 1; display: flex; flex-direction: column; }
        .card-title { font-size: 1.4rem; font-weight: 800; margin: 0 0 10px; }
        .card-desc { color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0 0 20px; flex: 1; }
        .card-price { font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;}
        
        .booking-form { background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid var(--border); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 8px; color: var(--text-muted); }
        .form-group select, .form-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; box-sizing: border-box; outline: none;}
        .form-group select:focus, .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
        
        .btn-book { background: var(--text-main); color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: 600; font-family: inherit; cursor: pointer; transition: 0.3s; }
        .btn-book:hover { background: var(--primary); box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3); }

        /* History Table */
        .history-card { background: var(--card); padding: 30px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 16px; text-align: left; border-bottom: 1px solid var(--border); }
        th { color: var(--text-muted); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; }
        .ticket-btn { display: inline-flex; align-items: center; gap: 8px; background: #e0f2fe; color: #0284c7; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.3s; white-space: nowrap;}
        .ticket-btn:hover { background: #0284c7; color: white; }

        @media (max-width: 768px) {
            nav { flex-direction: column; gap: 15px; padding: 15px; }
            .hero { padding: 50px 15px; }
            .hero h1 { font-size: 2rem; }
            .search-box { flex-direction: column; gap: 10px; }
            .search-box input, .search-box button { width: 100%; box-sizing: border-box; }
            .grid { grid-template-columns: 1fr; }
            .history-card { padding: 15px; }
            th, td { padding: 10px; font-size: 0.9rem; }
            .btn-book, .ticket-btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
    <nav>
        <a href="#" class="logo"><i class="fa-solid fa-mountain-sun"></i> Mount-Book</a>
        <div class="nav-actions">
            <span class="user-greeting">Hai, {{ Auth::user()->full_name }}!</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</button>
            </form>
        </div>
    </nav>

    <div class="hero">
        <h1>Jelajahi Puncak Nusantara</h1>
        <p>Sistem Reservasi Pendakian Gunung Digital yang Terintegrasi</p>
        <form action="{{ route('user.dashboard') }}" method="GET" class="search-box">
            <select name="wilayah" onchange="this.form.submit()" style="flex: 1; border: none; padding: 15px 20px; font-size: 1.1rem; outline: none; border-radius: 8px; font-family: inherit; cursor: pointer; background: transparent; color: var(--text-main);">
                <option value="">🌍 Tampilkan Semua Wilayah</option>
                <option value="Jawa Timur" {{ request('wilayah') == 'Jawa Timur' ? 'selected' : '' }}>📍 Jawa Timur</option>
                <option value="Jawa Tengah" {{ request('wilayah') == 'Jawa Tengah' ? 'selected' : '' }}>📍 Jawa Tengah</option>
                <option value="Jawa Barat" {{ request('wilayah') == 'Jawa Barat' ? 'selected' : '' }}>📍 Jawa Barat</option>
                <option value="Bali" {{ request('wilayah') == 'Bali' ? 'selected' : '' }}>📍 Bali</option>
                <option value="Nusa Tenggara Barat" {{ request('wilayah') == 'Nusa Tenggara Barat' ? 'selected' : '' }}>📍 Nusa Tenggara Barat</option>
                <option value="Jambi" {{ request('wilayah') == 'Jambi' ? 'selected' : '' }}>📍 Jambi</option>
                <option value="Sulawesi Selatan" {{ request('wilayah') == 'Sulawesi Selatan' ? 'selected' : '' }}>📍 Sulawesi Selatan</option>
            </select>
            <button type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
        </form>
    </div>
    
    <div class="container">
        @if(session('error'))
            <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif

        <h2 class="section-title">Destinasi Terpopuler</h2>
        
        <!-- PANDUAN & LARANGAN SECTION -->
        <div class="rules-section" style="margin-bottom: 50px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <h3 style="color: #166534; margin-top: 0; display: flex; align-items: center; gap: 10px; font-size: 1.2rem;"><i class="fa-solid fa-circle-check"></i> Wajib Dilakukan (SOP)</h3>
                    <ul style="color: #15803d; line-height: 1.8; padding-left: 20px; margin-bottom: 0; font-weight: 500;">
                        <li>Membawa kartu identitas (KTP/SIM/Kartu Pelajar) asli.</li>
                        <li>Membawa perlengkapan standar pendakian (Tenda, Sleeping Bag, Jaket, dll).</li>
                        <li>Membawa turun kembali semua sampah logistik ke basecamp.</li>
                        <li>Melapor pada petugas basecamp (Check-In) sebelum naik dan setelah turun.</li>
                        <li>Saling menjaga kesopanan dan kelestarian alam sekitar.</li>
                    </ul>
                </div>
                
                <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    <h3 style="color: #991b1b; margin-top: 0; display: flex; align-items: center; gap: 10px; font-size: 1.2rem;"><i class="fa-solid fa-ban"></i> Larangan Keras</h3>
                    <ul style="color: #b91c1c; line-height: 1.8; padding-left: 20px; margin-bottom: 0; font-weight: 500;">
                        <li>Dilarang keras membuang sampah sembarangan di area gunung.</li>
                        <li>Dilarang memetik bunga Edelweis atau merusak flora/fauna apapun.</li>
                        <li>Dilarang membawa senjata tajam (kecuali pisau lipat/pisau dapur logistik).</li>
                        <li>Dilarang membawa minuman keras dan obat-obatan terlarang.</li>
                        <li>Dilarang membuat api unggun langsung di tanah (gunakan nesting/kompor).</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="grid">
            @foreach($gunungs as $g)
            <div class="card">
                <div class="card-img" style="background: linear-gradient(135deg, #{{ substr(md5($g->nama_gunung), 0, 6) }}, #{{ substr(md5($g->nama_gunung), 6, 6) }}); display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-mountain" style="font-size: 4rem; color: rgba(255,255,255,0.7);"></i>
                    <span class="badge-wilayah"><i class="fa-solid fa-location-dot"></i> {{ $g->wilayah }}</span>
                </div>
                <div class="card-body">
                    <h3 class="card-title">{{ $g->nama_gunung }}</h3>
                    <p class="card-desc">{{ $g->deskripsi }}</p>
                    <div class="card-price">
                        <i class="fa-solid fa-tag"></i> Rp {{ number_format($g->tarif_dasar, 0, ',', '.') }} <span style="font-size: 0.8rem; font-weight: 500; color: var(--text-muted);">/ orang</span>
                    </div>
                    
                    <form action="{{ route('user.book') }}" method="POST" class="booking-form">
                        @csrf
                        <div class="form-group">
                            <label><i class="fa-solid fa-route"></i> Jalur Pendakian</label>
                            <select name="id_jalur" required>
                                <option value="">-- Pilih Jalur --</option>
                                @foreach($g->jalurs as $j)
                                <option value="{{ $j->id_jalur }}">{{ $j->nama_jalur }} (Maks {{ $j->kapasitas_max }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label><i class="fa-regular fa-calendar-check"></i> Tanggal</label>
                                <input type="date" name="tgl_mendaki" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-users"></i> Jml Orang</label>
                                <input type="number" name="jml_orang" min="1" required>
                            </div>
                        </div>
                        <button type="submit" class="btn-book">Reservasi Sekarang</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="history-card" id="riwayat">
            <h2 class="section-title" style="margin-bottom: 20px;">Riwayat Perjalanan Anda</h2>
            @if($myBookings->count() > 0)
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tujuan</th>
                            <th>Jalur</th>
                            <th>Tanggal</th>
                            <th>Rombongan</th>
                            <th>Total Pembayaran</th>
                            <th>Tiket Simaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myBookings as $b)
                        <tr>
                            <td style="font-weight: 700;">{{ $b->jalur->gunung->nama_gunung }}</td>
                            <td><i class="fa-solid fa-route" style="color: var(--text-muted);"></i> {{ $b->jalur->nama_jalur }}</td>
                            <td>{{ date('d M Y', strtotime($b->tgl_mendaki)) }}</td>
                            <td>{{ $b->jml_orang }} Orang</td>
                            <td style="font-weight: 700; color: var(--primary-dark);">Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                            <td style="display: flex; gap: 10px; align-items: center;">
                                <a href="{{ route('user.ticket', $b->id_booking) }}" class="ticket-btn">
                                    <i class="fa-solid fa-qrcode"></i> Lihat Tiket
                                </a>
                                <form action="{{ route('user.booking.destroy', $b->id_booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 8px; border-radius: 8px; transition: 0.3s;" title="Hapus Riwayat" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='none'">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fa-solid fa-person-hiking" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                <p style="font-size: 1.1rem;">Anda belum memiliki riwayat pendakian.</p>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
