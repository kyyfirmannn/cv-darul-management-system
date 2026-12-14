<?php

namespace App\Http\Controllers\FieldWorker;

use App\Data\KruDummyData;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class FieldWorkerController extends Controller
{
    /**
     * Tampilkan halaman Beranda & Ringkasan Tugas Hari Ini untuk Kru Lapangan.
     */
    public function beranda(): View
    {
        return view('kru.beranda', [
            'crew' => KruDummyData::crewProfile(),
            'navItems' => KruDummyData::navItems(),
            'notifications' => KruDummyData::notifications(),
            'progress' => KruDummyData::progressSummary(),
            'statusFlow' => KruDummyData::statusFlow(),
            'mainTask' => KruDummyData::todayMainTask(),
            'otherTodayTasks' => KruDummyData::todayOtherTasks(),
            'completedTasks' => KruDummyData::completedTasksThisWeek(),
        ]);
    }

    /**
     * Tampilkan halaman Daftar Jadwal & Penugasan untuk Kru Lapangan.
     */
    public function jadwal(): View
    {
        return view('kru.jadwal', [
            'crew' => KruDummyData::crewProfile(),
            'navItems' => KruDummyData::navItems(),
            'notifications' => KruDummyData::notifications(),
            'progress' => KruDummyData::progressSummary(),
            'statusFlow' => KruDummyData::statusFlow(),
            'scheduleDays' => KruDummyData::scheduleDays(),
            'schedules' => KruDummyData::schedules(),
        ]);
    }
}
