
@extends('layouts.app')

@section('title', 'Arena Kuis - PANGLIMA')

@section('content')
@php
    $totalQuestions = $questions->count();
@endphp

<link rel="stylesheet" href="{{ asset('css/panglima-quiz-arena.css') }}">

<div class="quiz-arena">

    {{-- HEADER --}}
    <div class="quiz-topbar">
        <a href="{{ route('panglima.quizzes.index') }}" class="exit-button" aria-label="Keluar dari kuis">
            <i class="bi bi-x-lg"></i>
            <span>Keluar</span>
        </a>

        <div class="arena-brand">
            <i class="bi bi-controller"></i>
            PANGLIMA QUIZ ARENA
        </div>

        <div class="timer-box">
            <i class="bi bi-stopwatch"></i>
            <span id="quizTimer">--:--</span>
        </div>
    </div>

    <div class="quiz-container">

        {{-- JUDUL KUIS --}}
        <div class="quiz-heading">
            <h2>{{ $activity->title }}</h2>

            @if($activity->description)
                <p>{{ $activity->description }}</p>
            @endif
        </div>

        {{-- PROGRES --}}
        <div class="progress-area">
            <div class="progress-info">
                <strong id="progressText">1 / {{ $totalQuestions }}</strong>
            </div>

            <div class="progress-track">
                <div id="progressBar" class="progress-fill"></div>
            </div>
        </div>

        {{-- AREA SOAL --}}
        <div id="questionArea">

            @foreach($questions as $index => $question)

                <div class="question-screen"
                     data-index="{{ $index }}"
                     data-checked="{{ !empty($question['checked']) ? '1' : '0' }}"
                     data-answer="{{ $question['answer'] ?? '' }}"
                     data-correct="{{ $question['correct_option_id'] ?? '' }}"
                     data-explanation="{{ $question['explanation'] ?? '' }}"
                     data-correct-result="{{ !empty($question['is_correct_answer']) ? '1' : '0' }}"
                     style="{{ $index === 0 ? '' : 'display:none;' }}">

                    {{-- POIN --}}
                    <div class="question-meta">
                        <span class="question-points">
                            <i class="bi bi-star-fill"></i>
                            {{ $question['points'] }} POIN
                        </span>
                    </div>

                    {{-- PERTANYAAN --}}
                    <div class="question-text">
                        {{ $question['question'] }}
                    </div>

                    {{-- PILIHAN JAWABAN --}}
                    <div class="answer-list">

                        @foreach($question['options'] as $optionIndex => $option)

                            <button type="button"
                                    class="answer-option"
                                    data-option-id="{{ $option['id'] }}"
                                    data-question-index="{{ $index }}">

                                <span class="answer-letter">
                                    {{ chr(65 + $optionIndex) }}
                                </span>

                                <span class="answer-text">
                                    {{ $option['text'] }}
                                </span>

                                <span class="answer-status">
                                    <i class="bi bi-circle"></i>
                                </span>

                            </button>

                        @endforeach

                    </div>

                    {{-- TOMBOL PERIKSA --}}
                    <div class="question-submit-area">
                        <button type="button"
                                class="submit-answer-button"
                                disabled>
                            Periksa Jawaban
                            <i class="bi bi-check-circle-fill"></i>
                        </button>
                    </div>

                    {{-- HASIL PEMERIKSAAN --}}
                    <div class="answer-feedback" style="display:none;">

                        <div class="feedback-heading">
                            <span class="feedback-icon"></span>
                            <strong class="feedback-title"></strong>
                        </div>

                        <div class="feedback-explanation"></div>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- NAVIGASI NOMOR --}}
        <div class="question-navigation">
            <div class="question-numbers" id="questionNumbers">

                @foreach($questions as $index => $question)

                    <button type="button"
                            class="number-button {{ $index === 0 ? 'active' : '' }}"
                            data-target="{{ $index }}">
                        {{ $index + 1 }}
                    </button>

                @endforeach

            </div>
        </div>

        {{-- KONTROL --}}
        <div class="quiz-controls">

            <button type="button"
                    id="previousButton"
                    class="previous-button"
                    disabled>
                <i class="bi bi-arrow-left"></i>
                Sebelumnya
            </button>

            <button type="button"
                    id="nextButton"
                    class="next-button"
                    style="display:none;">
                Lanjutkan
                <i class="bi bi-arrow-right"></i>
            </button>

            <button type="button"
                    id="finishButton"
                    class="finish-button"
                    style="display:none;">
                Selesaikan Kuis
                <i class="bi bi-check-circle-fill"></i>
            </button>

        </div>

        <div id="quizMessage" class="quiz-message" style="display:none;"></div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const screens = [...document.querySelectorAll('.question-screen')];
    const numberButtons = [...document.querySelectorAll('.number-button')];

    const previousButton = document.getElementById('previousButton');
    const nextButton = document.getElementById('nextButton');
    const finishButton = document.getElementById('finishButton');

    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    const quizMessage = document.getElementById('quizMessage');

    const total = screens.length;

    let current = 0;
    let checking = false;

    const checkUrl = @json(route('panglima.quizzes.check-answer', $activity->slug));
    const completeUrl = @json(route('panglima.quizzes.complete', $activity->slug));
    const csrfToken = @json(csrf_token());
    const expiresAt = @json($expiresAt);
    const indexUrl = @json(route('panglima.quizzes.index'));

    function isAnswered(screen) {
        return screen.dataset.checked === '1';
    }

    function countAnswered() {
        return screens.filter(isAnswered).length;
    }

    function allAnswered() {
        return total > 0 && countAnswered() === total;
    }

    function selectedOption(screen) {
        return screen.querySelector('.answer-option.pending');
    }

    function renderCheckedAnswer(screen) {

        const selectedId = String(screen.dataset.answer || '');
        const correctId = String(screen.dataset.correct || '');
        const isCorrect = screen.dataset.correctResult === '1';

        screen.querySelectorAll('.answer-option').forEach(option => {

            const optionId = String(option.dataset.optionId);
            const status = option.querySelector('.answer-status');

            option.disabled = true;
            option.classList.remove('pending');

            if (optionId === correctId) {

                option.classList.add('correct');
                status.innerHTML = '<i class="bi bi-check-circle-fill"></i>';

            } else if (optionId === selectedId && !isCorrect) {

                option.classList.add('wrong');
                status.innerHTML = '<i class="bi bi-x-circle-fill"></i>';

            } else {

                status.innerHTML = '<i class="bi bi-circle"></i>';

            }

        });

        const feedback = screen.querySelector('.answer-feedback');

        const icon = feedback.querySelector('.feedback-icon');
        const title = feedback.querySelector('.feedback-title');
        const explanation = feedback.querySelector('.feedback-explanation');

        feedback.style.display = 'block';
        feedback.classList.toggle('incorrect', !isCorrect);

        icon.innerHTML = isCorrect
            ? '<i class="bi bi-check-circle-fill"></i>'
            : '<i class="bi bi-x-circle-fill"></i>';

        title.textContent = isCorrect
            ? 'Hebat! Jawaban kamu benar!'
            : 'Belum tepat! Jangan menyerah!';

        explanation.textContent =
            screen.dataset.explanation ||
            'Tidak ada pembahasan untuk soal ini.';

        const submitButton = screen.querySelector('.submit-answer-button');

        if (submitButton) {
            submitButton.style.display = 'none';
        }

    }

    function updateScreen() {

        if (!total) return;

        const screen = screens[current];
        const checked = isAnswered(screen);
        const selected = selectedOption(screen);

        screens.forEach((item, index) => {
            item.style.display = index === current ? 'grid' : 'none';
        });

        numberButtons.forEach((button, index) => {

            button.classList.toggle('active', index === current);

            button.classList.toggle(
                'answered',
                isAnswered(screens[index])
            );

        });

        progressText.textContent = `${current + 1} / ${total}`;

        progressBar.style.width =
            `${(countAnswered() / total) * 100}%`;

        previousButton.disabled = current === 0 || checking;

        const submitButton = screen.querySelector('.submit-answer-button');

        if (submitButton) {

            submitButton.style.display = checked
                ? 'none'
                : 'inline-block';

            submitButton.disabled = !selected || checking;

        }

        nextButton.style.display =
            checked && current < total - 1
                ? 'inline-block'
                : 'none';

        nextButton.disabled = checking;

        finishButton.style.display =
            checked && current === total - 1 && allAnswered()
                ? 'inline-block'
                : 'none';

        if (checked) {
            renderCheckedAnswer(screen);
        }

    }

    function showQuestion(index) {

        if (
            index < 0 ||
            index >= total ||
            checking
        ) return;

        current = index;

        updateScreen();

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    }

    async function checkAnswer(screen) {

        if (checking || isAnswered(screen)) return;

        const selected = selectedOption(screen);

        if (!selected) {

            quizMessage.textContent =
                'Silakan pilih jawaban terlebih dahulu.';

            quizMessage.style.display = 'block';

            return;
        }

        checking = true;

        quizMessage.style.display = 'none';

        const submitButton = screen.querySelector('.submit-answer-button');

        submitButton.disabled = true;

        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> Memeriksa...';

        const feedback = screen.querySelector('.answer-feedback');

        feedback.style.display = 'block';

        feedback.querySelector('.feedback-title').textContent =
            'Sedang memeriksa jawaban...';

        feedback.querySelector('.feedback-explanation').textContent =
            'Tunggu sebentar ya.';

        try {

            const response = await fetch(checkUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({

                    question_index: Number(screen.dataset.index),

                    option_id: selected.dataset.optionId

                })

            });

            const result = await response.json();

            if (!response.ok) {

                throw new Error(
                    result.message || 'Jawaban gagal diperiksa.'
                );

            }

            screen.dataset.checked = '1';

            screen.dataset.answer = result.selected_option_id;

            screen.dataset.correct = result.correct_option_id;

            screen.dataset.correctResult =
                result.is_correct ? '1' : '0';

            screen.dataset.explanation =
                result.explanation || '';

            renderCheckedAnswer(screen);

        } catch (error) {

            feedback.style.display = 'none';

            quizMessage.textContent = error.message;

            quizMessage.style.display = 'block';

        } finally {

            checking = false;

            updateScreen();

        }

    }

    // PILIHAN JAWABAN
    screens.forEach(screen => {

        screen.querySelectorAll('.answer-option').forEach(option => {

            option.addEventListener('click', function () {

                if (isAnswered(screen) || checking) return;

                screen.querySelectorAll('.answer-option').forEach(item => {

                    item.classList.remove('pending');

                    item.querySelector('.answer-status').innerHTML =
                        '<i class="bi bi-circle"></i>';

                });

                this.classList.add('pending');

                this.querySelector('.answer-status').innerHTML =
                    '<i class="bi bi-check-circle-fill"></i>';

                quizMessage.style.display = 'none';

                updateScreen();

            });

        });

        const submitButton = screen.querySelector('.submit-answer-button');

        if (submitButton) {

            submitButton.addEventListener('click', function () {
                checkAnswer(screen);
            });

        }

        if (isAnswered(screen)) {
            renderCheckedAnswer(screen);
        }

    });

    // SEBELUMNYA
    previousButton.addEventListener('click', function () {
        showQuestion(current - 1);
    });

    // LANJUTKAN
    nextButton.addEventListener('click', function () {

        if (isAnswered(screens[current])) {
            showQuestion(current + 1);
        }

    });

    // NAVIGASI NOMOR
    numberButtons.forEach(button => {

        button.addEventListener('click', function () {

            const target = Number(this.dataset.target);

            if (
                target === current ||
                isAnswered(screens[target])
            ) {
                showQuestion(target);
            }

        });

    });

    // PENYELESAIAN AKHIR
    finishButton.addEventListener('click', async function () {

        if (!allAnswered() || checking) return;

        checking = true;

        finishButton.disabled = true;
        finishButton.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> Menyelesaikan...';

        quizMessage.style.display = 'none';

        try {

            const response = await fetch(completeUrl, {

                method: 'POST',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }

            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Kuis gagal diselesaikan.'
                );
            }

            window.location.href =
                result.redirect || indexUrl;

        } catch (error) {

            quizMessage.textContent = error.message;
            quizMessage.style.display = 'block';

            finishButton.disabled = false;
            finishButton.textContent = 'Selesaikan Kuis';

            checking = false;

        }

    });

    // TIMER
    const timerElement = document.getElementById('quizTimer');
    const timerBox = timerElement.closest('.timer-box');

    let timerInterval = null;

    if (expiresAt) {

        const deadline = new Date(
            String(expiresAt).replace(' ', 'T') + '+07:00'
        ).getTime();

        function updateTimer() {

            const remaining = Math.max(
                0,
                Math.floor((deadline - Date.now()) / 1000)
            );

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;

            timerElement.textContent =
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            timerBox.classList.toggle(
                'warning',
                remaining <= 60
            );

            if (remaining <= 0) {

                clearInterval(timerInterval);

                timerElement.textContent = '00:00';

                window.location.href = indexUrl;

            }

        }

        updateTimer();

        timerInterval = setInterval(updateTimer, 1000);

    } else {

        timerElement.textContent = 'Tanpa batas';

    }

    updateScreen();

});
</script>

@endsection
