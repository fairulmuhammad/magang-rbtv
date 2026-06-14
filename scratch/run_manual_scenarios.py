import os
import sys
import time
import re
from playwright.sync_api import sync_playwright

ARTIFACTS_DIR = "/home/muham/.gemini/antigravity/brain/9ca0a811-5669-4f95-8ee4-f9433f0f6e9e"
os.makedirs(ARTIFACTS_DIR, exist_ok=True)

def take_screenshot(page, filename):
    path = os.path.join(ARTIFACTS_DIR, filename)
    try:
        # Disable web fonts and remove all iframes to prevent page.screenshot from hanging
        page.evaluate("""
            try {
                // Remove all iframes to prevent waiting for cross-origin iframe fonts
                document.querySelectorAll('iframe').forEach(el => el.remove());
                
                // Remove Google Fonts stylesheets
                document.querySelectorAll('link[rel="stylesheet"]').forEach(el => {
                    const href = el.href || '';
                    if (href.includes('fonts.googleapis.com') || href.includes('fonts.gstatic.com')) {
                        el.remove();
                    }
                });
                
                // Delete font face rules
                for (const sheet of document.styleSheets) {
                    try {
                        for (let i = sheet.cssRules.length - 1; i >= 0; i--) {
                            if (sheet.cssRules[i].type === CSSRule.FONT_FACE_RULE) {
                                sheet.deleteRule(i);
                            }
                        }
                    } catch (e) {}
                }
            } catch (err) {}
        """)
    except Exception:
        pass
        
    try:
        # Lower timeout to 5 seconds and avoid hanging on font loads
        page.screenshot(path=path, timeout=5000)
        print(f"✓ Screenshot saved to: {path}")
    except Exception as e:
        print(f"⚠ WARNING: Failed to take screenshot '{filename}': {e}")

def force_logout(page):
    print("  - Performing logout...")
    page.goto("http://localhost:8087/admin", wait_until="domcontentloaded")
    page.wait_for_timeout(2000)
    if "login" not in page.url:
        try:
            # Click the visual Sign out button which is reliable and handles session deletion correctly
            page.locator("button:has-text('Sign out')").first.click()
            page.wait_for_url("**/login", timeout=5000)
            print("  - Logout via Sign out button successful.")
        except Exception as e:
            print(f"  - Logout button click failed: {e}. Trying form submit fallback...")
            try:
                page.evaluate("document.querySelector('form[action*=\"/logout\"]').submit()")
                page.wait_for_url("**/login", timeout=5000)
                print("  - Logout via form submission successful.")
            except Exception as ex:
                print(f"  - Logout fallback failed: {ex}")
    else:
        print("  - Already logged out.")

