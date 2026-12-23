<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>授業を登録 | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
  <header class="bg-[#1f3a5f] text-white">
    <div class="mx-auto max-w-5xl px-4 py-4">
      <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
      <h1 class="mt-1 text-xl font-bold">授業を登録</h1>
    </div>
  </header>

  <main class="mx-auto max-w-2xl px-4 py-8">
    <a href="{{ route('entries.index') }}" class="text-sm font-medium text-blue-800 hover:underline">← 登録一覧へ戻る</a>

    <section class="mt-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
      <h2 class="text-lg font-bold">時間割への授業登録</h2>
      <p class="mt-1 text-sm text-slate-500">曜日と時限を選び、授業名と教室を入力してください。</p>

      @if ($errors->any())
        <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
          <p class="font-semibold">入力内容を確認してください。</p>
          <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('entries.store') }}" method="POST" class="mt-6 space-y-5">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label for="day" class="block text-sm font-semibold">曜日</label>
            <select id="day" name="day" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100">
              <option value="">曜日を選択</option>
              @foreach ([1 => '月曜日', 2 => '火曜日', 3 => '水曜日', 4 => '木曜日', 5 => '金曜日'] as $value => $label)
                <option value="{{ $value }}" @selected((string) old('day') === (string) $value)>{{ $label }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label for="period" class="block text-sm font-semibold">時限</label>
            <select id="period" name="period" required class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100">
              <option value="">時限を選択</option>
              @foreach (range(1, 6) as $value)
                <option value="{{ $value }}" @selected((string) old('period') === (string) $value)>{{ $value }}限</option>
              @endforeach
            </select>
          </div>
        </div>

        <div>
          <label for="course_name" class="block text-sm font-semibold">授業名</label>
          <input id="course_name" name="course_name" type="text" value="{{ old('course_name') }}" required maxlength="255" autocomplete="off" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100">
        </div>

        <div>
          <label for="room" class="block text-sm font-semibold">教室</label>
          <input id="room" name="room" type="text" value="{{ old('room') }}" required maxlength="100" autocomplete="off" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100">
        </div>

        <button type="submit" class="w-full rounded-lg bg-[#1f3a5f] px-4 py-3 font-semibold text-white transition hover:bg-blue-900 sm:w-auto">授業を登録する</button>
      </form>
    </section>
  </main>
</body>
</html>
