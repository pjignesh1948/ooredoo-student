<div class="table-container" id="check_dependency_{{$practise['id']}}">
     <form class="save_two_blank_table_form" id="blank_table_form_<?php echo $practise['id'];?>">
	     @if(in_array($practise['type'], [
		    "one_blank_table_speaking_up",
		    "two_blank_table_speaking_up",
		    "three_blank_table_speaking_up",
		    "four_blank_table_speaking_up",
		    "five_blank_table_speaking_up",
		    "six_blank_table_speaking_up",
		    "seven_blank_table_speaking_up",
		    "eight_blank_table_speaking_up",
		    "nine_blank_table_speaking_up",
		    "ten_blank_table_speaking_up",
		    "one_table_option_speaking_up",
		    "two_table_option_speaking_up",
		    "three_table_option_speaking_up",
		    "four_table_option_speaking_up",
		    "five_table_option_speaking_up",
		    "six_table_option_speaking_up",
		    "seven_table_option_speaking_up",
		    "eight_table_option_speaking_up",
		    "nine_table_option_speaking_up",
		    "ten_table_option_speaking_up"
		]))
		    @include('practice.common.audio_record_div',['key'=>0])
		    @php $speakingPractise = true; @endphp
		@endif
		@php
		  $questionString = explode("\r\n", $practise['question']);
		  $question = explode("@@",$questionString[0]);
		@endphp
         <input type="hidden" class="topic_id" name="topic_id" value="{{$topicId}}">
	     <input type="hidden" class="task_id" name="task_id" value="{{$taskId}}">
	     <input type="hidden" class="is_save" name="is_save" value="">
	     <input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">
	     <input type="hidden" class="deleted_audio_{{$practise['id']}}_0" name="three_blank_table_speaking_up_new" value="0">
		 <div class="table-container mb-4 text-center">
			<div class="table m-auto">
				@if(isset($practise['dependingpractise_answer'][0][0]))
				    @foreach($practise['dependingpractise_answer'][0][0] as $key => $value)
				        @if($key == 0)
						<div class="table-heading thead-dark d-flex justify-content-between">
							<div class="d-flex justify-content-center align-items-center th w-50">{{ $question[0] ?? '' }}</div>
							<div style="display:none">
								<textarea name="col[]">{{ $question[0] ?? '' }}</textarea>
								<input type="hidden" name="true_false[]" value="false">
							</div>
						    <div class="d-flex justify-content-center align-items-center th w-50">{{ $question[1] ?? '' }}</div>
						    <div style="display:none">
								<textarea name="col[]">{{ $question[1] ?? '' }}</textarea>
								<input type="hidden" name="true_false[]" value="false">
							</div>
						    <div class="d-flex justify-content-center align-items-center th w-50">{{ $question[2] ?? '' }}</div>
						    <div style="display:none">
								<textarea name="col[]">{{ $question[2] ?? '' }}</textarea>
								<input type="hidden" name="true_false[]" value="false">
							</div>
					    </div>
					    @else
						<div class="table-row thead-dark d-flex justify-content-between">
							<div class="d-flex justify-content-center align-items-center  border-left td w-50 td-textarea">
								<span class="textarea form-control form-control-textarea" onpaste="return false;">{{ $value['col_1'] ?? '' }}</span>
								<div style="display:none">
									<textarea name="col[]">{{ $value['col_1'] ?? '' }}</textarea>
									<input type="hidden" name="true_false[]" value="false">
								</div>
							</div>
							<div class="d-flex justify-content-center align-items-center  border-left td w-50 td-textarea">
								<span class="textarea form-control form-control-textarea" onpaste="return false;">{{ $value['col_2'] ?? '' }}</span>
								<div style="display:none">
									<textarea name="col[]">{{ $value['col_2'] ?? '' }}</textarea>
									<input type="hidden" name="true_false[]" value="false">
								</div>
							</div>
							<div class="d-flex justify-content-center align-items-center border-left td w-50 td-textarea focus">						
								<span class="textarea form-control form-control-textarea" role="textbox" contenteditable="" placeholder="Write here..." onpaste="return false;">{{ $practise['user_answer'][0]['text_ans'][0][$key]['col_3'] ?? '' }}</span>
								<div style="display:none">
									<textarea name="col[]">{{ $practise['user_answer'][0]['text_ans'][0][$key]['col_3'] ?? '' }}</textarea>
									<input type="hidden" name="true_false[]" value="true">
								</div>
							</div>
					    </div>
					    @endif
				    @endforeach
			    @endif
			</div>
		 </div>
		 @if($practise["markingmethod"] == "student_self_marking")
			    @include('practice.common.student_self_marking')
		 @endif
		 @php
			    $lastPractice=end($practises);
		 @endphp
		 @if($lastPractice['id'] == $practise['id'])
			    @include('practice.common.review-popup')
			    @php
			        $reviewPopup=true;
			    @endphp
		 @else
			    @php
			        $reviewPopup=false;
			    @endphp
		 @endif
		 <?php $speakingPractise = true;?>
         <?php if($speakingPractise){?>
				<input type="hidden" name="speaking_one" value="true" />
				
				<input type="hidden" class="deleted_audio_{{$practise['id']}}_0" name="three_blank_table_speaking_up_new" value="0">
        <?php }?>
                <div class="alert alert-success" role="alert" style="display:none"></div>
				<div class="alert alert-danger" role="alert" style="display:none"></div>
	       		<input type="button" class="save_btn blankTableBtn_dependacy_{{$practise["id"]}} btn btn-primary" value="Save" data-is_save="0">
	        	<input type="button" class="submit_btn blankTableBtn_dependacy_{{$practise["id"]}} btn btn-primary" value="Submit" data-is_save="1">
				<input type="hidden" name="table_type" value="3" />
     </form>
