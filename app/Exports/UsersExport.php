<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;

class UsersExport implements FromCollection, WithEvents, WithHeadings
{
    public function collection()
    {
        return User::where('role', 'admin')->get()->map(function ($item) {

            return [
                $item->name ?? '-',
                $item->email ?? '-',
                $item->plain_password ?? '-',
                $item->created_at
                    ? $item->created_at->format('d M Y')
                    : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            ['DATA USER ADMIN'],
            [],
            ['Nama', 'Email', 'Password', 'Tanggal Dibuat'],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function ($event) {

                $sheet = $event->sheet->getDelegate();
                $sheet->mergeCells('A1:D1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
                $sheet->getStyle('A3:D3')->getFont()->setBold(true);
                foreach (range('A', 'D') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
}
