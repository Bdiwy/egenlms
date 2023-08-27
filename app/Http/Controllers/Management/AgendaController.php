<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Head;
use App\Models\Currency;
use App\Models\Transaction;
use App\Models\Payment_mode;
use Illuminate\Http\Request;
use App\Exports\TransactionExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class AgendaController extends Controller
{
    // private $stathomePage;
    private $type;
    public function stat()
    {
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

    public function stat_with_condition($request, $date1, $date2)
    {
        return [
            'USD' => Transaction::where([['type', $this->type], ['currancy', 'USD']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),

            'GBP' => Transaction::where([['type', $this->type], ['currancy', 'GBP']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),
            'EUR' => Transaction::where([['type', $this->type], ['currancy', 'EUR']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),

            'AUD' => Transaction::where([['type', $this->type], ['currancy', 'AUD']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),

            'AED' => Transaction::where([['type', $this->type], ['currancy', 'AED']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),

            'KWD' => Transaction::where([['type', $this->type], ['currancy', 'KWD']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),

            'QAR' => Transaction::where([['type', $this->type], ['currancy', 'QAR']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),
            'EGP' => Transaction::where([['type', $this->type], ['currancy', 'EGP']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),
            'CAD' => Transaction::where([['type', $this->type], ['currancy', 'CAD']])
                ->when($request->has('date'), function ($query) use ($date1, $date2) {
                    return $query->where('created_at', '>=', $date1)
                        ->where('created_at', '<=', $date2);
                })->sum('total'),
        ];
    }
    public function show_income(Request $request)
    {
        $this->type = '1';
        $currency = Currency::orderBy('id')->get();
        $head = Head::orderBy('id')->get();
        $getway = Payment_mode::orderBy('id')->get();
        $today = "'" . Carbon::parse(now(), system_tz())->format('Y-m-d') . "'";

        if (!empty($request->input('date'))) {
            if (str_contains($request->input('date'), 'to')) {
                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $stat = $this->stat_with_condition($request, $date1, $date2);
                $data = Transaction::where([['type', $this->type] , ['created_at', '>=', $date1], ['created_at', '<=', $date2]])
                    ->paginate(100);
                $today = "['$date1' , '$date2']";
                return view('management.views.accountant.index', compact('today', 'data', 'stat', 'head', 'currency', 'getway'));
            } else {
                $stat = $this->stat();
                $data = Transaction::where('type', $this->type)->paginate(100);

                session()->flash('danger', 'Date must be range');
                return view('management.views.accountant.index', compact('today','data', 'stat', 'head', 'currency', 'getway'));
            }
        }
        $stat = $this->stat();
        $data = Transaction::where('type', $this->type)->paginate(100);
        return view('management.views.accountant.index', compact('today', 'data', 'stat', 'head', 'currency', 'getway'));
    }
    public function show_foreign(Request $request)
    {
        $this->type = '2';
        $currency = Currency::orderBy('id')->get();
        $head = Head::orderBy('id')->get();
        $getway = Payment_mode::orderBy('id')->get();
        $today = "'" . Carbon::parse(now(), system_tz())->format('Y-m-d') . "'";

        if (!empty($request->input('date'))) {
            if (str_contains($request->input('date'), 'to')) {
                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $stat = $this->stat_with_condition($request, $date1, $date2);
                $data = Transaction::where([['type', $this->type], ['created_at', '>=', $date1], ['created_at', '<=', $date2]])
                    ->paginate(100);
                $today = "['$date1' , '$date2']";
                return view('management.views.accountant.index', compact('today', 'data', 'stat', 'head', 'currency', 'getway'));
            } else {
                $stat = $this->stat();
                $data = Transaction::where('type', $this->type)->paginate(100);

                session()->flash('danger', 'Date must be range');
                return view('management.views.accountant.index', compact('today', 'data', 'stat', 'head', 'currency', 'getway'));
            }
        }
        $stat = $this->stat();
        $data = Transaction::where('type', $this->type)->paginate(100);

        return view('management.views.accountant.foreign', compact('today', 'data', 'stat', 'head', 'currency', 'getway'));
    }

    public function export_transaction()
    {
        return Excel::download(new TransactionExport(), 'transaction.xlsx');
    }


    public function store_head(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $bank = Head::create($request->all());
        session()->flash('success', 'Store Head Successfully');
        return redirect()->back();
    }

    public function store_transaction(Request $request)
    {
        $request->validate([
            'type'  => 'required|string',
            'description'   => 'required|string',
            'basic' => 'required|numeric',
            'additional'    => 'required|numeric',
            'taxes' => 'required|numeric',
            'total' => 'required|numeric',
            'currancy'  => 'required|string',
            'getway'    => 'required|string',
            'transaction_id'    => 'required|string',

        ]);

        $bank = Transaction::create($request->all());
        session()->flash('success', 'Store Head Successfully');
        return redirect()->back();
    }

    public function edit_transaction($id)
    {
        $data = Transaction::find($id);
        $currency = Currency::orderBy('id')->get();
        $head = Head::orderBy('id')->get();
        $getway = Payment_mode::orderBy('id')->get();
        return view('management.views.accountant.edit', compact('data', 'head', 'currency', 'getway'));
    }
    public function update_transaction(Request $request, $id)
    {
        $request->validate([
            'type'  => 'required|string',
            'description'   => 'required|string',
            'basic' => 'required|numeric',
            'additional'    => 'required|numeric',
            'taxes' => 'required|numeric',
            'total' => 'required|numeric',
            'currancy'  => 'required|string',
            'getway'    => 'required|string',
            'transaction_id'    => 'required|string',

        ]);

        $bank = Transaction::find($id)->update($request->all());
        if ($bank) {
            session()->flash('success', 'Edit Successfully');
            return redirect()->back();
        } else {
            session()->flash('danger', 'Error try again later');
            return redirect()->back();
        }
    }
    public function delete_transaction($id)
    {
        $bank = Transaction::find($id)->delete();
        if ($bank) {
            session()->flash('success', 'Delete Successfully');
            return redirect()->back();
        } else {
            session()->flash('danger', 'Error try again later');
            return redirect()->back();
        }
    }
}
