<p><strong>{!! $practise['title'] !!}</strong></p>
<?php
	$exploded_question  = array();
  	$user_ans = "";
  	$answerExists = false;
  	// dump($practise);
  	if(isset($practise['user_answer']) && !empty($practise['user_answer'])){
		$answerExists = true;
		if(!empty($practise['is_roleplay']) && $practise['is_roleplay']==1 && $practise['type'] !='speaking_multiple'){
			$answers = $practise['user_answer'];
			$new_answer = array_values(array_filter($answers,
					function($item) {
					  return strpos($item, '##') === false;
					}));
			$practise['user_answer'] = $new_answer;
		}
	}

	$data[$practise['id']] = array();
	$data[$practise['id']]['isRolePlayPractice'] = (!empty($practise['is_roleplay']) &&  $practise['is_roleplay']==1)?1:0;
	$data[$practise['id']]['typeofdependingpractice'] = !empty($practise['typeofdependingpractice']) ? $practise['typeofdependingpractice'] : "";
	$data[$practise['id']]['setFullViewFromPreviousPractice'] = !empty($practise['depending_practise_details']['dependant_practise_id']) ? $practise['depending_practise_details']['dependant_practise_id']:"";
	$data[$practise['id']]['dependant_practise_topic_id'] = !empty($practise['depending_practise_details']['dependant_practise_topic_id']) ? $practise['depending_practise_details']['dependant_practise_topic_id']:"";
	$data[$practise['id']]['dependant_practise_task_id'] = !empty($practise['depending_practise_details']['dependant_practise_task_id']) ? $practise['depending_practise_details']['dependant_practise_task_id']:"";
	$data[$practise['id']]['dependant_practise_question_type'] = !empty($practise['depending_practise_details']['question_type']) ? $practise['depending_practise_details']['question_type']:"";
	$data[$practise['id']]['dependentpractice_ans'] = !empty($practise['dependingpractise_answer'])?1:0;
	$data[$practise['id']]['is_dependent'] = !empty($practise['is_dependent']) ? 1 : 0;

	if(isset($practise['typeofdependingpractice']) && $practise['typeofdependingpractice'] == "set_full_view_gen_que_double"){
		$data[$practise['id']]['setFullViewFromPreviousPractice'] = !empty($practise['depending_practise_details']['independant_practise']['practise_details']['practise_id']) ? $practise['depending_practise_details']['independant_practise']['practise_details']['practise_id']:"";
	}
	// print_r($data);
	$style="";
	//dd($practise['depending_practise_details']);
	if(isset($practise['is_dependent']) && !empty($practise['is_dependent']) && $practise['is_dependent'] == 1 && !empty($practise['dependingpractiseid']) ){
  		$depend =explode("_",$practise['dependingpractiseid']);
		  $style= "display:none";
?>
		<div id="dependant_pr_{{$practise['id']}}" style="margin-top:15px; border: 2px dashed gray; border-radius: 12px; display:none">
			<p style="margin: 15px;">In order to do this task you need to have completed
			<strong>Practice {{$depend[2]}} <?php if($depend[3] == 1){echo "A";} if($depend[3] == 2){echo "B";}if($depend[3] == 3){echo "C";}if($depend[3] == 4){echo "D";}if($depend[3] == 5){echo "E";} if($depend[3] == 6){echo "F";} ?>. </strong> Please complete this first.</p>
		</div>
<?php
  	} else {
		if(!empty($practise['question'])){
			if($practise['id'] != '170791738165ccc0457efcc' && $practise['id'] != '170740322665c4e7da87782' && $practise['id'] != '170902645665ddac983531d'){
			     $exploded_question = explode(PHP_EOL,$practise['question']);
			}else{
				$tapScriptDiscription = "";
				if(str_contains($practise['question'],'#%')){
				        $mainData=explode('#!',$practise['question']);
				        $tapScript=explode('#%',$mainData[0]);
				        $tapscriptTitle= $tapScript[0];
				        $tapScript1=explode('/t',$tapScript[1]);
				        $tapScriptDiscription=$tapScript1[0];
				        $practise['question'] ='';
				}
			}
		}
	}
?>
<link rel="stylesheet" href="https://cdn.plyr.io/3.5.6/plyr.css">

@if($practise['id'] == '170791738165ccc0457efcc' || $practise['id'] == '170740322665c4e7da87782' || $practise['id'] == '170902645665ddac983531d')
<div class="modal fade add-summary-modal" id="tapscriptmodal_1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 150000;">
	<div class="modal-dialog modal-xl">
	    <div class="modal-content">
	        <div class="modal-header">
	            <h4 class="modal-title">&nbsp;</h4>
	            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                <span aria-hidden="true">&times;</span>
	            </button>
	        </div>
	        <div class="modal-body vocabulary-body">
	            {!! $tapScriptDiscription !!}
	        </div>
	        <div class="modal-footer justify-content-center">
	            <button type="button" class="btn btn-cancel" data-dismiss="modal">Close</button>
	        </div>
	    </div>
	</div>
