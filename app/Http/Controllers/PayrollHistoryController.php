<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Support\PayrollPeriod;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class PayrollHistoryController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'period' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['pending', 'queued', 'sending', 'sent', 'failed', 'skipped'])],
        ]);
        $period = $filters['period'] ?? '';
        $search = $filters['search'] ?? '';
        $status = $filters['status'] ?? '';
        $base = Payroll::where('company_id', $request->user()->company_id);
        $summaries = (clone $base)->select('period')
            ->selectRaw('COUNT(*) as slip_count, COUNT(DISTINCT employee_id) as employee_count')
            ->selectRaw('SUM(take_home_pay) as net_total')
            ->selectRaw("SUM(CASE WHEN email_status = 'sent' THEN 1 ELSE 0 END) as sent_count")
            ->selectRaw("SUM(CASE WHEN email_status IN ('queued', 'sending') THEN 1 ELSE 0 END) as processing_count")
            ->selectRaw("SUM(CASE WHEN email_status = 'failed' THEN 1 ELSE 0 END) as failed_count")
            ->selectRaw('MAX(created_at) as last_imported_at')
            ->groupBy('period')->get()
            ->sortByDesc(fn ($row) => PayrollPeriod::sortKey($row->period, $row->last_imported_at))
            ->values();

        $selected = $period !== '' ? $summaries->firstWhere('period', $period) : null;
        if ($period !== '' && ! $selected) {
            return redirect()->route('admin.payroll-history.index')
                ->with('error', 'Periode payroll tidak tersedia. Data mungkin sudah diubah atau dihapus.');
        }

        $payrolls = $selected ? (clone $base)->with('employee')
            ->where('period', $period)
            ->when($search !== '', fn ($query) => $query->whereHas('employee', fn ($employee) => $employee
                ->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('nip', 'like', "%{$search}%"))))
            ->when($status !== '', fn ($query) => $query->where('email_status', $status))
            ->orderBy('employee_id')->orderBy('id')->paginate(15)->withQueryString() : null;

        $page = LengthAwarePaginator::resolveCurrentPage();
        $periods = new LengthAwarePaginator($summaries->forPage($page, 12)->values(), $summaries->count(), 12, $page, [
            'path' => $request->url(), 'query' => $request->query(),
        ]);

        return response()->view('admin.payrolls.history', compact('summaries', 'periods', 'selected', 'period', 'search', 'status', 'payrolls'))
            ->header('Cache-Control', 'private, no-store, max-age=0');
    }
}
