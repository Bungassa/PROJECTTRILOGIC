@extends('layout.layout')

@section('content')
    <x-header :pageTitle="'Profil ' . auth()->user()->name" breadcrumbItem="Profil" />

    <style>
        .profile-wrapper {
            background-color: #f4f7f6;
            padding: 60px 0;
            min-height: 80vh;
        }
        .profile-sidebar {
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
        }
        .profile-nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #555;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .profile-nav-link:hover, .profile-nav-link.active {
            background-color: #C48989;
            color: white;
        }
        .profile-nav-link i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }
        .profile-content-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .profile-avatar-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            background: #eee;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #999;
            margin-right: 25px;
        }
        .profile-info h4 {
            margin-bottom: 5px;
            font-weight: 700;
            color: #333;
        }
        .profile-info p {
            margin-bottom: 0;
            color: #777;
            font-size: 14px;
        }
        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            color: #333;
        }
        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #C48989;
            box-shadow: 0 0 0 0.2rem rgba(196, 137, 137, 0.25);
        }
        .btn-save {
            background-color: #C48989;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-save:hover {
            background-color: #AB6F6E;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(196, 137, 137, 0.3);
            color: white;
        }
        .order-history-table {
            width: 100%;
        }
        .order-history-table th {
            background-color: #f8f9fa;
            padding: 15px;
            font-size: 13px;
            text-transform: uppercase;
            color: #777;
            border-bottom: 2px solid #eee;
        }
        .order-history-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: middle;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-dikerjakan { background: #cce5ff; color: #004085; }
        .status-selesai { background: #d4edda; color: #155724; }
        
        .address-card {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        .address-card:hover {
            border-color: #C48989;
            background-color: rgba(196, 137, 137, 0.02);
        }
        /* Custom Notification UI */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-left: 5px solid #C48989;
            animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            overflow: hidden;
        }

        .notification-content {
            display: flex;
            align-items: center;
            padding: 15px 20px;
        }

        .notification-icon {
            margin-right: 15px;
            font-size: 24px;
        }

        .notification-text h4 {
            margin: 0 0 3px;
            font-size: 16px;
            font-weight: 700;
            color: #18191d;
        }

        .notification-text p {
            margin: 0;
            font-size: 13px;
            color: #666;
            line-height: 1.4;
        }

        .notification-progress {
            height: 4px;
            background: #C48989;
            width: 100%;
            animation: progress 4s linear forwards;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes progress {
            from { width: 100%; }
            to { width: 0%; }
        }

        .notification-success { border-left-color: #28a745; }
        .notification-success .notification-icon { color: #28a745; }
        .notification-success .notification-progress { background: #28a745; }

        .notification-error { border-left-color: #dc3545; }
        .notification-error .notification-icon { color: #dc3545; }
        .notification-error .notification-progress { background: #dc3545; }

        .notification-info { border-left-color: #17a2b8; }
        .notification-info .notification-icon { color: #17a2b8; }
        .notification-info .notification-progress { background: #17a2b8; }
    </style>

    <!-- Custom Notification UI -->
    <div id="custom-notification" class="notification-container" style="display: none;">
        <div class="notification-content">
            <div class="notification-icon">
                <i id="notification-icon-class" class="fa-solid fa-check-circle"></i>
            </div>
            <div class="notification-text">
                <h4 id="notification-title">Berhasil!</h4>
                <p id="notification-message">Pesan notifikasi di sini.</p>
            </div>
        </div>
        <div class="notification-progress"></div>
    </div>

    <div class="profile-wrapper">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="profile-sidebar">
                        <div class="text-center mb-4 pb-4 border-bottom">
                            <div class="profile-avatar mx-auto mb-3">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                            <p class="text-muted small mb-1">{{ $user->email }}</p>
                            <p class="text-accent small mb-0 fw-medium">
                                <i class="fa-brands fa-whatsapp me-1"></i> {{ $user->phone ?? 'Belum ada nomor' }}
                            </p>
                        </div>
                        <nav class="profile-nav">
                            <a href="#info" class="profile-nav-link active" data-tab="info">
                                <i class="fa-solid fa-id-card"></i> Informasi Profil
                            </a>
                            <a href="#edit" class="profile-nav-link" data-tab="edit">
                                <i class="fa-solid fa-user-edit"></i> Edit Profil
                            </a>
                            <a href="#orders" class="profile-nav-link" data-tab="orders">
                                <i class="fa-solid fa-history"></i> Riwayat Pesanan
                            </a>
                            <a href="#address" class="profile-nav-link" data-tab="address">
                                <i class="fa-solid fa-location-dot"></i> Alamat Saya
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="col-lg-9">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px;">
                            <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px;">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @php
                        $pendingTestimonis = $transaksis->where('status', 'selesai')->filter(function($t) {
                            return !$t->testimoni;
                        });
                    @endphp

                    @if($pendingTestimonis->count() > 0)
                        <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex align-items-center" role="alert" style="border-radius: 15px; background-color: #fff3cd; color: #856404;">
                            <div class="me-3 fs-3">
                                <i class="fa-solid fa-star-half-stroke"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Testimoni Wajib!</h6>
                                <p class="small mb-0">Anda memiliki <strong>{{ $pendingTestimonis->count() }}</strong> pesanan yang telah selesai. Silahkan berikan testimoni Anda untuk membantu kami meningkatkan layanan.</p>
                                <button class="btn btn-sm btn-warning mt-2 fw-bold" onclick="switchTab('orders')" style="border-radius: 8px;">Berikan Testimoni Sekarang</button>
                            </div>
                        </div>
                    @endif

                    <!-- Informasi Profil Section -->
                    <div id="section-info" class="profile-content-card">
                        <h3 class="section-title">Informasi Profil</h3>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="text-muted small d-block mb-1">Nama Lengkap</label>
                                <p class="fw-bold text-dark">{{ $user->name }}</p>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="text-muted small d-block mb-1">Email</label>
                                <p class="fw-bold text-dark">{{ $user->email }}</p>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="text-muted small d-block mb-1">No WhatsApp</label>
                                <p class="fw-bold text-dark">{{ $user->phone ?? '-' }}</p>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="text-muted small d-block mb-1">Alamat Utama</label>
                                <p class="fw-bold text-dark">{{ $user->address ?? '-' }}</p>
                            </div>
                        </div>
                        <button class="btn btn-save mt-2" onclick="switchTab('edit')">
                            <i class="fa-solid fa-edit me-2"></i> Edit Profil
                        </button>
                    </div>

                    <!-- Edit Profil Section -->
                    <div id="section-edit" class="profile-content-card" style="display: none;">
                        <h3 class="section-title">Edit Profil</h3>
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No WhatsApp</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="08123456789">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <div class="input-group">
                                        <input type="text" name="address" id="address-input-edit" class="form-control address-sync" value="{{ old('address', $user->address) }}" placeholder="Contoh: Jl. D.I Panjaitan No. 65, Subang">
                                        <button class="btn btn-outline-secondary" type="button" id="toggle-map-edit" title="Pilih dari Peta">
                                            <i class="fa-solid fa-map-location-dot"></i>
                                        </button>
                                    </div>
                                    <div id="map-wrapper-edit" style="display: none; margin-top: 10px;">
                                        <p class="small text-muted mt-2 mb-2"><i class="fa-solid fa-map-marker-alt me-1"></i> Geser peta untuk membidik lokasi tepat di bawah pin</p>
                                        <div class="position-relative">
                                            <div id="map-picker-edit" class="map-container-sync" style="height: 250px; width: 100%; border-radius: 12px; border: 1px solid #ddd; z-index: 1;"></div>
                                            <button type="button" class="btn-current-location" data-target="map-picker-edit" style="position: absolute; bottom: 15px; right: 15px; z-index: 1000; background: white; border: none; width: 35px; height: 35px; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; color: #C48989; cursor: pointer;">
                                                <i class="fa-solid fa-location-crosshairs"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-4 mt-3">
                                    <div class="p-3 bg-light rounded-3">
                                        <p class="small text-muted mb-3"><i class="fa-solid fa-info-circle me-1"></i> Kosongkan jika tidak ingin mengubah password</p>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Password Baru</label>
                                                <input type="password" name="password" class="form-control">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Konfirmasi Password</label>
                                                <input type="password" name="password_confirmation" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-save">
                                        <i class="fa-solid fa-save me-2"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Riwayat Pesanan Section -->
                    <div id="section-orders" class="profile-content-card" style="display: none;">
                        <h3 class="section-title">Riwayat Pesanan</h3>
                        @if($transaksis && $transaksis->count() > 0)
                            <div class="table-responsive">
                                <table class="order-history-table">
                                    <thead>
                                        <tr>
                                            <th>Layanan</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($transaksis as $t)
                                            <tr>
                                             <td><span class="fw-bold text-dark">{{ $t->layanan->nama }}</span></td>
                                                <td>{{ \Carbon\Carbon::parse($t->tanggal)->translatedFormat('d M Y') }}</td>
                                                <td>
                                                    <span class="status-badge status-{{ $t->status }}">
                                                        {{ $t->status == 'pending' ? 'Menunggu' : ($t->status == 'dikerjakan' ? 'Diproses' : 'Selesai') }}
                                                    </span>
                                                </td>
                                                 <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a href="{{ route('pemesanan.pembayaran', $t->id) }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 20px; font-size: 11px;">
                                                            <i class="fa-solid fa-eye me-1"></i> Detail
                                                        </a>
                                                        @if($t->status == 'selesai')
                                                            @if(!$t->testimoni)
                                                                <button type="button" class="btn btn-sm btn-primary btn-testimoni px-3" 
                                                                        data-bs-toggle="modal" 
                                                                        data-bs-target="#modalTestimoni" 
                                                                        data-id="{{ $t->id }}"
                                                                        data-layanan="{{ $t->layanan->nama }}"
                                                                        style="border-radius: 20px; font-size: 11px; background-color: #C48989; border-color: #C48989;">
                                                                    <i class="fa-solid fa-star me-1"></i> Nilai
                                                                </button>
                                                            @else
                                                                <span class="badge bg-light text-dark d-flex align-items-center px-2" style="border-radius: 20px; font-size: 10px; border: 1px solid #ddd;">
                                                                    <i class="fa-solid fa-check-circle text-success me-1"></i> Selesai
                                                                </span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fa-solid fa-receipt fs-1 text-muted mb-3 d-block"></i>
                                <p class="text-muted">Belum ada riwayat pesanan.</p>
                                <a href="{{ route('pemesanan') }}" class="btn btn-save btn-sm">Pesan Sekarang</a>
                            </div>
                        @endif
                    </div>

                    <!-- Alamat Saya Section -->
                    <div id="section-address" class="profile-content-card" style="display: none;" data-has-address="{{ $user->address ? 'true' : 'false' }}">
                        <h3 class="section-title">Alamat Saya</h3>
                        
                        <!-- Address Display Card -->
                        <div id="address-display" class="address-card {{ !$user->address ? 'd-none' : '' }}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold mb-0">Alamat Utama</h6>
                                <span class="badge bg-success small">Default</span>
                            </div>
                            <p class="text-muted small mb-3">
                                <i class="fa-solid fa-location-dot me-2"></i>
                                <span id="current-address-text">{{ $user->address ?? 'Alamat belum diatur' }}</span>
                            </p>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;" onclick="toggleAddressEdit(true)">
                                    <i class="fa-solid fa-edit me-1"></i> Edit Alamat
                                </button>
                            </div>
                        </div>

                        <!-- No Address State -->
                        <div id="address-empty" class="text-center py-4 {{ $user->address ? 'd-none' : '' }}">
                            <i class="fa-solid fa-map-marked-alt fs-1 text-muted mb-3 d-block"></i>
                            <p class="text-muted">Anda belum mengatur alamat pengiriman/layanan.</p>
                            <button class="btn btn-save btn-sm" onclick="toggleAddressEdit(true)">
                                <i class="fa-solid fa-plus me-1"></i> Tambah Alamat Sekarang
                            </button>
                        </div>

                        <!-- Address Edit Form -->
                        <div id="address-form-wrapper" style="display: none;">
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <!-- Hidden inputs for profile data to satisfy validation if needed, or update controller -->
                                <input type="hidden" name="name" value="{{ $user->name }}">
                                <input type="hidden" name="email" value="{{ $user->email }}">
                                <input type="hidden" name="phone" value="{{ $user->phone }}">
                                
                                <div class="mb-3">
                                    <label class="form-label">Lokasi Lengkap</label>
                                    <input type="text" name="address" id="address-input-tab" class="form-control address-sync" value="{{ old('address', $user->address) }}" placeholder="Contoh: Jl. D.I Panjaitan No. 65, Subang">
                                    <p class="small text-muted mt-2 mb-3"><i class="fa-solid fa-info-circle me-1"></i> Geser pin pada peta untuk menyesuaikan lokasi Anda secara akurat.</p>
                                    
                                    <div class="position-relative">
                                        <div id="map-picker-tab" class="map-container-sync" style="height: 350px; width: 100%; border-radius: 15px; border: 1px solid #eee; margin-bottom: 20px; z-index: 1;"></div>
                                        <button type="button" class="btn-current-location" data-target="map-picker-tab" style="position: absolute; bottom: 40px; right: 20px; z-index: 1000; background: white; border: none; width: 44px; height: 44px; border-radius: 50%; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; color: #C48989; cursor: pointer; transition: all 0.2s ease;">
                                            <i class="fa-solid fa-location-crosshairs fs-5"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-save px-4">
                                        <i class="fa-solid fa-save me-2"></i> Simpan Alamat
                                    </button>
                                    <button type="button" class="btn btn-light px-4" onclick="toggleAddressEdit(false)" style="border-radius: 10px;">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Modal Testimoni -->
    <div class="modal fade" id="modalTestimoni" tabindex="-1" aria-labelledby="modalTestimoniLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" id="modalTestimoniLabel">Berikan Testimoni</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('testimoni.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="transaksi_id" id="modal_transaksi_id">
                    <div class="modal-body p-4">
                        <div class="mb-4 text-center">
                            <p class="text-muted mb-2">Bagaimana pengalaman Anda dengan layanan</p>
                            <h6 id="modal_layanan_nama" class="fw-bold text-dark mb-3">Layanan Name</h6>
                            <div class="rating-stars mb-2">
                                <input type="hidden" name="rating" id="input_rating" value="5">
                                <div class="d-flex justify-content-center gap-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star star-icon fs-2 text-warning cursor-pointer" data-value="{{ $i }}" style="cursor: pointer;"></i>
                                    @endfor
                                </div>
                            </div>
                            <span id="rating_text" class="small fw-bold text-muted">Sangat Puas</span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Ceritakan pengalaman Anda</label>
                            <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan testimoni Anda di sini..." required style="border-radius: 12px; resize: none;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light px-4 py-2" data-bs-dismiss="modal" style="border-radius: 10px; font-weight: 600;">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 py-2" style="border-radius: 10px; font-weight: 600; background-color: #C48989; border-color: #C48989;">Kirim Testimoni</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        window.leafletMaps = [];

        function switchTab(tab) {
            console.log('Switching to tab:', tab);
            // Hide all sections
            const cards = document.querySelectorAll('.profile-content-card');
            cards.forEach(card => {
                card.style.display = 'none';
            });
            
            // Show selected section
            const targetSection = document.getElementById('section-' + tab);
            if (targetSection) {
                targetSection.style.display = 'block';
                
                // Special handling for map when tab is shown
                if (tab === 'address' || tab === 'edit') {
                    setTimeout(() => {
                        if (window.leafletMaps) {
                            window.leafletMaps.forEach(m => m.invalidateSize());
                        }
                    }, 100);
                }
            }
            
            // Update active link
            document.querySelectorAll('.profile-nav-link').forEach(link => {
                link.classList.remove('active');
                if(link.getAttribute('data-tab') === tab) {
                    link.classList.add('active');
                }
            });
        }

        function showNotification(title, message, type = 'success') {
            const notify = document.getElementById('custom-notification');
            const notifyTitle = document.getElementById('notification-title');
            const notifyMsg = document.getElementById('notification-message');
            const notifyIcon = document.getElementById('notification-icon-class');
            
            notify.className = 'notification-container notification-' + type;
            notifyTitle.textContent = title;
            notifyMsg.textContent = message;
            
            if(type === 'success') notifyIcon.className = 'fa-solid fa-circle-check';
            if(type === 'info') notifyIcon.className = 'fa-solid fa-circle-info';
            if(type === 'error') notifyIcon.className = 'fa-solid fa-circle-exclamation';
            
            notify.style.display = 'block';
            
            setTimeout(() => {
                notify.style.display = 'none';
            }, 4000);
        }

        function toggleAddressEdit(show) {
            const display = document.getElementById('address-display');
            const empty = document.getElementById('address-empty');
            const form = document.getElementById('address-form-wrapper');
            const addressSection = document.getElementById('section-address');
            const hasAddress = addressSection ? addressSection.getAttribute('data-has-address') === 'true' : false;

            if (show) {
                if (display) display.style.display = 'none';
                if (empty) empty.style.display = 'none';
                if (form) {
                    form.style.display = 'block';
                    // Re-invalidate map size when form is shown
                    setTimeout(() => {
                        if (window.leafletMaps) {
                            window.leafletMaps.forEach(m => m.invalidateSize());
                        }
                    }, 100);
                }
            } else {
                if (hasAddress) {
                    if (display) display.style.display = 'block';
                    if (empty) empty.style.display = 'none';
                } else {
                    if (display) display.style.display = 'none';
                    if (empty) empty.style.display = 'block';
                }
                if (form) form.style.display = 'none';
            }
        }

        document.getElementById('toggle-map-edit')?.addEventListener('click', function() {
            const wrapper = document.getElementById('map-wrapper-edit');
            const isHidden = wrapper.style.display === 'none';
            wrapper.style.display = isHidden ? 'block' : 'none';
            this.classList.toggle('btn-primary', isHidden);
            this.classList.toggle('text-white', isHidden);
            
            if (isHidden) {
                setTimeout(() => {
                    if (window.leafletMaps) {
                        window.leafletMaps.forEach(m => m.invalidateSize());
                    }
                }, 100);
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar tab links
            document.querySelectorAll('.profile-nav-link[data-tab]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = this.getAttribute('data-tab');
                    switchTab(tab);
                    window.location.hash = tab;
                });
            });

            // Handle hash in URL
            const hash = window.location.hash.substring(1);
            if(hash && ['info', 'edit', 'orders', 'address'].includes(hash)) {
                switchTab(hash);
            }

            // Handle star rating
            const stars = document.querySelectorAll('.star-icon');
            const inputRating = document.getElementById('input_rating');
            const ratingText = document.getElementById('rating_text');
            const ratingLabels = {
                1: 'Kecewa',
                2: 'Kurang Puas',
                3: 'Cukup',
                4: 'Puas',
                5: 'Sangat Puas'
            };

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    inputRating.value = value;
                    ratingText.innerText = ratingLabels[value];
                    
                    // Reset all stars
                    stars.forEach(s => {
                        s.classList.remove('text-warning');
                        s.classList.add('text-muted');
                    });
                    
                    // Highlight stars up to selected value
                    for(let i = 0; i < value; i++) {
                        stars[i].classList.remove('text-muted');
                        stars[i].classList.add('text-warning');
                    }
                });
            });

            // Handle modal data (supporting both BS4 and BS5)
            const modalTestimoni = document.getElementById('modalTestimoni');
            if (modalTestimoni) {
                // For Bootstrap 5
                modalTestimoni.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    populateModal(button);
                });
                
                // For Bootstrap 4 (jQuery)
                if (typeof jQuery !== 'undefined') {
                    jQuery('#modalTestimoni').on('show.bs.modal', function (event) {
                        const button = event.relatedTarget;
                        populateModal(button);
                    });
                }
            }

            function populateModal(button) {
                if (!button) return;
                const id = button.getAttribute('data-id');
                const layanan = button.getAttribute('data-layanan');
                
                const idInput = document.getElementById('modal_transaksi_id');
                const nameDisplay = document.getElementById('modal_layanan_nama');
                
                if (idInput) idInput.value = id;
                if (nameDisplay) nameDisplay.innerText = layanan;
                
                // Reset to 5 stars on open
                if (inputRating) inputRating.value = 5;
                if (ratingText) ratingText.innerText = ratingLabels[5];
                stars.forEach(s => {
                    s.classList.remove('text-muted');
                    s.classList.add('text-warning');
                });
            }
        });
    </script>
    <!-- Leaflet Map Picker (Free, No API Key) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mapContainers = document.querySelectorAll('.map-container-sync');

            mapContainers.forEach(container => {
                const containerId = container.id;
                const inputId = containerId.replace('map-picker-', 'address-input-');
                const addressInput = document.getElementById(inputId);
                
                // Default location: Subang, Indonesia
                let initialLat = -6.560198;
                let initialLng = 107.761402;

                // Initialize Map
                const map = L.map(containerId).setView([initialLat, initialLng], 15);
                window.leafletMaps.push(map);

                // Add OpenStreetMap Tiles
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                // Add Draggable Marker
                const marker = L.marker([initialLat, initialLng], {
                    draggable: true,
                    autoPan: true
                }).addTo(map);
                map._lastMarker = marker; // Store for global access

                // Function to get address from coordinates (Reverse Geocoding)
                async function updateAddress(lat, lng) {
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
                        const data = await response.json();
                        if (data && data.display_name) {
                            addressInput.value = data.display_name;
                        }
                    } catch (error) {
                        console.error('Error fetching address:', error);
                    }
                }

                // Update on marker drag end
                marker.on('dragend', function(e) {
                    const position = marker.getLatLng();
                    updateAddress(position.lat, position.lng);
                });

                // Update marker position on map click
                map.on('click', function(e) {
                    marker.setLatLng(e.latlng);
                    updateAddress(e.latlng.lat, e.latlng.lng());
                });

                // Pin follows map center when map is dragged
                map.on('move', function() {
                    marker.setLatLng(map.getCenter());
                });

                // Update address when map drag ends
                map.on('moveend', function() {
                    const center = map.getCenter();
                    updateAddress(center.lat, center.lng);
                });

                // Try to use current location
                if (navigator.geolocation && !addressInput.value) {
                    getUserLocation(map, marker, addressInput);
                }
            });

            // Handle current location buttons
            document.querySelectorAll('.btn-current-location').forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const mapIdx = Array.from(mapContainers).findIndex(c => c.id === targetId);
                    if (mapIdx !== -1) {
                        const map = window.leafletMaps[mapIdx];
                        const marker = map._lastMarker; // We'll need to store this
                        const inputId = targetId.replace('map-picker-', 'address-input-');
                        const input = document.getElementById(inputId);
                        
                        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin fs-5"></i>';
                        getUserLocation(map, marker, input, () => {
                            btn.innerHTML = '<i class="fa-solid fa-location-crosshairs fs-5"></i>';
                        });
                    }
                });
            });

            function getUserLocation(map, marker, input, callback) {
                if (navigator.geolocation) {
                    const options = {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    };

                    navigator.geolocation.getCurrentPosition((position) => {
                        const pos = [position.coords.latitude, position.coords.longitude];
                        map.setView(pos, 17);
                        if (marker) marker.setLatLng(pos);
                        
                        // Function to get address from coordinates (Reverse Geocoding)
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos[0]}&lon=${pos[1]}&zoom=18&addressdetails=1`)
                            .then(res => res.json())
                            .then(data => {
                                if (data && data.display_name) {
                                    input.value = data.display_name;
                                }
                                if (callback) callback();
                            })
                            .catch(err => {
                                console.error('Geocoding error:', err);
                                if (callback) callback();
                            });
                    }, (error) => {
                        console.error('Geolocation error:', error);
                        let msg = "Gagal mendapatkan lokasi.";
                        if (error.code === 1) msg = "Izin lokasi ditolak. Harap aktifkan izin lokasi di browser Anda.";
                        else if (error.code === 3) msg = "Waktu permintaan habis. Coba lagi.";
                        
                        showNotification("Peringatan", msg, "error");
                        if (callback) callback();
                    }, options);
                } else {
                    showNotification("Info", "Browser Anda tidak mendukung geolokasi.", "info");
                    if (callback) callback();
                }
            }
        });
    </script>
@endsection
