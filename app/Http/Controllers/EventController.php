<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Event;
use App\Models\MonthlySchedule;
use App\Models\DailySchedule;

class EventController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $events = Event::where(function ($query) use ($today) {
                $query->whereDate('tanggal_selesai', '>=', $today)
                      ->orWhere(function ($q) use ($today) {
                          $q->whereNull('tanggal_selesai')
                            ->whereDate('tanggal', '>=', $today);
                      });
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu', 'asc')
            ->get();

        return view('admin.event', compact('events'));
    }

    /**
     * Simpan Event Baru (Individu atau Perusahaan) dengan Rentang Tanggal Mulai - Selesai
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'nullable|string|max:100',
            'tanggal' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal',
            'waktu' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu',
            'jenis_event' => 'required|in:individu,perusahaan',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih akhir dari waktu mulai.',
        ]);

        do {
            $idEvent = 'EV' . strtoupper(Str::random(5));
        } while (Event::where('id_event', $idEvent)->exists());

        Event::create([
            'id_event' => $idEvent,
            'nama_event' => $request->nama_event ?: ($request->jenis_event === 'perusahaan' ? 'Event Perusahaan' : 'Event Individu'),
            'tanggal' => $request->tanggal,
            'tanggal_selesai' => $request->tanggal_selesai,
            'waktu' => $request->waktu . ':00',
            'waktu_selesai' => $request->waktu_selesai . ':00',
            'username' => Auth::user()->username,
            'jenis_event' => $request->jenis_event,
        ]);

        return back()->with('success', 'Event berhasil ditambahkan ke kalender.');
    }

    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return back()->with('success', 'Event berhasil dihapus.');
    }

    /**
     * Lapis 1: Simpan Jam Ketersediaan Global 1 Bulan Penuh
     */
    public function saveMonthlySchedule(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m',
            'jam_tersedia' => 'required|array|min:1',
            'jam_tersedia.*' => 'date_format:H:i',
        ]);

        $hours = collect($request->jam_tersedia)->unique()->sort()->values()->toArray();

        MonthlySchedule::updateOrCreate(
            ['bulan' => $request->bulan],
            ['jam_tersedia' => $hours]
        );

        return back()->with('success', 'Jam ketersediaan global untuk bulan ' . $request->bulan . ' berhasil disimpan.');
    }

    /**
     * Lapis 2: Simpan Pengaturan Batch Per Hari (Set Libur atau Jam Khusus)
     */
    public function saveDailyBatchSchedule(Request $request)
    {
        $request->validate([
            'dates' => 'required|string',
            'mode' => 'required|in:libur,custom_jam,reset',
            'jam_tersedia' => 'nullable|array',
            'jam_tersedia.*' => 'date_format:H:i',
        ]);

        $dates = json_decode($request->dates, true);

        if (!is_array($dates) || count($dates) === 0) {
            return back()->withErrors(['dates' => 'Pilih minimal satu tanggal pada kalender terlebih dahulu.']);
        }

        if ($request->mode === 'custom_jam' && empty($request->jam_tersedia)) {
            return back()->withErrors(['jam_tersedia' => 'Pilih minimal satu slot jam untuk tanggal terpilih.']);
        }

        $hours = !empty($request->jam_tersedia)
            ? collect($request->jam_tersedia)->unique()->sort()->values()->toArray()
            : null;

        foreach ($dates as $date) {
            if ($request->mode === 'reset') {
                DailySchedule::where('tanggal', $date)->delete();
            } elseif ($request->mode === 'libur') {
                DailySchedule::updateOrCreate(
                    ['tanggal' => $date],
                    ['is_libur' => true, 'jam_tersedia' => null]
                );
            } else {
                DailySchedule::updateOrCreate(
                    ['tanggal' => $date],
                    ['is_libur' => false, 'jam_tersedia' => $hours]
                );
            }
        }

        return back()->with('success', 'Pengaturan jadwal untuk ' . count($dates) . ' tanggal terpilih berhasil diperbarui.');
    }
}