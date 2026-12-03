<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $action = $request->string('action')->toString();
        $module = $request->string('module')->toString();
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        $actions = ActivityLog::query()->distinct()->orderBy('action')->pluck('action');
        $modules = ActivityLog::query()->distinct()->orderBy('module')->pluck('module');

        $logs = $this->filtered($request)
            ->paginate(30)
            ->withQueryString();

        return view('admin.logs.index', compact(
            'logs',
            'actions',
            'modules',
            'q',
            'action',
            'module',
            'from',
            'to'
        ));
    }

    /**
     * Ekspor hasil filter log aktivitas ke berkas CSV (UTF-8 BOM agar Excel rapi).
     */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request);
        $filename = 'log-aktivitas-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');

            // BOM agar karakter Indonesia tampil benar ketika dibuka di Excel.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Waktu', 'Pengguna', 'Tindakan', 'Modul', 'Keterangan', 'Alamat IP']);

            $query->chunk(500, function ($logs) use ($out) {
                foreach ($logs as $log) {
                    fputcsv($out, [
                        $log->created_at?->format('Y-m-d H:i:s'),
                        $log->user_name,
                        ucfirst((string) $log->action),
                        ucfirst((string) $log->module),
                        $log->description,
                        $log->ip_address,
                    ]);
                }
            });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Query dasar yang dipakai bersama oleh halaman daftar dan ekspor.
     */
    private function filtered(Request $request): Builder
    {
        $q = $request->string('q')->trim()->toString();
        $action = $request->string('action')->toString();
        $module = $request->string('module')->toString();
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        return ActivityLog::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($builder) => $builder
                ->where('user_name', 'like', '%'.$q.'%')
                ->orWhere('description', 'like', '%'.$q.'%')
                ->orWhere('ip_address', 'like', '%'.$q.'%')))
            ->when($action !== '', fn ($query) => $query->where('action', $action))
            ->when($module !== '', fn ($query) => $query->where('module', $module))
            ->when($from !== '', fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->latest('id');
    }
}
