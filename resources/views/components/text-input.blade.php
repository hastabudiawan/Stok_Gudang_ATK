@props(['disabled' => false])
<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-brand-blue focus:ring-brand-blue dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:[color-scheme:dark]']) }}>
