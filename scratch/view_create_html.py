from playwright.sync_api import sync_playwright

with sync_playwright() as p:
    browser = p.chromium.connect_over_cdp("http://172.18.240.1:9222")
    context = browser.contexts[0]
    page = context.new_page()
    
    # Check if logged in. If not, log in as admin.
    page.goto("http://localhost:8087/admin")
    page.wait_for_timeout(2000)
    if "login" in page.url:
        page.fill("input[type='email']", "admin@rbtv.com")
        page.fill("input[type='password']", "admin123")
        page.click("button[type='submit']")
        page.wait_for_timeout(3000)
        
    page.goto("http://localhost:8087/admin/articles/create")
    page.wait_for_timeout(4000)
    
    html = page.content()
    with open("scratch/create_page.html", "w", encoding="utf-8") as f:
        f.write(html)
    print("✓ Saved HTML to scratch/create_page.html")
    page.close()
