# Role-Based Access Control (RBAC) System

## Overview
The application uses a simple role-based access control system with three distinct roles, each with specific permissions and capabilities.

## Available Roles

### 🔴 **ADMIN** - Full System Access
**Database Value:** `admin`

#### **Admin Panel Access:**
- ✅ **Full Filament Admin Panel Access** - `/admin`
- ✅ **All Administrative Features**

#### **User Management:**
- ✅ **Create Users** - Can create new users with any role
- ✅ **Edit Users** - Can modify any user's information
- ✅ **Delete Users** - Can remove users from the system
- ✅ **Assign Roles** - Can change user roles (admin/editor/writer)
- ✅ **View All Users** - Access to complete user list

#### **Article Management:**
- ✅ **Create Articles** - Can create new articles
- ✅ **Edit All Articles** - Can modify any article regardless of author
- ✅ **Delete Articles** - Can remove any article
- ✅ **Publish Articles** - Can change article status to published
- ✅ **Feature Articles** - Can mark articles as featured for homepage
- ✅ **Set Article Priority** - Can adjust display priority (0-100)
- ✅ **Assign Authors** - Can change article authorship to any user
- ✅ **Bulk Actions** - Can perform bulk operations on multiple articles
- ✅ **View Analytics** - Access to article view counts and statistics

#### **Content Management:**
- ✅ **Category Management** - Create, edit, delete categories
- ✅ **Tag Management** - Create, edit, delete tags
- ✅ **Ad Management** - Create, edit, delete advertisements
- ✅ **Media Management** - Upload and manage all media files

#### **System Features:**
- ✅ **Dashboard Access** - Full administrative dashboard
- ✅ **System Settings** - Access to configuration options
- ✅ **Audit Logs** - View system activity logs (if implemented)

---

### 🟡 **EDITOR** - Content Management
**Database Value:** `editor`

#### **Admin Panel Access:**
- ✅ **Limited Filament Admin Panel Access** - `/admin`
- ✅ **Content Management Features**

#### **User Management:**
- ❌ **No User Management** - Cannot create, edit, or delete users
- ❌ **No Role Assignment** - Cannot change user roles

#### **Article Management:**
- ✅ **Create Articles** - Can create new articles
- ✅ **Edit Own Articles** - Can modify articles they authored
- ✅ **Edit Others' Articles** - Can modify articles by writers (limited)
- ✅ **Publish Articles** - Can change article status to published
- ✅ **Feature Articles** - Can mark articles as featured
- ✅ **Set Article Priority** - Can adjust display priority
- ❌ **No Author Assignment** - Cannot change article authorship
- ✅ **Bulk Actions** - Limited bulk operations
- ✅ **View Analytics** - Access to article statistics

#### **Content Management:**
- ✅ **Category Management** - Create, edit categories (limited delete)
- ✅ **Tag Management** - Create, edit tags (limited delete)
- ✅ **Ad Management** - Create, edit ads (limited delete)
- ✅ **Media Management** - Upload and manage media files

#### **System Features:**
- ✅ **Content Dashboard** - Content-focused dashboard view
- ❌ **No System Settings** - Cannot access system configuration
- ❌ **No Audit Logs** - Limited access to logs

---

### 🟢 **WRITER** - Content Creation
**Database Value:** `writer`

#### **Admin Panel Access:**
- ✅ **Basic Filament Admin Panel Access** - `/admin`
- ✅ **Article Creation and Management**

#### **User Management:**
- ❌ **No User Management** - Cannot access user management

#### **Article Management:**
- ✅ **Create Articles** - Can create new articles
- ✅ **Edit Own Articles** - Can only modify articles they authored
- ❌ **No Other User Articles** - Cannot edit articles by other users
- ❌ **No Publishing Control** - Articles remain in draft until editor/admin publishes
- ❌ **No Feature Control** - Cannot mark articles as featured
- ❌ **No Priority Setting** - Cannot adjust display priority
- ❌ **No Author Assignment** - Articles automatically assigned to their account
- ❌ **No Bulk Actions** - Limited bulk operations
- ✅ **View Own Analytics** - Can see statistics for their own articles

