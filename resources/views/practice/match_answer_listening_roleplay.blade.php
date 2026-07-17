<?php

  $answerExists = false;
  //pr($practise['user_answer']);
  $q1=array();
  $q2=array();
  $answerExists = false;
  if(!empty($practise['user_answer'])){
      $answerExists = true;
      $user_ans_student_a = $practise['user_answer'][0]!=""?explode(';',$practise['user_answer'][0]):[];
      array_pop($user_ans_student_a);
      $user_ans_student_b = !empty( $practise['user_answer'][2] ) ? explode(';',$practise['user_answer'][2]) : "";
      if(!empty($user_ans_student_b)){
        array_pop($user_ans_student_b);
      }
      $user_ans_student_c = !empty( $practise['user_answer'][4] ) ? explode(';',$practise['user_answer'][4]) : "";
      if(!empty($user_ans_student_c)){
        array_pop($user_ans_student_c);
      }
      $user_ans_student_d = !empty( $practise['user_answer'][6] ) ? explode(';',$practise['user_answer'][6]) : "";
      if(!empty($user_ans_student_d)){
        array_pop($user_ans_student_d);
      }
  }

  $two_tabs = array();
  if( !empty( $practise['question'] ) ) {
    $j=-1;
    foreach ( $practise['question'] as $key => $value ) {
      if( str_contains( $value, '{}' ) ){

        $tabs = str_replace('{}', '', $value );
        $two_tabs= explode('@@', $tabs);

      } else if( str_contains($value,'##') ) {
        $i=0;
        $j++;
        $question_list[$j]['question_left'][$i]=array();

      } else if( str_contains($value,'#@') ) {

        $explode_question = explode( '#@', $value);
        $explode_question_header = explode( '@@', $explode_question[0]);
        $question_list[$j]['question_left'][$i] = $explode_question_header[0];
        $question_list[$j]['question_right'][0] = $explode_question_header[1];
        $i++;
        $question_list[$j]['question_left'][$i] = $explode_question[1];
        $i++;
      }
      else {
        $question_list[$j]['question_left'][$i]= $value;
        $i++;

      }
    }
  }
  if( !empty( $practise['question_2'] ) ) {
      $i=1;
    $k=0;
    foreach ( $practise['question_2'] as $key => $value ) {

      if( $k==0 && $value!="##" ) {
        $question_list[$k]['question_right'][$i]= $value;
        $i++;
      }

      if($k==1 && $value!="##") {
        $question_list[$k]['question_right'][$i]= $value;
        $i++;
      }
      if($k==2 && $value!="##") {
        $question_list[$k]['question_right'][$i]= $value;
        $i++;
      }
      if($k==3 && $value!="##") {
        $question_list[$k]['question_right'][$i]= $value;
        $i++;
      }
      if( str_contains($value,'##') ) {
        $i=1;
        $k++;
      }
    }
  }
  //-------------------------------------------------------
  if(!empty( $practise['question_2'])) {
      $i=1;
    $k=0;
    foreach ( $practise['question_2'] as $key => $value ) {

      if( $k==0 && $value!="##" ) {
        $question_list[$k]['question_right'][$i]= $value;
        $i++;
      }

      if($k==1 && $value!="##") {
        $question_list[$k]['question_right'][$i]= $value;
        $i++;
      }

      if( str_contains($value,'##') ) {
        $i=1;
        $k++;
      }

    }
  }
  // dd($question_list);
