<x-layouts.admin title="Log Aktivitas" subtitle="Riwayat tindakan pada portal untuk audit dan pemantauan."
                  :breadcrumbs="[['label' => 'Log Aktivitas']]">
    <div class="panel mb-4">
        <form class="toolbar" method="GET" action="{{ route('admin.logs.index') }}">
            <div class="search">
                <x-icon name="search" :size="15" />
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari pengguna, keterangan, IP…"
                       aria-label="Cari log" maxlength="255">
            </div>

            <select name="action" aria-label="Filter tindakan" onchange="this.form.submit()">
                <option value="">Semua tindakan</option>
                @foreach ($actions as $item)
                    <option value="{{ $item }}" @selected($action === $item)>{{ ucfirst($item) }}</option>
                @endforeach
            </select>

            <select name="module" aria-label="Filter modul" onchange="this.form.submit()">
                <option value="">Semua modul</option>
                @foreach ($modules as $item)
                    <option value="{{ $item }}" @selected($module === $item)>{{ ucfirst($item) }}</option>
                @endforeach
            </select>

            <label class="visually-hidden" for="from">Dari tanggal</label>
            <input type="date" id="from" name="from" value="{{ $from }}" onchange="this.form.submit()">

            <label class="visually-hidden" for="to">Sampai tanggal</label>
            <input type="date" id="to" name="to" value="{{ $to }}" onchange="this.form.submit()">

            <button class="btn btn-outline-secondary btn-sm" type="submit">Terapkan</button>

            @if ($q !== '' || $action !== '' || $module !== '' || $from !== '' || $to !== '')
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.logs.index') }}">Reset</a>
            @endif

            <a class="btn btn-outline-secondary btn-sm"
               href="{{ route('admin.logs.export', array_filter(['q' => $q, 'action' => $action, 'module' => $module, 'from' => $from, 'to' => $to])) }}">
                <x-icon name="download" :size="14" /> Ekspor CSV
            </a>

            <span class="ms-auto small text-muted">{{ $logs->total() }} data</span>
        </form>
    </div>

    @if ($logs->isEmpty())
        <div class="panel">
            <x-portal.empty-state icon="history" title="Tidak ada log"
                                  message="Belum ada aktivitas yang tercatat untuk filter ini." />
        </div>
    @else
        <div class="panel">
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th scope="col" style="width:64px">No</th>
                            <th scope="col">Waktu</th>
                            <th scope="col">Pengguna</th>
                            <th scope="col">Tindakan</th>
                            <th scope="col">Modul</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $index => $log)
                            <tr>
                                <td>{{ $logs->firstItem() + $index }}</td>
                                <td class="text-nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                                <td>{{ $log->user_name ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $log->action === 'delete' ? 'badge-danger' : ($log->action === 'login' ? 'badge-info' : 'badge-neutral') }}">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td>{{ ucfirst($log->module) }}</td>
                                <td>{{ $log->description }}</td>
                                <td class="text-nowrap">{{ $log->ip_address }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $logs->links() }}
        </div>
    @endif
</x-layouts.admin>
