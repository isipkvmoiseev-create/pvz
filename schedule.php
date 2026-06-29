<?php require_once 'header.php'; ?>
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-slate-950 border border-slate-800 rounded-3xl p-6 md:p-8 space-y-6">
        <div>
            <h1 class="text-2xl font-black text-white">Режим работы и Карта очередей</h1>
            <p class="text-slate-400 text-xs mt-1">Оптимизируйте свое время, изучив статистику пиковых нагрузок на наших консультантов и примерочные зоны.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="p-4 bg-slate-900 border border-slate-800 rounded-xl">
                <span class="text-xs text-slate-500 uppercase block mb-1">Будние дни (Пн-Пт)</span>
                <strong class="text-xl text-orange-400 font-mono">09:00 — 21:00</strong>
                <p class="text-[11px] text-slate-500 mt-2">Смена консультантов: 14:00. Самое свободное время — до обеда.</p>
            </div>
            <div class="p-4 bg-slate-900 border border-slate-800 rounded-xl">
                <span class="text-xs text-slate-500 uppercase block mb-1">Выходные дни (Сб-Вс)</span>
                <strong class="text-xl text-orange-400 font-mono">10:00 — 20:00</strong>
                <p class="text-[11px] text-slate-500 mt-2">Выдача крупногабаритных товаров работает в штатном режиме.</p>
            </div>
        </div>

        <div class="space-y-3 pt-4 border-t border-slate-900">
            <h3 class="text-xs uppercase tracking-wider font-bold text-slate-400">Прогноз очередей по времени суток</h3>
            <div class="space-y-2 text-xs">
                <div>
                    <div class="flex justify-between text-slate-400 mb-1"><span>09:00 — 12:00 (Утренний штиль)</span> <span class="text-emerald-400 font-bold">Очередей нет (Загрузка 15%)</span></div>
                    <div class="w-full bg-slate-900 h-2 rounded-full overflow-hidden"><div class="bg-emerald-500 h-full w-[15%]"></div></div>
                </div>
                <div>
                    <div class="flex justify-between text-slate-400 mb-1"><span>12:00 — 17:00 (Обеденный наплыв)</span> <span class="text-amber-400 font-bold">Умеренно (Загрузка 50%)</span></div>
                    <div class="w-full bg-slate-900 h-2 rounded-full overflow-hidden"><div class="bg-amber-500 h-full w-[50%]"></div></div>
                </div>
                <div>
                    <div class="flex justify-between text-slate-400 mb-1"><span>17:00 — 21:00 (Вечерний час пик)</span> <span class="text-rose-400 font-bold">Высокая нагрузка (Загрузка 90%)</span></div>
                    <div class="w-full bg-slate-900 h-2 rounded-full overflow-hidden"><div class="bg-rose-500 h-full w-[90%]"></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>