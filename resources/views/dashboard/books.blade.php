@extends('layouts.app')

@section('style')
<style type="text/css">
	.book-parent{
		transform: perspective(500px) rotateY(22deg) scale(0.9);
		z-index: 1;
		transition: all 0.2s ease;
		box-shadow: -2px 0 -1px #444, -4px 0 -2px #444, -6px 0 -3px #444, -8px 0 -4px #444, -10px 0 -5px #444;
		width: auto !important;
	}
	.book-parent:hover{
		transform: perspective(500px) rotateY(0deg) scale(1);
    box-shadow: none;
    z-index: 5;
	}
	.book-parent1:after{
		display: block;
	    content: '';
	    width: 100%;
	    height: 100px;
	    background: black;
	    position: absolute;
	    bottom: 0;
	    background: url(https://imperial-english.s3.eu-west-2.amazonaws.com/img/imgbg-shelf.png) top left repeat-x;
	    background-size: 300px 100px;
	    z-index: -1;
	    top: 297px;

	}
</style>
@endsection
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
					<div class="row"> 
						@foreach($books_data as $key=>$data)
							@if(!is_null($data['books']) && !empty($data['books']))
								@foreach($data['books'] as $book=>$bookdata)
									@if($bookdata['restriction'] == "both" || $bookdata['restriction'] == "student")
										<div class="col-sm-2  book-parent1" style="margin-bottom: 105px;cursor: pointer;">
											<a href="{{ route('readbook',$bookdata['_id']) }}">
												<div  class="book-parent">
													<img src="{{ env('S3URL') }}{{ $bookdata['thumb'] }}" width="226px" height="auto" style="">
													<div style="width: 226px;background-color: #e1e1e1;font-weight: 600;text-align: center;">{{ $bookdata['name'] }}</div>
												</div>
											</a>
										</div>
									@endif
								@endforeach
							@endif
						@endforeach
					</div>
				</div>
			</section>
		</div>
	</div>
</main>
@endsection

