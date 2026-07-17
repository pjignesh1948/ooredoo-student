@extends('layouts.app')
@section('content')
@php
    $class_list = $class_list ?? [];
    $timetable = $timetable ?? [];
    $ratios = $ratios ?? [];
    $attendance = $attendance ?? [];
    $instration = $instration ?? [];
    $class_timetable = $class_timetable ?? [];
@endphp
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.4.0/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.0.0-rc.1/chartjs-plugin-datalabels.js" ></script>
<div class="filter d-block d-md-none">
	<a href="javascript:void(0)" class="btn btn-sm btn-light open-filter filterbtn">
		<span class="mobonly"><img src="{{asset('public/images/filter-options-mobile.png')}}" alt="" class="img-fluid" width="24px"></span>
	</a>
</div>
<aside class="filter-sidebar">
	<div class="heading d-flex flex-wrap justify-content-between">
		<h5><i class="fa fa-filter"></i> Filter</h5>
		<a href="javascript:void(0);" class="close-filter">
			<img src="{{asset('public/images/icon-close-filter-white.svg')}}" alt="" class="img-fluid" width="15px" style="margin-top: -2px;">
		</a>
	</div>
	<div class="filter-body">
		<div class="row">
			<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 partA">
				<span class="sidefilter-heading d-block sidefilter-heading">Select Class</span>
				<select class="custom-select2-dropdown-nosearch" style="min-width: 300px;" id="droppable_click_1">
					@foreach($class_list as $item)
						<option value="{{$item['id']}}">{{$item['class_name']}}</option>
					@endforeach
				</select>
			</div>
			<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-0 partB">
				<div class="filter-action-buttons">
					<?php if(isset($timetable) && !empty($timetable)) { ?>
						<a href="javascript:void(0);" class="btn btn-classic" id="view_timetable" data-toggle="modal" data-target="#select_learning_modal_ges"><i class="fas fa-calendar-alt"></i> View Timetable</a>
					<?php } ?>
				</div>
			</div>
			@if(!empty($instration) && (!empty($instration['getdocument']) || !empty($instration['getvideo'])))
				<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 filter-bottom">
					<a href="javascript:void(0);" id="moreInfo"><i class="fas fa-info-circle"></i></a>
					<div class="info-details">
						@foreach(($instration['getdocument'] ?? []) as $ins_doc)
						<div class="link1">
							<span><a href="#" id="openmodal" data-id="{{$ins_doc['document_url']}}"><i class="fa fa-file-alt"></i> Click to read</a> <span>{{$ins_doc['document_name']}}</span></span>
						</div>
						@endforeach
						@foreach(($instration['getvideo'] ?? []) as $ins_video)
						<div class="link1">
							<span><a href="#" id="openmodal_forvideo" data-id="{{$ins_video['video_url']}}" data-id2="{{$ins_video['video_id']}}"><i class="fa fa-file-alt"></i> Click to watch</a> <span>{{$ins_video['video_name']}}</span></span>
						</div>
						@endforeach
					</div>
				</div>
			@endif
		</div>
	</div>
