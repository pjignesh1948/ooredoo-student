@extends('layouts.app')
@section('content')

        <style type="text/css">
			.notification-row:hover {
			    cursor: pointer;
			}
        </style>
		<main class="dashboard">
			<div class="container-fluid">
				<div class="row">
					@include('common.sidebar')
					<!-- /. Sidebar-->
					<section class="main col-sm-12">
						<div class="p-3">
							<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
								<div class="row justify-content-center">
								   <h1 class="pageheading m-auto"><span><i class="fas fa-calendar-alt" aria-hidden="true"></i></span>
								      Class Timetables</h1>
								</div>
								<div class="row">
									<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 partA">
										<div class="dropdown-div mt-3">
											<div class="class-dropdown mb-2">
												<span class="sidefilter-heading d-block">Select Class</span>
												<select class="custom-select2-dropdown-nosearch course_dropdown" id="course_dropdown" style="min-width: 300px;">
													@if(!empty($class))
													 @foreach($class as $key => $value)
													   <option value="{{ $value['_id'] }}">{{ $value['class_name'] }}</option>
													 @endforeach
													@endif
												</select>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div id="t-table" class="mt-3">
							@if(!empty($timetable))
							<div class="main__content main__content_full ieuk-fdbk px-3" style="text-align:center;height: 800px;">
							    <object data="https://s3.amazonaws.com/imperialenglish.co.uk/{{ $timetable['timetable'] }}" type="application/pdf" width="70%" height="100%">
								 <div class="col-12 col-sm-12 col-xl-12 mt-3 mb-5">
									<a href="https://s3.amazonaws.com/imperialenglish.co.uk/{{ $timetable['timetable'] }}" class="btn btn-primary update_profile_btn" target="_blank" id="update_profile_btn">Get Timetable</a>
								</div>
							     </object>
							    @php /*    <embed src="https://s3.amazonaws.com/imperialenglish.co.uk/{{ $timetable['timetable'] }}" type="application/pdf" width="70%" height="800px" /> <iframe src="https://docs.google.com/viewer?url=https://s3.amazonaws.com/imperialenglish.co.uk/{{ $timetable['timetable'] }}?v={{$randomNo}}&embedded=true" frameborder="0" width="50%" height="900"></iframe> */ @endphp
						    </div>
						    @else
						    <div class=" w-100 norecorddata">
			                    <div class="main__content" id="image_class" style="display: block;">
			                        <div class="row text-center">
			                            <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
			                                <img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
			                                <p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
			                            </div>
			                        </div>
			                    </div>
			                </div>
						    @endif
					   </div>
				</div>
			</div>
		</main>
		<div style="margin-top:30px;"></div>
		<script type="text/javascript">
		    $(document).ready(function() {
		        $(document).on('change','#course_dropdown',function(){
		            var class_id = $('#course_dropdown').val();
		            $("#cover-spin").fadeIn();
			        $.ajax({
			            url: "{{ route('timetable_by_class.get') }}",
			            method: 'POST',
			            headers: {
		                'X-CSRF-TOKEN': '{{ csrf_token() }}'
		                },
			            data: { class_id: class_id },
			            success: function(response) {
			            	$("#cover-spin").fadeOut();
			            	if(response.success){
			            	     $("#t-table").empty().append(response.html);

			                }
			            },
			            error: function(xhr, status, error) {
			            }
			        });
		        });
		    });
		</script>
@endsection