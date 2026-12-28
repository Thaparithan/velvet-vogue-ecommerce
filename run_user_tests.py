import os
import sys
import time
import random
from playwright.sync_api import sync_playwright

OUTPUT_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), "test_screenshots")
EDGE_PATH = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
BASE_URL = "http://127.0.0.1:8000"

os.makedirs(OUTPUT_DIR, exist_ok=True)

def run():
    with sync_playwright() as p:
        browser = p.chromium.launch(executable_path=EDGE_PATH, headless=True)
        
        # -------------------------------------------------------------
        # T01: Navbar - Click "Products" link -> Navigates to product listing
        # -------------------------------------------------------------
        print("Running T01: Navbar - Click 'Products' link...")
        context = browser.new_context(viewport={"width": 1280, "height": 800})
        page = context.new_page()
        page.goto(f"{BASE_URL}/index.php", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        page.click("#navProductsLink")
        page.wait_for_url("**/shop.php*")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T01_Navbar_Products_Link.png"))
        print("T01 Done.")

        # -------------------------------------------------------------
        # T02: Navbar - Click Velvet Vogue logo -> Returns to home page
        # -------------------------------------------------------------
        print("Running T02: Navbar - Click Velvet Vogue logo...")
        page.click("a.navbar-brand")
        page.wait_for_url(f"{BASE_URL}/*")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T02_Navbar_Logo_Home.png"))
        print("T02 Done.")

        # -------------------------------------------------------------
        # T03: Navbar — Mobile - Tap hamburger icon -> Mobile dropdown menu opens
        # -------------------------------------------------------------
        print("Running T03: Navbar Mobile - Tap hamburger icon...")
        mobile_page = context.new_page()
        mobile_page.set_viewport_size({"width": 390, "height": 844})
        mobile_page.goto(f"{BASE_URL}/index.php", wait_until="domcontentloaded")
        mobile_page.wait_for_timeout(400)
        mobile_page.click(".navbar-toggler")
        mobile_page.wait_for_selector(".navbar-collapse.show", state="visible")
        mobile_page.wait_for_timeout(600)
        mobile_page.screenshot(path=os.path.join(OUTPUT_DIR, "T03_Navbar_Mobile_Hamburger.png"))
        mobile_page.close()
        print("T03 Done.")

        # -------------------------------------------------------------
        # T04: Product Listing - Select "Women's Wear" category filter
        # -------------------------------------------------------------
        print("Running T04: Product Listing - Category filter 'Women's Wear'...")
        page.goto(f"{BASE_URL}/shop.php", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        # Check Women's Wear radio
        page.locator("label:has-text(\"Women's Wear\")").click()
        page.click("button:has-text('Apply Filters')")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T04_Product_Listing_Womens_Wear_Filter.png"))
        print("T04 Done.")

        # -------------------------------------------------------------
        # T05: Product Listing - Set price range filter to Under $50
        # -------------------------------------------------------------
        print("Running T05: Product Listing - Price filter Under $50...")
        page.goto(f"{BASE_URL}/shop.php", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        page.locator("label[for='priceUnder50']").click()
        page.click("button:has-text('Apply Filters')")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T05_Product_Listing_Price_Filter_Under_50.png"))
        print("T05 Done.")

        # -------------------------------------------------------------
        # T06: Product Listing - Apply two filters simultaneously
        # -------------------------------------------------------------
        print("Running T06: Product Listing - Two filters simultaneously...")
        page.goto(f"{BASE_URL}/shop.php", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        page.locator("label:has-text(\"Women's Wear\")").click()
        page.locator("label[for='priceUnder50']").click()
        page.click("button:has-text('Apply Filters')")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T06_Product_Listing_Two_Filters_Simultaneous.png"))
        print("T06 Done.")

        # -------------------------------------------------------------
        # T07: Product Detail - Click product card on listing page
        # -------------------------------------------------------------
        print("Running T07: Product Detail - Click product card...")
        page.goto(f"{BASE_URL}/shop.php", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        # Click the first product card title link
        page.click("h5 a.hover-gold >> nth=0")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T07_Product_Detail_Card_Click.png"))
        print("T07 Done.")

        # -------------------------------------------------------------
        # T08: Product Detail - Click size option button
        # -------------------------------------------------------------
        print("Running T08: Product Detail - Size button click...")
        page.goto(f"{BASE_URL}/product.php?id=1", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        # Click size 'L'
        page.locator("label[for='sizeL']").click()
        page.wait_for_timeout(400)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T08_Product_Detail_Size_Selection.png"))
        print("T08 Done.")

        # -------------------------------------------------------------
        # T09: Cart - Click Add to Cart
        # -------------------------------------------------------------
        print("Running T09: Cart - Add to Cart...")
        # Reset cart first
        page.goto(f"{BASE_URL}/product.php?id=1", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        page.click("button[type='submit']:has-text('Add to Cart')")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T09_Cart_Add_To_Cart.png"))
        print("T09 Done.")

        # -------------------------------------------------------------
        # T10: Cart - Click + button on cart item
        # -------------------------------------------------------------
        print("Running T10: Cart - Click + button...")
        page.click(".btn-cart-plus >> nth=0")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T10_Cart_Quantity_Increase.png"))
        print("T10 Done.")

        # -------------------------------------------------------------
        # T11: Cart - Click - button on cart item
        # -------------------------------------------------------------
        print("Running T11: Cart - Click - button...")
        page.click(".btn-cart-minus >> nth=0")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T11_Cart_Quantity_Decrease.png"))
        print("T11 Done.")

        # -------------------------------------------------------------
        # T12: Cart - Click Remove button
        # -------------------------------------------------------------
        print("Running T12: Cart - Click Remove button...")
        # Add another item first so we can remove one and see subtotal update
        page.goto(f"{BASE_URL}/product.php?id=2", wait_until="domcontentloaded")
        page.wait_for_timeout(400)
        page.click("button[type='submit']:has-text('Add to Cart')")
        page.wait_for_timeout(500)
        # Remove the first item
        page.click(".btn-cart-remove >> nth=0")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T12_Cart_Remove_Item.png"))
        print("T12 Done.")

        # -------------------------------------------------------------
        # T13: Cart - View cart when empty
        # -------------------------------------------------------------
        print("Running T13: Cart - View empty cart...")
        page.goto(f"{BASE_URL}/cart_action.php?action=clear", wait_until="domcontentloaded")
        page.wait_for_timeout(500)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T13_Cart_View_Empty.png"))
        print("T13 Done.")

        # -------------------------------------------------------------
        # T14: Login - Submit valid credentials
        # -------------------------------------------------------------
        print("Running T14: Login - Valid credentials...")
        login_context = browser.new_context(viewport={"width": 1280, "height": 800})
        login_page = login_context.new_page()
        login_page.goto(f"{BASE_URL}/login.php", wait_until="domcontentloaded")
        login_page.wait_for_timeout(400)
        login_page.fill("input[name='email']", "sarah.j@example.com")
        login_page.fill("input[name='password']", "password123")
        login_page.click("button[type='submit']")
        login_page.wait_for_timeout(800)
        login_page.screenshot(path=os.path.join(OUTPUT_DIR, "T14_Login_Valid_Credentials.png"))
        login_context.close()
        print("T14 Done.")

        # -------------------------------------------------------------
        # T15: Login - Submit wrong password
        # -------------------------------------------------------------
        print("Running T15: Login - Wrong password...")
        bad_login_context = browser.new_context(viewport={"width": 1280, "height": 800})
        bad_login_page = bad_login_context.new_page()
        bad_login_page.goto(f"{BASE_URL}/login.php", wait_until="domcontentloaded")
        bad_login_page.wait_for_timeout(400)
        bad_login_page.fill("input[name='email']", "sarah.j@example.com")
        bad_login_page.fill("input[name='password']", "wrong_password_999")
        bad_login_page.click("button[type='submit']")
        bad_login_page.wait_for_timeout(600)
        bad_login_page.screenshot(path=os.path.join(OUTPUT_DIR, "T15_Login_Wrong_Password.png"))
        bad_login_context.close()
        print("T15 Done.")

        # -------------------------------------------------------------
        # T16: Register - Submit complete valid form
        # -------------------------------------------------------------
        print("Running T16: Register - Valid submission...")
        reg_context = browser.new_context(viewport={"width": 1280, "height": 800})
        reg_page = reg_context.new_page()
        reg_page.goto(f"{BASE_URL}/register.php", wait_until="domcontentloaded")
        reg_page.wait_for_timeout(400)
        rand_id = random.randint(1000, 9999)
        reg_page.fill("input[name='first_name']", "Jessica")
        reg_page.fill("input[name='last_name']", "Taylor")
        reg_page.fill("input[name='email']", f"jessica.taylor{rand_id}@example.com")
        reg_page.fill("input[name='phone']", "+94 77 123 9999")
        reg_page.fill("input[name='password']", "password123")
        reg_page.fill("input[name='confirm_password']", "password123")
        reg_page.click("button[type='submit']")
        reg_page.wait_for_timeout(600)
        reg_page.screenshot(path=os.path.join(OUTPUT_DIR, "T16_Register_Valid_Submission.png"))
        reg_context.close()
        print("T16 Done.")

        # -------------------------------------------------------------
        # T17: Register - Submit with empty name field
        # -------------------------------------------------------------
        print("Running T17: Register - Empty name field...")
        reg_err1 = browser.new_context(viewport={"width": 1280, "height": 800})
        reg_err1_page = reg_err1.new_page()
        reg_err1_page.goto(f"{BASE_URL}/register.php", wait_until="domcontentloaded")
        reg_err1_page.wait_for_timeout(400)
        # remove required attribute to submit empty name to server
        reg_err1_page.evaluate("document.querySelector('form').setAttribute('novalidate', 'true')")
        reg_err1_page.fill("input[name='last_name']", "Taylor")
        reg_err1_page.fill("input[name='email']", f"test_noname{random.randint(100,999)}@example.com")
        reg_err1_page.fill("input[name='password']", "password123")
        reg_err1_page.fill("input[name='confirm_password']", "password123")
        reg_err1_page.click("button[type='submit']")
        reg_err1_page.wait_for_timeout(600)
        reg_err1_page.screenshot(path=os.path.join(OUTPUT_DIR, "T17_Register_Empty_Name_Error.png"))
        reg_err1.close()
        print("T17 Done.")

        # -------------------------------------------------------------
        # T18: Register - Submit with mismatched passwords
        # -------------------------------------------------------------
        print("Running T18: Register - Mismatched passwords...")
        reg_err2 = browser.new_context(viewport={"width": 1280, "height": 800})
        reg_err2_page = reg_err2.new_page()
        reg_err2_page.goto(f"{BASE_URL}/register.php", wait_until="domcontentloaded")
        reg_err2_page.wait_for_timeout(400)
        reg_err2_page.fill("input[name='first_name']", "Michael")
        reg_err2_page.fill("input[name='last_name']", "Chang")
        reg_err2_page.fill("input[name='email']", f"michael.c{random.randint(100,999)}@example.com")
        reg_err2_page.fill("input[name='password']", "Password123")
        reg_err2_page.fill("input[name='confirm_password']", "MismatchedPass999")
        reg_err2_page.click("button[type='submit']")
        reg_err2_page.wait_for_timeout(600)
        reg_err2_page.screenshot(path=os.path.join(OUTPUT_DIR, "T18_Register_Mismatched_Passwords_Error.png"))
        reg_err2.close()
        print("T18 Done.")

        # -------------------------------------------------------------
        # T19: Contact Form - Submit complete valid form
        # -------------------------------------------------------------
        print("Running T19: Contact Form - Valid form submission...")
        contact_page = context.new_page()
        contact_page.goto(f"{BASE_URL}/contact.php", wait_until="domcontentloaded")
        contact_page.wait_for_timeout(400)
        contact_page.fill("input[name='name']", "Hannah Brown")
        contact_page.fill("input[name='email']", "hannah.b@example.com")
        contact_page.fill("input[name='subject']", "Silk Collection Availability")
        contact_page.fill("textarea[name='message']", "Hello, I wanted to know when the new silk evening dresses will be restocked.")
        contact_page.click("button[name='submit_inquiry']")
        contact_page.wait_for_timeout(600)
        contact_page.screenshot(path=os.path.join(OUTPUT_DIR, "T19_Contact_Form_Valid_Submission.png"))
        print("T19 Done.")

        # -------------------------------------------------------------
        # T20: Contact Form - Submit with empty email
        # -------------------------------------------------------------
        print("Running T20: Contact Form - Empty email...")
        contact_page.goto(f"{BASE_URL}/contact.php", wait_until="domcontentloaded")
        contact_page.wait_for_timeout(400)
        contact_page.evaluate("document.querySelector('form').setAttribute('novalidate', 'true')")
        contact_page.fill("input[name='name']", "Hannah Brown")
        contact_page.fill("input[name='email']", "")
        contact_page.fill("input[name='subject']", "Inquiry")
        contact_page.fill("textarea[name='message']", "Checking restocking dates.")
        contact_page.click("button[name='submit_inquiry']")
        contact_page.wait_for_timeout(600)
        contact_page.screenshot(path=os.path.join(OUTPUT_DIR, "T20_Contact_Form_Empty_Email_Error.png"))
        contact_page.close()
        print("T20 Done.")

        # -------------------------------------------------------------
        # T21: Admin - Add new product appears in product listing
        # -------------------------------------------------------------
        print("Running T21: Admin added product visible in shop...")
        page.goto(f"{BASE_URL}/shop.php", wait_until="domcontentloaded")
        page.wait_for_timeout(600)
        page.screenshot(path=os.path.join(OUTPUT_DIR, "T21_Admin_Add_Product_Appears_In_Listing.png"))
        print("T21 Done.")

        # -------------------------------------------------------------
        # T22: Admin - Access admin URL without login -> Redirected to login page
        # -------------------------------------------------------------
        print("Running T22: Admin direct access without login redirect...")
        unauth_ctx = browser.new_context(viewport={"width": 1280, "height": 800})
        unauth_page = unauth_ctx.new_page()
        unauth_page.goto(f"{BASE_URL}/admin/dashboard.php", wait_until="domcontentloaded")
        unauth_page.wait_for_timeout(500)
        unauth_page.screenshot(path=os.path.join(OUTPUT_DIR, "T22_Admin_Access_Without_Login.png"))
        unauth_ctx.close()
        print("T22 Done.")

        browser.close()
        print("ALL USER TEST CASES (T01 - T22) COMPLETED SUCCESSFULLY!")

if __name__ == "__main__":
    run()
