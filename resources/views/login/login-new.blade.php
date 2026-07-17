@extends('layouts.app')
@section('content')
<style>
	.menu-option{
		display:none;
	}
</style>
<link href="{{ asset('public/css/_login.css') }}?n={{ env('CACTH') }}" rel="stylesheet">
<div class="login-chatsupport">
	<a href="javascript:void(0);" class="login-expand-chat-support">
		<img src="{{ asset('public/images/task-chat-support.png') }}" alt="Chat Support" style="width:50px;">
	</a>
</div>
<div class="login-main d-flex flex-wrap">
	<div class="w-55 login-sidebar">
		<div class="logo mb-5">
			<img src="{{ asset('public/images/logo-main.svg') }}" alt="IEUK Student" class="img-fluid" width="100%">
		</div>
		<div class="login-slider">
			<div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
				<div class="carousel-inner">
					<div class="carousel-item active">
						<img src="{{asset('public/images/ieuk-mobile-logo.png')}}" class="d-block" alt="Digital Learning">
						<div class="carousel-caption">
							<h2>British Standard, Quality and Qualification</h2>
						</div>
					</div>
					<div class="carousel-item">
						<img src="{{asset('public/images/icon-digital-learning.svg')}}" class="d-block w-100" alt="Digital Learning">
						<div class="carousel-caption">
							<h2>Digital Learning</h2>
							<p>Welcome to the world of Imperial English UK, a place where there is no limit to what you can achieve. </p>
						</div>
					</div>
					<div class="carousel-item">
						<img src="{{asset('public/images/icon-creative-learning.svg')}}" class="d-block w-100" alt="Creative Learning">
						<div class="carousel-caption">
							<h2>Creative Learning</h2>
							<p>Task based activities to stimulate your mind and encourage analysis of performance to develop as an independent learner. </p>
						</div>
					</div>
					<div class="carousel-item">
						<img src="{{asset('public/images/icon-graded-learning.svg')}}" class="d-block w-100" alt="Graded Learning">
						<div class="carousel-caption">
							<h2>Graded Learning</h2>
							<p>Exposure to authentic, natural models of English designed to meet your needs & requirements.</p>
						</div>
					</div>
				</div>
				<ol class="carousel-indicators">
					<li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
					<li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
					<li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
					<li data-target="#carouselExampleCaptions" data-slide-to="3"></li>
				</ol>
			</div>
			<div class="row w-100">
				<div class="col-12 col-md-12 media_buttons">
					<a href="https://play.google.com/store/apps/details?id=com.ieuk_student&hl=en_IN&gl=US" target="_blank">
						<img style="width: 40%;max-width: 190px;margin-top: 10px;margin-right: 15px;" alt="Google Play" src="{{ asset('public/images/ieuk-student-app-playstore.png') }}">
					</a>
					<a href="https://www.youtube.com/watch?v=vQ1XZXSY0Ng" target="_blank">
						<img style="width: 40%;max-width: 190px;margin-top: 10px;" alt="instructions" src="{{ asset('public/images/ieuk-student-app.png') }}">
					</a>
				</div>
			</div>
			<div class="media_icons mt-3 mt-md-5 text-center text-md-left mb-3 mb-md-0">
				<a href="https://www.facebook.com/IEUK1" target="_blank"><i class="fa-brands fa-facebook-f mr-3"></i></a>
		    <a href="https://www.instagram.com/imperial_english_uk/" target="_blank"><i class="fa-brands fa-instagram mr-3"></i></a>
		    <a href="https://www.linkedin.com/company/imperial-english-uk/" target="_blank"><i class="fa-brands fa-linkedin-in mr-3"></i></a>
		    <a href="https://www.youtube.com/channel/UC7dCskN5FgYjbzSLCrDOEUw" target="_blank"><i class="fa-brands fa-youtube mr-3"></i></a>
			</div>
		</div>
	</div>

	<div class="login-form w-45 d-flex flex-wrap justify-content-center align-items-center">
		<div class="login">
			<div class="login-heading">
				<div class="heading-icon">
					<img src="{{asset('public/images/icon-login-user.svg')}}" alt="Student login" class="img-fluid">
				</div>
				<h1><strong>Student</strong> Login</h1>
			</div>
			<div class="login__form">
				<form action="" id="my_form" autocomplete="off" method="post" onsubmit="return false;">
					<input autocomplete="false" name="hidden" type="text" style="display:none;">
					@if(session()->has('message'))
	                	<div class="form-group form-group__verification_error" id="error_message1">
							<em class="d-flex">
								<span class="error-img">
									<img src="{{ asset('public/images/icon-invalid-code.svg') }}" alt="">
								</span>
								<span class="error-text" style="max-width:300px;">{{ session()->get('message') }}</span>
							</em>
						</div>
	                @endif

					<div class="form-group form-group__verification_error" id="error_message">
						<em class="d-flex">
							<span class="error-img">
								<img src="{{ asset('public/images/icon-invalid-code.svg') }}" alt="">
							</span>
							<span class="error-text" style="max-width:300px;"></span>
						</em>
					</div>
					<div class="form-label-group">
						<input type="text" class="form-control form-control__email" placeholder="" name="user_email" id="user_email"  autocomplete="off">
						{{-- <label for="user_email">Email / Student ID</label> --}}
						<label for="user_email">Email / Course Code</label>
						<div class="invalid-feedback">Invalid E-mail</div>
					</div>
					<div class="form-label-group form-label-group__last position-relative" style="margin-bottom: 0rem !important;">
						<input type="password" class="form-control form-control__password" autocomplete="off" placeholder="" name="user_password" id="user_password">
						<label for="user_password">Password</label>
                        <i id="eye-icon" class="fa fa-eye" style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>

						<div class="invalid-feedback">Invalid password</div>
					</div>
                    <div class="form-label-group" id="seluser">
                    </div>
					<button type="submit" class="btn btn-danger btn-sm mb-2 mt-2">Sign In</button>
					<p><a href="<?php echo URL('forgot-password')?>">Forgot your password?</a></p>
				</form>

			</div>
		</div>
	</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.touchswipe/1.6.19/jquery.touchSwipe.min.js"></script>

