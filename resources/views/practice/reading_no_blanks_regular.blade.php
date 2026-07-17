<?php
    if($practise['id'] == '170792475365ccdd11624f4'){
        $depend =explode("_",$practise['dependingpractiseid']);
    ?>

        <input type="hidden" class="depend_task_id" name="depend_task_id" value="{{$depend[0]}}">
        <input type="hidden" class="depend_practise_id" name="depend_practise_id" value="{{$depend[1]}}">
        <div id="dependant_pr_{{$practise['id']}}" style="display:none; border: 2px dashed gray; border-radius: 12px;">
            <p style="margin: 15px;">In order to do this task you need to have completed <strong>Practice  <?php if($depend[3] == 1){echo "A";} if($depend[3] == 2){echo "B";}if($depend[3] == 3){echo "C";}if($depend[3] == 4){echo "D";}if($depend[3] == 5){echo "E";} if($depend[3] == 6){echo "F";} ?>. </strong> Please complete this first.</p>
        </div>
        <?php
}
if(!isset($practise['dependingpractiseid'])) {

	$ans = [];
	if(isset($practise['user_answer'])){
		$ans = explode(";",$practise['user_answer'][0]);
	}else{
		if(isset($practise['options'])){
		    foreach($practise['options'] as $data) {
		    	if(isset($data[0]))
		    	{
		    	   array_push($ans,$data[0]);
		    	}
		    	else
		    	{
		    	   array_push($ans,'');
		    	}
		    }
		}
	}
	$tapScriptDiscription = "";
	if(str_contains($practise['question'],'#%')){
            $mainData=explode('#!',$practise['question']);
            $tapScript=explode('#%',$mainData[0]);
            $tapscriptTitle= $tapScript[0];
            $tapScript1=explode('/t',$tapScript[1]);
            $tapScriptDiscription=$tapScript1[0];
            $exploded_question = explode(PHP_EOL, $mainData[1]);
      }

	$options =  isset($practise['options'])?$practise['options']:[];
	//dd($options);
	$ans = array_filter($ans); ?>
	{{-- <div class="modal fade add-summary-modal" id="tapscriptmodall_1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 150000;">
		<div class="modal-dialog modal-xl">
		    <div class="modal-content">
		        <div class="modal-header">
		            <h4 class="modal-title">&nbsp;</h4>
		            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		                <span aria-hidden="true">&times;</span>
		            </button>
		        </div>
		        <div class="modal-body vocabulary-body">
		           @php// {!! $tapScriptDiscription !!}
                   @endphp
                    {!! nl2br($tapScriptDiscription) !!}
		        </div>
		        <div class="modal-footer justify-content-center">
		            <button type="button" class="btn btn-cancel1" data-dismiss="modal">Close</button>
		        </div>
		    </div>
		</div>
	</div> --}}
    <div class="modal fade add-summary-modal" id="tapscriptmodall_1" data-modal="tapscript" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">&nbsp;</h4>
                    <button type="button" class="close custom-close">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body vocabulary-body">
                    {!! nl2br($tapScriptDiscription) !!}
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-cancel1 custom-close">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

	<form class="reading-no-blanks_form commonFontSize" id="reading-no-blanks_form-<?php echo $practise['id'];?>">
		<div class="table-container">
			<?php
			if(isset($practise['is_dependent']) && !empty($practise['is_dependent']) && $practise['is_dependent'] == true && isset($practise['dependingpractiseid']) && $practise['type']=="reading_no_blanks"){

				$depend =explode("_",$practise['dependingpractiseid']); ?>

				<input type="hidden" class="depend_task_id" name="depend_task_id" value="{{$depend[0]}}">
				<input type="hidden" class="depend_practise_id" name="depend_practise_id" value="{{$depend[1]}}">

			<?php } ?>

			<input type="hidden" class="topic_id" name="topic_id" value="{{$topicId}}">
			<input type="hidden" class="task_id" name="task_id" value="{{$taskId}}">
			<input type="hidden" class="is_save" name="is_save" value="">
			<input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">
			<input type="hidden" class="practice_type" name="practice_type" value="{{$practise['type']}}">
			<input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">

			@if(isset($tapscriptTitle) && !empty($tapscriptTitle))
	            <div class="text-center mb-4">
	                            <a id="" href="#!" class="btn btn-dark modalbtn" data-modalid='1' >
	                                {{ $tapscriptTitle }}
	                            </a>
	            </div>
	        @endif
			<ul class="list-unstyled">
				<?php
				$k = 0;

				foreach($exploded_question as $key=>$question){

					$pp=0;
					if(str_contains($question,'@@')) {
						if(substr_count($question,"@@")>2) {

							echo $outValue = preg_replace_callback('/@@/', function ($m) use (&$key1, &$ans, &$data, &$question, &$k, &$pp) {
								$newans = isset($ans[$k])?trim($ans[$k]):'';
								$pp++;

								$value = strlen($newans);
								if($value == ""){
									$style = "3ch";

								}else{
									if($value == "1" || $value == "2" || $value == "3"){
										$style = "1ch";
									}else{
										$style = "3ch";
									}
								}
								$str ='<span class="resizing-input1">
								<span contenteditable="true" class="enter_disable spandata write-span fillblanks stringProperNew text-left">'.$newans.'</span>
								<input type="hidden" class="form-control form-control-inline appendspan" name="blanks[]" value="'.$newans.'">
								</span>';
								$k++;

								return $str;
							}, $question);
							echo "<br>";
						}else{
							echo $outValue = preg_replace_callback('/@@/', function ($m) use (&$key1, &$ans, &$data, &$question, &$k) {
								$newans = isset($ans[$k])?trim($ans[$k]):'';
								$value = strlen($newans);
								if($value == ""){
									$style = "3ch";
								}else{
									if($value == "1" || $value == "2" || $value == "3"){
										$style = "1ch";
									}else{
										$style = "3ch";
									}
								}

								$str ='<span class="resizing-input1">
								<span contenteditable="true" class="enter_disable spandata write-span fillblanks stringProperNew text-left">'.$newans.'</span>
								<input type="hidden" class="form-control form-control-inline appendspan" name="blanks[]" value="'.$newans.'">

								</span>';
								$k++;
								return $str;
							}, $question);
							echo "<br>";
						}
					} else {

						?>
						<!-- <li><?php //echo $question;?></li> -->
						<?php echo $question;

						?>

						<?php
						echo "<br>";
					}
							// echo "<br>"
					?>

				<?php }?>
			</ul>
             @php
              //dd($k);
             @endphp

			<div class="alert alert-success" role="alert" style="display:none"></div>
			<div class="alert alert-danger" role="alert" style="display:none"></div>
			<ul class="list-inline list-buttons" style="    margin-top: 20px;">
				<li class="list-inline-item"><button type="button" class="save_btn btn btn-primary btnSubmits_reding" data-pid="{{$practise['id']}}"
					data-toggle="modal" data-is_save="0" data-target="#exitmodal">Save</button>
				</li>
				<li class="list-inline-item"><button type="button" class="submit_btn btn btn-primary submitBtn btnSubmits_reding" data-pid="{{$practise['id']}}" data-is_save="1">Submit</button>
				</li>
			</ul>
		</div>
		</form> <?php
	}
	else
	{

		$ans = [];
		if(isset($practise['user_answer'])) {
			$ans = explode(";",$practise['user_answer'][0]);
		}else{
			if(isset($practise['options'])) {
				foreach($practise['options'] as $data) {
					array_push($ans,'');
				}
			}
		}
		$ans = array_filter($ans);

		?>

		<div class="table-container">
			<form class="reading-no-blanks_form commonFontSize" id="reading-no-blanks_form-<?php echo $practise['id'];?>">

				<?php
				if(isset($practise['is_dependent']) && !empty($practise['is_dependent']) && $practise['is_dependent'] == true && isset($practise['dependingpractiseid']) && $practise['type']=="reading_no_blanks"){

					$depend =explode("_",$practise['dependingpractiseid']); ?>

					<input type="hidden" class="depend_task_id" name="depend_task_id" value="{{$depend[0]}}">
					<input type="hidden" class="depend_practise_id" name="depend_practise_id" value="{{$depend[1]}}">

				<?php } ?>

				<input type="hidden" class="topic_id" name="topic_id" value="{{$topicId}}">
				<input type="hidden" class="task_id" name="task_id" value="{{$taskId}}">
				<input type="hidden" class="is_save" name="is_save" value="">
				<input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">
				<input type="hidden" class="practice_type" name="practice_type" value="{{$practise['type']}}">
				<input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">


				<?php if($practise['typeofdependingpractice'] == "get_questions_and_answers" && $practise['typeofdependingpractice'] == "set_full_view" ) {
					$oldans = explode(PHP_EOL, $practise['depending_practise_details']['question']);
					// dd($practise);
					?>

					<ul class="list-unstyled" >
						<?php

						$dependingpractise_answer = !empty($practise['dependingpractise_answer'])?$practise['dependingpractise_answer'][0]:"";
						$answer = explode(";",$dependingpractise_answer);
						$k = 0;
						foreach($oldans as $key=>$question){
							$pp=0;
							if(str_contains($question,'@@')) {

								echo $outValue = preg_replace_callback('/@@/', function ($m) use (&$key1, &$answer, &$data, &$question, &$k, &$pp) {
									$newanst = isset($answer[$k])?$answer[$k]:'';
									$pp++;
									$str =$newanst;
									$k++;
									return $str;
								}, $question);

							} else {
								?>
								<li><?php echo $question;?></li>
								<?php
							} ?>

							<?php
						}
						?>
					</ul>
				<?php }

				if($practise['typeofdependingpractice'] == "set_full_view" && $practise['depending_practise_details']['question_type'] == "reading_no_blanks"){
				?>
					<div class="append_two_blank_table"></div><br><br>
					<script type="text/javascript">
						setTimeout(function(){
							$('#reading-no-blanks_form-{{$depend[1]}}').find('.list-unstyled').clone().appendTo('.append_two_blank_table');
							$('.append_two_blank_table').find('.enter_disable').attr("contenteditable","false")
							$('.append_two_blank_table').find('.list-buttons').fadeOut();
							$('.append_two_blank_table').find('.alert-success').remove();
							$('.append_two_blank_table').find('.appendspan').each(function(){
								$(this).attr("name","")
							});
						},2000);
					</script>
					<?php
				}?>
				<?php
				if($practise['typeofdependingpractice'] == "set_full_view" && $practise['depending_practise_details']['question_type'] == "two_blank_table"){
					?>
					<div class="append_two_blank_table"></div>
					<script type="text/javascript">
						setTimeout(function(){
							$('#blank_table_form_{{$depend[1]}}').clone().appendTo('.append_two_blank_table');
							$('.append_two_blank_table').find('.list-buttons').fadeOut();
							$('.append_two_blank_table').find('.alert-success').remove();
							$('.append_two_blank_table').find('.topic_id').remove();
							$('.append_two_blank_table').find('.task_id').remove();
							$('.append_two_blank_table').find('.is_save').remove();
							$('.append_two_blank_table').find('.practise_id').remove();
							$('.append_two_blank_table').find('.textarea').attr("contenteditable",false);
						},2000);
					</script>

					<?php
				}?>
				<?php
				if($practise['typeofdependingpractice'] == "set_full_view" && $practise['depending_practise_details']['question_type'] == "reading_total_blanks_edit"){
					?>
					<div class="append_two_blank_table"></div>
					<script type="text/javascript">
						setTimeout(function(){
							$('.form_170920897165e0758bcb735').find('.list-unstyled').clone().appendTo('.append_two_blank_table');
							$('.append_two_blank_table').find('.spandata').removeAttr('contenteditable');
							$('.append_two_blank_table').css('margin-bottom',"29px");
							$('.append_two_blank_table').find('.spandata').css('border-bottom','solid 1px black');
							$('.append_two_blank_table').find('.list-buttons').fadeOut();
							$('.append_two_blank_table').find('.alert-success').remove();
							$('.append_two_blank_table').find('.topic_id').remove();
							$('.append_two_blank_table').find('.task_id').remove();
							$('.append_two_blank_table').find('.is_save').remove();
							$('.append_two_blank_table').find('.practise_id').remove();
							$('.append_two_blank_table').find('.textarea').attr("contenteditable",false);
						},2000);
					</script>

					<?php
				}?>
				<?php
				/*dump($practise['typeofdependingpractice']);
				dump($practise['depending_practise_details']['question_type']);
				dump($practise['id']);*/
				if($practise['typeofdependingpractice'] == "set_full_view" && $practise['depending_practise_details']['question_type'] == "reading_total_blanks"  && $practise['id']  == "170928781965e1a98be2382"){
					?>
					<div class="append_two_blank_table"></div>
					<script type="text/javascript">
						setTimeout(function(){
							$('#image_reading_total_blanks_170928774465e1a940afb53').clone().appendTo('.append_two_blank_table');
							$('.append_two_blank_table').find('.disable_writing').removeAttr('contenteditable');
							$('.append_two_blank_table').find('.list-buttons').fadeOut();
							$('.append_two_blank_table').find('.match-answer').remove();
							$('.append_two_blank_table').find('.alert-success').remove();
							$('.append_two_blank_table').find('.topic_id').remove();
							$('.append_two_blank_table').find('.task_id').remove();
							$('.append_two_blank_table').find('.is_save').remove();
							$('.append_two_blank_table').find('.practise_id').remove();
							$('.append_two_blank_table').find('.textarea').attr("contenteditable",false);
						},2000);
					</script>
					<style type="text/css">
						#image_reading_total_blanks_170928774465e1a940afb53 .spandata{
							border-bottom: solid 1px;
						}
					</style>
					<?php
				}
				if($practise['typeofdependingpractice'] == "set_full_view" && $practise['depending_practise_details']['question_type'] == "reading_total_blanks"  && $practise['id']  == "170739002065c4b44465828"){
					?>
					<div class="append_two_blank_table"></div>
					<script type="text/javascript">
						setTimeout(function(){
							$('#image_reading_total_blanks_170738937465c4b1be16d4c').clone().appendTo('.append_two_blank_table');
							$('.append_two_blank_table').find('.disable_writing').removeAttr('contenteditable');
							$('.append_two_blank_table').find('.list-buttons').fadeOut();
							$('.append_two_blank_table').find('.match-answer').remove();
							$('.append_two_blank_table').find('.alert-success').remove();
							$('.append_two_blank_table').find('.topic_id').remove();
							$('.append_two_blank_table').find('.task_id').remove();
							$('.append_two_blank_table').find('.is_save').remove();
							$('.append_two_blank_table').find('.practise_id').remove();
							$('.append_two_blank_table').find('.textarea').attr("contenteditable",false);
						},2000);
					</script>
					<style type="text/css">
						#image_reading_total_blanks_170928774465e1a940afb53 .spandata{
							border-bottom: solid 1px;
						}
					</style>
					<?php
				}?>

				<?php
				if($practise['typeofdependingpractice'] == "set_full_view" && $practise['depending_practise_details']['question_type'] == "four_blank_table"){
					?>
					<div class="append_two_blank_table"></div>
					<script type="text/javascript">
							$('.cover-spin').fadeIn();
						setTimeout(function(){
							$('#blank_table_form_{{$depend[1]}}').clone().appendTo('.append_two_blank_table');
							$('.append_two_blank_table').find('.list-buttons').fadeOut();
							$('.append_two_blank_table').find('.textarea').removeAttr('contenteditable');
							$('.append_two_blank_table').find('.topic_id').remove();
							$('.append_two_blank_table').find('.task_id').remove();
							$('.append_two_blank_table').find('.is_save').remove();
							$('.append_two_blank_table').find('.practise_id').remove();
							$('.append_two_blank_table').find('.alert-success').remove();
							$('.cover-spin').fadeOut();
						},2000);
					</script>
					<?php
				}

				if($practise['id']  == "170724322865c276dcc619c" OR $practise['id']  == "170792475365ccdd11624f4"){
					if(!empty($practise['dependingpractise_answer'])){
					?>
						<div class="reding_b showPreviousPractice_reding_{{$practise['depending_practise_details']['dependant_practise_id']}}"></div>
					<?php
				    }
				} ?>


				<?php
				if($practise['typeofdependingpractice'] == "set_full_view_remove_top_zero" && $practise['depending_practise_details']['question_type'] == "four_table_option"){

					$data[$practise['id']] = array();
					$data[$practise['id']]['isRolePlayPractice'] = (!empty($practise['is_roleplay']) &&  $practise['is_roleplay']==1)?1:0;
					$data[$practise['id']]['typeofdependingpractice'] = !empty($practise['typeofdependingpractice']) ? $practise['typeofdependingpractice'] : "";
					$data[$practise['id']]['setFullViewFromPreviousPractice'] = !empty($practise['depending_practise_details']['dependant_practise_id']) ? $practise['depending_practise_details']['dependant_practise_id']:"";
					$data[$practise['id']]['dependant_practise_topic_id'] = !empty($practise['depending_practise_details']['dependant_practise_topic_id']) ? $practise['depending_practise_details']['dependant_practise_topic_id']:"";
					$data[$practise['id']]['dependant_practise_task_id'] = !empty($practise['depending_practise_details']['dependant_practise_task_id']) ? $practise['depending_practise_details']['dependant_practise_task_id']:"";
					$data[$practise['id']]['dependant_practise_question_type'] = !empty($practise['depending_practise_details']['question_type']) ? $practise['depending_practise_details']['question_type']:"";
					$data[$practise['id']]['dependent_is_roleplay'] = !empty($practise['depending_practise_details']['is_roleplay']) ? $practise['depending_practise_details']['is_roleplay']:"";
					$data[$practise['id']]['dependentpractice_ans'] = !empty($practise['dependingpractise_answer'])?1:0;
					$data[$practise['id']]['is_dependent'] = !empty($practise['is_dependent']) ? 1 : 0;
					if(!empty($practise['dependingpractise_answer'])){
					?>
						<div class="showPreviousPractice_reding_{{$data[$practise['id']]['setFullViewFromPreviousPractice']}}"></div>
					<?php
				    } ?>
					<script>
						if(data7==undefined ){
							var data7=[];
						}
						var token = $('meta[name=csrf-token]').attr('content');
						var upload_url = "{{url('upload-audio')}}";
						var workerDirPath = "{{asset('public/js/audio-recorder/')}}";
						data7["{{$practise['id']}}"]= {"dependentpractice_ans": "{{$data[$practise['id']]['dependentpractice_ans']}}" };
						data7["{{$practise['id']}}"]["isRolePlayPractice"] = "{{$data[$practise['id']]['isRolePlayPractice']}}"
						data7["{{$practise['id']}}"]["is_dependent"] = "{{$data[$practise['id']]['is_dependent']}}";
						if(data7["{{$practise['id']}}"]["is_dependent"]==1){
							if(data7["{{$practise['id']}}"]["dependentpractice_ans"]==0 ){
								$(".previous_practice_answer_exists_{{$practise['id']}}").hide();
								$("#dependant_pr_{{$practise['id']}}").show();
							} else {
								$(".previous_practice_answer_exists_{{$practise['id']}}").show();
								$("#dependant_pr_{{$practise['id']}}").hide();
							}
						}
					</script>
					@if(!empty($practise['is_dependent']) && $practise['is_dependent']==1 && $data[$practise['id']]['isRolePlayPractice']==0 && $practise['typeofdependingpractice']!='get_answers_generate_quetions' )
					<script>
						data7["{{$practise['id']}}"]["typeofdependingpractice"] = "{{ $data[$practise['id']]['typeofdependingpractice'] }}";
						data7["{{$practise['id']}}"]["dependant_practise_question_type"]  = "{{ $data[$practise['id']]['dependant_practise_question_type'] }}";
						if(data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_hide_show" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_parentextra" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_gen_que_double" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_zero_parentextra_get_questions_and_answers" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_zero" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_get_ans" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_top_zero"){

								data7["{{$practise['id']}}"]["dependant_practise_task_id"] = "{{ $data[$practise['id']]['dependant_practise_task_id'] }}";
								data7["{{$practise['id']}}"]["dependant_practise_id"] = "{{ $data[$practise['id']]['setFullViewFromPreviousPractice'] }}";

								if(data7["{{$practise['id']}}"]["dependant_practise_task_id"] == "{{request()->segment(3)}}"){

										// IF DEPENDENT PRACTICE BELONGS TO SAME TASK THEN USE BELOW CODE.
										if(data7["{{$practise['id']}}"]["dependant_practise_id"] !=""  ){
											setTimeout(function(){
												data7["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('form').html();
												$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).html(data7["{{$practise['id']}}"]["prevHTML"]);
												$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).css('pointer-events','none');
												$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.removebutton').remove();
												$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.alert').remove();
												if( data7["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view_remove_zero"){
													$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.audio-player').remove();

													if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_speaking_up") {
														$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
													}
													if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "set_in_order_vertical_listening") {
														$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.audio-player').remove();
													}
												}
							                    // $('.cover-spin').fadeOut();
							                  }, 5000,data7 )
										}
									} else {

										var baseUrl = "{{url('/')}}";
										data7["{{$practise['id']}}"]["dependant_practise_topic_id"] = "{{ $data[$practise['id']]['dependant_practise_topic_id'] }}";
										data7["{{$practise['id']}}"]["dependentURL"] = baseUrl+'/topic/'+data7["{{$practise['id']}}"]["dependant_practise_topic_id"]+'/'+data7["{{$practise['id']}}"]["dependant_practise_task_id"]+'?n='+data7["{{$practise['id']}}"]["dependant_practise_id"];
										$.get(data7["{{$practise['id']}}"]["dependentURL"],  //
										function (dataHTML, textStatus, jqXHR) {  // success callback
											data7["{{$practise['id']}}"]["prevHTML"] = $(dataHTML).find('.course-tab-content').find('#abc-'+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('form').html();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).html(data7["{{$practise['id']}}"]["prevHTML"]);
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).css('pointer-events','none');
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".blankTableBtn_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).remove();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".topic_id").remove();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".task_id").remove();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".is_save").remove();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".practise_id").remove();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".alert-success").remove();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".alert-danger").remove();

											if(data7["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view_remove_zero"){

												if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_speaking_up") {
													$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
												}
											}

										});
									}
								} else {
									setTimeout(function(){
										getSpeakingMultipleDependency();
									},5000);
								}
							</script>
							@endif
							<?php
						}

						if($practise['typeofdependingpractice'] == "get_questions_and_answers" && $practise['depending_practise_details']['question_type'] == "reading_no_blanks_listening"){

							$data[$practise['id']] = array();
							$data[$practise['id']]['isRolePlayPractice'] = (!empty($practise['is_roleplay']) &&  $practise['is_roleplay']==1)?1:0;
							$data[$practise['id']]['typeofdependingpractice'] = !empty($practise['typeofdependingpractice']) ? $practise['typeofdependingpractice'] : "";
							$data[$practise['id']]['setFullViewFromPreviousPractice'] = !empty($practise['depending_practise_details']['dependant_practise_id']) ? $practise['depending_practise_details']['dependant_practise_id']:"";
							$data[$practise['id']]['dependant_practise_topic_id'] = !empty($practise['depending_practise_details']['dependant_practise_topic_id']) ? $practise['depending_practise_details']['dependant_practise_topic_id']:"";
							$data[$practise['id']]['dependant_practise_task_id'] = !empty($practise['depending_practise_details']['dependant_practise_task_id']) ? $practise['depending_practise_details']['dependant_practise_task_id']:"";
							$data[$practise['id']]['dependant_practise_question_type'] = !empty($practise['depending_practise_details']['question_type']) ? $practise['depending_practise_details']['question_type']:"";
							$data[$practise['id']]['dependent_is_roleplay'] = !empty($practise['depending_practise_details']['is_roleplay']) ? $practise['depending_practise_details']['is_roleplay']:"";
							$data[$practise['id']]['dependentpractice_ans'] = !empty($practise['dependingpractise_answer'])?1:0;
							$data[$practise['id']]['is_dependent'] = !empty($practise['is_dependent']) ? 1 : 0;

							?>

							<div class="showPreviousPractice_reding_{{$data[$practise['id']]['setFullViewFromPreviousPractice']}}"></div><br>


							<script>
								if(data7==undefined ){
									var data7=[];
								}
								var token = $('meta[name=csrf-token]').attr('content');
								var upload_url = "{{url('upload-audio')}}";
								var workerDirPath = "{{asset('public/js/audio-recorder/')}}";
								data7["{{$practise['id']}}"]= {"dependentpractice_ans": "{{$data[$practise['id']]['dependentpractice_ans']}}" };
								data7["{{$practise['id']}}"]["isRolePlayPractice"] = "{{$data[$practise['id']]['isRolePlayPractice']}}"
								data7["{{$practise['id']}}"]["is_dependent"] = "{{$data[$practise['id']]['is_dependent']}}";
								if(data7["{{$practise['id']}}"]["is_dependent"]==1){

									if(data7["{{$practise['id']}}"]["dependentpractice_ans"]==0 ){
										$(".previous_practset_full_viewice_answer_exists_{{$practise['id']}}").hide();
										$("#dependant_pr_{{$practise['id']}}").show();
									} else {
										$(".previous_practice_answer_exists_{{$practise['id']}}").show();
										$("#dependant_pr_{{$practise['id']}}").hide();
									}
								}

							</script>

							@if(!empty($practise['is_dependent']) && $practise['is_dependent']==1 && $data[$practise['id']]['isRolePlayPractice']==0 && $practise['typeofdependingpractice']!='get_answers_generate_quetions' )
							@php
							@endphp
							<script>

								data7["{{$practise['id']}}"]["typeofdependingpractice"] = "{{ $data[$practise['id']]['typeofdependingpractice'] }}";
								data7["{{$practise['id']}}"]["dependant_practise_question_type"]  = "{{ $data[$practise['id']]['dependant_practise_question_type'] }}";
								if(data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_hide_show" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_parentextra" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_gen_que_double" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_zero_parentextra_get_questions_and_answers" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_zero" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_get_ans" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="set_full_view_remove_top_zero" || data7["{{$practise['id']}}"]["typeofdependingpractice"] =="get_questions_and_answers"){

									data7["{{$practise['id']}}"]["dependant_practise_task_id"] = "{{ $data[$practise['id']]['dependant_practise_task_id'] }}";
									data7["{{$practise['id']}}"]["dependant_practise_id"] = "{{ $data[$practise['id']]['setFullViewFromPreviousPractice'] }}";
									$(function () {
							            // $('.cover-spin').fadeIn();
							          });
									if(data7["{{$practise['id']}}"]["dependant_practise_task_id"] == "{{request()->segment(3)}}"){
							            // IF DEPENDENT PRACTICE BELONGS TO SAME TASK THEN USE BELOW CODE.
							            if(data7["{{$practise['id']}}"]["dependant_practise_id"] !=""  ){
							            	setTimeout(function(){
							            		data7["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('form').html();
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).html(data7["{{$practise['id']}}"]["prevHTML"]);
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).css('pointer-events','none');
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.removebutton').remove();
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.list-buttons').remove();
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.alert').remove();
							            		if(data7["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view_remove_zero"){
							            			$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.audio-player').remove();
							            			if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_speaking_up") {
							            				$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
							            			}
							            			if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "set_in_order_vertical_listening") {
							            				$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.audio-player').remove();
							            			}
							            		}

							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.topic_id').remove();
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.task_id').remove();
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.practise_id').remove();
							            		$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('input').each(function(){
							            			$(this).attr("name","old_reding")
							            		})
							                    // $('.cover-spin').fadeOut();

							                  }, 3000,data7 )
							            }
							          } else {

										// IF DEPENDENT PRACTICE BELONGS TO PREVIOUS TASK THEN USE BELOW CODE.
										// DO NOT REMOVE BELOW   CODE
										var baseUrl = "{{url('/')}}";
										data7["{{$practise['id']}}"]["dependant_practise_topic_id"] = "{{ $data[$practise['id']]['dependant_practise_topic_id'] }}";
										data7["{{$practise['id']}}"]["dependentURL"] = baseUrl+'/topic/'+data7["{{$practise['id']}}"]["dependant_practise_topic_id"]+'/'+data7["{{$practise['id']}}"]["dependant_practise_task_id"]+'?n='+data7["{{$practise['id']}}"]["dependant_practise_id"];
										$.get(data7["{{$practise['id']}}"]["dependentURL"],  //
										function (dataHTML, textStatus, jqXHR) {  // success callback
											data7["{{$practise['id']}}"]["prevHTML"] = $(dataHTML).find('.course-tab-content').find('#abc-'+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('form').html();
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).html(data7["{{$practise['id']}}"]["prevHTML"]);
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).css('pointer-events','none');
											$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find(".blankTableBtn_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).remove();

											if(data7["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view_remove_zero"){

												if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_speaking_up") {
													$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
												}
											}

										});
									}
								} else {
									setTimeout(function(){
										getSpeakingMultipleDependency();
									},3000);
								}
							</script>
							@endif
							<?php
						}?>
						@if($practise['id']  == "170807544465cf29b4a7a14")
							<div class="showPreviousPractice_reding_170807527765cf290d5d3f9"></div>
						@endif
						<ul class="list-unstyled ">
							<?php

							$k = 0;
							$exploded_question = array_filter($exploded_question);
							$exploded_question = array_merge($exploded_question);
							foreach($exploded_question as $key=>$question) {
								$pp=0;
								if(str_contains($question,'@@')) {

									if(substr_count($question,"@@")>2){
										echo $outValue = preg_replace_callback('/@@/', function ($m) use (&$key1, &$ans, &$data, &$question, &$k, &$pp) {
											$newans = isset($ans[$k])?trim($ans[$k]):'';


											$value = strlen($newans);
											if($value == ""){
												$style = "3ch";
											}else{
												if($value == "1" || $value == "2" || $value == "3"){
													$style = "1ch";
												}else{
													$style = "3ch";
												}
											}

											$pp++;
											$str ='<span class="resizing-input1">
											<span contenteditable="true" class="enter_disable spandata fillblanks stringProperNew text-left" style="min-width:'.$style.' !important;">'.$newans.'</span>
											<input type="hidden" class="form-control form-control-inline appendspan" name="blanks[]" value="'.$newans.'">
											</span>';
											$k++;
											return $str;
										}, $question);

									}else{

										echo $outValue = preg_replace_callback('/@@/', function ($m) use (&$key1, &$ans, &$data, &$question, &$k) {
											$newans = isset($ans[$k])?trim($ans[$k]):'';

											$value = strlen($newans);
											if($value == ""){
												$style = "3ch";
											}else{
												if($value == "1" || $value == "2" || $value == "3"){
													$style = "1ch";
												}else{
													$style = "3ch";
												}
											}

											$str ='<span class="resizing-input1">
											<span contenteditable="true" class="enter_disable spandata fillblanks stringProperNew text-left" style="min-width:'.$style.' !important;">'.$newans.'</span>
											<input type="hidden" class="form-control form-control-inline appendspan" name="blanks[]" value="'.$newans.'">

											</span>';

											$k++;
											return $str;
										}, $question);
									}
								} else {

									if(isset($practise['dependingpractise_answer']) && empty($practise['dependingpractise_answer']) && $practise['typeofdependingpractice'] != "set_full_view"){
										$depend =explode("_",$practise['dependingpractiseid']);
										// dd($depend);
										?>

										<input type="hidden" class="depend_task_id" name="depend_task_id" value="{{$depend[0]}}">
										<input type="hidden" class="depend_practise_id" name="depend_practise_id" value="{{$depend[1]}}">

										<div id="dependant_pr_new_{{$practise['id']}}" style="display:none; border: 2px dashed gray; border-radius: 12px;">
											<p style="margin: 15px;">In order to do this task you need to have completed <strong>Practice  <?php if($depend[3] == 1){echo "A";} if($depend[3] == 2){echo "B";}if($depend[3] == 3){echo "C";}if($depend[3] == 4){echo "D";}if($depend[3] == 5){echo "E";} if($depend[3] == 6){echo "F";} ?>. </strong> Please complete this first.</p>
										</div>
									<?php }
									$questin = explode("<br><br>",$question);
									foreach ($questin as $key => $value) {
									?>
									<?php
									}
									?>
									<li class="newdata"><?php echo $question;?></li>

									<?php
								}
								echo "<br>";
							} ?>
						</ul>


						<div class="alert alert-success" role="alert" style="display:none"></div>
						<div class="alert alert-danger" role="alert" style="display:none"></div>
						<ul class="list-inline list-buttons removebutton" >
							<li class="list-inline-item"><button type="button" class="save_btn btn btn-primary btnSubmits_reding cus-save" data-pid="{{$practise['id']}}" data-toggle="modal" data-is_save="0" data-target="#exitmodal">Save</button></li>
							<li class="list-inline-item">
								<button type="button" class="submit_btn btn btn-primary submitBtn btnSubmits_reding cus-submit" data-pid="{{$practise['id']}}" data-is_save="1">Submit</button>
							</li>
						</ul>

					</form>
				</div>
				<?php
				if(isset($practise['dependingpractise_answer']) && !empty($practise['dependingpractise_answer'])) {
					if($practise['typeofdependingpractice'] == "get_answers_generate_questions_underline") {
						$ans = [];
						if(isset($practise['user_answer'])){
							$ans = explode(";",$practise['user_answer'][0]);
						}

						$tempAnswers = [];
						if(!empty($practise['dependingpractise_answer'][0]))
						{
							foreach ($practise['dependingpractise_answer'][0] as $key => $value) {
                               if($value != "")
                               {
								 foreach (json_decode($value) as $key => $inner) {
									$newKey = str_replace("n_","",$key);
									$tempAnswers[(int) $newKey] = $inner;
								  }
								}
							}
						}

						ksort($tempAnswers);
						$dependancyIns = [];
						foreach ($tempAnswers as $key => $value) {
							array_push($dependancyIns,$value->word);
						}
						$ans = [];
						$flagIsDependancy = false;
						if(isset($practise['user_answer'])) {
							$flagIsDependancy = true;
							$ans = explode(";",$practise['user_answer'][0]);
						}
						$ans = array_filter($ans);
						$ans = array_merge($ans);

						if(count($ans) != count($dependancyIns)){

							$flagIsDependancy = false;
						}

						?>

						<script type="text/javascript">

							var Newanswers	='<?php echo !empty($practise['dependingpractise_answer'])?$practise['dependingpractise_answer'][0][0]:"[]" ?>';
							var flag 		='<?php echo $flagIsDependancy ?>';
							var Newanswers = JSON.parse(Newanswers);

							if(flag){
								var ans='<?php echo addslashes(json_encode($ans)); ?>';
								var  ans= JSON.parse(ans);
							}else{
								var ans='<?php echo !empty($dependancyIns)?json_encode($dependancyIns):"[]" ?>';
								var ans = JSON.parse(ans);

							}



							var array = new Array();
							$.each( Newanswers, function( key, value ) {
								array.push(value.i);
							});


							setTimeout(function(){
								highlight();
							},500)
							function highlight()
							{
								var current_key = 0;
								var wordNumber;
								var k=0;
								var end=0;

								$('.newdata').each(function(key){
									var paragraph="";
									var str = $(this).text();
									var $this =$(this);
									str.replace(/[ ]{2,}/gi," ");
									$this.attr('data-total_characters', str.length);
									$this.attr('data-total_words', str.split(' ').length);

											var words = $this.text().split(' ');//split( /\s+/ );

											// console.log('==>',$.trim( $this.first().text()))
											var temp =0;
											for(var i=0; i<words.length;i++){
												var word = $.trim(words[i].replace(/^\s+/,""));
													// console.log(i+"======"+word);

													if(word !=""){

														if( key==0){
															wordNumber = k;

														}else{
															wordNumber = k+key;

														}

														if(i==0 && key==0){
															end=word.length;
														}else{
															if(key>=1){
																if(i==0){
																	end+=word.length;
																	end+= 3
																} else{
																	end+=word.length;
																	end++;
																}
															} else {
																end+=word.length;
																end++;
															}
														}
														if(array.indexOf(wordNumber) =="-1"){
															var start = end-word.length
															var iName= "text_ans[0][0]["+wordNumber+"][i]";
															var fColorName =  "text_ans[0][0]["+wordNumber+"][fColor]"
															var foregroundColorSpanName = "text_ans[0][0]["+wordNumber+"][foregroundColorSpan]";
															var wordName="text_ans[0][0]["+wordNumber+"][word]";
															var startName = "text_ans[0][0]["+wordNumber+"][start]";
															var endName = "text_ans[0][0]["+wordNumber+"][end]";
															paragraph+="<span class='highlight-text' id="+wordNumber+" data-key="+key+" data-wordlength="+word.length+"><input type='hidden' class='i' disabled name="+iName+" value="+wordNumber+"><input type='hidden' class='fColor' disabled name="+fColorName+" value='-1145286'><input type='hidden' class='foregroundColorSpan' disabled name="+foregroundColorSpanName+" value='-1145286'> <input type='hidden' class='word' disabled name="+wordName+" value="+words[i]+" ><input type='hidden' disabled name="+startName+" class='start' value="+start+" ><input disabled type='hidden' name="+endName+" value="+parseInt(end)+" class='end'>"+word+"</span>"
															if(i==115){
																paragraph+="<br><br>";
															}
															$this.html(paragraph);
														}else{
															if(typeof(ans[temp]) =="undefined"){
																var nans ="";
															}else{
																if(ans[temp]==""){
																	var nans =word;

																}else{
																	var nans =ans[temp];

																}
															}
															var size = "3ch !important";
															if(nans.length == 1 || nans.length == 2 ){
																size = "1ch !important";
															}

															paragraph+="<span class='resizing-input1 mx-2'><span contenteditable='true' class='enter_disable spandata fillblanks stringProperNew text-left' style='min-width:"+size+"'>"+nans+"</span><input type='hidden' class='form-control form-control-inline appendspan' name='blanks[]' value="+nans+"></span>";
															temp++;
															if(i==115){
																paragraph+="<br><br>";
															}
															$this.html(paragraph);
														}
													}
													k++;
												}
											});
							}
						</script>

					<?php }elseif($practise['typeofdependingpractice'] == "get_answers_generate_questions_underline_five") {

						$ans = [];
						if(isset($practise['user_answer'])){
							$ans = explode(";",$practise['user_answer'][0]);
						}

						$tempAnswers = [];
						foreach ($practise['dependingpractise_answer'][0] as $key => $value) {
							foreach (json_decode($value) as $key => $inner) {
								$newKey = str_replace("n_","",$key);
								$tempAnswers[(int) $newKey] = $inner;
							}
						}

						ksort($tempAnswers);
						$dependancyIns = [];
						foreach ($tempAnswers as $key => $value) {
							array_push($dependancyIns,$value->word);
						}
						$ans = [];
						$flagIsDependancy = false;
						if(isset($practise['user_answer'])){
							$flagIsDependancy = true;
							$ans = explode(";",$practise['user_answer'][0]);
						}
						$ans = array_filter($ans);
						$ans = array_merge($ans);
						if(count($ans) != count($dependancyIns)){

							$flagIsDependancy = false;
						}

						?>

						<script type="text/javascript">

							var Newanswers	='<?php echo !empty($practise['dependingpractise_answer'])?$practise['dependingpractise_answer'][0][0]:"[]" ?>';
							var flag 		='<?php echo $flagIsDependancy ?>';
							var Newanswers = JSON.parse(Newanswers);

							if(flag){
								var ans='<?php echo addslashes(json_encode($ans)) ; ?>';
								var  ans= JSON.parse(ans);
							}else{
								var ans='<?php echo !empty($dependancyIns)?addslashes(json_encode($dependancyIns)) :"[]" ?>';
								var ans = JSON.parse(ans);
						    			// console.log(ans);
						    		}

						    		var array = new Array();
						    		$.each( Newanswers, function( key, value ) {
						    			array.push(value.i);
						    		});

						    		setTimeout(function(){
						    			highlight();
						    		},500)

                                     function highlight() {
										    var current_key = 0;
										        var wordNumber;
										        var k=0;
										        var end=0;
										        $('.newdata').each(function(key){
													var paragraph="";
													var str = $(this).text();
													var $this =$(this);
													str.replace(/[ ]{2,}/gi," ");
													$this.attr('data-total_characters', str.length);
													$this.attr('data-total_words', str.split(' ').length);
													var words = $this.first().text().split(' ');//split( /\s+/ );
													var temp =0;
													for(var i=0; i<words.length;i++){
													var word = $.trim(words[i].replace(/^\s+/,""));
													if(word !=""){
														if( key==0){
														    wordNumber = k;
														}else{
														    wordNumber = k+key;
														}

														if(i==0 && key==0){
														      end=word.length;
														}else{
															    if(key>=1){
															      		if(i==0){
															        		end+=word.length;
															        		end+= 3
															      		} else{
															        		end+=word.length;
															        		end++;
															      		}
															    } else {
															      end+=word.length;
															      end++;
															    }
														  }

														  if(array.indexOf(wordNumber) =="-1"){

															  var start = end-word.length
															  var iName= "text_ans[0][0]["+wordNumber+"][i]";
															  var fColorName =  "text_ans[0][0]["+wordNumber+"][fColor]"
															  var foregroundColorSpanName = "text_ans[0][0]["+wordNumber+"][foregroundColorSpan]";
															  var wordName="text_ans[0][0]["+wordNumber+"][word]";
															  var startName = "text_ans[0][0]["+wordNumber+"][start]";
															  var endName = "text_ans[0][0]["+wordNumber+"][end]";
															  paragraph+="<span class='highlight-text' id="+wordNumber+" data-key="+key+" data-wordlength="+word.length+"><input type='hidden' class='i' disabled name="+iName+" value="+wordNumber+"><input type='hidden' class='fColor' disabled name="+fColorName+" value='-1145286'><input type='hidden' class='foregroundColorSpan' disabled name="+foregroundColorSpanName+" value='-1145286'> <input type='hidden' class='word' disabled name="+wordName+" value="+words[i]+" ><input type='hidden' disabled name="+startName+" class='start' value="+start+" ><input disabled type='hidden' name="+endName+" value="+parseInt(end)+" class='end'>"+word+"</span>"
															  $this.html(paragraph);

														  }else{
														  		// console.log(ans[temp]);
														  		if(typeof(ans[temp]) =="undefined"){
														  			// console.log("undefined")
														  			var nans ="";
														  		}else{
															  		if(ans[temp]==""){
															  			var nans =word;

															  		}else{
															  			var nans =ans[temp];

															  		}
														  		}
																var size = "3ch !important";
																if(nans.length == 1 || nans.length == 2 ){
																	size = "1ch !important";
																}
																paragraph+="<span class='resizing-input1'><span contenteditable='true' class='enter_disable spandata fillblanks stringProper' style='min-width:"+size+"'>"+nans+"</span><input type='hidden' class='form-control form-control-inline appendspan' name='blanks[]' value="+nans+"></span>";
																temp++;
																$this.html(paragraph);
														  }
													}
													k++;
												}
										    });
										  }
						    		</script><?php
						    	}
						    }else{
						    	?>
						    	<script type="text/javascript">
						    		$('.newdata').fadeOut();
						    	var newPid =  "{{$practise['id']}}";
						    	console.log(newPid);
						    	if(newPid == "165996919062f11ea68593a" || newPid == "15560221305cbf03726feae" || newPid == "15560297235cbf211bc7477" || newPid == "15566217075cc8298bbe491"){
						    		$("#reading-no-blanks_form-{{$practise['id']}}").fadeOut();
						    		$("#dependant_pr_new_{{$practise['id']}}").fadeIn();
			    				    $(".cus-submit").hide();
			    				    $(".cus-save").hide();
			    				}
			    			</script>
			    			<?php
			    		} ?>
	      <?php }
            if($practise['id'] == '170792475365ccdd11624f4'){
                if(empty($practise['dependingpractise_answer'])){
                ?>
                <script>
                    $("#reading-no-blanks_form-{{$practise['id']}}").fadeOut();
                    $("#dependant_pr_{{$practise['id']}}").fadeIn();
                    $(".cus-submit").hide();
                    $(".cus-save").hide();
                </script>
            <?php
                }
            }
	      	if($practise['id'] == "170724322865c276dcc619c" || $practise['id'] == "170807544465cf29b4a7a14" || $practise['id'] == "170792475365ccdd11624f4"){

		      	$data = [];
				$data[$practise['id']] = array();
				$data[$practise['id']]['isRolePlayPractice'] = (!empty($practise['is_roleplay']) &&  $practise['is_roleplay']==1)?1:0;
				$data[$practise['id']]['typeofdependingpractice'] = !empty($practise['typeofdependingpractice']) ? $practise['typeofdependingpractice'] : "";
				$data[$practise['id']]['setFullViewFromPreviousPractice'] = !empty($practise['depending_practise_details']['dependant_practise_id']) ? $practise['depending_practise_details']['dependant_practise_id']:"";
				$data[$practise['id']]['dependant_practise_topic_id'] = !empty($practise['depending_practise_details']['dependant_practise_topic_id']) ? $practise['depending_practise_details']['dependant_practise_topic_id']:"";
				$data[$practise['id']]['dependant_practise_task_id'] = !empty($practise['depending_practise_details']['dependant_practise_task_id']) ? $practise['depending_practise_details']['dependant_practise_task_id']:"";
				$data[$practise['id']]['dependant_practise_question_type'] = !empty($practise['depending_practise_details']['question_type']) ? $practise['depending_practise_details']['question_type']:"";
				$data[$practise['id']]['dependent_is_roleplay'] = !empty($practise['depending_practise_details']['is_roleplay']) ? $practise['depending_practise_details']['is_roleplay']:"";
				$data[$practise['id']]['dependentpractice_ans'] = !empty($practise['dependingpractise_answer'])?1:0;
				$data[$practise['id']]['is_dependent'] = !empty($practise['is_dependent']) ? 1 : 0;
	      	}
			?>
			@if($practise['id']  == "170724322865c276dcc619c" || $practise['id']  == "170807544465cf29b4a7a14" || $practise['id']  == "170792475365ccdd11624f4")
	      	 <script type="text/javascript">
				if("{{$practise['id']}}"  == "170724322865c276dcc619c" || "{{$practise['id']}}"  == "170807544465cf29b4a7a14" || "{{$practise['id']}}"  == "170792475365ccdd11624f4"){
	      			if (data7 === undefined) {
					    var data7 = [];
					}
					if (data7["{{$practise['id']}}"] === undefined) {
					    data7["{{$practise['id']}}"] = {};
					}
					data7["{{$practise['id']}}"]["dependant_practise_task_id"] = "{{ $data[$practise['id']]['dependant_practise_task_id'] }}";
					data7["{{$practise['id']}}"]["dependant_practise_id"] = "{{ $data[$practise['id']]['setFullViewFromPreviousPractice'] }}";
					if(data7["{{$practise['id']}}"]["dependant_practise_task_id"] == "{{request()->segment(3)}}"){
						if(data7["{{$practise['id']}}"]["dependant_practise_id"] !=""  ){
							setTimeout(function(){

								data7["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('form').html();
								$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).html(data7["{{$practise['id']}}"]["prevHTML"]);
								$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).css('pointer-events','none');
								$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.removebutton').remove();
								$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.alert').remove();
									$('.reding_b .list-inline').fadeOut();
								if( data7["{{$practise['id']}}"]["typeofdependingpractice"]=="set_full_view"){
									$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.audio-player').remove();

									$(".sohwPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.list-buttons').fadeOut();
									if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "writing_at_end_speaking_up") {
										$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('fieldset').remove();
									}
									if(data7["{{$practise['id']}}"]["dependant_practise_question_type"] == "set_in_order_vertical_listening") {
										$(document).find(".showPreviousPractice_reding_"+data7["{{$practise['id']}}"]["dependant_practise_id"]).find('.audio-player').remove();
									}
								}

								if("{{$practise['id']}}"  == "170807544465cf29b4a7a14" ){
									$('.showPreviousPractice_reding_170807527765cf290d5d3f9').find('.list-inline').fadeOut();
								}
			                  }, 4000,data7 )
						}
					}
				}
	      	</script>
	      	@endif
	      	<script type="text/javascript">
	      		 $('.modalbtn').on('click', function(e){
		            e.preventDefault();
		            var modalid = $(this).data('modalid');
		            $('#tapscriptmodall_'+modalid).modal('show');
		            return false;
		        });
                $(document).on('click', '.custom-close', function () {
                    const modal = $(this).closest('.modal');

                    modal.modal('hide');

                    // FORCE cleanup (important)
                    setTimeout(function () {
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open');
                        $('body').css('padding-right', '');
                    }, 300);
                });

	      	</script>

