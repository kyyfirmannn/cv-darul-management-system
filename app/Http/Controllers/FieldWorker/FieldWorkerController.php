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

    /**
     * Tampilkan halaman Detail Tugas, Loading List & Aksi Lapangan.
     */
    public function detailTugas(?string $id = null): View
    {
        $taskId = $id ?: KruDummyData::defaultTaskDetailId();

        return view('kru.detail-tugas', [
            'crew' => KruDummyData::crewProfile(),
            'navItems' => KruDummyData::navItems(),
            'notifications' => KruDummyData::notifications(),
            'progress' => KruDummyData::progressSummary(),
            'statusFlow' => KruDummyData::statusFlow(),
            'schedules' => KruDummyData::schedules(),
            'task' => KruDummyData::findScheduleById($taskId),
        ]);
    }

    /**
     * Tampilkan halaman Daftar & Form Pelaporan Kerusakan / Kehilangan Barang.
     */
    public function laporKerusakan(): View
    {
        return view('kru.lapor-kerusakan', [
            'crew' => KruDummyData::crewProfile(),
            'navItems' => KruDummyData::navItems(),
            'notifications' => KruDummyData::notifications(),
            'progress' => KruDummyData::progressSummary(),
            'statusFlow' => KruDummyData::statusFlow(),
            'schedules' => KruDummyData::schedules(),
            'damageMeta' => KruDummyData::damageReportMeta(),
            'damageReports' => KruDummyData::damageReports(),
        ]);
    }

    /**
     * Tampilkan halaman Riwayat Upah & Bonus milik Kru Lapangan (read-only).
     */
    public function upah(): View
    {
        return view('kru.upah', [
            'crew' => KruDummyData::crewProfile(),
            'navItems' => KruDummyData::navItems(),
            'notifications' => KruDummyData::notifications(),
            'progress' => KruDummyData::progressSummary(),
            'statusFlow' => KruDummyData::statusFlow(),
            'payrollSummary' => KruDummyData::payrollSummary(),
            'payrollHistory' => KruDummyData::payrollHistory(),
        ]);
    }

    /**
     * Tampilkan halaman Peta & Rute Live Armada (Leaflet.js + OpenStreetMap).
     */
    public function petaRute(?string $id = null): View
    {
        $taskId = $id ?: KruDummyData::defaultTaskDetailId();
        $task = KruDummyData::findScheduleById($taskId);
        $routes = KruDummyData::routeTrackingData();
        $routeInfo = $routes[$task['id_jadwal']] ?? reset($routes);

        return view('kru.peta-rute', [
            'crew' => KruDummyData::crewProfile(),
            'navItems' => KruDummyData::navItems(),
            'notifications' => KruDummyData::notifications(),
            'progress' => KruDummyData::progressSummary(),
            'statusFlow' => KruDummyData::statusFlow(),
            'schedules' => KruDummyData::schedules(),
            'task' => $task,
            'routeInfo' => $routeInfo,
        ]);
    }
}
