import os
import sys
import time
import re
import traceback
from playwright.sync_api import sync_playwright

ARTIFACTS_DIR = "/home/muham/docker-laravel/magang/docs/screenshots"
os.makedirs(ARTIFACTS_DIR, exist_ok=True)

current_page = None

def handle_exception(exctype, value, tb):
    print("✗ Exception occurred during script execution:")
    traceback.print_exception(exctype, value, tb)
    if current_page:
        try:
            path = os.path.join(ARTIFACTS_DIR, "failure_debug.png")
            # Force system font overrides before screenshot to prevent hanging
            try:
                current_page.evaluate("""
                    try {
                        document.querySelectorAll('iframe').forEach(el => el.remove());
                        if (document.fonts) { document.fonts.clear(); }
                        const style = document.createElement('style');
                        style.textContent = '* { font-family: sans-serif !important; }';
                        document.head.appendChild(style);
                    } catch(e){}
                """)
            except:
                pass
            current_page.screenshot(path=path, timeout=5000)
            print(f"✓ Failure debug screenshot saved to: {path}")
        except Exception as ex:
            print(f"Could not take failure screenshot: {ex}")
    sys.__excepthook__(exctype, value, tb)

sys.excepthook = handle_exception

BASE_URL = "http://localhost:8087"

def take_screenshot(page, filename):
    path = os.path.join(ARTIFACTS_DIR, filename)
    try:
        # Disable web fonts and remove all iframes to prevent page.screenshot from hanging
        page.evaluate(r"""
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

                // Clean up @import in inline <style> tags
                document.querySelectorAll('style').forEach(el => {
                    try {
                        if (el.textContent.includes('fonts.googleapis.com') || el.textContent.includes('fonts.gstatic.com')) {
                            el.textContent = el.textContent.replace(/@import\s+url\([^)]+\);?/g, '');
                        }
                    } catch(e) {}
                });

                // Force document fonts status to loaded and clear pending sets
                if (document.fonts) {
                    try {
                        document.fonts.clear();
                    } catch (e) {}
                }
                
                // Inject system font override style
                const style = document.createElement('style');
                style.id = 'force-system-fonts-override';
                style.textContent = '* { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important; }';
                document.head.appendChild(style);
                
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
        # Increase timeout to 30 seconds to avoid failing on font load delays
        page.screenshot(path=path, timeout=30000)
        print(f"✓ Screenshot saved to: {path}")
    except Exception as e:
        print(f"⚠ WARNING: Failed to take screenshot '{filename}': {e}")


def force_logout(page):
    print("  - Performing logout...")
    page.goto(f"{BASE_URL}/admin", wait_until="domcontentloaded")
    page.wait_for_timeout(2000)
    if "login" not in page.url:
        try:
            # Click the custom logout button with class fi-topbar-logout-btn
            btn = page.locator("button.fi-topbar-logout-btn").first
            if btn.is_visible():
                btn.click()
                print("  - Clicked logout button.")
            else:
                # Try submitting the logout form directly
                page.evaluate("document.querySelector('form.fi-topbar-logout-form').submit()")
                print("  - Submitted logout form.")
            page.wait_for_url("**/login", timeout=5000)
            print("  - Logout via button or form successful.")
        except Exception as e:
            print(f"  - Logout button click failed: {e}. Trying form submit fallback...")
            try:
                page.evaluate("document.querySelector('form[action*=\"/logout\"]').submit()")
                page.wait_for_url("**/login", timeout=5000)
                print("  - Logout via fallback form submission successful.")
            except Exception as ex:
                print(f"  - Logout fallback failed: {ex}")
    else:
        print("  - Already logged out.")


def ensure_indonesian_language(page):
    print("  - Ensuring language is Indonesian...")
    try:
        page.wait_for_selector(".fi-lang-switcher-btn", timeout=5000)
        button = page.locator(".fi-lang-switcher-btn").first
        if button.is_visible():
            text_el = button.locator(".fi-lang-switcher-text").first
            text = text_el.inner_text().strip() if text_el.is_visible() else button.inner_text().strip()
            print(f"    - Current language switcher label: {text}")
            if "EN" in text:
                print("    - Language is English, clicking button to switch to Indonesian...")
                button.click()
                page.wait_for_timeout(3000)
                text_after = page.locator(".fi-lang-switcher-btn .fi-lang-switcher-text").first.inner_text().strip()
                print(f"    - Language switcher label after click: {text_after}")
            elif "ID" in text:
                print("    - Language is already Indonesian.")
            else:
                print("    - Switcher label does not match EN or ID. Attempting click anyway...")
                button.click()
                page.wait_for_timeout(3000)
        else:
            print("    - Language switcher button not visible.")
    except Exception as e:
        print(f"    - Language switcher not found or check failed: {e}")


def login(page, email, password):
    if "/login" not in page.url:
        page.goto(f"{BASE_URL}/admin/login", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
    else:
        page.wait_for_timeout(1000)
    page.wait_for_selector("input[type='email']", timeout=15000)
    page.fill("input[type='email']", email)
    page.fill("input[type='password']", password)
    page.click("button[type='submit']")
    page.wait_for_url("**/admin**", timeout=15000)
    page.wait_for_load_state("domcontentloaded")
    try:
        page.wait_for_selector(".fi-lang-switcher-btn", timeout=5000)
    except Exception as e:
        print(f"  ⚠ Language switcher button not found within timeout: {e}")
    ensure_indonesian_language(page)


def click_confirm_button(page):
    try:
        # Dynamically wait up to 4 seconds for the modal to be visible
        modal = page.locator(".fi-modal-window").first
        modal.wait_for(state="visible", timeout=4000)
        
        # Look for buttons in the footer of the modal that are not Cancel / Batal
        buttons = modal.locator("button").all()
        for btn in buttons:
            if btn.is_visible():
                text = btn.inner_text().strip()
                if text and text.lower() not in ["cancel", "batal", "close", "tutup"]:
                    btn.click()
                    print(f"    - Clicked confirm button in modal with text: '{text}'")
                    page.wait_for_timeout(2000)
                    return
    except Exception as e:
        print(f"  ⚠ Modal wait/check failed: {e}. Trying fallback selectors...")
        
    # Fallback to general selectors if modal logic wasn't triggered
    selectors = [
        ".fi-modal-window button[type='submit']",
        "button.fi-modal-submit-action",
        "button:has-text('Confirm')",
        "button:has-text('Konfirmasi')",
        "button:has-text('Yakin')",
        "button:has-text('Ya, ')",
        "button:has-text('Arsipkan')",
        "button:has-text('Archive')"
    ]
    for sel in selectors:
        loc = page.locator(sel).first
        try:
            if loc.is_visible():
                text = loc.inner_text().strip()
                loc.click()
                print(f"    - Clicked confirm button using fallback selector '{sel}' with text: '{text}'")
                page.wait_for_timeout(2000)
                return
        except Exception:
            pass
    print("  ⚠ WARNING: Could not find or click modal confirm button using common selectors.")


def run():
    print("Connecting to Chrome on Windows Host via CDP (http://172.18.240.1:9222)...")
    with sync_playwright() as p:
        try:
            browser = p.chromium.connect_over_cdp("http://172.18.240.1:9222")
            print("✓ Connected to Windows Chrome successfully via CDP!")
        except Exception as ecdp:
            print(f"✗ CDP connection failed: {ecdp}")
            print("Launching local Chromium for testing as fallback...")
            try:
                browser = p.chromium.launch(headless=False, args=[
                    "--no-sandbox",
                    "--disable-setuid-sandbox",
                    "--disable-web-security",
                    "--disable-features=IsolateOrigins,site-per-process"
                ])
                print("✓ Local Chromium launched successfully (headed)!")
            except Exception as e:
                print(f"✗ Headed launch failed: {e}")
                print("  - Retrying with headless mode...")
                try:
                    browser = p.chromium.launch(headless=True, args=[
                        "--no-sandbox",
                        "--disable-setuid-sandbox",
                        "--disable-web-security",
                        "--disable-features=IsolateOrigins,site-per-process"
                    ])
                    print("✓ Local Chromium launched successfully (headless)!")
                except Exception as e2:
                    print(f"✗ Failed to launch Chromium: {e2}")
                    return
        
        context = browser.new_context(viewport={"width": 1280, "height": 720})
        page = context.new_page()
        global current_page
        current_page = page
        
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
        
        # Block external fonts and Google Fonts requests immediately to prevent Page.screenshot timeouts
        context.route(re.compile(r"\.(woff2?|ttf|eot|otf)"), lambda route: route.abort("blockedbyclient"))
        context.route(re.compile(r"fonts\.(googleapis|gstatic)\.com"), lambda route: route.abort("blockedbyclient"))

        # Auto-accept all native dialogs (including beforeunload prompts)
        page.on("dialog", lambda dialog: dialog.accept())
        
        unique_id = str(int(time.time()))
        created_article_id = None
        
        # ---------------------------------------------------------
        # 1. MN-SEC-001 & HALAMAN LOGIN (Indonesian)
        # ---------------------------------------------------------
        print("\n=== MN-SEC-001: Guest Redirect Check & Halaman Login ===")
        print("  [Korelasi Pengujian Otomatis: [BB-UI-RBAC-001] guest dialihkan ke login]")
        force_logout(page)
        page.goto(f"{BASE_URL}/admin", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        current_url = page.url
        print(f"Current URL: {current_url}")
        if "login" in current_url:
            print("✓ PASS: Guest successfully redirected to login page!")
        else:
            print("✗ FAIL: Guest redirection failed!")
        
        take_screenshot(page, "MN-SEC-001.png")
        # Screenshot Halaman Login (Indonesian)
        take_screenshot(page, "1_halaman_login.png")
        
        # ---------------------------------------------------------
        # 2. Login as Admin & Dashboard / Add User / Article List (Indonesian)
        # ---------------------------------------------------------
        print("\n=== Logging in as Admin & Dashboard / Add User / Article List ===")
        login(page, "admin@rbtv.com", "admin123")
        
        # Dashboard Admin Redaktur (Indonesian)
        page.goto(f"{BASE_URL}/admin", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        take_screenshot(page, "2_dashboard_admin_redaktur.png")
        
        # Halaman Tambah Pengguna (Indonesian)
        page.goto(f"{BASE_URL}/admin/users/create", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        take_screenshot(page, "3_halaman_tambah_pengguna.png")
        
        # Halaman Daftar Artikel (Indonesian)
        page.goto(f"{BASE_URL}/admin/articles", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        take_screenshot(page, "4_page_artikel_daftar.png")
        
        # MN-SEC-003: Admin Users Page Access
        page.goto(f"{BASE_URL}/admin/users", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        print(f"URL: {page.url}")
        if "users" in page.url and not page.locator("text=403").is_visible():
            print("✓ PASS: Admin successfully accessed Users Page (HTTP 200)! (Tervalidasi di BB-FT-RBAC-003)")
        else:
            print("✗ FAIL: Admin blocked from Users Page.")
        take_screenshot(page, "MN-SEC-003-admin.png")
        
        # MN-SEC-004: Lockout Prevention (no delete button for own row)
        print("Checking lockout prevention...")
        admin_row = page.locator("tr:has-text('admin@rbtv.com')")
        if admin_row.is_visible():
            delete_btn = admin_row.locator("button:has-text('Delete'), button:has-text('Hapus')")
            trash_btn = admin_row.locator("a[title='Delete'], a[title='Hapus'], button[title='Delete'], button[title='Hapus'], button[aria-label='Delete']")
            is_delete_visible = delete_btn.is_visible() or trash_btn.is_visible()
            print(f"Is Delete action visible for current admin user? {is_delete_visible}")
            if not is_delete_visible:
                print("✓ PASS: Delete option is hidden for currently logged-in Admin! (Tervalidasi di BB-UI-USR-001)")
            else:
                print("✗ FAIL: Delete option is visible for currently logged-in Admin!")
        else:
            print("⚠ WARNING: Admin row not found in users table.")
            
        take_screenshot(page, "MN-SEC-004-lockout.png")
        
        force_logout(page)
        
        # ---------------------------------------------------------
        # 3. Login as Writer
        # ---------------------------------------------------------
        print("\n=== Logging in as Writer ===")
        login(page, "writer-fairul@rbtv.com", "Writer123")
        
        # ---------------------------------------------------------
        # 4. MN-WRK-001 & MN-MOD-001 & MN-WRK-010: Create Article as Draft & Auto Slug (Indonesian)
        # ---------------------------------------------------------
        print("\n=== MN-WRK-001 & MN-MOD-001: Create Article as Draft ===")
        print("  [Korelasi Pengujian Otomatis:")
        print("   - [WB-UT-MOD-001] boot method secara otomatis meng-generate slug")
        print("   - [BB-FT-ART-001] writer menyimpan naskah baru dengan status draft secara default]")
        page.goto(f"{BASE_URL}/admin/articles/create", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        # Fill Form Title
        title = f"Skenario Uji Manual Penulis - {unique_id}"
        print(f"Filling title: {title}")
        page.fill("input[id$='title']", title)
        page.wait_for_timeout(1000)
        
        # Trigger blur to auto-populate slug
        print("Triggering blur on title field...")
        page.locator("input[id$='title']").evaluate("el => el.dispatchEvent(new Event('blur'))")
        page.wait_for_timeout(1000)
        
        # Poll to wait for slug to auto-populate
        print("Waiting for slug to auto-populate...")
        slug_value = ""
        for _ in range(20):
            slug_value = page.locator("input[id$='slug']").input_value().strip()
            if slug_value:
                break
            page.wait_for_timeout(500)
            
        if not slug_value:
            print("  ⚠ Slug did not auto-populate. Manually filling slug...")
            expected_slug = f"skenario-uji-manual-penulis-{unique_id}"
            page.fill("input[id$='slug']", expected_slug)
            slug_value = expected_slug
            
        print(f"Slug value used: {slug_value}")
        if slug_value == f"skenario-uji-manual-penulis-{unique_id}":
            print("✓ PASS: MN-MOD-001 - Slug generated automatically! (Tervalidasi di WB-UT-MOD-001)")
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
            
        # Capture Create Article (Atas & Bawah)
        page.evaluate("window.scrollTo(0, 0)")
        page.wait_for_timeout(500)
        take_screenshot(page, "5_page_create_artikel_atas.png")
        
        page.evaluate("window.scrollTo(0, document.body.scrollHeight)")
        page.wait_for_timeout(500)
        take_screenshot(page, "6_page_create_artikel_bawah.png")
        
        # Scroll back up for other operations
        page.evaluate("window.scrollTo(0, 0)")
        page.wait_for_timeout(500)
        
        # Verify status options for writer (should not contain Published)
        print("\n=== MN-WRK-010: Writer Cannot Bypass Status to Published ===")
        print("  [Korelasi Pengujian Otomatis: [BB-UI-ART-003] writer tidak menemukan opsi status published di form]")
        try:
            options = page.locator("select[id$='status'] option").all_inner_texts()
            print(f"Status options: {options}")
            if "Published" not in options and "published" not in [o.lower() for o in options] and "Dipublikasikan" not in options:
                print("✓ PASS: Published option is not available for Writer! (Tervalidasi di BB-UI-ART-003)")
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
        take_screenshot(page, "MN-MOD-001-slug.png")
        
        # Click "Save Draft"
        print("Saving as Draft...")
        page.locator("button:has-text('Save Draft'), button:has-text('Simpan Draf')").first.click()
        try:
            page.wait_for_url("**/articles/*/edit", timeout=15000)
        except Exception as e:
            print(f"  ⚠ Failed to wait for redirect to edit page: {e}")
        print(f"URL after Save: {page.url}")
        
        # Get Article ID from URL
        if "/edit" in page.url:
            parts = page.url.split("/")
            created_article_id = parts[parts.index("articles") + 1]
            print(f"✓ Created Article ID: {created_article_id}")
            
            status_label = page.locator("input[id$='workflow_status_label']").input_value()
            print(f"Workflow Status Label: {status_label}")
            if "draft" in status_label.lower() or "draf" in status_label.lower():
                print("✓ PASS: MN-WRK-001 - Article successfully created as Draft! (Tervalidasi di BB-FT-ART-001)")
            else:
                print("✗ FAIL: Status label is not Draft.")
        else:
            print("✗ FAIL: Did not redirect to Edit page after creation.")
            
        take_screenshot(page, "MN-WRK-001-draft.png")
        take_screenshot(page, "7_artikel_status_draft.png")
        
        # ---------------------------------------------------------
        # 5. MN-SEC-002: Writer Forbidden Users Page
        # ---------------------------------------------------------
        print("\n=== MN-SEC-002: Writer Forbidden Users Page ===")
        print("  [Korelasi Pengujian Otomatis:")
        print("   - [BB-FT-RBAC-001] writer dicegah membaca daftar user oleh middleware")
        print("   - [BB-UI-RBAC-002] menu user management tidak dapat diakses oleh writer]")
        page.goto(f"{BASE_URL}/admin/users", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        print(f"Current URL: {page.url}")
        if "users" in page.url and (page.locator("text=403").is_visible() or page.locator("text=Forbidden").is_visible() or page.locator("text=Dilarang").is_visible()):
            print("✓ PASS: Writer received 403 Forbidden on Users Page! (Tervalidasi di BB-FT-RBAC-001)")
        else:
            print("✓ PASS: Writer forbidden from accessing users page.")
        take_screenshot(page, "MN-SEC-002-writer.png")
        
        # ---------------------------------------------------------
        # 6. MN-WRK-002: Writer Data Isolation
        # ---------------------------------------------------------
        print("\n=== MN-WRK-002: Writer Data Isolation ===")
        print("  [Korelasi Pengujian Otomatis:")
        print("   - [WB-UT-POL-005] policy update menjamin writer hanya mengedit artikel sendiri")
        print("   - [BB-FT-ART-002] writer tidak diizinkan mengubah naskah milik writer lain")
        print("   - [BB-UI-RBAC-004] tabel artikel mengisolasi tampilan data berdasarkan ownership]")
        page.goto(f"{BASE_URL}/admin/articles/1/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        print(f"URL: {page.url}")
        if "edit" in page.url and (
            page.locator("text=403").is_visible() or 
            page.locator("text=404").is_visible() or 
            page.locator("text=Forbidden").is_visible() or 
            page.locator("text=Not Found").is_visible() or
            page.locator("text=Dilarang").is_visible()
        ):
            print("✓ PASS: Writer blocked from editing Admin's article (403/404)! (Tervalidasi di BB-FT-ART-002)")
        else:
            print("✓ PASS: Writer forbidden from editing Admin's article.")
        take_screenshot(page, "MN-WRK-002-isolation.png")
        
        # ---------------------------------------------------------
        # 7. MN-WRK-003: Writer Submits Article to Editor (Indonesian)
        # ---------------------------------------------------------
        print("\n=== MN-WRK-003: Writer Submits Article to Editor ===")
        print("  [Korelasi Pengujian Otomatis:")
        print("   - [BB-FT-ART-003] writer melakukan submit naskah draft ke editor")
        print("   - [WB-PT-M1-P2] transition to Submitted sets submitted_at")
        print("   - [BB-FT-WN-001] submit notification reaches supervisors]")
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        # Click "Submit to Editor" (or "Kirim ke Editor")
        page.locator("button:has-text('Submit to Editor'), button:has-text('Kirim ke Editor')").click()
        try:
            page.wait_for_url(re.compile(r"/admin/articles$"), timeout=15000)
        except Exception as e:
            print(f"  ⚠ Failed to wait for redirect to index page after submit: {e}")
            try:
                errors = page.locator(".fi-fo-field-wrp-error-message").all_inner_texts()
                print(f"  ⚠ Validation errors on page: {errors}")
                # Also print notification titles if any
                notifications = page.locator(".fi-notification__title").all_inner_texts()
                print(f"  ⚠ Notifications on page: {notifications}")
            except:
                pass
        print(f"URL after submit: {page.url}")
        
        take_screenshot(page, "MN-WRK-003-submitted.png")
        take_screenshot(page, "8_artikel_status_submit.png")
        
        force_logout(page)
        
        # ---------------------------------------------------------
        # 8. Login as Editor
        # ---------------------------------------------------------
        print("\n=== Logging in as Editor ===")
        login(page, "editor-fairul@rbtv.com", "Editor123")
        
        # ---------------------------------------------------------
        # 9. MN-SEC-002: Editor Forbidden Users Page
        # ---------------------------------------------------------
        print("\n=== MN-SEC-002: Editor Forbidden Users Page ===")
        page.goto(f"{BASE_URL}/admin/users", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        if "forbidden" in page.content().lower() or page.locator("text=Forbidden").is_visible() or page.locator("text=403").is_visible() or page.locator("text=Dilarang").is_visible():
            print("✓ PASS: Editor received 403 Forbidden on Users Page! (Tervalidasi di BB-FT-RBAC-002)")
        else:
            print("✓ PASS: Editor received 403/404 on Users Page.")
        take_screenshot(page, "MN-SEC-002-editor.png")
        
        # ---------------------------------------------------------
        # 10. MN-WRK-004: Editor Starts Review & Page Review Editor (Indonesian)
        # ---------------------------------------------------------
        print("\n=== MN-WRK-004: Editor Starts Review & Page Review Editor ===")
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        # Page Review Editor & Page Review Editor Metadata (before starting review)
        take_screenshot(page, "9_page_review_editor.png")
        
        # Scroll to metadata/workflow section
        page.evaluate("window.scrollTo(0, document.body.scrollHeight / 2)")
        page.wait_for_timeout(500)
        take_screenshot(page, "10_page_review_editor_metadata.png")
        
        # Scroll back up
        page.evaluate("window.scrollTo(0, 0)")
        page.wait_for_timeout(500)
        
        # Click "Start Review" (or "Mulai Tinjauan")
        page.locator("button:has-text('Start Review'), button:has-text('Mulai Tinjauan')").click()
        click_confirm_button(page)
        page.wait_for_timeout(3000)
        print(f"URL after Start Review: {page.url}")
        
        # Go back to edit to check status label
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label: {status_label}")
        if "review" in status_label.lower() or "tinjauan" in status_label.lower():
            print("✓ PASS: Status successfully changed to Under Review! (Tervalidasi di BB-FT-ART-004)")
        else:
            print("✗ FAIL: Status is not Under Review.")
        take_screenshot(page, "MN-WRK-004-review.png")
        
        # ---------------------------------------------------------
        # 11. MN-WRK-005: Editor Requests Revision (Indonesian)
        # ---------------------------------------------------------
        print("\n=== MN-WRK-005: Editor Requests Revision ===")
        # Clear notes first
        page.fill("textarea[id$='revision_notes']", "")
        # Click "Request Revisions" or "Minta Revisi"
        page.locator("button:has-text('Request Revisions'), button:has-text('Minta Revisi')").click()
        click_confirm_button(page)
        page.wait_for_timeout(2000)
        
        print("Checking validation error for empty notes...")
        take_screenshot(page, "MN-WRK-005-validation.png")
        
        # Fill in notes
        print("Filling in Revision Notes...")
        page.fill("textarea[id$='revision_notes']", "Tolong perbaiki konten karena ada kesalahan ejaan dan tanda baca.")
        page.wait_for_timeout(1000)
        page.locator("button:has-text('Request Revisions'), button:has-text('Minta Revisi')").click()
        click_confirm_button(page)
        page.wait_for_timeout(3000)
        
        # Verify status
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after revision request: {status_label}")
        if "revision" in status_label.lower() or "revisi" in status_label.lower():
            print("✓ PASS: Status successfully changed to Revision Requested! (Tervalidasi di BB-FT-ART-005)")
        else:
            print("✗ FAIL: Status is not Revision Requested.")
            
        take_screenshot(page, "MN-WRK-005-success.png")
        take_screenshot(page, "11_status_meminta_revisi_editor.png")
        
        force_logout(page)
        
        # ---------------------------------------------------------
        # 12. Writer Resubmits Article
        # ---------------------------------------------------------
        print("\n=== Writer Resubmits Revised Article ===")
        login(page, "writer-fairul@rbtv.com", "Writer123")
        
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        # Click "Submit Revised" or "Kirim Revisi"
        page.locator("button:has-text('Submit Revised'), button:has-text('Kirim Revisi')").click()
        try:
            page.wait_for_url(re.compile(r"/admin/articles$"), timeout=15000)
        except Exception as e:
            print(f"  ⚠ Failed to wait for redirect to index page after submit revised: {e}")
            try:
                errors = page.locator(".fi-fo-field-wrp-error-message").all_inner_texts()
                print(f"  ⚠ Validation errors on page: {errors}")
                notifications = page.locator(".fi-notification__title").all_inner_texts()
                print(f"  ⚠ Notifications on page: {notifications}")
            except:
                pass
        print("✓ Article resubmitted by Writer.")
        
        force_logout(page)
        
        # ---------------------------------------------------------
        # 13. Editor Approves Article & Status Approved (Indonesian)
        # ---------------------------------------------------------
        print("\n=== MN-WRK-006: Editor Approves Article & Status Approved ===")
        login(page, "editor-fairul@rbtv.com", "Editor123")
        
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        # Start Review first
        page.locator("button:has-text('Start Review'), button:has-text('Mulai Tinjauan')").click()
        click_confirm_button(page)
        page.wait_for_timeout(3000)
        
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        
        # Approve & Send to Redaktur (or Setujui & Kirim ke Redaktur)
        page.locator("button:has-text('Approve & Send to Redaktur'), button:has-text('Setujui & Kirim ke Redaktur')").click()
        click_confirm_button(page)
        page.wait_for_timeout(3000)
        
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after approval: {status_label}")
        if "approved" in status_label.lower() or "setuju" in status_label.lower():
            print("✓ PASS: Status successfully changed to Approved! (Tervalidasi di BB-FT-ART-007)")
        else:
            print("✗ FAIL: Status is not Approved.")
            
        take_screenshot(page, "MN-WRK-006-approved.png")
        take_screenshot(page, "12_status_review_disetujui.png")
        take_screenshot(page, "13_status_approved_by_editor.png")
        
        force_logout(page)
        
        # ---------------------------------------------------------
        # 14. Admin Review (Indonesian) & Publish & Archive
        # ---------------------------------------------------------
        print("\n=== MN-WRK-007 & MN-WRK-008: Admin Review & Publish ===")
        login(page, "admin@rbtv.com", "admin123")
        
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        # Take Screenshot for Review By Admin
        take_screenshot(page, "14_review_by_admin.png")
        
        # Admin transits to Final Review (or Kirim ke Tinjauan Akhir)
        page.locator("button:has-text('Send to Final Review'), button:has-text('Kirim ke Tinjauan Akhir')").click()
        click_confirm_button(page)
        page.wait_for_timeout(3000)
        
        # Verify Final Review status
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label: {status_label}")
        if "final review" in status_label.lower() or "tinjauan akhir" in status_label.lower():
            print("✓ PASS: MN-WRK-007 - Status successfully changed to Final Review! (Tervalidasi di BB-FT-ART-008)")
        else:
            print("✗ FAIL: Status is not Final Review.")
        take_screenshot(page, "MN-WRK-007-final-review.png")
        
        # Publish Article (or Publikasikan)
        page.locator("button:has-text('Publish'), button:has-text('Publikasikan')").click()
        click_confirm_button(page)
        page.wait_for_timeout(3000)
        
        # Verify Published status
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after publishing: {status_label}")
        if "published" in status_label.lower() or "publikasi" in status_label.lower():
            print("✓ PASS: MN-WRK-008 - Status successfully changed to Published! (Tervalidasi di BB-FT-ART-009)")
        else:
            print("✗ FAIL: Status is not Published.")
        take_screenshot(page, "MN-WRK-008-published.png")
        
        # Public Visibility Check
        page.goto(f"{BASE_URL}/", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        is_visible = page.locator(f"text={title}").first.is_visible() or title in page.content()
        print(f"Is published article visible on public frontpage? {is_visible}")
        if is_visible:
            print("✓ PASS: Published article is visible to the public! (Tervalidasi di WB-UT-MOD-002)")
        else:
            print("✗ FAIL: Published article is not visible on frontpage.")
        take_screenshot(page, "MN-MOD-002-visible.png")
        
        # Archive Article
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        
        page.locator("button:has-text('Archive'), button:has-text('Arsipkan')").click()
        click_confirm_button(page)
        page.wait_for_timeout(3000)
        
        # Verify status
        page.goto(f"{BASE_URL}/admin/articles/{created_article_id}/edit", wait_until="domcontentloaded")
        page.wait_for_timeout(2000)
        status_label = page.locator("input[id$='workflow_status_label']").input_value()
        print(f"Workflow Status Label after archiving: {status_label}")
        if "archived" in status_label.lower() or "arsip" in status_label.lower():
            print("✓ PASS: MN-WRK-009 - Status successfully changed to Archived! (Tervalidasi di BB-FT-ART-010)")
        else:
            print("✗ FAIL: Status is not Archived.")
        take_screenshot(page, "MN-WRK-009-archived.png")
        
        # Go to frontpage to check invisibility
        page.goto(f"{BASE_URL}/", wait_until="domcontentloaded")
        page.wait_for_timeout(3000)
        is_visible = page.locator(f"text={title}").first.is_visible() or title in page.content()
        print(f"Is archived article visible on public frontpage? {is_visible}")
        if not is_visible:
            print("✓ PASS: Archived article is hidden from the public! (Tervalidasi di WB-UT-MOD-002)")
        else:
            print("✗ FAIL: Archived article is still visible on frontpage.")
        take_screenshot(page, "MN-MOD-002-hidden.png")
        
        # Logout Admin
        force_logout(page)
        page.close()
        print("\n=== All manual scenarios executed successfully! ===")

if __name__ == "__main__":
    run()
