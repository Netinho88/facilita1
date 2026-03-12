<!-- Reusable Nav Link Component (Put this in components/nav-link.blade.php) -->
@props(['active', 'icon'])

<a {{ $attributes }}
   class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-colors {{ $active ? 'bg-orange-50 text-brand dark:bg-slate-800 dark:text-white' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
    <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    {{ $slot }}
</a>
