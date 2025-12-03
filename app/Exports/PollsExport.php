<?php

namespace App\Exports;

use App\Models\Poll;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PollsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Poll::with(['category', 'creator', 'votes'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul Polling',
            'Deskripsi',
            'Kategori',
            'Pembuat',
            'Total Vote',
            'Status',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Dibuat Pada'
        ];
    }

    public function map($poll): array
    {
        return [
            $poll->id,
            $poll->title,
            $poll->description ?? '-',
            $poll->category->name ?? '-',
            $poll->creator->name ?? '-',
            $poll->votes->count(),
            $this->getStatusText($poll->status),
            $poll->start_date->format('d/m/Y'),
            $poll->end_date->format('d/m/Y'),
            $poll->created_at->format('d/m/Y H:i')
        ];
    }

    private function getStatusText($status)
    {
        return match($status) {
            'active' => 'Aktif',
            'inactive' => 'Nonaktif',
            'draft' => 'Draft',
            default => $status
        };
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:J1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFE6E6FA']
                ]
            ],
        ];
    }
}