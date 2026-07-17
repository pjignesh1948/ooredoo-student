@extends('layouts.app')
@section('content')

<main class="dashboard">
	<div class="container-fluid">
		<div class="row">
			@include('common.sidebar')
			<!-- /. Sidebar-->
			<section class="main col-sm-12">
				@include('profile.menu')
				<div class="row w-100">
					<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 pt-3">
						@if($instration)
						@if(empty($instration['getdocument'] OR $instration['getvideo']))
					
						@else
						<span class="only-info-details float-right">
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
				<!-- /. Management Slider-->
				<div class="main__content">
					<?php if(empty($response)) { ?>
					<div class="row text-center">
						<div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
							<img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
							<p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
						</div>
					</div>
					<?php } ?>
					<?php foreach($response as $i=>$item){
						?>
						<div class="row">
							<div class="col-12 col-md-12 col-xl-6 fee-detail">
								<h3 class="tl_1">Fee Details</h3>

								<div class="fee-detail__box">
									<div
									class="fee-detail__box_heading d-flex flex-wrap align-items-center justify-content-between">
									<h4>
										Total fees
										<strong><?php echo $item['currency'];?> <?php echo $item['total_fee'];?></strong>
									</h4>

									<a href="" id="view_invoice" class="btn btn-primary btn-icon" target="_blank" data-toggle="modal" data-target="#view_invoice_popup_{{$i}}">
									<i class="fa-solid fa-file-invoice-dollar"></i>
										Invoice
									</a>
								</div>
								<!--Popup model-->
								<div class="modal fade" id="view_invoice_popup_{{$i}}" tabindex="-1" role="dialog" aria-labelledby="cpd-policy-modalLabel" aria-hidden="true">
									<div class="modal-dialog modal-xl">
										<div class="modal-content">
											<div class="modal-header">
												<h5 class="modal-title" id="cpd-policy-modalLabel">
													<i class="fa-solid fa-file-invoice-dollar"></i> Fees - Invoice
												</h5>
												<button type="button" class="close" data-dismiss="modal" aria-label="Close">
													<span aria-hidden="true">×</span>
												</button>
											</div>
											<!-- /. Modal Header top-->
											<div class="modal-body text-center border-0">
												<div id="pdf-invoice-popup_{{$i}}"></div>
											</div>
											<div class="modal-footer justify-content-center">
												<button type="button" class="btn  btn-cancel" data-dismiss="modal">Close</button>
											</div>
										</div>
									</div>
								</div>

							<script type="text/javascript">
								$(document).ready(function() {
									var url="{{$item['invoice']}}";

									PDFObject.embed(url, "#pdf-invoice-popup_{{$i}}",{height: "60rem"});});
								</script>
								<!--End Popup-->
								<?php $percentage = (100 * intval($item['paid_fee'])) / intval($item['total_fee']);
								$percentage = intval($percentage);
								?>
								<!-- /. box heading-->
								<div class="progress">
									<div class="progress-bar bg-success" role="progressbar" aria-valuenow="<?php echo $percentage;?>" style="width: <?php echo $percentage;?>%" aria-valuemin="0" aria-valuemax="100"></div>
								</div>

								<!-- /. progress -->
								<div class="row flex-wrap justify-content-center">
									<div class="pending-fees col-6 text-center">
										<h4>
											Total paid
											<strong><?php echo $item['currency'];?> <?php echo $item['paid_fee'];?></strong>
										</h4>
									</div>

									<!-- /. pending fees-->
									<div class="pending-fees col-6 text-center">
										<h4>
											Remaining
											<strong><?php echo $item['currency'];?> <?php echo $item['due_fee'];?></strong>
										</h4>
									</div>
								</div>
							</div>
						</div>
					<?php //dd($item['transactions'])?>
						<!-- /. fee details -->
						<div class="col-12 col-xl-6 installment">
							<h3 class="tl_1">Installments</h3>

							<div class="installment__table">
								<?php if(isset($item['transactions']) && !empty($item['transactions'])){?>
									<table class="table ieuktable-notsline">
										<thead class="thead-dark">
											<tr>
												<th scope="col">Date</th>
												<th scope="col">Amount</th>
												<th scope="col" class="text-right">Receipt</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach($item['transactions'] as $key=>$transactions){?>
												<tr>
													<td scope="row"><?php echo date('d-m-Y',strtotime($transactions['date']));?></td>
													<td><?php echo $item['currency'];?> <?php echo $transactions['amount'];?></td>
													<td class="text-right">
														<a href="" id="view_receipt" data-link="{{$transactions['receipt']}}" target="_blank" class="btn btn-classic recipt" target="_blank" data-toggle="modal"><img src="{{ asset('public/images/icon-small-eye.png')}}" style="cursor: pointer;width:26px;"  alt="" class="img-fluid">
														</a>
													</td>
												</tr>
												<!--Popup model-->
												<div class="modal fade" id="popupfees" role="dialog" data-backdrop="static" data-keyboard="false">
													<div class="modal-dialog">
														<div class="modal-content">
															<div class="modal-header">
																<h4 class="modal-title"><i class="fas fa-file-alt"></i> Payment - Receipt</h4>
																<a href="" class="btn btn-primary" id="custom_download" style="display:none;margin-right: 2rem;" download>Download</a>
																<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																	<span aria-hidden="true">&times;</span>
																</button>
															</div>
															<div class="modal-body text-center">
																<div id="data"></div>
															</div>
															<div class="modal-footer justify-content-center">
																<button type="button" class="btn btn-cancel" data-dismiss="modal">Close</button>
															</div>
														</div>
													</div>
												</div>
												
												<!--End Popup-->
											<?php }?>
										</tbody>
									</table>
								<?php }?>
							</div>
						</div>
					</div>
				<?php }?>
			</div>
		</section>
	</div>
