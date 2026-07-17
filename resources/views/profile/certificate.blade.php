@extends('layouts.app')

@section('content')
@php
    /*
    |--------------------------------------------------------------------------
    | Prepare certificate records
    |--------------------------------------------------------------------------
    | This view supports both:
    |
    | 1. The old flat $certificate_details array.
    | 2. The new nested student > data > group > sorting > level > courses array.
    |--------------------------------------------------------------------------
    */

    $certificateItems = [];
    $itemNumber = 0;

    $s3BaseUrl = rtrim(
        (string) (
            config('filesystems.disks.s3.url')
            ?: config('services.s3.url')
            ?: env('S3URL')
        ),
        '/'
    );

    $makeCertificateUrl = function ($path) use ($s3BaseUrl) {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        if ($s3BaseUrl === '') {
            return $path;
        }

        return $s3BaseUrl . '/' . ltrim($path, '/');
    };

    $normaliseList = function ($value) {
        if ($value instanceof \Illuminate\Support\Collection) {
            return $value->values()->all();
        }

        if (is_array($value)) {
            return array_values($value);
        }

        if ($value instanceof \Traversable) {
            return iterator_to_array($value, false);
        }

        return [];
    };

    $rawCertificateDetails = $certificate_details ?? [];

    /*
    |--------------------------------------------------------------------------
    | Old flat record support
    |--------------------------------------------------------------------------
    */
    if (
        is_array($rawCertificateDetails)
        && (
            array_key_exists('student_name', $rawCertificateDetails)
            || array_key_exists('certificate_number', $rawCertificateDetails)
            || array_key_exists('certificate_url', $rawCertificateDetails)
        )
    ) {
        $itemNumber++;

        $certificateUrl = $makeCertificateUrl(
            $rawCertificateDetails['certificate_url']
                ?? $rawCertificateDetails['certificate']
                ?? ''
        );

        $certificateItems[] = [
            'tab_id' => 'certificate-' . $itemNumber,
            'tab_label' => $rawCertificateDetails['course_title']
                ?? $rawCertificateDetails['level_title']
                ?? 'Certificate',
            'student_name' => $rawCertificateDetails['student_name'] ?? '',
            'course_title' => $rawCertificateDetails['course_title'] ?? '',
            'level_title' => $rawCertificateDetails['level_title'] ?? '',
            'status' => $rawCertificateDetails['status'] ?? '',
            'final_status' => !empty($rawCertificateDetails['certificate_number'])
                ? 'Approved'
                : ($rawCertificateDetails['final_status'] ?? ''),
            'pending_status_value' => $rawCertificateDetails['pending_status'] ?? null,
            'academy_verification_value' => $rawCertificateDetails['academy_verification'] ?? null,
            'ieuk_verification_value' => $rawCertificateDetails['ieuk_verification'] ?? null,
            'certificate_number' => $rawCertificateDetails['certificate_number']
                ?? $rawCertificateDetails['certificate_no']
                ?? '',
            'certificate_url' => $certificateUrl,
            'skip_status' => (int) ($rawCertificateDetails['skip_status'] ?? 0),
            'source_type' => 'flat',
        ];
    } else {
        /*
        |--------------------------------------------------------------------------
        | New nested record support
        |--------------------------------------------------------------------------
        */
        foreach ($normaliseList($rawCertificateDetails) as $studentBlock) {
            foreach ($normaliseList(data_get($studentBlock, 'data', [])) as $groupBlock) {
                foreach ($normaliseList($groupBlock) as $sortingBlock) {
                    foreach ($normaliseList(data_get($sortingBlock, 'level', [])) as $levelBlock) {
                        $courses = $normaliseList(data_get($levelBlock, 'courses', []));

                        if (empty($courses)) {
                            continue;
                        }

                        $groupItemCreated = false;

                        foreach ($courses as $courseIndex => $course) {
                            $awardType = strtolower(
                                trim((string) data_get($course, 'academy_award_single', 'single'))
                            );

                            /*
                             * A group certificate should appear once for the level,
                             * not once for every course inside the group.
                             */
                            if ($awardType === 'group') {
                                if ($groupItemCreated) {
                                    continue;
                                }

                                $groupItemCreated = true;

                                $groupCourses = collect($courses)
                                    ->filter(function ($groupCourse) {
                                        return strtolower(
                                            trim((string) data_get(
                                                $groupCourse,
                                                'academy_award_single',
                                                'single'
                                            ))
                                        ) === 'group';
                                    })
                                    ->values();

                                if ($groupCourses->isEmpty()) {
                                    $groupCourses = collect($courses)->values();
                                }

                                $certificateCourse = $groupCourses->first(function ($groupCourse) {
                                    return !empty(data_get($groupCourse, 'certificate'));
                                }) ?? $groupCourses->first();

                                $courseNames = $groupCourses
                                    ->pluck('course_name')
                                    ->filter()
                                    ->unique()
                                    ->values()
                                    ->all();

                                $levelNames = $groupCourses
                                    ->pluck('level_name')
                                    ->filter()
                                    ->unique()
                                    ->values()
                                    ->all();

                                $itemNumber++;

                                $courseId = data_get(
                                    $certificateCourse,
                                    'course_id',
                                    'group-' . $itemNumber
                                );

                                $certificateItems[] = [
                                    'tab_id' => 'certificate-' . $itemNumber . '-' .
                                        preg_replace(
                                            '/[^A-Za-z0-9_-]/',
                                            '-',
                                            (string) $courseId
                                        ),
                                    'tab_label' => data_get(
                                        $certificateCourse,
                                        'course_name',
                                        !empty($courseNames)
                                            ? implode(', ', $courseNames)
                                            : 'Certificate'
                                    ),
                                    'student_name' => data_get(
                                        $certificateCourse,
                                        'student_name',
                                        ''
                                    ),
                                    'course_title' => !empty($courseNames)
                                        ? implode(', ', $courseNames)
                                        : data_get($certificateCourse, 'course_name', ''),
                                    'level_title' => !empty($levelNames)
                                        ? implode(', ', $levelNames)
                                        : data_get($certificateCourse, 'level_name', ''),
                                    'status' => data_get($certificateCourse, 'status', ''),
                                    'final_status' => data_get(
                                        $certificateCourse,
                                        'final_status',
                                        ''
                                    ),
                                    'pending_status_value' => null,
                                    'academy_verification_value' => null,
                                    'ieuk_verification_value' => null,
                                    'certificate_number' => data_get(
                                        $certificateCourse,
                                        'certificate_no',
                                        data_get(
                                            $certificateCourse,
                                            'certificate_number',
                                            ''
                                        )
                                    ),
                                    'certificate_url' => $makeCertificateUrl(
                                        data_get($certificateCourse, 'certificate', '')
                                    ),
                                    'skip_status' => (int) data_get(
                                        $certificateCourse,
                                        'skip_status',
                                        0
                                    ),
                                    'source_type' => 'nested',
                                ];

                                continue;
                            }

                            /*
                             * Single certificate: one item for each course.
                             */
                            $itemNumber++;

                            $courseId = data_get(
                                $course,
                                'course_id',
                                'course-' . $itemNumber
                            );

                            $certificateItems[] = [
                                'tab_id' => 'certificate-' . $itemNumber . '-' .
                                    preg_replace(
                                        '/[^A-Za-z0-9_-]/',
                                        '-',
                                        (string) $courseId
                                    ),
                                'tab_label' => data_get(
                                    $course,
                                    'course_name',
                                    'Certificate'
                                ),
                                'student_name' => data_get(
                                    $course,
                                    'student_name',
                                    ''
                                ),
                                'course_title' => data_get(
                                    $course,
                                    'course_name',
                                    ''
                                ),
                                'level_title' => data_get(
                                    $course,
                                    'level_name',
                                    ''
                                ),
                                'status' => data_get($course, 'status', ''),
                                'final_status' => data_get(
                                    $course,
                                    'final_status',
                                    ''
                                ),
                                'pending_status_value' => null,
                                'academy_verification_value' => null,
                                'ieuk_verification_value' => null,
                                'certificate_number' => data_get(
                                    $course,
                                    'certificate_no',
                                    data_get($course, 'certificate_number', '')
                                ),
                                'certificate_url' => $makeCertificateUrl(
                                    data_get($course, 'certificate', '')
                                ),
                                'skip_status' => (int) data_get(
                                    $course,
                                    'skip_status',
                                    0
                                ),
                                'source_type' => 'nested',
                            ];
                        }
                    }
                }
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Work out progress classes
    |--------------------------------------------------------------------------
    */
    $getProgressClasses = function (array $item) {
        $status = strtolower(trim((string) ($item['status'] ?? '')));
        $finalStatus = strtolower(
            trim((string) ($item['final_status'] ?? ''))
        );

        $hasCertificate = !empty($item['certificate_url'])
            || !empty($item['certificate_number']);

        if (($item['source_type'] ?? '') === 'flat') {
            $stepDone = [
                !empty($item['pending_status_value']),
                !empty($item['ieuk_verification_value']),
                !empty($item['academy_verification_value'])
                    || !empty($item['ieuk_verification_value']),
                $hasCertificate,
            ];
        } else {
            $stepDone = [false, false, false, false];

            if (
                $status !== ''
                || $finalStatus === 'approved'
                || $hasCertificate
            ) {
                $stepDone[0] = true;
            }

            if (
                in_array($status, [
                    'pending ieuk verification',
                    'fail',
                    'ieuk approved',
                    'ieuk disapproved',
                    'pending academy verification',
                    'academy approved',
                ], true)
                || $finalStatus === 'approved'
                || $hasCertificate
            ) {
                $stepDone[1] = true;
            }

            if (
                in_array($status, [
                    'ieuk approved',
                    'ieuk disapproved',
                    'pending academy verification',
                    'academy approved',
                ], true)
                || $finalStatus === 'approved'
                || $hasCertificate
            ) {
                $stepDone[2] = true;
            }

            if ($finalStatus === 'approved' && $hasCertificate) {
                $stepDone[3] = true;
            }
        }

        $classes = ['', '', '', ''];
        $activeAssigned = false;

        foreach ($stepDone as $index => $done) {
            if ($done) {
                $classes[$index] = 'done';
                continue;
            }

            if (!$activeAssigned) {
                $classes[$index] = 'active';
                $activeAssigned = true;
            }
        }

        if (!$activeAssigned && !empty($classes)) {
            $classes[count($classes) - 1] = 'done';
        }

        return $classes;
    };
@endphp

<style>
    .owl-dots {
        display: none;
    }

    .certificate_process {
        min-height: 620px;
    }

    .certificate-course-tabs {
        margin: 30px 18px 10px;
        gap: 10px;
    }

    .certificate-course-tabs .nav-link {
        min-width: 220px;
        padding: 12px 24px;
        text-align: center;
        border-radius: 8px;
    }

    .certificate-course-tabs .nav-link.active {
        color: #fff;
        background: #d7557b;
    }

    .certificate-content-panel {
        padding: 25px 15px 45px;
    }

    .certificate_details {
        text-align: center;
    }

    .certificate_details h3 {
        margin-top: 10px;
    }

    .certificate_details h4 span {
        display: block;
        margin-top: 22px;
        text-transform: uppercase;
    }

    .certificate-progress-wrap {
        margin-top: 45px;
    }

    ol.progress_status.ieukc-process[data-steps="4"] li,
    ol.progress_status.ieukc-getcerty[data-steps="4"] li {
        width: 25%;
    }

    .certificate-action-row {
        margin-top: 45px;
    }

    .certificate-action-row .ieukcd-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 150px;
        max-width: 100%;
        min-height: 44px;
    }

    #certificatePdfFrame {
        width: 100%;
        min-height: 75vh;
        border: 0;
    }

    .certificate-empty {
        min-height: 430px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    @media (max-width: 767px) {
        .certificate-course-tabs .nav-item,
        .certificate-course-tabs .nav-link {
            width: 100%;
        }

        .certificate-action-row .col-4 {
            flex: 0 0 100%;
            max-width: 100%;
            margin-bottom: 12px;
            text-align: center !important;
        }

        ol.progress_status.ieukc-getcerty .name {
            font-size: 12px;
        }
    }
</style>

<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            @include('common.sidebar')

            <section class="main col-sm-12">
                @include('profile.menu')

                <div class="main__content certificate_process">
                    @if(count($certificateItems) > 0)
                        <ul
                            class="certificate-course-tabs nav nav-pills"
                            id="certificate-tabs"
                            role="tablist"
                        >
                            @foreach($certificateItems as $index => $item)
                                <li class="nav-item" role="presentation">
                                    <a
                                        class="nav-link {{ $index === 0 ? 'active show' : '' }}"
                                        id="{{ $item['tab_id'] }}-tab"
                                        data-toggle="pill"
                                        href="#{{ $item['tab_id'] }}"
                                        role="tab"
                                        aria-controls="{{ $item['tab_id'] }}"
                                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                    >
                                        {{ $item['tab_label'] ?: 'Certificate' }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content" id="certificate-tab-content">
                            @foreach($certificateItems as $index => $item)
                                @php
                                    $progressClasses = $getProgressClasses($item);

                                    $isApproved = strtolower(
                                        trim((string) $item['final_status'])
                                    ) === 'approved';

                                    $hasCertificate = !empty($item['certificate_url']);

                                    /*
                                     * Old records may not contain final_status but do
                                     * contain certificate_number and certificate_url.
                                     */
                                    $canAccessCertificate = $hasCertificate
                                        && (
                                            $isApproved
                                            || !empty($item['certificate_number'])
                                            || $item['source_type'] === 'flat'
                                        );

                                    $isSkipped = (int) $item['skip_status'] === 1;

                                    $verificationUrl =
                                        'https://imperial-english.com/verification';

                                    if (!empty($item['certificate_number'])) {
                                        $verificationUrl .= '?no=' . urlencode(
                                            (string) $item['certificate_number']
                                        );
                                    }
                                @endphp

                                <div
                                    class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                                    id="{{ $item['tab_id'] }}"
                                    role="tabpanel"
                                    aria-labelledby="{{ $item['tab_id'] }}-tab"
                                >
                                    <div class="certificate-content-panel">
                                        <div class="row">
                                            <div class="col-md-12 certificate_details">
                                                <h3>
                                                    <span>{{ $item['student_name'] }}</span>
                                                </h3>

                                                <h4>
                                                    {{ $item['course_title'] }}
                                                    <span>{{ $item['level_title'] }}</span>
                                                </h4>

                                                <h5>Certificate Details</h5>
                                            </div>

                                            <div class="col-md-10 offset-md-1 certificate-progress-wrap">
                                                <ol
                                                    class="progress_status ieukc-process"
                                                    data-steps="4"
                                                >
                                                    <li class="{{ $progressClasses[0] }}">
                                                        <span class="step"></span>
                                                    </li>
                                                    <li class="{{ $progressClasses[1] }}">
                                                        <span class="step"></span>
                                                    </li>
                                                    <li class="{{ $progressClasses[2] }}">
                                                        <span class="step"></span>
                                                    </li>
                                                    <li class="{{ $progressClasses[3] }}">
                                                        <span class="step"></span>
                                                    </li>
                                                </ol>

                                                <ol
                                                    class="progress_status ieukc-getcerty"
                                                    data-steps="4"
                                                >
                                                    <li class="{{ $progressClasses[0] }}">
                                                        <span class="name">
                                                            Course<br>Pending
                                                        </span>
                                                        <span class="psp">
                                                            <img
                                                                src="{{ asset(
                                                                    $progressClasses[0] === 'done'
                                                                        ? 'public/images/ieuk-verification.png'
                                                                        : 'public/images/waiting-process.png'
                                                                ) }}"
                                                                alt=""
                                                            >
                                                        </span>
                                                    </li>

                                                    <li class="{{ $progressClasses[1] }}">
                                                        <span class="name">
                                                            IEUK<br>Verification
                                                        </span>
                                                        <span class="psp">
                                                            <img
                                                                src="{{ asset(
                                                                    $progressClasses[1] === 'done'
                                                                        ? 'public/images/ieuk-verification.png'
                                                                        : 'public/images/waiting-process.png'
                                                                ) }}"
                                                                alt=""
                                                            >
                                                        </span>
                                                    </li>

                                                    <li class="{{ $progressClasses[2] }}">
                                                        <span class="name">
                                                            Certificate<br>Approval
                                                        </span>
                                                        <span class="psp">
                                                            <img
                                                                src="{{ asset(
                                                                    $progressClasses[2] === 'done'
                                                                        ? 'public/images/ieuk-verification.png'
                                                                        : 'public/images/waiting-process.png'
                                                                ) }}"
                                                                alt=""
                                                            >
                                                        </span>
                                                    </li>

                                                    <li class="{{ $progressClasses[3] }}">
                                                        <span class="name">
                                                            Access<br>Certificate
                                                        </span>
                                                        <span class="psp">
                                                            <img
                                                                src="{{ asset(
                                                                    $progressClasses[3] === 'done'
                                                                        ? 'public/images/ieuk-verification.png'
                                                                        : 'public/images/waiting-process.png'
                                                                ) }}"
                                                                alt=""
                                                            >
                                                        </span>
                                                    </li>
                                                </ol>
                                            </div>
                                        </div>

                                        @if($isSkipped)
                                            <div class="row certificate-action-row">
                                                <div class="col-md-12 text-center">
                                                    <h2 style="color: #d84774;">
                                                        Academy Skipped Certificate Approval
                                                    </h2>
                                                </div>
                                            </div>
                                        @elseif($canAccessCertificate)
                                            <div class="row certificate-action-row">
                                                <div class="col-md-8 offset-md-2">
                                                    <div class="row">
                                                        <div class="col-4 text-left">
                                                            <a
                                                                href="javascript:void(0)"
                                                                class="certificate-view-button ieukcd-btn btn btn-primary btn-no-border"
                                                                data-toggle="modal"
                                                                data-target="#student_certificate"
                                                                data-certificate-url="{{ $item['certificate_url'] }}"
                                                            >
                                                                View
                                                            </a>
                                                        </div>

                                                        <div class="col-4 text-center">
                                                            <a
                                                                href="{{ $item['certificate_url'] }}"
                                                                class="ieukcd-btn btn btn-primary btn-no-border"
                                                                target="_blank"
                                                                rel="noopener"
                                                                download
                                                            >
                                                                Download
                                                            </a>
                                                        </div>

                                                        <div class="col-4 text-right">
                                                            <a
                                                                href="{{ $verificationUrl }}"
                                                                class="ieukcd-btn btn btn-primary btn-no-border"
                                                                target="_blank"
                                                                rel="noopener"
                                                            >
                                                                Verify
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="certificate-empty">
                            <div>
                                <img
                                    src="{{ asset('public/images/no_record_found.gif') }}"
                                    alt="No certificate records found"
                                    style="max-width: 320px; width: 100%;"
                                >
                                <p style="font-weight: 600; font-size: 20px;">
                                    No Certificate Records Found
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</main>

<div
    class="modal fade"
    id="student_certificate"
    tabindex="-1"
    role="dialog"
    aria-labelledby="student-certificate-modal-title"
    aria-hidden="true"
>
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4
                    class="modal-title"
                    id="student-certificate-modal-title"
                >
                    Certificate
                </h4>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body text-center border-0">
                <iframe
                    id="certificatePdfFrame"
                    src="about:blank"
                    title="Student certificate"
                ></iframe>
            </div>

            <div class="modal-footer justify-content-center">
                <button
                    type="button"
                    class="btn btn-cancel"
                    data-dismiss="modal"
                >
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        function setCertificateFrame(url) {
            var frame = document.getElementById('certificatePdfFrame');

            if (!frame) {
                return;
            }

            frame.src = url && url.length
                ? url
                : 'about:blank';
        }

        document.addEventListener('click', function (event) {
            var button = event.target.closest('.certificate-view-button');

            if (!button) {
                return;
            }

            setCertificateFrame(
                button.getAttribute('data-certificate-url') || ''
            );
        });

        if (window.jQuery) {
            window.jQuery('#student_certificate').on(
                'hidden.bs.modal',
                function () {
                    setCertificateFrame('about:blank');
                }
            );
        }
    })();
</script>
@endsection
