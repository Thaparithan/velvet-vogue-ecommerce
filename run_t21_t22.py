import os
import sys
from playwright.sync_api import sync_playwright

OUTPUT_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), "test_screenshots")
EDGE_PATH = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
BASE_URL = "http://127.0.0.1:8000"

with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=EDGE_PATH, headless=True)

    # T21: Admin - Add new product -> Products appear in product listing
    print("Running T21: Add product in admin...")
    page = browser.new_page(viewport={"width": 1280, "height": 800})
    page.goto(f"{BASE_URL}/admin/login.php", wait_until="domcontentloaded")
    page.fill("input[name='username']", "admin")
    page.fill("input[name='password']", "admin123")
    page.click("button[type='submit']")
    page.wait_for_url("**/dashboard.php")
    
    page.goto(f"{BASE_URL}/admin/products.php", wait_until="domcontentloaded")
    page.wait_for_timeout(400)
    
    # Check if Velvet Evening Gown already exists, if not add it
    if page.locator("text='Velvet Evening Gown'").count() == 0:
        page.click("#btnAddProduct")
        page.wait_for_timeout(400)
        page.fill("#add_prod_name", "Velvet Evening Gown")
        page.select_option("#add_prod_cat", "2")
        page.fill("#add_prod_price", "24500")
        page.fill("#add_prod_stock", "15")
        page.fill("#add_prod_image_url", "https://images.unsplash.com/photo-1595777457583-95e059d581b8?q=80&w=1983&auto=format&fit=crop")
        page.fill("#add_prod_desc", "Stunning velvet evening gown for formal galas.")
        page.click("#btnSaveProduct")
        page.wait_for_timeout(500)
    
    # View on customer shop page
    page.goto(f"{BASE_URL}/shop.php", wait_until="domcontentloaded")
    page.wait_for_timeout(600)
    page.screenshot(path=os.path.join(OUTPUT_DIR, "T21_Admin_Add_Product_Appears_In_Listing.png"))
    print("T21 Done.")
    page.close()

    # T22: Admin - Access admin URL without login -> Redirected to login page
    print("Running T22: Direct access without login...")
    unauth_page = browser.new_page(viewport={"width": 1280, "height": 800})
    unauth_page.goto(f"{BASE_URL}/admin/dashboard.php", wait_until="domcontentloaded")
    unauth_page.wait_for_timeout(500)
    unauth_page.screenshot(path=os.path.join(OUTPUT_DIR, "T22_Admin_Access_Without_Login.png"))
    unauth_page.close()
    print("T22 Done.")

    browser.close()
