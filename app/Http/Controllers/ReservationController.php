<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationRejected;
use App\Mail\ReservationApproved;
use Barryvdh\DomPDF\Facade\Pdf;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::query();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_personil', 'like', '%' . $request->search . '%')
                  ->orWhere('perusahaan', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $reservations = $query->get();

        // Menghitung status
        $waiting = $reservations->where('status', 'menunggu')->count();
        $approved = $reservations->where('status', 'disetujui')->count();
        $visiting = $reservations->where('status', 'sedang_berkunjung')->count();
        $rejected = $reservations->where('status', 'ditolak')->count();

        return view('admin.dashboard', compact('reservations', 'waiting', 'approved', 'visiting', 'rejected'));
    }

    public function create()
    {
        return view('test');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_personil' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email',
            'jumlah_personil' => 'required|integer|min:1',
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan foto
        $fotoPath = $request->file('foto')->store('foto_personil', 'public');

        $reservation = Reservation::create([
            'nama_personil' => $request->nama_personil,
            'perusahaan' => $request->perusahaan,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'jumlah_personil' => $request->jumlah_personil,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'waktu_kunjungan' => $request->waktu_kunjungan,
            'foto' => $fotoPath,
            'status' => 'menunggu',
        ]);

        // Redirect to a thank-you page first, then that page will redirect to landing
        return redirect()->route('reservations.thankyou')->with('success', 'Reservasi Anda telah dikirim! Silakan tunggu konfirmasi admin.');
    }

    /**
     * Show thank-you page after reservation submission
     */
    public function thankYou()
    {
        return view('thankyou');
    }

    public function update(Request $request, $id)
    {
        $r = Reservation::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'required',
            'jumlah_personil' => 'required|integer|min:1',
        ]);

        $r->update([
            'nama_personil' => $request->nama ?? $request->nama_personil,
            'perusahaan' => $request->instansi ?? $request->perusahaan,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'waktu_kunjungan' => $request->waktu_kunjungan,
            'jumlah_personil' => $request->jumlah_personil,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Reservasi berhasil diperbarui.']);
        }

        return redirect()->route('dashboard')->with('success', 'Reservasi berhasil diperbarui.');
    }
