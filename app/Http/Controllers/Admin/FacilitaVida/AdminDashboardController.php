<?php

namespace App\Http\Controllers\Admin\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Services\AdminMonitoringService;
use App\Services\AdminStatisticsService;
use App\Services\SystemConfigService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private AdminStatisticsService $statisticsService,
        private SystemConfigService $configService,
        private AdminMonitoringService $monitoringService
    ) {
    }

    public function index(): View
    {
        return view('admin.facilita-vida.dashboard', [
            'indicators' => $this->statisticsService->nationalIndicators(),
            'topHospitals' => $this->statisticsService->topHospitals(),
            'topDonors' => $this->statisticsService->topDonors(),
            'provinceSummary' => $this->statisticsService->provinceSummary(),
            'settings' => $this->configService->settings(),
        ]);
    }

    public function exportProvinceCsv(Request $request)
    {
        $rows = $this->statisticsService->provinceSummary();
        $this->monitoringService->log($request->user(), 'relatorios', 'exportar_csv', 'provincial_stats', null, 'Exportacao CSV de relatorio provincial.');

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['provincia', 'doadores_ativos', 'emergencias_ativas', 'estoque_medio', 'taxa_resposta_emergencia', 'tempo_medio_confirmacao_min']);
            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['provincia'],
                    $row['doadores'],
                    $row['emergencias_ativas'],
                    $row['estoque_medio'],
                    $row['taxa_resposta'],
                    $row['tempo_medio_confirmacao_min'],
                ]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, 'relatorio-provincial-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function exportProvincePdf(Request $request)
    {
        $rows = $this->statisticsService->provinceSummary();
        $this->monitoringService->log($request->user(), 'relatorios', 'exportar_pdf', 'provincial_stats', null, 'Exportacao PDF de relatorio provincial.');

        $lines = [
            'Relatorio Provincial - Facilita Vida',
            'Gerado em: '.now()->format('d/m/Y H:i'),
            '',
            'Provincia | Doadores | Emergencias | Estoque Medio | Taxa Resposta (%) | Tempo Medio Confirmacao (min)',
        ];
        foreach ($rows as $row) {
            $lines[] = $row['provincia'].' | '.$row['doadores'].' | '.$row['emergencias_ativas'].' | '.$row['estoque_medio'].' | '.$row['taxa_resposta'].' | '.$row['tempo_medio_confirmacao_min'];
        }

        $pdf = $this->buildSimplePdf($lines);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-provincial-'.now()->format('Ymd-His').'.pdf"',
        ]);
    }

    private function buildSimplePdf(array $lines): string
    {
        $escape = static function (string $text): string {
            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        };

        $content = "BT\n/F1 10 Tf\n50 810 Td\n";
        foreach ($lines as $index => $line) {
            $safe = $escape((string) $line);
            if ($index > 0) {
                $content .= "0 -14 Td\n";
            }
            $content .= "({$safe}) Tj\n";
        }
        $content .= "ET\n";

        $objects = [];
        $objects[] = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n";
        $objects[] = "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n";
        $objects[] = "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n";
        $objects[] = "4 0 obj << /Length ".strlen($content)." >> stream\n".$content."endstream endobj\n";
        $objects[] = "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 6\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer << /Size 6 /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xrefOffset."\n%%EOF";

        return $pdf;
    }
}
