@extends('layouts.tri')

@section('container-attrs')
    component="entity-search"
    option:entity-search:entity-id="{{ $book->id }}"
    option:entity-search:entity-type="book"
@stop

@push('social-meta')
    <meta property="og:description" content="{{ Str::limit($book->description, 100, '...') }}">
    @if($book->coverInfo()->exists())
        <meta property="og:image" content="{{ $book->coverInfo()->getUrl() }}">
    @endif
@endpush

@include('entities.body-tag-classes', ['entity' => $book])

@section('body')

    <div class="mb-s print-hidden">
        @include('entities.breadcrumbs', ['crumbs' => [
            $book,
        ]])
    </div>

    <main class="content-wrap card">
        <h1 class="break-text">{{$book->name}}</h1>
        <div refs="entity-search@contentView" class="book-content">
            <div class="text-muted break-text">{!! $book->descriptionInfo()->getHtml() !!}</div>
        </div>

        @include('entities.search-results')
    </main>

@stop

@section('right')
    <div class="mb-xl">
        <h5>{{ trans('common.details') }}</h5>
        <div class="blended-links">
            @include('entities.meta', ['entity' => $book, 'watchOptions' => $watchOptions])
            @if($book->hasPermissions())
                <div class="active-restriction">
                    @if(userCan(\BookStack\Permissions\Permission::RestrictionsManage, $book))
                        <a href="{{ $book->getUrl('/permissions') }}" class="entity-meta-item">
                            @icon('lock')
                            <div>{{ trans('entities.books_permissions_active') }}</div>
                        </a>
                    @else
                        <div class="entity-meta-item">
                            @icon('lock')
                            <div>{{ trans('entities.books_permissions_active') }}</div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="actions mb-xl">
        <h5>{{ trans('common.actions') }}</h5>
        <div class="icon-list text-link">

            @if(userCan(\BookStack\Permissions\Permission::PageCreate, $book))
                <a href="{{ $book->getUrl('/create-page') }}" data-shortcut="new" class="icon-list-item">
                    <span>@icon('add')</span>
                    <span>{{ trans('entities.pages_new') }}</span>
                </a>
            @endif
            @if(userCan(\BookStack\Permissions\Permission::ChapterCreate, $book))
                <a href="{{ $book->getUrl('/create-chapter') }}" data-shortcut="new" class="icon-list-item">
                    <span>@icon('add')</span>
                    <span>{{ trans('entities.chapters_new') }}</span>
                </a>
            @endif

            <hr class="primary-background">

            @if(userCan(\BookStack\Permissions\Permission::BookUpdate, $book))
                <a href="{{ $book->getUrl('/edit') }}" data-shortcut="edit" class="icon-list-item">
                    <span>@icon('edit')</span>
                    <span>{{ trans('common.edit') }}</span>
                </a>
                <a href="{{ $book->getUrl('/sort') }}" data-shortcut="sort" class="icon-list-item">
                    <span>@icon('sort')</span>
                    <span>{{ trans('common.sort') }}</span>
                </a>
            @endif
            @if(userCan(\BookStack\Permissions\Permission::BookCreateAll))
                <a href="{{ $book->getUrl('/copy') }}" data-shortcut="copy" class="icon-list-item">
                    <span>@icon('copy')</span>
                    <span>{{ trans('common.copy') }}</span>
                </a>
            @endif
            @if(userCan(\BookStack\Permissions\Permission::RestrictionsManage, $book))
                <a href="{{ $book->getUrl('/permissions') }}" data-shortcut="permissions" class="icon-list-item">
                    <span>@icon('lock')</span>
                    <span>{{ trans('entities.permissions') }}</span>
                </a>
            @endif
            @if(userCan(\BookStack\Permissions\Permission::BookDelete, $book))
                <a href="{{ $book->getUrl('/delete') }}" data-shortcut="delete" class="icon-list-item">
                    <span>@icon('delete')</span>
                    <span>{{ trans('common.delete') }}</span>
                </a>
            @endif

            <hr class="primary-background">

            @if($watchOptions->canWatch() && !$watchOptions->isWatching())
                @include('entities.watch-action', ['entity' => $book])
            @endif
            @if(!user()->isGuest())
                @include('entities.favourite-action', ['entity' => $book])
            @endif
            @if(userCan(\BookStack\Permissions\Permission::ContentExport))
                @include('entities.export-menu', ['entity' => $book])
            @endif
        </div>
    </div>

@stop

@section('left')

    @include('entities.search-form', ['label' => trans('entities.books_search_this')])

    @if($book->tags->count() > 0)
        <div class="mb-xl">
            @include('entities.tag-list', ['entity' => $book])
        </div>
    @endif

    @if(count($bookParentShelves) > 0)
        <div class="actions mb-xl">
            <h5>{{ trans('entities.shelves') }}</h5>
            @include('entities.list', ['entities' => $bookParentShelves, 'style' => 'compact'])
        </div>
    @endif

    @if(count($bookChildren) > 0)
        <nav id="page-navigation" class="book-tree mb-xl" aria-label="Page Navigation">
            <h5>{{ trans('entities.pages_navigation') }}</h5>
            <ul class="sidebar-page-list mt-xs menu entity-list">
                @foreach($bookChildren as $childElement)
                    @if($childElement->isA('chapter'))
                        <li class="list-item-chapter chapter">
                            <a href="{{ $childElement->getUrl() }}" 
                               class="chapter entity-list-item" 
                               data-entity-type="chapter" 
                               data-entity-id="{{ $childElement->id }}">
                                <span role="presentation" class="icon text-chapter">@icon('chapter')</span>
                                <div class="content">
                                    <h4 class="entity-list-item-name break-text">{{ $childElement->name }}</h4>
                                </div>
                            </a>
                            @if(count($childElement->visible_pages) > 0)
                                <div class="entity-list-item no-hover">
                                    <span role="presentation" class="icon text-chapter"></span>
                                    <div class="content">
                                        <div component="chapter-contents" class="chapter-child-menu">
                                            <button type="button"
                                                    refs="chapter-contents@toggle"
                                                    aria-expanded="false"
                                                    class="text-muted chapter-contents-toggle">
                                                @icon('caret-right') @icon('page') <span>{{ trans_choice('entities.x_pages', $childElement->visible_pages->count()) }}</span>
                                            </button>
                                            <ul refs="chapter-contents@list"
                                                class="chapter-contents-list sub-menu inset-list"
                                                role="menu">
                                                @foreach($childElement->visible_pages as $page)
                                                    <li class="list-item-page page {{ $page->draft ? 'draft' : '' }}" role="presentation">
                                                        <a href="{{ $page->getUrl() }}" 
                                                           class="page entity-list-item" 
                                                           data-entity-type="page" 
                                                           data-entity-id="{{ $page->id }}">
                                                            <span role="presentation" class="icon text-page">@icon('page')</span>
                                                            <div class="content">
                                                                <h4 class="entity-list-item-name break-text">{{ $page->name }}</h4>
                                                            </div>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </li>
                    @else
                        <li class="list-item-page page">
                            <a href="{{ $childElement->getUrl() }}" 
                               class="page entity-list-item {{ $childElement->draft ? 'draft' : '' }}" 
                               data-entity-type="page" 
                               data-entity-id="{{ $childElement->id }}">
                                <span role="presentation" class="icon text-page">@icon('page')</span>
                                <div class="content">
                                    <h4 class="entity-list-item-name break-text">{{ $childElement->name }}</h4>
                                </div>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    @endif
@stop

