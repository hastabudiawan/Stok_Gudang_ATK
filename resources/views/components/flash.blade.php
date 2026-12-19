@if (session('status'))
    <div class="mb-4 rounded-xl bg-emerald-400/15 px-4 py-3 text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ session('status') }}</div>
@endif
