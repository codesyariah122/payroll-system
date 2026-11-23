<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white">
                    Manajemen Payroll
                </h2>

                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                    Kelola payroll karyawan, import data Excel, generate slip gaji PDF,
                    dan kirim email massal secara modern dan efisien.
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a href="{{ route('admin.payroll-history.index') }}" class="inline-flex items-center rounded-2xl border border-indigo-500/20 bg-indigo-500/10 px-5 py-3 text-sm font-semibold text-indigo-300 transition hover:bg-indigo-500/20 hover:text-white">Riwayat Payroll</a>

                <a href="{{ route('admin.payrolls.export') }}"
                    class="inline-flex items-center gap-2 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-3 text-sm font-semibold text-emerald-300 shadow-lg shadow-emerald-500/10 transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-500/20 hover:text-white">

                    Export Excel

                </a>

                <a href="{{ route('admin.payrolls.create') }}"
                    class="inline-flex items-center gap-2 rounded-2xl border border-violet-500/20 bg-violet-500/10 px-5 py-3 text-sm font-semibold text-violet-300 shadow-lg shadow-violet-500/10 transition-all duration-200 hover:-translate-y-0.5 hover:bg-violet-500/20 hover:text-white">

                    Tambah Payroll

                </a>

                {{-- <a href="{{ route('admin.payrolls.import') }}"
                    class="inline-flex items-center gap-2 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3 text-sm font-semibold text-cyan-300 shadow-lg shadow-cyan-500/10 transition-all duration-200 hover:-translate-y-0.5 hover:bg-cyan-500/20 hover:text-white">

                    Import Excel

                </a> --}}

            </div>

        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div
                class="max-w-full overflow-hidden rounded-3xl border border-white/10 bg-slate-900/80 shadow-2xl backdrop-blur-xl">

                <div class="p-6">

                    {{-- FILTER BAR --}}
                    <div class="mb-6 rounded-3xl border border-white/10 bg-slate-950/45 p-4 shadow-lg shadow-slate-950/20 sm:p-5">
                        <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">Payroll Explorer</p>
                                <h3 class="mt-1 text-lg font-semibold text-white">Data Payroll</h3>
                                <p class="mt-1 text-sm text-slate-400">Pilih periode, lalu cari karyawan atau status email tanpa perlu menekan tombol.</p>
                            </div>
                            <p class="text-xs text-slate-500">{{ $period ? 'Menampilkan periode aktif' : 'Menampilkan seluruh periode' }}</p>
                        </div>

                        <form id="payroll-filter-form" method="GET" action="{{ route('admin.payrolls.index') }}"
                            x-data="{ open: false, selected: @js($period), choose(value) { this.selected = value; this.open = false; const form = document.getElementById('payroll-filter-form'); form.querySelector('input[name=period]').value = value; form.submit(); } }"
                            class="flex flex-col gap-3 lg:flex-row lg:items-start">
                            <input type="hidden" name="period" :value="selected">

                            <div class="w-full lg:w-80" @click.outside="open = false">
                                <label for="payroll-period" class="mb-2 block text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Periode payroll</label>
                                <div class="relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-violet-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 01-1-1z" />
                                    </svg>
                                    <button id="payroll-period" type="button" @click="open = !open" :aria-expanded="open.toString()"
                                        class="flex w-full items-center gap-3 rounded-2xl border border-violet-400/35 bg-slate-950/70 py-3.5 pl-12 pr-4 text-left text-sm font-semibold text-white shadow-inner shadow-slate-950/40 transition hover:border-violet-300/70 focus:border-violet-300 focus:outline-none focus:ring-2 focus:ring-violet-400/40">
                                        <span class="min-w-0 flex-1 truncate" x-text="selected || 'Semua periode'">Semua periode</span>
                                        <span class="rounded-lg border border-violet-400/20 bg-violet-500/10 px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-violet-200" x-text="selected ? 'Aktif' : 'Semua'"></span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-violet-300 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                </div>

                                <div x-show="open" x-transition style="display: none" class="mt-2 overflow-hidden rounded-2xl border border-violet-400/25 bg-slate-950/95 p-2 shadow-xl shadow-slate-950/40">
                                    <p class="px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Pilih periode tampilan</p>
                                    <div class="max-h-56 space-y-1 overflow-y-auto pr-1">
                                        <button type="button" @click="choose('')" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition hover:bg-violet-500/10" :class="!selected ? 'bg-violet-500/15 text-white' : 'text-slate-300'">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-violet-400/20 bg-violet-500/10 text-violet-200">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 01-1-1z" /></svg>
                                            </span>
                                            <span class="flex-1 font-medium">Semua periode</span>
                                            <span x-show="!selected" class="text-violet-200">✓</span>
                                        </button>
                                        @foreach ($periods as $availablePeriod)
                                            <button type="button" @click="choose(@js($availablePeriod))" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition hover:bg-violet-500/10" :class="selected === @js($availablePeriod) ? 'bg-violet-500/15 text-white' : 'text-slate-300'">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-violet-400/20 bg-violet-500/10 text-violet-200">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 01-1-1z" /></svg>
                                                </span>
                                                <span class="min-w-0 flex-1 truncate font-medium">{{ $availablePeriod }}</span>
                                                <span x-show="selected === @js($availablePeriod)" class="text-violet-200">✓</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="w-full lg:w-96">
                                <label for="payroll-search" class="mb-2 block text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Cari data</label>
                                <div class="relative">
                                    <input id="payroll-search" type="search" name="search" value="{{ request('search') }}" placeholder="Nama, NIP, periode, atau status email" class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3.5 pl-12 text-sm text-white shadow-inner shadow-slate-950/40 placeholder:text-slate-500 transition focus:border-cyan-400/60 focus:outline-none focus:ring-2 focus:ring-cyan-400/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-cyan-300/70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </div>
                            </div>

                        </form>
                    </div>

                    @if ($missingEmployeeEmailCount > 0)
                        <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-amber-500/25 bg-amber-500/10 p-4 sm:flex-row sm:items-center sm:justify-between" role="alert">
                            <div class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                                </svg>
                                <div>
                                    <p class="font-semibold text-amber-200">{{ $missingEmployeeEmailCount }} data karyawan belum memiliki email.</p>
                                    <p class="mt-1 text-sm text-amber-100/75">Lengkapi email karyawan sebelum mengirim slip gaji agar payroll tidak tertunda atau gagal dikirim.</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 flex-wrap gap-2">
                                <a href="{{ route('admin.payrolls.index', array_filter(['period' => $period, 'missing_email' => 1])) }}" class="inline-flex items-center justify-center rounded-xl border border-amber-400/25 bg-amber-400/10 px-4 py-2.5 text-sm font-semibold text-amber-200 transition hover:bg-amber-400/20 hover:text-white">
                                    Lihat Payroll Terdampak
                                </a>
                                <a href="{{ route('admin.employees.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white">
                                    Lengkapi Email
                                </a>
                            </div>
                        </div>

                        <script>
                            window.addEventListener('load', () => {
                                window.AppAlerts?.warning(
                                    '{{ $missingEmployeeEmailCount }} data karyawan belum memiliki email. Lengkapi data tersebut sebelum mengirim slip gaji.',
                                    'Email karyawan belum lengkap'
                                );
                            }, { once: true });
                        </script>
                    @endif

                    {{-- FORM BULK EMAIL --}}
                    <form action="{{ route('admin.payrolls.bulk-email') }}" method="POST">

                        @csrf

                        {{-- WAJIB membawa periode yang sedang aktif --}}
                        <input type="hidden" name="period" value="{{ $period }}">

                        <div class="mb-6 flex flex-wrap items-center gap-3">

                            <button type="submit" id="send-selected" @disabled(empty($period))
                                class="inline-flex items-center gap-2 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm font-semibold text-emerald-300 transition hover:bg-emerald-500/20 hover:text-white disabled:cursor-not-allowed disabled:opacity-40">
                                Kirim Terpilih
                            </button>

                            <button type="submit" name="send_all" value="1" id="send-all"
                                @disabled(empty($period))
                                class="inline-flex items-center gap-2 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-500/20 hover:text-white disabled:cursor-not-allowed disabled:opacity-40">
                                Kirim Semua
                            </button>

                            <label class="inline-flex cursor-pointer items-center gap-3 rounded-2xl border px-4 py-3 text-sm transition {{ $missingEmailOnly ? 'border-amber-400/50 bg-amber-400/10 text-amber-100' : 'border-white/10 bg-slate-950/70 text-slate-300 hover:border-amber-400/30' }}">
                                <input id="missing-email-filter" form="payroll-filter-form" type="checkbox" name="missing_email" value="1"
                                    class="sr-only" @checked($missingEmailOnly)
                                    onchange="document.getElementById('payroll-filter-form').submit()">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border {{ $missingEmailOnly ? 'border-amber-300 bg-amber-400 text-slate-950' : 'border-slate-600 bg-slate-900' }}">
                                    @if ($missingEmailOnly)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 13 4 4L19 7" /></svg>
                                    @endif
                                </span>
                                <span class="font-semibold">Belum punya email</span>
                                @if ($missingEmployeeEmailCount > 0)
                                    <span class="rounded-full bg-amber-400/15 px-2 py-0.5 text-[10px] font-bold text-amber-200">{{ $missingEmployeeEmailCount }}</span>
                                @endif
                            </label>

                            @if (empty($period))
                                <p class="w-full text-xs text-amber-300">
                                    Pilih periode payroll terlebih dahulu sebelum mengirim email.
                                </p>
                            @endif

                        </div>

                        {{-- QUEUE ALERT --}}
                        <div id="queue-alert"
                            class="mb-6 hidden rounded-2xl border border-amber-500/20 bg-amber-500/10 p-4 text-amber-200">

                            <div class="flex items-center gap-3 min-w-0">

                                <svg class="h-5 w-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24">

                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4">
                                    </circle>

                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>

                                </svg>

                                <div>

                                    <p class="font-semibold">
                                        Payroll sedang diproses...
                                    </p>

                                    <p class="text-sm text-amber-300/80">
                                        Generating PDF & queue email sedang berjalan.
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- TABLE --}}
                        <div class="w-full overflow-x-auto">

                            <table class="min-w-[1100px]">

                                <thead class="border-b border-white/5 bg-white/[0.03]">

                                    <tr>

                                        <th
                                            class="w-[70px] px-4 py-4 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">

                                            <input type="checkbox" id="select-all"
                                                class="h-5 w-5 rounded-lg border-white/10 bg-slate-800 text-indigo-500 focus:ring-indigo-500" />

                                        </th>

                                        <th
                                            class="min-w-[280px] px-4 py-4 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">

                                            Karyawan

                                        </th>

                                        <th
                                            class="min-w-[180px] px-4 py-4 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">

                                            Periode

                                        </th>

                                        <th
                                            class="min-w-[180px] px-4 py-4 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">

                                            Total Gaji

                                        </th>

                                        <th
                                            class="min-w-[180px] px-4 py-4 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">

                                            Status Email

                                        </th>

                                        <th
                                            class="min-w-[320px] px-4 py-4 text-right text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">

                                            Actions

                                        </th>

                                    </tr>

                                </thead>

                                <tbody class="divide-y divide-white/5 bg-slate-950/30">

                                    @foreach ($payrolls as $payroll)
                                        <tr class="group transition duration-200 hover:bg-white/[0.03]">

                                            {{-- CHECKBOX --}}
                                            <td class="px-4 py-4">

                                                <input type="checkbox" name="payroll_ids[]"
                                                    value="{{ $payroll->id }}"
                                                    class="payroll-checkbox h-5 w-5 rounded-lg border-white/10 bg-slate-800 text-indigo-500 focus:ring-indigo-500" />

                                            </td>

                                            {{-- EMPLOYEE --}}
                                            <td class="min-w-[280px] px-4 py-4">

                                                <div class="flex items-center gap-3 min-w-0">

                                                    <div
                                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-500/10 text-indigo-300 ring-1 ring-indigo-500/20">

                                                        <span class="text-sm font-semibold">
                                                            {{ strtoupper(substr($payroll->employee->name, 0, 1)) }}
                                                        </span>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="truncate font-semibold text-white">
                                                            {{ $payroll->employee->name }}
                                                        </p>

                                                        <small class="block truncate text-xs text-slate-400">
                                                            {{ $payroll->employee->email ?? '-' }}
                                                        </small>

                                                    </div>

                                                </div>

                                            </td>

                                            {{-- PERIOD --}}
                                            <td class="px-4 py-4">

                                                <span
                                                    class="inline-flex whitespace-nowrap rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-xs font-semibold text-violet-300">

                                                    {{ $payroll->period }}

                                                </span>

                                            </td>

                                            {{-- SALARY --}}
                                            <td class="px-4 py-4">

                                                <p class="whitespace-nowrap font-semibold text-emerald-300">
                                                    Rp {{ number_format($payroll->total_salary, 0, ',', '.') }}
                                                </p>

                                            </td>

                                            {{-- STATUS --}}
                                            <td class="px-4 py-4">

                                                @if ($payroll->email_status === 'sent')
                                                    <span
                                                        class="inline-flex items-center whitespace-nowrap rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">

                                                        Terkirim

                                                    </span>
                                                @elseif ($payroll->email_status === 'queued')
                                                    <span
                                                        class="inline-flex items-center whitespace-nowrap rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">

                                                        Queue

                                                    </span>
                                                @elseif ($payroll->email_status === 'sending')
                                                    <span
                                                        class="inline-flex items-center whitespace-nowrap rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-300">

                                                        Mengirim

                                                    </span>
                                                @elseif ($payroll->email_status === 'failed')
                                                    <span
                                                        class="inline-flex items-center whitespace-nowrap rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-300">

                                                        Gagal

                                                    </span>
                                                @elseif ($payroll->email_status === 'skipped')
                                                    <span
                                                        class="inline-flex items-center whitespace-nowrap rounded-full border border-slate-500/20 bg-slate-500/10 px-3 py-1 text-xs font-semibold text-slate-300">

                                                        Skip Rp 0

                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center whitespace-nowrap rounded-full border border-slate-500/20 bg-slate-500/10 px-3 py-1 text-xs font-semibold text-slate-300">

                                                        Pending

                                                    </span>
                                                @endif

                                            </td>

                                            {{-- ACTIONS --}}
                                            <td class="px-4 py-4 whitespace-nowrap">

                                                <div class="flex flex-wrap items-center justify-end gap-2">

                                                    {{-- DETAIL --}}
                                                    <a href="{{ route('admin.payrolls.show', $payroll) }}"
                                                        class="inline-flex items-center gap-2 rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-semibold text-cyan-300 transition hover:bg-cyan-500/20 hover:text-white">

                                                        Detail

                                                    </a>

                                                    {{-- EDIT --}}
                                                    <a href="{{ route('admin.payrolls.edit', $payroll) }}"
                                                        class="inline-flex items-center gap-2 rounded-xl border border-indigo-500/20 bg-indigo-500/10 px-3 py-2 text-xs font-semibold text-indigo-300 transition hover:bg-indigo-500/20 hover:text-white">

                                                        Edit

                                                    </a>

                                                    {{-- PREVIEW PDF --}}
                                                    <a href="{{ route('admin.payrolls.preview', $payroll) }}"
                                                        target="_blank"
                                                        class="inline-flex items-center gap-2 rounded-xl border border-amber-500/20 bg-amber-500/10 px-3 py-2 text-xs font-semibold text-amber-300 transition hover:bg-amber-500/20 hover:text-white">

                                                        PDF

                                                    </a>

                                                    {{-- DOWNLOAD PDF --}}
                                                    <a href="{{ route('admin.payrolls.download', $payroll) }}"
                                                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-500/20 hover:text-white">

                                                        Download

                                                    </a>

                                                </div>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </form>

                    {{-- PAGINATION --}}
                    <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        <div class="text-sm text-slate-500">
                            Total Payroll :
                            <span class="font-semibold text-slate-300">
                                {{ $payrolls->total() }}
                            </span>
                        </div>

                        <div>
                            {{ $payrolls->links() }}
                        </div>

                    </div>

                    {{-- DANGER ZONE: dipisahkan dari filter dan aksi kirim agar tidak mudah terklik keliru. --}}
                    <div class="mt-8 border-t border-rose-500/15 pt-6">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-rose-300">Aksi berisiko</p>
                                <p class="mt-1 text-sm text-slate-400">Hapus satu periode beserta data payroll dan PDF-nya. Periode lain tetap aman.</p>
                            </div>

                            <form action="{{ route('admin.payrolls.destroy-all') }}" method="POST"
                                class="flex flex-col gap-3 sm:flex-row sm:items-center" data-confirm-danger-period>
                                @csrf
                                @method('DELETE')

                                <div class="relative w-full sm:w-80">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 01-1-1z" />
                                    </svg>
                                    <select name="period" required aria-label="Pilih periode payroll yang akan dihapus"
                                        class="w-full appearance-none rounded-2xl border border-rose-500/25 bg-rose-500/5 py-3 pl-11 pr-11 text-sm font-semibold text-rose-100 transition hover:border-rose-400/50 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-500/20">
                                        <option value="" disabled selected>Pilih periode yang akan dihapus</option>
                                        @foreach ($periods as $availablePeriod)
                                            <option value="{{ $availablePeriod }}">{{ $availablePeriod }}</option>
                                        @endforeach
                                    </select>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>

                                <button type="submit" @disabled($periods->isEmpty())
                                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm font-semibold text-rose-300 transition hover:bg-rose-500/20 hover:text-white disabled:cursor-not-allowed disabled:opacity-40">
                                    Hapus Periode
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <script>
        const payrollFilterForm = document.getElementById('payroll-filter-form');
        const payrollSearch = document.getElementById('payroll-search');
        let payrollSearchTimer;

        payrollSearch.addEventListener('input', function() {
            clearTimeout(payrollSearchTimer);

            payrollSearchTimer = setTimeout(() => {
                payrollFilterForm.submit();
            }, 450);
        });

        const selectAll =
            document.getElementById('select-all');

        const checkboxes =
            document.querySelectorAll('.payroll-checkbox');

        selectAll.addEventListener('change', function() {

            checkboxes.forEach((checkbox) => {

                checkbox.checked = this.checked;
            });
        });

        checkboxes.forEach((checkbox) => {

            checkbox.addEventListener('change', function() {

                const total =
                    checkboxes.length;

                const checked =
                    document.querySelectorAll('.payroll-checkbox:checked').length;

                selectAll.checked =
                    total === checked;
            });
        });
    </script>

    <script>
        let wasProcessing = false;

        async function checkQueueStatus() {

            try {

                const response = await fetch(
                    '{{ route('admin.payrolls.queue-status') }}'
                );

                const data = await response.json();

                const alertBox =
                    document.getElementById('queue-alert');

                if (data.processing) {

                    wasProcessing = true;

                    alertBox.classList.remove('hidden');

                } else {

                    alertBox.classList.add('hidden');

                    // queue selesai → reload
                    if (wasProcessing) {

                        location.reload();
                    }
                }

            } catch (error) {

                console.error(error);
            }
        }

        checkQueueStatus();

        setInterval(checkQueueStatus, 3000);
    </script>
</x-app-layout>
