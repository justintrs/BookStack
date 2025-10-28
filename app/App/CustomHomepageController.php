<?php

namespace BookStack\App;

use BookStack\Http\Controller;
use BookStack\Settings\SettingService;
use Illuminate\Http\Request;

class CustomHomepageController extends Controller
{
    public function __construct(
        protected SettingService $settings
    ) {
    }

    /**
     * Save custom homepage sidebar configuration
     */
    public function saveSidebar(Request $request)
    {
        $this->checkPermission('settings-manage');
        
        $items = $request->input('items', []);
        
        // Validate items
        $validated = [];
        foreach ($items as $item) {
            if (!isset($item['type'])) {
                continue;
            }
            
            $validatedItem = ['type' => $item['type']];
            
            if ($item['type'] === 'header' && isset($item['text'])) {
                $validatedItem['text'] = $item['text'];
            } elseif ($item['type'] === 'link') {
                // shelf_id is optional - can be empty for non-navigable links
                if (isset($item['shelf_id']) && $item['shelf_id']) {
                    $validatedItem['shelf_id'] = (int)$item['shelf_id'];
                }
                if (isset($item['label']) && $item['label']) {
                    $validatedItem['label'] = $item['label'];
                }
            }
            
            $validated[] = $validatedItem;
        }
        
        // Save to settings
        $this->settings->put('custom-homepage-sidebar', json_encode($validated));
        
        return response()->json([
            'message' => 'Sidebar configuration saved successfully',
            'items' => $validated
        ]);
    }
    
    /**
     * Save custom homepage content page
     */
    public function saveContentPage(Request $request)
    {
        $this->checkPermission('settings-manage');
        
        $pageId = $request->input('page_id', 0);
        $this->settings->put('custom-homepage-content-page', (string)$pageId);
        
        return response()->json([
            'message' => 'Content page updated successfully'
        ]);
    }
}