<script type="text/javascript">

	$(".carousel .carousel-inner").swipe({
  swipeLeft: function (event, direction, distance, duration, fingerCount) {
    this.parent().carousel("next");
  },
  swipeRight: function () {
    this.parent().carousel("prev");
  },
  threshold: 0,
  tap: function (event, target) {
    window.location = $(this).find(".carousel-item.active a").attr("href");
  },
  excludedElements: "label, button, input, select, textarea, .noSwipe"
});

</script>

<script type="text/javascript">

$("#my_form").validate({
	rules: {
		user_password: {
			required: !0,
		},
		user_email: {
			required: !0,
		},
        new_student_id: {
            required: {
                depends: function() {
                    return $('input[name="new_student_id"]:checked').length === 0;
                }
            }
        }
    },
    messages: {
        new_student_id: {
            required: "Please select a Code."
        }
    },
    // errorPlacement: function (error, element) {
    //     if (element.attr("name") === "new_student_id") {
    //         $("#new_student_id_container").after(error);
    //     } else {
    //         error.insertAfter(element);
    //     }
    // },
    errorPlacement: function (error, element) {
        if (element.attr("name") === "new_student_id") {
            error.insertAfter("#new_student_id_container");
        } else {
            error.insertAfter(element);
        }
    },

    highlight: function(element) {
        $(element).closest('.radio-option').css('border', '1px solid red');
    },
    unhighlight: function(element) {
        $(element).closest('.radio-option').css('border', '1px solid #9fa9c5');
    },
	errorElement: "div",
	errorClass: "invalid-feedback",
	submitHandler: function(form) {
		$("#my_form").find("input[type='submit']").prop("disabled",true);
		$("#my_form").find("input[type='submit']").attr("value","Submitting...");
		$("#my_form").find("button[type='submit']").prop("disabled",true);
		$("#my_form").find("button[type='submit']").text("Submitting...");
		$.ajaxSetup({
			  headers: {
				  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			  }
		});
		$.ajax({
			type: "POST",
			url: '/login_post_new',
			data: $("#my_form").serialize(),
			dataType: "json",
			success: function(res) {
				console.log(res)
				if(!res.success){
                    if(!res.student_id_status){
                        $("#error_message .error-text").text(res.message);
                        $("#error_message").show();
                    }else{
                        let users = res.studentNewIds;
                        // let html = `
                        //     <label for="new_student_id" class="form-label-group">Select Code</label><br>
                        //     <select class="form-control form-control__email mt-2" name="new_student_id" id="new_student_id" style="border: none;border-bottom: 1px solid #9fa9c5;border-radius: 0;background-color: transparent;"><option value="">Select Code</option>
                        //         ${users.map(user => `<option value="${user.studentid}"><b>${user.studentid}</b></option>`).join('')}
                        //     </select>
                        // `;
                        // let html = `
                        //     <label for="new_student_id" class="form-label-group">Select Code</label><br><br>
                        //     <div id="new_student_id_container" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
                        //         ${users.map((user, index) => `
                        //             <div class="radio-option" style="flex: 1 0 30%; display: flex; align-items: center; justify-content: center; padding: 10px; background-color: #f8f8f8; border-radius: 5px; border: 1px solid #9fa9c5; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;">
                        //                 <input type="radio" class="form-check-input" name="new_student_id" id="student_${user.studentid}" value="${user.studentid}" style="visibility: hidden; position: absolute;">
                        //                 <label class="form-check-label" for="student_${user.studentid}" style="color: #333; font-weight: bold; display: inline-block;">
                        //                     ${user.studentid}
                        //                 </label>
                        //             </div>
                        //         `).join('')}
                        //     </div>
                        //     <div class="invalid-feedback">Please select a user.</div> <!-- Custom error message -->
                        // `;
                        // $('#seluser').empty().append(html);
                        // let html = `
                        //     <label for="new_student_id" class="form-label-group">Select Code</label><br><br>
                        //     <div id="new_student_id_container" style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: space-between;">
                        //         ${users.map((user, index) => `
                        //             <div class="radio-option" style="width: calc(33.333% - 12px); min-width: 130px; display: flex; align-items: center; justify-content: center; padding: 6px 8px; background-color: #f8f8f8; border-radius: 5px;cursor: pointer; box-sizing: border-box;">
                        //                 <input type="radio" class="form-check-input" name="new_student_id" id="student_${user.studentid}" value="${user.studentid}" style="visibility: hidden; position: absolute;">
                        //                 <label class="form-check-label" for="student_${user.studentid}" style="color: #333; font-weight: 500; font-size: 18px; display: inline-block; cursor: pointer;">
                        //                     ${user.studentid}
                        //                 </label>
                        //             </div>
                        //         `).join('')}
                        //     </div>
                        //     <div class="invalid-feedback" style="text-align: center; display: none;">Please select a user.</div>
                        // `;
                        // $('#seluser').empty().append(html);
                        let html = `
    <label for="new_student_id" class="form-label-group">Select Code</label><br><br>
    <div id="new_student_id_container" style="
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        justify-items: center;
    ">
        ${users.map((user, index) => `
            <div class="radio-option" style="
                width: 100%;
                max-width: 150px;
                min-width: 100px;
                padding: 6px 8px;
                background-color: #f8f8f8;
                border-radius: 5px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                box-sizing: border-box;
                box-shadow: 0 0 6px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            ">
                <input type="radio" class="form-check-input" name="new_student_id" id="student_${user.studentid}" value="${user.studentid}" style="visibility: hidden; position: absolute;">
                <label class="form-check-label" for="student_${user.studentid}" style="
                    color: #333;
                    font-weight: 500;
                    font-size: 16px;
                    cursor: pointer;
                    text-align: center;
                    width: 100%;
                ">
                    ${user.studentid}
                </label>
            </div>
        `).join('')}
    </div>
    <div class="invalid-feedback" style="text-align: center; display: none;">Please select a user.</div>
`;
$('#seluser').empty().append(html);



                    }
				}else{
                    if(res.profile_page != '' ){
                        window.location = '{{ URL("/profile-create") }}';
                    }else{
                        $("#error_message .error-text").text('');
					    $("#error_message").hide();
					    window.location = '{{ URL("/") }}';
                    }
				}
				$("#my_form").find("input[type='submit']").prop("disabled",false);
				$("#my_form").find("input[type='submit']").attr("value","Sign In");
				$("#my_form").find("button[type='submit']").prop("disabled",false);
				$("#my_form").find("button[type='submit']").text("Sign In");
			}
		});
		return false;
	}
})
</script>

