<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقييم الخدمة</title>
    <style>
        body { background: linear-gradient(135deg,#1e3a5f,#2563eb); min-height:100vh; display:flex; align-items:center; justify-content:center; margin:0; font-family:'Segoe UI',sans-serif; color:#1f2937; }
        .card { width:min(520px,100%); background:#fff; border-radius:24px; box-shadow:0 24px 80px rgba(15,23,42,.18); padding:32px; }
        h1 { margin:0 0 12px; font-size:28px; color:#111827; }
        .meta { color:#475569; margin-bottom:22px; }
        .stars { display:flex; gap:10px; justify-content:center; margin-bottom:12px; }
        .star-btn { font-size:3rem; background:none; border:none; color:#cbd5e1; cursor:pointer; transition:.2s; }
        .star-btn.active, .star-btn:hover { color:#f59e0b; transform:scale(1.1); }
        .note-label { text-align:center; margin-bottom:20px; color:#334155; min-height:26px; }
        textarea { width:100%; min-height:120px; border:1px solid #cbd5e1; border-radius:16px; padding:14px; resize:vertical; font-size:1rem; }
        .btn-primary { width:100%; border:none; border-radius:14px; padding:14px; background:#1e3a5f; color:#fff; font-size:1rem; font-weight:700; cursor:pointer; }
        .btn-primary:disabled { background:#94a3b8; cursor:not-allowed; }
        .field { margin-bottom:18px; }
        .error { color:#dc2626; margin-top:8px; font-size:.95rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1>قيّم خدمتنا</h1>
        <p class="meta">التقني: <strong>{{ $evaluation->technicien->name }}</strong> · رقم التدخل: <strong>{{ $evaluation->intervention->numero }}</strong></p>

        <form action="{{ route('evaluation.store', $evaluation->token) }}" method="POST">
            @csrf

            <div class="field">
                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" class="star-btn" data-val="{{ $i }}">★</button>
                    @endfor
                </div>
                <input type="hidden" name="note" id="noteInput" value="{{ old('note', '') }}">
                <div id="noteLabel" class="note-label">اختر تقييمك</div>
                @error('note')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="commentaire">تعليقك (اختياري)</label>
                <textarea id="commentaire" name="commentaire" placeholder="اكتب تعليقك هنا...">{{ old('commentaire') }}</textarea>
                @error('commentaire')<div class="error">{{ $message }}</div>@enderror
            </div>

            <button type="submit" id="submitBtn" class="btn-primary" disabled>إرسال التقييم</button>
        </form>
    </div>

    <script>
        const labels = ['', 'ضعيف جداً 😞', 'ضعيف 😕', 'متوسط 😐', 'جيد 😊', 'ممتاز 🤩'];
        const stars = document.querySelectorAll('.star-btn');
        const input = document.getElementById('noteInput');
        const label = document.getElementById('noteLabel');
        const btn = document.getElementById('submitBtn');

        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                const value = parseInt(star.dataset.val, 10);
                input.value = value;
                label.textContent = labels[value];
                btn.disabled = false;

                stars.forEach((other, otherIndex) => {
                    other.classList.toggle('active', otherIndex < value);
                });
            });
        });
    </script>
</body>
</html>
