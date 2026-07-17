@extends('layouts.app')
@section('content')
<style type="text/css">
	.topic_name_edit {
		position: relative;
	}
	.topic_name_edit span img {
		position: absolute;
		right: 20px;
		width: 20px;
	}
	#word-error, #wordtype-error, #translationmeaning-error {
		display: block;
		/* position: absolute; */
		top: 34px;
		left: 25px;
		width:auto;
	}
	#copytheword-error {
		display: block;
		/* position: absolute; */
		top: 34px;
		left: 45px;
		width:auto;
	}
	.fa-solid.fa-keyboard{
		font-size:1.4rem;
		color: #3e5971;
	}
	.new-btn{
		position: absolute;
		top: 20px;
		right: 15px;
	}
	.vocab-sorter span:before{
		width: auto !important;
	}
</style>
@include('messages')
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
			{{-- <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 d-block d-sm-none partA">
				<div class="custom-control custom-radio">
					<input type="radio" class="custom-control-input" id="topic_1" name="topics" value="a">
					<label class="custom-control-label" for="topic_1">Topics</label>
				</div>
				<div class="custom-control custom-radio">
					<input type="radio" class="custom-control-input" id="topic_2" name="topics" value="b">
					<label class="custom-control-label" for="topic_2">A - Z</label>
				</div>
			</div> --}}
			<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-0 partB">
				{{-- <div class="filter-action-buttons">
					<a href="javascript:void(0)" class="btn btn-classic" data-toggle="modal" id="addmodel">
						<span><i class="fa fa-plus" aria-hidden="true"></i></span> Add word
					</a>
				</div> --}}
			</div>
			@if(empty(isset($instration['getdocument']) OR isset($instration['getvideo'])))
			@else
			<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12 filter-bottom">
				<a href="javascript:void(0);" id="moreInfo"><i class="fas fa-info-circle"></i></a>
				<div class="info-details">
					@foreach($instration['getdocument'] as $ins_doc)
					<div class="link1">
						<span><a href="javascript:void(0)" id="openmodal" data-id="{{$ins_doc['document_url']}}"><i class="fa fa-file-alt"></i> Click to read</a> <span>{{$ins_doc['document_name']}}</span></span>
					</div>
					@endforeach
					@foreach($instration['getvideo'] as $ins_video)
					<div class="link1">
						<span><a href="javascript:void(0)" id="openmodal_forvideo" data-id="{{$ins_video['video_url']}}" data-id2="{{$ins_video['video_id']}}"><i class="fa fa-file-alt"></i> Click to watch</a> <span>{{$ins_video['video_name']}}</span></span>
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
            <section class="main ieuk-vocabulary col-sm-12">
                <div id="alert_message_notes"></div>
                <div class="col-12 d-flex justify-content-md-start justify-content-between pt-3 pb-3">
                    @if(isset($_REQUEST['type']) && $_REQUEST['type']=="task")
					<a href="{{Session::get('lastTask1')}}" class="btn btn-primary btn-icon position-absolute d-none d-md-block">
						<img src="{{ asset('public/images/icon-button-topic-white.png') }}" alt="resume icon" class="img-fluid" width="20px">
						{{Session::get('lastTaskName') ? Session::get('lastTaskName') : 'Back to Task' }}
					</a>
					<a href="{{Session::get('lastTask1')}}" class="backtotaskbtn d-block d-md-none">
						<img src="{{ asset('public/images/icon-button-topic-grey.png') }}" alt="resume icon" class="img-fluid default-img" width="20px">
						<img src="{{ asset('public/images/icon-button-topic-white.png') }}" alt="resume icon" class="img-fluid hover-img d-none" width="20px">
						{{Session::get('lastTaskName') ? Session::get('lastTaskName') : 'Back to Task' }}
					</a>
					@else
					<!-- <a href="{{url('vocabulary')}}" class="back-button position-absolute"><i class="fa-solid fa-caret-left"></i> back</a> -->
					@endif
					<h1 class="pageheading m-auto"><span><i class="fa fa-book" aria-hidden="true"></i></span> Vocabulary</h1>
                </div>
                <!---------part 2-------->
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
					<div class="row justify-content-center">
						<div class="col-12 col-sm-7 col-md-6 col-lg-8 col-xl-8 d-none d-sm-block">
							<ul class="nav nav-pills nav-pills_switch" id="pills-tab" role="tablist">
								<li class="nav-item mr-3">
									<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home"
									role="tab" aria-controls="pills-home" aria-selected="true">Topics</a>
								</li>
							</ul>
						</div>
						<div class="col-8 col-sm-5 col-md-6 col-lg-4 col-xl-4">
							<div class="row">
								<div class="col-sm-12 col-md-9 col-lg-9 col-xl-10 common-search">
									<div class="search-form">
										<div class="form-group mb-0">
											<input type="search search_box" class="form-control form-control-lg search_work_record newsearch" placeholder="Search" id="myInput" aria-label="Search">
											<span class="icon-search">
												<img src="https://teacher.englishapp.uk/public/teacher/images/icon-search-pink.svg" alt="Search" class="img-fluid">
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
                <!---------Part 3------------>
                <hr class="hr">
                <div class="main__content main-vocab pt-1">
					<div class="tab-content" id="pills-tabContent">
						<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							<div class="row">
								<div class="col-12 col-sm-6 col-lg-3 col-xl-3 vocal-nav">
                                    <fieldset>
                                        <legend>Topic List</legend>
                                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                            @if(!empty($topicData))
                                                @foreach ($topicData as $i => $value)
                                                    @php
                                                        $class = $i == 0 ? 'active' : '';
                                                    @endphp
                                                    <a class="nav-link topic__name topic_name_edit {{ $class }}"
                                                       style="cursor: pointer; text-decoration: none;"
                                                       role="button"
                                                       data-index="{{ $i }}" data-topicno ={{(int)$value['sorting']}}>
                                                       {{ $value['topicname'] }}
                                                    </a>
                                                @endforeach
                                            @endif
                                        </div>
                                    </fieldset>
								</div>
                                 <!------------------>
                                 <div class="col-12 col-lg-9 col-xl-9 vocal-table" id="tablewords">
                                    @include('dashboard.vocab_table')
                                </div>
                                <!------------------>
                            </div>
                        </div>
					</div>
				</div>
                <!--------------->
            </section>
         </div>
    </div>
