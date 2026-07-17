@extends('layouts.app')
@section('content')
<style>
    .menu-option{
        display:none;
	}
	.menu-back{
		display:block !important;
	}
	.menu-back img{
		width: 10px;
		margin: 6px 10px;
	}
	.MsoNormal img{
        cursor: pointer;
	}
    .custom-alert-success {
    background-color: #d4edda !important;
    color: #155724 !important;
    border: 1px solid #c3e6cb !important;
    padding: 15px;
    border-radius: 4px;
    width: 20%;
    position: fixed;
    top: 50px;
    right: 80px;
    z-index: 9999;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

</style>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
<div class="ieukmob-bredcumb <?php echo $taskIdNew ?> > fullscreen" Add class: id="mobile-bread">
    <marquee direction="left" scrollamount="4" onmouseover="this.stop();" onmouseout="this.start();">
        <span class="ieuk-b-toc" id="bred-course"></span>
		&nbsp;>&nbsp; Topic: <span ><?php echo $topic_no; ?></span>
		<!-- <span class="ieuk-b-totsk" id="bred-task"></span> -->
        <!-- <span class="ieuk-b-totsk" id="bred-taskname"></span> -->
	</marquee>
</div>
<main class="course-book <?php echo $taskIdNew ?> > fullscreen">
    <div class="container-fluid">
        <div id="alert_message"></div>
        <div class="row flex-wrap">
            <div class="col-lg-6 course-book-navigation d-flex flex-wrap">
                <div class="row mb-3">
					<div class="say-hello col-12 col-md-6 col-lg-5 col-xl-7">
						<a class="mobbackbtn-b" href="<?php echo URL('topic/'.$topicId.'/');?>"><i class="fas fa-chevron-left"></i> back</a>
						<h1 style="color:white; font-weight:300"><?php echo isset($taskinfo['topic_detail']['topicname'])?$taskinfo['topic_detail']['topicname']:"";?></h1>
						<!-- <div id="sync">sync</div> -->
						<picture class="picture d-flex"> <img src="{{ env('S3URL') }}<?php echo isset($taskinfo['topic_detail']['image'])?$taskinfo['topic_detail']['image']:'';?>" alt="<?php echo isset($taskinfo['topic_detail']['topicname'])?$taskinfo['topic_detail']['topicname']:"";?>" class=" rounded-lg" style="max-width:400px;"> </picture>
					</div>
					<div class="book-navigation col-12 col-md-6 col-lg-7 col-xl-5 parentSidebar">
						<div class="close-course">
							<a href="javascript:void(0);" class="close-course-icon"><img src="{{ asset('public/images/icon-close-course.svg') }}" alt="X" ></a>
						</div>
						<a href="" class="navigation <?php if(isset($taskIdNew) && !empty($taskIdNew)){?> <?php }?>">AIM</a>
						<div class="ieuk-taimmobonly">
						  <div class="course-content course-content-1 bg-white" style="width:100%; height: calc(100% - 4rem); overflow:hidden;  display:none;">
						  	<div class="expand-option-aim">
									<ul class="list-inline">
										<li class="list-inline-item">
											<a href="javascript:void(0);" class="expand-collapse-aim"> <img src="{{ asset('public/images/ic_expand.png') }}" alt="edit" class="img-fluid rotate-expand-icon"> </a>
										</li>
									</ul>
								</div>
								<div><h1 style="font-size: 2rem;">AIM</h1>{!!  $taskinfo['topic_detail']['aim']!!}</div>
							</div>
						</div>
						<?php
							$activeTaskKey = '';
							$task_number   = 1;
							$task_number1  = 1;
							if(!empty($taskinfo['topic_task_list'])) {
								foreach($taskinfo['topic_task_list'] as $taskKey=>$task) {
								?>
								<a href="<?php echo URL('topic/'.$topicId.'/'.$task['_id']);?>"  data-topic_id="{{$task['_id']}}" data-task_id="{{$task['_id']}}" data-task-brd="<?php if( strtolower($task['taskname']) == 'grammar key'){ echo ' '; } else if( strtolower($task['taskname']) == 'grammar practice'){ echo ' '; }else {	echo ' '. $task_number1; $task_number1++; } ?>" class=" navigation-task-sorting navigation <?php if(isset($taskIdNew) && !empty($taskIdNew) && $taskIdNew == $task['_id']){ $activeTaskKey = $taskKey;?>active<?php }?>" data-task-name="<?php echo $task['taskname'];?>" >
									<small>
										<?php
											if(strtolower($task['taskname']) == 'grammar key' OR strtolower($task['taskname']) == 'grammar key 1' OR strtolower($task['taskname']) == 'grammar key 2') {
												echo 'GK';
											}else if(strtolower($task['taskname']) == 'grammar practice' || strtolower($task['taskname']) == 'grammar key: reason, result and purpose' ){
												echo 'GP';
											}
											else if(strtolower($task['taskname']) == 'vocabulary profile'){
                                                echo 'VP';
											}
											else{
												$current_sort = isset($task['sorting'])?$task['sorting']:'-';
												echo 'T'.$task['sorting'];
											}
											$task_number++;
										?>
									</small>
									<p><?php echo $task['taskname'];?></p>

									@if(!empty($taskinfo['progress']))

										<?php
										 	$result1 =0;
										 	$final_progress =0;
											if($taskinfo['progress'][$task['_id']]['gain'] != 0){
												if($taskinfo['progress'][$task['_id']]['total'] != 0){
													$result1 = $taskinfo['progress'][$task['_id']]['gain'] / $taskinfo['progress'][$task['_id']]['total'];
			                                        $result2 = $result1 * 100;
			                                        $final_progress  = number_format($result2, 0);
												}
											}
										?>
										@if(strtolower($task['taskname']) == 'grammar key' OR strtolower($task['taskname']) == 'grammar Key: continuous aspect')
											<div class="progress task_progress">
												<div class="progress-bar" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100" style="width:100%"></div>
											</div>
										@else
											<div class="progress task_progress">
												<div class="progress-bar" role="progressbar" aria-valuenow="" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo $final_progress; ?>%"></div>
											</div>
										@endif
									@endif
									<span>
										<img src="{{ asset('public/images/icon-right-circle.svg') }}" alt="" class="img-fluid">
									</span>
								</a>
						    <?php
                                }
						    }?>
                            <!-------------------------------------->
                            <a href="<?php echo URL('topic_summary/'.$topicId.'/');?>"  data-topic_id="{{$task['_id']}}" target="_blank" class=" navigation-task-sorting navigation">
                                <small>
                                   SM
                                </small>
                                <p>Topic Summary</p>
                                <span>
                                    <img src="{{ asset('public/images/icon-right-circle.svg') }}" alt="" class="img-fluid">
                                </span>
                            </a>
                            <!-------------------------------------->
					</div>
				</div>
			</div>
			<div class="speaking-course d-md-flex flex-wrap col-lg-6">
				<div class="course-content course-content-1 bg-white" style="width:100%; height: calc(100vh - 4rem); overflow:auto;display:none;">
					<div>
						<h1>AIM</h1>{!!  $taskinfo['topic_detail']['aim']!!}
					</div>
				</div>
				<?php
					$class = "";
					$style= "";
					$class1 = "";
					$style1= "";
                    $class="expanded-block";
                    // $style="display:none !important;";
                    // $style1="display:none !important;";
                    $class1="expanded-block";
				?>
				<div class="course-content cc bg-white course-content-2 {{$class}} {{$class1}}">
                    <div class="course-tab">

                        <!-- Fixed Top Header -->
                        <div class="course-tab-fixed-heading d-flex justify-content-center align-items-center" style="position: relative;">
                            <a href="javascript:void(0);" class="expand-chat-support" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%);">
                                <img src="{{ asset('/public/images/task-chat-support.png') }}" alt="Chat Support" style="width:36px;">
                            </a>
                            <div class="course-tab-fixed-footer d-flex flex-wrap align-items-center" style="{{ $style }}">
                                <h1 class="pageheading m-auto">
                                    <span><i class="fa fa-receipt" aria-hidden="true"></i></span> Topic Summary
                                </h1>
                            </div>
                        </div>

                        <!-- Scrollable Content Section -->
                        <div class="row" style="max-height: 70vh; overflow-y: auto; padding: 0 30px;">
                            <div class="col-md-6">
                                <label for="reading_summary" class="form-label mb-1"><strong style="color: #434343;font-size:19px;">What have you learnt from this topic?</strong></label><br>
                                <label for="reading_summary" class="form-label mb-1"><strong style="color: #434343;">Reading</strong></label>
                                <textarea name="reading_summary" id="reading_summary" class="form-control p-2 mb-3" placeholder="Write here..." oninput="textAreaAdjust112(this)" style="resize: none; overflow: hidden;height:100px;background:#F4F5F0;border-radius:13px; max-height: 130px; word-wrap: break-word;" rows="1">{{$summaryData['reading_summary'] ?? ''}}</textarea>
                                </div>
                            <div class="col-md-6 mt-1">
                                <br>
                                <label for="writing_summary" class="form-label mb-1"><strong style="color: #434343;">Writing</strong></label>
                                <textarea name="writing_summary" id="writing_summary" class="form-control p-2 mb-3" placeholder="Write here..." oninput="textAreaAdjust112(this)" style="resize: none; overflow: hidden; height:100px;background:#F4F5F0;border-radius:13px; max-height: 130px; word-wrap: break-word;" rows="1">{{$summaryData['writing_summary'] ?? ''}}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="speaking_summary" class="form-label mb-1"><strong style="color: #434343;">Speaking</strong></label>
                                <textarea name="speaking_summary" id="speaking_summary" class="form-control p-2 mb-3" placeholder="Write here..." oninput="textAreaAdjust112(this)" style="resize: none; overflow: hidden; height:100px;background:#F4F5F0;border-radius:13px; max-height: 130px; word-wrap: break-word;" rows="1">{{$summaryData['speaking_summary'] ?? ''}}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="listening_summary" class="form-label mb-1"><strong style="color: #434343;">Listening</strong></label>
                                <textarea name="listening_summary" id="listening_summary" class="form-control p-2 mb-3" placeholder="Write here..." oninput="textAreaAdjust112(this)" style="resize: none; overflow: hidden; height:100px;background:#F4F5F0;border-radius:13px; max-height: 130px; word-wrap: break-word;" rows="1">{{$summaryData['listening_summary'] ?? ''}}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="vocabulary_summary" class="form-label mb-1"><strong style="color: #434343;">Vocabulary</strong></label>
                                <textarea name="vocabulary_summary" id="vocabulary_summary" class="form-control p-2 mb-3" placeholder="Write here..." oninput="textAreaAdjust112(this)" style="resize: none; overflow: hidden; height:100px;background:#F4F5F0;border-radius:13px; max-height: 130px; word-wrap: break-word;" rows="1">{{$summaryData['vocabulary_summary'] ?? ''}}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="grammar_summary" class="form-label mb-1"><strong style="color: #434343;">Grammar</strong></label>
                                <textarea name="grammar_summary" id="grammar_summary" class="form-control p-2 mb-3" placeholder="Write here..." oninput="textAreaAdjust112(this)" style="resize: none; overflow: hidden; height:100px;background:#F4F5F0;border-radius:13px; max-height: 130px; word-wrap: break-word;" rows="1">{{$summaryData['grammar_summary'] ?? ''}}</textarea>
                            </div>
                            <div class="form-group form-group__verification_error" id="error_message_summary" style="display:none;">
                                <em class="d-flex">
                                    <span class="error-img">
                                        <img src="http://localhost/ieuk/student.imperial/public/images/icon-invalid-code.svg" alt="">
                                    </span>
                                    <span class="error-text_summary">Please fill at least one summary</span>
                                </em>
                            </div>
                            <!-- Save Button -->
                            <div class="col-md-12">
                                <div class="d-flex justify-content-center mt-2">
                                    <button type="button" class="btn btn-primary px-4 py-2 fs-5" id="sav_btn" style="font-weight: 500;">
                                        <i class="fa-regular fa-floppy-disk me-2"></i> Save
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			</div>
		</main>
		<!--topic_tasks_new-->
