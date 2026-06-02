<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $quiz->title }} — Quiz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Noto Sans Khmer','Segoe UI',sans-serif;background:#0F172A;color:#F8FAFC;min-height:100vh;}
/* ── TOP BAR ── */
.quiz-topbar{
    background:#1E293B;border-bottom:1px solid #334155;
    padding:14px 20px;position:sticky;top:0;z-index:100;
    display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
}
.quiz-title-info h6{font-size:1rem;font-weight:700;color:#F8FAFC;margin:0;}
.quiz-title-info small{font-size:0.75rem;color:#64748B;}
.timer-box{
    background:rgba(99,102,241,0.15);border:1.5px solid rgba(99,102,241,0.4);
    border-radius:12px;padding:8px 20px;
    display:flex;align-items:center;gap:10px;
    font-size:1.2rem;font-weight:700;color:#A5B4FC;
    transition:all 0.3s;
}
.timer-box.warning{background:rgba(245,158,11,0.15);border-color:rgba(245,158,11,0.4);color:#FCD34D;}
.timer-box.danger{background:rgba(239,68,68,0.2);border-color:rgba(239,68,68,0.5);color:#F87171;animation:pulse 1s infinite;}
@keyframes pulse{0%,100%{transform:scale(1);}50%{transform:scale(1.03);}}
/* ── PROGRESS BAR ── */
.progress-bar-wrap{background:#1E293B;padding:8px 20px;border-bottom:1px solid #334155;}
.quiz-progress{height:6px;background:#334155;border-radius:3px;overflow:hidden;}
.quiz-progress-fill{height:100%;background:linear-gradient(90deg,#6366F1,#8B5CF6);border-radius:3px;transition:width 0.4s ease;}
.progress-label{font-size:0.72rem;color:#64748B;margin-top:5px;}
/* ── LAYOUT ── */
.quiz-body{display:grid;grid-template-columns:1fr 260px;gap:20px;max-width:1100px;margin:0 auto;padding:24px 20px;}
@media(max-width:768px){.quiz-body{grid-template-columns:1fr;}.q-nav-panel{order:-1;}}
/* ── QUESTION CARD ── */
.question-card{background:#1E293B;border:1px solid #334155;border-radius:20px;padding:28px;position:relative;}
.q-badge{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);
    border-radius:10px;padding:6px 14px;font-size:0.8rem;color:#A5B4FC;font-weight:600;
    margin-bottom:18px;
}
.question-text{font-size:1.05rem;font-weight:600;color:#F1F5F9;line-height:1.7;margin-bottom:24px;}
/* ── OPTIONS ── */
.option-btn{
    width:100%;background:#0F172A;border:1.5px solid #334155;
    border-radius:14px;padding:14px 18px;
    display:flex;align-items:center;gap:14px;
    cursor:pointer;transition:all 0.18s;margin-bottom:10px;
    text-align:left;color:#F8FAFC;
}
.option-btn:hover{border-color:#6366F1;background:rgba(99,102,241,0.07);}
.option-btn.selected{
    border-color:#6366F1 !important;
    background:rgba(99,102,241,0.15) !important;
    box-shadow:0 0 0 3px rgba(99,102,241,0.2);
}
.option-btn.selected .opt-letter-box{background:#6366F1;color:white;border-color:#6366F1;}
.opt-letter-box{
    width:36px;height:36px;border-radius:10px;
    border:1.5px solid #334155;background:#1E293B;
    display:flex;align-items:center;justify-content:center;
    font-weight:700;font-size:0.85rem;color:#94A3B8;
    flex-shrink:0;transition:all 0.18s;
}
.opt-text{font-size:0.9rem;line-height:1.5;flex:1;}
/* ── NAV BUTTONS ── */
.nav-btns{display:flex;gap:12px;margin-top:24px;justify-content:space-between;}
.btn-prev,.btn-next{
    padding:11px 24px;border-radius:12px;font-weight:600;
    font-size:0.875rem;display:inline-flex;align-items:center;gap:8px;
    cursor:pointer;transition:all 0.2s;border:none;
}
.btn-prev{background:#1E293B;border:1.5px solid #334155;color:#94A3B8;}
.btn-prev:hover{border-color:#6366F1;color:#A5B4FC;}
.btn-next{background:#6366F1;color:white;flex:1;justify-content:center;}
.btn-next:hover{background:#4F46E5;box-shadow:0 4px 14px rgba(99,102,241,0.4);}
.btn-submit{background:linear-gradient(135deg,#10B981,#059669);color:white;flex:1;justify-content:center;}
.btn-submit:hover{background:linear-gradient(135deg,#059669,#047857);box-shadow:0 4px 14px rgba(16,185,129,0.4);}
/* ── NAVIGATOR PANEL ── */
.q-nav-panel{background:#1E293B;border:1px solid #334155;border-radius:16px;padding:20px;align-self:start;position:sticky;top:100px;}
.q-nav-panel h6{font-size:0.8rem;font-weight:700;color:#64748B;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:14px;}
.q-nav-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;}
.q-nav-btn{
    width:38px;height:38px;border-radius:8px;border:1.5px solid #334155;
    background:#0F172A;color:#64748B;font-size:0.8rem;font-weight:600;
    cursor:pointer;transition:all 0.15s;display:flex;align-items:center;justify-content:center;
}
.q-nav-btn.current{border-color:#6366F1;background:rgba(99,102,241,0.2);color:#A5B4FC;}
.q-nav-btn.answered{border-color:#10B981;background:rgba(16,185,129,0.15);color:#34D399;}
.q-nav-btn:hover{border-color:#6366F1;}
.nav-legend{display:flex;flex-direction:column;gap:6px;margin-top:14px;font-size:0.75rem;color:#64748B;}
.nav-legend span{display:flex;align-items:center;gap:8px;}
.legend-dot{width:12px;height:12px;border-radius:3px;flex-shrink:0;}
</style>
</head>
<body>

<form id="quizForm" action="{{ route('quiz.submit', $quiz) }}" method="POST">
@csrf
<input type="hidden" name="time_taken" id="timeTaken" value="0">
<input type="hidden" name="timed_out" id="timedOut" value="0">

{{-- TOP BAR --}}
<div class="quiz-topbar">
    <div class="quiz-title-info">
        <h6>{{ $quiz->title }}</h6>
        <small>
            @if($quiz->subject)<i class="bi bi-book me-1"></i>{{ $quiz->subject->name }} ·@endif
            <i class="bi bi-question-circle me-1"></i>{{ $questions->count() }} Questions ·
            <i class="bi bi-person me-1"></i>{{ $student->name }}
        </small>
    </div>
    <div class="timer-box" id="timerBox">
        <i class="bi bi-clock-fill"></i>
        <span id="timerDisplay">{{ sprintf('%02d:%02d', $quiz->duration_minutes, 0) }}</span>
    </div>
</div>

{{-- PROGRESS BAR --}}
<div class="progress-bar-wrap">
    <div class="quiz-progress">
        <div class="quiz-progress-fill" id="progressFill" style="width:0%"></div>
    </div>
    <div class="progress-label">
        <span id="answeredCount">0</span> / {{ $questions->count() }} answered
        (<span id="progressPct">0</span>%)
    </div>
</div>

{{-- BODY --}}
<div class="quiz-body">
    {{-- LEFT: Question Card --}}
    <div>
        @foreach($questions as $qi => $q)
        <div class="question-card" id="qCard{{ $qi }}" style="{{ $qi > 0 ? 'display:none;' : '' }}">
            <div class="q-badge">
                <i class="bi bi-question-circle"></i>
                Question {{ $qi + 1 }} of {{ $questions->count() }}
                <span style="margin-left:8px;color:#64748B;">·</span>
                <span style="color:#FCD34D;"><i class="bi bi-star-fill me-1"></i>{{ $q->marks }} mark{{ $q->marks>1?'s':'' }}</span>
            </div>
            <div class="question-text">{{ $q->question }}</div>

            @php $opts = ['A'=>$q->option_a,'B'=>$q->option_b,'C'=>$q->option_c,'D'=>$q->option_d]; @endphp
            @foreach($opts as $letter => $text)
            @php $existingSelected = $existingAnswers->get($q->id); @endphp
            <button type="button"
                    class="option-btn {{ $existingSelected === $letter ? 'selected' : '' }}"
                    onclick="selectOption({{ $qi }}, {{ $q->id }}, '{{ $letter }}', this)">
                <div class="opt-letter-box">{{ $letter }}</div>
                <div class="opt-text">{{ $text }}</div>
            </button>
            <input type="radio" name="answers[{{ $q->id }}]" value="{{ $letter }}" class="d-none"
                   id="opt_{{ $q->id }}_{{ $letter }}"
                   {{ $existingSelected === $letter ? 'checked' : '' }}>
            @endforeach

            <div class="nav-btns">
                @if($qi > 0)
                    <button type="button" class="btn-prev" onclick="goTo({{ $qi - 1 }})">
                        <i class="bi bi-chevron-left"></i> Previous
                    </button>
                @else
                    <div></div>
                @endif

                @if($qi < $questions->count() - 1)
                    <button type="button" class="btn-next" onclick="goTo({{ $qi + 1 }})">
                        Next <i class="bi bi-chevron-right"></i>
                    </button>
                @else
                    <button type="button" class="btn-submit btn-next"
                            onclick="document.getElementById('confirmModal').style.display='flex'">
                        <i class="bi bi-send-check-fill"></i> Submit Quiz
                    </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- RIGHT: Navigator Panel --}}
    <div class="q-nav-panel">
        <h6><i class="bi bi-grid-3x3-gap me-1"></i>Question Navigator</h6>
        <div class="q-nav-grid">
            @foreach($questions as $qi => $q)
            @php $a = $existingAnswers->get($q->id); @endphp
            <button type="button"
                    class="q-nav-btn {{ $qi===0?'current':'' }} {{ $a?'answered':'' }}"
                    id="navBtn{{ $qi }}"
                    onclick="goTo({{ $qi }})">
                {{ $qi + 1 }}
            </button>
            @endforeach
        </div>
        <div class="nav-legend">
            <span><span class="legend-dot" style="background:rgba(16,185,129,0.5);border:1.5px solid #10B981;"></span>Answered</span>
            <span><span class="legend-dot" style="background:rgba(99,102,241,0.3);border:1.5px solid #6366F1;"></span>Current</span>
            <span><span class="legend-dot" style="background:#1E293B;border:1.5px solid #334155;"></span>Not answered</span>
        </div>
        <button type="button"
                class="btn-submit btn-next w-100 mt-3"
                style="padding:10px;"
                onclick="document.getElementById('confirmModal').style.display='flex'">
            <i class="bi bi-send-check-fill me-1"></i>Submit Quiz
        </button>
    </div>
</div>
</form>

{{-- CONFIRM MODAL --}}
<div id="confirmModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#1E293B;border:1px solid #334155;border-radius:20px;padding:32px;max-width:420px;width:90%;text-align:center;">
        <div style="width:64px;height:64px;background:rgba(99,102,241,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <i class="bi bi-send-check-fill" style="font-size:1.8rem;color:#6366F1;"></i>
        </div>
        <h5 style="color:#F8FAFC;font-weight:700;margin-bottom:8px;">Submit Quiz?</h5>
        <p style="color:#64748B;font-size:0.875rem;margin-bottom:6px;">
            Answered: <strong id="modal-answered" style="color:#34D399;">0</strong> /
            <strong>{{ $questions->count() }}</strong>
        </p>
        <p style="color:#64748B;font-size:0.875rem;margin-bottom:24px;">
            Unanswered: <strong id="modal-unanswered" style="color:#F87171;">{{ $questions->count() }}</strong>
        </p>
        <div style="display:flex;gap:12px;">
            <button onclick="document.getElementById('confirmModal').style.display='none'"
                    style="flex:1;padding:12px;background:#0F172A;border:1.5px solid #334155;color:#94A3B8;border-radius:12px;cursor:pointer;font-weight:600;">
                <i class="bi bi-x-circle me-1"></i> Cancel
            </button>
            <button onclick="submitQuiz(false)"
                    style="flex:1;padding:12px;background:linear-gradient(135deg,#10B981,#059669);border:none;color:white;border-radius:12px;cursor:pointer;font-weight:700;">
                <i class="bi bi-check-circle-fill me-1"></i> Confirm
            </button>
        </div>
    </div>
</div>

{{-- TIMEOUT MODAL --}}
<div id="timeoutModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#1E293B;border:1px solid #EF4444;border-radius:20px;padding:32px;max-width:380px;width:90%;text-align:center;">
        <i class="bi bi-alarm-fill" style="font-size:3rem;color:#EF4444;display:block;margin-bottom:16px;"></i>
        <h5 style="color:#F8FAFC;font-weight:700;margin-bottom:8px;">ពេលវេលាអស់ហើយ!</h5>
        <p style="color:#94A3B8;font-size:0.875rem;margin-bottom:20px;">Quiz នឹងត្រូវ submit ដោយស្វ័យប្រវត្តិ...</p>
        <div class="spinner-border" style="color:#6366F1;"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const totalQ    = {{ $questions->count() }};
const totalSecs = {{ $quiz->duration_minutes * 60 }};
let   remaining = totalSecs;
let   currentQ  = 0;
const answered  = {};

// Pre-fill from existing answers
@foreach($existingAnswers as $qid => $sel)
answered[{{ $qid }}] = '{{ $sel }}';
@endforeach

// ── TIMER ──
const timerDisplay = document.getElementById('timerDisplay');
const timerBox     = document.getElementById('timerBox');

const countdown = setInterval(() => {
    remaining--;
    document.getElementById('timeTaken').value = totalSecs - remaining;

    const m = Math.floor(remaining / 60);
    const s = remaining % 60;
    timerDisplay.textContent = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');

    if (remaining <= 60)  timerBox.classList.add('warning');
    if (remaining <= 10)  { timerBox.classList.remove('warning'); timerBox.classList.add('danger'); }
    if (remaining <= 0)   { clearInterval(countdown); submitQuiz(true); }
}, 1000);

// ── NAVIGATION ──
function goTo(index) {
    document.getElementById('qCard' + currentQ).style.display = 'none';
    document.getElementById('navBtn' + currentQ).classList.remove('current');
    currentQ = index;
    document.getElementById('qCard' + currentQ).style.display = 'block';
    document.getElementById('navBtn' + currentQ).classList.add('current');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── SELECT OPTION ──
function selectOption(qIndex, qId, letter, btn) {
    // Deselect all options in this question
    const card = document.getElementById('qCard' + qIndex);
    card.querySelectorAll('.option-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');

    // Check the hidden radio
    document.getElementById('opt_' + qId + '_' + letter).checked = true;

    // Record answer
    answered[qId] = letter;

    // Update nav button
    document.getElementById('navBtn' + qIndex).classList.add('answered');
    updateProgress();
}

// ── PROGRESS ──
function updateProgress() {
    const count = Object.keys(answered).length;
    const pct   = Math.round((count / totalQ) * 100);
    document.getElementById('progressFill').style.width  = pct + '%';
    document.getElementById('answeredCount').textContent = count;
    document.getElementById('progressPct').textContent   = pct;
    document.getElementById('modal-answered').textContent   = count;
    document.getElementById('modal-unanswered').textContent = totalQ - count;
}

// ── SUBMIT ──
function submitQuiz(timedOut) {
    clearInterval(countdown);
    if (timedOut) {
        document.getElementById('timedOut').value = 1;
        document.getElementById('timeoutModal').style.display = 'flex';
        setTimeout(() => document.getElementById('quizForm').submit(), 2500);
    } else {
        document.getElementById('confirmModal').style.display = 'none';
        document.getElementById('quizForm').submit();
    }
}

// Initialize
updateProgress();
</script>
</body>
</html>