</div>
@endif
<div class="previous_practice_answer_exists_{{$practise['id']}}" style="{{$style}}">
	@if($data[$practise['id']]['typeofdependingpractice']=='set_full_view_hide_show')
		<div class="two-click d-flex flex-wrap justify-content-center mb-4 w-100">
			<a href="javascript:;" class="btn btn-dark selected_option_hide_show">Show View</a>
		</div>
	@endif
	@php
    $allowedIds = [
        '16675428056364af1501af7',
        '1667991439636b878faad33',
        '170681626365bbf307b1185',
        '170714161665c0e9f0d1e9b',
        '170716890565c1548900f31',
        '170731402965c38b6dc13ab',
        '170783736865cb87b84b9e4'
    ];
    @endphp

    @if(in_array($practise['id'], $allowedIds))
	  @if(isset($practise['dependingpractise_answer']))
	    <div class="form-slider p-0 mb-4">
            <div class="component-control-box focus">
                <span class="textarea form-control form-control-textarea set_full_view_main stringProper text-left stringProperNew test_1" role="textbox" placeholder="Write here..." onpaste="return false;">{{$practise['dependingpractise_answer'][0] ?? ''}}</span>
                <input type="hidden" name="writeingBox" value="test">
            </div>
        </div>
	  @endif
	@endif
	@if(!empty($practise['is_roleplay']) && $practise['is_roleplay']==1)
		@include('practice.speaking_multiple_listening_roleplay')
	@else
		<div class="showPreviousPractice_{{$data[$practise['id']]['setFullViewFromPreviousPractice']}}" id="previousSetfullview">
		 </div>
		 <br><br>
		<form class="form_{{$practise['id']}}">

			<input type="hidden" class="topic_id" name="topic_id" value="{{$topicId}}">
			<input type="hidden" class="task_id" name="task_id" value="{{$taskId}}">
			<input type="hidden" class="is_save" name="is_save" value="">
			<input type="hidden" class="practice_type" name="practice_type" value="{{$practise['type']}}">
			<input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">
			@if(isset($tapscriptTitle) && !empty($tapscriptTitle) &&  ($practise['id'] == '170791738165ccc0457efcc' || $practise['id'] == '170740322665c4e7da87782' || $practise['id'] == '170902645665ddac983531d'))
            <div class="text-center mb-4">
                <a id="" href="#!" class="btn btn-dark modalbtn" data-modalid='1' >
                    {{ $tapscriptTitle }}
                </a>
            </div>
	        @endif
			<?php
			if(isset($practise['is_dependent']) && !empty($practise['is_dependent']) && $practise['is_dependent'] == true && isset($practise['dependingpractiseid'])){
				$depend =explode("_",$practise['dependingpractiseid']);
			?>
				<input type="hidden" class="depend_task_id" name="depend_task_id" value="{{$depend[0]}}">
				<input type="hidden" class="depend_practise_id" name="depend_practise_id" value="{{$depend[1]}}">
			<?php } ?>
			@if($practise['type'] == "speaking_multiple_listening")
				@include('practice.common.audio_player')
			@endif
			<?php
				$answerExists = false;
				if(!empty($practise['question'])){
					if($practise['type']=='speaking_multiple'){
						if($practise['id'] == "170133370565684ac92036b"  || $practise['id'] == "170133858865685ddcf3777"  || $practise['id'] == "170133947765686155462be"|| $practise['id'] == "1701353664656898c09271a"|| $practise['id'] == "1701266935656745f7bf3ed"|| $practise['id'] == "1704289241659563d9bfae2"|| $practise['id'] == "170669436265ba16da1ce18"|| $practise['id'] == "170672040665ba7c9652198"|| $practise['id'] == "170686894165bcc0cdc13b3"|| $practise['id'] == "170712734665c0b232f3b5f"|| $practise['id'] == "170714135165c0e8e76ac70"|| $practise['id'] == "170715029665c10bd887743"|| $practise['id'] == "170729750565c34ae105fd7"|| $practise['id'] == "170729836765c34e3f06a86"|| $practise['id'] == "170740220865c4e3e0a70f7"|| $practise['id'] == "170749118065c63f6c3c982"|| $practise['id'] == "170749118065c63f6c3c982"|| $practise['id'] == "170799458665cdedda9fa3c"|| $practise['id'] == "170801578365ce40a74daa6"|| $practise['id'] == "170801666865ce441c678d9"|| $practise['id'] == "170802442765ce626b7f406"|| $practise['id'] == "170807584065cf2b40c3c31"|| $practise['id'] == "170793114565ccf60960777"|| $practise['id'] == "170784636365cbaadb5732a"|| $practise['id'] == "170835583565d370fb4b702"|| $practise['id'] == "170869850165d8ab85a695d"|| $practise['id'] == "170870127665d8b65c952cf" || $practise['id'] == "170792843865cceb769efbf" ){
							$exploded_question  =  explode(PHP_EOL, $practise['question']);
						}else{
							$exploded_question  =  explode(' @@', $practise['question']);
						}
					} elseif($practise['type']=='speaking_multiple_listening') {
						$exploded_question  =  explode(PHP_EOL, $practise['question']);
					}
				}

				if($practise['id'] == "170133370565684ac92036b" || $practise['id'] == "170133858865685ddcf3777" || $practise['id'] == "170133947765686155462be"|| $practise['id'] == "1701353664656898c09271a"|| $practise['id'] == "1701266935656745f7bf3ed"|| $practise['id'] == "1704289241659563d9bfae2"|| $practise['id'] == "170669436265ba16da1ce18"|| $practise['id'] == "170672040665ba7c9652198"|| $practise['id'] == "170686894165bcc0cdc13b3"|| $practise['id'] == "170712734665c0b232f3b5f"|| $practise['id'] == "170714135165c0e8e76ac70"|| $practise['id'] == "170715029665c10bd887743"|| $practise['id'] == "170729750565c34ae105fd7"|| $practise['id'] == "170729836765c34e3f06a86"|| $practise['id'] == "170740220865c4e3e0a70f7"|| $practise['id'] == "170749118065c63f6c3c982"|| $practise['id'] == "170799458665cdedda9fa3c"|| $practise['id'] == "170801578365ce40a74daa6"|| $practise['id'] == "170801666865ce441c678d9"|| $practise['id'] == "170802442765ce626b7f406"|| $practise['id'] == "170807584065cf2b40c3c31"|| $practise['id'] == "170793114565ccf60960777"|| $practise['id'] == "170784636365cbaadb5732a"|| $practise['id'] == "170835583565d370fb4b702"|| $practise['id'] == "170869850165d8ab85a695d"|| $practise['id'] == "170870127665d8b65c952cf"|| $practise['id'] == "170895922065dca5f4dc6ed" || $practise['id'] == "170792843865cceb769efbf"){
					$array = array_filter($exploded_question, function($value) {
					    return $value !== "\r";
					});
					$array= array_values($array);
					$exploded_question = $array;
				}


				if(!empty($practise['typeofdependingpractice']) && $practise['typeofdependingpractice']=='get_answers_generate_quetions') {
					?>
					<script>
						$(document).ready(function() {
							$('#previousSetfullview').css("display",'none');
						});
					</script>
					<?php
                    if(!empty($practise['depending_practise_details']))
                    {
						if($practise['depending_practise_details']['question_type'] =='speaking_multiple' || $practise['depending_practise_details']['question_type'] =='writing_at_end' || $practise['depending_practise_details']['question_type'] == 'writing_at_end_up'){
							if( !empty( $practise['dependingpractise_answer'][0] ) && is_array($practise['dependingpractise_answer'][0])){
								$exploded_question  =  $practise['dependingpractise_answer'][0];
							}
						}
						else if( $practise['depending_practise_details']['question_type']=='single_tick' ){
							if( !empty( $practise['dependingpractise_answer'][0] ) && is_array($practise['dependingpractise_answer'][0])){

								$exploded_question = array();
								foreach($practise['dependingpractise_answer'][0] as $key => $value){
									if(!empty($value['checked']) && $value['checked']==1){
										array_push($exploded_question,$value['name']);
									}
								}
							}
				    	}
				    }
				}

				if(!empty($practise['typeofdependingpractice']) && $practise['typeofdependingpractice']=='get_questions_and_answers') {
					if($practise['type']=='speaking_multiple'){
						// echo '<pre>'; print_r($practise);
						if(isset($practise['depending_practise_details']['question_type']) && !empty($practise['depending_practise_details']['question_type']) && $practise['depending_practise_details']['question_type'] == "reading_total_blanks_edit" && isset($practise['dependingpractise_answer'])&& !empty($practise['dependingpractise_answer'])){
							$questions  =  explode(PHP_EOL, $practise['depending_practise_details']['question']);
							$userAnswer = explode(';',$practise['dependingpractise_answer'][0]);
							// echo '<pre>'; print_r($userAnswer);
							$c = 0;
							foreach($questions as $key => $value)
                            {
									if(trim($userAnswer[$key]) != ''){


                                            if(str_contains($value,'@@')){
                                                $value= str_replace("<br>"," ",$value);
                                        //  $value = str_replace('<br>', '', $value);
                                         $exploded_question[] = preg_replace_callback('/@@/',
                                                    function ($m) use (&$key, &$c, &$userAnswer) {
                                                        $ans= !empty($userAnswer[$key])?trim($userAnswer[$key]):"";
                                                        $str = $ans;
                                                        $c++;
                                                        return $str;
                                                    }, $value);
											}
										}

							}
						}elseif( !empty( $practise['depending_practise_details']['question'] ) ){
							$exploded_question  =  explode(PHP_EOL, $practise['depending_practise_details']['question']);

						}
					}
				}
				if(isset($practise['typeofdependingpractice']) && !empty($practise['typeofdependingpractice']) && $practise['typeofdependingpractice']=='set_full_view_gen_que_double'){
					if($practise['type']=='speaking_multiple'){
						if( isset($practise['dependingpractise_answer']['0']) && !empty($practise['dependingpractise_answer']['0']) ){
							if(is_array($practise['dependingpractise_answer']['0'])){
								$exploded_question  = array_filter($practise['dependingpractise_answer']['0']);
							}else{

								$exploded_question[]  = $practise['dependingpractise_answer']['0'];
							}


						}
					}
				}
				if(isset($practise['typeofdependingpractice']) && !empty($practise['typeofdependingpractice']) && $practise['typeofdependingpractice']=='get_questions_and_answers' && $practise['depending_practise_details']['question_type'] == 'multi_choice_question_multiple'){
					if($practise['type']=='speaking_multiple'){

						if(isset($practise['dependingpractise_answer']['0']) && !empty($practise['dependingpractise_answer']['0']) ){

							if(is_array($practise['dependingpractise_answer']['0'])){
								$dependQuestion= explode(PHP_EOL,$practise['depending_practise_details']['question']);

								$exploded_question=[];
								foreach($practise['dependingpractise_answer']['0'] as $key => $value ){

									if(!empty($value['ans'])){
										$exploded_question[]= $dependQuestion[$key].' : '.$value['ans'];
									}

								}

							}

						}
					}
				}
				if(isset($practise['user_answer']) && !empty($practise['user_answer'])){
					$answerExists = true;
				}

			?>
			<?php
			// echo '<pre>'; print_r($exploded_question); echo '</pre>';
			?>

			@if(!empty($exploded_question))
			  @if(empty($practise['dependingpractiseid']))
                @foreach($exploded_question as $key => $value)
					@if(!empty($value))
						<div class="multiple-choice1">
							<?php
								$temp = str_replace("<div>", "", $value);
								$temp = str_replace("</div>", "", $temp);
								$temp = str_replace("!#", "", $temp);
							?>
							@if($practise['id'] == "170793114565ccf60960777" || $practise['id'] == "170784636365cbaadb5732a" )
								<p class="mb-0" style="white-space: pre-line;"><?php echo $temp; ?></p>
							@else
								<p class="mb-0"><?php echo $temp; ?></p>
							@endif
							@if(!str_contains($value,'!#'))
								@include('practice.common.audio_record_div',['q'=> $key])
							@endif
						</div>
						<input type="hidden" class="deleted_audio_{{$practise['id']}}_{{$key}}" name="text_ans[{{$key}}][audio_deleted]" value="0">
						<input type="hidden" name="text_ans[{{$key}}][path]" class="audio_path{{$key}}">
					@endif
				@endforeach
			  @else
			    @php
			      $audioIndex = 0;
			    @endphp
				@foreach($exploded_question as $key => $value)
					@if(!empty($value))
						<div class="multiple-choice1">
							<?php
								$temp = str_replace("<div>", "", $value);
								$temp = str_replace("</div>", "", $temp);
								$temp = str_replace("!#", "", $temp);
							?>
							<p class="mb-0"><?php echo $temp; ?></p>
							@if(!str_contains($value,'!#'))
								@include('practice.common.audio_record_div',['key'=> $audioIndex])
								@php
								 $audioIndex++;
								@endphp
							@endif
						</div>
						<input type="hidden" class="deleted_audio_{{$practise['id']}}_{{$audioIndex - 1}}" name="text_ans[{{$audioIndex - 1}}][audio_deleted]" value="0">
						<input type="hidden" name="text_ans[{{$audioIndex - 1}}][path]" class="audio_path{{$audioIndex - 1}}">
					@endif
				@endforeach
			  @endif
			@else

				@if(empty($practise['dependingpractiseid']))
					<div class="multiple-choice1">
						  @include('practice.common.audio_record_div')
					</div>
					<input type="hidden" class="deleted_audio_{{$practise['id']}}_0" name="text_ans[0][audio_deleted]" value="0">
					<input type="hidden" name="text_ans[0][path]" class="audio_path0">
				@else
					@if(empty($data[$practise['id']]['setFullViewFromPreviousPractice']))
						@if(!empty($practise['dependingpractise_answer'][0]) && is_array($practise['dependingpractise_answer'][0]))

							@foreach($practise['dependingpractise_answer'][0] as $key => $value)
								@if(!empty($value))
									<input type="hidden" class="deleted_audio_{{$practise['id']}}_{{$key}}_0" name="text_ans[{{$key}}][audio_deleted]" value="0">
									<div class="multiple-choice1">
										<p class="mb-0">{!! $value !!}</p>
										@include('practice.common.audio_record_div',['q'=> $value])
									</div>
									<input type="hidden" name="text_ans[{{$key}}][path]" class="audio_path{{$key}}">
								@endif
							@endforeach
						@elseif(!empty($practise['dependingpractise_answer'][0]) )
							<div class="multiple-choice2">
								@if(empty( $data[$practise['id']]['setFullViewFromPreviousPractice'] ))
									<p class="mb-0">{!!$practise['dependingpractise_answer'][0]!!}</p>
								@endif
								@include('practice.common.audio_record_div',['q'=> $practise['dependingpractise_answer'][0]])
							</div>
							<input type="hidden" name="text_ans[0][path]" class="audio_path0">
						@else
							@if(!empty($practise['dependingpractise_answer']))

								<div class="multiple-choice3">
									@if(empty($data[$practise['id']]['setFullViewFromPreviousPractice'] ))
										<p class="mb-0">{!!isset($practise['dependingpractise_answer'])?$practise['dependingpractise_answer']:""!!}</p>
									@endif
									@include('practice.common.audio_record_div',['q'=> $practise['dependingpractise_answer']])
								</div>
								<input type="hidden" name="text_ans[0][path]" class="audio_path0">
							@endif
						@endif
					@else
						<div class="multiple-choice4">
							@include('practice.common.audio_record_div')
						</div>
						<input type="hidden" class="deleted_audio_{{$practise['id']}}_0" name="text_ans[0][audio_deleted]" value="0">
						<input type="hidden" name="text_ans[0][path]" class="audio_path0">
					@endif
				@endif
			@endif
			<div class="alert alert-success" role="alert" style="display:none"></div>
			<div class="alert alert-danger" role="alert" style="display:none"></div>
			<ul class="list-inline list-buttons">
				<li class="list-inline-item"><button type="button" class="save_btn btn btn-primary submitBtn_{{$practise['id']}}" data-pid="{{$practise['id']}}"
								data-toggle="modal" data-is_save="0" data-target="#exitmodal">Save</button>
				</li>
				<li class="list-inline-item"><button type="button"
								class="submit_btn btn btn-primary submitBtn submitBtn_{{$practise['id']}}" data-pid="{{$practise['id']}}" data-is_save="1">Submit</button>
				</li>
			</ul>
		</form>
			@if(isset($practise["markingmethod"]) && $practise["markingmethod"] == "student_self_marking")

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
		@endif
