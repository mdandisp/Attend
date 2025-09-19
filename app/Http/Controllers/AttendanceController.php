<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')->orderBy('date', 'desc')->get();
        return view('attendances.index', compact('attendances'));
    }

    public function viewPdf()
    {
        $attendances = Attendance::with('user')->orderBy('date', 'desc')->get();
        $pdf = Pdf::loadView('attendances.pdf', compact('attendances'));
        return $pdf->stream('laporan-presensi.pdf');
    }

    public function exportPdf()
    {
        $attendances = Attendance::with('user')->orderBy('date', 'desc')->get();
        $pdf = Pdf::loadView('attendances.pdf', compact('attendances'));
        return $pdf->download('laporan-presensi.pdf');
    }
}
