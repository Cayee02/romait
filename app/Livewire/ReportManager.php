<?php

namespace App\Livewire;

use App\Models\AssetCategory;
use App\Models\Collaborator;
use App\Models\Sector;
use App\Services\ReportService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportManager extends Component
{
    use WithPagination;

    #[Url]
    public string $reportType = 'assets';

    #[Url]
    public string $categoryFilter = '';

    #[Url]
    public string $statusFilter = '';

    #[Url]
    public string $sectorFilter = '';

    #[Url]
    public string $collaboratorFilter = '';

    #[Url]
    public string $search = '';

    #[Url]
    public string $dateFrom = '';

    #[Url]
    public string $dateTo = '';

    public function updatedReportType(): void
    {
        $this->reset(['categoryFilter', 'statusFilter', 'sectorFilter', 'collaboratorFilter', 'search', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSectorFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCollaboratorFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    /** @return array<string, mixed> */
    private function filters(): array
    {
        return [
            'categoryId' => $this->categoryFilter !== '' ? (int) $this->categoryFilter : null,
            'status' => $this->statusFilter !== '' ? $this->statusFilter : null,
            'sectorId' => $this->sectorFilter !== '' ? (int) $this->sectorFilter : null,
            'collaboratorId' => $this->collaboratorFilter !== '' ? (int) $this->collaboratorFilter : null,
            'search' => $this->search !== '' ? $this->search : null,
            'dateFrom' => $this->dateFrom !== '' ? $this->dateFrom : null,
            'dateTo' => $this->dateTo !== '' ? $this->dateTo : null,
        ];
    }

    private function query(ReportService $service)
    {
        return match ($this->reportType) {
            'assignments' => $service->assignments($this->filters()),
            'pending_returns' => $service->pendingReturns($this->filters()),
            default => $service->assets($this->filters()),
        };
    }

    public function exportCsv()
    {
        $rows = $this->query(new ReportService)->get();
        $reportType = $this->reportType;

        $filename = 'informe-'.$reportType.'-'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($rows, $reportType): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $this->headersFor($reportType));

            foreach ($rows as $row) {
                fputcsv($handle, $this->rowToArray($row, $reportType));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportXlsx()
    {
        $rows = $this->query(new ReportService)->get();
        $reportType = $this->reportType;

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($this->headersFor($reportType), null, 'A1');

        $rowNumber = 2;

        foreach ($rows as $row) {
            $sheet->fromArray($this->rowToArray($row, $reportType), null, 'A'.$rowNumber);
            $rowNumber++;
        }

        $filename = 'informe-'.$reportType.'-'.now()->format('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    /** @return array<int, string> */
    private function headersFor(string $reportType): array
    {
        return match ($reportType) {
            'assignments' => ['Colaborador', 'Sector', 'Fecha de entrega', 'Estado', 'Activos', 'Entregado por'],
            'pending_returns' => ['Colaborador', 'Sector', 'Estado del colaborador', 'Activos sin devolver'],
            default => ['Código interno', 'Categoría', 'Marca', 'Modelo', 'Serie', 'Estado', 'Responsable actual', 'Sector', 'Fecha de alta'],
        };
    }

    /** @return array<int, mixed> */
    private function rowToArray($row, string $reportType): array
    {
        if ($reportType === 'assignments') {
            return [
                $row->collaborator->full_name,
                $row->sectorSnapshot?->name ?? 'Sin sector',
                $row->assigned_at->format('d/m/Y H:i'),
                $row->isOpen() ? 'Abierta' : 'Cerrada',
                $row->items->count(),
                $row->deliveredBy->name,
            ];
        }

        if ($reportType === 'pending_returns') {
            return [
                $row->full_name,
                $row->sector?->name ?? 'Sin sector',
                $row->isActive() ? 'Activo' : 'Inactivo',
                $row->pending_items_count,
            ];
        }

        $currentItem = $row->currentAssignmentItem;

        return [
            $row->internal_code,
            $row->category->name,
            $row->brand,
            $row->model,
            $row->serial_number,
            $row->statusLabel(),
            $currentItem?->assignment->collaborator->full_name,
            $currentItem?->assignment->sectorSnapshot?->name,
            $row->created_at->format('d/m/Y'),
        ];
    }

    public function render()
    {
        $results = $this->query(new ReportService)->paginate(15);

        return view('livewire.report-manager', [
            'results' => $results,
            'categoryOptions' => AssetCategory::orderBy('name')->get(),
            'sectorOptions' => Sector::orderBy('name')->get(),
            'collaboratorOptions' => Collaborator::orderBy('full_name')->get(),
        ]);
    }
}
