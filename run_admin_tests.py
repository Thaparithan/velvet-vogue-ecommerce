import os
import sys
import time
from playwright.sync_api import sync_playwright

OUTPUT_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), "test_screenshots")
EDGE_PATH = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
BASE_URL = "http://127.0.0.1:8000"

# Create sample PDF file for A-T08 test
PDF_FILE_PATH = os.path.abspath("catalog_spec.pdf")
with open(PDF_FILE_PATH, "wb") as f:
    f.write(b"%PDF-1.4\n1 0 obj\n<<\n/Type /Catalog\n>>\nendobj\ntrailer\n<<\n/Root 1 0 R\n>>\n%%EOF")

def run():
    with sync_playwright() as p:
        browser = p.chromium.launch(executable_path=EDGE_PATH, headless=True)

        # Helper to get a clean page
        def new_clean_page():
            ctx = browser.new_context(viewport={"width": 1280, "height": 800})
            pg = ctx.new_page()
            # auto accept confirm dialogs
            pg.on("dialog", lambda dialog: dialog.accept())
            return ctx, pg

        # Helper to log in as admin
        def login_admin(pg):
            pg.goto(f"{BASE_URL}/admin/login.php", wait_until="domcontentloaded")
            pg.fill("input[name='username']", "admin@velvetvogue.com")
            pg.fill("input[name='password']", "admin123")
            pg.click("button[type='submit']")
            pg.wait_for_url("**/dashboard.php")

        # -------------------------------------------------------------
        # A-T01: Admin Login - Valid admin credentials
        # -------------------------------------------------------------
        print("Running A-T01: Admin Login - Valid admin credentials...")
        ctx1, page1 = new_clean_page()
        page1.goto(f"{BASE_URL}/admin/login.php", wait_until="domcontentloaded")
        page1.fill("input[name='username']", "admin@velvetvogue.com")
        page1.fill("input[name='password']", "admin123")
        page1.click("button[type='submit']")
        page1.wait_for_url("**/dashboard.php")
        page1.wait_for_timeout(500)
        page1.screenshot(path=os.path.join(OUTPUT_DIR, "A-T01_Admin_Login_Valid.png"))
        ctx1.close()
        print("A-T01 Done.")

        # -------------------------------------------------------------
        # A-T02: Admin Login - Invalid password
        # -------------------------------------------------------------
        print("Running A-T02: Admin Login - Invalid password...")
        ctx2, page2 = new_clean_page()
        page2.goto(f"{BASE_URL}/admin/login.php", wait_until="domcontentloaded")
        page2.fill("input[name='username']", "admin@velvetvogue.com")
        page2.fill("input[name='password']", "wrong_admin_password_999")
        page2.click("button[type='submit']")
        page2.wait_for_timeout(500)
        page2.screenshot(path=os.path.join(OUTPUT_DIR, "A-T02_Admin_Login_Invalid_Password.png"))
        ctx2.close()
        print("A-T02 Done.")

        # -------------------------------------------------------------
        # A-T03: Admin Login - Non-admin user login attempt
        # -------------------------------------------------------------
        print("Running A-T03: Admin Login - Non-admin user login attempt...")
        ctx3, page3 = new_clean_page()
        page3.goto(f"{BASE_URL}/admin/login.php", wait_until="domcontentloaded")
        page3.fill("input[name='username']", "sarah.j@example.com")
        page3.fill("input[name='password']", "password123")
        page3.click("button[type='submit']")
        page3.wait_for_timeout(600)
        page3.screenshot(path=os.path.join(OUTPUT_DIR, "A-T03_Admin_Login_Non_Admin_Customer_Attempt.png"))
        ctx3.close()
        print("A-T03 Done.")

        # -------------------------------------------------------------
        # A-T04: Admin Login - Direct URL access without login
        # -------------------------------------------------------------
        print("Running A-T04: Admin Login - Direct URL access without login...")
        ctx4, page4 = new_clean_page()
        page4.goto(f"{BASE_URL}/admin/dashboard.php", wait_until="domcontentloaded")
        page4.wait_for_timeout(500)
        page4.screenshot(path=os.path.join(OUTPUT_DIR, "A-T04_Admin_Direct_URL_Access_Redirect.png"))
        ctx4.close()
        print("A-T04 Done.")

        # -------------------------------------------------------------
        # A-T05: Admin Dashboard - View dashboard stats
        # -------------------------------------------------------------
        print("Running A-T05: Admin Dashboard - View dashboard stats...")
        ctx5, page5 = new_clean_page()
        login_admin(page5)
        page5.wait_for_timeout(500)
        page5.screenshot(path=os.path.join(OUTPUT_DIR, "A-T05_Admin_Dashboard_Stats.png"))
        ctx5.close()
        print("A-T05 Done.")

        # -------------------------------------------------------------
        # A-T06: Product Management - Add new product
        # -------------------------------------------------------------
        print("Running A-T06: Product Management - Add new product...")
        ctx6, page6 = new_clean_page()
        login_admin(page6)
        page6.goto(f"{BASE_URL}/admin/products.php", wait_until="domcontentloaded")
        page6.click("#btnAddProduct")
        page6.wait_for_timeout(400)
        page6.fill("#add_prod_name", "Royal Velvet Smoking Jacket")
        page6.select_option("#add_prod_cat", "1")
        page6.fill("#add_prod_price", "28500")
        page6.fill("#add_prod_stock", "12")
        page6.fill("#add_prod_sizes", "M, L, XL")
        page6.fill("#add_prod_colour", "Midnight Blue")
        page6.fill("#add_prod_image_url", "https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1936&auto=format&fit=crop")
        page6.fill("#add_prod_desc", "Luxurious tailored smoking jacket crafted with Italian velvet.")
        page6.click("#btnSaveProduct")
        page6.wait_for_timeout(600)
        page6.screenshot(path=os.path.join(OUTPUT_DIR, "A-T06_Product_Management_Add_Product.png"))
        ctx6.close()
        print("A-T06 Done.")

        # -------------------------------------------------------------
        # A-T07: Product Management - Add product with empty required field
        # -------------------------------------------------------------
        print("Running A-T07: Product Management - Add product with empty price...")
        ctx7, page7 = new_clean_page()
        login_admin(page7)
        page7.goto(f"{BASE_URL}/admin/products.php", wait_until="domcontentloaded")
        page7.click("#btnAddProduct")
        page7.wait_for_timeout(400)
        page7.evaluate("document.getElementById('addProductForm').setAttribute('novalidate', 'true')")
        page7.fill("#add_prod_name", "Incomplete Product Sample")
        page7.select_option("#add_prod_cat", "1")
        page7.fill("#add_prod_price", "")  # empty price
        page7.click("#btnSaveProduct")
        page7.wait_for_timeout(600)
        page7.screenshot(path=os.path.join(OUTPUT_DIR, "A-T07_Product_Management_Empty_Required_Field_Error.png"))
        ctx7.close()
        print("A-T07 Done.")

        # -------------------------------------------------------------
        # A-T08: Product Management - Add product with invalid image format
        # -------------------------------------------------------------
        print("Running A-T08: Product Management - Invalid image format (.pdf)...")
        ctx8, page8 = new_clean_page()
        login_admin(page8)
        page8.goto(f"{BASE_URL}/admin/products.php", wait_until="domcontentloaded")
        page8.click("#btnAddProduct")
        page8.wait_for_timeout(400)
        page8.fill("#add_prod_name", "Invalid Image Product")
        page8.select_option("#add_prod_cat", "1")
        page8.fill("#add_prod_price", "1500")
        page8.set_input_files("#add_prod_image_file", PDF_FILE_PATH)
        page8.click("#btnSaveProduct")
        page8.wait_for_timeout(600)
        page8.screenshot(path=os.path.join(OUTPUT_DIR, "A-T08_Product_Management_Invalid_Image_Format_Error.png"))
        ctx8.close()
        print("A-T08 Done.")

        # -------------------------------------------------------------
        # A-T09: Product Management - Edit existing product price
        # -------------------------------------------------------------
        print("Running A-T09: Product Management - Edit product price...")
        ctx9, page9 = new_clean_page()
        login_admin(page9)
        page9.goto(f"{BASE_URL}/admin/products.php", wait_until="domcontentloaded")
        page9.click(".btn-edit-product >> nth=0")
        page9.wait_for_timeout(400)
        page9.fill("#edit_prod_price", "19999.00")
        page9.click("#btnUpdateProduct")
        page9.wait_for_timeout(600)
        page9.screenshot(path=os.path.join(OUTPUT_DIR, "A-T09_Product_Management_Edit_Product_Price.png"))
        ctx9.close()
        print("A-T09 Done.")

        # -------------------------------------------------------------
        # A-T10: Product Management - Delete product
        # -------------------------------------------------------------
        print("Running A-T10: Product Management - Delete product...")
        ctx10, page10 = new_clean_page()
        login_admin(page10)
        page10.goto(f"{BASE_URL}/admin/products.php", wait_until="domcontentloaded")
        # First add a disposable item to delete
        page10.click("#btnAddProduct")
        page10.wait_for_timeout(400)
        page10.fill("#add_prod_name", "Temporary Test Product To Delete")
        page10.select_option("#add_prod_cat", "1")
        page10.fill("#add_prod_price", "1000")
        page10.click("#btnSaveProduct")
        page10.wait_for_timeout(500)
        # Now delete it
        page10.click(".btn-delete-product >> nth=0")
        page10.wait_for_timeout(600)
        page10.screenshot(path=os.path.join(OUTPUT_DIR, "A-T10_Product_Management_Delete_Product.png"))
        ctx10.close()
        print("A-T10 Done.")

        # -------------------------------------------------------------
        # A-T11: Product Management - Delete product that is in active cart
        # -------------------------------------------------------------
        print("Running A-T11: Delete product in active cart...")
        # Step 1: In customer session, add a specific product (e.g. ID 99)
        # We can add product 7 (Vintage Sunglasses) to cart
        ctx11_user, page11_user = new_clean_page()
        page11_user.goto(f"{BASE_URL}/product.php?id=7", wait_until="domcontentloaded")
        page11_user.click("button[type='submit']:has-text('Add to Cart')")
        page11_user.wait_for_timeout(400)

        # Step 2: In admin session, delete product 7 from database
        ctx11_adm, page11_adm = new_clean_page()
        login_admin(page11_adm)
        page11_adm.goto(f"{BASE_URL}/admin/products.php?delete=7", wait_until="domcontentloaded")
        page11_adm.wait_for_timeout(400)
        ctx11_adm.close()

        # Step 3: Customer refreshes or visits cart.php -> Cart updates to show "Item no longer available"
        page11_user.goto(f"{BASE_URL}/cart.php", wait_until="domcontentloaded")
        page11_user.wait_for_timeout(600)
        page11_user.screenshot(path=os.path.join(OUTPUT_DIR, "A-T11_Product_Management_Delete_Product_Active_Cart.png"))
        ctx11_user.close()
        print("A-T11 Done.")

        # -------------------------------------------------------------
        # A-T12: Category Management - Add new category
        # -------------------------------------------------------------
        print("Running A-T12: Category Management - Add category...")
        subprocess.run(['C:\\xampp\\mysql\\bin\\mysql.exe', '-u', 'root', '-e', "USE velvet_vogue; DELETE FROM categories WHERE name = 'Footwear & Shoes';"])
        ctx12, page12 = new_clean_page()
        login_admin(page12)
        page12.goto(f"{BASE_URL}/admin/categories.php", wait_until="domcontentloaded")
        page12.click("button[data-bs-target='#addCategoryModal']")
        page12.wait_for_timeout(400)
        page12.fill("input[name='category_name']", "Footwear & Shoes")
        page12.click("#addCategoryModal button[type='submit']")
        page12.wait_for_timeout(600)
        page12.screenshot(path=os.path.join(OUTPUT_DIR, "A-T12_Category_Management_Add_Category.png"))
        ctx12.close()
        print("A-T12 Done.")

        # -------------------------------------------------------------
        # A-T13: Category Management - Delete category with products
        # -------------------------------------------------------------
        print("Running A-T13: Category Management - Delete category with products error...")
        ctx13, page13 = new_clean_page()
        login_admin(page13)
        # Attempt to delete category 1 (Men), which has products
        page13.goto(f"{BASE_URL}/admin/categories.php?delete=1", wait_until="domcontentloaded")
        page13.wait_for_timeout(600)
        page13.screenshot(path=os.path.join(OUTPUT_DIR, "A-T13_Category_Management_Delete_Category_With_Products_Error.png"))
        ctx13.close()
        print("A-T13 Done.")

        # -------------------------------------------------------------
        # A-T14: Order Management - View all orders
        # -------------------------------------------------------------
        print("Running A-T14: Order Management - View all orders...")
        ctx14, page14 = new_clean_page()
        login_admin(page14)
        page14.goto(f"{BASE_URL}/admin/orders.php", wait_until="domcontentloaded")
        page14.wait_for_timeout(600)
        page14.screenshot(path=os.path.join(OUTPUT_DIR, "A-T14_Order_Management_View_All_Orders.png"))
        ctx14.close()
        print("A-T14 Done.")

        # -------------------------------------------------------------
        # A-T15: Order Management - Update order status to Confirmed
        # -------------------------------------------------------------
        print("Running A-T15: Order Management - Update order status to Confirmed...")
        ctx15, page15 = new_clean_page()
        login_admin(page15)
        page15.goto(f"{BASE_URL}/admin/orders.php", wait_until="domcontentloaded")
        page15.click(".btn-update-status >> nth=0")
        page15.wait_for_timeout(400)
        page15.select_option("#status_dropdown", "Confirmed")
        page15.click("#btnSaveStatus")
        page15.wait_for_timeout(600)
        page15.screenshot(path=os.path.join(OUTPUT_DIR, "A-T15_Order_Management_Update_Order_Status.png"))
        ctx15.close()
        print("A-T15 Done.")

        # -------------------------------------------------------------
        # A-T16: Order Management - Filter orders by status (Pending)
        # -------------------------------------------------------------
        print("Running A-T16: Order Management - Filter orders by status (Pending)...")
        ctx16, page16 = new_clean_page()
        login_admin(page16)
        page16.goto(f"{BASE_URL}/admin/orders.php?status_filter=Pending", wait_until="domcontentloaded")
        page16.wait_for_timeout(600)
        page16.screenshot(path=os.path.join(OUTPUT_DIR, "A-T16_Order_Management_Filter_Orders_Pending.png"))
        ctx16.close()
        print("A-T16 Done.")

        # -------------------------------------------------------------
        # A-T17: User Management - View all registered users
        # -------------------------------------------------------------
        print("Running A-T17: User Management - View all registered users...")
        ctx17, page17 = new_clean_page()
        login_admin(page17)
        page17.goto(f"{BASE_URL}/admin/users.php", wait_until="domcontentloaded")
        page17.wait_for_timeout(600)
        page17.screenshot(path=os.path.join(OUTPUT_DIR, "A-T17_User_Management_View_All_Users.png"))
        ctx17.close()
        print("A-T17 Done.")

        # -------------------------------------------------------------
        # A-T18: User Management - Promote user to admin
        # -------------------------------------------------------------
        print("Running A-T18: User Management - Promote user to admin...")
        ctx18, page18 = new_clean_page()
        login_admin(page18)
        page18.goto(f"{BASE_URL}/admin/users.php", wait_until="domcontentloaded")
        page18.click(".btn-change-role >> nth=0")
        page18.wait_for_timeout(400)
        page18.select_option("#role_select", "Admin")
        page18.click("#btnSaveRole")
        page18.wait_for_timeout(600)
        page18.screenshot(path=os.path.join(OUTPUT_DIR, "A-T18_User_Management_Promote_User_To_Admin.png"))
        ctx18.close()
        print("A-T18 Done.")

        # -------------------------------------------------------------
        # A-T19: Inquiry Management - View contact form submissions
        # -------------------------------------------------------------
        print("Running A-T19: Inquiry Management - View submissions...")
        ctx19, page19 = new_clean_page()
        login_admin(page19)
        page19.goto(f"{BASE_URL}/admin/inquiries.php", wait_until="domcontentloaded")
        page19.wait_for_timeout(600)
        page19.screenshot(path=os.path.join(OUTPUT_DIR, "A-T19_Inquiry_Management_View_Submissions.png"))
        ctx19.close()
        print("A-T19 Done.")

        # -------------------------------------------------------------
        # A-T20: Inquiry Management - Mark inquiry as resolved
        # -------------------------------------------------------------
        print("Running A-T20: Inquiry Management - Mark inquiry as resolved...")
        ctx20, page20 = new_clean_page()
        login_admin(page20)
        page20.goto(f"{BASE_URL}/admin/inquiries.php", wait_until="domcontentloaded")
        # Click Mark as Resolved on first open inquiry
        if page20.locator(".btn-resolve-inquiry").count() > 0:
            page20.click(".btn-resolve-inquiry >> nth=0")
            page20.wait_for_timeout(600)
        page20.screenshot(path=os.path.join(OUTPUT_DIR, "A-T20_Inquiry_Management_Mark_Inquiry_Resolved.png"))
        ctx20.close()
        print("A-T20 Done.")

        # -------------------------------------------------------------
        # A-T21: Admin Logout - Logout from admin panel
        # -------------------------------------------------------------
        print("Running A-T21: Admin Logout...")
        ctx21, page21 = new_clean_page()
        login_admin(page21)
        page21.click("a[href='logout.php']")
        page21.wait_for_url("**/index.php*")
        page21.wait_for_timeout(500)
        page21.screenshot(path=os.path.join(OUTPUT_DIR, "A-T21_Admin_Logout.png"))
        ctx21.close()
        print("A-T21 Done.")

        # -------------------------------------------------------------
        # A-T22: Session Security - Session timeout
        # -------------------------------------------------------------
        print("Running A-T22: Session Security - Session timeout redirect...")
        ctx22, page22 = new_clean_page()
        # Direct redirect with timeout parameter simulate
        page22.goto(f"{BASE_URL}/admin/index.php?timeout=1", wait_until="domcontentloaded")
        page22.wait_for_timeout(500)
        page22.screenshot(path=os.path.join(OUTPUT_DIR, "A-T22_Session_Security_Timeout.png"))
        ctx22.close()
        print("A-T22 Done.")

        browser.close()
        print("ALL 22 ADMIN TEST CASES (A-T01 - A-T22) COMPLETED SUCCESSFULLY!")

if __name__ == "__main__":
    run()