?>
<!-- Compoent - Two click slider-->
<form class="form_{{$practise['id']}}">
  <input type="hidden" class="topic_id" name="topic_id" value="{{$topicId}}">
  <input type="hidden" class="task_id" name="task_id" value="{{$taskId}}">
  <input type="hidden" class="is_save" name="is_save" value="">
  <input type="hidden" class="practise_type" name="practise_type" value="{{$practise['type']}}">
  <input type="hidden" class="practise_id" name="practise_id" value="{{$practise['id']}}">
  <input type="hidden" name="is_roleplay" value="true" >
  <input type="hidden" class="is_roleplay_submit" name="is_roleplay_submit" value="1">

  <!-- Compoent - Two click slider-->
   @if(isset($practise['audio_file']) && !empty($practise['audio_file']))
      @include('practice.common.audio_player')
   @endif
  <div class="component-two-click mb-4" id="p_{{$practise['id']}}">
      @if(!empty($two_tabs))
          <div class="two-click d-flex flex-wrap justify-content-center mb-4 w-100">
            @foreach($two_tabs as $c => $value)
              <a href="#!" class="btn btn-dark s-button-{{$practise['id']}} selected_option selected_option_{{$c}} {{$practise['id']}}" id="s-button-<?php echo $c;?>" data-key="{{$key}}_{{ $practise['id'] }}">{{$value}}</a>
            @endforeach
          </div>
      @endif
      <div class="two-click-content w-100">
        @if(!empty($question_list))
        <?php
            $answer_count=0;
            $dd=0;
            $background_color_class =  array('match-option-color-one','match-option-color-two','match-option-color-three','match-option-color-four','match-option-color-five','match-option-color-six','match-option-color-seven','match-option-color-eight','match-option-color-nine','match-option-color-ten','match-option-color-eleven','match-option-color-twelve','match-option-color-thirteen','match-option-color-fourteen','match-option-color-fifteen','match-option-color-sixteen','match-option-color-seventeen','match-option-color-eighteen','match-option-color-ninteen','match-option-color-twenty');
         ?>
         <input type="hidden" name="user_ans[1]" value="##">
          @foreach($question_list as $k => $v)
            <?php $answer_count = $answer_count + $k; ?>
              <div class="match-answer s-button-box d-none selected_option_description selected_option_description_{{$k}}" id="s-button-<?php echo $k.''.$k;?>" >
                  <div class="row">
                    @if(!empty($question_list[$k]))

                      <div class="col-md-6 match-answer__block">
                          <h3>{{$question_list[$k]['question_left'][0]}}</h3>
                      </div>
                    @endif
                    @if(!empty($question_list[$k]))
                      <div class="col-md-6 match-answer__block">
                          <h3>{{$question_list[$k]['question_right'][0]}}</h3>
                      </div>
                    @endif
                  </div>
                  <div class="match-answer__block">
                      <ul class="list-unstyled row">
                        <?php
                          array_shift($question_list[$k]['question_left']);
                          array_shift($question_list[$k]['question_right']);
                              ?>
                        @foreach($question_list[$k]['question_left'] as $kleft => $vleft)
                          @if(!empty(trim($value)))
                            <li class="list-item col-12 col-md-6 bg-list-light-gray  question_option qo_{{$k}}_{{$practise['id']}}  question_option_{{$kleft}}" data-k="{{$k}}" data-key="{{$kleft}}" data-bgcolor="{{$background_color_class[$kleft]}}">
                              {!!  $vleft !!}
                              <input type="hidden" name="user_ans[{{$answer_count}}][]" value=" " class="hidden">
                            </li>
                            <li class="list-item col-12 col-md-6 bg-list-light-gray  answer_option  ao_{{$k}}_{{$practise['id']}}
                             answer_option_{{$kleft}}" data-k="{{$k}}" data-key="{{$kleft}}" data-bgcolor="{{$background_color_class[$kleft]}}">
                              {!!  $question_list[$k]['question_right'][$kleft] ?? '' !!}
                            </li>
                          @endif
                        @endforeach
                      </ul>
                  </div>
              </div>
            <?php $dd=$dd+2; $answer_count++ ?>
          @endforeach
        @endif
      </div>
  </div>
  <!-- ./ Compoent - Two click slider Ends-->

  <!-- /. List Button Start-->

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
      @include('practice.common.student_self_marking',['tp_id' => $practise['id']])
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
<script>
$(document).on('click', ".form_<?php echo $practise['id'];?> .s-button-<?php echo $practise['id'];?>", function() {
  if($(".form_<?php echo $practise['id'];?> .s-button-<?php echo $practise['id'];?>.d-none").length > 0){
    $(".form_<?php echo $practise['id'];?> .s-button-<?php echo $practise['id'];?>.d-none");
    $(".form_<?php echo $practise['id'];?> .s-button-box").addClass("d-none");
    $(".form_<?php echo $practise['id'];?> .s-button-<?php echo $practise['id'];?>").removeClass("d-none").removeClass("btn-bg");
    return false;
  }
  $(".form_<?php echo $practise['id'];?> .s-button-box,.form_<?php echo $practise['id'];?> .s-button-<?php echo $practise['id'];?>").addClass("d-none");
  $(this).removeClass("d-none").addClass("btn-bg");
  var curId = $(this).attr("id");
  curId = curId.replace("s-button-","");
  $(".form_<?php echo $practise['id'];?> #s-button-"+curId+curId).removeClass("d-none");
});
</script>
<script>
$(document).on('click', ".practise_div_{{$practise['id']}} .s-button-<?php echo $practise['id'];?>", function() {
  if($("#practise_div_{{$practise['id']}} .s-button-<?php echo $practise['id'];?>.d-none").length > 0){
    $("#practise_div_{{$practise['id']}} .s-button-<?php echo $practise['id'];?>.d-none");
    $("#practise_div_{{$practise['id']}} .s-button-box").addClass("d-none");
    $("#practise_div_{{$practise['id']}} .s-button-<?php echo $practise['id'];?>").removeClass("d-none").removeClass("btn-bg");
    return false;
  }
  $("#practise_div_{{$practise['id']}} .s-button-box,#practise_div_{{$practise['id']}} .s-button-<?php echo $practise['id'];?>").addClass("d-none");
  $(this).removeClass("d-none").addClass("btn-bg");
  var curId = $(this).attr("id");
  curId = curId.replace("s-button-","");
  $("#practise_div_{{$practise['id']}} #s-button-"+curId+curId).removeClass("d-none");
});
</script>

