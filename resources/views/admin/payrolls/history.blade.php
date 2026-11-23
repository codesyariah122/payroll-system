<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white">Riwayat Payroll</h2>
                <p class="mt-2 text-sm text-slate-400">Telusuri payroll per periode dan temukan kembali slip gaji karyawan.</p>
            </div>
            <a href="{{ route('admin.payrolls.index', array_filter(['period' => $period])) }}" class="inline-flex shrink-0 items-center justify-center rounded-2xl border border-indigo-500/20 bg-indigo-500/10 px-5 py-3 text-sm font-semibold text-indigo-300 transition hover:bg-indigo-500/20 hover:text-white">Kelola Payroll</a>
        </div>
    </x-slot>

    @php($statuses = ['pending' => 'Belum dikirim', 'queued' => 'Dalam antrean', 'sending' => 'Sedang dikirim', 'sent' => 'Terkirim', 'failed' => 'Gagal dikirim', 'skipped' => 'Dilewati'])
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                <p>Data sesuai database saat halaman dimuat · {{ now()->format('d/m/Y H:i:s') }}</p>
                <a href="{{ request()->fullUrl() }}" class="rounded-xl border border-white/10 px-3 py-2 font-semibold text-indigo-300 transition hover:bg-white/5">Perbarui Data</a>
            </div>
            @if ($selected)
                <a href="{{ route('admin.payroll-history.index') }}" class="inline-flex text-sm font-semibold text-indigo-300 hover:text-white">← Semua periode</a>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Periode payroll</p>
                        <h3 class="mt-2 text-xl font-semibold text-white">{{ $period }}</h3>
                    </div>
                    <a href="{{ route('admin.payrolls.export', ['period' => $period]) }}" class="inline-flex shrink-0 items-center justify-center rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-3 text-sm font-semibold text-emerald-300 transition hover:bg-emerald-500/20 hover:text-white">Export Excel Periode</a>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach (['Karyawan' => number_format($selected->employee_count, 0, ',', '.'), 'Total gaji bersih' => 'Rp '.number_format($selected->net_total, 0, ',', '.'), 'Slip email terkirim' => $selected->sent_count.' / '.$selected->slip_count, 'Email gagal dikirim' => $selected->failed_count] as $label => $value)
                        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                            <p class="text-sm text-slate-400">{{ $label }}</p>
                            <p class="mt-3 break-words text-xl font-semibold text-white">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
                <section class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/50 shadow-xl shadow-slate-950/20">
                    <div class="border-b border-white/5 p-6">
                        <h3 class="text-lg font-semibold text-white">Slip Gaji Karyawan</h3>
                        <p class="mt-1 text-sm text-slate-400">Ringkasan di atas mencakup seluruh periode ini. Filter berikut berlaku untuk daftar slip.</p>
                        <form method="GET" action="{{ route('admin.payroll-history.index') }}" class="mt-5 flex flex-col gap-3 lg:flex-row lg:items-end">
                            <input type="hidden" name="period" value="{{ $period }}">
                            <div class="flex-1">
                                <label for="history-search" class="mb-2 block text-xs font-semibold uppercase tracking-widest text-slate-500">Cari karyawan</label>
                                <input id="history-search" name="search" type="search" value="{{ $search }}" placeholder="Nama atau NIP karyawan" class="w-full rounded-2xl border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-indigo-400 focus:ring-indigo-400">
                            </div>
                            <div>
                                <label for="history-status" class="mb-2 block text-xs font-semibold uppercase tracking-widest text-slate-500">Status email</label>
                                <select id="history-status" name="status" class="w-full rounded-2xl border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-indigo-400 focus:ring-indigo-400">
                                    <option value="">Semua status</option>
                                    @foreach ($statuses as $key => $label)
                                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">Terapkan</button>
                            @if ($search !== '' || $status !== '')
                                <a href="{{ route('admin.payroll-history.index', ['period' => $period]) }}" class="px-3 py-3 text-sm text-slate-300 hover:text-white">Reset</a>
                            @endif
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[800px] text-left text-sm">
                            <thead class="bg-white/[0.03] text-xs uppercase tracking-widest text-slate-500">
                                <tr><th class="px-6 py-4">Karyawan</th><th class="px-6 py-4">Gaji bersih</th><th class="px-6 py-4">Status email</th><th class="px-6 py-4 text-right">Slip gaji</th></tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse ($payrolls as $payroll)
                                    <tr class="text-slate-300 transition hover:bg-white/[0.02]">
                                        <td class="px-6 py-4">
                                            <p class="font-semibold text-white">{{ $payroll->employee?->name ?? 'Karyawan tidak tersedia' }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $payroll->employee?->nip }} · {{ $payroll->department_name ?: 'Departemen tidak tercatat' }}</p>
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-white">Rp {{ number_format($payroll->take_home_pay, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-lg border px-2.5 py-1 text-xs font-semibold {{ $payroll->email_status === 'sent' ? 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300' : ($payroll->email_status === 'failed' ? 'border-red-500/20 bg-red-500/10 text-red-300' : 'border-amber-500/20 bg-amber-500/10 text-amber-300') }}">{{ $statuses[$payroll->email_status] ?? 'Tidak diketahui' }}</span>
                                            @if ($payroll->email_sent_at)
                                                <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($payroll->email_sent_at)->format('d/m/Y H:i') }}</p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <a href="{{ route('admin.payrolls.preview', $payroll) }}" target="_blank" rel="noopener" class="inline-flex rounded-xl border border-indigo-500/20 bg-indigo-500/10 px-3 py-2 font-semibold text-indigo-300 hover:bg-indigo-500/20" aria-label="Lihat slip {{ $payroll->employee?->name }}">Lihat Slip</a>
                                            <a href="{{ route('admin.payrolls.download', $payroll) }}" class="ml-2 inline-flex rounded-xl border border-white/10 px-3 py-2 text-slate-200 hover:bg-white/5" aria-label="Unduh slip {{ $payroll->employee?->name }}">Unduh PDF</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Tidak ada slip yang sesuai dengan pencarian atau status email ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-6 text-sm text-slate-400">{{ number_format($payrolls->total(), 0, ',', '.') }} slip ditemukan. {{ $payrolls->links() }}</div>
                </section>
            @else
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div><h3 class="text-lg font-semibold text-white">Arsip per Periode</h3><p class="mt-1 text-sm text-slate-400">Pilih periode untuk melihat daftar slip dan rincian pengiriman email.</p></div>
                    <span class="text-sm text-slate-400">{{ $summaries->count() }} periode tersimpan</span>
                </div>
                <div class="grid gap-5 xl:grid-cols-2">
                    @forelse ($periods as $summary)
                        <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl shadow-slate-950/20">
                            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-300">Periode payroll</p>
                            <h3 class="mt-3 text-lg font-semibold text-white">{{ $summary->period }}</h3>
                            <dl class="mt-6 grid grid-cols-2 gap-4">
                                <div><dt class="text-sm text-slate-400">Karyawan</dt><dd class="mt-1 text-lg font-semibold text-white">{{ number_format($summary->employee_count, 0, ',', '.') }}</dd></div>
                                <div><dt class="text-sm text-slate-400">Total gaji bersih</dt><dd class="mt-1 break-words text-lg font-semibold text-white">Rp {{ number_format($summary->net_total, 0, ',', '.') }}</dd></div>
                            </dl>
                            <div class="mt-5 flex flex-wrap gap-2 text-xs">
                                <span class="rounded-lg bg-emerald-500/10 px-3 py-2 text-emerald-300">{{ $summary->sent_count }} / {{ $summary->slip_count }} email terkirim</span>
                                @if ($summary->processing_count > 0)<span class="rounded-lg bg-indigo-500/10 px-3 py-2 text-indigo-300">{{ $summary->processing_count }} dalam proses</span>@endif
                                @if ($summary->failed_count > 0)<span class="rounded-lg bg-red-500/10 px-3 py-2 text-red-300">{{ $summary->failed_count }} gagal dikirim</span>@endif
                            </div>
                            <a href="{{ route('admin.payroll-history.index', ['period' => $summary->period]) }}" class="mt-6 inline-flex w-full items-center justify-center rounded-2xl border border-indigo-500/20 bg-indigo-500/10 px-4 py-3 text-sm font-semibold text-indigo-300 transition hover:bg-indigo-500/20 hover:text-white">Lihat Riwayat Periode →</a>
                        </article>
                    @empty
                        <div class="rounded-3xl border border-white/10 bg-slate-900/50 px-6 py-14 text-center xl:col-span-2">
                            <h3 class="text-lg font-semibold text-white">Belum ada riwayat payroll</h3>
                            <p class="mt-2 text-sm text-slate-400">Payroll yang ditambahkan atau diimport akan muncul di sini sesuai periodenya.</p>
                            <a href="{{ route('admin.payrolls.index') }}" class="mt-5 inline-flex text-sm font-semibold text-indigo-300 hover:text-white">Buka Manajemen Payroll →</a>
                        </div>
                    @endforelse
                </div>
                {{ $periods->links() }}
            @endif
        </div>
    </div>
</x-app-layout>
