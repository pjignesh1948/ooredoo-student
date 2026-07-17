@extends('layouts.app')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="filter d-block d-md-none">
	<a href="javascript:void(0)" class="btn btn-sm btn-light open-filter filterbtn">
		<span class="mobonly"><img src="{{asset('public/images/filter-options-mobile.png')}}" alt="" class="img-fluid" width="24px"></span>
	</a>
</div>
<aside class="filter-sidebar">
	<div class="heading d-flex flex-wrap justify-content-between">
		<h5><i class="fa fa-filter"></i> Filter</h5>
		<a href="javascript:void(0);" class="close-filter">
			<img src="{{asset('public/images/icon-close-filter-white.svg')}}" alt="" class="img-fluid" width="15px" style="margin-top: -2px;">
		</a>
	</div>
	<div class="filter-body">
		<div class="row">
			<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 partA">
				<div class="dropdown-div mt-3">
					<div class="class-dropdown mb-2">
						<span class="sidefilter-heading d-block">Select Course</span>
						<select class="custom-select2-dropdown-nosearch course_dropdown" id="course_dropdown" style="min-width: 300px;">
							<option value="">select course</option>
							@foreach($array_data as $data)
							<option value="{{$data['course_name']}}">{{$data['course_name']}}</option>
							@endforeach
						</select>
					</div>
				</div>
			</div>

			<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 partC">
				<a href="javascript:void(0);" class="opneAddModel btn btn-classic d-none d-md-block text-left"><i class="fa fa-plus" aria-hidden="true"></i> Teacher Feedback</a>
				<a href="javascript:void(0);" class="opneAddModel-ieukmob btn btn-classic d-md-none"><i class="fa fa-plus" aria-hidden="true"></i> Teacher Feedback</a>
			</div>

			@if($instration)
				@if(empty($instration['getdocument'] OR $instration['getvideo']))
				@else
				<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 filter-bottom">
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
</aside>

<!-- instruction popup -->
<div class="modal fade" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><i class="fas fa-file-alt"></i> Instruction</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_video">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body text-center">
				<div id="datas"></div>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-cancel" data-dismiss="modal" id="close_video">Close</button>
			</div>
		</div>
	</div>
</div>
<!-- end instruction video -->

