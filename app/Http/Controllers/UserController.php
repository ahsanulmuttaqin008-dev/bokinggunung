<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gunung;
use App\Models\Booking;
use App\Models\Jalur;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UserController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Gunung::with('jalurs');
        if ($request->has('wilayah') && $request->wilayah != '') {
            $query->where('wilayah', $request->wilayah);
        }
        $gunungs = $query->get();
        $myBookings = Booking::with('jalur.gunung')->where('id_user', Auth::id())->get();
        return view('user.dashboard', compact('gunungs', 'myBookings'));
    }

    public function book(Request $request)
    {
        $request->validate([
            'id_jalur' => 'required|exists:jalurs,id_jalur',
            'tgl_mendaki' => 'required|date',
            'jml_orang' => 'required|integer|min:1'
        ]);

        $jalur = Jalur::with('gunung')->findOrFail($request->id_jalur);
        
        // Cek Kuota
        $booked = Booking::where('id_jalur', $jalur->id_jalur)
                         ->where('tgl_mendaki', $request->tgl_mendaki)
                         ->sum('jml_orang');
                         
        if ($booked + $request->jml_orang > $jalur->kapasitas_max) {
            return back()->with('error', 'Kuota tidak mencukupi untuk tanggal tersebut.');
        }

        // Kalkulasi
        $total_bayar = ($request->jml_orang * $jalur->gunung->tarif_dasar) + ($request->jml_orang * 5000);

        $booking = Booking::create([
            'id_user' => Auth::id(),
            'id_jalur' => $jalur->id_jalur,
            'tgl_mendaki' => $request->tgl_mendaki,
            'jml_orang' => $request->jml_orang,
            'total_bayar' => $total_bayar,
            'status' => 'pending'
        ]);

        // E-Ticket QR - storing the QR in memory and serving it on the view is better, but SRS says generate. We can generate on the fly in the view.
        return redirect()->route('user.ticket', $booking->id_booking)->with('success', 'Booking berhasil!');
    }

    public function ticket($id)
    {
        $booking = Booking::with(['jalur.gunung', 'user'])->where('id_user', Auth::id())->findOrFail($id);
        $qrCode = QrCode::size(250)->margin(2)->errorCorrection('H')->generate('MB-TICKET-' . $booking->id_booking);
        return view('user.ticket', compact('booking', 'qrCode'));
    }

    public function destroy($id)
    {
        $booking = Booking::where('id_user', Auth::id())->findOrFail($id);
        $booking->delete();
        return back()->with('success', 'Riwayat booking #' . $booking->id_booking . ' berhasil dihapus.');
    }
}