</aside>
<!-- instruction popup -->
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
<!-- end instruction video -->
<main class="dashboard">
	<div class="container-fluid">
		<div class="row">
			@include('common.sidebar')
			<!-- /. Sidebar-->
			<section class="main ieuk-timetablem col-sm-12">
                <div class="profile-top-menu clearfix">
                    @include('profile.menu')
                </div>
                <style>
                    .profile-top-menu {
                        display: block !important;
                        visibility: visible !important;
                        opacity: 1 !important;
                        position: relative;
                        z-index: 20;
                        width: 100%;
                        clear: both;
                        overflow: visible;
                    }
                    .profile-top-menu::after {
                        display: table;
                        clear: both;
                        content: "";
                    }
                </style>
				<!-- /. Management Slider-->
				<div class="p-3">
					<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 pt-4">
						<div class="row justify-content-center">
							<div class="col-12 col-sm-7 col-md-6 col-lg-8 col-xl-8 d-none d-sm-block d-xl-none notes-selection">
								<select class="col-md-6 custom-select2-dropdown-nosearch" id="droppable_click_2">
									@foreach($class_list as $item)
									<option value="{{$item['id']}}">{{$item['class_name']}}</option>
									@endforeach
								</select>
							</div>
							<?php //dd($class_list)?>
							<div class="col-12 col-sm-6 col-md-6 col-lg-8 col-xl-8 d-none d-xl-block">
								<?php if(count($class_list)>2) { ?>
								<select class="col-md-6 custom-select2-dropdown-nosearch" id="droppable_click">
									@foreach($class_list as $item)
									<option value="{{$item['id']}}">{{$item['class_name']}}</option>
									@endforeach
								</select>
								<?php } else { ?>
								<ul class="nav nav-pills ieuk-ttbl" id="pills-tab" role="tablist">
								<?php $firstTimeTable = '';
								foreach($class_list as $i=>$class) {
									$curTimeTable = '';
									if(isset($timetable) && !empty($timetable)) {
										foreach($timetable as $timetables) {
											if($class['id'] == $timetables['class_id']) {
												$curTimeTable = $timetables['timetable'];
											}
										}
									}
									if($i == 0) {
										$firstTimeTable = $curTimeTable;
									}
								?>
									<li class="nav-item" data-timetable="<?php echo $curTimeTable;?>">
										<a class="nav-link <?php if($i == 0){?>active<?php }?>" id="class_<?php echo $class['id'];?>" data-toggle="pill" href="#class_<?php echo $class['id'];?>_tab" role="tab" aria-controls="class_<?php echo $class['id'];?>_tab" aria-selected="true"><?php echo $class['class_name'];?></a>
									</li>
								<?php } ?>
								</ul>
								<?php } ?>
							</div>
							<div class="col-8 col-sm-5 col-md-6 col-lg-4 col-xl-4">
								<div class="row">
									<div class="col-sm-12 col-md-9 col-lg-9 col-xl-10 common-search">
										<div class="search-form">
											<div class="form-group mb-0">
												<input type="search" class="form-control form-control-lg search_work_record newsearch" placeholder="Search" id="searchbox" aria-label="Search">
												<span class="icon-search">
													<img src="{{ asset('public/images/icon-search-pink.svg') }}" alt="Search" class="img-fluid">
												</span>
											</div>
										</div>
									</div>
									<div class="col-sm-12 col-md-3 col-lg-3 col-xl-2">
										<div class="filter">
											<a href="javascript:void(0)" class="btn btn-sm btn-light open-filter filterbtn">
												<img src="{{asset('public/images/filter-options-default.png')}}" alt="" class="img-fluid deskonly" width="20px">
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<?php if(!empty($class_list)) { ?>
					<div class="timetable main__content">
						<div class="tab-content" id="pills-tabContent">
							<?php foreach($class_list as $i=>$class) { ?>
							<div class="tab-pane fade show addclass <?php if($i == 0){?>active<?php }?>" id="class_<?php echo $class['id'];?>_tab" role="tabpanel" aria-labelledby="class_<?php echo $class['id'];?>">
								<div class="row">
									<div class="col-12 col-lg-5 attendance-summary">
										<h3 class="font-weight-bold">Attendance Summary</h3>
										<?php if(isset($ratios) && !empty($ratios)) {
											$mainRatio = array();
											foreach($ratios as $ratio) {
												if($ratio['class_id'] == $class['id']) {
													$mainRatio = $ratio;
												}
											}
											$mainRatio = array_merge([
												'total' => 0,
												'P' => 0,
												'L' => 0,
												'AAB' => 0,
												'AB' => 0,
											], $mainRatio);
										?>
										<div class="p-0">
											<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
												<div class="row text-center">
													<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 summary-box">
														<span class="summary-title" style="font-size:15px;">Total Hours</span>
														<strong><?php echo $mainRatio['total'];?></strong>
													</div>
													<!-- /. Summary box-->
													<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 summary-box">
														<span class="summary-title" style="font-size:15px;">Total Attended Hours</span>
														<strong style="color: #16D8D8;"><?php echo $mainRatio['P'];?></strong>
													</div>
													<!-- /. Summary box-->
													<div class="col-4 col-sm-4 col-md-4 col-lg-4 col-xl-4 summary-box">
														<span class="summary-title" style="font-size:15px;">Late</span>
														<strong style="color: #007bff;"><?php echo $mainRatio['L'];?></strong>
													</div>
													<!-- /. Summary box-->
													<!-- <div class="col-4 summary-box">
													<span class="summary-title">Attendance (%)</span>
													@if($mainRatio['P'] != 0 && $mainRatio['total'] != 0 )
													<strong><?php echo (100 * $mainRatio['P']) / $mainRatio['total'];?></strong>
													@endif
													</div>
													<?php } ?> -->
													<!-- /. Summary box-->
													<!-- /. Summary box-->
													<div class="col-4 col-sm-4 col-md-4 col-lg-4 col-xl-4 summary-box">
														<span class="summary-title" style="font-size:15px;">Authorised Absence</span>
														<strong style="color: #ff9100;"><?php echo $mainRatio['AAB'];?></strong>
													</div>
													<!-- /. Summary box-->
													<div class="col-4 col-sm-4 col-md-4 col-lg-4 col-xl-4 summary-box">
														<span class="summary-title" style="font-size:15px;">Absent</span>
														<strong style="color: #d84774;"><?php echo $mainRatio['AB'];?></strong>
													</div>
												</div>
											</div>

											<!-- summary title boxes-->
											<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
												<div class="row">
													<?php if(!empty($attendance)){?>
														<div class="attendance-chart col-12">
															<canvas id="attendance-chart-<?php echo $class['id'];?>" width="200" height="200"></canvas>
														</div>
													<?php } ?>

													<?php $pten = 1; ?>
													<script type="text/javascript">
										// charts
										var ctx = document.getElementById('attendance-chart-<?php echo $class['id'];?>');
										if (ctx && typeof Chart !== 'undefined') {
										var myDoughnutChart = new Chart(ctx, {
											type: 'doughnut',
											data: {
												labels: ['Present','Late','Absent','Authorised-Absence'],
												datasets: [{
													label: '# of Votes',
													data: [<?php if($mainRatio['P'] != 0 && $mainRatio['total'] != 0){ echo round((100 * $mainRatio['P']) / $mainRatio['total'],2);}?>,<?php if($mainRatio['L'] != 0 && $mainRatio['total'] != 0){ echo round((100 * $mainRatio['L']) / $mainRatio['total'],2);}?>,<?php if($mainRatio['AB'] != 0 && $mainRatio['total'] != 0){ echo round((100 * $mainRatio['AB']) / $mainRatio['total'],2);}?>,<?php if($mainRatio['AAB'] != 0 && $mainRatio['total'] != 0){ echo round((100 * $mainRatio['AAB']) / $mainRatio['total'],2);}?>],
													backgroundColor: [
													'#16D8D8',
													'#007bff',
													'#d84774',
													'#ff9100'
													],
													borderColor: [
													'#fff',
													'#fff'
													],

													borderWidth: 5,
													hoverBorderColor: [
													'#fff',
													'#fff'
													]
												}]
											},
											options: {
												plugins: {
													tooltip: {
														callbacks: {
															label: function(context) {
																console.log(context);
																let label = '';
																if (context.parsed !== null) {
																	label += ' '+context.parsed+'%';
																}
																return label;
															}
														}
													}
												}
											}

										});
										}
									</script>
								</div>
							</div>
						</div>
					</div>
					<!-- /. Attendance Summary-->
					<div class="col-12 col-lg-7 attendace-log">
						<div class="log__heading d-flex flex-wrap justify-content-left">
							<h3 class="font-weight-bold" style="width: 100%;">Attendance Log</h3>

							<div class="log__heading_right">
								<ul class="list-unstyled list-inline">
									<li class="list-inline-item present">
										P : Present
									</li>
									<li class="list-inline-item aab">
										AAB : Authorised Absence
									</li>
									<li class="list-inline-item late">
										L : Late
									</li>
									<li class="list-inline-item absent">
										AB : Absent
									</li>
								</ul>
							</div>
						</div>
						<!-- log heading-->
						
						<?php if(!empty($attendance)){?>
						<div class="log__detail">
							<table class="table table-borderless ieuktable-notsline">
								<thead class="thead-dark">
									<tr>
										<th scope="col">Date</th>
										<th scope="col">Start Time</th>
										<th scope="col">End Time</th>
										<th scope="col">Attendance</th>
										<th scope="col">Lesson Recordings</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($attendance as $att){
										if($att['class_id'] !== $class['id']){ continue;}
										?>
										<tr>
											<th scope="row">
												<?php echo date("D, d-m-Y",strtotime($att['class_date']));?>
											</th>
											<td><?php echo date("h:i",strtotime($att['start_time']));?></td>
											<td><?php echo date("h:i",strtotime($att['end_time']));?></td>
											<td class="absent"><?php 
											if($att['attendance'] == "1"){
												echo "<span class='list-inline-item present'>P</span>";
											}elseif($att['attendance'] == "4"){
												echo "<span class='list-inline-item late'>L</span>";
											}elseif($att['attendance'] == "3"){
												echo "<span class='list-inline-item absent'>AB</span>";
											}elseif($att['attendance'] == "2"){
												echo "<span class='list-inline-item aab'>AAB</span>";
											}
										?></td>
										<td>
											@php
											 $audioUrl = $att['getclassattendance']['audio_url'] ?? '';
											@endphp
											@if($audioUrl != '')
											   {{--<a href="#" onclick="copyToClipboard(this)" data-url="{{$audioUrl}}">Copy Audio Link</a> --}}
											   <a href="{{$audioUrl}}" target="_blank">View Recording</a>
											@else
											  - 
											@endif
										</td>
									</tr>
									<?php }?>
								</tbody>
							</table>
						</div>
						<?php }else{?>
							<div class="row text-center">
								<div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
									<img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
									<p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
								</div>
							</div>
						<?php }?>
				</div>
				<!-- /. Attendance Log-->
			</div>

		</div>
		<!-- tab <?php // echo $i;?>-->
	<?php }?>

</div>
<!-- /. tab content-->
</div>
<?php }else{?>
	<div class="row text-center">
		<div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
			<img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
			<p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
		</div>
	</div>
<?php }?>
</section>
</div>
</div>
</main>