<main class="dashboard">
	<div class="container-fluid">
		<div class="row">
			@include('common.sidebar')
			<section class="main col-sm-12">
				@include('profile.menu')
				<div class="p-3">
					<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
						<div class="row justify-content-center">
							<div class="col-12 col-sm-6 col-md-6 col-lg-8 col-xl-8"></div>
							<div class="col-8 col-sm-5 col-md-6 col-lg-4 col-xl-4">
								<div class="row">
									<div class="col-sm-12 col-md-9 col-lg-9 col-xl-10 common-search">
										<div class="search-form">
											<div class="form-group mb-0">
												<input type="search search_box" class="form-control form-control-lg search_work_record newsearch" placeholder="Search" id="" aria-label="Search">
												<span class="icon-search">
													<img src="https://teacher.englishapp.uk/public/teacher/images/icon-search-pink.svg" alt="Search" class="img-fluid">
												</span>
											</div>
										</div>
									</div>
									<div class="col-sm-12 col-md-3 col-lg-3 col-xl-2">
										<div class="filter">
											<a href="javascript:void(0)" class="btn btn-sm btn-light open-filter filterbtn">
												<img src="{{asset('public/images/filter-options-default.png')}}" alt="" class="img-fluid deskonly" width="20px">
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="main__content main__content_full ieuk-fdbk px-3">
					<?php 
						$feedbacks = array_reverse($feedbacks);
						$sessionAll = Session::all();

					?>
					@if(count($feedbacksdata['course_feedback'])!=0 || count($feedbacksdata['teacher_feedback'])!=0 )
					<div class="tab-content" id="pills-tabContent">
						<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							<table id="example" class="table ilp-table ieukfbk-tbl ieuktable-sline">
								<thead class="thead-dark">
									<tr>
										<th scope="col" width="24%">Feedback Type</th>
										<th scope="col" width="20%">Course/Teacher</th>
										<th scope="col" width="16%">Action</th>
									</tr>
								</thead>
								<tbody>
									@foreach ($feedbacksdata['course_feedback'] as $feedback)
									<tr>
									    <td>{{ $feedback['title']??'' }}</td>
									    <td>{{ $feedback['course_name'] ?? '-' }}</td>
									    <td>
									    	@if($feedback['status'])
										        <a href="#" class="allfeedbackQuestionView"
										           data-type="course"
										           data-title="{{ $feedback['title']??'' }}"
										           data-feedback="{{ $feedback['_id'] }}"
										           data-course="{{ $feedback['course_id'] }}"
										           data-legend="{{ $feedback['legend'] ?? '' }}"
										           data-toggle="modal" data-target="#feedbackModal">
										            <img src="{{ asset('public/images/icon-small-eye.png') }}" alt="" class="img-fluid" width="26px">
										        </a>
									        @else
										        <a href="#" class="allfeedbackQuestion"
										           data-type="course"
										           data-title="{{ $feedback['title']??'' }}"
										           data-feedback="{{ $feedback['_id'] }}"
										           data-course="{{ $feedback['course_id'] }}"
										           data-legend="{{ $feedback['legend'] ?? '' }}"
										           data-questions='@json($feedback['questions'])'
										           data-toggle="modal" data-target="#feedbackModal">
										            <img src="{{ asset('public/images/icon-add-ilp.svg') }}" alt="" class="img-fluid" width="26px">
										        </a>
									        @endif
									    </td>
									</tr>
									@endforeach

									@foreach ($feedbacksdata['teacher_feedback'] as $feedbackdata)
										<tr>
										    <td>{{ 'Teacher feedback' }}</td>
										    <td>{{ $feedbackdata['teacher_name'] ?? '' }}</td>
										    <td>
										        @if($feedbackdata['status'])
											        <a href="#" class="allfeedbackQuestionView"
											           data-type="teacher"
											           data-title="{{ $feedbackdata['title']??'Teacher Feedback' }}"
											           data-feedback="{{ $feedbackdata['_id'] }}"
											           data-teacher="{{ $feedbackdata['teacher_id'] }}"
											           data-legend="{{ $feedbackdata['legend'] ?? '' }}"
											           data-toggle="modal" data-target="#feedbackModal">
											            <img src="{{ asset('public/images/icon-small-eye.png') }}" alt="" class="img-fluid" width="26px">
											        </a>
										        @else
											        <a href="#" class="allfeedbackQuestion"
											           data-type="teacher"
											           data-title="{{ $feedbackdata['title']??'Teacher Feedback' }}"
											           data-feedback="{{ $feedbackdata['_id'] }}"
											           data-teacher="{{ $feedbackdata['teacher_id'] }}"
											           data-legend="{{ $feedbackdata['legend'] ?? '' }}"
											           data-questions='@json($feedbackdata['questions'])'
											           data-toggle="modal" data-target="#feedbackModal">
											            <img src="{{ asset('public/images/icon-add-ilp.svg') }}" alt="" class="img-fluid" width="26px">
											        </a>
										        @endif
										    </td>
										</tr>
									@endforeach
									
								</tbody>
							</table>
						</div>
					</div>
					@else
					<div class=" w-100 norecorddata">
	                    <div class="main__content" id="image_class" style="display: block;">
	                        <div class="row text-center">
	                            <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
	                                <img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
	                                <p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
	                            </div>
	                        </div>
	                    </div>
	                </div>
					@endif
				</div>
			</section>
		</div>
	</div>
