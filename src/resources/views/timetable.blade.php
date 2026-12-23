<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>わたしの時間割づくり | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
  <header class="bg-[#1f3a5f] text-white">
    <div class="max-w-5xl mx-auto px-4 py-4">
      <p class="text-xs tracking-widest text-blue-100">POSSE大学 学務ポータル</p>
      <h1 class="mt-1 text-xl font-bold">わたしの時間割づくり</h1>
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 py-6">
    <p class="mb-6 text-sm leading-relaxed bg-amber-50 border border-amber-200 text-amber-900 rounded-lg px-4 py-3">
      今は一部の授業をデータベースから表示しています。区画1・2はデータベースの検索結果です。
    </p>

    <div class="grid gap-6 md:grid-cols-2">
      <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
        <div class="px-5 pt-4 pb-3 border-b border-slate-200">
          <h2 class="text-base font-bold text-slate-800">
            <span class="text-slate-500 mr-2">区画1</span>月曜日の授業
          </h2>
          <p class="mt-1 text-xs text-slate-500">時限の早い順に並べています。</p>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-slate-700">
            <thead class="bg-slate-50 text-slate-600">
              <tr>
                <th class="px-4 py-2 font-medium whitespace-nowrap">時限</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">担当教員</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">教室</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($mondayCourses as $course)
                <tr class="border-t border-slate-200">
                  <td class="px-4 py-2 whitespace-nowrap">{{ $course->period }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $course->name }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $course->teacher }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $course->room }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>

      <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
        <div class="px-5 pt-4 pb-3 border-b border-slate-200">
          <h2 class="text-base font-bold text-slate-800">
            <span class="text-slate-500 mr-2">区画2</span>必修科目
          </h2>
          <p class="mt-1 text-xs text-slate-500">科目コードの順に並べています。</p>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-slate-700">
            <thead class="bg-slate-50 text-slate-600">
              <tr>
                <th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th>
                <th class="px-4 py-2 font-medium whitespace-nowrap">単位数</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($requiredCourses as $course)
                <tr class="border-t border-slate-200">
                  <td class="px-4 py-2 whitespace-nowrap">{{ $course->name }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">{{ $course->credits }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>

    <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
      <div class="px-5 pt-4 pb-3 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-800"><span class="text-slate-500 mr-2">区画3</span>3限以降の2単位の授業</h2>
        <p class="mt-1 text-xs text-slate-500">曜日、時限の順に並べています。曜日は「月」〜「金」で表示しています。</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-700">
          <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-2 font-medium whitespace-nowrap">曜日</th><th class="px-4 py-2 font-medium whitespace-nowrap">時限</th><th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th></tr></thead>
          <tbody>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">月</td><td class="px-4 py-2">3</td><td class="px-4 py-2">情報倫理</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">月</td><td class="px-4 py-2">4</td><td class="px-4 py-2">微分積分</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">月</td><td class="px-4 py-2">5</td><td class="px-4 py-2">社会学概論</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">火</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Webプログラミング演習</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">火</td><td class="px-4 py-2">4</td><td class="px-4 py-2">線形代数</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">火</td><td class="px-4 py-2">5</td><td class="px-4 py-2">日本史概説</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">水</td><td class="px-4 py-2">3</td><td class="px-4 py-2">データ分析演習</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">水</td><td class="px-4 py-2">4</td><td class="px-4 py-2">簿記演習</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">水</td><td class="px-4 py-2">4</td><td class="px-4 py-2">ネットワーク論</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">木</td><td class="px-4 py-2">3</td><td class="px-4 py-2">プログラミング演習</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">木</td><td class="px-4 py-2">4</td><td class="px-4 py-2">認知心理学</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">金</td><td class="px-4 py-2">3</td><td class="px-4 py-2">UXデザイン演習</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">金</td><td class="px-4 py-2">5</td><td class="px-4 py-2">ゼミナール</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
      <div class="px-5 pt-4 pb-3 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-800"><span class="text-slate-500 mr-2">区画4</span>演習の授業</h2>
        <p class="mt-1 text-xs text-slate-500">科目コードの順に並べています。</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-700">
          <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th><th class="px-4 py-2 font-medium whitespace-nowrap">担当教員</th><th class="px-4 py-2 font-medium whitespace-nowrap">教室</th></tr></thead>
          <tbody>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">簿記演習</td><td class="px-4 py-2">藤田 剛</td><td class="px-4 py-2">A202</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">データ分析演習</td><td class="px-4 py-2">大野 誠</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">プログラミング演習</td><td class="px-4 py-2">前田 光</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">Webプログラミング演習</td><td class="px-4 py-2">前田 光</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">UXデザイン演習</td><td class="px-4 py-2">岡田 恵</td><td class="px-4 py-2">J202</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
      <div class="px-5 pt-4 pb-3 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-800"><span class="text-slate-500 mr-2">区画5</span>J棟の授業（金曜以外）</h2>
        <p class="mt-1 text-xs text-slate-500">曜日、時限の順に並べています。</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-700">
          <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-2 font-medium whitespace-nowrap">曜日</th><th class="px-4 py-2 font-medium whitespace-nowrap">時限</th><th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th><th class="px-4 py-2 font-medium whitespace-nowrap">教室</th></tr></thead>
          <tbody>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">月</td><td class="px-4 py-2">1</td><td class="px-4 py-2">プログラミング入門</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">月</td><td class="px-4 py-2">3</td><td class="px-4 py-2">情報倫理</td><td class="px-4 py-2">J101</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">火</td><td class="px-4 py-2">1</td><td class="px-4 py-2">人工知能概論</td><td class="px-4 py-2">J101</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">火</td><td class="px-4 py-2">1</td><td class="px-4 py-2">データベース論</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">火</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Webプログラミング演習</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">水</td><td class="px-4 py-2">2</td><td class="px-4 py-2">統計学</td><td class="px-4 py-2">J101</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">水</td><td class="px-4 py-2">3</td><td class="px-4 py-2">データ分析演習</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">水</td><td class="px-4 py-2">4</td><td class="px-4 py-2">ネットワーク論</td><td class="px-4 py-2">J201</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">木</td><td class="px-4 py-2">3</td><td class="px-4 py-2">プログラミング演習</td><td class="px-4 py-2">J201</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="min-w-0 bg-white border border-slate-200 rounded-lg">
      <div class="px-5 pt-4 pb-3 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-800"><span class="text-slate-500 mr-2">区画6</span>担当教員が未定の授業</h2>
        <p class="mt-1 text-xs text-slate-500">科目コードの順に並べています。</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-700">
          <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-2 font-medium whitespace-nowrap">科目コード</th><th class="px-4 py-2 font-medium whitespace-nowrap">授業名</th></tr></thead>
          <tbody>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">HI130</td><td class="px-4 py-2">日本史概説</td></tr>
            <tr class="border-t border-slate-200"><td class="px-4 py-2">LI140</td><td class="px-4 py-2">文学講読</td></tr>
          </tbody>
        </table>
      </div>
    </section>
    </div>
  </main>
  <footer class="max-w-5xl mx-auto px-4 pb-8 text-xs text-slate-500">POSSE大学 学務課</footer>
</body>
</html>
