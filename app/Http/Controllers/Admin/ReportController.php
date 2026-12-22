<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportDataService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, ReportDataService $reports): View
    {
        return view('admin.reports.index', $reports->build(
            $this->year($request),
            $request->filled('quarter') ? $request->integer('quarter') : null,
            $request->filled('warehouse_id') ? $request->integer('warehouse_id') : null,
        ));
    }

    public function export(Request $request, ReportDataService $reports): StreamedResponse
    {
        $data = $reports->build(
            $this->year($request),
            $request->filled('quarter') ? $request->integer('quarter') : null,
            $request->filled('warehouse_id') ? $request->integer('warehouse_id') : null,
        );
        $filename = 'bao-cao-viettel-sim-'.$data['year'].($data['quarter'] ? '-quy-'.$data['quarter'] : '-ca-nam').'.csv';

        return response()->streamDownload(function () use ($data): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['BÁO CÁO KINH DOANH VIETTEL SIM STORE']);
            fputcsv($output, ['Kỳ báo cáo', $data['quarter'] ? 'Quý '.$data['quarter'].'/'.$data['year'] : 'Năm '.$data['year']]);
            fputcsv($output, ['Tổng doanh thu', $data['metrics']['revenue']]);
            fputcsv($output, ['Lợi nhuận ước tính', $data['metrics']['profit']]);
            fputcsv($output, ['Số đơn hàng', $data['metrics']['orders']]);
            fputcsv($output, ['Số SIM đã bán', $data['metrics']['sims']]);
            fputcsv($output, []);
            fputcsv($output, ['Tháng', 'Doanh thu', 'Số đơn']);
            foreach ($data['monthly'] as $row) {
                fputcsv($output, [$row['label'], $row['revenue'], $row['orders']]);
            }
            fputcsv($output, []);
            fputcsv($output, ['Loại SIM', 'Số lượng', 'Doanh thu']);
            foreach ($data['byCategory'] as $row) {
                fputcsv($output, [$row['label'], $row['quantity'], $row['revenue']]);
            }
            fputcsv($output, []);
            fputcsv($output, ['Kho', 'Số lượng', 'Doanh thu']);
            foreach ($data['byWarehouse'] as $row) {
                fputcsv($output, [$row['label'], $row['quantity'], $row['revenue']]);
            }
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function year(Request $request): int
    {
        $year = $request->integer('year', now()->year);

        return min(max($year, 2020), now()->year);
    }
}
