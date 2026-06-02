<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quiz Result — {{ $quiz->title }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Noto Sans Khmer','Segoe UI',sans-serif;background:#0F172A;color:#F8FAFC;min-height:100vh;padding:32px 16px;}

.result-wrapper{max-width:860px;margin:0 auto;}

.result-hero{
    background:linear-gradient(135deg,#1E293B 0%,#0F172A 100%);
    border:1px solid #334155;border-radius:24px;padding:40px 32px;
    text-align:center;margin-bottom:24px;position:relative;overflow:hidden;
}
.result-hero::before{
    content:'';position:absolute;top:-60px;right:-60px;
    width:200px;height:200px;border-radius:50%;
    background:rgba(99,102,241,0.08);
}
.result-hero::after{
    content:'';position:absolute;bottom:-40px;left:-40px;
    width:160px;height:160px;border-radius:50%;
    background:rgba(16,185,129,0.06);
}

.score-ring-wrap{position:relative;width:160px;height:160px;margin:0 auto 24px;}
.score-ring-wrap svg{transform:rotate(-90deg);}
.score-ring-label{
    position:absolute;inset:0;
    display:flex;flex-direction:column;align-items:center;justify-content:center;
}
.score-ring-label .pct{font-size:2rem;font-weight:800;line-height:1;}
.score-ring-label .lbl{font-size:0.7rem;color:#64748B;margin-top:4px;text-transform:uppercase;letter-spacing:1px;}

.pass-badge{
    display:inline-flex;align-items:center;gap:8px;
    padding:8px 20px;border-radius:30px;font-size:0.9rem;font-weight:700;
    margin:16px auto 0;letter-spacing:0.5px;
}
.pass-badge.passed { background:rgba(16,185,129,0.15); color:#34D399; border:1.5px solid rgba(16,185,129,0.4); }
.pass-badge.failed { background:rgba(239,68,68,0.15);  color:#F87171; border:1.5px solid rgba(239,68,68,0.4); }

.stats-grid{
    display:grid;grid-template-columns:repeat(2,1fr);gap:12px;
    margin-bottom:24px;
}
@media(min-width:576px){.stats-grid{grid-template-columns:repeat(4,1fr);}}
.stat-box{
    background:#1E293B;border:1px solid #334155;border-radius:16px;
    padding:18px 12px;text-align:center;
}
.stat-box .sv{font-size:1.6rem;font-weight:800;line-height:1;margin-bottom:4px;}
.stat-box .sl{font-size:0.72rem;color:#64748B;text-transform:uppercase;letter-spacing:0.5px;}

.review-section{background:#1E293B;border:1px solid #334155;border-radius:20px;overflow:hidden;}
.review-section .review-header{
    background:linear-gradient(135deg,#6366F1,#8B5CF6);
    padding:18px 24px;
    display:flex;align-items:center;justify-content:space-between;
}
.review-section .review-header h5{color:white;font-weight:700;margin:0;font-size:1rem;}

.answer-card{padding:20px 24px;border-bottom:1px solid #334155;}
.answer-card:last-child{border-bottom:none;}
.answer-card .qtext{font-size:0.9rem;font-weight:600;color:#E2E8F0;margin-bottom:12px;line-height:1.5;}
.answer-card .qnum{
    display:inline-flex;align-items:center;gap:6px;
    background:rgba(99,102,241,0.1);color:#A5B4FC;
    border:1px solid rgba(99,102,241,0.25);border-radius:6px;
    padding:2px 8px;font-size:0.72rem;font-weight:700;margin-bottom:8px;
}
.opt-row{
    display:flex;align-items:center;gap:10px;
    padding:9px 14px;border-radius:10px;margin-bottom:6px;
    font-size:0.85rem;border:1.5px solid transparent;
}
.opt-row.correct-ans{background:rgba(16,185,129,0.12);border-color:rgba(16,185,129,0.35);color:#6EE7B7;}
.opt-row.wrong-ans  {background:rgba(239,68,68,0.12); border-color:rgba(239,68,68,0.35); color:#FCA5A5;}
.opt-row.normal-ans {background:#0F172A;border-color:#334155;color:#64748B;}
.opt-row .opt-l{
    width:28px;height:28px;border-radius:7px;border:1.5px solid;
    display:flex;align-items:center;justify-content:center;
    font-weight:700;font-size:0.78rem;flex-shrink:0;
}
.explanation-box{
    background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);
    border-radius:8px;padding:10px 14px;
    font-size:0.8rem;color:#A5B4FC;margin-top:8px;
    display:flex;align-items:flex-start;gap:8px;
}

.btn-back-home{
    display:inline-flex;align-items:center;gap:8px;
    background:#1E293B;border:1.5px solid #334155;color:#94A3B8;
    border-radius:12px;padding:11px 22px;text-decoration:none;
    font-weight:600;transition:all 0.2s;
}
.btn-back-home:hover{border-color:#6366F1;color:#A5B4FC;background:rgba(99,102,241,0.1);}

.btn-retake{
    display:inline-flex;align-items:center;gap:8px;
    background:linear-gradient(135deg,#6366F1,#8B5CF6);color:white;
    border:none;border-radius:12px;padding:11px 24px;text-decoration:none;
    font-weight:700;transition:all 0.2s;
}
.btn-retake:hover{background:linear-gradient(135deg,#4F46E5,#7C3AED);color:white;box-shadow:0 4px 14px rgba(99,102,241,0.4);}
</style>
</head>
<body>
<div class="result-wrapper">

    {{-- HERO SCORE CARD --}}
    <div class="result-hero">
        @php
            $pct     = round($attempt->percentage);
            $passed  = $attempt->passed;
            $ring    = $passed ? '#10B981' : '#EF4444';
            $dash    = round($pct * 2.827); // circumference ≈ 282.7 for r=45
        @endphp

        {{-- Score ring --}}
        <div class="score-ring-wrap">
            <svg width="160" height="160" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" fill="none" stroke="#1E293B" stroke-width="8"/>
                <circle cx="50" cy="50" r="45" fill="none"
                        stroke="{{ $ring }}" stroke-width="8"
                        stroke-linecap="round"
                        stroke-dasharray="{{ $dash }} 282.7"
                        style="transition:stroke-dasharray 1s ease;"/>
            </svg>
            <div class="score-ring-label">
                <span class="pct" style="color:{{ $ring }}">{{ $pct }}%</span>
                <span class="lbl">Score</span>
            </div>
        </div>

        <h4 style="font-weight:800;color:#F8FAFC;margin-bottom:4px;">{{ $quiz->title }}</h4>
        <p style="color:#64748B;font-size:0.875rem;margin-bottom:0;">
            @if($quiz->subject)<i class="bi bi-book me-1"></i>{{ $quiz->subject->name }} ·@endif
            <i class="bi bi-person me-1"></i>{{ $attempt->student?->name }}
        </p>

        <div>
            <span class="pass-badge {{ $passed ? 'passed' : 'failed' }}">
                <i class="bi bi-{{ $passed ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                {{ $passed ? '🎉 ជាប់' : '❌ ធ្លាក់' }}
            </span>
        </div>

        @if($attempt->status === 'timed_out')
            <div style="margin-top:12px;font-size:0.8rem;color:#F87171;">
                <i class="bi bi-alarm me-1"></i>ពេលវេលាអស់ — Auto submitted
            </div>
        @endif
    </div>

    {{-- STATS GRID --}}
    <div class="stats-grid">
        <div class="stat-box">
            <div class="sv" style="color:#A5B4FC;">{{ $quiz->questions_count }}</div>
            <div class="sl">Total Questions</div>
        </div>
        <div class="stat-box">
            <div class="sv" style="color:#34D399;">{{ $attempt->correct_answers }}</div>
            <div class="sl">Correct ✓</div>
        </div>
        <div class="stat-box">
            <div class="sv" style="color:#F87171;">{{ $attempt->wrong_answers }}</div>
            <div class="sl">Wrong ✗</div>
        </div>
        <div class="stat-box">
            <div class="sv" style="color:#FCD34D;">{{ $attempt->unanswered }}</div>
            <div class="sl">Unanswered</div>
        </div>
    </div>

    {{-- EXTRA INFO --}}
    <div style="background:#1E293B;border:1px solid #334155;border-radius:16px;padding:16px 20px;margin-bottom:24px;font-size:0.85rem;color:#64748B;display:flex;flex-wrap:wrap;gap:16px;">
        <span><i class="bi bi-clock me-1"></i>Time: {{ $attempt->time_taken_formatted }}</span>
        <span><i class="bi bi-calendar me-1"></i>Submitted: {{ $attempt->submitted_at?->format('d/m/Y H:i') }}</span>
        <span><i class="bi bi-trophy me-1"></i>Pass mark: {{ $quiz->passing_score }}%</span>
    </div>

    {{-- ACTION BUTTONS --}}
    <div style="display:flex;gap:12px;margin-bottom:28px;flex-wrap:wrap;">
        <a href="{{ route('quiz.index') }}" class="btn-back-home">
            <i class="bi bi-grid"></i> Quiz List
        </a>
        <a href="{{ route('quiz.take', $quiz) }}" class="btn-retake">
            <i class="bi bi-arrow-repeat"></i> Try Again
        </a>
    </div>

    {{-- REVIEW ANSWERS --}}
    @if($quiz->show_result_immediately)
    <div class="review-section mb-4">
        <div class="review-header">
            <h5><i class="bi bi-search me-2"></i>Review Answers</h5>
            <span style="font-size:0.8rem;color:rgba(255,255,255,0.6);">
                {{ $attempt->correct_answers }} correct · {{ $attempt->wrong_answers }} wrong
            </span>
        </div>

        @foreach($attempt->answers as $i => $ans)
        @php
            $q       = $ans->question;
            $sel     = $ans->selected_option;
            $correct = $q?->correct_option;
            $opts    = ['A'=>$q?->option_a,'B'=>$q?->option_b,'C'=>$q?->option_c,'D'=>$q?->option_d];
            $optColors = ['A'=>'#6366F1','B'=>'#10B981','C'=>'#F59E0B','D'=>'#EF4444'];
        @endphp
        <div class="answer-card">
            <div class="qnum"><i class="bi bi-question-circle"></i> Q{{ $i+1 }}</div>
            <div class="qtext">{{ $q?->question }}</div>
            @foreach($opts as $letter => $text)
            @php
                $isCorrect = $letter === $correct;
                $isSelected = $letter === $sel;
                $rowClass = $isCorrect ? 'correct-ans' : ($isSelected && !$isCorrect ? 'wrong-ans' : 'normal-ans');
                $lBorderColor = $isCorrect ? '#10B981' : ($isSelected ? '#EF4444' : '#334155');
            @endphp
            <div class="opt-row {{ $rowClass }}">
                <div class="opt-l" style="border-color:{{ $lBorderColor }};color:{{ $lBorderColor }};">{{ $letter }}</div>
                <div style="flex:1;">{{ $text }}</div>
                @if($isCorrect)<i class="bi bi-check-circle-fill" style="color:#10B981;"></i>@endif
                @if($isSelected && !$isCorrect)<i class="bi bi-x-circle-fill" style="color:#EF4444;"></i>@endif
            </div>
            @endforeach

            @if($q?->explanation)
            <div class="explanation-box">
                <i class="bi bi-lightbulb-fill" style="margin-top:2px;flex-shrink:0;"></i>
                <span>{{ $q->explanation }}</span>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