<div class="modal fade" id="select_learning_modal_ges" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-sm modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><i class="fas fa-calendar-alt"></i> Select time table</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>                
			</div>
			<div class="modal-body text-center">
				<ul id="new-timetable" class="m-3">
                   <!--  @foreach($timetable as $data)
                        <li onclick="oprenModel('{{$data["timetable"]}}')">{{$data['title']}}</li>
                        @endforeach -->
                        <li class="list-unstyled">There is no Time table available for this class</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

              <div class="modal fade" id="view_timetable_popup" tabindex="-1" role="dialog" aria-labelledby="cpd-policy-modalLabel"
              aria-hidden="true">
              <div class="modal-dialog modal-xl">
              	<div class="modal-content">
              		<div class="modal-header">
						<!-- <img src="{{ asset('public/images/icon-modal-close.svg') }}" alt="close" class="img-fluid imageappend"> -->
						<h5 class="modal-title">
							<i class="fas fa-calendar-alt"></i> Time Table
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>   
						<!-- /. Modal Header top-->
					</div>
					<div class="modal-body text-center border-0">
							<iframe src=""  class="img-fluid imageappend" style='width: 1500px; height: 500px;'></iframe>
              			<!-- <div id="pdf-view-popup_0"></div> -->
              		</div>
					<div class="modal-footer justify-content-center">
						<button type="button" class="btn  btn-cancel" data-dismiss="modal">Close</button>
					</div>
              	</div>
              </div>
            </div>
            @php
    $firstTimeTable = $firstTimeTable ?? 'javascript:void(0);';
