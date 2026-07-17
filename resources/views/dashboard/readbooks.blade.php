@extends('layouts.app')
@section('content')
<?php 
$logo_type = "";
?>

<main class="dashboard">
	<div class="container-fluid dashboard-div">
		<div class="row">
			@include('common.sidebar')
			<section class="main col-sm-12">
				<div class="main__logo">
					@if(Session::get('logo_type_new') == 1)
						<a href="{{ url('/') }}" title="Imperial English UK" class="header-logo-left main-logo">
							<img src="{{ asset('/public/images/logo-blue.svg') }}" alt="Imperial English UK" class="img-fluid">
						</a>
					@elseif(Session::get('logo_type_new') == 2)
						<a href="{{ url('/') }}" title="Imperial English UK" class="header-logo-left a-logo"> 
							<img src="{{env('S3URL')}}{{Session::get('logo_img_new')}}" alt="Imperial English UK" class="img-fluid">
						</a>
						<a href="{{ url('/') }}" title="Imperial English UK" class="header-logo-left main-logo">
							<img src="{{ asset('/public/images/logo-blue.svg') }}" alt="Imperial English UK" class="img-fluid" >
						</a>
					@elseif(Session::get('logo_type_new') == 3)
						<a href="{{ url('/') }}" title="Imperial English UK" class="header-logo-left">
							<img src="{{env('S3URL')}}{{Session::get('logo_img_new')}}" alt="Imperial English UK" class="img-fluid">
						</a>
					@endif
					<a data-toggle="modal" data-target="#logout_popup" title="Logout" class="btn btn-danger float-right ieuklogoutbtn" style="padding: 0;border: none;min-width: 1%;">
						<img src="{{ asset('/public/images/icon-logout.svg') }}" alt="Logout" class="img-fluid deskonly d-none">
						<span class="mobonly"><img src="{{ asset('/public/images/mob-logbtn.png') }}" alt="Logout" class="img-fluid" width="24px" height="24px"></span>
					</a>
					<span class="dashboard-student-details float-right d-none d-md-block">
						<i class="fa fa-user-graduate"></i> {{ Session::get("first_name") }} {{ Session::get("last_name") }} ({{ Session::get("user_id_new") }})
					</span>
				</div>
				<div class="text-center w-100">
					<span class="dashboard-student-details d-block d-md-none">
						<i class="fa fa-user-graduate"></i> {{ Session::get("first_name") }} {{ Session::get("last_name") }} ({{ Session::get("user_id_new") }} )
					</span>
				</div>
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
				<div class="main__content">
					<div id="pdfContainer"></div>
					
					 	

				</div>
			</section>
		</div>
	</div>
</main>



<script type="text/javascript">
</script>
<style>
    #pdf-container {
        width: 100%;
        height: 600px; /* Set the height as needed */
        overflow: auto; /* Add a scrollbar if content overflows */
    }
</style>
<script type="text/javascript">
var url = '{{ $url }}';
console.log(url);
// Function to load PDF dynamically
function loadPDF(url) {
    var container = document.getElementById('pdfContainer');
    var iframe = document.createElement('iframe');
    iframe.style.width = '100%';
    iframe.style.height = '800px'; // You can set the height as needed
    container.appendChild(iframe);
    iframe.contentWindow.location.replace(url);
}

// Call the function with the PDF URL after the page has loaded
window.onload = function() {
    loadPDF(url);
};

	document.addEventListener('keydown', function(event) {
    if (
        (event.ctrlKey || event.metaKey) &&
        (event.key === 'u' || event.key === 'i' || event.key === 'U' || event.key === 'I')
    ) {
        event.preventDefault();
        alert('This action is not allowed.');
    }

    if (event.key === 'F12' || (event.ctrlKey || event.metaKey) && event.key === 'f12') {
        event.preventDefault();
        alert('This action is not allowed.');
    }
});
</script>
@endsection