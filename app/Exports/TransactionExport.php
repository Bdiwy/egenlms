<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransactionExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $data = Transaction::select('created_at','head','description','basic','additional','taxes','total','currancy','getway','transaction_id','type','invoice_id')->get();
        $new = [];
        $count = 1;
        foreach ($data as $item ) {
            array_push($new,[
                'id' => $count++,
                'created_at' => Carbon::parse($item->created_at)->format('D, d-m-Y  g:i A'),
                'head' => $item->head,
                'description' => $item->description,
                'basic' => $item->basic,
                'additional' => ($item->additional=='0')?'0': $item->additional,
                'taxes' => ($item->taxes=='0')?'0': $item->taxes,
                'total' => $item->total,
                'currancy' => $item->currancy,
                'getway' => $item->getway,
                'transaction_id' => $item->transaction_id,
                'type' => ($item->type == '1')?'Income':'Outcome',
                'invoice_id' => !is_null($item->invoice_id) ? invoice_serial($item->invoice_id) : 'Manual',
            ]);
        }

        return collect($new);
    }
    public function headingRow(): int
    {
        return 12;
    }
    public function headings(): array
    {
        return [
            '#',
            'date',
            'Head',
            'description',
            'basic',
            'additional',
            'taxes',
            'total',
            'currancy',
            'getway',
            'transaction_id',
            'type',
            'invoice_id',
            // Add more headings as needed
        ];
    }
}