</div>
@if(empty($practise['dependingpractise_answer']))
<script type="text/javascript">
	$("#dependant_pr_{{$practise['id']}}").css('display','block');
	$("#check_dependency_{{$practise['id']}}").css('display', 'none');
</script>
@endif

<script type="text/javascript">
	$(document).on('click','.blankTableBtn_dependacy_{{$practise["id"]}}' ,function() {        
		if($(this).attr('data-is_save') == '1'){
            $(this).closest('.active').find('.msg').fadeOut();
        }else{
            $(this).closest('.active').find('.msg').fadeIn();
        } 
	  	$('.blankTableBtn_dependacy_{{$practise["id"]}}').attr('disabled','disabled');
	  	var is_save = $(this).attr('data-is_save');
	  	$('.is_save:hidden').val(is_save);

		$("span.textarea.form-control").each(function(){
			var currentVal = $(this).text();
			$(this).next().find("textarea").val(currentVal);
		});

	  	$.ajax({
	      	url: '<?php echo URL('save-blank-table-dependancy-three-blank-table-speaking-up-new'); ?>',
	      	headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
	      	type: 'POST',
	      	data: $('#blank_table_form_<?php echo $practise['id'];?>').serialize(),
	        success: function (data) {
	        	$('.blankTableBtn_dependacy_{{$practise["id"]}}').removeAttr('disabled');
				if(data.success) {
					if(is_save=="1"){
						// =========================== START : TO SHOW NEXT PRACTICE AFTER SUBMIT ========================//
						setTimeout(function(){
								$('.alert-success').hide();
							var isNextTaskDependent =  $('.nav-link.active').parent().next().find('a').attr('data-dependent');
							if( isNextTaskDependent == 1 ){
								var dependentPractiseId =  $('.nav-link.active').parent().next().find('a').attr('data-id');
								var baseUrl = "{{url('/')}}";
								var topic_id = "{{request()->segment(2)}}";
								var task_id = "{{request()->segment(3)}}";
							} else {
								 //$('.nav-link.active').parent().next().find('a').trigger('click');
							}
						},2000);
						// =========================== START : TO SHOW NEXT PRACTICE AFTER SUBMIT ========================//
					}
					$('.alert-danger').hide();
					$('.alert-success').show().html(data.message).fadeOut(8000);
				}else{
					$('.alert-success').hide();
					$('.alert-danger').show().html(data.message).fadeOut(8000);
				}
	        }
	  	});
	});
</script>
<script type="text/javascript">
$(".blank_textarea").keypress(
  function(event){
    if (event.which == '13') {
      event.preventDefault();
    }
});
$(".two_blank_table_up_writing_at_end_up_textarea").keypress(
  function(event){
    if (event.which == '13') {
      event.preventDefault();
    }
});

function setTextareaContent() {
	$("span.textarea.form-control").each(function(){
		var currentVal = $(this).html();
		$(this).next().find("textarea").val(currentVal);
	})
}

function Audioplay(pid,inc,flagForAudio){
	var supportsAudio = !!document.createElement('audio').canPlayType;
	if (supportsAudio) {
		var i;
		var player = new Plyr(".modal .answer_audio-{{$practise['id']}}-"+inc, {
			controls: [
				'play',
				'progress',
				'current-time'
			]
		}); 
	}
}
</script>