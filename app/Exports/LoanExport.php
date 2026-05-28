<?php

namespace App\Exports;

use App\Models\LoanDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LoanExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $rowNumber = 0;

    public function collection()
    {
        return LoanDetail::with(['loan.user', 'item'])->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Peminjam',
            'Kode Peminjaman',
            'Tanggal Peminjaman',
            'Tanggal Pengembalian',
            'Status',
            'Nama Barang',
            'Kondisi Pinjam',
            'Kondisi Kembali',
        ];
    }

    public function map($loanDetail): array
    {
        $this->rowNumber++;

        $loan = $loanDetail->loan;
        $user = $loan->user;
        $item = $loanDetail->item;

        return [
            $this->rowNumber,
            $user->name,
            $loan->loan_code,
            $loan->loan_date,
            $loan->return_date,
            $loan->status,
            $item->item_name,
            $loanDetail->loan_condition,
            $loanDetail->return_condition,
        ];
    }
}
