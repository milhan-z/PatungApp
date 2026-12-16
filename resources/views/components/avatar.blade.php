@props(['user', 'size' => 'md'])

<span {{ $attributes->merge(['class' => ($size === 'sm' ? 'h-7 w-7 text-[11px]' : 'h-9 w-9 text-meta').' inline-flex shrink-0 items-center justify-center rounded-full bg-primary-soft font-semibold text-primary']) }} aria-hidden="true">{{ $user->initials() }}</span>