<script>
$(document).ready(function(){
	// setTimeout(() => {
	//   $('#error_message1').fadeOut();
	// }, 5000);
	$("#eye-icon").click(function(){
        $("#user_password").toggleClass('form-control__password_hidden');
        $("#user_password").toggleClass('form-control__password');

        $('.form-control__password').prop("type", 'password');
        $('.form-control__password_hidden').prop("type", 'text');

 	});
});
</script>

   <script type="text/javascript">
      (function(w,d,v3){
      w.chaportConfig = {
        appId : '62b6c7e3ae84592f3096d376',
        launcher: {
					show: false
				},
				appearance: {
					position: ['right', 20, 20],
					textStatuses: true
				}
      };
      if(w.chaport)return;v3=w.chaport={};v3._q=[];v3._l={};v3.q=function(){v3._q.push(arguments)};v3.on=function(e,fn){if(!v3._l[e])v3._l[e]=[];v3._l[e].push(fn)};var s=d.createElement('script');s.type='text/javascript';s.async=true;s.src='https://app.chaport.com/javascripts/insert.js';var ss=d.getElementsByTagName('script')[0];ss.parentNode.insertBefore(s,ss)})(window, document);

      window.chaport.on('ready', function () {
  			$(".login-expand-chat-support").click(function() {
    			window.chaport.open();
  			});
  		});
   </script>
