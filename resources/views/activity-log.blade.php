<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log - MAN 2 Surakarta</title>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/manajemen-surat.css') }}">
    <style>
        .activity-log-section {
            padding: 24px 0;
        }
        .activity-log-panel {
            background: #ffffff;
            border: 1px solid #e5e8e5;
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 18px 42px rgba(40, 73, 44, 0.06);
        }
        .activity-log-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }
        .activity-log-table th,
        .activity-log-table td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid #edf3ee;
            vertical-align: top;
            font-size: 14px;
            color: #2b3a30;
        }
        .activity-log-table th {
            background: #f8fbf8;
            color: #4f6657;
            font-weight: 700;
        }
        .activity-log-table tbody tr:hover {
            background: #fbfdf8;
        }
        .log-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eef7ef;
            color: #26512e;
            font-size: 12px;
            font-weight: 600;
        }
        .log-meta {
            display: grid;
            gap: 4px;
        }
        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }
        .activity-note {
            max-width: 420px;
            color: #4f5f53;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="main-layout">
        @include('layouts.sidebar')

        <main class="main-content">
            <div class="top-bar">
                <div class="search-container">
                    <form action="{{ route('activity-log') }}" method="GET">
                        <input
                            type="text"
                            name="q"
                            value="{{ $query }}"
                            class="search-input"
                            placeholder="Cari aktivitas, pengguna, aksi, atau subjek..."
                        >
                    </form>
                </div>
                <div class="top-bar-note">
                    Monitor semua aktivitas sistem yang direkam oleh aplikasi, termasuk akses file, status disposisi, dan pembuatan dokumen.
                </div>
            </div>

            <section class="page-header">
                <div class="header-content">
                    <span class="eyebrow">LOG AKTIVITAS</span>
                    <h1>Riwayat Aktivitas Sistem</h1>
                    <p>
                        Gunakan halaman ini untuk meninjau operasi penting yang dilakukan oleh pengguna di sistem.
                        Riwayat mencakup perubahan status, akses arsip, dan pembuatan surat atau SPPD.
                    </p>
                </div>
                <div class="workflow-panel">
                    <strong>Total catatan:</strong>
                    <span>{{ $logs->total() }} entri</span>
                </div>
            </section>

            <section class="activity-log-section">
                <div class="activity-log-panel">
                    <table class="activity-log-table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Aksi</th>
                                <th>Subjek</th>
                                <th>ID</th>
                                <th>Deskripsi</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td>{{ optional($log->created_at)->format('d M Y H:i') ?? '-' }}</td>
                                    <td>{{ $log->user_name ?: 'Tidak diketahui' }}</td>
                                    <td><span class="log-badge">{{ $log->action }}</span></td>
                                    <td>{{ $log->subject_type ?: '-' }}</td>
                                    <td>{{ $log->subject_id ?: '-' }}</td>
                                    <td class="activity-note">{{ $log->description ?: '-' }}</td>
                                    <td>{{ $log->ip_address ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 24px 0; color: #5f6d64;">
                                        Belum ada catatan aktivitas yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="pagination-wrapper">
                        {{ $logs->links() }}
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
