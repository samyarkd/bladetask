@extends('layouts.app')

@php
    $widgetProps = [
        'heading' => 'React Stats',
        'initialCount' => 5,
    ];
@endphp

@section('content')
    <div class="grid gap-8 lg:grid-cols-[2fr,1fr]">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-800">Alpine.js Section</h2>
            <p class="mt-2 text-sm text-slate-600">
                This area is rendered entirely with Blade and enhanced with Alpine.js directives.
            </p>

            <div
                x-data="{ open: true, count: 1 }"
                class="mt-6 space-y-4 rounded-lg border border-slate-200 bg-slate-50 p-4"
            >
                <div class="flex items-center justify-between">
                    <span class="font-medium text-slate-700">Alpine state toggle</span>
                    <button
                        class="rounded bg-slate-800 px-3 py-1 text-sm font-medium text-white hover:bg-slate-700"
                        x-on:click="open = ! open"
                        x-text="open ? 'Close' : 'Open'"
                    ></button>
                </div>

                <div x-show="open" x-transition>
                    <p class="text-sm text-slate-600">
                        Alpine handles the toggling and transitions here.
                    </p>

                    <div class="mt-3 flex items-center gap-3">
                        <button
                            class="rounded bg-blue-600 px-3 py-1 text-sm font-medium text-white hover:bg-blue-500"
                            x-on:click="count++"
                        >
                            Increment
                        </button>
                        <span class="text-sm text-slate-700">Count: <span x-text="count"></span></span>
                    </div>
                </div>
            </div>
        </section>

        <aside class="space-y-6">
            <section>
                <h2 class="text-xl font-semibold text-slate-800">React Widget</h2>
                <p class="mt-2 text-sm text-slate-600">
                    The container below is hydrated by React while everything else stays in Blade.
                </p>

                <div
                    class="mt-4"
                    data-react-component="ExampleWidget"
                    data-react-props='@json($widgetProps)'
                ></div>
            </section>
        </aside>
    </div>
@endsection