@endphp
<script type="text/javascript">
    (function ($) {
        'use strict';

        const classTimetableData = @json($class_timetable);
        const s3BaseUrl = 'https://s3.amazonaws.com/imperialenglish.co.uk/';

        function escapeHtml(value) {
            return $('<div>').text(value == null ? '' : String(value)).html();
        }

        function normaliseUrl(path) {
            const value = String(path || '').trim();

            if (!value) {
                return '';
            }

            if (/^https?:\/\//i.test(value)) {
                return value;
            }

            return s3BaseUrl + value.replace(/^\/+/, '');
        }

        function getTimetable(classId) {
            const records = Array.isArray(classTimetableData)
                ? classTimetableData
                : Object.values(classTimetableData || {});

            const record = records.find(function (item) {
                return String(item.class_id) === String(classId);
            });

            const timetables = record && Array.isArray(record.time_table)
                ? record.time_table
                : [];

            if (timetables.length === 0) {
                $('#new-timetable').html(
                    '<li class="list-unstyled">There is no timetable available for this class.</li>'
                );
                return;
            }

            let html = '';

            timetables.forEach(function (item) {
                const fileUrl = normaliseUrl(item.timetable);
                const title = escapeHtml(item.title || 'View Timetable');

                if (!fileUrl) {
                    return;
                }

                html += '<li class="list-unstyled mb-2">' +
                    '<a href="javascript:void(0);" class="open-timetable" ' +
                    'data-url="' + escapeHtml(fileUrl) + '">' +
                    title +
                    '</a></li>';
            });

            $('#new-timetable').html(
                html || '<li class="list-unstyled">There is no timetable available for this class.</li>'
            );
        }

        window.getTimetable = getTimetable;

        window.oprenModel = function (image) {
            const url = normaliseUrl(image);

            if (!url) {
                return;
            }

            $('.imageappend').attr('src', url);
            $('#view_timetable_popup').modal('show');
        };

        function selectedClassId() {
            const activeNavId = $('.nav-pills .nav-link.active').attr('id');

            if (activeNavId) {
                return activeNavId.replace(/^class_/, '');
            }

            return $('#droppable_click').val()
                || $('#droppable_click_1').val()
                || $('#droppable_click_2').val()
                || null;
        }

        $(document).ready(function () {
            const initialId = selectedClassId();

            if (initialId) {
                getTimetable(initialId);
            }

            $('.nav-pills .nav-item a').on('click', function () {
                const classId = String($(this).attr('id') || '').replace(/^class_/, '');

                getTimetable(classId);

                window.setTimeout(function () {
                    let timetable = $('.nav-pills .nav-item a.nav-link.active')
                        .parent()
                        .attr('data-timetable');

                    if (!timetable) {
                        timetable = 'javascript:void(0);';
                    }

                    $('#view_timetable').attr('href', timetable);
                }, 100);
            });

            $(document).on('click', '.open-timetable', function () {
                window.oprenModel($(this).attr('data-url'));
            });
        });
    })(jQuery);
