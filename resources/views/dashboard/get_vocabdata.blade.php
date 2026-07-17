@php
    $normalWord = $response['result'] ?? [];
    $default_words = $response['default_words'] ?? [];
@endphp
@if(!empty($normalWord))
    @foreach($normalWord as $key => $value)
        @if($value['status']== 'pending')
            @php
                $bg = '#f5f5f5';
            @endphp
        @elseif($value['status']== 'completed')
            @php
                $bg = '#cfe5fc';
            @endphp
        @elseif($value['status']== 'marked')
            @php
                $bg = '#D1F2EB';
            @endphp
        @endif
        <div class="col-6 mb-3" style="padding-left: 5px; padding-right: 5px;">
            <div style="border: 1px solid #ccc; border-radius: 10px; padding: 15px 18px; display: flex; justify-content: space-between; align-items: center; background: {{$bg}}">
                <div>
                    <div style="font-weight: 600;">{{$value['word']}}</div>
                    <div style="font-size: 12px; color: gray;">{{$value['word_type']}}</div>
                </div>
                <a href="javascript:void(0)" class="open-modal-main"
                data-word="<?= $value['word'] ?? '' ?>"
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
                <img src="https://student.englishapp.uk/public/images/ic_next_arrow.png" alt="" width="12px">
                </a>
                {{-- <div style="font-size: 20px; color: gray;">&gt;</div> --}}
            </div>
        </div>
    @endforeach
@endif
@if(!empty($default_words))
    @foreach($default_words as $key => $value1)
        @if($value1['status']== 'pending')
            @php
                $bg = '#f5f5f5';
            @endphp
        @elseif($value1['status']== 'completed')
            @php
                $bg = '#cfe5fc';
            @endphp
        @elseif($value1['status']== 'marked')
            @php
                $bg = '#D1F2EB';
            @endphp
        @endif
        <div class="col-6 mb-3" style="padding-left: 5px; padding-right: 5px;">
            <div style="border: 1px solid #ccc; border-radius: 10px; padding: 15px 18px; display: flex; justify-content: space-between; align-items: center; background: {{$bg}}">
                <div>
                    <div style="font-weight: 600;">{{$value1['word']}}</div>
                    <div style="font-size: 12px; color: gray;">{{$value1['word_type'] ?? '-'}}</div>
                </div>
                <a href="javascript:void(0)" class="open-modal-main"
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

                <img src="https://student.englishapp.uk/public/images/ic_next_arrow.png" alt="" width="12px">
                </a>
                {{-- <div style="font-size: 20px; color: gray;">&gt;</div> --}}
            </div>
        </div>
    @endforeach
@endif