</main>
<!-- Vocabulary Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-book"></i> Vocabulary
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- Word Info -->
                    <div class="row">
                        <div class="col-12 col-sm-6 mb-3">
                            <label>Word</label>
                            <input type="hidden" name="word_id" id="word_id">
                            <input type="hidden" name="topic_no" id="topic_no">
                            <input type="hidden" name="vocab_id" id="vocab_id">
                            <input type="hidden" name="type" id="type">
                            <input type="hidden" name="word_knowledge" id="word_knowledge">
                            <textarea name="word" id="word" class="form-control" placeholder="write here..."></textarea>
                        </div>
                        {{-- <div class="col-12 col-sm-6 mb-3">
                            <label>Word Type</label>
                            <textarea name="word_type" id="word_type" class="form-control" placeholder="write here..."></textarea>
                            <div class="error-message" id="error_wordtype" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>
                        </div> --}}
                        <div class="col-12 col-sm-6 mb-3">
                            <label for="word_type" style="color: #30475e; font-weight: 600;">Word Type</label>
                            <select name="word_type" id="word_type" class="form-control" style="color: #30475e; background: #f7f7f7blue; border: none; border-bottom: 2px solid #30475e; padding: 10px; font-size: 16px;height: 50px;">
                                <option value="" disabled selected>Select word type...</option>
                                <option value="Noun">Noun</option>
                                <option value="Pronoun">Pronoun</option>
                                <option value="Verb">Verb</option>
                                <option value="Adjective">Adjective</option>
                                <option value="Adverb">Adverb</option>
                                <option value="Preposition">Preposition</option>
                                <option value="Conjunction">Conjunction</option>
                                <option value="Interjection">Interjection</option>
                                <option value="Determiner">Determiner</option>
                                <option value="Article">Article</option>
                                <option value="Gerund">Gerund</option>
                                <option value="Participle">Participle</option>
                                <option value="Modal Verb">Modal Verb</option>
                                <option value="Auxiliary Verb">Auxiliary Verb</option>
                                <option value="Idiom">Idiom</option>
                                <option value="Phrasal Verb">Phrasal Verb</option>
                                <option value="Collocation">Collocation</option>
                                <option value="Expression">Expression</option>
                                <option value="Proverb">Proverb</option>
                                <option value="Slang">Slang</option>
                            </select>
                            <div class="error-message" id="error_wordtype" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label>Phonetic Transcription</label>
                            <div class="d-flex align-items-center">
                                <textarea name="phonetic_transcription" id="phonetic_transcription" class="form-control" readonly></textarea>
                                <button id="phonetic_keyboard" type="button" class="btn btn-sm ml-2">
                                    <i class="fa fa-keyboard"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4" id="phonetic_keyboard1" style="display:none">
                            <ul class="nav nav-fill nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#tab1">Short Vowels</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tab2">Long Vowels</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tab3">Dipthongs</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tab4">Consonants</a>
                                </li>
                            </ul>
                            <div class="tab-content phonetic_keyboard_keys">
                                <div id="tab1" class="container tab-pane active">
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-a1.svg') }}" alt="" value="æ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-a2.svg') }}" alt="" value="e"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-a3.svg') }}" alt="" value="ɒ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-a4.svg') }}" alt="" value="I"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-a5.svg') }}" alt="" value="ʊ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-a6.svg') }}" alt="" value="ə"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-a7.svg') }}" alt="" value="ʌ"></a>
                                </div>
                                <div id="tab2" class="container tab-pane fade">
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-b1.svg') }}" alt="" value="i:"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-b2.svg') }}" alt="" value="ɑ:"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-b3.svg') }}" alt="" value="ɜ:"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-b4.svg') }}" alt="" value="ɔ:"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-b5.svg') }}" alt="" value="u:"></a>
                                </div>
                                <div id="tab3" class="container tab-pane fade">
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-c1.svg') }}" alt="" value="eɪ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-c2.svg') }}" alt="" value="aɪ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-c3.svg') }}" alt="" value="əʊ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-c4.svg') }}" alt="" value="aʊ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-c5.svg') }}" alt="" value="eə"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-c6.svg') }}" alt="" value="ɪə"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-c7.svg') }}" alt="" value="ɔɪ"></a>
                                </div>
                                <div id="tab4" class="container tab-pane fade">
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d1.svg') }}" alt="" value="p"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d2.svg') }}" alt="" value="b"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d3.svg') }}" alt="" value="k"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d4.svg') }}" alt="" value="g"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d5.svg') }}" alt="" value="f"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d6.svg') }}" alt="" value="V"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d7.svg') }}" alt="" value="t"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d8.svg') }}" alt="" value="d"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d9.svg') }}" alt="" value="s"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d10.svg') }}" alt="" value="z"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d11.svg') }}" alt="" value="ʃ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d12.svg') }}" alt="" value="ʒ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d13.svg') }}" alt="" value="θ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d14.svg') }}" alt="" value="ð"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d15.svg') }}" alt="" value="ʈʃ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d16.svg') }}" alt="" value="dʒ"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d17.svg') }}" alt="" value="h"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d18.svg') }}" alt="" value="l"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d19.svg') }}" alt="" value="r"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d20.svg') }}" alt="" value="w"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d21.svg') }}" alt="" value="j"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d22.svg') }}" alt="" value="m"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d23.svg') }}" alt="" value="n"></a>
                                    <a href="javascript:void(0)"><img class="keybrd" src="{{ asset('public/images/keyboard-icon/icon-d24.svg') }}" alt="" value="ŋ"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Meaning</label>
                            <textarea name="meaning" id="meaning" class="form-control" placeholder="write here..."></textarea>
                            <div class="error-message" id="error_meaning" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>
                        </div>
                        <!-- Sample Sentences -->
                        <div class="col-12 mb-3">
                            <label>Sample Sentence 1</label>
                            <textarea name="sentence1" id="sentence1" class="form-control" placeholder="write here..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Sample Sentence 2</label>
                            <textarea name="sentence2" id="sentence2" class="form-control" placeholder="write here..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Sample Sentence 3</label>
                            <textarea name="sentence3" id="sentence3" class="form-control" placeholder="write here..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Sample Sentence 4</label>
                            <textarea name="sentence4" id="sentence4" class="form-control" placeholder="write here..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Do you know this word?</label><br>
                            <input type="radio" name="word_knowledge" id="no_know" value="pending" style="margin-right: 10px;">
                            <label for="no_know" style="color: #30475e; margin-right: 20px;">No, I don’t know it.</label><br>

                            <!-- Option 2 -->
                            <input type="radio" name="word_knowledge" id="a_little" value="completed" style="margin-right: 10px;">
                            <label for="a_little" style="color: #30475e; margin-right: 20px;">A little. I’m still learning.</label><br>

                            <!-- Option 3 -->
                            <input type="radio" name="word_knowledge" id="yes_know" value="marked" style="margin-right: 10px;">
                            <label for="yes_know" style="color: #30475e;">Yes, I know this word!</label>
                            <div class="error-message" id="error_word_knowledge" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" id="btn_save">
                        <i class="fa fa-save"></i> Save
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
        </div>
    </div>