</div>
<script src="{{asset('public/js/audio-recorder/WebAudioRecorder.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5media/1.1.8/html5media.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/plyr/3.5.6/plyr.min.js"></script>

<script>
	var sorting             = "{{ isset($topic_tasks_new)?$topic_tasks_new:$topic_tasks[0]['sorting'] }}";
    var courseType 			= "<?php echo $CourseDetails; ?>";
    var courseType 			= courseType.split("-");
    var level               = courseType[1];
    var courseType 			= courseType[0];
    var feedbackPopup       = true;

    if(level == "ELEMENTARY"){
	    if(courseType == "AES" && sorting == 14){
	        var facilityFeedback  = true;
	    	var courseFeedback    = false;
	    }else{
	        var facilityFeedback    = false;
	        var courseFeedback      = true;
	    }
    }else if(level == "ADVANCED"){
        if(courseType == "AES" && sorting == 4){
            var facilityFeedback    = true;
            var courseFeedback      = false;
        }

    }else if(level == "INTERMEDIATE"){
        if(courseType == "AES" && sorting == 5){
            var facilityFeedback    = false;
            var courseFeedback      = true;
        }
    }

	if(data1==undefined ){
		var data1=[];
	}
 	var token = $('meta[name=csrf-token]').attr('content');
	var upload_url = "{{url('upload-audio')}}";
	var workerDirPath = "{{asset('public/js/audio-recorder/')}}";
	data1["{{$practise['id']}}"]= {"dependentpractice_ans": "{{$data[$practise['id']]['dependentpractice_ans']}}" };
	data1["{{$practise['id']}}"]["isRolePlayPractice"] = "{{$data[$practise['id']]['isRolePlayPractice']}}"
	data1["{{$practise['id']}}"]["is_dependent"] = "{{$data[$practise['id']]['is_dependent']}}";
	if(data1["{{$practise['id']}}"]["is_dependent"]==1){

		if(data1["{{$practise['id']}}"]["dependentpractice_ans"]==0 ){
			$(".previous_practice_answer_exists_{{$practise['id']}}").hide();
			$("#dependant_pr_{{$practise['id']}}").show();
		} else {
			$(".previous_practice_answer_exists_{{$practise['id']}}").show();
			$("#dependant_pr_{{$practise['id']}}").hide();
		}
	}

