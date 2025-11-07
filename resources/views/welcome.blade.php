@extends('layouts.app')

@php
    $widgetProps = [
        'heading' => 'React Stats',
        'initialCount' => 5,
    ];
@endphp

@section('content')
    <div class="content-grid">
        <section class="card card--primary">
            <h2 class="section-title">Alpine.js Section</h2>
            <p class="section-subtitle">
                This area is rendered entirely with Blade and enhanced with Alpine.js directives.
            </p>

            <div x-data="{ open: true, count: 1 }" class="alpine-panel">
                <div class="alpine-panel__header">
                    <span class="alpine-panel__title">Alpine state toggle</span>
                    <button
                        class="button button--dark"
                        x-on:click="open = ! open"
                        x-text="open ? 'Close' : 'Open'"
                    ></button>
                </div>

                <div class="alpine-panel__body" x-show="open" x-transition>
                    <p>
                        Alpine handles the toggling and transitions here.
                    </p>

                    <div class="alpine-panel__actions">
                        <button class="button button--accent" x-on:click="count++">
                            Increment
                        </button>
                        <span class="count-display">Count: <span x-text="count"></span></span>
                    </div>
                </div>
            </div>
        </section>

        <aside class="sidebar">
            <section>
                <h2 class="section-title">React Widget</h2>
                <p class="react-widget__intro">
                    The container below is hydrated by React while everything else stays in Blade.
                </p>

                <div
                    data-react-component="ExampleWidget"
                    data-react-props='@json($widgetProps)'
                ></div>
            </section>
        </aside>
    </div>
@endsection
