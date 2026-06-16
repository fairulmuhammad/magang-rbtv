# Ad Placement Guide

## Overview
The application supports 4 ad positions with specific placement locations and recommended dimensions.

## Ad Positions

### 1. **Header Ad** (`position="header"`)

**Location:** Top of the page, below the news ticker and above the navigation

**Current Implementation:**
```blade
<!-- In resources/views/layouts/app.blade.php -->
<header class="bg-red shadow-md sticky top-0 z-50">
    <!-- Header Ads -->
    <div class="bg-gray-100 py-2">
        <div class="container mx-auto px-4">
            <x-ad-banner position="header" />
        </div>
    </div>
    
    <!-- Navigation starts here -->
</header>
```

**Recommended Dimensions:**
- Desktop: 728x90px (Leaderboard)
- Mobile: 320x50px (Mobile Banner)
- Alternative: 970x90px (Large Leaderboard)

**Display Settings:**
- Max height: 24 (96px)
- Full width container
- Centered alignment
- Background: gray-100

---

### 2. **Sidebar Ad** (`position="sidebar"`)

**Location:** Right sidebar on article pages and other pages with sidebar layout

**Current Implementation:**
```blade
<!-- In resources/views/pages/article.blade.php and similar -->
<aside class="lg:w-1/4 space-y-6">
    <!-- Sidebar Ad -->
    <div class="bg-white rounded-lg shadow-sm p-4">
        <x-ad-banner position="sidebar" />
    </div>
    <!-- Other sidebar content -->
</aside>
```

**Recommended Dimensions:**
- 300x250px (Medium Rectangle) - Most popular
- 300x600px (Half Page)
- 160x600px (Wide Skyscraper)

**Display Settings:**
- Max height: 64 (256px)
- Rounded corners
- Gray background
- "Advertisement" label included

---

### 3. **Footer Ad** (`position="footer"`)

**Location:** Bottom of the page, in the footer area

**Current Implementation:**
```blade
<!-- In resources/views/layouts/app.blade.php -->
<footer class="bg-gray-800 py-12 mt-12">
    <div class="container mx-auto px-4">
        <!-- Footer Ad at top of footer -->
        <div class="mb-8">
            <x-ad-banner position="footer" />
        </div>
        <!-- Footer content -->
    </div>
</footer>
```

**Recommended Dimensions:**
- 728x90px (Leaderboard)
- 970x90px (Large Leaderboard)
- Full width responsive

**Display Settings:**
- Max height: 32 (128px)
- Full width
- Centered alignment

---

### 4. **Inline Content Ad** (`position="inline_content"`)

**Location:** Within article content area, after the main content

**Current Implementation:**
```blade
<!-- In resources/views/pages/article.blade.php -->
<article>
    <!-- Article content -->
    <div class="prose">
        {!! $article->content !!}
    </div>

    <!-- Inline Content Ad -->
    <div class="my-8">
        <x-ad-banner position="inline_content" />
    </div>

    <!-- Tags and other content -->
</article>
```

**Also on homepage:**
```blade
<!-- In resources/views/pages/home.blade.php -->
<!-- After main content, before "Other News" section -->
<div class="max-w-7xl mx-auto px-4 my-8">
    <x-ad-banner position="inline_content" />
</div>
```

**Recommended Dimensions:**
- 600x300px (Half Page Banner)
- 728x90px (Leaderboard)
- 300x250px (Medium Rectangle)

**Display Settings:**
- Max height: 64 (256px)
- Centered
- Gradient background (gray-50 to gray-100)
- Border and rounded corners
- "Advertisement" label above

---

## Ad Component Behavior

### Active Ads
When ads are available and active:
- Shows one ad per position (randomly selected if multiple)
- Includes click tracking
- Includes view tracking (when 50% visible)
- Hover effects (opacity and scale)
- Error handling (hides if image fails to load)

### No Ads Available
When no ads are set up:
- Shows placeholder with dashed border
- Indicates "Ruang Iklan Tersedia" (Ad Space Available)
- Shows recommended dimensions
- Only visible in admin/development mode

---

## Managing Ads

### Admin Panel
1. Go to `/admin/ads`
2. Create new ad with:
   - **Title**: Ad description
   - **Image URL**: Upload image or external URL
   - **Link URL**: Click destination
   - **Position**: Select from dropdown (header, sidebar, footer, inline_content)
   - **Status**: Active or Inactive

### Ad Requirements
- **Image Format**: JPG, PNG, GIF, WebP
- **File Size**: Max 2MB recommended
- **Aspect Ratio**: Match recommended dimensions
- **Link**: Valid URL starting with http:// or https://

---

## Tracking & Analytics

### Automatic Tracking
- **Views**: Tracked when ad is 50% visible in viewport
- **Clicks**: Tracked when user clicks ad
- **CTR**: Click-through rate calculated automatically

### View Data
In admin panel, each ad shows:
- Total views
- Total clicks
- Click-through rate (CTR %)
- Last clicked timestamp

---

## Troubleshooting

### Ads Not Showing
1. **Check if ads exist**: Go to `/admin/ads` and verify ads are created
2. **Check status**: Ensure ad status is "Active"
3. **Check position**: Verify position matches the placement
4. **Check image URL**: Ensure image URL is accessible
5. **Run seeder**: `php artisan db:seed --class=AdSeeder` for sample ads

### Header Ad Not Visible
- Header ad is in sticky header, scroll to see it
- Check if ad height exceeds max-h-24 (96px)
- Verify container has proper padding

### Inline Content Ad Not Showing
- Ensure position is exactly "inline_content" (not "content" or "inline")
- Check if ad is placed in the right template section
- Verify ad has content (not empty response)

---

## Current Placement Summary

| Position | Page | Location | Container |
|----------|------|----------|-----------|
| **header** | All pages | Top of header | `layouts/app.blade.php` line ~45 |
| **sidebar** | Article pages | Right sidebar | `pages/article.blade.php` (varies) |
| **footer** | All pages | Footer top | `layouts/app.blade.php` footer section |
| **inline_content** | Home & Article | After content | `pages/home.blade.php` line ~371<br>`pages/article.blade.php` line ~169 |

---

## Best Practices

1. **Image Optimization**: Compress images before upload
2. **Responsive Design**: Use appropriate sizes for mobile
3. **Load Performance**: Lazy load ads below the fold
4. **User Experience**: Don't place too many ads in content
5. **Testing**: Test ads on different screen sizes
6. **A/B Testing**: Rotate multiple ads for same position
7. **Monitoring**: Check CTR regularly to optimize placement

---

## Sample Ad URLs (for testing)

```php
// Header Ad
'image_url' => 'https://via.placeholder.com/728x90/4F46E5/FFFFFF?text=Header+Ad'

// Sidebar Ad
'image_url' => 'https://via.placeholder.com/300x250/10B981/FFFFFF?text=Sidebar+Ad'

// Footer Ad  
'image_url' => 'https://via.placeholder.com/728x90/EF4444/FFFFFF?text=Footer+Ad'

// Content Ad
'image_url' => 'https://via.placeholder.com/600x300/F59E0B/FFFFFF?text=Content+Ad'
```

All ad positions are now properly configured and working correctly!