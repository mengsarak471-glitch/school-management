@extends('layouts.app')
@push('styles')
<style>
    .q-section { background:#0F172A; min-height:100vh; padding:28px 0; }
    .q-card {
        background:#1E293B; border:1px solid #334155;
        border-radius:16px; padding:24px; margin-bottom:16px; color:#F8FAFC;
    }
    .q-card .q-num {
        background:rgba(99,102,241,0.15); color:#A5B4FC;
        border:1px solid rgba(99,102,241,0.3); border-radius:8px;
        padding:4px 12px; font-size:0.8rem; font-weight:700;
        display:inline-flex; align-items:center; gap:6px;
    }
    .q-input {
        background:#0F172A !important; border:1px solid #334155 !important;
        color:#F8FAFC !important; border-radius:10px; padding:10px 14px;
    }
    .q-input:focus { border-color:#6366F1 !important; box-shadow:0 0 0 3px rgba(99,102,241,0.15)!important; }
    .q-input::placeholder { color:#475569!important; }
    .q-label { color:#94A3B8; font-size:0.8rem; font-weight:600; margin-bottom:6px; }
    .option-row { position:relative; }
    .option-letter {
        position:absolute; left:12px; top:50%; transform:translateY(-50%);
        width:24px; height:24px; border-radius:6px;
        display:flex; align-items:center; justify-content:center;
        font-size:0.75rem; font-weight:700; pointer-events:none;
    }
    .opt-A { background:rgba(99,102,241,0.2); color:#A5B4FC; }
    .opt-B { background:rgba(16,185,129,0.2); color:#6EE7B7; }
    .opt-C { background:rgba(245,158,11,0.2); color:#FCD34D; }
    .opt-D { background:rgba(239,68,68,0.2); color:#FCA5A5; }
    .q-input-padded { padding-left:44px !important; }
    .correct-select {
        background:#0F172A !important; border:1px solid #334155 !important;
        color:#F8FAFC !important; border-radius:10px; padding:8px 14px; cursor:pointer;
    }
    .correct-select:focus { border-color:#10B981 !important; box-shadow:0 0 0 3px rgba(16,185,129,0.15)!important; }
    .btn-add-question {
        background:rgba(99,102,241,0.1); border:1px dashed #6366F1;
        color:#A5B4FC; border-radius:12px; padding:14px;
        width:100%; font-weight:600; transition:all 0.2s; cursor:pointer;
        margin-bottom:16px;
    }
    .btn-add-question:hover { background:rgba(99,102,241,0.2); color:#C7D2FE; }
    .btn-remove-q {
        background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.25);
        color:#F87171; border-radius:8px; padding:6px 12px; cursor:pointer;
        font-size:0.8rem; transition:all 0.2s;
    }
    .btn-remove-q:hover { background:rgba(239,68,68,0.2); }
    .save-bar {
        position:sticky; bottom:0; background:#1E293B;
        border-top:1px solid #334155; padding:16px 0;
        z-index:100; margin-top:20px;
    }
    .btn-save-questions {
        background:linear-gradient(135deg,#6366F1,#8B5CF6); color:white;
        border:none; border-radius:12px; padding:13px 32px;
        font-weight:700; font-size:0.95rem;
        transition:all 0.2s; display:inline-flex; align-items:center; gap:8px;
    }
    .btn-save-questions:hover {
        background:linear-gradient(135deg,#4F46E5,#7C3AED);
        color:white; box-shadow:0 4px 14px rgba(99,102,241,0.4);
    }
</style>
@endpush
@section('content')
<div class="q-section">
    <div class="container-fluid" style="max-width:900px;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('quiz.index') }}"
               style="background:#1E293B;border:1px solid #334155;color:#94A3B8;width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;text-decoration:none;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="mb-0" style="color:#F8FAFC; font-weight:700;">
                    <i class="bi bi-list-check me-2" style="color:#6366F1;"></i>Questions: {{ $quiz->title }}
                </h4>
                <small style="color:#64748B;">{{ $quiz->questions->count() }} questions saved</small>
            </div>
        </div>

        <form action="{{ route('quiz.questions.store', $quiz) }}" method="POST" id="questionsForm">
            @csrf
            <div id="questionsContainer">
                @forelse($quiz->questions as $qi => $q)
                <!-- Existing question -->
                <div class="q-card question-block" data-index="{{ $qi }}">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="q-num"><i class="bi bi-question-lg"></i> Question {{ $qi + 1 }}</span>
                        <button type="button" class="btn-remove-q" onclick="removeQuestion(this)">
                            <i class="bi bi-trash me-1"></i>Remove
                        </button>
                    </div>
                    <div class="mb-3">
                        <label class="q-label">Question *</label>
                        <textarea name="questions[{{ $qi }}][question]" class="q-input form-control"
                                  rows="2" required>{{ $q->question }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        @foreach(['a','b','c','d'] as $opt)
                        <div class="col-12 col-md-6">
                            <label class="q-label">Option {{ strtoupper($opt) }} *</label>
                            <div class="option-row">
                                <span class="option-letter opt-{{ strtoupper($opt) }}">{{ strtoupper($opt) }}</span>
                                <input type="text" name="questions[{{ $qi }}][option_{{ $opt }}]"
                                       class="q-input form-control q-input-padded" required
                                       value="{{ $q->{'option_'.$opt} }}"
                                       placeholder="Option {{ strtoupper($opt) }}">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="q-label">Correct Answer *</label>
                            <select name="questions[{{ $qi }}][correct_option]" class="correct-select form-select" required>
                                @foreach(['A','B','C','D'] as $opt)
                                    <option value="{{ $opt }}" {{ $q->correct_option==$opt?'selected':'' }}>
                                        Option {{ $opt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="q-label">Marks</label>
                            <input type="number" name="questions[{{ $qi }}][marks]"
                                   class="q-input form-control" value="{{ $q->marks }}" min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="q-label">Explanation (optional)</label>
                            <input type="text" name="questions[{{ $qi }}][explanation]"
                                   class="q-input form-control" value="{{ $q->explanation }}"
                                   placeholder="Why this answer?">
                        </div>
                    </div>
                </div>
                @empty
                <!-- Empty placeholder — JS will fill -->
                @endforelse
            </div>

            <button type="button" class="btn-add-question" onclick="addQuestion()">
                <i class="bi bi-plus-circle me-2"></i>Add New Question
            </button>

            <div class="save-bar">
                <div class="d-flex justify-content-between align-items-center">
                    <span id="qCount" style="color:#64748B; font-size:0.875rem;">
                        <i class="bi bi-list-check me-1"></i>
                        <span id="qCountNum">{{ $quiz->questions->count() }}</span> question(s)
                    </span>
                    <button type="submit" class="btn-save-questions">
                        <i class="bi bi-save-fill"></i> Save & Activate Quiz
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
let qIndex = {{ $quiz->questions->count() }};

function addQuestion() {
    const i = qIndex++;
    const html = `
    <div class="q-card question-block" data-index="${i}">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="q-num"><i class="bi bi-question-lg"></i> Question <span class="q-num-text"></span></span>
            <button type="button" class="btn-remove-q" onclick="removeQuestion(this)">
                <i class="bi bi-trash me-1"></i>Remove
            </button>
        </div>
        <div class="mb-3">
            <label class="q-label">Question *</label>
            <textarea name="questions[${i}][question]" class="q-input form-control" rows="2" required
                      placeholder="Type your question here..."></textarea>
        </div>
        <div class="row g-2 mb-3">
            ${['a','b','c','d'].map(opt => `
            <div class="col-12 col-md-6">
                <label class="q-label">Option ${opt.toUpperCase()} *</label>
                <div class="option-row">
                    <span class="option-letter opt-${opt.toUpperCase()}">${opt.toUpperCase()}</span>
                    <input type="text" name="questions[${i}][option_${opt}]"
                           class="q-input form-control q-input-padded" required
                           placeholder="Option ${opt.toUpperCase()}">
                </div>
            </div>`).join('')}
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="q-label">Correct Answer *</label>
                <select name="questions[${i}][correct_option]" class="correct-select form-select" required>
                    <option value="A">Option A</option>
                    <option value="B">Option B</option>
                    <option value="C">Option C</option>
                    <option value="D">Option D</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="q-label">Marks</label>
                <input type="number" name="questions[${i}][marks]" class="q-input form-control" value="1" min="1">
            </div>
            <div class="col-md-4">
                <label class="q-label">Explanation</label>
                <input type="text" name="questions[${i}][explanation]" class="q-input form-control"
                       placeholder="Why this answer?">
            </div>
        </div>
    </div>`;

    document.getElementById('questionsContainer').insertAdjacentHTML('beforeend', html);
    renumberQuestions();
    document.querySelector('.question-block:last-child').scrollIntoView({ behavior:'smooth', block:'center' });
}

function removeQuestion(btn) {
    if (document.querySelectorAll('.question-block').length <= 1) {
        alert('At least 1 question is required.'); return;
    }
    btn.closest('.question-block').remove();
    renumberQuestions();
}

function renumberQuestions() {
    const blocks = document.querySelectorAll('.question-block');
    blocks.forEach((b, i) => {
        const numEl = b.querySelector('.q-num-text');
        if (numEl) numEl.textContent = i + 1;
        // Update all name attributes with new index
        b.querySelectorAll('[name]').forEach(el => {
            el.name = el.name.replace(/questions\[\d+\]/, `questions[${i}]`);
        });
    });
    document.getElementById('qCountNum').textContent = blocks.length;
}

// Initialize numbering on load
document.querySelectorAll('.q-num-text').forEach((el, i) => el.textContent = i + 1);

// If no questions exist, add one empty
if ({{ $quiz->questions->count() }} === 0) { addQuestion(); }
</script>
@endpush
