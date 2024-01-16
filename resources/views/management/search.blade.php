@php
    $headers = [
        $resource['header'] => '#',
    ];
    $counter = 1;
    $haspermissionClassAction = false;

@endphp
@permission('class-action')
    @php $haspermissionClassAction = true; @endphp
@endpermission
@extends('management.layouts.app')
@permission('dashboard')
    @section('styles')

        <style>
            .report-list-item span {
                font-size: 14px
            }

            .report-list-item h5 {
                font-size: 14px;
                font-weight: bold;
            }

            .click-to-go {
                color: var(--bs-card-color);
            }
        </style>



    @endsection
    @section('title', 'Dashboard')

@section('content')

    @php
        $sections = ['Parents', 'Students', 'Teachers', 'Groups', 'Courses', 'Invoices'];
    @endphp
    @if (count($parents) > 0 ||
            count($students) > 0 ||
            count($teachers) > 0 ||
            count($groups) > 0 ||
            count($courses) > 0 ||
            count($invoices) > 0)
        <div class="col-12">
            @foreach ($sections as $section)
                @php
                    $counter = 1;
                @endphp
                @if ($section == 'Parents')
                    @php
                        $data = $parents;
                    @endphp
                @elseif ($section == 'Students')
                    @php
                        $data = $students;
                    @endphp
                @elseif ($section == 'Teachers')
                    @php
                        $data = $teachers;
                    @endphp
                @elseif ($section == 'Groups')
                    @php
                        $data = $groups;
                    @endphp
                @elseif ($section == 'Courses')
                    @php
                        $data = $courses;
                    @endphp
                @else
                    @php
                        $data = $invoices;
                    @endphp
                @endif
                {{-- @php
                $data = ['asdasd', 'asdsasadsa', 'asdsasadsa', 'asdsasadsa', 'asdsasadsa'];
            @endphp --}}
                @if (count($data) > 0)
                    <div class="card card-action mb-5">
                        <div class="card-alert"></div>
                        <div class="card-header">
                            <div class="card-action-title">{{ $section }} ({{ count($data) }})</div>
                            <div class="card-action-element">
                                <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0);" class="card-collapsible"><i
                                                class="tf-icons bx bx-chevron-down"></i></a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0);" class="card-expand"><i
                                                class="tf-icons bx bx-fullscreen"></i></a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0);" class="card-close"><i
                                                class="tf-icons bx bx-x"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="collapse">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col" width="1%"> # </th>

                                        {!! in_array($section, ['Groups', 'Courses', 'Invoices']) ? '<th class="text-center">Serial</th>' : null !!}
                                        {!! !in_array($section, ['Courses', 'Invoices']) ? '<th class="text-center">Name</th>' : null !!}
                                        {{-- Parents & Teachers --}}
                                        {!! in_array($section, ['Parents', 'Teachers']) ? '<th class="text-center">Username</th>' : null !!}
                                        {!! in_array($section, ['Parents', 'Teachers']) ? '<th class="text-center">Email</th>' : null !!}
                                        {!! in_array($section, ['Parents', 'Teachers']) ? '<th class="text-center">Phone</th>' : null !!}
                                        {!! in_array($section, ['Parents', 'Teachers']) ? '<th class="text-center">Alt Phone</th>' : null !!}
                                        {!! in_array($section, ['Parents', 'Teachers']) ? '<th class="text-center">Timezone</th>' : null !!}
                                        {!! in_array($section, ['Parents', 'Teachers']) ? '<th class="text-center">Group ID</th>' : null !!}
                                        {!! in_array($section, ['Parents', 'Teachers']) ? '<th class="text-center">Currency</th>' : null !!}

                                        {{-- Students --}}
                                        {!! $section == 'Students' ? '<th class="text-center">Age</th>' : null !!}
                                        {!! $section == 'Students' ? '<th class="text-center">Gender</th>' : null !!}

                                        {{-- Courses --}}
                                        {!! $section == 'Courses' ? '<th class="text-center">Student Name</th>' : null !!}
                                        {!! $section == 'Courses' ? '<th class="text-center">Teacher Name</th>' : null !!}
                                        {!! $section == 'Courses' ? '<th class="text-center">Start Date</th>' : null !!}
                                        {!! $section == 'Courses' ? '<th class="text-center">Hour Rate</th>' : null !!}

                                        {{-- Invoices --}}
                                        {!! $section == 'Invoices' ? '<th class="text-center">Due Date</th>' : null !!}
                                        {!! $section == 'Invoices' ? '<th class="text-center">Parent</th>' : null !!}
                                        {!! $section == 'Invoices' ? '<th class="text-center">Total Price</th>' : null !!}

                                        {!! in_array($section, ['Students', 'Courses', 'Invoices', 'Groups'])
                                            ? '<th class="text-center">Status</th>'
                                            : null !!}
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach ($data as $item)
                                        <tr id="{{ $item->id }}">
                                            <td class="text-center">{{ $counter++ }}</td>
                                            @if ($section == 'Groups')
                                                <td class="text-center">{{ $item->serial }}</td>
                                            @endif
                                            @if (!in_array($section, ['Courses', 'Invoices']))
                                                <td class="text-center">
                                                    @if ($section == 'Students' || $section == 'Groups')
                                                        {{ $item->name }}
                                                    @else
                                                        {{ $item->first_name }} {{ $item->last_name }}
                                                    @endif
                                                </td>
                                            @else
                                                <td class="text-center">{{ $item->serial }}</td>
                                            @endif
                                            @if (in_array($section, ['Parents', 'Teachers']))
                                                <td class="text-center">
                                                    {{ $item->user_name }}
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Parents', 'Teachers']))
                                                <td class="text-center">
                                                    {{ $item->email }}
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Parents', 'Teachers']))
                                                <td class="text-center">
                                                    {{ $item->phone }}
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Parents', 'Teachers']))
                                                <td class="text-center">
                                                    {{ $item->alt_phone }}
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Parents', 'Teachers']))
                                                <td class="text-center">
                                                    {{ $item->timezone }}
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Parents', 'Teachers']))
                                                <td class="text-center">
                                                    {{ $item->group_id }}
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Parents', 'Teachers']))
                                                <td class="text-center">
                                                    {{ $item->currency }}
                                                </td>
                                            @endif
                                            @if ($section == 'Students')
                                                <td class="text-center">
                                                    {{ $item->age }}
                                                </td>
                                            @endif
                                            @if ($section == 'Students')
                                                <td class="text-center">
                                                    {{ $item->gender }}
                                                </td>
                                            @endif
                                            @if ($section == 'Courses')
                                                <td class="text-center">
                                                    {{ $item->family_member->name }}
                                                </td>
                                            @endif
                                            @if ($section == 'Courses')
                                                <td class="text-center">
                                                    {{ $item->teacher->first_name }} {{ $item->teacher->last_name }}
                                                </td>
                                            @endif
                                            @if ($section == 'Courses')
                                                <td class="text-center">
                                                    {{ $item->start_date }}
                                                </td>
                                            @endif
                                            @if ($section == 'Courses')
                                                <td class="text-center">
                                                    {{ $item->teacher->hour_rate }}
                                                </td>
                                            @endif
                                            @if ($section == 'Invoices')
                                                <td class="text-center">
                                                    {{ $item->due_date }}
                                                </td>
                                            @endif
                                            @if ($section == 'Invoices')
                                                <td class="text-center">
                                                    {{ $item->parent->first_name }} {{ $item->parent->last_name }}
                                                </td>
                                            @endif
                                            @if ($section == 'Invoices')
                                                <td class="text-center">
                                                    {{ $item->price }} {{ $item->currency }}
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Groups', 'Invoices']))
                                                <td class="text-center">
                                                    @if ($item->status == 0)
                                                        @if ($section != 'Invoices')
                                                            <span class="badge bg-label-success"> Active
                                                            </span>
                                                        @else
                                                            <span class="badge bg-label-danger">Not Paid</span>
                                                        @endif
                                                    @else
                                                        @if ($section != 'Invoices')
                                                            <span class="badge bg-label-danger">Inactive</span>
                                                        @else
                                                            '<span class="badge bg-label-success">Paid</span>'
                                                        @endif
                                                    @endif
                                                </td>
                                            @endif
                                            @if (in_array($section, ['Students', 'Courses']))
                                                <td class="text-center">
                                                    {{ $item->status }}
                                                </td>
                                            @endif

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endforeach
        @else
            <div class="d-flex justify-content-center mt-5">
                <span class="badge bg-label-warning w-20">
                    No Results
                </span>
            </div>
    @endif
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/js/cards-actions.js') }}"></script>
@endsection
@endpermission
