import sys
import re
from playwright.sync_api import sync_playwright

BASE_URL = "http://localhost:8087"

def run():
    with sync_playwright() as p:
        try:
            browser = p.chromium.launch(headless=True)
            page = browser.new_page()
            
            # Login
            page.goto(f"{BASE_URL}/admin/login")
            page.fill("input[type='email']", "writer-fairul@rbtv.com")
            page.fill("input[type='password']", "Writer123")
            page.click("button[type='submit']")
            page.wait_for_timeout(3000)
            
            # Go to Create page
            page.goto(f"{BASE_URL}/admin/articles/create")
            page.wait_for_timeout(3000)
            
            # Fill form
            page.fill("input[id$='title']", "Debug Article Creation Title")
            page.click("textarea[id$='excerpt']")
            page.wait_for_timeout(2000)
            
            page.fill("textarea[id$='excerpt']", "Short summary for debugging.")
            page.locator(".ProseMirror").first.fill("This is debugging content.")
            page.select_option("select[id$='category_id']", label="Teknologi")
            
            # Save
            page.locator("button:has-text('Save Draft'), button:has-text('Simpan Draf')").first.click()
            page.wait_for_timeout(4000)
            
            print(f"URL after Save: {page.url}")
            
            # Check for validation errors
            errors = page.locator(".fi-fo-field-wrp-error-message").all_inner_texts()
            print(f"Validation errors found: {errors}")
            
            # Check for general notifications/errors
            notifications = page.locator(".fi-fo-notification").all_inner_texts()
            print(f"Notifications: {notifications}")
            
            # Log full body text
            body_text = page.locator("body").inner_text()
            if "required" in body_text.lower() or "wajib" in body_text.lower():
                print("Found required/wajib in page text.")
                
            browser.close()
        except Exception as e:
            print(f"Error: {e}")

if __name__ == "__main__":
    run()
