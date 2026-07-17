
@extends('layouts.app')
@section('content')

<main class="dashboard">
	<div class="container-fluid">
		<div class="row">
			@include('common.sidebar')
			<!-- /. Sidebar-->
			<section class="main col-sm-12">
				@include('profile.menu')
				<!-- /. Management Slider-->
				
				<div class="main__content">
					<div class="row pb-3">
						<div class="col-12 col-sm-6 col-md-7 col-lg-8 col-xl-9">
							@if($policies)
							<h3 class="font-weight-bold mb-0 mt-2">Academy policies</h3>
							@endif
						</div>
						<div class="col-12 col-sm-6 col-md-5 col-lg-4 col-xl-3 justify-content-center d-flex">
							<div class="search-form">
								<div class="form-group mb-0">
									<input type="search search_box" class="form-control form-control-lg search_work_record newsearch" placeholder="Search" id="searchbox" aria-label="Search">
									<span class="icon-search">
										<img src="https://teacher.englishapp.uk/public/teacher/images/icon-search-pink.svg" alt="Search" class="img-fluid">
									</span>
								</div>
							</div>
							
							@if(isset($instration['getdocument']))
								@if(empty($instration['getdocument'] OR $instration['getvideo']))
				
								@else
									<span class="only-info-details float-right ml-3 m-0">
										<a href="javascript:void(0);" id="moreInfo"><i class="fas fa-info-circle"></i></a>
										<div class="info-details page-info-details">
											@foreach($instration['getdocument'] as $ins_doc)
											<div class="link1">
												<span><a href="#" id="openmodal" data-id="{{$ins_doc['document_url']}}"><i class="fa fa-file-alt"></i> Click to read</a> <span>{{$ins_doc['document_name']}}</span></span>
											</div>
											@endforeach
											@foreach($instration['getvideo'] as $ins_video)
											<div class="link1">
												<span><a href="#" id="openmodal_forvideo" data-id="{{$ins_video['video_url']}}" data-id2="{{$ins_video['video_id']}}"><i class="fa fa-file-alt"></i> Click to watch</a> <span>{{$ins_video['video_name']}}</span></span>
											</div>
											@endforeach
										</div>
									</span>
								@endif
							@endif
						</div>
					</div>
					<?php if(empty($policies)){?>
						<div class="row text-center">
							<div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
								<img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
								<p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Policies Found</p>
							</div>
						</div>
					<?php }else{?>
						 <div class=" w-100 norecorddata">
			                <div class="main__content" id="image_class" style="display: none;">
								<div class="row text-center">
									<div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
										<img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
										<p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
									</div>
								</div>
			                </div>
			            </div>
						<div class="d-flex flex-wrap align-items-center">
							<?php foreach($policies as $key=>$policy){?>
								<div class="policy text-center">
									<div class="policy__box">
										<div class="policy__date text-right" style="text-align: center !important;"><?php echo date("d-m-Y",strtotime($policy['policy_date']));?></div>
										<div class="policy__icon d-flex justify-content-center">
											<img src="{{ asset('public/images/icon-policy.svg') }}" alt="" class="img-fluid" width="70px">
										</div>
										<h4><?php echo $policy['title'];?></h4>
										<a href="" class="btn  btn-primary" target="_blank"data-toggle="modal" data-target="#view_policy_popup_{{$key}}">View</a>
									</div>
								</div>
								<!--Pop Up Model-->
								<div class="modal fade" id="view_policy_popup_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="cpd-policy-modalLabel"
								aria-hidden="true">
								<div class="modal-dialog modal-xl">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="cpd-policy-modalLabel">
											<i class="fa-solid fa-newspaper"></i> Policies
											</h4>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">×</span>
											</button>
										</div>
										<div class="modal-body text-center">
											<div id="pdf-policy-popup_{{$key}}"></div>
										</div>
										<div class="modal-footer justify-content-center">
											<button type="button" class="btn  btn-cancel" data-dismiss="modal">Close</button>
										</div>
									</div>
								</div>
							</div>
							<script type="text/javascript">
								$(document).ready(function() {
									var url="{{$policy['policy_file']}}";

									PDFObject.embed(url, "#pdf-policy-popup_{{$key}}",{height: "60rem"});});
								</script>


								<!-- /. Policy-->
							<?php }?>
						</div>
					<?php }?>
				</div>
			</section>
		</div>
	</div>
</main>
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
<script>
//$('.owl-carousel').trigger('to.owl.carousel',$('.owl-item .item a.active').attr('data-selected'));
    var count = 0;
    $("#searchbox").keyup(function() 
    {
        var filter = $(this).val();
        $('.policy').each(function() {
            if ($(this).text().search(new RegExp(filter, "i")) < 0) {
                $(this).hide();
            } else {
                $(this).show();
            }

            
        });
        var temp= 0;
        var temp1= 0;
        $('.policy').each(function() {
            if(!$(this).is(':visible')){
                temp++;
            }               
            temp1++;
        });
      
        if(temp1 == temp){
            $("#image_class").show();
        }else{

            $("#image_class").hide();
        }
    });

</script>
@endsection