</div>
<!-------------Delete Modal--------------->
<!-- delete modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header justify-content-center">
				<h5 class="modal-title">Delete Record</h5>
			</div>
			<div class="modal-body m-5 text-center">
				<p>Are you sure you want to delete ?</p>
			</div>
			<div class="modal-footer justify-content-center">
				<form id="deleteClassLogForm">
					<input type="hidden" name="voca_id" id="voca_id" class="voc_id" >
					<input type="hidden" name="top_no" id="top_no" class="top_no" >
					<button type="button" class="btn btn-primary delete-voc-log-record mr-1">Yes</button>
					<button type="button" class="btn btn-cancel" data-dismiss="modal">No</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!---------------------------------------->
<script>
    $(document).ready(function () {
        $('.topic_name_edit').on('click', function () {
            // Remove 'active' class from all
            $('.topic_name_edit').removeClass('active');

            // Add 'active' to clicked one
            $(this).addClass('active');

            // Get data attributes
            var index = $(this).data('index');
            var topic_no = $(this).data('topicno');

            // alert("Topic No: " + topic_no + " | Index: " + index);
            // const dataVocab = {
            //     _token: '{{ csrf_token() }}',
            //     topic_no: topic_no,
            // };
            // $('.cover-spin').fadeIn();
            // $.ajax({
            //     url: '{{ route("vocab.getdata_screen2") }}',
            //     type: 'GET',
            //     data: dataVocab,
            //     success: function (response) {
            //         $('.cover-spin').fadeOut();
            //         if (response.success) {
            //             $("#tablewords").empty().append(response.html);
            //             $('.cover-spin').fadeOut();
            //         } else {
            //             $('.cover-spin').fadeOut();
            //             alert('something went wrong');
            //         }
            //     },
            //     error: function (xhr) {
            //         $('.cover-spin').fadeOut();
            //         console.error(xhr);
            //         alert('Error saving summary. Please try again.');
            //     }
            // });
            ajaxDataloadList(topic_no);
        });
    });
