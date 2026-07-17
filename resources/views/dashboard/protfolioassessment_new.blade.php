@extends('layouts.app')
@section('content')

<style>
/* ===== Smaller, cleaner cards ===== */
.portfolio_course_block {
    padding: 15px !important;
    border: 1px solid #ddd;
    border-radius: 10px;
    min-height: 260px;
    background: #fff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Smaller titles */
.portfolio_course_block h2,
.portfolio_course_block h3 {
    text-align: center; /* center title and level */
    margin: 0;
}

/* Add spacing below title */
.portfolio_course_block h2 {
    font-size: 18px !important;
    margin-bottom: 5px;
}
.portfolio_course_block h3 {
    font-size: 16px !important;
    margin-bottom: 15px;
}

/* Center charts */
.tab__block_chart {
    text-align: center;
    margin-bottom: 10px;
}

/* Smaller circular progress bar */
.progress {
    width: 80px;
    height: 80px;
    position: relative;
    display: inline-block;
}

.progress-value {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 14px;
    font-weight: bold;
}

/* Center buttons */
.portfolio_course_block .btn {
    display: block;
    margin: 0 auto;
}

/* Reduce space between rows */
.pb-4 {
    padding-bottom: 1rem !important;
}
</style>

<main class="main pl-0 ieuk-pappg">
    <div class="container-fluid">
        <div class="row">
            @include('common.sidebar')
            <section class="main col-sm-12 portfolio_sidea">
                <div class="col-12 d-flex justify-content-center pt-3">
                    <h1 class="text-center pageheading"><i class="fa fa-briefcase"></i> Portfolio Assessment</h1>
                </div>

                {{-- Instruction Section --}}
                <div class="col-12">
                    <div class="row w-100">
                        <div class="col-12">
                            @if($instration)
                                @if(!empty($instration['getdocument']) || !empty($instration['getvideo']))
                                <div class="col-12 filter-bottom">
                                    <a href="javascript:void(0);" id="moreInfo"><i class="fas fa-info-circle"></i></a>
                                    <div class="info-details">
                                        @foreach($instration['getdocument'] as $ins_doc)
                                        <div class="link1">
                                            <span><a href="#" id="openmodal" data-id="{{$ins_doc['document_url']}}"><i class="fa fa-file-alt"></i> Click to read</a> <span>{{$ins_doc['document_name']}}</span></span>
                                        </div>
                                        @endforeach
                                        @foreach($instration['getvideo'] as $ins_video)
                                        <div class="link1">
                                            <span><a href="#" id="openmodal_forvideo" data-id="{{$ins_video['video_url']}}"><i class="fa fa-file-alt"></i> Click to watch</a> <span>{{$ins_video['video_name']}}</span></span>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Cards Section --}}
                <div class="main__content portfolio-blank w-100 pt-3">
                    <div class="row portfolio_course_list">
                        @foreach($courses as $i => $course)
                            @php
                                $submissionPr = !empty($course['total_task']) ? round($course['submitted_task'] * 10000 / $course['total_task']) / 100 : 0;
                                $submissionPr_percentage = !empty($course['total_task']) ? round($submissionPr, 0.60) : 0;

                                $achievementPr = !empty($course['total_marks']) ? round($course['gained_marks'] * 10000 / $course['total_marks']) / 100 : 0;
                                $achievementPr_percentage = !empty($course['total_marks']) ? round($achievementPr, 0.60) : 0;

                                $gained_marks = $course['gained_marks'] ?? 0;
                                $total_marks  = $course['total_marks'] ?? 0;
                                $submitted_task = $course['submitted_task'] ?? 0;
                                $total_task = $course['total_task'] ?? 0;
                            @endphp

                            <!-- 4 cards per row -->
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 pb-4">
                                <div class="portfolio_course_block">

                                    {{-- Title & Level --}}
                                    <div>
                                        <h2>{{ $course['courseTitle'] }}</h2>
                                        <h3>{{ $course['level'] }}</h3>
                                    </div>

                                    {{-- Charts --}}
                                    <div class="d-flex justify-content-around">
                                        <div class="tab__block_chart">
                                            <div class="progress task_submission_data" data-percentage="{{ $submissionPr_percentage }}">
                                                <span class="progress-left"><span class="progress-bar"></span></span>
                                                <span class="progress-right"><span class="progress-bar"></span></span>
                                                <div class="progress-value">{{ number_format($submissionPr,2) }}%</div>
                                            </div>
                                            <h6>Submission</h6>
                                            <span>{{ $submitted_task }}/{{ $total_task }}</span>
                                        </div>

                                        <div class="tab__block_chart">
                                            <div class="progress task_achievement_data" data-percentage="{{ $achievementPr_percentage }}">
                                                <span class="progress-left"><span class="progress-bar"></span></span>
                                                <span class="progress-right"><span class="progress-bar"></span></span>
                                                <div class="progress-value">{{ number_format($achievementPr,2) }}%</div>
                                            </div>
                                            <h6>Achievement</h6>
                                            <span>{{ $gained_marks }}/{{ $total_marks }}</span>
                                        </div>
                                    </div>

                                    {{-- Work Record button centered --}}
                                    <div class="mt-3 text-center">
                                        <a href="work" target="_blank">
                                            <button type="button" class="btn btn-primary">Work Record</button>
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        {{-- MODALS --}}
        <div class="modal fade" id="task_submission_data" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Task Submission Data</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-center">
                        <div id="datas"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="task_achievement_data" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Task Achievement Data</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-center">
                        <div id="datas"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

<script>
$(document).on('click','.wes',function() {
    var level_id  = $(this).attr('id');
    $.ajax({
        type:"GET",
        url:'{{ URL("porfolio_assessment1") }}',
        data: { level_id: level_id },
        dataType:'json',
        success:function(data){
            if(data.success == true) {
                window.location = '{{ URL("/student_progress_report") }}';
            } else {
                alert("Something Went Wrong!");
            }
        }
    });
});
</script>

@endsection
