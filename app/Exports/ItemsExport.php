<?php

namespace App\Exports;

use App\Models\Item;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;

class ItemsExport implements FromCollection, WithEvents, WithHeadings
{
    private $exportTime;

    public function __construct()
    {
        // ✅ waktu diambil sekali saat export dijalankan
        $this->exportTime = Carbon::now()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i');
    }

    public function collection()
    {
        $items = Item::with('category')->get();

        $no = 1;

        return $items->map(function ($item) use (&$no) {

            return [
                $no++,
                $item->name ?? '-',
                optional($item->category)->name ?? '-',
                $item->stock ?? '-',

                ($item->repair == 0 || $item->repair === null)
                    ? '-'
                    : $item->repair,

                $item->updated_at
                    ? $item->updated_at->format('d-m-Y')
                    : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            ['DATA ITEM INVENTARIS'],
            ['Waktu Export: ' . $this->exportTime], // ✅ FIX JAM EXPORT
            [],
            ['No', 'Nama Item', 'Kategori', 'Total', 'Repair Total', 'Last Update'],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function ($event) {

                $sheet = $event->sheet->getDelegate();

                // merge title
                $sheet->mergeCells('A1:F1');
                $sheet->mergeCells('A2:F2');

                // title style
                $sheet->getStyle('A1')
                    ->getFont()
                    ->setBold(true)
                    ->setSize(14);

                $sheet->getStyle('A1')
                    ->getAlignment()
                    ->setHorizontal('center');

                // export time style
                $sheet->getStyle('A2')
                    ->getFont()
                    ->setItalic(true);

                $sheet->getStyle('A2')
                    ->getAlignment()
                    ->setHorizontal('center');

                // header bold
                $sheet->getStyle('A4:F4')
                    ->getFont()
                    ->setBold(true);

                // auto size column
                foreach (range('A', 'F') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
}