</script>
<!-----------open modal ----------->
<script>
    $(document).on('click', '.open-modal', function () {
      const $btn = $(this);

      // Set modal input values using data attributes
      $('#word_id').val($btn.data('word_id') || '');
      $('#topic_no').val($btn.data('topic_no') || '');
      $('#vocab_id').val($btn.data('vocab_id') || '');
      $('#word').val($btn.data('word') || '');
      $('#word_knowledge').val($btn.data('status') || '');
      $('#type').val($btn.data('type') || '');
      $('#copytheword').val($btn.data('word') || ''); // If you're copying the same word
      $('#word_type').val($btn.data('word_type') || '');
      $('#phonetic_transcription').val($btn.data('phonetic') || '');
      $('#meaning').val($btn.data('meaning') || '');
      $('#sentence1').val($btn.data('sen1') || '');
      $('#sentence2').val($btn.data('sen2') || '');
      $('#sentence3').val($btn.data('sen3') || '');
      $('#sentence4').val($btn.data('sen4') || '');
      const status = $btn.data('status') || 'pending';
      if (status === 'marked') {
        $('#yes_know').prop('checked', true);
      } else if (status === 'completed') {
        $('#a_little').prop('checked', true);
      } else {
        $('#no_know').prop('checked', true);
      }
      $('#word').prop('readonly', true);
      // Show the modal (Bootstrap)
      $('#exampleModal').modal('show');
    });