</script>
<script>
	
	$(document).on('change',"#droppable_click",function(){
	 	var id = $(this).val();
	 	var new_id = "class_"+id+"_tab";
		if (typeof window.getTimetable === 'function') {
			window.getTimetable(id);
		}

	 	var get_rec     = $( "#droppable_click_1 option[value='"+id+"']" ).text();
		$( "#droppable_click option[value='"+id+"']" ).prop('selected', true);
		$("#select2-droppable_click_1-container").text(get_rec);

	 	$('.addclass').removeClass('show active');
	 	$("#"+new_id).addClass('show active');
		$('.nav-pills .nav-link').removeClass('active');
		$('#class_' + id).addClass('active').trigger('click');
	});

	$(document).on('change',"#droppable_click_1",function(){
	 	var id = $(this).val();
	 	var new_id = "class_"+id+"_tab";
		if (typeof window.getTimetable === 'function') {
			window.getTimetable(id);
		}
	 	var get_rec     = $( "#droppable_click option[value='"+id+"']" ).text();
		$( "#droppable_click_1 option[value='"+id+"']" ).prop('selected', true);
		$("#select2-droppable_click-container").text(get_rec);

	 	$('.addclass').removeClass('show active');
	 	$("#"+new_id).addClass('show active');
		$('.nav-pills .nav-link').removeClass('active');
		$('#class_' + id).addClass('active').trigger('click');
	});

	$(document).on('change',"#droppable_click_2",function(){
	 	var id = $(this).val();
	 	var new_id = "class_"+id+"_tab";
		if (typeof window.getTimetable === 'function') {
			window.getTimetable(id);
		}
	 	var get_rec = $("#droppable_click_1 option[value='"+id+"']" ).text();
		$( "#droppable_click_2 option[value='"+id+"']" ).prop('selected', true);
		$("#select2-droppable_click_1-container").text(get_rec);

	 	$('.addclass').removeClass('show active');
	 	$("#"+new_id).addClass('show active');
		$('.nav-pills .nav-link').removeClass('active');
		$('#class_' + id).addClass('active').trigger('click');
	});
</script>
<script>
function copyToClipboard(element) {
    var audioUrl = element.getAttribute("data-url");
    var tempInput = document.createElement("input");
    tempInput.value = audioUrl;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand("copy");
    document.body.removeChild(tempInput);
    // alert("Audio link copied: " + audioUrl);
    alert("Audio link copied!");
}
</script>
@endsection
