import {Component} from './component';
import Sortable from 'sortablejs';

/**
 * Custom Homepage Sidebar Component
 * Handles the editable sidebar navigation for custom homepage
 * Idea and implemented by HKS group
 */
export class CustomHomepageSidebar extends Component {
    
    setup() {
        this.displayView = this.$refs.display;
        this.editorView = this.$refs.editor;
        this.editBtn = this.$refs.editBtn;
        this.cancelBtn = this.$refs.cancelBtn;
        this.saveBtn = this.$refs.saveBtn;
        this.itemsList = this.$refs.itemsList;
        
        this.addHeaderBtn = this.$refs.addHeader;
        this.addLinkBtn = this.$refs.addLink;
        
        this.editMode = this.$opts.editMode === 'true';
        this.apiUrl = this.$opts.apiUrl || '/custom-homepage/sidebar';
        
        // Initialize sortable if in edit mode
        if (this.itemsList) {
            this.sortable = Sortable.create(this.itemsList, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost'
            });
        }
        
        // Bind events
        this.editBtn?.addEventListener('click', () => this.enterEditMode());
        this.cancelBtn?.addEventListener('click', () => this.exitEditMode());
        this.saveBtn?.addEventListener('click', () => this.saveChanges());
        
        this.addHeaderBtn?.addEventListener('click', () => this.addItem('header'));
        this.addLinkBtn?.addEventListener('click', () => this.addItem('link'));
        
        // Attach remove handlers to existing items
        this.attachRemoveHandlers();
        
        // Load shelves for dropdowns
        this.loadShelves();
    }
    
    attachRemoveHandlers() {
        const removeButtons = this.itemsList?.querySelectorAll('[data-action="remove"]') || [];
        removeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                btn.closest('.sidebar-editor-item').remove();
            });
        });
    }
    
    enterEditMode() {
        this.editMode = true;
        this.displayView.style.display = 'none';
        this.editorView.style.display = 'block';
    }
    
    exitEditMode() {
        this.editMode = false;
        this.displayView.style.display = 'block';
        this.editorView.style.display = 'none';
    }
    
    async loadShelves() {
        // Check if shelves are already loaded globally (from settings page)
        if (window.bookstackShelves) {
            this.shelves = window.bookstackShelves;
            this.populateShelfDropdowns();
            return;
        }
        
        // Otherwise try to load from API (for homepage usage)
        try {
            const response = await window.$http.get('/api/shelves');
            this.shelves = response.data.data || [];
            this.populateShelfDropdowns();
        } catch (error) {
            console.error('Failed to load shelves:', error);
            this.shelves = [];
        }
    }
    
    populateShelfDropdowns() {
        // Try to find selects in editor view first, then in the entire component
        const container = this.editorView || this.$el;
        const selects = container.querySelectorAll('.sidebar-link-shelf');
        
        selects.forEach(select => {
            const currentShelfId = select.dataset.shelfId;
            
            // Clear existing options except the first one
            while (select.options.length > 1) {
                select.remove(1);
            }
            
            // Add shelf options
            this.shelves.forEach(shelf => {
                const option = document.createElement('option');
                option.value = shelf.id;
                option.textContent = shelf.name;
                if (shelf.id == currentShelfId) {
                    option.selected = true;
                }
                select.appendChild(option);
            });
        });
    }
    
    addItem(type) {
        const itemsList = this.itemsList;
        const newItem = document.createElement('div');
        newItem.className = 'sidebar-editor-item';
        newItem.dataset.type = type;
        newItem.style.cssText = 'background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 4px; padding: 0.5rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;';
        
        let content = '';
        if (type === 'header') {
            content = '<input type="text" placeholder="Header text" class="sidebar-input" style="flex: 1; background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); border-radius: 3px; padding: 0.375rem 0.5rem; color: #333; font-size: 0.875rem;">';
        } else if (type === 'link') {
            content = `<div style="flex: 1; display: flex; flex-direction: column; gap: 0.375rem;">
                <input type="text" placeholder="Link label (optional)" class="sidebar-input sidebar-link-label" style="background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); border-radius: 3px; padding: 0.375rem 0.5rem; color: #333; font-size: 0.875rem;">
                <select class="sidebar-input sidebar-link-shelf" style="background: rgba(255,255,255,0.9); border: 1px solid rgba(255,255,255,0.3); border-radius: 3px; padding: 0.375rem 0.5rem; color: #333; font-size: 0.875rem;"><option value="">No Shelf (non-clickable)</option></select>
            </div>`;
        }
        
        newItem.innerHTML = `
            <span class="drag-handle" style="cursor: grab; opacity: 0.6; color: white; display: flex; align-items: center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M9 5h2v2H9V5zm0 4h2v2H9V9zm0 4h2v2H9v-2zm0 4h2v2H9v-2zm4-12h2v2h-2V5zm0 4h2v2h-2V9zm0 4h2v2h-2v-2zm0 4h2v2h-2v-2z"/></svg>
            </span>
            ${content}
            <button type="button" class="text-button" data-action="remove" style="background: rgba(220,53,69,0.2); color: #fff; border: 1px solid rgba(220,53,69,0.4); padding: 0.25rem 0.5rem; border-radius: 3px; cursor: pointer; font-size: 0.75rem; white-space: nowrap;">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="vertical-align: middle;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                Remove
            </button>
        `;
        
        itemsList.appendChild(newItem);
        
        // Add remove handler
        const removeBtn = newItem.querySelector('[data-action="remove"]');
        removeBtn.addEventListener('click', () => newItem.remove());
        
        // Populate dropdown if it's a link
        if (type === 'link') {
            const select = newItem.querySelector('.sidebar-link-shelf');
            this.shelves.forEach(shelf => {
                const option = document.createElement('option');
                option.value = shelf.id;
                option.textContent = shelf.name;
                select.appendChild(option);
            });
            
            // Make scrollable if many options
            if (this.shelves.length > 8) {
                select.setAttribute('size', '8');
                select.style.height = 'auto';
                select.style.overflowY = 'auto';
            }
        }
    }
    
    async saveChanges() {
        const items = [];
        const itemElements = this.itemsList.querySelectorAll('.sidebar-editor-item');
        
        itemElements.forEach(item => {
            const type = item.dataset.type;
            const data = { type };
            
            if (type === 'header') {
                const input = item.querySelector('input');
                data.text = input?.value || '';
            } else if (type === 'link') {
                const labelInput = item.querySelector('.sidebar-link-label');
                const shelfSelect = item.querySelector('.sidebar-link-shelf');
                
                if (shelfSelect && shelfSelect.value) {
                    data.shelf_id = parseInt(shelfSelect.value);
                }
                if (labelInput && labelInput.value) {
                    data.label = labelInput.value;
                }
            }
            
            items.push(data);
        });
        
        try {
            await window.$http.post(this.apiUrl, { items });
            
            // Also save content page selection if present
            const contentPageSelect = document.getElementById('content-page-select');
            if (contentPageSelect) {
                const contentPageId = contentPageSelect.value || '0';
                await window.$http.post('/custom-homepage/content-page', { 
                    page_id: contentPageId 
                });
            }
            
            window.$events.success('Sidebar updated successfully');
            
            // Reload page if we're on the homepage to see changes
            if (window.location.pathname === '/') {
                window.location.reload();
            }
        } catch (error) {
            console.error('Error saving sidebar:', error);
            window.$events.error('Failed to save sidebar configuration');
        }
    }
}