</script>
<script>
    $(document).on('click', '.open-del-modal', function () {
      const $btn = $(this);

      // Set modal input values using data attributes
      $("#voca_id").val('');
      $('#voca_id').val($btn.data('vocab_id') || '');
      $('#top_no').val($btn.data('topic_no') || '');
      $('#deleteModal').modal('show');
    });
</script>
<!--------------p keybord------------------->
<script>
    $(document).ready(function () {
        $(document).on('click', '#phonetic_keyboard', function () {
            $('#phonetic_keyboard1').slideToggle(); // or .toggle() / .fadeToggle()
        });
        $(document).on('click', '.keybrd', function () {
            var symbol = $(this).attr('value');
            var currentText = $('#phonetic_transcription').val();
            $('#phonetic_transcription').val(currentText + symbol);
        });
    });
</script>
<!-------------Vocab Submit----------------->
<script>
    $(document).on('click', '#btn_save', function () {
        const word = $('#word').val().trim();
        const word_type = ($('#word_type').val() || '').trim();
        const meaning = $('#meaning').val().trim();
        const word_knowledge = document.querySelector('input[name="word_knowledge"]:checked').value;
        let isValid = true;
        $('.error-message').text('');
        $('#word, #wordtype, #meaning').css('border-bottom', '2px solid #30475e');
        if (!word_type) {
            $('#error_wordtype').text('Word type is required.');
            $('#wordtype').css('border-bottom', '2px solid red');
            isValid = false;
        }
        if (!meaning) {
            $('#error_meaning').text('Meaning is required.');
            $('#meaning').css('border-bottom', '2px solid red');
            isValid = false;
        }
        if (!word_knowledge) {
                $('#error_word_knowledge').text('Please select an option.');
                isValid = false;
        }

        if (!isValid) {
            return; // Stop form submission
        }

        const data = {
            word,
            word_type,
            phonetic_transcription: $('#phonetic_transcription').val().trim(),
            meaning,
            word_knowledge,
            sentence1: $('#sentence1').val().trim(),
            sentence2: $('#sentence2').val().trim(),
            sentence3: $('#sentence3').val().trim(),
            sentence4: $('#sentence4').val().trim(),
            type:$('#type').val().trim(),
            word_id:$('#word_id').val().trim(),
            vocab_id:$('#vocab_id').val().trim(),
            topic_no:$('#topic_no').val().trim(),
            _token: '{{ csrf_token() }}',
            topic_id: "",
        };

        $('.cover-spin').fadeIn();

        $.ajax({
            url: '{{ route("vocab.save") }}',
            type: 'POST',
            data: data,
            success: function (response) {
                $('.spinner-overlay').fadeOut();
                if (response.success) {
                    $('#alert_message_notes').hide().html(`
                        <div class="custom-alert-success" role="alert">
                            ${response.message}
                        </div>
                    `).fadeIn();
                    setTimeout(function(){
                        $('.custom-alert-success').fadeOut()
                    },3000);
                    $('.cover-spin').fadeOut();
                    //-------------function call get data --------
                    $('#exampleModal').modal('hide');
                    ajaxDataloadList(data.topic_no);
                    setTimeout(() => {
                        // $('#alert_message_notes').fadeOut('slow');
                    }, 4000);
                } else {
                    $('.cover-spin').fadeOut();
                    alert('Something went wrong');
                }
            },
            error: function (xhr) {
                $('.cover-spin').fadeOut();
                console.error(xhr);
                alert('Error saving summary. Please try again.');
            }
        });
    });