</main>
<div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form id="dynamicFeedbackForm" class="w-100" method="post">
        	@csrf
			<input type="hidden" id="fb_feedback_id"  name="feedback_id"    value="">
			<input type="hidden" id="fb_student_id"   name="student_id"     value="{{ $student_id ?? '' }}">
			<input type="hidden" id="fb_teacher_id"   name="teacher_id"     value="{{ $teacher_id ?? '' }}">
			<input type="hidden" id="fb_fr_code"      name="franchise_code" value="{{ $franchise_code ?? '' }}">
			<input type="hidden" id="fb_fr_id"        name="franchise_id"   value="{{ $franchise_id ?? '' }}">
            <div class="modal-content">
                <div class="modal-header bb-none flex-wrap">
                    <div class="modal-header-top d-flex flex-wrap justify-content-center align-items-center w-100 mb-4">
                        <h4 class="modal-title" id="feedbackModalTitle">Feedback Form</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <img src="{{ asset('public/images/icon-close-modal.svg') }}" alt="Close" class="img-fluid">
                        </button>
                    </div>
                </div>
                <div id="feedbackModalBody"></div>
                <div class="modal-footer bt-none justify-content-center">
                    <button type="button" class="btn btn-primary hide-button" data-dismiss="modal">Skip</button>
                    <button type="submit" class="btn btn-primary hide-button">Add</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
/* VIEW (read-only) */
$(document).on('click', '.allfeedbackQuestionView', function (e) {
 	e.preventDefault();

	const title       = $(this).data('title') || 'Feedback';
	const feedbackId  = $(this).data('feedback') || '';
	const teacher     = $(this).data('teacher') || '';
	const course      = $(this).data('course') || '';
	const legends     = String($(this).data('legend') || '').split(';').map(l => l.trim()).filter(Boolean);

	$('#feedbackModalTitle').text(title);
	$('#fb_feedback_id').val(feedbackId);

	$.ajax({
	    url: "{{ route('feedback.submitted') }}",
	    method: "GET",
	    data: { feedback_id: feedbackId, teacher_id: teacher, course_id: course },
	    headers: { 'X-CSRF-TOKEN': "{!! csrf_token() !!}" },
	    success: function(res){
		  const answers = (res && res.data && Array.isArray(res.data.feedback_answers))
		    ? res.data.feedback_answers
		    : [];

		  let html  = '<div class="modal-table modal-table-border mb-4 d-flex flex-wrap">';
		  html     += '<table class="table mb-0"><thead><tr><th class="bt-none">Question</th>';
		  legends.forEach(l => { html += `<th class="text-center bt-none border-left">${l}</th>`; });
		  html += '</tr></thead><tbody>';

		  if (!answers.length) {
		    html += `<tr><td colspan="${legends.length+1}" class="text-center">No questions found.</td></tr>`;
		  } else {
		    answers.forEach(function(row, i){
		      const qid   = row._id || row.question_id || '';
		      const qtext = row.question || '';
		      const opt   = row.option ? String(row.option) : null;
		      const extra = row.extra_text || row.text || '';

		      if ((row.type && row.type.toLowerCase()==='text') || /comments/i.test(qtext)) {
		      	html += `<tr><th scope="row">${qtext}</th><td colspan="${legends.length}">
		      	          <textarea class="form-control form-control-sm" disabled>${extra}</textarea>
		      	         </td></tr>`;
		      } else {
			      html += `<tr data-qid="${qid}">
			                 <th scope="row">${qtext}</th>`;
			      legends.forEach((l, idx) => {
			      	const rid = `v_${i}_${idx+1}`;
			      	const checked = (opt === String(idx+1)) ? 'checked' : '';
			      	html += `<td class="text-center border-left">
			      	          <div class="custom-control custom-radio">
			      	            <input type="radio" class="custom-control-input" id="${rid}"
			      	                   name="v_ans_${i}" value="${idx+1}" ${checked} disabled>
			      	            <label class="custom-control-label" for="${rid}"></label>
			      	          </div></td>`;
			      });
			      html += `</tr>`;
		      }
		    });
		  }

		  html += '</tbody></table></div>';
		  $('#feedbackModalBody').html(html);
		  $('#feedbackModal').modal('show');
		  $('.hide-button').fadeOut();
		},
	    error: function(){
	      $('#feedbackModalBody').html('<div class="p-3 text-danger">Unable to load feedback.</div>');
	      $('#feedbackModal').modal('show');
	    }
	});
});