</script>

@if(!empty($practise['is_roleplay']) && $practise['is_roleplay']==1 && $practise['type']=="speaking_multiple_listening")
	<script>

		$(document).on('click',".submitBtn_{{$practise['id']}}" ,function() {
			if($(this).attr('data-is_save') == '1'){
		      $(this).closest('.active').find('.msg').fadeOut();
		    }else{
		      $(this).closest('.active').find('.msg').fadeIn();
		    }
			$(".submitBtn_{{$practise['id']}}").attr('disabled','disabled');
			var is_save = $(this).attr('data-is_save');
			$('.is_save:hidden').val(is_save);

			$.ajax({
				url: "{{url('save-speaking-multiple-listening')}}",
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				type: 'POST',
				data: $(".form_{{$practise['id']}}").serialize(),
				success: function (data) {
					$(".submitBtn_{{$practise['id']}}").removeAttr('disabled');

					if(data.success){
						$('.form_{{$practise["id"]}}').find('.alert-danger').hide();
						$('.form_{{$practise["id"]}}').find('.alert-success').show().html(data.message).fadeOut(8000);
					} else {
						$('.form_{{$practise["id"]}}').find('.alert-success').hide();
						$('.form_{{$practise["id"]}}').find('.alert-danger').show().html(data.message).fadeOut(8000);
					}
				}
			});
		});
	</script>
