
    <?php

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

/*      dump($practise);
      dump($data);*/
        ?>


        <p>
          <strong><?php
          echo $practise['title'];
          $checkbox_width='w-25';

          ?></strong>
        </p>
        @if(isset($practise["markingmethod"]) && $practise["markingmethod"] == "student_self_marking")
        <!-- if($practise["markingmethod"] == "student_self_marking") -->

            @include('practice.common.student_self_marking')
        @endif
        @if($practise['id'] == "170895666965dc9bfdeec85")
          <div class="showPreviousPractice_{{$data[$practise['id']]['setFullViewFromPreviousPractice']}}" id="previousSetfullview"></div>
          <br><br>
        @endif
          <form class="save_multi_tick_form_{{$practise['id']}}">
          <input type="hidden" class="topic_id" name="topic_id" value="{{$topicId}}">
          <input type="hidden" class="task_id" name="task_id" value="{{$taskId}}">
          <input type="hidden" class="is_save" name="is_save" value="">
          <input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">
          <div class="multiple-check d-flex flex-wrap">
          <?php

          if(str_contains($practise['question'],'1 #@')){
            $checkbox_width='w-100';

          }
          $exploded_question  =  explode("@@", $practise['question']); $i=1;
          $exploded_question = array_filter($exploded_question);
          $exploded_question = array_merge($exploded_question);
// dd($exploded_question);

          ?>
          @if(isset($practise['user_answer'][0]) && !empty($practise['user_answer'][0]))
              @foreach($practise['user_answer'][0] as $item)
                  <div class="custom-control custom-checkbox {{$checkbox_width}}">
                      <input type="checkbox" class="custom-control-input" id="cc{{$i}}"   name="checkBox[]" value="{{$item['name']}}" <?php if($item['checked']==true){echo "checked"; } ?>>
                      <label class="custom-control-label" for="cc{{$i}}"> {{str_replace('1 #@','',$item['name'])}}</label>
                          <input type="hidden" name="question[]" value="{{str_replace('1 #@','',$item['name'])}}">
                  </div>
                  <?php $i++;?>
              @endforeach
          @else
            @foreach($exploded_question as $item)
                  <div class="custom-control custom-checkbox {{$checkbox_width}}">
                      <input type="checkbox" class="custom-control-input" id="cc{{$i}}"   name="checkBox[]" value="{{$item}}">
                      <label class="custom-control-label" for="cc{{$i}}">
                          {{str_replace('1 #@','',$item)}}</label>
                          <input type="hidden" name="question[]" value='{{str_replace('1 #@','',$item)}}'>
                  </div>
                  <?php $i++;?>
              @endforeach
          @endif
          </div>

          <div class="alert alert-success" role="alert" style="display:none"></div>
          <div class="alert alert-danger" role="alert" style="display:none"></div>
        <ul class="list-inline list-buttons">
            <li class="list-inline-item">
              <!-- <a href="#!" class="btn btn-primary"
                    data-toggle="modal" data-target="#exitmodal">Save</a> -->
                    <input type="button" class="save_btn multiTickBtn_{{$practise['id']}} btn btn-primary" value="Save" data-is_save="0">
            </li>
            <li class="list-inline-item">
             <input type="button" class="submit_btn multiTickBtn_{{$practise['id']}} btn btn-primary" value="Submit" data-is_save="1">

            </li>
        </ul>

      </form>
      <script src="{{ asset('public/js/audioplayer.js') }}"></script>
      <script>
      $(document).on('click',".multiTickBtn_{{$practise['id']}}" ,function() {
         if($(this).attr('data-is_save') == '1'){
            $(this).closest('.active').find('.msg').fadeOut();
        }else{
            $(this).closest('.active').find('.msg').fadeIn();
         }
        //----------------------------------------------------------------------
        var markingmethod = '<?php echo isset($practise["markingmethod"])?$practise["markingmethod"]:""; ?>';

        if(markingmethod =="student_self_marking"){
            if($(this).attr('data-is_save') == '1'){
                $('#practise_div').html("");

                var fullView= $(".save_multi_tick_form_{{$practise['id']}}").clone(true);
                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('#practise_div').html("");


                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('#practise_div').append(fullView);
                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").modal('toggle');
                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.list-buttons').css("display","none");
                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.alert').css("display","none !important");
                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.alert').remove();
                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find(".textarea").attr("contenteditable",false);

            }
        }
            //----------------------------------------------------------------------

        $(".multiTickBtn_{{$practise['id']}}").attr('disabled','disabled');
        var is_save = $(this).attr('data-is_save');
        $('.is_save:hidden').val(is_save);
        // setTextareaContent();
        $.ajax({
            url: "{{url('save-multiple-tick')}}",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            type: 'POST',
            data: $(".save_multi_tick_form_{{$practise['id']}}").serialize(),
            success: function (data) {
              $(".multiTickBtn_{{$practise['id']}}").removeAttr('disabled');

              if(data.success){
                $('.alert-danger').hide();
                $('.alert-success').show().html(data.message).fadeOut(8000);
              }else{
                $('.alert-success').hide();
                $('.alert-danger').show().html(data.message).fadeOut(8000);
              }

            }
        });

      });

  if("{{$practise['id']}}" == "170895666965dc9bfdeec85"){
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

            if(data1["{{$practise['id']}}"]["dependant_practise_task_id"] == "{{request()->segment(3)}}"){

              // IF DEPENDENT PRACTICE BELONGS TO SAME TASK THEN USE BELOW CODE.
              if(data1["{{$practise['id']}}"]["dependant_practise_id"] !=""  ){

                setTimeout(function(){
                  $('.cover-spin').fadeIn();
                }, 1000,data1 )
                setTimeout(function(){
                  var currentpid = "{{$practise['id']}}";

                  data1["{{$practise['id']}}"]["prevHTML"] = $(document).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.form_170895653865dc9b7a4f8db').html();
                  $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).html(data1["{{$practise['id']}}"]["prevHTML"]);
                  $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.main-audio-record-div').remove()
                  $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('.textarea').removeAttr('contenteditable');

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
                  if(data1["{{$practise['id']}}"]["dependant_practise_id"] == "16666234696356a7ed13f21") {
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
              setTimeout(function(){
                $.get(data1["{{$practise['id']}}"]["dependentURL"],  //
                function (dataHTML, textStatus, jqXHR) {  // success callback
                  data1["{{$practise['id']}}"]["prevHTML"] = $(dataHTML).find('.course-tab-content').find('#abc-'+data1["{{$practise['id']}}"]["dependant_practise_id"]).find('form').html();
                  $(document).find(".showPreviousPractice_"+data1["{{$practise['id']}}"]["dependant_practise_id"]).html(data1["{{$practise['id']}}"]["prevHTML"]);
                  // remove audio player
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
              }, 5000,data1 )
            }
          }
  }
</script>

<script src="{{ asset('public/js/audioplayer.js') }}"></script>
