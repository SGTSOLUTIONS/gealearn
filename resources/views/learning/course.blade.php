
{{-- resources/views/learning/course.blade.php --}}

@extends('layouts.app')

@section('title', ($lesson->title ?? 'Course') . ' | ' . $course->title . ' | GeoLearn')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/w3learn.css') }}">
@endpush

@section('content')

    @php
        // Reset lesson collection keys
        $sortedLessons = $flatLessons->values();

        // Find current lesson position
        $currIndex = $lesson
            ? $sortedLessons->search(fn($l) => $l->id == $lesson->id)
            : false;

        // Previous and next lessons
        $prev = $currIndex !== false && $currIndex > 0
            ? $sortedLessons->get($currIndex - 1)
            : null;

        $next = $currIndex !== false
            ? $sortedLessons->get($currIndex + 1)
            : null;

        // Calculate progress
        $percent = $totalLessons > 0
            ? round(($lessonIndex / $totalLessons) * 100)
            : 0;

        // Find the module containing the current lesson
        $currentModule = $lesson
            ? $course->modules->first(
                fn($module) => $module->lessons->contains('id', $lesson->id)
            )
            : null;

        // Get current module level
        $currentLevel = $currentModule->level ?? '-';
    @endphp

    <div class="w3">

        @include('learning.topnav', [
            'navCourses' => $navCourses,
            'activeSlug' => $course->slug
        ])

        <div class="w3-shell">

            {{-- ==================== SIDEBAR ==================== --}}
            <aside class="w3-sidebar">

                <a href="{{ route('learning.index') }}" class="all-link">
                    &larr; All courses
                </a>

                <h3 class="side-title">{{ $course->title }}</h3>

                @foreach ($course->modules as $module)

                    @php
                        $isOpen = $lesson && $module->lessons->contains('id', $lesson->id);
                    @endphp

                    <details {{ $isOpen || ($loop->first && !$lesson) ? 'open' : '' }}>

                        <summary>{{ $module->title }}</summary>

                        @foreach ($module->lessons as $l)

                            <a href="{{ route('learning.lesson', [
                                'course' => $course->slug,
                                'lesson' => $l->id,
                            ]) }}"
                                class="lesson-item {{ $lesson && $lesson->id == $l->id ? 'active' : '' }}">

                                {{ $l->title }}

                            </a>

                        @endforeach

                    </details>

                @endforeach

            </aside>


            {{-- ==================== MAIN CONTENT ==================== --}}
            <main class="w3-main">

                @if ($lesson)

                    {{-- Top Navigation --}}
                    <div class="w3-pn">

                        @if ($prev)

                            <a class="btn"
                                href="{{ route('learning.lesson', [
                                    'course' => $course->slug,
                                    'lesson' => $prev->id
                                ]) }}">

                                &#10094; Previous

                            </a>

                        @else

                            <span class="btn" style="visibility: hidden;">
                                &#10094; Previous
                            </span>

                        @endif

                        <span class="spacer"></span>

                        @if ($next)

                            <a class="btn"
                                href="{{ route('learning.lesson', [
                                    'course' => $course->slug,
                                    'lesson' => $next->id
                                ]) }}">

                                Next &#10095;

                            </a>

                        @else

                            <span class="btn" style="visibility: hidden;">
                                Next &#10095;
                            </span>

                        @endif

                    </div>


                    {{-- Lesson Heading --}}
                    <h1>{{ $lesson->title }}</h1>

                    <div class="lesson-meta">
                        Lesson {{ $lessonIndex }} of {{ $totalLessons }}
                        &middot; {{ $course->title }}
                    </div>


                    {{-- Lesson Content --}}
                    <article class="w3-article">

                        @if ($customView)

                            @include($customView)

                        @else

                            {!! $lesson->content !!}

                        @endif

                    </article>


                    {{-- Bottom Navigation --}}
                    <div class="w3-pn bottom">

                        @if ($prev)

                            <a class="btn"
                                href="{{ route('learning.lesson', [
                                    'course' => $course->slug,
                                    'lesson' => $prev->id
                                ]) }}">

                                &#10094; Previous

                            </a>

                        @else

                            <span class="btn" style="visibility: hidden;">
                                &#10094; Previous
                            </span>

                        @endif

                        <span class="spacer"></span>

                        @if ($next)

                            <a class="btn"
                                href="{{ route('learning.lesson', [
                                    'course' => $course->slug,
                                    'lesson' => $next->id
                                ]) }}">

                                Next &#10095;

                            </a>

                        @else

                            <span class="btn" style="visibility: hidden;">
                                Next &#10095;
                            </span>

                        @endif

                    </div>

                @else

                    <div style="padding:60px 20px;text-align:center;color:#5f6368">

                        <h3>No lessons yet</h3>

                        <p>This course does not have any lessons added.</p>

                    </div>

                @endif

            </main>


            {{-- ==================== RIGHT COLUMN ==================== --}}
            <aside class="w3-right">

                {{-- Your Progress --}}
                <div class="w3-card">

                    <h4>Your progress</h4>

                    <div class="w3-progress">
                        <span style="width: {{ $percent }}%"></span>
                    </div>

                    <small>
                        Lesson {{ $lessonIndex }} of {{ $totalLessons }}
                        ({{ $percent }}%)
                    </small>

                </div>


                {{-- Training --}}
                <div class="w3-card">

                    <a class="btn btn-success" href="{{ route('training') }}">
                        Training
                    </a>

                </div>


                {{-- Course Information --}}
                <div class="w3-card">

                    <h4>Course info</h4>

                    <div class="row">
                        <span>Level</span>
                        <strong>{{ $currentLevel }}</strong>
                    </div>

                    <div class="row">
                        <span>Modules</span>
                        <strong>{{ $course->modules->count() }}</strong>
                    </div>

                    <div class="row">
                        <span>Lessons</span>
                        <strong>{{ $totalLessons }}</strong>
                    </div>

                    <div class="row">
                        <span>Price</span>

                        <strong>
                            {{ $course->is_free
                                ? 'FREE'
                                : number_format($course->price, 2) . ' USD' }}
                        </strong>

                    </div>

                </div>

            </aside>

        </div>

    </div>

    <script src="{{ asset('js/w3learn.js') }}"></script>

@endsection
