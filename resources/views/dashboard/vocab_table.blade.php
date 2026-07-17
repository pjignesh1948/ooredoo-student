<style>
    .main .main-vocab .vocab-table-container .table tbody tr td {
       border-bottom: 1px solid gray;
    }
    .custom-alert-success {
    background-color: #d4edda !important;
    color: #155724 !important;
    border: 1px solid #c3e6cb !important;
    padding: 15px;
    border-radius: 4px;
    width: 20%;
    position: fixed;
    top: 50px;
    right: 80px;
    z-index: 9999;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
</style>
<div class="vocab-table-container">
    <table class="table table-borderless ieuktable-sline">
        <thead>
            <tr>
                <th scope="col">Word</th>
                <th scope="col">Word Type</th>
                <th scope="col">Meaning</th>
                <th scope="col">Phonetic Transcription</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty($normalWords))
                @foreach($normalWords as $key => $value)
                @php
                    if($value['status'] == 'marked'){
                        $bg = "#D1F2EB";
                    }else if($value['status'] == 'completed'){
                        $bg = "#cfe5fc";
                    }else{
                        $bg = "#f5f5f5";
                    }
                @endphp
                <tr style="background:{{$bg}}">
                    <td title="Word" scope="row"><span title="Word"></span>{{ $value['word'] }}</td>
                    <td title="Word Type"><span title="Word Type"></span>{{ $value['word_type'] }}</td>
                    <td title="Meaning" style="word-break: break-all;"><span title="Meaning"></span>{{ $value['meaning'] }}</td>
                    <td title="Phonetic Transcription"><span title="Phonetic Transcription">{{$value['phonetic_transcription'] ?? '-'}}</span></td>
                    <td>
                        {{-- <a href="javascript:void(0)"><img src="http://localhost/ieuk/student.imperial/public/images/icon-small-eye.png" alt="" class="" width="26px"> </a> --}}
                        &nbsp;&nbsp;&nbsp;
                        <a href="javascript:void(0)" class="open-modal"
                        data-word="<?= $value['word'] ?? '??' ?>"
                        data-phonetic="<?= $value['phonetic_transcription'] ?? '' ?>"
                        data-meaning="<?= $value['meaning'] ?? '' ?>"
                        data-sen1="<?= $value['sentence1'] ?? '' ?>"
                        data-sen2="<?= $value['sentence2'] ?? '' ?>"
                        data-sen3="<?= $value['sentence3'] ?? '' ?>"
                        data-sen4="<?= $value['sentence4'] ?? '' ?>"
                        data-word_type="<?= $value['word_type'] ?? '' ?>"
                        data-word_id="<?= $value['word_id'] ?? '' ?>"
                        data-type="<?= $value['type'] ?? '' ?>"
                        data-status="<?= $value['status'] ?? '' ?>"
                        data-topic_no="<?= $topic_no ?? '' ?>"
                        data-vocab_id="<?= $value['_id'] ?? '' ?>"
                        >
                        <img src="http://localhost/ieuk/student.imperial/public/images/icon-table-edit.png" alt="" width="26px">
                        </a>
                        &nbsp;&nbsp;&nbsp;
                        <a href="javascript:void(0)" class="open-del-modal"
                        data-vocab_id="<?= $value['_id'] ?? '' ?>"
                        data-topic_no="<?= $topic_no ?? '' ?>"
                        >
                        <img src="http://localhost/ieuk/student.imperial/public/images/icon-trash.png" alt="" width="26px">
                        </a>
                   </td>
                </tr>
                @endforeach
            @endif
            @if(!empty($defaultWords))
                @foreach($defaultWords as $key1 => $value1)
                @php
                    if($value1['status'] == 'marked'){
                        $bg = "#D1F2EB";
                    }else if($value1['status'] == 'completed'){
                        $bg = "#cfe5fc";
                    }else{
                        $bg = "#f5f5f5";
                    }
                @endphp
                <tr style="background:{{$bg}};border 1px solid black;">
                    <td title="Word" scope="row"><span title="Word"></span>{{ $value1['word'] }}</td>
                    <td title="Word Type"><span title="Word Type"></span>{{ $value1['word_type'] ?? '-' }}</td>
                    <td title="Meaning" style="word-break: break-all;"><span title="Meaning"></span>{{ $value1['meaning'] ?? '-' }}</td>
                    <td title="Phonetic Transcription"><span title="Phonetic Transcription">{{$value1['phonetic_transcription'] ?? '-'}}</span></td>
                    <td>
                        {{-- <a href="javascript:void(0)"><img src="http://localhost/ieuk/student.imperial/public/images/icon-small-eye.png" alt="" class=" " width="26px"> </a> --}}
                        &nbsp;&nbsp;&nbsp;
                        <a href="javascript:void(0)" class="open-modal"
                        data-word="<?= $value1['word'] ?? '' ?>"
                        data-phonetic="<?= $value1['phonetic_transcription'] ?? '' ?>"
                        data-meaning="<?= $value1['meaning'] ?? '' ?>"
                        data-sen1="<?= $value1['sentence1'] ?? '' ?>"
                        data-sen2="<?= $value1['sentence2'] ?? '' ?>"
                        data-sen3="<?= $value1['sentence3'] ?? '' ?>"
                        data-sen4="<?= $value1['sentence4'] ?? '' ?>"
                        data-word_type="<?= $value1['word_type'] ?? '' ?>"
                        data-word_id="<?= $value1['word_id'] ?? '' ?>"
                        data-type="<?= $value1['type'] ?? '' ?>"
                        data-status="<?= $value1['status'] ?? '' ?>"
                        data-topic_no="<?= $topic_no ?? '' ?>"
                        data-vocab_id="<?= $value1['_id'] ?? '' ?>"
                        >

                        <img src="http://localhost/ieuk/student.imperial/public/images/icon-table-edit.png" alt="" width="26px">
                        </a>
                   </td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>
<br><br>
