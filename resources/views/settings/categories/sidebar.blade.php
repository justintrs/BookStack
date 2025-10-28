@extends('settings.layout')

@section('card')
    <h1 id="sidebar" class="list-heading">Sidebar Navigation</h1>
    <form action="{{ url("/settings/sidebar") }}" method="POST">
        {{ csrf_field() }}
        <input type="hidden" name="section" value="sidebar">

        <div class="setting-list">

            <div>
                <p class="text-muted">Configure the sidebar navigation items that appear on the custom homepage. Drag and drop to reorder items.</p>
            </div>

            {{-- Sidebar Editor --}}
            <div component="custom-homepage-sidebar" 
                 option:custom-homepage-sidebar:edit-mode="true"
                 option:custom-homepage-sidebar:api-url="{{ url('/custom-homepage/sidebar') }}"
                 style="margin-top: 1rem;">
                
                <div class="mb-m">
                    <label class="setting-list-label">Navigation Items</label>
                </div>
                
                <div refs="custom-homepage-sidebar@items-list" class="sortable-list mb-m">
                    @php
                        $sidebarConfig = setting('custom-homepage-sidebar', '[]');
                        $items = json_decode($sidebarConfig, true) ?: [];
                    @endphp
                    
                    @foreach($items as $index => $item)
                        @if($item['type'] === 'header' || $item['type'] === 'link')
                        <div class="sidebar-editor-item" 
                             data-type="{{ $item['type'] }}" 
                             data-index="{{ $index }}"
                             style="background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px; padding: 0.75rem; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.75rem;">
                            
                            <span class="drag-handle" style="cursor: grab; opacity: 0.5; color: #666; display: flex; align-items: center;">
                                @icon('drag-handle')
                            </span>
                            
                            @if($item['type'] === 'header')
                                <input type="text" 
                                       value="{{ $item['text'] ?? '' }}" 
                                       placeholder="Header text"
                                       class="sidebar-input"
                                       style="flex: 1; padding: 0.5rem;">
                            
                            @elseif($item['type'] === 'link')
                                <div style="flex: 1; display: flex; flex-direction: column; gap: 0.5rem;">
                                    <input type="text" 
                                           value="{{ $item['label'] ?? '' }}" 
                                           placeholder="Link label (optional - defaults to shelf name)"
                                           class="sidebar-input sidebar-link-label"
                                           style="padding: 0.5rem;">
                                    <select class="sidebar-input sidebar-link-shelf" 
                                            data-shelf-id="{{ $item['shelf_id'] ?? '' }}"
                                            style="padding: 0.5rem; max-height: 200px; overflow-y: auto;">
                                        <option value="">No Shelf (non-clickable)</option>
                                        {{-- Options will be populated dynamically --}}
                                    </select>
                                </div>
                            @endif
                            
                            <button type="button" 
                                    class="text-button text-neg" 
                                    data-action="remove"
                                    style="padding: 0.5rem 0.75rem; white-space: nowrap;">
                                @icon('close') Remove
                            </button>
                        </div>
                        @endif
                    @endforeach
                </div>
                
                <div class="mb-m" style="padding-top: 0.75rem; border-top: 1px solid #ddd;">
                    <label class="text-small text-muted">Add Item</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.5rem;">
                        <button type="button" 
                                refs="custom-homepage-sidebar@add-header" 
                                class="button outline">
                            @icon('label') Header
                        </button>
                        <button type="button" 
                                refs="custom-homepage-sidebar@add-link" 
                                class="button outline">
                            @icon('bookshelf') Link
                        </button>
                    </div>
                </div>
            </div>

            {{-- Content Page Selection --}}
            <div class="mb-xl" style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid #ddd;">
                <label class="setting-list-label">Content Page</label>
                <p class="text-muted small">Select a page to display as the main content on the custom homepage.</p>
                
                <select id="content-page-select" 
                        name="content_page_id" 
                        class="setting-list-input"
                        style="max-width: 500px;">
                    <option value="">No Content Page</option>
                    @foreach($pages ?? [] as $page)
                        <option value="{{ $page->id }}" 
                                {{ setting('custom-homepage-content-page') == $page->id ? 'selected' : '' }}>
                            {{ $page->name }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="form-group text-right mt-l">
            <button type="button" refs="custom-homepage-sidebar@save-btn" class="button">{{ trans('settings.settings_save') }}</button>
        </div>
    </form>
@stop

@section('scripts')
    <style>
        /* Add scrollbar to shelf dropdown when it has many items */
        .sidebar-link-shelf {
            max-height: 300px;
        }
    </style>
    <script>
        window.bookstackShelves = {!! json_encode($shelves ?? []) !!};
        
        window.addEventListener('DOMContentLoaded', () => {
            window.$components.init(document.body);
            
            // Populate shelf dropdowns immediately
            setTimeout(() => {
                const selects = document.querySelectorAll('.sidebar-link-shelf');
                selects.forEach(select => {
                    const currentShelfId = select.dataset.shelfId;
                    
                    // Clear existing options except the first one
                    while (select.options.length > 1) {
                        select.remove(1);
                    }
                    
                    // Add shelf options
                    window.bookstackShelves.forEach(shelf => {
                        const option = document.createElement('option');
                        option.value = shelf.id;
                        option.textContent = shelf.name;
                        if (shelf.id == currentShelfId) {
                            option.selected = true;
                        }
                        select.appendChild(option);
                    });
                    
                    // Make select scrollable if it has many options
                    if (window.bookstackShelves.length > 8) {
                        select.setAttribute('size', '8');
                        select.style.height = 'auto';
                        select.style.overflowY = 'auto';
                    }
                });
            }, 100);
        });
    </script>
@stop
