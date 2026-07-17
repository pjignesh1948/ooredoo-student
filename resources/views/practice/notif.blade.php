@extends('layouts.app')
@section('content')
    <style type="text/css">
        .notification-row:hover {
            cursor: pointer;
        }
    </style>
    <style>
    .filter-btn img {
        margin-right: 5px;
        margin-top: -2px;
    }
    
</style>

    <div class="filter d-block d-md-none">
        <a href="javascript:void(0)" class="btn btn-sm btn-light open-filter filterbtn">
            <span class="mobonly"><img src="{{ asset('public/images/filter-options-mobile.png') }}" alt=""
                    class="img-fluid" width="24px"></span>
        </a>
    </div>
    {{--<aside class="filter-sidebar">
        <div class="heading d-flex flex-wrap justify-content-between">
            <h5><i class="fa fa-filter"></i> Filter</h5>
            <a href="javascript:void(0);" class="close-filter">
                <img src="{{ asset('public/images/icon-close-filter-white.svg') }}" alt="" class="img-fluid"
                    width="15px" style="margin-top: -2px;">
            </a>
        </div>
        <div class="filter-body">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 partA">
                    <div class="dropdown-div mt-3">
                        <div class="class-dropdown mb-2">
                            <span class="sidefilter-heading d-block">Select Type</span>
                            <select class="custom-select2-dropdown-nosearch course_dropdown" id="course_dropdown"
                                style="min-width: 300px;">
                                <option value="all">All</option>
                                <option value="news">Imperial English Notifications</option>
                                <option value="academy_news">Academy Notifications</option>
                                <option value="notification">Course Notifications</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside> --}}
    <main class="dashboard">
        <div class="container-fluid">
            <div class="row">
                @include('common.sidebar')
                <!-- /. Sidebar-->
                <section class="main col-sm-12">
                    <div class="p-3">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="row justify-content-center">
                                <h1 class="pageheading m-auto"><span><i class="fas fa-bell" aria-hidden="true"></i></span>
                                    Notifications</h1>
                            </div>
                            {{--<div class="text-center mt-3 mb-4">
                                <button class="btn btn-outline-primary filter-btn" data-type="news">IEUK Notification</button>
                                <button class="btn btn-primary filter-btn" data-type="academy_news">Academy Notification</button> <!-- Default selected -->
                                <button class="btn btn-outline-primary filter-btn" data-type="notification">Course Notifications</button>
                            </div> --}}
                            <div class="text-left mt-4 mb-4">
                                 <button class="btn btn-primary filter-btn" data-type="academy_news">
                                    <img src="https://s3.amazonaws.com/imperialenglish.co.uk/notification-image/image_2024_03_22T11_44_04_562Z.png" width="40px"> Academy Notification
                                </button>
                                <button class="btn btn-outline-primary filter-btn" data-type="news">
                                    <img src="https://s3.amazonaws.com/imperialenglish.co.uk/notification-image/image_2024_03_22T11_44_04_563Z.png" width="40px"> IEUK Notification
                                </button>
                                <button class="btn btn-outline-primary filter-btn" data-type="notification">
                                    <img src="https://s3.amazonaws.com/imperialenglish.co.uk/notification-image/image_2024_03_22T11_44_04_561Z.png" width="40px">Course Notification
                                </button>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-12 col-sm-6 col-md-6 col-lg-8 col-xl-8">
                                </div>
                                <div class="col-8 col-sm-5 col-md-6 col-lg-4 col-xl-4">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-9 col-lg-9 col-xl-10">
                                        </div>
                                        <!-- <div class="col-sm-12 col-md-3 col-lg-3 col-xl-2">
                                            <div class="filter">
                                                <a href="javascript:void(0)"
                                                    class="btn btn-sm btn-light open-filter filterbtn">
                                                    <img src="{{ asset('public/images/filter-options-default.png') }}"
                                                        alt="" class="img-fluid deskonly" width="20px">
                                                </a>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="main__content main__content_full ieuk-fdbk px-3">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab">
                                <table id="example" class="table ilp-table ieukfbk-tbl ieuktable-sline">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th scope="col" width="15%">-</th>
                                            <th scope="col" width="20%">Date/Time</th>
                                            <th scope="col" width="25%">Title</th>
                                            <th scope="col" width="30%">Description</th>
                                            <th scope="col" width="10%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($response as $key => $value)
                                            @php
                                                $style = '';
                                                $image = $value['image'] ?? '';
                                                if ($value['is_read'] === false || strtolower($value['is_read']) === 'false') {
                                                    $style = 'background:floralwhite';
                                                }
                                                if ($value['notification_type'] == 'notification') {
                                                    $topic = '';
                                                    $task = '';
                                                    $desc = '';
                                                    $practise = '';
                                                    $description = '';
                                                    if (isset($value['topic']['sorting'])) {
                                                        $topic = 'Topic ' . $value['topic']['sorting'];
                                                    }
                                                    if (isset($value['task']['sorting'])) {
                                                        $task = ' Task ' . $value['task']['sorting'] . ' - ';
                                                    }
                                                    if (isset($value['practise']['sorting'])) {
                                                        $intVal = (int) $value['practise']['sorting'];
                                                        $practise = $alpha[$intVal];
                                                    }
                                                    if (isset($value['description'])) {
                                                        $desc = ' Marks ' . $value['description'];
                                                    }
                                                    $description = $topic . $task . $practise . $desc;
                                                }
                                            @endphp
                                            @if ($value['is_read'] === false || strtolower($value['is_read']) === 'false')
                                                <tr style="{{ $style }};" data-notification-id="{{ $value['_id'] }}"
                                                    data-notification-type="{{ $value['notification_type'] }}"
                                                    class="notification-row">
                                                @else
                                                <tr style="{{ $style }};" data-notification-id="{{ $value['_id'] }}"
                                                    data-notification-type="{{ $value['notification_type'] }}">
                                            @endif
                                            <td scope="row"><span title="-">
                                                    @if ($value['notification_type'] == 'notification')
                                                        <img src="https://s3.amazonaws.com/imperialenglish.co.uk/notification-image/image_2024_03_22T11_44_04_561Z.png"
                                                            width="50px">
                                                    @elseif($value['notification_type'] == 'news')
                                                        <img src="https://s3.amazonaws.com/imperialenglish.co.uk/notification-image/image_2024_03_22T11_44_04_563Z.png"
                                                            width="50px">
                                                    @elseif($value['notification_type'] == 'academy_news')
                                                        <img src="https://s3.amazonaws.com/imperialenglish.co.uk/notification-image/image_2024_03_22T11_44_04_562Z.png"
                                                            width="50px">
                                                    @endif
                                                </span></td>
                                            <td title="Date Time"><span
                                                    title="Date/Time">{{ date('d-m-Y h:i A', strtotime($value['created_at'])) }}</span>
                                            </td>
                                            <td title="Title:"><span title="Title">{{ $value['title'] ?? '' }}</span></td>
                                            @if ($value['notification_type'] == 'notification')
                                                <td title="Desc"><span
                                                        title="Description">{{ $description ?? '' }}</span></td>
                                            @elseif($value['notification_type'] == 'news')
                                                <td title="Desc"><span
                                                        title="Description">{{ $value['description'] ?? '' }}</span>
                                                    @if ($image != '')
                                                        <br>
                                                         @if(pathinfo($image, PATHINFO_EXTENSION) == 'png' || pathinfo($image, PATHINFO_EXTENSION) == 'jpg' || pathinfo($image, PATHINFO_EXTENSION) == 'jpeg' || pathinfo($image, PATHINFO_EXTENSION) == 'gif')
                                                          <a href="{{ $image }}" target="_blank"><img src="{{ $image }}"style="max-width:100px;max-height:80px;" style="font-size: 24px; color: #30475e;"></a>
                                                        @else
                                                           <a href="{{ $image }}" target="_blank">
						                <i class="fa fa-file-text" aria-hidden="true" style="font-size: 24px; color: #30475e;"></i>
						           </a>
						         @endif
                                                    @endif
                                                </td>
                                            @elseif($value['notification_type'] == 'academy_news')
                                                <td title="Desc"><span
                                                        title="Description">{{ $value['description'] ?? '' }}</span>
                                                    @if ($image != '')
                                                        <br>
                                                       @if(pathinfo($image, PATHINFO_EXTENSION) == 'png' || pathinfo($image, PATHINFO_EXTENSION) == 'jpg' || pathinfo($image, PATHINFO_EXTENSION) == 'jpeg' || pathinfo($image, PATHINFO_EXTENSION) == 'gif')
                                                          <a href="{{ $image }}" target="_blank"><img src="{{ $image }}"style="max-width:100px;max-height:80px;"></a>
                                                        @else
                                                           <a href="{{ $image }}" target="_blank">
						               <i class="fa fa-file-text" aria-hidden="true" style="font-size: 24px; color: #30475e;"></i>
						           </a>
						         @endif
                                                    @endif
                                                </td>
                                            @endif
                                            <td title="Status:">
                                                <span title="status">
                                                    @if ($value['is_read'] === false || strtolower($value['is_read']) === 'false')
                                                        <b><span id="sp-{{ $value['_id'] }}">New</span></b>
                                                    @elseif($value['is_read'] === true || strtolower($value['is_read']) === 'true')
                                                        <b><span id="sp-{{ $value['_id'] }}">Read</span></b>
                                                    @else
                                                        <b><span id="sp-{{ $value['_id'] }}">-</span></b>
                                                    @endif
                                                </span>
                                            </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if (empty($response))
                            <div class=" w-100 norecorddata">
                                <div class="main__content" id="image_class" style="display: block;">
                                    <div class="row text-center">
                                        <div
                                            class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                                            <img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
                                            <p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class=" w-100 norecorddata"></div>
                        @endif
                </section>
            </div>
        </div>
    </main>
    <div style="margin-top:30px;"></div>
    <script type="text/javascript">
        $(document).ready(function() {
            $(document).on('click', '.notification-row', function() {
                var notificationId = $(this).data('notification-id');
                var notificationType = $(this).data('notification-type');
                var $row = $(this);
                $row.css('background-color', 'white');
                $("#sp-" + notificationId).empty().append('Read');
                $.ajax({
                    url: "{{ route('notification.read') }}",
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        notification_id: notificationId,
                        notification_type: notificationType
                    },
                    success: function(response) {
                        if (response.success) {
                            $row.removeClass('notification-row');

                        }
                    },
                    error: function(xhr, status, error) {}
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#course_dropdown').on('change', function() {
                var selectedType = $(this).val();
                $('#example tbody tr').each(function() {
                    if (selectedType === 'all' || $(this).data('notification-type') ===
                        selectedType) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        });
    </script>
    <script>
    $(document).ready(function () {
        function filterRows(type) {
            $('#example tbody tr').each(function () {
                if (type === 'all' || $(this).data('notification-type') === type) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }

        // On button click
        $('.filter-btn').on('click', function () {
            var selectedType = $(this).data('type');
            $('.filter-btn').removeClass('btn-primary').addClass('btn-outline-primary');
            $(this).removeClass('btn-outline-primary').addClass('btn-primary');
            filterRows(selectedType);
        });

        // On initial load, default to "academy_news"
        filterRows('academy_news');
    });
</script>

@endsection
