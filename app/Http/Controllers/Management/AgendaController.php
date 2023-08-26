<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Transaction;


class AgendaController extends Controller
{
    // private $stathomePage;
    private $type;

    public function stat () {
        return [
            'USD' => Transaction::where([['type', $this->type], ['currancy', 'USD']])->sum('total'),
            'GBP' => Transaction::where([['type', $this->type], ['currancy', 'GBP']])->sum('total'),
            'AUD' => Transaction::where([['type', $this->type], ['currancy', 'AUD']])->sum('total'),
            'AED' => Transaction::where([['type', $this->type], ['currancy', 'AED']])->sum('total'),
            'EUR' => Transaction::where([['type', $this->type], ['currancy', 'EUR']])->sum('total'),
            'KWD' => Transaction::where([['type', $this->type], ['currancy', 'KWD']])->sum('total'),
            'QAR' => Transaction::where([['type', $this->type], ['currancy', 'QAR']])->sum('total'),
            'EGP' => Transaction::where([['type', $this->type], ['currancy', 'EGP']])->sum('total'),
            'CAD' => Transaction::where([['type', $this->type], ['currancy', 'CAD']])->sum('total'),
        ];
    }
    public function show_income()
    {
        $data = Transaction::where('type', '1')->paginate(100);
        $this->type = '1';
        $stat = $this->stat();

        return view('management.views.accountant.index', compact('data', 'stat'));
    }
    public function show_foreign()
    {
        $data = Transaction::where('type', '2')->paginate(100);
         $this->type = '2';
        $stat = $this->stat();

        return view('management.views.accountant.foreign', compact('data', 'stat'));
    }
}