<style>
.nav-item{
	cursor:pointer;
}
.page-loader-wrapper_upload {
    z-index: 99999999;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: rgba(111,89,89,.4);
    overflow: hidden;
    text-align: center;
}
.page-loader-wrapper_upload .loader_upload {
    position: relative;
    top: calc(50% - 30px);
}
.loading-img-spin_upload {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 150px;
    height: 150px;
    margin: -130px 0 20px -75px;
}
.smallcontent{
	font-size: 25px !important;
	float: left;
	margin-left: 2px;
	padding-left: 2px;
}
.img-fluid{
	cursor: pointer;
}
</style>
<script>
$( document ).ready(function() {
    var coursename = localStorage.getItem('course_name');
    // $('#bred-course').text(coursename)
});
function textAreaAdjust112(el) {
    // Reset the height to calculate the new height
    el.style.height = "1px";
    // Adjust the height to fit the content
    el.style.height = (el.scrollHeight) + "px";
}

</script>
<script>
    $(document).on('click', '#sav_btn', function () {
        const data = {
            reading_summary: $('#reading_summary').val(),
            writing_summary: $('#writing_summary').val(),
            speaking_summary: $('#speaking_summary').val(),
            listening_summary: $('#listening_summary').val(),
            vocabulary_summary: $('#vocabulary_summary').val(),
            grammar_summary: $('#grammar_summary').val(),
            _token: '{{ csrf_token() }}',
            topic_id: "{{$topicId}}"
        };
        if (!data.grammar_summary && !data.writing_summary && !data.speaking_summary && !data.listening_summary && !data.vocabulary_summary && !data.grammar_summary) {
            $('#error_message_summary').show();
            return;
        } else {
            $('#error_message_summary').hide();
        }
        $('.cover-spin').show();
        $.ajax({
            url: '{{ route("topic.summary.save") }}',
            type: 'POST',
            data: data,
            success: function (response) {
                $('.cover-spin').hide();
                if (response.success) {
                    $('#alert_message').hide().html(`
                        <div class="custom-alert-success" role="alert">
                            ${response.message}
                        </div>
                    `).fadeIn();

                    setTimeout(() => {
                        $('#alert_message').fadeOut('slow');
                    }, 4000);
                } else {
                    alert('something went wrong');
                }
            },
            error: function (xhr) {
                $('.cover-spin').hide();
                console.error(xhr);
                alert('Error saving summary. Please try again.');
            }
        });
    });
    setTimeout(function(){
		$('.flash-message').fadeOut()
	},5000)
</script>

@endsection
