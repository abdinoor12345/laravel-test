🛍️ Laravel AJAX Product Manager

A simple Laravel + AJAX CRUD application for managing products.
It demonstrates Create, Read, Update, Delete (CRUD) operations using jQuery AJAX, Bootstrap, and Eloquent ORM — without any page reloads.

📂 Project Structure
laravel-ajax-products/
├── app/
│   └── Http/
│       └── Controllers/
│           └── ProductController.php
├── resources/
│   └── views/
│       └── products/
│           └── index.blade.php
├── public/
│   └── (Bootstrap & jQuery loaded via CDN)
├── routes/
│   └── web.php
├── database/
│   └── migrations/
│       └── 2025_10_17_000000_create_products_table.php
├── app/
│   └── Models/
│       └── Product.php
├── README.md

⚙️ Requirements

PHP ≥ 8.0

Composer

Laravel 10+

MySQL or SQLite

Web server (Apache, Nginx, or Laravel’s built-in server)

🚀 Installation Steps

Extract the ZIP into your web server directory (e.g., htdocs or laragon/www).

Open the terminal in the project root and run:

composer install
cp .env.example .env
php artisan key:generate


Configure your .env file with your database credentials:

DB_DATABASE=laravel_ajax_products
DB_USERNAME=root
DB_PASSWORD=


Run migrations:

php artisan migrate


Start the Laravel server:

php artisan serve


Visit:
👉 http://localhost:8000/

🧠 Features
Feature	Description
Add Product	Submit product name, quantity, and price using AJAX
Edit Product	Click "Edit" → fills the form for updating
Delete Product	Removes the item via AJAX without reloading
Dynamic Table	Updates instantly using updateTable() function
Auto Sum Total	Calculates the sum of all product total values
Bootstrap Alerts	Displays success/error messages for every action
📜 Routes Used
Method	URI	Action	Description
GET	/products	ProductController@index	Show products page
POST	/products	ProductController@store	Add product
PUT	/products/{id}	ProductController@update	Update product
DELETE	/products/{id}	ProductController@destroy	Delete product
🧩 AJAX Workflow

User submits form → jQuery sends AJAX request (POST or PUT)

Laravel validates & saves data → returns JSON (success, items, message)

JavaScript updates the table via updateTable()

Bootstrap alert displays confirmation message

🧾 Example Products (for testing)
Product Name	Quantity	Price	Total
Laptop	2	45000	90000
Smartphone	5	22000	110000
Keyboard	10	1200	12000
💬 Messages Displayed in UI

✅ "Product added successfully!"

🔄 "Product updated successfully!"

❌ "Product deleted successfully!"

⚠️ "Something went wrong. Please check your inputs."

📧 Notes

All actions happen dynamically without refreshing the page.

Bootstrap alerts disappear automatically after 3 seconds.

The total product value is computed automatically (quantity * price).

No extra setup or edits are required — extract and run.