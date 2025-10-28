{{-- Editor mode for sidebar navigation --}}
<div class="custom-sidebar-editor" style="padding: 0 0.75rem;">
    <div style="margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.2);">
        <h5 style="margin: 0 0 0.25rem 0; color: white; font-size: 0.9375rem;">Edit Navigation</h5>
        <p style="margin: 0; font-size: 0.75rem; color: rgba(255,255,255,0.6);">Drag and drop to reorder items</p>
    </div>
    
    <div refs="custom-homepage-sidebar@items-list" class="sortable-list" style="margin-bottom: 1rem; max-height: 400px; overflow-y: auto;">
        @foreach($items as $index => $item)
            <div class="sidebar-editor-item" 
                 data-type="{{ $item['type'] }}" 
                 data-index="{{ $index }}"
                 style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 4px; padding: 0.5rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                
                <span class="drag-handle" style="cursor: grab; opacity: 0.6; color: white; display: flex; align-items: center;">
                    @icon('drag-handle')
                </span>
                
                @if($item['type'] === 'divider')
                    <span style="flex: 1; color: rgba(255,255,255,0.7); font-style: italic; font-size: 0.875rem;">— Divider —</span>
                
                @elseif($item['type'] === 'header')
                    <input type="text" 
                           value="{{ $item['text'] ?? '' }}" 
                           placeholder="Header text"
                           class="sidebar-input"
                           style="flex: 1; background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); border-radius: 3px; padding: 0.375rem 0.5rem; color: #333; font-size: 0.875rem;">
                
                @elseif($item['type'] === 'link')
                    <div style="flex: 1; display: flex; flex-direction: column; gap: 0.375rem;">
                        <input type="text" 
                               value="{{ $item['label'] ?? '' }}" 
                               placeholder="Link label (optional)"
                               class="sidebar-input sidebar-link-label"
                               style="background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); border-radius: 3px; padding: 0.375rem 0.5rem; color: #333; font-size: 0.875rem;">
                        <select class="sidebar-input sidebar-link-shelf" 
                                data-shelf-id="{{ $item['shelf_id'] ?? '' }}"
                                style="background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); border-radius: 3px; padding: 0.375rem 0.5rem; color: #333; font-size: 0.875rem;">
                            <option value="">Select Shelf</option>
                            {{-- Options will be populated dynamically --}}
                        </select>
                    </div>
                @endif
                
                <button type="button" 
                        class="text-button" 
                        data-action="remove"
                        style="background: rgba(220,53,69,0.2); color: #fff; border: 1px solid rgba(220,53,69,0.4); padding: 0.25rem 0.5rem; border-radius: 3px; cursor: pointer; font-size: 0.75rem; white-space: nowrap;">
                    @icon('close') Remove
                </button>
            </div>
        @endforeach
    </div>
    
    <div style="margin-bottom: 1rem; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.2);">
        <label style="display: block; margin-bottom: 0.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.7); text-transform: uppercase; font-weight: 600;">Add Item</label>
        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <button type="button" 
                    refs="custom-homepage-sidebar@add-header" 
                    class="button outline"
                    style="flex: 1; min-width: 0; background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3); padding: 0.5rem 0.75rem; border-radius: 4px; cursor: pointer; font-size: 0.8125rem; display: flex; align-items: center; justify-content: center; gap: 0.375rem;">
                @icon('label') Header
            </button>
            <button type="button" 
                    refs="custom-homepage-sidebar@add-link" 
                    class="button outline"
                    style="flex: 1; min-width: 0; background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3); padding: 0.5rem 0.75rem; border-radius: 4px; cursor: pointer; font-size: 0.8125rem; display: flex; align-items: center; justify-content: center; gap: 0.375rem;">
                @icon('bookshelf') Link
            </button>
            <button type="button" 
                    refs="custom-homepage-sidebar@add-divider" 
                    class="button outline"
                    style="flex: 1; min-width: 0; background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3); padding: 0.5rem 0.75rem; border-radius: 4px; cursor: pointer; font-size: 0.8125rem; display: flex; align-items: center; justify-content: center; gap: 0.375rem;">
                @icon('minus') Divider
            </button>
        </div>
    </div>
    
    <div style="display: flex; gap: 0.5rem; justify-content: flex-end; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.2);">
        <button type="button" 
                refs="custom-homepage-sidebar@cancel-btn" 
                class="button outline"
                style="background: transparent; color: white; border: 1px solid rgba(255,255,255,0.4); padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">
            Cancel
        </button>
        <button type="button" 
                refs="custom-homepage-sidebar@save-btn" 
                class="button"
                style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.4); padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer; font-size: 0.875rem; font-weight: 600;">
            Save
        </button>
    </div>
</div>
