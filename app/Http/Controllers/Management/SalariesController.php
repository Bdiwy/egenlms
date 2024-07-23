<?php

namespace App\Http\Controllers\Management;

// use DateTime;
use App\Models\Group;
use App\Models\Transaction;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\BounsFine;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\CarbonTimeZone;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\TeacherSalary;
use App\Models\passwordsUpdate;
use App\Models\TeacherSalaryClass;
use Illuminate\Support\Facades\DB;
use Exception;

// use Illuminate\Support\Facades\Date;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;


class SalariesController extends Controller
{
    private $resources = 'salaries';

    private $resource = [
        'route' => 'management.salaries',
        'view' => "salaries",
        'icon' => "user-secret",
        'title' => "Teachers Salaries",
        'action' => "",
        'header' => "salaries"
    ];

    public function index()
    {

        $teacher_salaries = TeacherSalary::orderBy('id')->paginate(150);
        $data = $teacher_salaries;
        $resource = $this->resource;
        $titleOfTable = $this->resource['title'];
        $teachers = Teacher::where('status', 'Active')->get();
        $months = TeacherSalary::distinct()
            ->pluck('month');
        return view('management.views.' . $this->resource['view'] . '.index', compact('months', 'teachers', 'data', 'titleOfTable', 'resource'));

        // return view('management.views.salaries.index');
    }

    public function onescope($id)
    {
        $teacher_salaries = TeacherSalary::where('month', $id)->get();
        $data = $teacher_salaries;
        $resource = $this->resource;
        $titleOfTable = $this->resource['title'];
        $teachers = Teacher::where('status', 'Active')->get();
        $months = TeacherSalary::distinct()
            ->pluck('month');
        return view('management.views.' . $this->resource['view'] . '.index', compact('id', 'months', 'teachers', 'data', 'titleOfTable', 'resource'));
    }


    public function edit($id)
    {

        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = TeacherSalary::findOrFail($id);
        // $countries = DB::table('countries')->select('id','name')->get();
        // $currency = Currency::orderBy('id')->get();
        $date = TeacherSalary::count();
        return view('management.views.' . $this->resource['view'] . '.edit', compact('item', 'resource', 'date',));
    }


    public function update(Request $request, $id)
    {
        $rules = [
            'fine' => 'required',
            'fixed' => 'required',
            'gift' => 'required',
            'status' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return back();
        }
        $item = TeacherSalary::findOrFail($id);
        $inputs = $request->all();
        $inputs['total_amount'] = $item->total_amount - $item->gift + $request->gift + $item->fine - $request->fine;
        $item->update($inputs);

        session()->flash('success', "Salary Updated Successfully");
        return redirect()->route($this->resource['route'] . '.index');

        // return view('management.views.' .$this->resource['view']. '.edit', compact('item', 'resource','date',));
    }


