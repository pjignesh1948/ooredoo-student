@extends('layouts.app')

@section('content')
<main class="dashboard">
    @include('common.sidebar')

    <section class="main col-sm-12">
        <div class="main__content pt-6">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h2 class="font-weight-bold class-title">
                        IELTS Zoom Class Details
                    </h2>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table ieuktable-sline text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Course</th>
                            <th>Day</th>
                            <th>Zoom Meeting ID</th>
                            <th>Password</th>
                            <th>Join Link</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $key => $row)
                            <tr>
                                <td data-label="#">
                                    {{ $key + 1 }}
                                </td>

                                <td data-label="Course">
                                    <span class="badge badge-course {{ strtolower($row['title']) }}">
                                        {{ $row['title'] }}
                                    </span>
                                </td>

                                <td data-label="Day">
                                    {{ $row['day'] ?? '-' }}
                                </td>

                                <td data-label="Zoom Meeting ID">
                                    {{ $row['meeting_id'] ?? '-' }}
                                </td>

                                <td data-label="Password">
                                    {{ $row['meeting_password'] ?? '-' }}
                                </td>

                                <td data-label="">
                                    @if(!empty($row['zoom_link']))
                                        <a href="{{ $row['zoom_link'] }}"
                                           target="_blank"
                                           class="btn btn-sm btn-success">
                                            Join
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center no-record">
                                    No record found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </section>
</main>

{{-- PAGE CSS --}}
<style>
/* Spacing */
.pt-6 {
    padding-top: 4.5rem;
}

/* Title */
.class-title {
    font-size: 2rem;
    color: #30475e;
    letter-spacing: .5px;
}

/* Table */
.table th,
.table td {
    vertical-align: middle;
    white-space: nowrap;
}

/* No record */
.no-record {
    font-weight: 600;
    color: #b91c1c;
    padding: 20px;
}

/* Course Badge */
.badge-course {
    font-size: 13px;
    padding: 6px 14px;
    border-radius: 14px;
    font-weight: 600;
    text-transform: capitalize;
}

/* Course Colors */
.intermediate {
    background: #dff9fb;
    color: #130f40;
}

.advanced {
    background: #fef3c7;
    color: #92400e;
}

.ielts {
    background: #fde2e4;
    color: #7f1d1d;
}

/* Join Button */
.btn-success {
    background: #30475e;
    border: none;
    font-size: 12px;
    color: #fff;
    padding: 5px 14px;
}

.btn-success:hover {
    background: #1f3344;
}

/* =========================
   MOBILE FIELD LABEL VIEW
========================= */
@media (max-width: 768px) {

    .table thead {
        display: none;
    }

    .table,
    .table tbody,
    .table tr,
    .table td {
        display: block;
        width: 100%;
    }

    .table tr {
        margin-bottom: 15px;
        padding: 12px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    /* .table td {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border: none;
        font-size: 14px;
        text-align: right;
    } */

    .table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #30475e;
        text-align: left;
    }
}
</style>
@endsection