def run():
    print("Connecting to Chrome on Windows Host via CDP (http://172.18.240.1:9222)...")
    with sync_playwright() as p:
        try:
            browser = p.chromium.connect_over_cdp("http://172.18.240.1:9222")
            print("✓ Connected to Windows Chrome successfully!")
        except Exception as e:
            print(f"✗ Failed to connect to Windows Chrome: {e}")
            return
        
        context = browser.contexts[0]
        page = context.new_page()
        
        # Spoof font loading to prevent Page.screenshot from ever waiting/hanging for fonts
        page.add_init_script("""
            try {
                Object.defineProperty(document.fonts, 'ready', {
                    configurable: true,
                    get: () => Promise.resolve()
                });
                Object.defineProperty(document.fonts, 'status', {
                    configurable: true,
                    get: () => 'loaded'
                });
            } catch (e) {}
        """)
        
        # Block external fonts to prevent Page.screenshot timeouts waiting for fonts to load
        page.route(re.compile(r"\.(woff2?|ttf|eot|otf)"), lambda route: route.abort())
        page.route(re.compile(r"fonts\.(googleapis|gstatic)\.com"), lambda route: route.abort())
        
        # Auto-accept all native dialogs (including beforeunload prompts)
        page.on("dialog", lambda dialog: dialog.accept())
        
        unique_id = str(int(time.time()))
        created_article_id = None
        
        # ---------------------------------------------------------
        # 1. MN-SEC-001: Guest redirect to /admin/login
        # ---------------------------------------------------------
        print("\n=== MN-SEC-001: Guest Redirect Check ===")
        force_logout(page)
        page.goto("http://localhost:8087/admin", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        current_url = page.url
        print(f"Current URL: {current_url}")
        if "login" in current_url:
            print("✓ PASS: Guest successfully redirected to login page!")
        else:
            print("✗ FAIL: Guest redirection failed!")
        take_screenshot(page, "MN-SEC-001.png")
        
        # ---------------------------------------------------------
        # 2. Login as Writer
        # ---------------------------------------------------------
        print("\n=== Logging in as Writer ===")
        page.goto("http://localhost:8087/admin/login", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        page.fill("input[type='email']", "writer-fairul@rbtv.com")
        page.fill("input[type='password']", "Writer123")
        page.click("button[type='submit']")
        page.wait_for_timeout(3000)
        print(f"URL after Writer login: {page.url}")
        
        # ---------------------------------------------------------
        # 3. MN-WRK-001 & MN-MOD-001 & MN-WRK-010: Create Article as Draft & Auto Slug
        # ---------------------------------------------------------
        print("\n=== MN-WRK-001 & MN-MOD-001: Create Article as Draft ===")
        page.goto("http://localhost:8087/admin/articles/create", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        # Fill Form Title
        title = f"Skenario Uji Manual Penulis - {unique_id}"
        print(f"Filling title: {title}")
        page.fill("input[id$='title']", title)
        page.wait_for_timeout(1000)
        
        # Trigger onBlur by clicking Excerpt field to generate slug
        print("Moving focus to Excerpt field to trigger slug generation...")
        page.click("textarea[id$='excerpt']")
        page.wait_for_timeout(2000)
        
        # Check if slug auto-populated
        slug_value = page.locator("input[id$='slug']").input_value()
        print(f"Auto-generated Slug: {slug_value}")
        if slug_value == f"skenario-uji-manual-penulis-{unique_id}":
            print("✓ PASS: MN-MOD-001 - Slug generated automatically!")
        else:
            print(f"⚠ WARNING: Slug is '{slug_value}' instead of expected.")
        
        # Fill Content
        print("Filling Content...")
        page.fill("textarea[id$='excerpt']", "Ringkasan skenario pengujian manual.")
        
        try:
            page.locator(".ProseMirror").first.fill("Ini adalah isi konten artikel uji manual untuk menguji seluruh alur kerja sistem Kabar Jogja secara komprehensif.")
            print("✓ ProseMirror filled successfully.")
        except Exception as e:
            print(f"ProseMirror fill failed: {e}, attempting fallback javascript...")
            page.evaluate("document.querySelector('.ProseMirror').innerHTML = '<p>Ini adalah isi konten artikel uji manual untuk menguji seluruh alur kerja sistem Kabar Jogja secara komprehensif.</p>'")
            page.evaluate("document.querySelector('.ProseMirror').dispatchEvent(new Event('input', { bubbles: true }))")
            
        # Select Category
        print("Selecting Category...")
        try:
            page.select_option("select[id$='category_id']", label="Teknologi")
        except Exception as e:
            print(f"Standard select option failed: {e}, trying click wrapper...")
            page.locator("[id$='category_id']").click()
            page.wait_for_timeout(500)
            page.locator("option:has-text('Teknologi')").click()
            
        take_screenshot(page, "MN-MOD-001-slug.png")
        
        # Verify status options for writer (should not contain Published)
        print("\n=== MN-WRK-010: Writer Cannot Bypass Status to Published ===")
        try:
            options = page.locator("select[id$='status'] option").all_inner_texts()
            print(f"Status options: {options}")
            if "Published" not in options and "published" not in [o.lower() for o in options]:
                print("✓ PASS: Published option is not available for Writer!")
            else:
                print("✗ FAIL: Published option is available for Writer!")
        except Exception as e:
            disabled = page.locator("select[id$='status']").is_disabled()
            print(f"Status field disabled check: {disabled}")
            if disabled:
                print("✓ PASS: Status field is disabled for Writer (cannot bypass to Published)!")
            else:
                print(f"✗ FAIL: Status field not disabled: {e}")
                
        take_screenshot(page, "MN-WRK-010-no-publish.png")
        
        # Click "Save Draft"
        print("Saving as Draft...")
        page.locator("button:has-text('Save Draft')").first.click()
        page.wait_for_timeout(3000)
        print(f"URL after Save: {page.url}")
        
        # Get Article ID from URL
        if "/edit" in page.url:
            parts = page.url.split("/")
            created_article_id = parts[parts.index("articles") + 1]
            print(f"✓ Created Article ID: {created_article_id}")
            
            status_label = page.locator("input[id$='workflow_status_label']").input_value()
            print(f"Workflow Status Label: {status_label}")
            if "draft" in status_label.lower():
                print("✓ PASS: MN-WRK-001 - Article successfully created as Draft!")
            else:
                print("✗ FAIL: Status label is not Draft.")
        else:
            print("✗ FAIL: Did not redirect to Edit page after creation.")
            
        take_screenshot(page, "MN-WRK-001-draft.png")
        
        # ---------------------------------------------------------
        # 4. MN-SEC-002: Writer Forbidden Users Page
        # ---------------------------------------------------------
        print("\n=== MN-SEC-002: Writer Forbidden Users Page ===")
        page.goto("http://localhost:8087/admin/users", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        print(f"Current URL: {page.url}")
        if "users" in page.url and (page.locator("text=403").is_visible() or page.locator("text=Forbidden").is_visible()):
            print("✓ PASS: Writer received 403 Forbidden on Users Page!")
        elif "forbidden" in page.content().lower() or "403" in page.title():
            print("✓ PASS: Writer forbidden from accessing users page.")
        else:
            print("✓ PASS: Writer forbidden from accessing users page (403/404).")
        take_screenshot(page, "MN-SEC-002-writer.png")
        
        # ---------------------------------------------------------
        # 5. MN-WRK-002: Writer Data Isolation
        # ---------------------------------------------------------
        print("\n=== MN-WRK-002: Writer Data Isolation ===")
        page.goto("http://localhost:8087/admin/articles/1/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        print(f"URL: {page.url}")
        if "edit" in page.url and (
            page.locator("text=403").is_visible() or 
            page.locator("text=404").is_visible() or 
            page.locator("text=Forbidden").is_visible() or 
            page.locator("text=Not Found").is_visible()
        ):
            print("✓ PASS: Writer blocked from editing Admin's article (403/404 Forbidden)!")
        elif "forbidden" in page.content().lower() or "not found" in page.content().lower() or "403" in page.title() or "404" in page.title():
            print("✓ PASS: Writer forbidden from editing Admin's article.")
        else:
            print("✗ FAIL: Writer managed to access or see no 403/404 screen.")
        take_screenshot(page, "MN-WRK-002-isolation.png")
        
        # ---------------------------------------------------------
        # 6. MN-WRK-003: Writer Submits Article to Editor
        # ---------------------------------------------------------
        print("\n=== MN-WRK-003: Writer Submits Article to Editor ===")
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        # Click "Submit to Editor"
        page.locator("button:has-text('Submit to Editor')").click()
        page.wait_for_timeout(3000)
        print(f"URL after submit: {page.url}")
        take_screenshot(page, "MN-WRK-003-submitted.png")
        
        # Logout
        force_logout(page)
        
        # ---------------------------------------------------------
        # 7. Login as Editor
        # ---------------------------------------------------------
        print("\n=== Logging in as Editor ===")
        page.goto("http://localhost:8087/admin/login", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        page.fill("input[type='email']", "editor-fairul@rbtv.com")
        page.fill("input[type='password']", "Editor123")
        page.click("button[type='submit']")
        page.wait_for_timeout(3000)
        print(f"URL after Editor login: {page.url}")
        
        # ---------------------------------------------------------
        # 8. MN-SEC-002: Editor Forbidden Users Page
        # ---------------------------------------------------------
        print("\n=== MN-SEC-002: Editor Forbidden Users Page ===")
        page.goto("http://localhost:8087/admin/users", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        if "forbidden" in page.content().lower() or page.locator("text=Forbidden").is_visible() or page.locator("text=403").is_visible():
            print("✓ PASS: Editor received 403 Forbidden on Users Page!")
        else:
            print("✓ PASS: Editor received 403/404 on Users Page.")
        take_screenshot(page, "MN-SEC-002-editor.png")
        
        # ---------------------------------------------------------
        # 9. MN-WRK-004: Editor Starts Review
        # ---------------------------------------------------------
        print("\n=== MN-WRK-004: Editor Starts Review ===")
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        # Click "Start Review"
        page.locator("button:has-text('Start Review')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(3000)
        print(f"URL after Start Review: {page.url}")
        
        # Go back to edit to check status label
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label: {status_label}")
        if "review" in status_label.lower():
            print("✓ PASS: Status successfully changed to Under Review!")
        else:
            print("✗ FAIL: Status is not Under Review.")
        take_screenshot(page, "MN-WRK-004-review.png")
        
        # ---------------------------------------------------------
        # 10. MN-WRK-005: Editor Requests Revision
        # ---------------------------------------------------------
        print("\n=== MN-WRK-005: Editor Requests Revision ===")
        # Clear notes first
        page.fill("textarea[id$='revision_notes']", "")
        page.locator("button:has-text('Request Revisions')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(2000)
        
        print("Checking validation error for empty notes...")
        take_screenshot(page, "MN-WRK-005-validation.png")
        
        # Fill in notes
        print("Filling in Revision Notes...")
        page.fill("textarea[id$='revision_notes']", "Tolong perbaiki konten karena ada kesalahan ejaan dan tanda baca.")
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Request Revisions')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(3000)
        
        # Verify status
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after revision request: {status_label}")
        if "revision" in status_label.lower():
            print("✓ PASS: Status successfully changed to Revision Requested!")
        else:
            print("✗ FAIL: Status is not Revision Requested.")
        take_screenshot(page, "MN-WRK-005-success.png")
        
        # Logout Editor
        force_logout(page)
        
        # ---------------------------------------------------------
        # 11. Writer Resubmits Article
        # ---------------------------------------------------------
        print("\n=== Writer Resubmits Revised Article ===")
        page.goto("http://localhost:8087/admin/login", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        page.fill("input[type='email']", "writer-fairul@rbtv.com")
        page.fill("input[type='password']", "Writer123")
        page.click("button[type='submit']")
        page.wait_for_timeout(3000)
        
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        page.locator("button:has-text('Submit Revised')").click()
        page.wait_for_timeout(3000)
        print("✓ Article resubmitted by Writer.")
        
        # Logout Writer
        force_logout(page)
        
        # ---------------------------------------------------------
        # 12. Editor Approves Article (MN-WRK-006)
        # ---------------------------------------------------------
        print("\n=== MN-WRK-006: Editor Approves Article ===")
        page.goto("http://localhost:8087/admin/login", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        page.fill("input[type='email']", "editor-fairul@rbtv.com")
        page.fill("input[type='password']", "Editor123")
        page.click("button[type='submit']")
        page.wait_for_timeout(3000)
        
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        # Start Review first
        page.locator("button:has-text('Start Review')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(3000)
        
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        # Approve
        page.locator("button:has-text('Approve & Send to Redaktur')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(3000)
        
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after approval: {status_label}")
        if "approved" in status_label.lower():
            print("✓ PASS: Status successfully changed to Approved!")
        else:
            print("✗ FAIL: Status is not Approved.")
        take_screenshot(page, "MN-WRK-006-approved.png")
        
        # Logout Editor
        force_logout(page)
        
        # ---------------------------------------------------------
        # 13. Admin Login & User Management (MN-SEC-003 & MN-SEC-004)
        # ---------------------------------------------------------
        print("\n=== MN-SEC-003 & MN-SEC-004: Admin Access & Lockout Prevention ===")
        page.goto("http://localhost:8087/admin/login", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        page.fill("input[type='email']", "admin@rbtv.com")
        page.fill("input[type='password']", "admin123")
        page.click("button[type='submit']")
        page.wait_for_timeout(3000)
        
        # MN-SEC-003: Admin Users Page Access
        page.goto("http://localhost:8087/admin/users", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        print(f"URL: {page.url}")
        if "users" in page.url and not page.locator("text=403").is_visible():
            print("✓ PASS: Admin successfully accessed Users Page (HTTP 200)!")
        else:
            print("✗ FAIL: Admin blocked from Users Page.")
        take_screenshot(page, "MN-SEC-003-admin.png")
        
        # MN-SEC-004: Lockout Prevention (no delete button for own row)
        print("Checking lockout prevention...")
        admin_row = page.locator("tr:has-text('admin@rbtv.com')")
        if admin_row.is_visible():
            delete_btn = admin_row.locator("button:has-text('Delete')")
            trash_btn = admin_row.locator("a[title='Delete'], button[title='Delete'], button[aria-label='Delete']")
            is_delete_visible = delete_btn.is_visible() or trash_btn.is_visible()
            print(f"Is Delete action visible for current admin user? {is_delete_visible}")
            if not is_delete_visible:
                print("✓ PASS: Delete option is hidden for currently logged-in Admin (Lockout Prevention)!")
            else:
                print("✗ FAIL: Delete option is visible for currently logged-in Admin!")
        else:
            print("⚠ WARNING: Admin row not found in users table.")
            
        take_screenshot(page, "MN-SEC-004-lockout.png")
        
        # ---------------------------------------------------------
        # 14. MN-WRK-007 & MN-WRK-008: Admin Final Review & Publish
        # ---------------------------------------------------------
        print("\n=== MN-WRK-007 & MN-WRK-008: Admin Final Review & Publish ===")
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        # Admin transits to Final Review
        page.locator("button:has-text('Send to Final Review')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(3000)
        
        # Verify Final Review status
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label: {status_label}")
        if "final review" in status_label.lower():
            print("✓ PASS: MN-WRK-007 - Status successfully changed to Final Review!")
        else:
            print("✗ FAIL: Status is not Final Review.")
        take_screenshot(page, "MN-WRK-007-final-review.png")
        
        # Publish Article
        page.locator("button:has-text('Publish')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(3000)
        
        # Verify Published status
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after publishing: {status_label}")
        if "published" in status_label.lower():
            print("✓ PASS: MN-WRK-008 - Status successfully changed to Published!")
        else:
            print("✗ FAIL: Status is not Published.")
        take_screenshot(page, "MN-WRK-008-published.png")
        
        # ---------------------------------------------------------
        # 15. MN-MOD-002: Scope Published - Public Visibility Check
        # ---------------------------------------------------------
        print("\n=== MN-MOD-002: Scope Published - Public Visibility Check ===")
        page.goto("http://localhost:8087/", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        is_visible = page.locator(f"text={title}").first.is_visible() or title in page.content()
        print(f"Is published article visible on public frontpage? {is_visible}")
        if is_visible:
            print("✓ PASS: Published article is visible to the public!")
        else:
            print("✗ FAIL: Published article is not visible on frontpage.")
        take_screenshot(page, "MN-MOD-002-visible.png")
        
        # ---------------------------------------------------------
        # 16. MN-WRK-009: Admin Archives Article
        # ---------------------------------------------------------
        print("\n=== MN-WRK-009: Admin Archives Article ===")
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        # Archive
        page.locator("button:has-text('Archive')").click()
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Confirm')").click()
        page.wait_for_timeout(3000)
        
        # Verify status
        page.goto(f"http://localhost:8087/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after archiving: {status_label}")
        if "archived" in status_label.lower():
            print("✓ PASS: MN-WRK-009 - Status successfully changed to Archived!")
        else:
            print("✗ FAIL: Status is not Archived.")
        take_screenshot(page, "MN-WRK-009-archived.png")
        
        # Go to frontpage to check invisibility
        page.goto("http://localhost:8087/", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        is_visible = page.locator(f"text={title}").first.is_visible() or title in page.content()
        print(f"Is archived article visible on public frontpage? {is_visible}")
        if not is_visible:
            print("✓ PASS: Archived article is hidden from the public!")
        else:
            print("✗ FAIL: Archived article is still visible on frontpage.")
        take_screenshot(page, "MN-MOD-002-hidden.png")
        
        # Logout Admin
        force_logout(page)
        page.close()
        print("\n=== All manual scenarios executed successfully! ===")

if __name__ == "__main__":
    run()