@endif

@if(!empty($practise['is_dependent']) && $practise['is_dependent']==1 && $data[$practise['id']]['isRolePlayPractice']==0 && $practise['typeofdependingpractice']!='get_answers_generate_quetions' )
<script>
	data1["{{$practise['id']}}"]["typeofdependingpractice"] = "{{ $data[$practise['id']]['typeofdependingpractice'] }}";
	data1["{{$practise['id']}}"]["dependant_practise_question_type"]  = "{{ $data[$practise['id']]['dependant_practise_question_type'] }}";
	if(data1["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_hide_show" || data1["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_parentextra" || data1["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_gen_que_double" || data1["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_zero_parentextra_get_questions_and_answers" || data1["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_zero" || data1["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_get_ans" || data1["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view") {
	  	if(data1["{{$practise['id']}}"]["typeofdependingpractice"] == "set_full_view_gen_que_double"){
			data1["{{$practise['id']}}"]["dependant_practise_task_id"] = "{{isset($practise['depending_practise_details']['independant_practise']['practise_details']['task_id'])?$practise['depending_practise_details']['independant_practise']['practise_details']['task_id']:''}}";
			data1["{{$practise['id']}}"]["dependant_practise_id"] = "{{ isset($practise['depending_practise_details']['independant_practise']['practise_details']['practise_id']) ? $practise['depending_practise_details']['independant_practise']['practise_details']['practise_id'] :''}}";
		}else{
		   data1["{{$practise['id']}}"]["dependant_practise_task_id"] = "{{$data[$practise['id']]['dependant_practise_task_id'] }}";
		   data1["{{$practise['id']}}"]["dependant_practise_id"] = "{{ $data[$practise['id']]['setFullViewFromPreviousPractice'] }}";
		}
		var practiID  = "{{$practise['id']}}";
		$(function () {
			$('.cover-spin').fadeIn();
		});
		if(practiID!="170543150565a6d1d146507" && practiID!="170662864465b91624775a2" && practiID!="170687213465bccd460c510" && practiID!="170801457965ce3bf3a9955" && practiID!="170904852065de02c893b2e"){
			$(function () {
				$('.cover-spin').fadeOut();
			});
		}
		if(practiID=="1668506992637365707d8b1"){
			if(data1["{{$practise['id']}}"]['dependentpractice_ans'] == 1){
				$(function () {
					$('.cover-spin').fadeIn();
				});
			}
		}

		if(data1["{{$practise['id']}}"]["dependant_practise_task_id"] == "{{request()->segment(3)}}"){
			// IF DEPENDENT PRACTICE BELONGS TO SAME TASK THEN USE BELOW CODE.
			if(data1["{{$practise['id']}}"]["dependant_practise_id"] !=""  ){

				setTimeout(function(){
					$('.cover-spin').fadeIn();
				}, 1000,data1 )
				setTimeout(function(){
					var currentpid = "{{$practise['id']}}";
					if("{{ $practise['id'] }}" == "170687893165bce7d376803"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170688048165bcede1b480c').html();
					}else if("{{ $practise['id'] }}" == "166245858763171adb7b59e"){
                        var html = $(document)
                            .find('.course-tab-content')
                            .find('.save_writing_at_end_up_form_166245849963171a8319cc9')
                            .html();

                        var $temp = $('<div>').html(html);

                        $temp.find('.main-answer')
                            .attr('contenteditable', 'false')
                            .addClass('disabled');

                        data1["{{$practise['id']}}"]["prevHTML"] = $temp.html();
                    }else if("{{ $practise['id'] }}" == "1662704407631adb177ed9e"){
                        var html = $(document)
                            .find('.course-tab-content')
                            .find('#abc-' + data1["{{$practise['id']}}"]["dependant_practise_id"])
                            .find('.writing_at_end_form_1662704279631ada973401d')
                            .html();

                        var $temp = $('<div>').html(html);

                        $temp.find('.main-answer')
                            .attr('contenteditable', 'false')
                            .addClass('disabled');

                        data1["{{$practise['id']}}"]["prevHTML"] = $temp.html();
                    }else if("{{ $practise['id'] }}" == "175697868168b95df93d179"){
						// data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.writing_at_end_form_164465782062077c9c33b72').html();
                        var html = $(document)
                            .find('.course-tab-content')
                            .find('#abc-' + data1["{{$practise['id']}}"]["dependant_practise_id"])
                            .find('.writing_at_end_form_164465782062077c9c33b72')
                            .html();

                        var $temp = $('<div>').html(html);

                        $temp.find('.main-answer')
                            .attr('contenteditable', 'false')
                            .addClass('disabled');

                        data1["{{$practise['id']}}"]["prevHTML"] = $temp.html();

					}
					else if("{{ $practise['id'] }}" == "1662793172631c35d4df393"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('.save_set_in_order_vertical_listening_form_1662792996631c35248e63b').html();
					}
					else if("{{ $practise['id'] }}" == "1662124508631201dc0743b"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('.save_underline_text_form_1662124267631200eb4b287').html();
					}
                    else if("{{ $practise['id'] }}" == "1661422009630749b933807"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('.save_underline_text_form_1661421925630749651eca7').html();
					}
                    else if("{{ $practise['id'] }}" == "170687213465bccd460c510"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.previous_practice_answer_exists_170687085065bcc84234932').html();
					}
                    else if("{{ $practise['id'] }}" == "170801452465ce3bbcbe3fe"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('#image_reading_total_blanks_170801446665ce3b82a4772').html();
					}else if("{{ $practise['id'] }}" == "166003734662f228e283674"){
                        data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('#reading-no-blanks_form-166003731162f228bff1361').html();

                    }else if("{{ $practise['id'] }}" == "170801704065ce4590a5aa7"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('#reading-no-blanks_form-170801693165ce45238c5b9').html();
					}else if("{{ $practise['id'] }}" == "16624692246317446895b8f"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.reading-no-blanks_form_16624689676317436748403').html();
					}else if("{{ $practise['id'] }}" == "170802442765ce626b7f406"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('#image_reading_total_blanks_170802425165ce61bb37d32').html();
					}else if("{{ $practise['id'] }}" == "170802577665ce67b07b0dd"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170802575065ce67961611d').html();
					}else if("{{ $practise['id'] }}" == "170749239865c6442e1c2dd"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.writing_at_end_form_170749235665c64404d1383').html();
					}
                    else if("{{ $practise['id'] }}" == "170807584065cf2b40c3c31"){

						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170807577965cf2b0320cbc').html();
					}else if("{{ $practise['id'] }}" == "170835672765d37477d3a1a"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_underline_text_form_170835669365d374552fa6c').html();
					}else if("{{ $practise['id'] }}" == "170662864465b91624775a2"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170662860765b915ff5de6a').html();
					}else if("{{ $practise['id'] }}" == "170870339565d8bea3d17fe"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170870333765d8be690f051').html();
					}else if("{{ $practise['id'] }}" == "170870348765d8beff1a1c1"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170870345165d8bedb0844e').html();
					}else if("{{ $practise['id'] }}" == "170870401865d8c112596e6"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170870397165d8c0e3f1ae0').html();
					}else if("{{ $practise['id'] }}" == "170894732265dc777ae3455"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170894729065dc775a41724').html();
					}else if("{{ $practise['id'] }}" == "170894899665dc7e043711b"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170894896265dc7de274dc2').html();
					}else if("{{ $practise['id'] }}" == "170895088965dc8569750f6"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170895084765dc853f1a7ad').html();
					}else if("{{ $practise['id'] }}" == "170895365965dc903be7ed0"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.writing_at_end_form_170895362665dc901aac27c').html();
					}else if("{{ $practise['id'] }}" == "170903062565ddbce19b11e"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170903048265ddbc52e20b4').html();
					}else if("{{ $practise['id'] }}" == "170904086365dde4df310c5"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170904083865dde4c6f2924').html();
					}else if("{{ $practise['id'] }}" == "170912417765df2a51a0685"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('#reading-no-blanks_form-170912410165df2a05d2ee0').html();
					}else if("{{ $practise['id'] }}" == "170911529965df07a357a8e"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.writing_edit_form_170911527265df078870131').html();
					}else if("{{ $practise['id'] }}" == "170911250665defcbaa7cc9"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170911247465defc9a834c0').html();
					}else if("{{ $practise['id'] }}" == "170911065665def58095f62"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170911052365def4fb43efb').html();
					}else if("{{ $practise['id'] }}" == "170904879965de03df806d1"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('#blank_table_form_170904876365de03bb59829').html();
					}else if("{{ $practise['id'] }}" == "170671004065ba5418dc2a3"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170670996465ba53ccb52fb').html();
					}else if("{{ $practise['id'] }}" == "170920326865e05f447648c"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170920323865e05f26a7f84').html();
					}else if("{{ $practise['id'] }}" == "170921049965e07b8389450"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170921047965e07b6f18f0c').html();
					}else if("{{ $practise['id'] }}" == "170921594865e090cc8e113"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170921592065e090b0c73ef').html();
					}else if("{{ $practise['id'] }}" == "170921783665e0982c7a2af"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170921780765e0980fa2f14').html();
					}else if("{{ $practise['id'] }}" == "170733753465c3e73ebf46a"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170733743665c3e6dc32b47').html();
					}else if("{{ $practise['id'] }}" == "170687893165bce7d376803" || "{{ $practise['id'] }}" == "170733791465c3e8ba044f0"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_'+data1["{{$practise['id']}}"]["dependant_practise_id"]).html();
					}else if("{{ $practise['id'] }}" == "170687213465bccd460c510" || "{{ $practise['id'] }}" == "170733728665c3e646b9609"){
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.previous_practice_answer_exists_'+data1["{{$practise['id']}}"]["dependant_practise_id"]).html();
					}
					else if("{{ $practise['id'] }}" == "170733154665c3cfdae720b"){
                       data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.save_writing_at_end_up_form_170733149765c3cfa98d2b5').html();
					}
					else if("{{ $practise['id'] }}" == "1668506992637365707d8b1"){
                       data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.save_write_at_end_up_listening_form_1668506845637364dd93d62').html();
					}
					else if("{{ $practise['id'] }}" == "170911052365def4fb43efb"){
                       data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('#reading-no-blanks_form-170911047465def4ca8be9e').html();
					}
					else if("{{ $practise['id'] }}" == "16989359936543b4b9c3b92"){
						 data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.writing_at_end_form_'+data1["{{$practise['id']}}"]["dependant_practise_id"]).html();
					}
					else if("{{ $practise['id'] }}" == "170541418965a68e2d890d1"){
						 data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('#reading-no-blanks_form-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).html();
					}
					else if("{{ $practise['id'] }}" == "170669378665ba149a8a7e4"){
						 data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('#reading-no-blanks_form-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).html();
                        }
                    else if("{{ $practise['id'] }}" == "170722637265c2350483849"){
                            data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.save_writing_at_end_up_form_'+data1["{{$practise['id']}}"]["dependant_practise_id"]).html();
                    }
                    else if("{{ $practise['id'] }}" == "170792478165ccdd2dd4a52"){
                            data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('#reading-no-blanks_form-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).html();
                    }
                    else if("{{ $practise['id'] }}" == "166074215462fcea0a756aa"){
                            data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.save_true_false_speaking_form').html();
                    }
                    else if("{{ $practise['id'] }}" == "170748295765c61f4d4e89a"){
                            data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.component-control-box').attr("disabled",true).html();
                    }
                    else{
						data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form').html();
					}
					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).html(data1["{{$practise['id']}}"]["prevHTML"]);

					if("{{ $practise['id'] }}" == "170687213465bccd460c510" || "{{ $practise['id'] }}" == "170802577665ce67b07b0dd" || "{{ $practise['id'] }}" == "170662864465b91624775a2" || "{{ $practise['id'] }}" == "170870348765d8beff1a1c1" || "{{ $practise['id'] }}" == "170870401865d8c112596e6"|| "{{ $practise['id'] }}" == "170894732265dc777ae3455"|| "{{ $practise['id'] }}" == "170895088965dc8569750f6"|| "{{ $practise['id'] }}" == "170895365965dc903be7ed0"|| "{{ $practise['id'] }}" == "170903062565ddbce19b11e"|| "{{ $practise['id'] }}" == "170904086365dde4df310c5"|| "{{ $practise['id'] }}" == "170912417765df2a51a0685"|| "{{ $practise['id'] }}" == "170911529965df07a357a8e"|| "{{ $practise['id'] }}" == "170911250665defcbaa7cc9"|| "{{ $practise['id'] }}" == "170911065665def58095f62"|| "{{ $practise['id'] }}" == "170904879965de03df806d1"|| "{{ $practise['id'] }}" == "170671004065ba5418dc2a3"|| "{{ $practise['id'] }}" == "170920326865e05f447648c"|| "{{ $practise['id'] }}" == "170921049965e07b8389450"|| "{{ $practise['id'] }}" == "170921594865e090cc8e113"|| "{{ $practise['id'] }}" == "170921783665e0982c7a2af"|| "{{ $practise['id'] }}" == "170733753465c3e73ebf46a"  || "{{ $practise['id'] }}" == "170733154665c3cfdae720b" || "{{ $practise['id'] }}" == "170733728665c3e646b9609" || "{{ $practise['id'] }}" == "16989359936543b4b9c3b92" || "{{ $practise['id'] }}" == "16624692246317446895b8f"){

						$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.textarea').removeAttr('contenteditable');

						if("{{ $practise['id'] }}" == "170911065665def58095f62"){
							$('.showPreviousPractice_170911052365def4fb43efb').find('fieldset').remove();
						}
						// if("{{ $practise['id'] }}" == "16989359936543b4b9c3b92"){
						// 	$('.previous_practice_answer_exists_16989359426543b4862706f').show();
						// 	$('.previous_practice_answer_exists_16989359426543b4862706f').find('fieldset').remove();
						// }
					}

					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).css('pointer-events','none');
					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('ul.list-buttons').remove();
					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.alert').remove();
					if(currentpid != '16666924116357b53b63246'){
				       	 $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.match-answer').hide();
					}
					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.spandata').attr("contenteditable","false")
					if( data1["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view"){
						if(data1["{{$practise['id']}}"]["dependant_practise_question_type"] == "speaking_writing_up" && data1["{{$practise['id']}}"]["typeofdependingpractice"] == "set_full_view" ){
							$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
						}
						if(data1["{{$practise['id']}}"]["dependant_practise_question_type"] == "reading_total_blanks_edit") {
							$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form-slider').remove();
						}
					}
					if( data1["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view_remove_zero"){
						if(data1["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_speaking_up" || data1["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_up_speaking_up"){
							$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
						}
					}
					if(data1["{{$practise['id']}}"]["dependant_practise_id"] == "16666234696356a7ed13f21" ) {
					     $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset .deleteRecordingButton').remove();
					     $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset .audio__controls').remove();
					     $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset .animated__mic__icon').remove();
					     $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset .countdown').remove();
					}
					if("{{ $practise['id'] }}" == "170807584065cf2b40c3c31"){

						$('.showPreviousPractice_170807577965cf2b0320cbc').find('.match-answer').fadeIn();
					}
					$('.cover-spin').fadeOut();
				}, 4000,data1 )
			}
		} else {

			var baseUrl = "{{url('/')}}";
			var pid = "{{$practise['id']}}";
			data1["{{$practise['id']}}"]["dependant_practise_topic_id"] = "{{ $data[$practise['id']]['dependant_practise_topic_id'] }}";
		    data1["{{$practise['id']}}"]["dependentURL"] = baseUrl+'/topic/'+data1["{{$practise['id']}}"]["dependant_practise_topic_id"]+'/'+data1["{{$practise['id']}}"]["dependant_practise_task_id"]+'?n='+data1["{{$practise['id']}}"]["dependant_practise_id"];
		    if(pid == "170904852065de02c893b2e"){
		    	$('.cover-spin').fadeIn();
			}
			setTimeout(function(){
				$.get(data1["{{$practise['id']}}"]["dependentURL"],  //
				function (dataHTML, textStatus, jqXHR) {  // success callback
					data1["{{$practise['id']}}"]["prevHTML"] = $(dataHTML).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('form').html();
					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).html(data1["{{$practise['id']}}"]["prevHTML"]);
					// remove audio player


					if("{{ $practise['id'] }}" == "170904852065de02c893b2e" ){
						$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.textarea').removeAttr('contenteditable');
					}

					if(pid == "15554957925cb6fb704d7df"){
						if(data1["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view_remove_zero" ){
							$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.audio-player').remove();
						}
					}
					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).css('pointer-events','none');
					if(pid !== '15567380715cc9f01738ad4'){
					  $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('ul.list-buttons, .alert, input:hidden').remove();
					}else{
				    	$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('ul.list-buttons').remove();
				    }
					$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.spandata').attr("contenteditable",false);
					if(data1["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view_remove_zero"){
						if(data1["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_speaking_up") {
							$(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
						}
					}
					$('.cover-spin').fadeOut();

				});
			}, 4000,data1 )
		}
	}
</script>
@endif

@if(empty($practise['is_roleplay']) || $practise['is_roleplay']==0)
<script>
	$(document).on('click',".submitBtn_{{$practise['id']}}" ,function() {
			if($(this).attr('data-is_save') == '1'){
		      $(this).closest('.active').find('.msg').fadeOut();
		    }else{
		      $(this).closest('.active').find('.msg').fadeIn();
		    }
		var reviewPopup = '{!!$reviewPopup!!}';
    	var markingmethod = '<?php echo isset($practise["markingmethod"])?$practise["markingmethod"]:""; ?>';
            if(markingmethod =="student_self_marking"){
                if($(this).attr('data-is_save') == '1'){
					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('#practise_div').html("");
                    var fullView= $(".form_{{$practise['id']}}").html();

                    var AllAudio = new Array();
                    var checkAudioAva = new Array();
					$('.multiple-choice1').each(function(){
						// alert($(this).find('fieldset').html());

						if(typeof($(this).find(".practice_audio").children().attr("src")) !="undefined"){

							if($(this).find(".practice_audio").children().attr("src").indexOf("sample-audio.mp3") !== -1){
								checkAudioAva.push("false");
								AllAudio.push($(this).find('fieldset').html()+"<input type='hidden' value = 'sample-audio.mp3' ")
							}else{
								checkAudioAva.push("true");
								AllAudio.push($(this).find(".practice_audio").children().attr("src"))
							}
						}
					});

					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('#practise_div').append(fullView);
					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.delete-icon').remove();
					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").modal('toggle');
					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.list-buttons').css("display","none");
					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.alert').css("display","none !important");

					var tempInc = 0;
					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.main-audio-record-div').each(function(){
						$(this).parent().prepend("<div class='append_"+tempInc+" myclass audio-player ' data="+tempInc+"></div>")
						tempInc++;
					})
					$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.main-audio-record-div').each(function(){
						$(this).remove()
					})
					// new code
					setTimeout(function(){

					$('.form_{{$practise['id']}} .delete-icon').each(function(){
						if($(this).is(":visible") === true){

							$(this).closest('.main-audio-record-div').find('.audioplayer-playpause').css("display","flex");
						}
					});
					},1000)
					// end
					// var tempInc = 0;
					$.each(AllAudio,function(k,v){
						var audioTemp 	= ' <audio preload="auto" controls class="practice_audio answer_audio-{{$practise['id']}}-'+k+'">\
								              <source src="'+v+'" type="audio/mp3">\
								          </audio>';
						var disableIcon = "";
						if(checkAudioAva[k] ==="true"){
							$('.append_'+k).append(audioTemp)
							disableIcon =false;
							Audioplay("{{$practise['id']}}",k,disableIcon);
							$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}} .append_"+k+" .plyr").css("width","310px");
						}else{
							disableIcon =true;
							$('.append_'+k).append(v)
							$("#selfMarking_{{isset($practise['id'])?$practise['id']:''}} .append_"+k ).css("pointer-events","none");
						}
					});
				}
            }
            if($(this).attr('data-is_save') == '1' && reviewPopup == true && markingmethod !='student_self_marking'){
                $("#reviewModal_{{$practise['id']}}").modal('toggle');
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

			$(".submitBtn_{{$practise['id']}}").attr('disabled','disabled');
			if($(this).attr('data-is_save') == '1'){

		      $(this).closest('.active').find('.msg').fadeOut();
		    }else{
		      $(this).closest('.active').find('.msg').fadeIn();

		    }
			var is_save = $(this).attr('data-is_save');
			$('.is_save:hidden').val(is_save);
			$.ajax({
					url: "{{url('save-speaking-multiple-listening')}}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: 'POST',
					data: $(".form_{{$practise['id']}}").serialize(),
					success: function (data) {
						$(".submitBtn_{{$practise['id']}}").removeAttr('disabled');
							if(data.success){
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
												// //window.location.href=baseUrl+'/topic/'+topic_id+'/'+task_id+'?n='+dependentPractiseId
											////$('#abc-'+dependentPractiseId+'-tab').trigger('click');
										} else {
											// //$('.nav-link.active').parent().next().find('a').trigger('click');
										}
									},2000);
									// =========================== START : TO SHOW NEXT PRACTICE AFTER SUBMIT ========================//
								}
								// var fullView= $(".form_{{$practise['id']}}").clone(true);
								// $(".form_{{$practise['id']}}").after(fullView);

								$('.form_{{$practise["id"]}}').find('.alert-danger').hide();
								$('.form_{{$practise["id"]}}').find('.alert-success').show().html(data.message).fadeOut(8000);
							} else {
								$('.form_{{$practise["id"]}}').find('.alert-success').hide();
								$('.form_{{$practise["id"]}}').find('.alert-danger').show().html(data.message).fadeOut(8000);
							}
					}
			});
	});
</script>
@endif
@if($data[$practise['id']]['typeofdependingpractice']=='set_full_view_hide_show')
<script>
	$("#previousSetfullview").hide();
	$(".selected_option_hide_show").click(function () {
		// alert();
		var text = $(this).text();
		$(this).text(
				text == "Hide View" ? "Show View" : "Hide View"

			);

		$("#previousSetfullview").toggle();
	});

</script>
@endif
@if($practise['id'] == '170791738165ccc0457efcc' || $practise['id'] == '170740322665c4e7da87782' || $practise['id'] == '170902645665ddac983531d')
<script type="text/javascript">
$('.modalbtn').on('click', function(e){
    e.preventDefault();
    var modalid = $(this).data('modalid');
    $('#tapscriptmodal_'+modalid).modal('show');
    return false;
});
</script>
@endif
<style type="text/css">
	.myclass{
		position: relative;
	    display: flex;
	    align-items: center;
	    margin-bottom: 2rem;
	}
</style>
<!--- Static Condition for beginner ges topic 09 task 8 AB-->
@if(isset($_GET['n']))
 @if($_GET['n'] == "1629890534612627e6028cd")
    <style type="text/css">
     #abc-1629890534612627e6028cd
     {
         display: block  !important;
     }
     #abc-1629890480612627b01e67d
     {
         display: none;
     }
    </style>
 @endif
@endif
<!--- Static Condition for beginner ges topic 21 task 8 AB-->
@if($practise['id'] == "16656578776347ec15c9b8b")
<style type="text/css">
	.record_16656578776347ec15c9b8b .plyr__controls
	{
		display: none !important;
	}
</style>
@endif
@if($practise['id'] == "170895922065dca5f4dc6ed")
<style type="text/css">
	.record_170895922065dca5f4dc6ed .plyr__controls
	{
		display: none !important;
	}
</style>
@endif


<!--- Static Condition for beginner ges topic 09 task 8 AB-->
@if(isset($_GET['n']))
 @if($_GET['n'] == "16666234996356a80b34528")
    <style type="text/css">
     #abc-16666234266356a7c2ed325
     {
         display: none;
     }
     #abc-16666234696356a7ed13f21
     {
     	display: none;
     }
    </style>
 @endif
@endif
@if(isset($_GET['n']))
 @if($_GET['n'] == "16666235386356a8327e126")
    <style type="text/css">
     #abc-16666234266356a7c2ed325
     {
         display: none;
     }
     #abc-16666234696356a7ed13f21
     {
     	display: none;
     }
     #abc-16666234996356a80b34528
     {
     	display: none;
     }
    </style>
 @endif
@endif


<!------------------------------------------------------------->
