@extends('layouts.app')
@section('content')
<style>
	.menu-option{
		display:none;
	}
</style>
<link href="{{ asset('public/css/_login.css') }}?n={{ env('CACTH') }}" rel="stylesheet">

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
		</div>
	</div>

	<div class="login-form w-45 d-flex flex-wrap justify-content-center align-items-center ieuk-forgtpp">
		<div class="back-button">
			<a href="<?php echo URL('/')?>">
				<img src="{{ asset('public/images/icon-back.svg')}}" alt="Back" class="img-fluid">
			</a>
		</div>
		<div class="login">
			<div class="login-heading" style="margin-bottom: 0rem !important;">
				<div class="heading-icon">
					<img src="{{asset('public/images/icon-forget-password.svg')}}" alt="Student login" class="img-fluid">
				</div>
				<h1><strong>Forgot</strong> Password</h1>
                <p>Enter your registered e-mail </p>
			</div>
			<div class="login__form">
				<form action="" id="my_form" method="post" onsubmit="return false;">
					<div class="form-group form-group__verification_error" id="error_message">
						<em class="d-flex">
							<span class="error-img">
								<img src="{{ asset('public/images/icon-invalid-code.svg')}}" alt="">
							</span>
							<span class="error-text"></span>
						</em>
					</div>
					<div class="form-group form-group__verification_error" id="success_message">
						<em class="d-flex">
							<span class="success-img">
								<img src="{{ asset('public/images/icon-invalid-code.svg') }}" alt="">
							</span>
							<span class="success-text"></span>
						</em>
					</div>

					<div class="form-label-group form-label-group__last mt-4" style="margin-bottom:0rem !important;">
						<input type="email" class="form-control form-control__email" placeholder="" name="user_email" id="user_email"  autocomplete="off">
						<label for="user_email">Email</label>
						<div class="invalid-feedback">Invalid E-mail</div>
					</div>
                    <div class="form-label-group" id="seluser">
                    </div><br>
					<div class="form-group form-group__button">
						<button type="submit" class="btn btn-danger btn-sm mb-2">Recover</button>
					</div>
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
			url: '{{ URL("forgotpassword_post") }}',
			data : $("#my_form").serialize(),
			dataType: "json",
			success: function(res) {
				if(!res.success){
                  if(!res.student_id_status){
                        $("#error_message .error-text").text(res.message);
                        $("#error_message").show();
                        $("#success_message .success-text").text('');
                        $("#success_message").hide();
                   }else{
                    let users = res.studentNewIds;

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
					$("#success_message .success-text").text(res.message);
					$("#success_message").show();
					$("#error_message .error-text").text('');
					$("#error_message").hide();
				}
				$("#my_form").find("input[type='submit']").prop("disabled",false);
				$("#my_form").find("input[type='submit']").attr("value","Recover");
				$("#my_form").find("button[type='submit']").prop("disabled",false);
				$("#my_form").find("button[type='submit']").text("Recover");
			}
		});
		return false;
	}
})
</script>
<script>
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
