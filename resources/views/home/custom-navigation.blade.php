@extends('layouts.tri')

@section('body')
    @if(isset($contentPage))
        <main class="content-wrap card">
            <div class="page-content clearfix">
                {!! $contentPage->html !!}
            </div>
        </main>
    @else
        <div class="text-muted">
            <p>No content page selected.</p>
            @if(userCan('settings-manage'))
                <p>
                    <a href="{{ url('/settings/sidebar') }}" class="text-button">
                        Go to Settings to configure homepage content
                    </a>
                </p>
            @endif
        </div>
    @endif
@stop

@section('left')
    @include('home.parts.custom-sidebar-display', ['items' => $sidebarItems ?? []])
@stop