<script>
   function makeFunction(id) {
      $("#selfMarking_"+id+" .temp_"+id+" .s-button-"+id+"").on("click",function(){

              if($("#selfMarking_"+id+"  .s-button-"+id+".d-none").length > 0){
                  $("#selfMarking_"+id+"  .s-button-"+id+".d-none");
                  $("#selfMarking_"+id+"  .s-button-box").addClass("d-none");
                  $("#selfMarking_"+id+"  .s-button-box").find('.alert').remove()

                  $("#selfMarking_"+id+"  .s-button-"+id+"").removeClass("d-none").removeClass("btn-bg");
                  return false;
              }

            $("#selfMarking_"+id+" .temp_"+id+" .s-button-"+id+"").addClass("d-none");
            $(this).removeClass("d-none").addClass("btn-bg");
            var curId = $(this).attr("id");
            curId = curId.replace("s-button-","");
            $("#selfMarking_"+id+" .temp_"+id+" #s-button-"+curId+curId).removeClass("d-none");
      });
  }

  $(function () {

      $(".selected_option").click(function () {
          var content_key = $(this).attr('data-key');
          if( $('.selected_option_description:visible').length>0 ){
            $('.is_roleplay_submit').val(0);
          }else{
            $('.is_roleplay_submit').val(1);
          } 
      });
  });
    $(document).on('click','.temp_{{$practise['id']}} .btnSubmits_temp_{{$practise['id']}}' ,function() {
                                // alert($(this).attr("data"))

                                if($(this).attr('data-is_save') == '1'){
                                    $(this).closest('.active').find('.msg').fadeOut();
                                }else{
                                    $(this).closest('.active').find('.msg').fadeIn();
                                }
                                
                                CommonAnsSet();
                                CommonAnsSetDiff();
                                var reviewPopup = '{!!$reviewPopup!!}';
                                  var markingmethod = '<?php echo isset($practise["markingmethod"])?$practise["markingmethod"]:""; ?>';
                          
                                    if(markingmethod =="student_self_marking"){
                                        if($(this).attr('data-is_save') == '1'){
                                            var fullView= $(".form_{{$practise['id']}}").clone();   
                                            $("#selfMarking_"+$(this).attr("data")).find('.practise_div_{{$practise["id"]}}').html("");

                                            $("#selfMarking_"+$(this).attr("data")).find('.practise_div_{$practise["id"]}}').html(fullView);

                                            $("#selfMarking_"+$(this).attr("data")).find('.commonFontSize').removeClass("form_"+$(this).attr("data"));

                                            $("#selfMarking_"+$(this).attr("data")).modal('toggle');
                                            // $("#selfMarking_"+$(this).attr("data")).find('.list-buttons').css("display","none");
                                            $("#selfMarking_"+$(this).attr("data")).find('.alert').css("display","none !important");
                                            $("#selfMarking_"+$(this).attr("data")).find('.text-left').attr("disabled",true);
                                            $("#selfMarking_"+$(this).attr("data")).find('.alert').remove();
                                            $("#selfMarking_"+$(this).attr("data")).find('.textarea').attr("contenteditable","false");

                                            makeFunction($(this).attr("data"))
                                        }
                                    }
                                    if($(this).attr('data-is_save') == '1' && reviewPopup == true && markingmethod !='student_self_marking'){

                                        $("#reviewModal_{{$practise['id']}}").modal('toggle');

                                    }

                                $('.btnSubmits_temp').attr('disabled','disabled');
                                var is_save = $(this).attr('data-is_save');
                                $('.is_save:hidden').val(is_save);
                                $.ajax({
                                    url: '<?php echo URL('save-write-atend-up-role-play'); ?>',
                                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                                    type: 'POST',
                                    data: $('.save_writing_at_end_up_form_role_play_new_<?php echo $practise['id'];?>').serialize(),
                                    success: function (data) {
                                        $('.btnSubmits_temp').removeAttr('disabled');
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
</script>
<link rel="stylesheet" href="https://cdn.plyr.io/3.5.6/plyr.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5media/1.1.8/html5media.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/plyr/3.5.6/plyr.min.js"></script>

<script>

$(window).on('load', function() {

    <?php if($answerExists): ?>

        var colors = <?php echo json_encode($background_color_class) ?>;

        var user_answers_a = <?php echo json_encode($user_ans_student_a) ?>;
        console.log('----)',user_answers_a)
        var submit_answer_a = [];
        $('.qo_0_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_a[i]); //4
            if(isNaN(c_class) == false){
                $('.qo_0_{{$practise["id"]}}:eq('+i+')').addClass(colors[i]);
                $('.qo_0_{{$practise["id"]}}:eq('+i+')').addClass(' confirmed active-bg');
                $('.qo_0_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(c_class);
            } else {
                $('.qo_0_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(" ");
            }
        });

        $('.ao_0_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_a[i]);
            if(isNaN(c_class) == false){
                $('.ao_0_{{$practise["id"]}}:eq('+c_class+')').addClass(colors[i]);
                submit_answer_a.push({ "id": i , "value" : c_class});
            } else{
                submit_answer_a.push({ "id": i , "value" : " "});
            }
        });


        var user_answers_b = <?php echo json_encode($user_ans_student_b) ?>;
        var submit_answer_b = [];
        $('.qo_1_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_b[i]); //4
            if(isNaN(c_class) == false){
                $('.qo_1_{{$practise["id"]}}:eq('+i+')').addClass(colors[i]);
                $('.qo_1_{{$practise["id"]}}:eq('+i+')').addClass(' confirmed active-bg');
                $('.qo_1_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(c_class);
            } else {
                $('.qo_1_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(" ");
            }
        });

        $('.ao_1_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_b[i]);
            if(isNaN(c_class) == false){
                $('.ao_1_{{$practise["id"]}}:eq('+c_class+')').addClass(colors[i]);
                submit_answer_b.push({ "id": i , "value" : c_class});
            } else{
                submit_answer_b.push({ "id": i , "value" : " "});
            }
        });

        var user_answers_c = <?php echo json_encode($user_ans_student_c) ?>;
        var submit_answer_c = [];
        $('.qo_2_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_c[i]); //4
            if(isNaN(c_class) == false){
                $('.qo_2_{{$practise["id"]}}:eq('+i+')').addClass(colors[i]);
                $('.qo_2_{{$practise["id"]}}:eq('+i+')').addClass(' confirmed active-bg');
                $('.qo_2_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(c_class);
            } else {
                $('.qo_2_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(" ");
            }
        });

        $('.ao_2_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_c[i]);
            if(isNaN(c_class) == false){
                $('.ao_2_{{$practise["id"]}}:eq('+c_class+')').addClass(colors[i]);
                submit_answer_c.push({ "id": i , "value" : c_class});
            } else{
                submit_answer_c.push({ "id": i , "value" : " "});
            }
        });

        var user_answers_d = <?php echo json_encode($user_ans_student_d) ?>;
        var submit_answer_d = [];
        $('.qo_3_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_d[i]); //4
            if(isNaN(c_class) == false){
                $('.qo_3_{{$practise["id"]}}:eq('+i+')').addClass(colors[i]);
                $('.qo_3_{{$practise["id"]}}:eq('+i+')').addClass(' confirmed active-bg');
                $('.qo_3_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(c_class);
            } else {
                $('.qo_3_{{$practise["id"]}}:eq('+i+')').find('input.hidden').val(" ");
            }
        });

        $('.ao_3_{{$practise["id"]}}').each(function(i){
            var c_class = parseInt(user_answers_d[i]);
            if(isNaN(c_class) == false){
                $('.ao_3_{{$practise["id"]}}:eq('+c_class+')').addClass(colors[i]);
                submit_answer_d.push({ "id": i , "value" : c_class});
            } else{
                submit_answer_d.push({ "id": i , "value" : " "});
            }
        });



    <?php endif ?>
});
$(document).ready(function() {
  $(".form_{{$practise['id']}}").find('.question_option').on('click', function() {
 
    if($(".form_{{$practise['id']}}").find(".question_option").hasClass('confirmed')) {
    //  alert()
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("active-bg");
      $(this).addClass('active-bg')
      var bg_color = $(this).attr('data-bgcolor');
      $(".form_{{$practise['id']}}").find('.answer_option').removeClass(bg_color);
      $(this).toggleClass(bg_color);
      alert('dsd');
    } else {
       alert('ed');
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-one active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-two active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-three active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-four active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-five active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-six active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-seven active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-eight active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-nine active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-ten active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-eleven active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-twelve active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-thirteen active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-fourteen active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-fifteen active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-sixteen active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-seventeen active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-eighteen active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-ninteen active-bg");
      $(".form_{{$practise['id']}}").find(".question_option").removeClass("match-option-color-twenty active-bg");

      $(".form_{{$practise['id']}}").find(".question_option").addClass('bg-list-light-gray');
      $(this).addClass('active-bg');
      var bg_color = $(this).attr('data-bgcolor');
      $(this).toggleClass(bg_color );
    }

  });

  $(".form_{{$practise['id']}}").find('.answer_option').on('click', function() {
      if($(this).attr('data-is_save') == '1'){
          $(this).closest('.active').find('.msg').fadeOut();
      }else{
          $(this).closest('.active').find('.msg').fadeIn();
      }
    var reviewPopup = '{!!$reviewPopup!!}';
    var markingmethod = '<?php echo isset($practise["markingmethod"])?$practise["markingmethod"]:""; ?>';
    
            if(markingmethod =="student_self_marking"){
                if($(this).attr('data-is_save') == '1'){

                    $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.practise_div').html("");
                    var fullView= $("#p_{{$practise['id']}}").clone();
                    $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.practise_div_{{$practise["id"]}}').empty().append(fullView);
                    $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").modal('toggle');
                    // $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.list-buttons').css("display","none");
                    $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.alert').remove()
                }
            }
            if($(this).attr('data-is_save') == '1' && reviewPopup == true && markingmethod !='student_self_marking'){

                $("#reviewModal_{{$practise['id']}}").modal('toggle');

            }

    var $this= $(this)
    var current_roleplay_card = $this.attr('data-k');
    if($(".form_{{$practise['id']}}").find(".question_option").hasClass('active-bg')){

      if( $(this).hasClass('match-option-color-one')) {
        $(this).removeClass('match-option-color-one');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-one').removeClass('match-option-color-one').removeClass('confirmed').removeClass('active-bg');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');

      }
      else if( $(this).hasClass('match-option-color-two')) {
        $(this).removeClass('match-option-color-two');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-two').removeClass('match-option-color-two').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
          $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-three')) {
        $(this).removeClass('match-option-color-three');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-three').removeClass('match-option-color-three').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
          $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-four')) {
        $(this).removeClass('match-option-color-four');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-four').removeClass('match-option-color-four').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
          $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-four')) {
        $(this).removeClass('match-option-color-four');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-four').removeClass('match-option-color-four').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }

      else if( $(this).hasClass('match-option-color-five')) {
        $(this).removeClass('match-option-color-five');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-five').removeClass('match-option-color-five').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-six')) {
        $(this).removeClass('match-option-color-six');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-six').removeClass('match-option-color-six').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-seven')) {
        $(this).removeClass('match-option-color-seven');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-seven').removeClass('match-option-color-seven').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-eight')) {
        $(this).removeClass('match-option-color-eight');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-eight').removeClass('match-option-color-eight').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-nine')) {
        $(this).removeClass('match-option-color-nine');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-nine').removeClass('match-option-color-nine').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-ten')) {
        $(this).removeClass('match-option-color-ten');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-ten').removeClass('match-option-color-ten').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-eleven')) {
        $(this).removeClass('match-option-color-eleven');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-eleven').removeClass('match-option-color-eleven').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-twelve')) {
        $(this).removeClass('match-option-color-twelve');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-twelve').removeClass('match-option-color-twelve').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-thirteen')) {
        $(this).removeClass('match-option-color-thirteen');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-thirteen').removeClass('match-option-color-thirteen').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-fourteen')) {
        $(this).removeClass('match-option-color-fourteen');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-fourteen').removeClass('match-option-color-fourteen').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-fifteen')) {
        $(this).removeClass('match-option-color-fifteen');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-fifteen').removeClass('match-option-color-fifteen').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-sixteen')) {
        $(this).removeClass('match-option-color-sixteen');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-sixteen').removeClass('match-option-color-sixteen').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-seventeen')) {
        $(this).removeClass('match-option-color-seventeen');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-seventeen').removeClass('match-option-color-seventeen').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-eighteen')) {
        $(this).removeClass('match-option-color-eighteen');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-eighteen').removeClass('match-option-color-eighteen').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-ninteen')) {
        $(this).removeClass('match-option-color-ninteen');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-ninteen').removeClass('match-option-color-ninteen').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
      else if( $(this).hasClass('match-option-color-twenty')) {
        $(this).removeClass('match-option-color-twenty');
        $(".form_{{$practise['id']}}").find('.question_option.match-option-color-twenty').removeClass('match-option-color-twenty').removeClass('confirmed');
        $(".form_{{$practise['id']}}").find('.question_option').addClass('bg-list-light-gray');
        $(this).find('input').val('');
      }
       else {
        var chosen_option = $(".form_{{$practise['id']}}").find('.question_option.active-bg').attr('data-bgcolor');
        $(".form_{{$practise['id']}}").find('.answer_option').removeClass(chosen_option);
        $(this).addClass(chosen_option);
        $(".form_{{$practise['id']}}").find('.question_option.'+chosen_option).addClass('confirmed');

        //var selected_answer = $(".form_{{$practise['id']}}").find('.question_option.'+chosen_option).attr('data-key');
        var selected_question = $(".form_{{$practise['id']}}").find('.question_option.active-bg').attr('data-key');
        var current_roleplay_card_key = $(".form_{{$practise['id']}}").find('.question_option.active-bg').attr('data-k');
        var selected_answer = parseInt(  $(this).data('key') );
        $(".form_{{$practise['id']}}").find('.qo_'+current_roleplay_card_key+"_{{$practise['id']}}").find('.hidden:eq('+selected_question+')').val("");
        $(".form_{{$practise['id']}}").find('.qo_'+current_roleplay_card_key+"_{{$practise['id']}}").find('.hidden:eq('+selected_question+')').val(selected_answer);
      }

    } else {
      $('.alert-success').hide();
      $('.alert-danger').show().html("Please select any question.").fadeOut(8000);
    }
  });




  $(document).on('click','.submitBtn_{{$practise["id"]}}' ,function(e) {
    e.preventDefault();
    if($(this).attr('data-is_save') == '1'){
          $(this).closest('.active').find('.msg').fadeOut();
      }else{
          $(this).closest('.active').find('.msg').fadeIn();
      }
    var reviewPopup = '{!!$reviewPopup!!}';
        var markingmethod = '<?php echo isset($practise["markingmethod"])?$practise["markingmethod"]:""; ?>';
        if(markingmethod =="student_self_marking"){
            if($(this).attr('data-is_save') == '1'){
              // $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").removeClass('component-two-click');
              // $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('#practise_div').html("");
              var fullView= $("#p_{{$practise['id']}}").clone();
              $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.practise_div_{{$practise["id"]}}').empty().append(fullView);
              $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").modal('toggle');
              // $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.list-buttons').css("display","none");
              $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.alert').css("display","none !important");
              $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.btnSubmits').remove();
              $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.alert').remove();
              $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.textarea').attr("contenteditable","false");
              $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.form-check-inline').css("pointer-events","none");
                var tempInc = 0;
                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.main-audio-record-div').each(function(){
                    $(this).parent().prepend("<div class='append_"+tempInc+" myclass audio-player ' data="+tempInc+" style='    position: relative;display: flex;align-items: center;margin-bottom: 2rem;'></div>")
                    tempInc++;
                });

                $("#selfMarking_{{isset($practise['id'])?$practise['id']:''}}").find('.main-audio-record-div').each(function(){
                  $(this).remove()
                });
                // popupRoleplay();
            }
        }
        if($(this).attr('data-is_save') == '1' && reviewPopup == true && markingmethod !='student_self_marking'){

            $("#reviewModal_{{$practise['id']}}").modal('toggle');

        }

      $(this).attr('disabled','disabled');
      var $this = $(this);
      var is_save = $(this).attr('data-is_save');
      $('.is_save:hidden').val(is_save);
      $.ajax({
        url: '<?php echo URL('save-match-answer-single-image-speaking-up'); ?>',
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        type: 'POST',
        data: $('.form_'+"{{$practise['id']}}").serialize(),
        success: function (data) {
          $this.removeAttr('disabled');
          if(data.success){
            $('.alert-danger').hide();
            $('.alert-success').show().html(data.message).fadeOut(8000);
          } else {
            $('.alert-success').hide();
            $('.alert-danger').show().html(data.message).fadeOut(8000);
          }
        }
      });
    // }
  });
});
</script>

<script src="{{asset('public/js/audio-recorder/WebAudioRecorder.min.js')}}"></script>