/* ADD (fill-in) */
(function($){
  const ENDPOINT = "{{ url('add_feedback_forms_entry') }}";

  $(document).on('submit', '#dynamicFeedbackForm', function(e){
    e.preventDefault();

    const $form = $(this);
    const $submitBtn = $form.find('button[type="submit"]');
    $submitBtn.prop('disabled', true);

    const payload = {
      feedback_id : $('#fb_feedback_id').val() || null,
      teacher_id  : $('#fb_teacher_id').val() || null,
      questions   : []
    };

    $('#feedbackModalBody tbody tr').each(function(i, trEl){
	  const $tr = $(trEl);
	  const qid = $tr.data('qid') || null;
	  if (!qid) return;

	  if ($tr.find('textarea').length) {
	  	const note = $tr.find('textarea').val() || '';
	  	payload.questions.push({ question_id: String(qid), option:null, extra_text: note });
	  } else {
	  	const opt  = $tr.find('input[type="radio"]:checked').val() || null;
	  	payload.questions.push({ question_id: String(qid), option: opt, extra_text: '' });
	  }
	});

    if (!payload.feedback_id) {
      $submitBtn.prop('disabled', false);
      Swal.fire('Missing Data','feedback_id is required','warning');
      return;
    }

    $.ajax({
      url: ENDPOINT,
      method: 'POST',
      data: JSON.stringify(payload),
      contentType: 'application/json; charset=utf-8',
      dataType: 'json',
      headers: { 'X-CSRF-TOKEN': "{!! csrf_token() !!}" },
      success: function(res){
        // handle nested structure
        const ok  = !!(res.success || (res.data && res.data.success));
        const msg = (res.message || (res.data && res.data.message)) || 'Feedback saved.';

        Swal.fire({
          icon: ok ? 'success' : 'error',
          title: ok ? 'Saved' : 'Error',
          text: msg
        }).then(() => { if(ok) location.reload(); });
      },
      error: function(xhr){
        let msg = 'Server error';
        if (xhr.responseJSON && (xhr.responseJSON.message || (xhr.responseJSON.data && xhr.responseJSON.data.message))) {
          msg = xhr.responseJSON.message || xhr.responseJSON.data.message;
        }
        Swal.fire({icon:'error', title:'Error', text: msg});
      },
      complete: function(){ $submitBtn.prop('disabled', false); }
    });
  });
})(jQuery);

/* OPEN ADD form */
$(document).on('click', '.allfeedbackQuestion', function (e) {
    e.preventDefault();

    const title     = $(this).data('title') || 'Feedback';
    const questions = $(this).data('questions') || [];
    const legends   = String($(this).data('legend') || '').split(';').map(l => l.trim()).filter(Boolean);

    $('#feedbackModalTitle').text(title);
    $('#fb_feedback_id').val($(this).data('feedback'));
    $('#fb_teacher_id').val($(this).data('teacher')||'');

    let html  = '<div class="modal-table modal-table-border mb-4 d-flex flex-wrap">';
    html     += '<table class="table mb-0"><thead><tr><th class="bt-none">Question</th>';
    legends.forEach(l => { html += `<th class="text-center bt-none border-left">${l}</th>`; });
    html += '</tr></thead><tbody>';

    questions.forEach(function (q, i) {
	  const isText = (q.type && q.type.toLowerCase()==='text') || /comments/i.test(q.question||'');
	  if (isText) {
	  	html += `<tr data-qid="${q._id}">
	  	         <th scope="row">${q.question}</th>
	  	         <td colspan="${legends.length}">
	  	           <textarea class="form-control form-control-sm" placeholder="Write here..."></textarea>
	  	         </td></tr>`;
	  } else {
		  html += `<tr data-qid="${q._id}">
		           <input type="hidden" name="user_answer[${i}][question_id]" value="${q._id}">
		           <th scope="row">${q.question}</th>`;
		  legends.forEach((l, idx) => {
		  	const id = `q${i}_${idx+1}`;
		  	html += `<td class="text-center border-left">
		  	          <div class="custom-control custom-radio">
		  	            <input type="radio" class="custom-control-input" id="${id}" name="user_answer[${i}][selection]" value="${idx+1}">
		  	            <label class="custom-control-label" for="${id}"></label>
		  	          </div></td>`;
		  });
		  html += `</tr>`;
	  }
	});

    html += '</tbody></table></div>';
    $('#feedbackModalBody').html(html);
    $('#feedbackModal').modal('show');
    $('.hide-button').fadeIn();
});
</script>
@endsection