#### **Content Management:**
- ✅ **View Categories** - Can see and select existing categories
- ✅ **Create Tags** - Can create new tags when writing articles
- ❌ **No Category Creation** - Cannot create new categories
- ❌ **No Ad Management** - Cannot manage advertisements
- ✅ **Limited Media Management** - Can upload images for their articles

#### **System Features:**
- ✅ **Writer Dashboard** - Personal dashboard with their articles
- ❌ **No System Settings** - Cannot access configuration
- ❌ **No Audit Logs** - No access to system logs

---

## Role Implementation Details

### **Database Structure:**
```sql
-- Users table role column
role ENUM('admin', 'editor', 'writer') DEFAULT 'writer'
```

### **User Model Methods:**
```php
// Check user roles
$user->isAdmin()   // Returns true if role = 'admin'
$user->isEditor()  // Returns true if role = 'editor'  
$user->isWriter()  // Returns true if role = 'writer'
```

### **Current Access Control:**
- **Admin Panel Access:** All authenticated users can access `/admin`
- **Feature Visibility:** Some form fields hidden based on role
- **Author Assignment:** Only admins can change article authors

---

## Default User Accounts

| Role | Email | Password | Description |
|------|-------|----------|-------------|
| **Admin** | `admin@example.com` | `password` | Default admin account |
| **Admin** | `admin@rbtv.com` | `admin123` | RBTV admin account |
| **Editor** | `editor@rbtv.com` | `editor123` | Editor account |

---

## Workflow Examples

### **Content Publishing Workflow:**

1. **Writer Creates Article:**
   - Writer logs into admin panel
   - Creates new article in draft status
   - Cannot publish or feature the article

2. **Editor Reviews & Publishes:**
   - Editor reviews writer's draft
   - Can edit content if needed
   - Changes status from draft to published
   - Can mark as featured for homepage

3. **Admin Oversight:**
   - Admin has full control over all content
   - Can override any decisions
   - Manages user accounts and system settings

### **User Management Workflow:**

1. **Admin Creates Accounts:**
   - Only admins can create new user accounts
   - Assigns appropriate roles based on responsibilities
   - Sets initial passwords

2. **Role-Based Access:**
   - Users automatically get appropriate permissions
   - No need for manual permission assignment
   - Clean separation of responsibilities

---

## Security Considerations

### **Current Security Level:** ⚠️ **Basic**
- Basic role checking in form visibility
- No comprehensive policy-based access control
- All authenticated users can access admin panel

### **Recommended Enhancements:**

1. **Policy-Based Access Control:**
   ```php
   // Example: ArticlePolicy
   public function update(User $user, Article $article)
   {
       return $user->isAdmin() || 
              ($user->isEditor()) ||
              ($user->isWriter() && $user->id === $article->user_id);
   }
   ```

2. **Middleware Protection:**
   ```php
   // Role-based route protection
   Route::middleware(['auth', 'role:admin'])->group(function () {
       // Admin-only routes
   });
   ```

3. **Resource-Level Permissions:**
   ```php
   // In Filament Resource
   public static function canViewAny(): bool
   {
       return auth()->user()->isAdmin() || auth()->user()->isEditor();
   }
   ```

---

## Future Enhancements

### **Planned Role Features:**

1. **Granular Permissions:**
   - Custom permission system
   - Per-feature access control
   - Department-based restrictions

2. **Additional Roles:**
   - **Moderator** - Comment and user management
   - **Analyst** - Read-only analytics access
   - **Contributor** - Limited content creation

3. **Enhanced Security:**
   - Laravel Policies implementation
   - API token management
   - Activity logging

4. **User Experience:**
   - Role-specific dashboards
   - Customized navigation menus
   - Contextual help based on role

---

## Testing Role Permissions

### **Quick Test Commands:**
```bash
# Check current user roles
php artisan tinker --execute="User::all()->pluck('name', 'role')"

# Create test users
php artisan db:seed --class=UserSeeder

# Verify admin panel access
# Visit: http://localhost:8000/admin
```

### **Admin Panel URLs:**
- **Login:** `/admin/login`
- **Dashboard:** `/admin`
- **Articles:** `/admin/articles`
- **Users:** `/admin/users` (Admin only)
- **Categories:** `/admin/categories`
- **Tags:** `/admin/tags`
- **Ads:** `/admin/ads`

This role-based system provides a solid foundation for content management while maintaining clear separation of responsibilities between administrators, editors, and writers.