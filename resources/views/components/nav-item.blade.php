@props(['active' => false])

<a {{ $attributes }}
   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ $active
       ? 'text-terracotta-600 font-semibold bg-terracotta-50 dark:bg-terracotta-900/20 dark:text-terracotta-400'
       : 'text-warm-600 dark:text-warm-300 hover:text-terracotta-600 hover:bg-warm-50 dark:hover:bg-warm-700/50' }}">
    {{ $slot }}
</a>