public function approve(Request $request, $id)
{
    $r = Reservation::findOrFail($id);
    $r->status = 'disetujui';
    $r->save();

    // Buat isi QR code dari data reservasi dengan properti yang benar
    $qrContent = "Reservasi ID: {$r->id}\nNama: {$r->nama_personil}\nPerusahaan: {$r->perusahaan}\nTanggal: {$r->tanggal_kunjungan}\nWaktu: {$r->waktu_kunjungan}\nJumlah: {$r->jumlah_personil}";
    $qrPath = 'qr-codes/reservation-' . $r->id . '.png';

    // Pastikan folder qr-codes sudah ada
    if (!Storage::exists('public/qr-codes')) {
        Storage::makeDirectory('public/qr-codes');
    }

    // Simpan QR code ke storage/app/public/qr-codes
    QrCode::size(300)->generate($qrContent, storage_path('app/public/' . $qrPath));

    try {
        // Gunakan send() bukan queue() untuk testing
        Mail::to($r->email)->send(new ReservationApproved($r, $qrPath));
    } catch (\Exception $e) {
        // log error jika perlu
        \Log::error('Email send failed: ' . $e->getMessage());
    }

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'id' => $r->id, 'status' => $r->status]);
    }

    return redirect()->route('dashboard')->with('success', 'Reservasi disetujui dan QR code dikirim.');
}

    // Tambahkan method reject yang dipanggil oleh route 'reservations.reject'
    public function reject(Request $request, $id)
    {
        $r = Reservation::findOrFail($id);
        $r->status = 'ditolak';
        if ($request->filled('reason')) {
            $r->reason = $request->reason;
        }
        $r->save();

        // kirim email penolakan async
        try {
            Mail::to($r->email)->queue(new ReservationRejected($r));
        } catch (\Exception $e) {
            // log jika perlu
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'id' => $r->id, 'status' => $r->status]);
        }

        return redirect()->route('dashboard')->with('success', 'Reservasi ditolak.');
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Reservasi berhasil dihapus.']);
        }

        return redirect()->route('dashboard')->with('success', 'Reservasi berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $query = Reservation::query();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_personil', 'like', '%' . $request->search . '%')
                  ->orWhere('perusahaan', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_kunjungan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_kunjungan', '<=', $request->end_date);
        }

        $reservations = $query->get();

        $pdf = Pdf::loadView('admin.exports', compact('reservations'));
        return $pdf->download('reservasi_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    public function exportPdf(Request $request)
    {
        $query = Reservation::query();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_personil', 'like', '%' . $request->search . '%')
                  ->orWhere('perusahaan', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_kunjungan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_kunjungan', '<=', $request->end_date);
        }

        $reservations = $query->get();

        $pdf = Pdf::loadView('admin.exports', compact('reservations'));
        return $pdf->download('reservasi_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Return reservation data as JSON for verification UI
     */
    public function showJson($id)
    {
        $r = Reservation::findOrFail($id);
        return response()->json([
            'id' => $r->id,
            'nama_personil' => $r->nama_personil,
            'perusahaan' => $r->perusahaan,
            'email' => $r->email,
            'telepon' => $r->telepon,
            'jumlah_personil' => $r->jumlah_personil,
            'tanggal_kunjungan' => $r->tanggal_kunjungan,
            'waktu_kunjungan' => $r->waktu_kunjungan,
            'foto' => $r->foto ? asset('storage/' . $r->foto) : null,
            'status' => $r->status,
            'qr_path' => file_exists(storage_path('app/public/qr-codes/reservation-' . $r->id . '.png')) ? asset('storage/qr-codes/reservation-' . $r->id . '.png') : null,
        ]);
    }

    /**
     * Mark a reservation as 'sedang_berkunjung' (check-in)
     */
    public function checkin(Request $request, $id)
    {
        $r = Reservation::findOrFail($id);

        // Only allow check-in from approved reservations (optional)
        if ($r->status !== 'disetujui' && $r->status !== 'menunggu') {
            // allow checkin from other statuses only if forced by admin
        }

        if ($request->filled('jumlah_actual')) {
            $r->jumlah_personil = (int) $request->jumlah_actual;
        }

        $r->status = 'sedang_berkunjung';
        $r->save();

        return response()->json(['success' => true, 'id' => $r->id, 'status' => $r->status]);
    }

    /**
     * Reject a visit at verification time (mark as ditolak)
     */
    public function visitReject(Request $request, $id)
    {
        $r = Reservation::findOrFail($id);
        $r->status = 'ditolak';
        if ($request->filled('reason')) {
            $r->reason = $request->reason;
        }
        $r->save();

        try {
            Mail::to($r->email)->queue(new ReservationRejected($r));
        } catch (\Exception $e) {
            \Log::error('Visit reject mail failed: ' . $e->getMessage());
        }

        return response()->json(['success' => true, 'id' => $r->id, 'status' => $r->status]);
    }

    /**
     * Checkout / Verifikasi Kepulangan
     */
    public function checkout(Request $request, $id)
    {
        $r = Reservation::findOrFail($id);

        $request->validate([
            'nama_pendamping' => 'nullable|string|max:255',
            'jumlah_keluar' => 'required|integer|min:0',
            'catatan_keluar' => 'nullable|string',
            'waktu_keluar' => 'nullable|date_format:H:i',
        ]);

        $jumlah_keluar = (int) $request->jumlah_keluar;
        $original = (int) $r->jumlah_personil;

        if ($jumlah_keluar < $original) {
            $remaining = $original - $jumlah_keluar;
            return response()->json(['success' => false, 'message' => "Terdapat $remaining pengunjung yang masih berada di dalam. Pastikan semua keluar sebelum menyelesaikan checkout."]); 
        }

        $r->nama_pendamping = $request->nama_pendamping ?? $r->nama_pendamping;
        $r->jumlah_keluar = $jumlah_keluar;
        $r->catatan_keluar = $request->catatan_keluar ?? $r->catatan_keluar;

        // if waktu_keluar provided (H:i) combine with today date, otherwise use now()
        if ($request->filled('waktu_keluar')) {
            $date = now()->format('Y-m-d');
            $r->waktu_keluar = \Carbon\Carbon::createFromFormat('Y-m-d H:i', "$date {$request->waktu_keluar}");
        } else {
            $r->waktu_keluar = now();
        }

        $r->status = 'selesai';
        $r->save();

        return response()->json(['success' => true, 'id' => $r->id, 'status' => $r->status]);
    }
}