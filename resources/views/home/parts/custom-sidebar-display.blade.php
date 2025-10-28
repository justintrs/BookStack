{{-- Display mode for sidebar navigation --}}
<div class="sidebar-nav-sections">
    @if(empty($items))
        <div class="mb-xl">
            <p class="text-muted empty-text" style="padding: 0 1rem;">
                No navigation items yet.
                @if(userCan('settings-manage'))
                    <br><small>Go to Settings to add items to the sidebar</small>
                @endif
            </p>
        </div>
    @else
        @php
            $currentSection = null;
            $sectionItems = [];
        @endphp
        
        @foreach($items as $index => $item)
            @if($item['type'] === 'header')
                {{-- Render previous section if exists --}}
                @if($currentSection !== null && count($sectionItems) > 0)
                    <div class="mb-xl">
                        <h5>{{ $currentSection }}</h5>
                        <div class="entity-list compact">
                            @foreach($sectionItems as $sectionItem)
                                @if($sectionItem['shelf'])
                                    <a href="{{ url('/shelves/' . $sectionItem['shelf']['slug']) }}" 
                                       class="bookshelf entity-list-item" 
                                       data-entity-type="bookshelf" 
                                       data-entity-id="{{ $sectionItem['shelf']['id'] }}">
                                        <span role="presentation" class="icon text-bookshelf">@icon('bookshelf')</span>
                                        <div class="content">
                                            <h4 class="entity-list-item-name break-text">{{ $sectionItem['label'] }}</h4>
                                        </div>
                                    </a>
                                @else
                                    <span class="entity-list-item" style="cursor: default; opacity: 0.7;">
                                        <span role="presentation" class="icon text-muted">@icon('link')</span>
                                        <div class="content">
                                            <h4 class="entity-list-item-name break-text">{{ $sectionItem['label'] }}</h4>
                                        </div>
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
                
                {{-- Start new section --}}
                @php
                    $currentSection = $item['text'] ?? '';
                    $sectionItems = [];
                @endphp
            
            @elseif($item['type'] === 'link')
                {{-- Add link to current section --}}
                @php
                    $shelf = $item['shelf'] ?? null;
                    $label = $item['label'] ?? ($shelf ? $shelf['name'] : 'Untitled Link');
                    $sectionItems[] = compact('shelf', 'label');
                @endphp
            @endif
        @endforeach
        
        {{-- Render final section if exists --}}
        @if($currentSection !== null && count($sectionItems) > 0)
            <div class="mb-xl">
                <h5>{{ $currentSection }}</h5>
                <div class="entity-list compact">
                    @foreach($sectionItems as $sectionItem)
                        @if($sectionItem['shelf'])
                            <a href="{{ url('/shelves/' . $sectionItem['shelf']['slug']) }}" 
                               class="bookshelf entity-list-item" 
                               data-entity-type="bookshelf" 
                               data-entity-id="{{ $sectionItem['shelf']['id'] }}">
                                <span role="presentation" class="icon text-bookshelf">@icon('bookshelf')</span>
                                <div class="content">
                                    <h4 class="entity-list-item-name break-text">{{ $sectionItem['label'] }}</h4>
                                </div>
                            </a>
                        @else
                            <span class="entity-list-item" style="cursor: default; opacity: 0.7;">
                                <span role="presentation" class="icon text-muted">@icon('link')</span>
                                <div class="content">
                                    <h4 class="entity-list-item-name break-text">{{ $sectionItem['label'] }}</h4>
                                </div>
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
