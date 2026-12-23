<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>登録した授業 | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
  <header class="bg-[#1f3a5f] text-white">
    <div class="mx-auto max-w-5xl px-4 py-4">
      <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
      <h1 class="mt-1 text-xl font-bold">登録した授業</h1>
    </div>
  </header>

  <main class="mx-auto max-w-5xl px-4 py-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="text-lg font-bold">時間割一覧</h2>
        <p class="mt-1 text-sm text-slate-500">登録済みの授業を曜日・時限順に表示しています。</p>
      </div>
      <a href="{{ route('entries.create') }}" class="rounded-lg bg-[#1f3a5f] px-4 py-2.5 font-semibold text-white transition hover:bg-blue-900">＋ 授業を登録</a>
    </div>

    @if (session('status'))
      <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
        {{ session('status') }}
      </div>
    @endif

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-700">
          <thead class="bg-slate-50 text-slate-600">
            <tr>
              <th class="px-4 py-3 font-semibold">曜日</th>
              <th class="px-4 py-3 font-semibold">時限</th>
              <th class="px-4 py-3 font-semibold">授業名</th>
              <th class="px-4 py-3 font-semibold">教室</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($entries as $entry)
              <tr class="border-t border-slate-200">
                <td class="px-4 py-3">{{ [1 => '月曜日', 2 => '火曜日', 3 => '水曜日', 4 => '木曜日', 5 => '金曜日'][$entry->day] ?? $entry->day }}</td>
                <td class="px-4 py-3">{{ $entry->period }}限</td>
                <td class="px-4 py-3">{{ $entry->course_name ?? '（未入力）' }}</td>
                <td class="px-4 py-3">{{ $entry->room ?? '（未入力）' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-4 py-8 text-center text-slate-500">授業はまだ登録されていません。</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