</div>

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

</main>
<?php 
if(!isset($item['transactions']) || empty($item['transactions'])){
	$firstTimeTable = "javascript:void(0);";
}
?>

<script type="text/javascript">
	$(document).ready(function() {
		$(".ilp-heading .nav-pills .nav-item a").on('click',function() {
			setTimeout(function(){
				var timetable = $(".ilp-heading .nav-pills .nav-item a.nav-link.active").parent().attr("data-timetable");
				if(timetable == ""){
					timetable = 'javascript:void(0);';
				}
				$("#view_invoice").attr("href",timetable);
			},100);
		});
	});
</script>

<!--Receipt-->
<script type="text/javascript">
	$(document).ready(function() {
		$(".ilp-heading .nav-pills .nav-item a").on('click',function() {
			setTimeout(function(){
				var timetable = $(".ilp-heading .nav-pills .nav-item a.nav-link.active").parent().attr("data-timetable");
				if(timetable == ""){
					timetable = 'javascript:void(0);';
				}
				$("#view_receipt").attr("href",timetable);
			},100);
		});
	});
	// $(document).on('click',".recipt",function(){
 //  		var url = $(this).attr("data-link");
	// 	PDFObject.embed(url, "#data",{height: "60rem"});
	// 	$('#popupfees').modal("show")
	// });

	$(document).on('click',".recipt",function(){
  		var url = $(this).attr("data-link");
  		fileExtension = url.replace(/^.*\./, '');  		
  		if(fileExtension == "jpg"){
  			$('#custom_download').show();
  			$("#custom_download").attr("href",url);

  			var element = document.createElement('a');
  			alert(element);
			element.setAttribute('href', 'https://s3-us-east-1.amazonaws.com/XXX/XXX/XXX?Signature=XXX&Expires=XXX&AWSAccessKeyId=XXX');
			element.setAttribute('download', 'filename.txt');
			document.body.appendChild(element);
			element.click();
  		}
		PDFObject.embed(url, "#data",{height: "60rem"});
		$('#popupfees').modal("show")
	});
</script>

@endsection