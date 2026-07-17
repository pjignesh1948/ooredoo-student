@extends('layouts.app')

@section('content')

<style>
    /* Hover highlight for rows */
    .timetable-row:hover {
        background-color: #f1f7ff;
        cursor: pointer;
    }

    /* Holiday row style */
    .holiday-row {
        background-color: #f8d7da !important;
    }

    /* Table small and compact */
    .timetable-table th,
    .timetable-table td {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }

    .badge-course {
        font-size: 0.75rem;
        padding: 0.35em 0.5em;
        text-transform: uppercase;
    }

    .session-title {
        font-weight: 600;
        font-size: 0.85rem;
        color: #555;
    }

    /* Responsive scroll for small devices */
    .table-responsive {
        overflow-x: auto;
    }

</style>

<main class="dashboard">
    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            @include('common.sidebar')

            <section class="main col-sm-12">
                <div class="p-3">
                    <div class="row justify-content-center mb-3">
                        <h1 class="pageheading text-center">
                            Timetable<br>
                            <small>Start Date: {{ date('d-m-Y', strtotime($start_date)) }}</small>
                        </h1>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped timetable-table">
                            <thead style="background:#30475e;color:white;">
                                <tr>
                                    <th width="10%" style="color:white;">Course</th>
                                    <th width="20%" style="color:white;">Date / Day</th>
                                    <th width="70%" style="color:white;">Sessions</th>
                                </tr>
                            </thead>
                            @if(empty($rows))
                            <tbody>
                                <th colspan="4"></th>
                            </tbody>
                            @else
                            <tbody>
                                @foreach($rows as $row)
                                    @php
                                        $isHoliday = strtolower($row['course']) === 'holiday';
                                    @endphp
                                    <tr class="timetable-row {{ $isHoliday ? 'holiday-row' : '' }}">
                                        <td class="text-center">
                                            @if($isHoliday)
                                                <span class="badge badge-danger badge-course">HOLIDAY</span>
                                            @elseif($row['course'] === 'Intermediate')
                                                <span class="badge bg-primary badge-course">INT</span>
                                            @elseif($row['course'] === 'Advanced')
                                                <span class="badge bg-success badge-course">ADV</span>
                                            @elseif($row['course'] === 'IELTS')
                                                <span class="badge bg-warning text-dark badge-course">IELTS</span>
                                            @else
                                                <span class="badge bg-secondary badge-course">{{ $row['course'] }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{ date('d-m-Y', strtotime($row['date'])) }}<br>
                                            <small>{{ $row['weekday'] }}</small>
                                        </td>
                                        <td>
                                            @if($isHoliday)
                                                <em class="text-danger">No sessions — Holiday</em>
                                            @else
                                                <div class="session-title">Session 1:</div>
                                                <div>{{ $row['session1'] }}</div>
                                                <hr class="my-1">
                                                <div class="session-title">Session 2:</div>
                                                <div>{{ $row['session2'] }}</div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @endif
                        </table>
                    </div>

                    {{-- No records image --}}
                    @if(empty($rows))
                        <div class="w-100 text-center mt-4">
                            <img src="{{ asset('public/images/no_record_found.gif') }}" width="250">
                            <p style="font-weight:600;font-size:20px;">No Records Found</p>
                        </div>
                    @endif

                </div>
            </section>

        </div>
    </div>
</main>

@endsection