<script>
// $(document).on('click', '.radio-option', function() {
//     // Unselect all options and reset their style
//     $('.radio-option').css({
//         'background-color': '#f8f8f8',
//         'border-color': '#9fa9c5',
//         'color': '#333'
//     });

//     // Select the clicked radio button and apply the selected style
//     $(this).css({
//         'background-color': '#d55b7d',
//         'border-color': '#d55b7d',
//         'color': '#fff'
//     });

//     // Find the radio button inside the clicked div and set it to checked
//     $(this).find('input[type="radio"]').prop('checked', true);
// });

// $(document).on('click', '.radio-option', function() {
//     // Reset all styles
//     $('.radio-option').css({
//         'border': '0px solid #9fa9c5',
//         'color': '#333'
//     });

//     // Set selected style (only border changes)
//     $(this).css({
//         'border': '2px solid #d55b7d',
//         'color': '#d55b7d'
//     });

//     // Check the radio button
//     $(this).find('input[type="radio"]').prop('checked', true);
// });
$(document).on('click', '.radio-option', function () {
    // Reset all styles
    $('.radio-option').css({
        'border': '0px solid #9fa9c5',
        'color': '#333',
        'box-shadow': '0 0 6px rgba(0, 0, 0, 0.1)'
    });

    // Set selected style with shadow
    $(this).css({
        'border': '0px solid #d55b7d',
        'color': '#d55b7d',
        'box-shadow': '0 0 10px rgba(213, 91, 125, 0.5)'
    });

    // Check the radio button
    $(this).find('input[type="radio"]').prop('checked', true);
});
</script>


@endsection