    public function store(Request $request)
    {

        $request->validate([
            'month' => 'required',
            'date_range' => [
                'required', function ($attribute, $value, $fail) {
                    if (!str_contains($value, 'to')) {
                        $fail("The $attribute must contain the word 'to'.");
                    }
                }
            ],
            'generateteacher' => 'nullable|numeric',
            'teachers' => 'nullable|array|min:1',
        ], [
            "date_range.*" => "Date must be a range",
        ]);

        if ($request->has('generateteacher') and $request->generateteacher == 1) {
            $request->validate([
                'generateteacher' => 'required|numeric',
                'teachers' => 'required|array|min:1',
            ]);

            $array_of_dates = explode(' to ', $request->date_range);
            $from_date = $array_of_dates[0];
            $to_date = $array_of_dates[1];
            $total_transaction = 0;
            $all_teachers = Teacher::whereIn('id', $request->teachers)->get();
            foreach ($all_teachers as $teacher) {

                $teacher_salaries = TeacherSalary::select("teacher_id")->where([['teacher_id', $teacher->id], ['month', $request->month]]);

                if ($teacher_salaries->count() != 0) {
                    foreach ($teacher_salaries->get() as $value) {
                        session()->flash('danger', "Salary of month to teacher <b>'" . teacher_name($value->teacher_id) . "'</b> generated before");
                    }
                } else {
                    $all_teacher_classes = $teacher->member_course_datails()
                        ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                            return $query->whereBetween('admin_date', [$from_date, $to_date]);
                        })
                        ->where(function ($query) {
                            $query->where([['status', '=', 4]])
                                ->orWhere([['status', '=', 3]])
                                ->orWhere([['status', '=', 8]]);
                        })->get();

                    $total_price = 0;
                    $student_absent_number = 0;
                    $teacher_absent_number = 0;
                    $attended_number = 0;
                    $student_absent_number_trial = 0;
                    $teacher_absent_number_trial = 0;
                    $attended_number_trial = 0;
                    $teacher_absent_number_group = 0;
                    $teacher_absent_hours_group = 0;
                    $attended_number_group = 0;
                    $attended_hours_group = 0;
                    $student_absent_hours = 0;
                    $teacher_absent_hours = 0;
                    $attended_hours = 0;
                    $student_absent_hours_trial = 0;
                    $teacher_absent_hours_trial = 0;
                    $attended_hours_trial = 0;

                    foreach ($all_teacher_classes as $all_classes) {

                        if ($all_classes->type == 1) {
                            // for courses classes
                            if ($all_classes->status == 4) {
                                // Student absent
                                $student_absent_hours += $all_classes->duration;
                                if (is_null($all_classes->price)) {
                                    $total_price += $teacher->hour_rate * $all_classes->duration / 60;
                                } else {
                                    $total_price += $all_classes->price;
                                }
                                $student_absent_number += 1;
                            } elseif ($all_classes->status == 8) {
                                // attended
                                $attended_hours += $all_classes->duration;
                                if (is_null($all_classes->price)) {
                                    $total_price += $teacher->hour_rate * $all_classes->duration / 60;
                                } else {
                                    $total_price += $all_classes->price;
                                }
                                $attended_number += 1;
                            } elseif ($all_classes->status == 3) {
                                // teacher absent
                                $teacher_absent_hours += $all_classes->duration;
                                $teacher_absent_number += 1;
                            }
                        } elseif ($all_classes->type == 2) {
                            // for trials
                            if ($all_classes->accounting_statement == 1) {
                                // its trial paied
                                if ($all_classes->status == 4) {
                                    $student_absent_hours_trial += $all_classes->duration;
                                    if (is_null($all_classes->price)) {
                                        $total_price += $teacher->hour_rate * $all_classes->duration / 60;
                                    } else {
                                        $total_price += $all_classes->price;
                                    }
                                    $student_absent_number_trial += 1;
                                } elseif ($all_classes->status == 8) {
                                    $attended_hours_trial += $all_classes->duration;
                                    if (is_null($all_classes->price)) {
                                        $total_price += $teacher->hour_rate * $all_classes->duration / 60;
                                    } else {
                                        $total_price += $all_classes->price;
                                    }
                                    $attended_number_trial += 1;
                                } elseif ($all_classes->status == 3) {
                                    $teacher_absent_hours_trial += $all_classes->duration;
                                    $teacher_absent_number_trial += 1;
                                }
                            }

                            if ($all_classes->accounting_statement == 2) {
                                // its trial paied if cantinue
                                $courses_found = MemberCourse::where([['teacher_id', $teacher->id], ['status', '1'], ['family_member_id', $all_classes->student_id], ['created_at', '>=', $all_classes->created_at]])->count();
                                if ($courses_found >= 1) {

                                    if ($all_classes->status == 4) {
                                        $student_absent_hours_trial += $all_classes->duration;
                                        if (is_null($all_classes->price)) {
                                            $total_price += $teacher->hour_rate * $all_classes->duration / 60;
                                        } else {
                                            $total_price += $all_classes->price;
                                        }
                                        $student_absent_number_trial += 1;
                                    } elseif ($all_classes->status == 8) {
                                        $attended_hours_trial += $all_classes->duration;
                                        if (is_null($all_classes->price)) {
                                            $total_price += $teacher->hour_rate * $all_classes->duration / 60;
                                        } else {
                                            $total_price += $all_classes->price;
                                        }
                                        $attended_number_trial += 1;
                                    } elseif ($all_classes->status == 3) {
                                        $teacher_absent_hours_trial += $all_classes->duration;
                                        $teacher_absent_number_trial += 1;
                                    }
                                }
                            }
                        } elseif ($all_classes->type == 3) {
                            // for courses classes
                            if ($all_classes->status == 8) {
                                // attended
                                $attended_hours_group += $all_classes->duration;
                                if (is_null($all_classes->price)) {
                                    $total_price += $teacher->hour_rate * $all_classes->duration / 60;
                                } else {
                                    $total_price += $all_classes->price;
                                }
                                $attended_number_group += 1;
                            } elseif ($all_classes->status == 3) {
                                // teacher absent
                                $teacher_absent_hours_group += $all_classes->duration;
                                $teacher_absent_number_group += 1;
                            }
                        }
                    }

                    $teacher_absent_hours_group = $teacher_absent_hours_group / 60;
                    $attended_hours_group = $attended_hours_group / 60;
                    $student_absent_hours = $student_absent_hours / 60;
                    $teacher_absent_hours = $teacher_absent_hours / 60;
                    $attended_hours = $attended_hours / 60;

                    $student_absent_hours_trial = $student_absent_hours_trial / 60;
                    $teacher_absent_hours_trial = $teacher_absent_hours_trial / 60;
                    $attended_hours_trial = $attended_hours_trial / 60;

                    $total_hours_number = ($student_absent_hours + $student_absent_hours_trial + $attended_hours +$attended_hours_group+$teacher_absent_hours_group + $attended_hours_trial);

                    if ($teacher->fixed_salary) {
                        $fixed_salay = $teacher->fixed_salary;
                    } else {
                        $fixed_salay = 0;
                    }
                    // return $teacher->id;
                    // fine teacher absent per seesion
                    $fine = $teacher->fine_per_hour * ($teacher_absent_number + $teacher_absent_number_trial +$teacher_absent_number_group);
                    $bonus_fines = BounsFine::where([
                        ['teacher_id', $teacher->id],
                        ['month', $request->month]
                    ])->get();
                    // return $bonus_fines;
                    $bonus = 0;
                    foreach ($bonus_fines as $bonus_fine) {
                        if ($bonus_fine->type == 1) {
                            $bonus += $bonus_fine->amount;
                        } else {
                            $fine += $bonus_fine->amount;
                        }
                    }
                    $total_transaction += $total_price;
                    $data = array(
                        'total_amount' => $total_price,
                        'fixed' => $fixed_salay,
                        'fine' => $fine,
                        'gift' => $bonus,
                        'total_hours' => $total_hours_number,
                        'student_absent_hours_trial' => $student_absent_hours_trial,
                        'teacher_absent_hours_trial' => $teacher_absent_hours_trial,
                        'attended_hours_trial' => $attended_hours_trial,

                        'student_absent_hours' => $student_absent_hours,
                        'teacher_absent_hours' => $teacher_absent_hours,
                        'attended_hours' => $attended_hours,

                        'student_absent_number' => $student_absent_number,
                        'teacher_absent_number' => $teacher_absent_number,
                        'teacher_absent_number_group' => $teacher_absent_number_group,
                        'teacher_absent_hour_group' => $teacher_absent_hours_group,
                        'attended_number' => $attended_number,
                        'student_absent_number_trial' => $student_absent_number_trial,
                        'teacher_absent_number_trial' => $teacher_absent_number_trial,
                        'attended_number_trial' => $attended_number_trial,
                        'attended_number_group' => $attended_number_group,
                        'attended_hours_group' => $attended_hours_group,
                        'cash_number' => $teacher->phone,
                        'classes_number' => 0,
                        'trials_number' => 0,
                        'teacher_id' => $teacher->id,
                        'status' => 0,
                        'month' => $request->month,
                        'from_date' => $from_date,
                        'to_date' => $to_date,
                    );
                    TeacherSalary::create($data);
                    if ($teacher->lang == '1') {
                        $message = "*Assalamu Alaikum*\n\n*Teacher:" . $teacher->first_name . $teacher->last_name . "*\n\n" . "This message contains all the details of your Salary for the month of :*" . $data['month'] . "*\n\n*From Day:* " . $data['from_date'] . "\n*To Day:* " . $data['to_date'] . "\n*Student Absent Hours:* " . $student_absent_hours + $student_absent_hours_trial . "\n*Teacher Absent Hours:* " . $teacher_absent_hours+$teacher_absent_hours_trial + $teacher_absent_hours_group ."\n*Attended Hours:* " . $attended_hours + $attended_hours_group+$attended_hours_trial . "\n*Total Hours:* " . $total_hours_number . "\n*Total Amount:* " . $total_price . $teacher->currency . "\n\n*" . system_details()->company_name . "* Support team";

                    }
                    // Arabic Message
                    if ($teacher->lang == '2') {
                        $message = "*السلام عليكم*\n\n*المعلم: " . $teacher->first_name_ar . " " . $teacher->l_name_ar . "*\n\n" . "تحتوي هذه الرسالة على جميع تفاصيل راتبك لشهر: *" . $data['month'] . "*\n\n*من يوم:* " . $data['from_date'] . "\n*إلى يوم:* " . $data['to_date'] . "\n*ساعات غياب الطالب:* " . $student_absent_hours + $student_absent_hours_trial ."\n*ساعات غياب المعلم:* " . $teacher_absent_hours+$teacher_absent_hours_trial + $teacher_absent_hours_group . "\n*ساعات الحضور:* " . $attended_hours + $attended_hours_group+$attended_hours_trial . "\n*إجمالي الساعات:* " . $total_hours_number . "\n*المبلغ الإجمالي:* " . $total_price . " " . $teacher->currency . "\n\n*" . system_details()->company_name . "* فريق الدعم";
                    }
                    // French Message
                    if ($teacher->lang == '3') {
                        $message_fr = "*Bonjour*\n\n*Enseignant: " . $teacher->first_name . $teacher->last_name . "*\n\n" . "Ce message contient tous les détails de votre salaire pour le mois de: *" . $data['month'] . "*\n\n*Du jour:* " . $data['from_date'] . "\n*Au jour:* " . $data['to_date'] . "\n*Heures d'absence des Enseignant:* " . $student_absent_hours + $student_absent_hours_trial .  "\n*Heures d'absence des élèves:* " . $teacher_absent_hours + $teacher_absent_hours_trial + $teacher_absent_hours_group  . "\n*Heures présentes:* " . $attended_hours + $attended_hours_group+$attended_hours_trial . "\n*Nombre total d'heures:* " . $total_hours_number . "\n*Montant total:* " . $total_price . $teacher->currency . "\n\n*" . system_details()->company_name . "* Équipe de support";

                    }

                    $this->sendSAlaryTeacherByAllMethods($teacher->id, $message);
                }
            }
            $depart = Transaction::create([
                "head" => "all teacher",
                "description" => "Mark as paid " . "'$request->description'",
                "basic" => $total_transaction,
                "additional" => 0,
                "taxes" => 0,
                "total" => $total_transaction,
                "currancy" => "EUR",
                "getway" => "stripe",
                "transaction_id" => 0,
                "type" => '2',
                "invoice_id" => 0
            ]);
            DB::commit();
            session()->flash('success', 'Salary Generated Successfully');
            return redirect()->back();
            //  $all_courses_classes = MemberCourseDetails::
        } else {
            session()->flash('danger', 'Salary Not Generated ');
            return redirect()->back();
        }


    }


    public function destroy($id)
    {

        $teacher_salary = TeacherSalary::find($id);
        $teacher_salary->delete();
        session()->flash('success', "Deleted successfully");

        return back();
    }
}
