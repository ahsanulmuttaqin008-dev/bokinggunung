<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminController extends Controller
{
    public function dashboard()
    {
        $bookings = Booking::with(['user', 'jalur.gunung'])->orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('bookings'));
    }

    public function scan(Request $request)
    {
        $booking_id_raw = $request->booking_id;
        $booking_id = str_replace('MB-TICKET-', '', $booking_id_raw);

        $booking = Booking::find($booking_id);
        
        if (!$booking) {
            return back()->with('error', 'Tiket tidak valid atau tidak ditemukan!');
        }
        
        if ($booking->status === 'scanned') {
            return back()->with('error', 'Tiket ini sudah di-scan sebelumnya!');
        }

        $booking->update(['status' => 'scanned']);
        
        return back()->with('success', 'Tiket #' . $booking->id_booking . ' berhasil divalidasi (Check-in sukses).');
    }

    public function complete($id)
    {
        $booking = Booking::findOrFail($id);
        
        if ($booking->status !== 'scanned') {
            return back()->with('error', 'Status tiket harus discan (Check-in) terlebih dahulu sebelum bisa diselesaikan!');
        }

        $booking->update(['status' => 'completed']);
        return back()->with('success', 'Pendaki untuk tiket #' . $booking->id_booking . ' telah dikonfirmasi turun dengan selamat.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        return back()->with('success', 'Riwayat booking #' . $booking->id_booking . ' berhasil dihapus.');
    }
}
