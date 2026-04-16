<?php

namespace App\Exports;

use App\Models\Lending;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LendingExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        $data = [];
        $no = 1;

        $lendings = Lending::with(['details.item', 'details.user'])->get();

        foreach ($lendings as $l) {
            foreach ($l->details as $d) {
                $data[] = [
                    $no++,
                    $l->borrower_name ?? '-',
                    $d->item->name ?? '-',
                    $d->total ?? 0,
                    $l->keterangan ?? '-',

                    // TANGGAL PINJAM
                    $l->created_at
                        ? $l->created_at->timezone('Asia/Jakarta')->format('d M Y H:i')
                        : '-',

                    // EDIT BY (STAFF)
                    $d->user->name ?? 'Staff',

                    // RETURN DATE + JAM
                    $d->returned_at
                        ? $d->returned_at->timezone('Asia/Jakarta')->format('d M Y H:i')
                        : 'Belum',
                ];
            }
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            ['DATA LENDING'],
            [],
            [
                'No',
                'Nama',
                'Item',
                'Qty',
                'Keterangan',
                'Tanggal',
                'Edit By',
                'Return Date',
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function ($event) {

                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:H1');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

                $sheet->getStyle('A3:H3')->getFont()->setBold(true);

                foreach (range('A', 'H') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
}
