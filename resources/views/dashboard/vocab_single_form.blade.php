<div id="alert_message_notes"></div>
<div style="width: 100%; padding: 10px;" id="vocablistformnew">

    <!-- Word Field -->
    <input type="hidden" name="word_id" id="word_id">
    <input type="hidden" name="topic_no" id="topic_no" value="{{$topicNumber}}">
    <input type="hidden" name="vocab_id" id="vocab_id">
    <input type="hidden" name="type" id="type" value="normal">
    <div style="margin-bottom: 20px;">
        <label for="word" style="color: #30475e; font-weight: 600;">Word</label><br>
        <textarea name="word" id="word" placeholder="Write here..." style="resize: none; overflow: hidden; width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
        <div class="error-message" id="error_word" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>
    </div>

    <!-- Word Type -->
    {{-- <div style="margin-bottom: 20px;">
        <label for="word_type" style="color: #30475e; font-weight: 600;">Word Type</label><br>
        <textarea name="word_type" id="word_type" placeholder="Write here..." style="resize: none; overflow: hidden; width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
        <div class="error-message" id="error_wordtype" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>

    </div> --}}
   <!-- Word Type -->
    <div style="margin-bottom: 20px;">
        <label for="word_type" style="color: #30475e; font-weight: 600;">Word Type</label><br>
        <select name="word_type" id="word_type" style="width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue; appearance: none;">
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

    <!-- Phonetic Transcription -->
    <div style="margin-bottom: 20px;">
        <label for="phonetictranscription" style="color: #30475e; font-weight: 600;">Phonetic Transcription</label><br>
        <div style="display: flex; align-items: center;">
            <textarea name="phonetictranscription" id="phonetictranscription" readonly placeholder="Write here..." style="resize: none; overflow: hidden; width: calc(100% - 50px); border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
            <button id="phonetic_keyboard" class="btn btn-sm p-0" style="background: none; border: none; color: #30475e; font-size: 16px; cursor: pointer; padding: 5px 10px;">
                <i class="fa-solid fa-keyboard"></i>
            </button>
        </div>
    </div>
    <div id="phoneticKeyboardWrapper" style="display:none;margin-top: 10px;">
        @include('common.phonetic-keyboard')
    </div>
    <!-- Meaning -->
    <div style="margin-bottom: 20px;">
        <label for="meaning" style="color: #30475e; font-weight: 600;">Meaning</label><br>
        <textarea name="meaning" id="meaning" placeholder="Write here..." style="resize: none; overflow: hidden; width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
        <div class="error-message" id="error_meaning" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>

    </div>

    <!-- Sample Sentence 1 -->
    <div style="margin-bottom: 20px;">
        <label for="sentence1" style="color: #30475e; font-weight: 600;">Sample Sentence 1</label><br>
        <textarea name="sentence1" id="sentence1" placeholder="Write here..." style="resize: none; overflow: hidden; width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
    </div>

    <!-- Sample Sentence 2 -->
    <div style="margin-bottom: 20px;">
        <label for="sentence2" style="color: #30475e; font-weight: 600;">Sample Sentence 2</label><br>
        <textarea name="sentence2" id="sentence2" placeholder="Write here..." style="resize: none; overflow: hidden; width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
    </div>
    <!-- Sample Sentence 3 -->
    <div style="margin-bottom: 20px;">
        <label for="sentence2" style="color: #30475e; font-weight: 600;">Sample Sentence 3</label><br>
        <textarea name="sentence3" id="sentence3" placeholder="Write here..." style="resize: none; overflow: hidden; width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
    </div>
    <!-- Sample Sentence 4 -->
    <div style="margin-bottom: 20px;">
        <label for="sentence2" style="color: #30475e; font-weight: 600;">Sample Sentence 4</label><br>
        <textarea name="sentence4" id="sentence4" placeholder="Write here..." style="resize: none; overflow: hidden; width: 100%; border: none; border-bottom: 2px solid #30475e; font-size: 16px; padding: 10px; color: #30475e; background: aliceblue;"></textarea>
    </div>
    <!-- Do you know this word? Section -->
    <div style="margin-bottom: 20px;">
        <label for="word_knowledge" style="color: #30475e; font-weight: 600;">Do you know this word?</label><br>
        <div style="margin-top: 10px;">
         <!-- Option 1 -->
            <input type="radio" name="word_knowledge" id="no_know" value="pending" style="margin-right: 10px;" checked>
            <label for="no_know" style="color: #30475e; margin-right: 20px;">No, I don’t know it.</label><br>

            <!-- Option 2 -->
            <input type="radio" name="word_knowledge" id="a_little" value="completed" style="margin-right: 10px;">
            <label for="a_little" style="color: #30475e; margin-right: 20px;">A little. I’m still learning.</label><br>

            <!-- Option 3 -->
            <input type="radio" name="word_knowledge" id="yes_know" value="marked" style="margin-right: 10px;">
            <label for="yes_know" style="color: #30475e;">Yes, I know this word!</label>

        </div>
        <div class="error-message" id="error_word_knowledge" style="color: red; font-size: 14px; margin-bottom: 5px;"></div>
    </div>
    <div class="d-flex justify-content-center mt-3">
        <button type="button" class="btn btn-primary px-4 py-2 fs-5" id="myvocab_submit" style="font-weight: 500;">
            <i class="fa-regular fa-floppy-disk me-2"></i> Save
        </button>
    </div>
