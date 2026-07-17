@extends('layouts.app')
@section('content')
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
   @if(empty($instration['getdocument'] OR $instration['getvideo']))
   @else
   <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 filter-bottom">
      <a href="javascript:void(0);" id="moreInfo"><i class="fas fa-info-circle"></i></a>
      <div class="info-details">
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
   </div>
   @endif
   <div class="filter-body">
      <div class="row">
         <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 partC">
            @if(!empty($tutorials))
            <a href="tutorials/downloadtutorials_pdf" class="btn btn-classic"> <i class="fas fa-download"></i> Download</a>
            @endif
         </div>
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
         <section class="main col-sm-12">
            @include('profile.menu')
            <div class="p-3">
               <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                  <div class="row justify-content-center">
                     <div class="col-12 col-sm-6 col-md-6 col-lg-8 col-xl-8">
                     </div>
                     <div class="col-8 col-sm-5 col-md-6 col-lg-4 col-xl-4">
                        <div class="row">
                           <div class="col-sm-12 col-md-9 col-lg-9 col-xl-10 common-search">
                              <div class="search-form">
                                 <div class="form-group mb-0">
                                    <input type="search search_box" class="form-control form-control-lg search_work_record newsearch" placeholder="Search" id="" aria-label="Search">
                                    <span class="icon-search">
                                    <img src="https://teacher.englishapp.uk/public/teacher/images/icon-search-pink.svg" alt="Search" class="img-fluid">
                                    </span>
                                 </div>
                              </div>
                           </div>
                           @if($instration['getdocument'])
                              <div class="col-sm-12 col-md-3 col-lg-3 col-xl-2">
                                 <div class="filter">
                                    <a href="javascript:void(0)" class="btn btn-sm btn-light open-filter filterbtn">
                                    <img src="{{asset('public/images/filter-options-default.png')}}" alt="" class="img-fluid deskonly" width="20px">
                                    </a>
                                 </div>
                              </div>
                           @endif
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="main__content main__content_full ieuks-tutorial px-3">
               <div class="tab-content" id="pills-tabContent" >
                  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                     <?php if(empty($tutorials)){?>
                     <table id="example" class="table ilp-table ieuktable-sline" >
                        <thead class="thead-dark">
                           <tr>
                              <th scope="col" width="25%">Tutorial Date & Time</th>
                              <th scope="col" width="25%">Teacher Name</th>
                              <th scope="col" width="35%">Review Date & Time</th>
                              <th scope="col" width="15%">Action</th>
                           </tr>
                        </thead>
                     </table>
                     <div class="row text-center">
                        <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                           <img src="{{ asset('public/images/no_record_found.gif') }}" width="100%">
                           <p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
                        </div>
                     </div>
                     <?php }else{?>
                     <table id="example" class="table table-striped ilp-table ieuktable-sline" >
                        <thead class="thead-dark">
                           <tr>
                              <th scope="col" width="25%">Tutorial Date & Time</th>
                              <th scope="col" width="25%">Teacher Name</th>
                              <th scope="col" width="35%">Review Date & Time</th>
                              <th scope="col" width="15%">Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php foreach($tutorials as $tutorial) {
                           		//dd($tutorial);
                              $tutorialDateTime = $tutorial['tutorial_date'];
                              ?> 
                           <tr>
                              <td class="ieuk-tdrtd" title="Tutorial Date & Time :" scope="row">
                                 <span title="Tutorial Date & Time"></span>
                                 <div class="table__date">{{date('d-m-Y',strtotime($tutorialDateTime))}} / {{date('h:i',strtotime($tutorialDateTime))}}</div>
                                 <!-- <div class="table__time">{{date('h:i',strtotime($tutorialDateTime))}}</div> -->
                              </td>
                              <td class="d-none d-md-table-cell"><?php echo $tutorial['get_teacher_name']['teacher_name'];?></td>
                              <td class="ieuk-tdrtd" title="Review Date & Time :">
                                 <span title="Review Date & Time"></span>
                                 <div class="table__date">{{date('d-m-Y',strtotime($tutorial['review_date']))}} / <?php echo $tutorial['review_time'];?></div>
                                 <!-- <div class="table__time"><?php echo $tutorial['review_time'];?></div> -->
                              </td>
                              <!-- <td class="d-block d-md-none ieuktu-mob-tn"><label>Teacher name :</label> <?php //echo $tutorial['teachers'];?></td> -->
                              <td class="ieuk-ac-btn">
                                 <a href="javascript:void(0);" data-toggle="modal" data-target="#tutorial_<?php echo $tutorial['_id'];?>">
                                 <img src="{{ asset('public/images/icon-small-eye.png')}}" alt="" class="img-fluid" width="26px">
                                 </a>
                              </td>
                           </tr>
                           <?php }?>
                        </tbody>
                     </table>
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
                     <center>
                        <p id="book" style="display:none;">No Record Found</p>
                     </center>
                     <?php }?>
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</main>
<?php //dd($tutorials)?>
<?php if(!empty($tutorials)){ ?>
<?php foreach($tutorials as $tutorial){?>
<div class="modal fade" id="tutorial_<?php echo $tutorial['_id'];?>" tabindex="-1" role="dialog"
   aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">
               <i class="fa-solid fa-chalkboard-user"></i>
               Tutorial Meeting Record
            </h5>
            <?php
               $str = $tutorial['tutorial_date'];
               $tutotrial_date = explode(" ", $str);
               ?> 
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
         </div>
         <div class="modal-body tutorial-modal">
            <div class="d-flex justify-content-between mb-3 flex-wrap">
               <h6 class="modal-title-right ieuks-tumotitle mr-2 mb-2">
                  Tutorial Date : <span class="p_b" >{{date('d-m-Y',strtotime($tutotrial_date[0]))}}</span>
               </h6>
               <h6 class="modal-title-right ieuks-tumotitle mb-2">
                  Tutorial  Time : <span class="p_b"><?php echo $tutotrial_date[1];?></span>
               </h6>
            </div>
            <h6>Remarks</h6>
            <p><?php echo $tutorial['remarks'];?></p>
            <h6>Current Academic Performance</h6>
            <p><?php echo $tutorial['academic_perfomance'];?></p>
            <h6>Action Taken</h6>
            <p><?php echo $tutorial['action_taken'];?></p>
            <div class="d-flex justify-content-between flex-wrap">
               <h6 class="modal-title-right  mt-2 mr-2">
                  Review Date : <span style="font-size: 1.125rem;font-weight: bold;">{{date('d-m-Y',strtotime($tutorial['review_date']))}}</span>
               </h6>
               <h6 class="modal-title-right mt-2 mr-2">
                  Review Time : <span style="font-size: 1.125rem;font-weight: bold;"><?php echo $tutorial['review_time'];?></span>
               </h6>
               <h6 class="modal-title-right mt-2 mr-2">
                  Reviewed By : <span style="font-size: 1.125rem;font-weight: bold;"><?php echo $tutorial['get_teacher_name']['teacher_name'];?></span>
               </h6>
            </div>
         </div>
         <div class="modal-footer justify-content-center">
            <button type="button" class="btn  btn-cancel" data-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<?php }?>
<?php }?>
<script>
   var table = "";
     $(document).ready(function() {
       table = $('#example').DataTable({
           "aaSorting": [],
           "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                  console.log(aiDisplay.length);
                  if (aiDisplay.length > 0) {
                      $("#image_class").hide();
                  }
                  else {
                      $("#image_class").show();
                  }
              }
       });
      });
   
      $('.newsearch').on( 'keyup', function () {
          table.search( this.value ).draw();
      });
   
</script>
@endsection