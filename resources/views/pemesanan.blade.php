@extends('layout.layout')

@section('content')

    <link rel="stylesheet" href="{{ asset('assets/css/pemesanan.css') }}">

    <x-header pageTitle="Pemesanan Layanan" breadcrumbItem="Pemesanan" />

    <!-- Start Penawaran Section -->
    <section class="pemesanan-section pemesanan-wrapper">
      <div class="container">
        <div class="cs_section_heading cs_style_1 text-center cs_mb_60 cs_mb_lg_40">
          <div class="cs_section_heading_in">
            <h2 class="pemesanan-main-title">Pemesanan Layanan Ekky Family Refleksi</h2>
            <br/>
             <h3 class="pemesanan-section-title fw-normal cs_lh_base wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.2s">Silahkan Pilih Layanan atau Paket Refleksi Yang Dibutuhkan</h3>
          </div>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="pemesanan-form-card">
              <form action="{{ route('pemesanan.submit') }}" method="POST">
                @csrf

                <div class="alert alert-info mb-4" style="background: rgba(24, 25, 29, 0.05); color: #18191d; padding: 15px; border-radius: 8px; border: 1px solid rgba(24, 25, 29, 0.1); display: flex; align-items: center;">
                    <i class="fa-solid fa-clock me-3" style="font-size: 1.2rem; color: #C48989;"></i>
                    <div>
                        <strong>Jam Layanan:</strong> 09.00 - 23.00 WIB
                    </div>
                </div>

                @if($errors->any())
                  <div class="alert alert-danger mb-4" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; border: 1px solid #f5c6cb;">
                    <ul class="mb-0">
                      @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                @if(session('success'))
                  <div class="alert alert-success mb-4" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                  </div>
                @endif

                <!-- Nama -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Nama Lengkap</label>
                  <input type="text" name="nama" required
                         class="pemesanan-input"
                         placeholder="Masukkan nama lengkap"
                         value="{{ auth()->user()->name ?? '' }}">
                </div>

                <!-- Jenis Kelamin -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Jenis Kelamin</label>
                  <select name="jenis_kelamin" required
                          class="pemesanan-select">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                  </select>
                </div>

                <!-- No. Telepon -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">No. Telepon</label>
                  <input type="tel" name="telepon" required
                         class="pemesanan-input"
                         placeholder="Masukkan nomor telepon"
                         value="{{ auth()->user()->phone ?? '' }}">
                </div>

                <!-- Layanan -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Pilih Layanan</label>
                  <select name="layanan" id="layanan_select" required
                          class="pemesanan-select" onchange="updateSummary()">
                    <option value="">-- Pilih Layanan --</option>
                    @isset($layanans)
                      @foreach($layanans as $layanan)
                        <option value="{{ $layanan->id }}" 
                                data-harga="{{ $layanan->harga }}" 
                                data-nama="{{ $layanan->nama }}"
                                {{ request('layanan_id') == $layanan->id ? 'selected' : '' }}>
                          {{ $layanan->nama }} - Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                        </option>
                      @endforeach
                    @endisset
                  </select>
                </div>

                <!-- Lokasi -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Lokasi Layanan</label>
                  <div class="pemesanan-radio-group">
                    <label class="pemesanan-radio-option">
                      <input type="radio" name="lokasi" value="tempat" id="lokasi_tempat" checked onchange="toggleAlamat(); updateSummary()">
                      <span>Di Tempat (Service Center)</span>
                    </label>
                    <label class="pemesanan-radio-option">
                      <input type="radio" name="lokasi" value="rumah" id="lokasi_rumah" onchange="toggleAlamat(); updateSummary()">
                      <span>Di Rumah (Home Service)</span>
                    </label>
                  </div>
                </div>

                <!-- Alamat (Dropdown jika pilih di rumah) -->
                <div id="alamat_section" class="pemesanan-form-group pemesanan-hidden">
                  <label class="pemesanan-label mb-3">Pilih Alamat Pengantaran</label>
                  
                  <div class="row g-3 mb-3">
                    <!-- Opsi Alamat Utama -->
                    <div class="col-md-6">
                      <div class="address-option-card p-3 border rounded-3 h-100 position-relative cursor-pointer" id="card-alamat-utama" onclick="selectAddress('utama')" style="border: 2px solid #E6B6B5; background-color: rgba(196, 137, 137, 0.05); cursor: pointer; transition: all 0.3s ease;">
                        <div class="d-flex align-items-center mb-2">
                          <input type="radio" name="address_type" value="utama" id="radio-alamat-utama" checked class="me-2" style="accent-color: #C48989;">
                          <h6 class="mb-0 fw-bold small">Alamat Utama</h6>
                        </div>
                        <p class="text-muted small mb-0" id="text-alamat-utama">{{ auth()->user()->address ?? 'Alamat belum diatur di profil' }}</p>
                      </div>
                    </div>
                    
                    <!-- Opsi Alamat Lain -->
                    <div class="col-md-6">
                      <div class="address-option-card p-3 border rounded-3 h-100 cursor-pointer" id="card-alamat-lain" onclick="selectAddress('lain')" style="border: 1px solid #ddd; cursor: pointer; transition: all 0.3s ease;">
                        <div class="d-flex align-items-center mb-2">
                          <input type="radio" name="address_type" value="lain" id="radio-alamat-lain" class="me-2" style="accent-color: #C48989;">
                          <h6 class="mb-0 fw-bold small">Alamat Lain / Baru</h6>
                        </div>
                        <p class="text-muted small mb-0">Gunakan alamat berbeda atau pilih dari peta</p>
                      </div>
                    </div>
                  </div>

                  <!-- Container Input Alamat (Hidden jika pilih Utama dan alamat ada) -->
                  <div id="manual_address_container" class="d-none">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <label class="small fw-bold text-dark mb-0">Detail Alamat Baru</label>
                      <button type="button" id="btn-pick-map" class="btn btn-sm btn-outline-accent" style="font-size: 11px; border-radius: 8px; padding: 2px 8px;">
                          <i class="fa-solid fa-map-marker-alt me-1"></i> Pilih di Peta
                      </button>
                    </div>
                    
                    <div id="map-container" class="mb-3 d-none position-relative" style="height: 250px; border-radius: 12px; border: 2px solid #E6B6B5; overflow: hidden;">
                      <div id="map" style="height: 100%; width: 100%; z-index: 1;"></div>
                      <div class="center-pin" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -100%); z-index: 1000; pointer-events: none;">
                          <img src="https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png" alt="pin" style="filter: drop-shadow(0 2px 5px rgba(0,0,0,0.3));">
                      </div>
                    </div>

                    <textarea name="alamat" id="alamat_textarea" rows="3"
                              class="pemesanan-textarea"
                              placeholder="Masukkan alamat lengkap atau pilih dari peta">{{ auth()->user()->address ?? '' }}</textarea>
                  </div>
                </div>

                <!-- Tanggal -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Tanggal yang Diinginkan</label>
                  <input type="date" name="tanggal" id="tanggal_input" required
                         min="{{ date('Y-m-d') }}"
                         class="pemesanan-input" onchange="updateSummary(); validateTime()">
                </div>

                <!-- Jam -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Jam yang Diinginkan</label>
                  <input type="time" name="jam" id="jam_input" required
                         min="09:00" max="23:00"
                         class="pemesanan-input" onchange="updateSummary(); validateTime()">
                </div>

                <!-- Catatan -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Catatan Tambahan (Opsional)</label>
                  <textarea name="catatan" rows="3"
                            class="pemesanan-textarea"
                            placeholder="Masukkan catatan tambahan jika ada"></textarea>
                </div>

                <!-- Ringkasan Pemesanan -->
                <div class="pemesanan-form-group">
                  <label class="pemesanan-label">Ringkasan Pemesanan</label>
                  <div class="pemesanan-summary" style="background: rgba(196, 137, 137, 0.1); padding: 20px; border-radius: 12px; border: 2px solid #E6B6B5;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                      <span style="color: #666; font-size: 14px;">Layanan:</span>
                      <span id="summary_layanan" style="color: #18191d; font-weight: 600; font-size: 14px;">-</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                      <span style="color: #666; font-size: 14px;">Harga Layanan:</span>
                      <span id="summary_harga" style="color: #18191d; font-weight: 600; font-size: 14px;">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                      <span style="color: #666; font-size: 14px;">Lokasi:</span>
                      <span id="summary_lokasi" style="color: #18191d; font-weight: 600; font-size: 14px;">Di Tempat (Service Center)</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                      <span style="color: #666; font-size: 14px;">Tanggal:</span>
                      <span id="summary_tanggal" style="color: #18191d; font-weight: 600; font-size: 14px;">-</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                      <span style="color: #666; font-size: 14px;">Jam:</span>
                      <span id="summary_jam" style="color: #18191d; font-weight: 600; font-size: 14px;">-</span>
                    </div>
                    <div id="biaya_tambahan_row" style="display: flex; justify-content: space-between; margin-bottom: 10px; display: none;">
                      <span style="color: #666; font-size: 14px;">Biaya Home Service:</span>
                      <span style="color: #C48989; font-weight: 600; font-size: 14px;">Rp 20.000</span>
                    </div>
                    <div style="border-top: 2px solid #E6B6B5; margin: 15px 0;"></div>
                    <div style="display: flex; justify-content: space-between;">
                      <span style="color: #18191d; font-weight: 700; font-size: 16px;">Total:</span>
                      <span id="summary_total" style="color: #C48989; font-weight: 700; font-size: 18px;">Rp 0</span>
                    </div>
                  </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="pemesanan-submit-btn">
                  Buat Pemesanan
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End Penawaran Section -->

    <script>
      function toggleAlamat() {
        const lokasiRumah = document.getElementById('lokasi_rumah');
        const alamatSection = document.getElementById('alamat_section');

        if (lokasiRumah.checked) {
          alamatSection.classList.remove('pemesanan-hidden');
          alamatSection.classList.add('pemesanan-visible');
          // Initialize logic for address selection
          selectAddress('utama');
        } else {
          alamatSection.classList.remove('pemesanan-visible');
          alamatSection.classList.add('pemesanan-hidden');
        }
      }

      function selectAddress(type) {
        const cardUtama = document.getElementById('card-alamat-utama');
        const cardLain = document.getElementById('card-alamat-lain');
        const radioUtama = document.getElementById('radio-alamat-utama');
        const radioLain = document.getElementById('radio-alamat-lain');
        const manualContainer = document.getElementById('manual_address_container');
        const alamatTextarea = document.getElementById('alamat_textarea');
        const profileAddress = "{{ auth()->user()->address ?? '' }}";

        if (type === 'utama') {
          radioUtama.checked = true;
          cardUtama.style.border = '2px solid #E6B6B5';
          cardUtama.style.backgroundColor = 'rgba(196, 137, 137, 0.05)';
          cardLain.style.border = '1px solid #ddd';
          cardLain.style.backgroundColor = 'transparent';
          manualContainer.classList.add('d-none');
          alamatTextarea.value = profileAddress;
        } else {
          radioLain.checked = true;
          cardLain.style.border = '2px solid #E6B6B5';
          cardLain.style.backgroundColor = 'rgba(196, 137, 137, 0.05)';
          cardUtama.style.border = '1px solid #ddd';
          cardUtama.style.backgroundColor = 'transparent';
          manualContainer.classList.remove('d-none');
          // Don't clear if it was already filled by map or something, 
          // but if it's currently exactly the profile address, maybe clear it for new input?
          // Actually better to let user edit it.
        }
        updateSummary();
      }

      function updateSummary() {
        const layananSelect = document.getElementById('layanan_select');
        const lokasiTempat = document.getElementById('lokasi_tempat');
        const lokasiRumah = document.getElementById('lokasi_rumah');
        const tanggalInput = document.getElementById('tanggal_input');
        const jamInput = document.getElementById('jam_input');

        const summaryLayanan = document.getElementById('summary_layanan');
        const summaryHarga = document.getElementById('summary_harga');
        const summaryLokasi = document.getElementById('summary_lokasi');
        const summaryTanggal = document.getElementById('summary_tanggal');
        const summaryJam = document.getElementById('summary_jam');
        const biayaTambahanRow = document.getElementById('biaya_tambahan_row');
        const summaryTotal = document.getElementById('summary_total');

        // Get selected service
        const selectedOption = layananSelect.options[layananSelect.selectedIndex];
        let hargaLayanan = 0;
        let namaLayanan = '-';

        if (selectedOption) {
          hargaLayanan = parseInt(selectedOption.getAttribute('data-harga')) || 0;
          namaLayanan = selectedOption.getAttribute('data-nama') || '-';
        }

        // Get location
        let lokasiText = 'Di Tempat (Service Center)';
        let biayaTambahan = 0;

        if (lokasiRumah.checked) {
          lokasiText = 'Di Rumah (Home Service)';
          biayaTambahan = 20000;
        }

        // Get tanggal and jam
        let tanggalText = tanggalInput.value || '-';
        let jamText = jamInput.value || '-';

        // Format tanggal for display
        if (tanggalText !== '-') {
          const tanggalObj = new Date(tanggalText);
          const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
          tanggalText = tanggalObj.toLocaleDateString('id-ID', options);
        }

        // Calculate total
        const total = hargaLayanan + biayaTambahan;

        // Update summary display
        summaryLayanan.textContent = namaLayanan;
        summaryHarga.textContent = 'Rp ' + hargaLayanan.toLocaleString('id-ID');
        summaryLokasi.textContent = lokasiText;
        summaryTanggal.textContent = tanggalText;
        summaryJam.textContent = jamText;

        // Show/hide additional cost row
        if (biayaTambahan > 0) {
          biayaTambahanRow.style.display = 'flex';
        } else {
          biayaTambahanRow.style.display = 'none';
        }

        // Update total
        summaryTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
      }

      function validateTime() {
        const tanggalInput = document.getElementById('tanggal_input');
        const jamInput = document.getElementById('jam_input');
        
        // Dapatkan waktu sekarang di perangkat user
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const todayStr = `${year}-${month}-${day}`;
        const currentTimeStr = now.toTimeString().split(' ')[0].substring(0, 5); // HH:mm

        // Set min tanggal secara dinamis
        tanggalInput.setAttribute('min', todayStr);

        if (!tanggalInput.value) return;

        const selectedDate = tanggalInput.value;
        
        // Batasan Jam Operasional 09:00 - 23:00
        let minTime = "09:00";
        let maxTime = "23:00";

        // Jika user memilih hari ini
        if (selectedDate === todayStr) {
          // Jika jam sekarang sudah lewat dari jam buka, gunakan jam sekarang sebagai min
          if (currentTimeStr > minTime) {
              minTime = currentTimeStr;
          }
        }

        jamInput.setAttribute('min', minTime);
        jamInput.setAttribute('max', maxTime);

        // Koreksi otomatis jika jam yang dipilih di luar jangkauan (tanpa alert)
        if (jamInput.value) {
            if (jamInput.value < minTime) {
                jamInput.value = minTime;
            } else if (jamInput.value > maxTime) {
                jamInput.value = maxTime;
            }
        }
      }

      // Jalankan saat pertama kali load dan setiap kali ada interaksi
      document.addEventListener('DOMContentLoaded', function() {
        updateSummary();
        validateTime();
        
        // Interval pengecekan setiap 1 menit untuk update min-time jika user standby lama di halaman
        setInterval(validateTime, 60000);

        // Map Picker Logic
        let map;
        const btnPickMap = document.getElementById('btn-pick-map');
        const mapContainer = document.getElementById('map-container');
        const alamatTextarea = document.getElementById('alamat_textarea');

        btnPickMap.addEventListener('click', function() {
            mapContainer.classList.toggle('d-none');
            
            if (!map && !mapContainer.classList.contains('d-none')) {
                // Initialize map (Default to Subang/Java area)
                map = L.map('map').setView([-6.5715, 107.7587], 15);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Try to get user location
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        map.setView([lat, lng], 16);
                        reverseGeocode(lat, lng);
                    });
                }

                // Initial Geocode for default center
                reverseGeocode(-6.5715, 107.7587);

                // Update location whenever map finishes moving
                map.on('moveend', function() {
                    const center = map.getCenter();
                    reverseGeocode(center.lat, center.lng);
                });

            } else if (map) {
                setTimeout(() => {
                    map.invalidateSize();
                }, 100);
            }
        });

        function reverseGeocode(lat, lng) {
            alamatTextarea.placeholder = "Mencari alamat...";
            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data.display_name) {
                        alamatTextarea.value = data.display_name;
                        updateSummary();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alamatTextarea.placeholder = "Masukkan alamat lengkap untuk home service";
                });
        }
      });
    </script>

@endsection