</script>
<!-------------Vocab Delete------------------->
{{-- delete-voc-log-record --}}
<script>
    $(document).on('click', '.delete-voc-log-record', function () {
        const voca_id = $('#voca_id').val().trim();
        const top_no = $('#top_no').val().trim();
        let isValid = true;
        if(voca_id == ''){
            isValid = false;
            alert('something went wrong');
        }
        if (!isValid) {
            return; // Stop form submission
        }
        const data = {
            voca_id,
            topic_no:top_no,
            _token: '{{ csrf_token() }}',
        };

        $('.cover-spin').fadeIn();

        $.ajax({
            url: '{{ route("delete.vocab") }}',
            type: 'POST',
            data: data,
            success: function (response) {
                $('.cover-spin').fadeOut();
                if (response.success) {
                    $('#alert_message_notes').hide().html(`
                        <div class="custom-alert-success" role="alert">
                            ${response.message}
                        </div>
                    `).fadeIn();
                    setTimeout(function(){
                        $('.custom-alert-success').fadeOut()
                    },3000);
                    $('.cover-spin').fadeOut();
                    //-------------function call get data --------
                    $('#deleteModal').modal('hide');
                    ajaxDataloadList(data.topic_no);
                    setTimeout(() => {
                        // $('#alert_message_notes').fadeOut('slow');
                    }, 4000);
                } else {
                    $('.cover-spin').fadeOut();
                    alert('Something went wrong');
                }
            },
            error: function (xhr) {
                $('.cover-spin').fadeOut();
                console.error(xhr);
                alert('Error saving summary. Please try again.');
            }
        });
    });
</script>
<!-------------------------------------------->
<script>
     function  ajaxDataloadList(topic_no){
            const dataVocab = {
                _token: '{{ csrf_token() }}',
                topic_no: topic_no,
            };
            $('.cover-spin').fadeIn();
            $.ajax({
                url: '{{ route("vocab.getdata_screen2") }}',
                type: 'GET',
                data: dataVocab,
                success: function (response) {
                    $('.cover-spin').fadeOut();
                    if (response.success) {
                        $("#tablewords").empty().append(response.html);
                        $('.cover-spin').fadeOut();
                    } else {
                        $('.cover-spin').fadeOut();
                        alert('something went wrong');
                    }
                },
                error: function (xhr) {
                    $('.cover-spin').fadeOut();
                    console.error(xhr);
                    alert('Error saving summary. Please try again.');
                }
            });
     }
</script>
<!------------------------------------------>
<script>
    $(document).ready(function(){
        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("tbody tr:not('.no-records')").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
            var trSel =  $("tbody tr:not('.no-records'):visible")
            // Check for number of rows & append no records found row
            if(trSel.length == 0){
                $("p").fadeIn();
            }
            else{
                $("p").fadeOut();
            }

        });
    });
</script>
<script>
    // setTimeout(function(){
	// 	$('.custom-alert-success').fadeOut()
	// },5000)
</script>
@endsection
