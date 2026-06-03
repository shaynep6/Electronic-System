import sqlite3

# Connect to database
conn = sqlite3.connect("inventory.db")
cursor = conn.cursor()

# Create tables
cursor.execute("""
CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    category TEXT,
    price REAL,
    quantity INTEGER
)
""")

cursor.execute("""
CREATE TABLE IF NOT EXISTS sales (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_name TEXT,
    quantity INTEGER,
    total REAL
)
""")

conn.commit()


# ADD PRODUCT
def add_product():
    name = input("Product name: ")
    category = input("Category: ")
    price = float(input("Price: "))
    quantity = int(input("Quantity: "))

    cursor.execute("INSERT INTO products (name, category, price, quantity) VALUES (?, ?, ?, ?)",
                   (name, category, price, quantity))
    conn.commit()
    print("Product added successfully!\n")


# SHOW PRODUCTS
def show_products():
    cursor.execute("SELECT * FROM products")
    rows = cursor.fetchall()

    print("\n--- PRODUCT LIST ---")
    for row in rows:
        print(row)
    print()


# SEARCH PRODUCT
def search_product():
    keyword = input("Enter product name: ")
    cursor.execute("SELECT * FROM products WHERE name LIKE ?", ('%' + keyword + '%',))
    rows = cursor.fetchall()

    if rows:
        for row in rows:
            print(row)
    else:
        print("Product not found")
    print()


# UPDATE QUANTITY (ADD / BAWAS)
def update_quantity():
    name = input("Product name: ")
    qty = int(input("Quantity to add/remove: "))

    cursor.execute("SELECT quantity FROM products WHERE name=?", (name,))
    result = cursor.fetchone()

    if result:
        new_qty = result[0] + qty
        if new_qty < 0:
            print("Not enough stock!")
        else:
            cursor.execute("UPDATE products SET quantity=? WHERE name=?", (new_qty, name))
            conn.commit()
            print("Quantity updated!")
    else:
        print("Product not found")
    print()


# DELETE PRODUCT
def delete_product():
    name = input("Product to delete: ")
    cursor.execute("DELETE FROM products WHERE name=?", (name,))
    conn.commit()
    print("Product deleted!\n")


# POINT OF SALES
def pos():
    total_bill = 0
    cart = []

    while True:
        name = input("Enter product (or 'done'): ")
        if name.lower() == "done":
            break

        qty = int(input("Quantity: "))

        cursor.execute("SELECT price, quantity FROM products WHERE name=?", (name,))
        result = cursor.fetchone()

        if result:
            price, stock = result

            if qty > stock:
                print("Not enough stock!")
            else:
                total = price * qty
                total_bill += total

                # update stock
                cursor.execute("UPDATE products SET quantity=? WHERE name=?",
                               (stock - qty, name))

                # save sale
                cursor.execute("INSERT INTO sales (product_name, quantity, total) VALUES (?, ?, ?)",
                               (name, qty, total))

                conn.commit()

                cart.append((name, qty, total))
                print("Added to cart!")
        else:
            print("Product not found")

    print("\n--- RECEIPT ---")
    for item in cart:
        print(item)

    print("TOTAL:", total_bill, "\n")


# MENU
def menu():
    while True:
        print("==== INVENTORY SYSTEM (ELECTRONICS) ====")
        print("1. Add Product")
        print("2. Show Products")
        print("3. Search Product")
        print("4. Update Quantity (Add/Bawas)")
        print("5. Delete Product")
        print("6. POS (Sales)")
        print("7. Exit")

        choice = input("Choose: ")

        if choice == "1":
            add_product()
        elif choice == "2":
            show_products()
        elif choice == "3":
            search_product()
        elif choice == "4":
            update_quantity()
        elif choice == "5":
            delete_product()
        elif choice == "6":
            pos()
        elif choice == "7":
            print("Goodbye!")
            break
        else:
            print("Invalid choice\n")


menu()