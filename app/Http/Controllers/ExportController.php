<?php

namespace App\Http\Controllers;

use App\Models\AdEntry;
use App\Models\Payment;
use App\Services\ReportBuilder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function entries(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $entries = AdEntry::query()
            ->with('brand')
            ->when($filters['brand'] ?? null, fn ($query, $brand) => $query->where('brand_id', $brand))
            ->between($filters['from'] ?? null, $filters['to'] ?? null)
            ->search($filters['q'] ?? null)
            ->orderBy('period_from')
            ->orderBy('id')
            ->get();

        return $this->csv(
            'ad-entries-'.now()->format('Y-m-d').'.csv',
            [
                __('الصفحة'), __('الإعلان'), __('الرابط'), __('القيمة'), __('القيمة النهائية'),
                __('الحالة'), __('من'), __('إلى'), __('ملاحظات'),
            ],
            $entries->map(fn (AdEntry $entry) => [
                $entry->brand?->name,
                $entry->title,
                $entry->url,
                number_format((float) $entry->budget, 2, '.', ''),
                number_format((float) $entry->spent, 2, '.', ''),
                $entry->status_label,
                $entry->period_from?->format('d/m/Y'),
                $entry->period_to?->format('d/m/Y'),
                $entry->note,
            ]),
        );
    }

    public function payments(): StreamedResponse
    {
        $payments = Payment::query()->with(['brand', 'treasury'])->latest('paid_at')->get();

        return $this->csv(
            'payments-'.now()->format('Y-m-d').'.csv',
            [
                __('الصفحة'), __('الخزينة'), __('نوع الدفعة'), __('المبلغ'), __('العملة'),
                __('بالدولار'), __('تاريخ الدفع'), __('ملاحظات'),
            ],
            $payments->map(fn (Payment $payment) => [
                $payment->brand?->name ?? __('الحساب العام'),
                $payment->treasury?->name ?? __('غير محدد'),
                $payment->label,
                number_format((float) $payment->amount, 2, '.', ''),
                $payment->currency,
                number_format($payment->usdAmount(), 2, '.', ''),
                $payment->paid_at?->format('d/m/Y'),
                $payment->note,
            ]),
        );
    }

    /**
     * The page report (monthly matrix + detail) as an Excel-readable sheet, without rate/LYD columns.
     */
    public function report(Request $request, ReportBuilder $builder): Response
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $data = $builder->build($filters);
        $name = $data['brand'] ? 'report-'.$data['brand']->id : 'report-all';

        return response()
            ->view('exports.report-xls', $data)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$name.'-'.now()->format('Y-m-d').'.xls"');
    }

    /**
     * @param  array<int, string>  $headers
     * @param  iterable<int, array<int, mixed>>  $rows
     */
    private function csv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
