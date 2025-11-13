<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Manajemen Kunjungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo & Title -->
                <div class="flex items-center gap-2">
                    <i class="fas fa-calendar-check text-2xl"></i>
                    <h1 class="text-2xl font-bold">Visitor Management</h1>
                </div>

                <!-- Admin Info & Logout -->
                <div class="flex items-center gap-4">
                    <span class="bg-blue-500 px-4 py-1.5 rounded-full font-semibold shadow-sm">
                        {{ Auth::user()->nama_admin ?? 'Admin' }}
                    </span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex max-w-7xl mx-auto">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen border border-gray-400">
            <div class="p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-6">Menu Dashboard</h2>
                <ul class="space-y-2">
                    <li>
                        <button id="menu-persetujuan" class="menu-item w-full text-left px-4 py-3 rounded-lg bg-blue-100 text-blue-600 font-medium">
                            <i class="fas fa-clipboard-check mr-3"></i>Persetujuan Reservasi
                        </button>
                    </li>
                    <li>
                        <button id="menu-verifikasi" class="menu-item w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 font-medium">
                            <i class="fas fa-qrcode mr-3"></i>Verifikasi Kunjungan
                        </button>
                    </li>
                    <li>
                        <button id="menu-kepulangan" class="menu-item w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 font-medium">
                            <i class="fas fa-sign-out-alt mr-3"></i>Verifikasi Kepulangan
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 px-4 py-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow p-6 border border-gray-400">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-100 text-blue-600 mr-4">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Menunggu Persetujuan</p>
                            <h3 class="text-2xl font-bold">{{ $waiting }}</h3>
                        </div>
                    </div>
                </div>
               <div class="bg-white rounded-xl shadow p-6 border border-gray-400">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-green-100 text-green-600 mr-4">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Disetujui Hari Ini</p>
                            <h3 class="text-2xl font-bold">{{ $approved }}</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-6 border border-gray-400">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-yellow-100 text-yellow-600 mr-4">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Sedang Berkunjung</p>
                            <h3 class="text-2xl font-bold">{{ $visiting }}</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-6 border border-gray-400">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-red-100 text-red-600 mr-4">
                            <i class="fas fa-times-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500">Ditolak</p>
                            <h3 class="text-2xl font-bold">{{ $rejected }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
           <div class="bg-white rounded-xl shadow border border-gray-400">
                <!-- Persetujuan Reservasi -->
                <div id="content-persetujuan" class="content-section p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Daftar Reservasi Menunggu Persetujuan</h2>
                        <div class="flex space-x-2">
                            <!-- Filter Button (buka modal) -->
                            <button id="openFilterBtn" class="bg-blue-100 text-blue-600 px-4 py-2 rounded-lg">
                                <i class="fas fa-filter mr-2"></i>Filter
                            </button>

                            <!-- Export Dropdown -->
                            <div class="relative">
                                <button id="exportBtn" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                    <i class="fas fa-download mr-2"></i>Export PDF
                                </button>
                                <div id="exportMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-40">
                                    <a href="#" class="export-option block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-t-lg" data-export="pdf">
                                        <i class="fas fa-file-pdf mr-2 text-red-600"></i>Export sebagai PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-blue-200">
                            <thead class="bg-blue-600">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Foto</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Pengunjung</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Perusahaan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Tanggal/Jam</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($reservations as $reservation)
                                <tr id="reservation-row-{{ $reservation->id }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($reservation->foto)
                                            <img src="{{ asset('storage/' . $reservation->foto) }}" 
                                                 alt="Foto Pengunjung" 
                                                 class="w-12 h-12 rounded-full object-cover border cursor-pointer"
                                                 onclick="showImageModal('{{ asset('storage/' . $reservation->foto) }}')">
                                        @else
                                            <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                                N/A
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $reservation->nama }}</div>
                                        <div class="text-sm text-gray-500">{{ $reservation->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $reservation->instansi }}</div>
                                        <div class="text-sm text-gray-500">{{ $reservation->telepon }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($reservation->tanggal_kunjungan)->format('d M Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($reservation->waktu_kunjungan)->format('H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $reservation->jumlah_personil ?? 0 }} Orang
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            {{ $reservation->status == 'disetujui' ? 'bg-green-100 text-green-800' :
                                               ($reservation->status == 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($reservation->status ?? 'menunggu') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <!-- Approve/Reject (tampil hanya kalau menunggu) -->
                                        <div class="action-approve-reject {{ $reservation->status !== 'menunggu' ? 'hidden' : '' }} inline">
                                            <form id="approveForm-{{ $reservation->id }}"
                                                action="{{ route('reservations.approve', $reservation->id) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="button"
                                                        onclick="ajaxApprove({{ $reservation->id }})"
                                                        class="bg-green-600 text-white px-3 py-1 rounded mr-2">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form id="rejectForm-{{ $reservation->id }}"
                                                  action="{{ route('reservations.reject', $reservation->id) }}"
                                                  method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="reason" value="Kuota penuh">
                                                <button type="button" onclick="ajaxReject({{ $reservation->id }})" class="bg-red-600 text-white px-3 py-1 rounded">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Hapus (selalu dirender tapi disembunyikan saat menunggu) -->
                                        <div class="action-delete-container {{ $reservation->status === 'menunggu' ? 'hidden' : '' }} inline">
                                            <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-gray-600 text-white px-3 py-1 rounded ml-2">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6 text-gray-500">
                                        Belum ada data reservasi.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Verifikasi Kunjungan -->
                <div id="content-verifikasi" class="content-section p-6 hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- QR Scanner -->
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h3 class="text-xl font-bold mb-4">Scan QR Code</h3>
                            <div class="bg-white border-2 border-dashed border-gray-300 rounded-lg h-64 flex items-center justify-center mb-4" id="qr-scanner-area">
                                <div id="qr-placeholder" class="text-center w-full">
                                    <i class="fas fa-qrcode text-4xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-500">Arahkan kamera ke QR Code pengunjung</p>
                                    <button id="startScannerBtn" class="mt-3 bg-blue-600 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-camera mr-2"></i>Aktifkan Kamera
                                    </button>
                                </div>
                                <!-- container scanner (dikosongkan dan diisi oleh script saat start) -->
                                <div id="qr-reader" style="display:none; width:100%; height:100%;"></div>
                            </div>
                            <div class="text-sm text-gray-500">
                                <p><i class="fas fa-info-circle mr-2"></i>QR Code akan otomatis terdeteksi oleh sistem</p>
                            </div>
                        </div>

                        <!-- Verification Form -->
                        <div>
                            <h3 class="text-xl font-bold mb-4">Form Verifikasi Kunjungan</h3>
                            <div class="bg-white border rounded-lg p-6">
                                <div id="visitor-preview" class="mb-4 hidden">
                                    <div class="flex items-center gap-4">
                                        <img id="visitor-photo" src="" alt="Foto Pengunjung" class="w-24 h-24 rounded object-cover border">
                                        <div>
                                            <div class="text-lg font-semibold" id="visitor-name">-</div>
                                            <div class="text-sm text-gray-600" id="visitor-company">-</div>
                                            <div class="text-sm text-gray-600" id="visitor-email">-</div>
                                            <div class="text-sm text-gray-600 mt-2">Jadwal: <span id="visitor-schedule">-</span></div>
                                            <div class="text-sm text-gray-600">Jumlah: <span id="visitor-jumlah">-</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-6">
                                    <label class="flex items-center space-x-3 mb-4">
                                        <input type="checkbox" id="foto-sesuai" class="h-5 w-5 text-blue-600 rounded">
                                        <span class="text-gray-700">Foto pengunjung telah sesuai</span>
                                    </label>
                                    <label class="flex items-center space-x-3 mb-4">
                                        <input type="checkbox" class="h-5 w-5 text-blue-600 rounded" id="jumlah-sesuai">
                                        <span class="text-gray-700">Jumlah pengunjung yang datang telah sesuai</span>
                                    </label>
                                    <div id="jumlah-input" class="ml-8 mt-2 hidden">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah yang datang sebenarnya</label>
                                        <input id="jumlah-actual" type="number" class="w-full border border-gray-300 rounded-lg px-3 py-2" min="1" value="1">
                                    </div>
                                    <label class="flex items-center space-x-3">
                                        <input type="checkbox" class="h-5 w-5 text-blue-600 rounded" id="waktu-sesuai">
                                        <span class="text-gray-700">Tanggal dan jam telah sesuai jadwal</span>
                                    </label>
                                    <div id="waktu-input" class="ml-8 mt-2 hidden">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                                                <input id="tanggal-actual" type="date" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
                                                <input id="waktu-actual" type="time" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-3">
                                    <button id="confirmCheckinBtn" class="flex-1 bg-green-600 text-white py-3 rounded-lg font-medium hover:bg-green-700 transition">
                                        <i class="fas fa-check-circle mr-2"></i>Terima Kunjungan
                                    </button>
                                    <button id="confirmVisitRejectBtn" class="flex-1 bg-red-600 text-white py-3 rounded-lg font-medium hover:bg-red-700 transition">
                                        <i class="fas fa-times-circle mr-2"></i>Tolak Kunjungan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Verifikasi Kepulangan -->
                <div id="content-kepulangan" class="content-section p-6 hidden">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Daftar Pengunjung Sedang Berkunjung</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengunjung</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Masuk</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendamping</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @php $visitors = $reservations->where('status', 'sedang_berkunjung'); @endphp
                                    @forelse($visitors as $v)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-full flex items-center justify-center">
                                                    <span class="text-green-600 font-medium">{{ strtoupper(substr($v->nama_personil,0,2)) }}</span>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $v->nama_personil }}</div>
                                                    <div class="text-sm text-gray-500">{{ $v->perusahaan }} - {{ $v->jumlah_personil }} orang</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $v->waktu_masuk ?? optional($v->created_at)->format('d M Y') }}<br>
                                            <span class="text-gray-500">{{ optional($v->waktu_masuk)->format('H:i') ?? (optional($v->created_at)->format('H:i')) }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $v->jumlah_personil ?? 0 }}/{{ $v->jumlah_personil ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $v->nama_pendamping ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 checkout-btn" data-id="{{ $v->id }}" data-jumlah="{{ $v->jumlah_personil }}">
                                                <i class="fas fa-sign-out-alt mr-1"></i>Checkout
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-6 text-gray-500">Belum ada pengunjung sedang berkunjung.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <div id="checkout-form" class="bg-white border rounded-lg p-6 hidden">
                        <h3 class="text-xl font-bold mb-4">Form Verifikasi Kepulangan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pendamping</label>
                                <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2" value="Budi Santoso">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pukul Pulang</label>
                                <input type="time" class="w-full border border-gray-300 rounded-lg px-3 py-2" value="11:30">
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pengunjung yang Keluar</label>
                            <input type="number" class="w-full border border-gray-300 rounded-lg px-3 py-2" min="1" value="3" id="jumlah-keluar">
                            <div id="warning-message" class="mt-2 text-red-600 text-sm hidden">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                <span id="warning-text"></span>
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Pengunjung</label>
                            <textarea class="w-full border border-gray-300 rounded-lg px-3 py-2" rows="3" placeholder="Masukkan catatan kunjungan..."></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                                        <button id="cancelCheckout" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                            Batal
                                        </button>
                                        <button id="submitCheckout" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                            Simpan & Selesaikan
                                        </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Persetujuan -->
    <div id="approvalModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">Konfirmasi Persetujuan</h3>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menyetujui reservasi ini? Email konfirmasi dengan QR Code akan dikirim ke pengunjung.</p>
            <div class="flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50" id="cancelApprove">
                    Batal
                </button>
                <button type="button" id="confirmApprove" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    <i class="fas fa-check mr-2"></i>Setujui
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Image -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-70 hidden items-center justify-center z-50">
        <div class="relative">
            <img id="modalImage" src="" alt="Foto Pengunjung" class="max-w-md max-h-[80vh] rounded-lg shadow-lg">
            <button onclick="closeImageModal()" class="absolute top-2 right-2 bg-white rounded-full p-2 shadow text-gray-600 hover:bg-gray-100">
                ✕
            </button>
        </div>
    </div>

    <!-- Modal Penolakan -->
    <div id="rejectionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">Alasan Penolakan</h3>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                <textarea class="w-full border border-gray-300 rounded-lg px-3 py-2" rows="3" placeholder="Masukkan alasan penolakan..."></textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50" id="cancelReject">
                    Batal
                </button>
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    <i class="fas fa-times mr-2"></i>Tolak Reservasi
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
        <div id="filterModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">Filter Reservasi (Sederhana)</h3>
            <form method="GET" action="{{ route('dashboard') }}">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cari (nama / perusahaan / email)</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="w-full border rounded px-3 py-2" placeholder="Masukkan kata kunci...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="w-full border rounded px-3 py-2">
                            <option value="">Semua</option>
                            <option value="menunggu" {{ request('status')=='menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="disetujui" {{ request('status')=='disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status')=='ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="sedang_berkunjung" {{ request('status')=='sedang_berkunjung' ? 'selected' : '' }}>Sedang Berkunjung</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-between mt-4">
                    <button type="button" id="closeFilterBtn" class="px-4 py-2 border rounded">Batal</button>
                    <div class="space-x-2">
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 border rounded text-sm">Reset</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Terapkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sidebar Navigation
        document.querySelectorAll('.menu-item').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all menu items
                document.querySelectorAll('.menu-item').forEach(item => {
                    item.classList.remove('bg-blue-100', 'text-blue-600');
                    item.classList.add('text-gray-700', 'hover:bg-gray-100');
                });
                
                // Add active class to clicked menu item
                this.classList.add('bg-blue-100', 'text-blue-600');
                this.classList.remove('text-gray-700', 'hover:bg-gray-100');
                
                // Hide all content sections
                document.querySelectorAll('.content-section').forEach(content => {
                    content.classList.add('hidden');
                });
                
                // Show selected content section
                const menuId = this.id.replace('menu-', 'content-');
                document.getElementById(menuId).classList.remove('hidden');
            });
        });

        // Conditional form fields for verification
        document.getElementById('jumlah-sesuai').addEventListener('change', function() {
            document.getElementById('jumlah-input').classList.toggle('hidden', !this.checked);
        });

        document.getElementById('waktu-sesuai').addEventListener('change', function() {
            document.getElementById('waktu-input').classList.toggle('hidden', !this.checked);
        });

        // Approval Modal
        document.querySelectorAll('.approve-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('approvalModal').classList.remove('hidden');
            });
        });

        document.getElementById('cancelApprove').addEventListener('click', function() {
            document.getElementById('approvalModal').classList.add('hidden');
        });

        // Rejection Modal
        document.querySelectorAll('.reject-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('rejectionModal').classList.remove('hidden');
            });
        });

        document.getElementById('cancelReject').addEventListener('click', function() {
            document.getElementById('rejectionModal').classList.add('hidden');
        });

        // Checkout functionality: open checkout form and prefill data
        document.querySelectorAll('.checkout-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                const id = this.getAttribute('data-id');
                const jumlah = this.getAttribute('data-jumlah');
                // fetch reservation detail to prefill
                try {
                    const res = await fetch(`{{ url('reservations') }}/${id}/json`, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) { alert('Data reservasi tidak ditemukan'); return; }
                    const data = await res.json();
                    document.getElementById('checkout-form').classList.remove('hidden');
                    document.getElementById('jumlah-keluar').value = data.jumlah_personil || jumlah || 1;
                    // set default pendamping if any
                    const pendampingInput = document.querySelector('#checkout-form input[type="text"]');
                    if(pendampingInput) pendampingInput.value = data.nama_pendamping || '';
                    // store current checkout id
                    window.currentCheckoutId = id;
                } catch (err) {
                    console.error(err);
                    alert('Gagal mengambil data reservasi');
                }
            });
        });

        // Cancel checkout
        document.getElementById('cancelCheckout').addEventListener('click', function(){
            document.getElementById('checkout-form').classList.add('hidden');
            window.currentCheckoutId = null;
        });

        // Submit checkout
        document.getElementById('submitCheckout').addEventListener('click', async function(){
            const id = window.currentCheckoutId;
            if(!id){ alert('Pilih pengunjung terlebih dahulu.'); return; }
            const nama_pendamping = document.querySelector('#checkout-form input[type="text"]').value || null;
            const pukul = document.querySelector('#checkout-form input[type="time"]').value || null;
            const jumlah_keluar = document.getElementById('jumlah-keluar').value || 0;
            const catatan = document.querySelector('#checkout-form textarea') ? document.querySelector('#checkout-form textarea').value : null;
            try{
                const res = await fetch(`{{ url('reservations') }}/${id}/checkout`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify({ nama_pendamping, jumlah_keluar, catatan_keluar: catatan, waktu_keluar: pukul })
                });
                const data = await res.json();
                if(res.ok && data.success){
                    alert('Checkout berhasil.');
                    location.reload();
                } else {
                    alert(data.message || 'Gagal menyelesaikan checkout.');
                }
            }catch(err){ console.error(err); alert('Error saat menyimpan checkout'); }
        });

        // Warning for jumlah keluar (dynamic)
        document.getElementById('jumlah-keluar').addEventListener('input', function() {
            const warning = document.getElementById('warning-message');
            const warningText = document.getElementById('warning-text');
            const expected = parseInt(window.currentExpectedJumlah || this.getAttribute('data-expected') || this.value || 0);
            const current = parseInt(this.value || 0);
            if (current < expected) {
                warning.classList.remove('hidden');
                warningText.textContent = `Masih ada ${expected - current} pengunjung di dalam gedung!`;
            } else {
                warning.classList.add('hidden');
            }
        });

        // Close modals when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target.id === 'approvalModal') {
                document.getElementById('approvalModal').classList.add('hidden');
            }
            if (e.target.id === 'rejectionModal') {
                document.getElementById('rejectionModal').classList.add('hidden');
            }
            if (e.target.id === 'imageModal') {
                closeImageModal();
            }
        });

        // Image Modal functions
        function showImageModal(src) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImage');
            img.src = src;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Filter modal open/close
        const openFilterBtn = document.getElementById('openFilterBtn');
        const filterModal = document.getElementById('filterModal');
        const closeFilterBtn = document.getElementById('closeFilterBtn');

        if (openFilterBtn) openFilterBtn.addEventListener('click', () => filterModal.classList.remove('hidden'));
        if (closeFilterBtn) closeFilterBtn.addEventListener('click', () => filterModal.classList.add('hidden'));

        // Export dropdown toggle
        const exportBtn = document.getElementById('exportBtn');
        const exportMenu = document.getElementById('exportMenu');

        if (exportBtn) {
            exportBtn.addEventListener('click', function(e) {
                e.preventDefault();
                exportMenu.classList.toggle('hidden');
            });
        }

        // Klik pilihan export -> download PDF langsung
        document.querySelectorAll('.export-option').forEach(el => {
            el.addEventListener('click', function(e) {
                e.preventDefault();

                // Ambil nilai filter sederhana dari form (hanya status + search)
                const status = document.querySelector('select[name="status"]')?.value || '';
                const search = document.querySelector('input[name="search"]')?.value || '';

                // Buat URL dengan query parameters
                const url = new URL('{{ route("reservations.export.pdf") }}', window.location.origin);
                if (status) url.searchParams.append('status', status);
                if (search) url.searchParams.append('search', search);

                // Trigger download
                window.location.href = url.toString();

                // Tutup menu setelah klik
                exportMenu.classList.add('hidden');
            });
        });

        // Tutup export menu jika klik luar
        window.addEventListener('click', function(e) {
            if (exportMenu && !exportMenu.contains(e.target) && e.target !== exportBtn) {
                exportMenu.classList.add('hidden');
            }
        });

        let reservationToApprove = null;

        // Buka modal
        function openApproveModal(id) {
          reservationToApprove = id;
          document.getElementById('approvalModal').classList.remove('hidden');
        }

        // Tutup modal
        document.getElementById('cancelApprove').addEventListener('click', () => {
          document.getElementById('approvalModal').classList.add('hidden');
          reservationToApprove = null;
        });

        // Konfirmasi "Setujui"
        document.getElementById('confirmApprove').addEventListener('click', () => {
          if (reservationToApprove) {
            // submit form sesuai ID reservasi yang sedang dikonfirmasi
            document.getElementById(`approveForm-${reservationToApprove}`).submit();
            document.getElementById('approvalModal').classList.add('hidden');
          }
        });

        const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        async function ajaxApprove(id) {
            try {
                const res = await fetch(`{{ url('reservations') }}/${id}/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    // Update UI tanpa reload
                    const row = document.getElementById(`reservation-row-${id}`);
                    if (row) {
                        // Update status badge
                        const statusBadge = row.querySelector('span[class*="bg-"]');
                        if (statusBadge) {
                            statusBadge.textContent = 'Disetujui';
                            statusBadge.className = 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800';
                        }
                        // Sembunyikan tombol approve/reject, tampilkan delete
                        toggleActionsAfterDecision(id);
                    }

                    // Update counter statistik
                    updateStats('approved');

                    alert('✓ Reservasi berhasil disetujui!');
                } else {
                    alert(data.message || 'Gagal menyetujui reservasi.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan.');
            }
        }

        async function ajaxReject(id) {
            try {
                const res = await fetch(`{{ url('reservations') }}/${id}/reject`, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ reason: 'Kuota penuh' })  // Tambahkan ini
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    // Update UI tanpa reload
                    const row = document.getElementById(`reservation-row-${id}`);
                    if (row) {
                        // Update status badge
                        const statusBadge = row.querySelector('span[class*="bg-"]');
                        if (statusBadge) {
                            statusBadge.textContent = 'Ditolak';
                            statusBadge.className = 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800';
                        }
                        // Sembunyikan tombol approve/reject, tampilkan delete
                        toggleActionsAfterDecision(id);
                    }

                    // Update counter statistik
                    updateStats('rejected');

                    alert('✓ Reservasi berhasil ditolak!');
                } else {
                    alert(data.message || 'Gagal menolak reservasi.');
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan: ' + err.message);
            }
        }

        function updateStats(action) {
            // Kurangi counter "Menunggu Persetujuan"
            const waitingElement = document.querySelector('.grid > div:nth-child(1) h3');
            if (waitingElement) {
                let current = parseInt(waitingElement.textContent) || 0;
                if (current > 0) waitingElement.textContent = current - 1;
            }

            // Tambah counter sesuai action
            if (action === 'approved') {
                const approvedElement = document.querySelector('.grid > div:nth-child(2) h3');
                if (approvedElement) {
                    let current = parseInt(approvedElement.textContent) || 0;
                    approvedElement.textContent = current + 1;
                }
            } else if (action === 'rejected') {
                const rejectedElement = document.querySelector('.grid > div:nth-child(4) h3');
                if (rejectedElement) {
                    let current = parseInt(rejectedElement.textContent) || 0;
                    rejectedElement.textContent = current + 1;
                }
            }
        }

        function toggleActionsAfterDecision(id) {
            const row = document.getElementById(`reservation-row-${id}`);
            if (!row) return;
            
            // Sembunyikan approve/reject
            const approveReject = row.querySelector('.action-approve-reject');
            if (approveReject) approveReject.classList.add('hidden');
            
            // Tampilkan delete
            const deleteContainer = row.querySelector('.action-delete-container');
            if (deleteContainer) deleteContainer.classList.remove('hidden');
        }
    </script>

    <!-- HTML5 QR Code library + verification script -->
    <script src="https://unpkg.com/html5-qrcode@2.3.7/minified/html5-qrcode.min.js"></script>
    <script>
        (function(){
            const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const baseReservationsUrl = `{{ url('reservations') }}`;
            let html5QrcodeScanner = null;
            const startBtn = document.getElementById('startScannerBtn');
            const qrReader = document.getElementById('qr-reader');
            const qrPlaceholder = document.getElementById('qr-placeholder');

            function parseIdFromQr(text){
                if(!text) return null;
                // jika format RESV:28 atau hanya 28
                if(text.includes(':')) return text.split(':').pop().trim();
                return text.trim();
            }

            async function fetchReservationJson(id){
                try{
                    const res = await fetch(`${baseReservationsUrl}/${id}/json`, { headers: { 'Accept': 'application/json' } });
                    if(!res.ok) { alert('Reservasi tidak ditemukan'); return null; }
                    const data = await res.json();
                    // tampilkan preview
                    document.getElementById('visitor-preview').classList.remove('hidden');
                    document.getElementById('visitor-name').textContent = data.nama_personil || '-';
                    document.getElementById('visitor-company').textContent = data.perusahaan || '-';
                    document.getElementById('visitor-email').textContent = data.email || '-';
                    document.getElementById('visitor-jumlah').textContent = data.jumlah_personil || '-';
                    if(data.tanggal_kunjungan){
                        const d = new Date(data.tanggal_kunjungan);
                        const time = data.waktu_kunjungan ? data.waktu_kunjungan : '';
                        document.getElementById('visitor-schedule').textContent = `${d.toLocaleDateString()} ${time}`;
                        // set default actual fields
                        const tanggalActual = document.getElementById('tanggal-actual');
                        const waktuActual = document.getElementById('waktu-actual');
                        if(tanggalActual) tanggalActual.value = data.tanggal_kunjungan ? data.tanggal_kunjungan.split('T')[0] : '';
                        if(waktuActual) waktuActual.value = data.waktu_kunjungan ? data.waktu_kunjungan : '';
                    }
                    if(data.foto){
                        document.getElementById('visitor-photo').src = data.foto;
                    } else {
                        document.getElementById('visitor-photo').src = '';
                    }
                    window.currentVerifyReservationId = data.id;
                    return data;
                }catch(err){
                    console.error(err);
                    alert('Gagal mengambil data reservasi');
                    return null;
                }
            }

            startBtn && startBtn.addEventListener('click', async function(){
                if(html5QrcodeScanner) return;
                qrPlaceholder.style.display = 'none';
                qrReader.style.display = 'block';
                html5QrcodeScanner = new Html5Qrcode('qr-reader');
                try{
                    const cameras = await Html5Qrcode.getCameras();
                    const cameraId = (cameras && cameras.length) ? cameras[0].id : null;
                    if(!cameraId){ alert('Tidak menemukan kamera'); return; }
                    await html5QrcodeScanner.start(
                        cameraId,
                        { fps: 10, qrbox: 250 },
                        async (decodedText, decodedResult) => {
                            const id = parseIdFromQr(decodedText);
                            if(!id) { alert('QR tidak dikenali'); return; }
                            await fetchReservationJson(id);
                            // hentikan scanner setelah sukses membaca
                            try{ await html5QrcodeScanner.stop(); }catch(e){}
                            html5QrcodeScanner = null;
                            qrReader.style.display = 'none';
                            qrPlaceholder.style.display = 'block';
                        },
                        (errorMessage) => {
                            // ignore scan errors
                        }
                    );
                }catch(err){
                    console.error(err);
                    alert('Gagal mengakses kamera: ' + err);
                    qrReader.style.display = 'none';
                    qrPlaceholder.style.display = 'block';
                    html5QrcodeScanner = null;
                }
            });

            // show/hide jumlah & waktu inputs already wired above, ensure listeners exist
            const jumlahCheckbox = document.getElementById('jumlah-sesuai');
            if(jumlahCheckbox) jumlahCheckbox.addEventListener('change', function(){
                document.getElementById('jumlah-input').classList.toggle('hidden', this.checked);
            });
            const waktuCheckbox = document.getElementById('waktu-sesuai');
            if(waktuCheckbox) waktuCheckbox.addEventListener('change', function(){
                document.getElementById('waktu-input').classList.toggle('hidden', this.checked);
            });

            // Check-in (Terima Kunjungan)
            document.getElementById('confirmCheckinBtn').addEventListener('click', async function(){
                const id = window.currentVerifyReservationId;
                if(!id){ alert('Belum ada reservasi yang discan.'); return; }
                const jumlah_actual = document.getElementById('jumlah-actual') ? document.getElementById('jumlah-actual').value : null;
                const tanggal_actual = document.getElementById('tanggal-actual') ? document.getElementById('tanggal-actual').value : null;
                const waktu_actual = document.getElementById('waktu-actual') ? document.getElementById('waktu-actual').value : null;
                try{
                    const res = await fetch(`${baseReservationsUrl}/${id}/checkin`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                        body: JSON.stringify({ jumlah_actual, tanggal_actual, waktu_actual })
                    });
                    const data = await res.json();
                    if(res.ok && data.success){
                        alert('Check-in berhasil.');
                        location.reload();
                    } else {
                        alert('Gagal check-in.');
                    }
                }catch(err){ console.error(err); alert('Error saat check-in'); }
            });

            // Reject at verification
            document.getElementById('confirmVisitRejectBtn').addEventListener('click', async function(){
                const id = window.currentVerifyReservationId;
                if(!id){ alert('Belum ada reservasi yang discan.'); return; }
                const reason = prompt('Masukkan alasan penolakan:');
                if(reason === null) return; // cancel
                try{
                    const res = await fetch(`${baseReservationsUrl}/${id}/visit-reject`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                        body: JSON.stringify({ reason })
                    });
                    const data = await res.json();
                    if(res.ok && data.success){
                        alert('Reservasi ditolak.');
                        location.reload();
                    } else {
                        alert('Gagal menolak reservasi.');
                    }
                }catch(err){ console.error(err); alert('Error saat menolak kunjungan'); }
            });
        })();
    </script>

</body>
</html>