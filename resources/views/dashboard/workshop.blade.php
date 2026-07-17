@extends('layouts.app')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&family=Roboto:wght@100;300;400;500;700&display=swap"
rel="stylesheet">
<!--<link href="{{asset('public/css/style.css')}}" rel="stylesheet">-->
<link rel="stylesheet" href="https://cdn.plyr.io/3.5.6/plyr.css">
<style>
	.mb-menu { display: none; }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/plyr/3.5.6/plyr.min.js"></script>

<div class="back d-block d-md-none">
	<a href="{{url('/')}}" class="btn btn-sm btn-light open-filter backbtn">
		<span class="mobonly"><img src="{{asset('public/images/icon-back-white.svg')}}" alt="" class="img-fluid" width="14px"></span>
	</a>
</div>


<main class="dashboard">
	<div class="container-fluid">
		<div class="row">
			@include('common.sidebar')
			<section class="main notes ieuk-wrm col-sm-12">
				<div class="summary-heading p-3">
					<a href="{{url('/')}}" class="back-button position-absolute"><i class="fa-solid fa-chevron-left"></i> back</a>
					<h1 class="text-center pageheading"><i class="fa fa-graduation-cap" aria-hidden="true"></i>Class Timetable</h1>
				</div>
				<div class="main__content progress-report">
					<div class="row">
						<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4 mb-4">
							<div class="progress-details">
								<h4>Schedule Details</h4>
								<div class="row p-3">
									<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
										<h6>Schedule Title</h6>
										<h5>{{$data['schedule_data']['title'] ?? ""}}</h5>
									</div>
									<div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3">
										<h6>Start Date</h6>
										<h5>{{date('d-m-Y',strtotime($data['schedule_data']['start_date'] ?? ""))}}</h5>
									</div>
									<div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3">
										<h6>End Date</h6>
										<h5>{{date('d-m-Y',strtotime($data['schedule_data']['end_date'] ?? ""))}}</h5>
									</div>
									<div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-6">
										<h6>Course Duration</h6>
										<h5>{{$data['schedule_data']['course_duration'] ?? ""}} hours</h5>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-4 mb-4">
							<div class="progress-details">
								<h4>Zoom Meeting Details</h4>
								<div class="row p-3">
									<div class="col-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                                        <h5>Zoom Meeting Id: {{$data['schedule_data']['zoom_meeting_id'] ?? ''}} </h5>
                                        <h5>Zoom Pin: {{$data['schedule_data']['zoom_pin']  ?? ''}}</h5>
                                        <a href="{{$data['schedule_data']['zoom_link'] ?? ''}}" class="btn btn-primary wes" target="_blank">Zoom Link</a>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-4 mb-4">
							<div class="progress-details">
								<h4>Trainer Details</h4>
								<div class="row pl-3 pr-3 pb-3">
									<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
										<div class="table-responsive">
											<table class="table border-0">
												<thead>
													<tr>
														<th>Trainer</th>
														<th>Name</th>
														<th>Email</th>
													</tr>
												</thead>
												<tbody>
													@if(isset($data['trainer_list']) && !is_null($data['trainer_list']) && !empty($data['trainer_list']))
                                                         @foreach ($data['trainer_list'] as $val)
                                                             <tr>
                                                                <td><img src="https://s3.amazonaws.com/imperialenglish.co.uk/{{$val['trainer_image']}}" style="max-width: 40px;border-radius:25px;"></td>
                                                                <td>{{$val['trainer_name'] ?? ''}}</td>
                                                                <td>{{$val['trainer_email'] ?? ''}}</td>
                                                             </tr>
                                                         @endforeach
													@else
													<tr>
														<td colspan="3">No Record Found</td>
													</tr>
													@endif
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mb-4">
							<div class="progress-details">
								<h4>WorkShops</h4>
								<div class="row pl-3 pr-3 pb-3">
									<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
										<div class="table-responsive">
											<table class="table border-0">
												<thead>
													<tr>
														<th>Title</th>
														<th>Workshop Date</th>
														<th>Documents</th>
													</tr>
												</thead>
												<tbody>
													@if(isset($data['schedule_data']['workshop_information'])&&!is_null($data['schedule_data']['workshop_information'])&&!empty($data['schedule_data']['workshop_information']))
                                                        @foreach($data['schedule_data']['workshop_information'] as $item)
                                                        <tr>
                                                            <td>{{$item['title']}}</td>
                                                            <td>{{ date('d-m-Y',strtotime($item['workshop_date'])) }}</td>
                                                            <td>-</td>
                                                        </tr>
                                                        @endforeach
													@else
													<tr>
														<td colspan="8">No Record Found</td>
													</tr>
													@endif
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			@endsection