</div>
<script>
    $(document).on('click','#phonetic_keyboard',function(){
        $("#phoneticKeyboardWrapper").toggle();
    })
</script>
<script>
    $(document).on('click', '#myvocab_submit', function () {
        // Trimmed input values
        const word = $('#word').val().trim();
        const word_type = ($('#word_type').val() || '').trim();
        const meaning = $('#meaning').val().trim();
        // const word_knowledge = $('#word_knowledge').val().trim();
        const word_knowledge = document.querySelector('input[name="word_knowledge"]:checked').value;


        let isValid = true;

        // Clear previous error styles/messages
        $('.error-message').text('');
        $('#word, #word_type, #meaning').css('border-bottom', '2px solid #30475e');

        if (!word) {
            $('#error_word').text('Word is required.');
            $('#word').css('border-bottom', '2px solid red');
            isValid = false;
        }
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
            phonetic_transcription: $('#phonetictranscription').val().trim(),
            meaning,
            word_knowledge,
            sentence1: $('#sentence1').val().trim(),
            sentence2: $('#sentence2').val().trim(),
            sentence3: $('#sentence3').val().trim(),
            sentence4: $('#sentence4').val().trim(),
            word_id: $('#word_id').val().trim(),
            vocab_id: $('#vocab_id').val().trim(),
            type:$('#type').val().trim(),
            _token: '{{ csrf_token() }}',
            topic_id: "{{$topicId}}",
            topic_no: "{{$topicNumber}}",
        };

        $('.spinner-overlay').fadeIn();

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
                    $("#vcontent").empty().append(`
                            <label for="note_title_new" class="form-label mb-0">
                                <strong style="color: #30475e; font-size: 24px;">My Vocab</strong>
                            </label>
                            <a href="javascript:void(0);" class="etra_options_buttons" id="btn-addvocab">
                                <img src="{{ asset('public/images/ic_plus.png') }}" style="max-width: 30px;" alt="Add" class="rotate">
                            </a>
                    `);
                    fungetvocabScreen();
                    setTimeout(() => {
                        $('#alert_message_notes').fadeOut('slow');
                    }, 4000);
                } else {
                    $('#alert_message_notes').hide().html(`
                        <div class="custom-alert-danger" role="alert">
                            ${response.message}
                        </div>
                    `).fadeIn();

                    setTimeout(() => {
                        $('#alert_message_notes').fadeOut('slow');
                    }, 4000);
                }
            },
            error: function (xhr) {
                $('.spinner-overlay').fadeOut();
                console.error(xhr);
                alert('Error saving summary. Please try again.');
            }
        });
    });
</script>
<script>
    $(document).on('click', '.open-modal-main', function () {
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
      $('#phonetictranscription').val($btn.data('phonetic') || '');
      $('#meaning').val($btn.data('meaning') || '');
      $('#sentence1').val($btn.data('sen1') || '');
      $('#sentence2').val($btn.data('sen2') || '');
      $('#sentence3').val($btn.data('sen3') || '');
      $('#sentence4').val($btn.data('sen4') || '');
      const status = $btn.data('status') || 'pending';
      $('#yes_know').prop('checked', false);
      $('#a_little').prop('checked', false);
      $('#no_know').prop('checked', false);
      if (status === 'marked') {
        $('#yes_know').prop('checked', true);
      } else if (status === 'completed') {
        $('#a_little').prop('checked', true);
      } else {
        $('#no_know').prop('checked', true);
      }
      $('#word').prop('readonly', true);
      $("#vocablistclass").hide();
      $("#vcontent").empty().append(`
        <label for="note_title_new" class="form-label mb-0">
            <strong style="color: #30475e; font-size: 24px;">My Vocab</strong>
        </label>
        <a href="javascript:void(0);" class="etra_options_buttons" id="btn-addvocabform">
            <img src="{{ asset('public/images/ic_plus.png') }}" style="max-width: 30px;" alt="Add" class="rotate quarter">
        </a>
      `);
      $("#vocablistformnew").show();
    });
</script>

