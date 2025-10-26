# Mini-store with PHP and AJAX

A simple product catalog with AJAX filtering, sorting, pagination, and a shopping cart built using PHP, MySQL, and jQuery, without the need for frameworks.

---

# Description

This project is a tutorial example of creating a dynamic product catalog. Main functions:

* **AJAX Catalog:** Products are loaded and updated without reloading the page.
* **Filtering:** Search by name/description, filter by category.(ajax)
* **Sorting:** By date, price, name (ASC/DESC).(ajax)
* **Pagination:** Product pagination.(ajax)
* **Cart:** Add/remove products using PHP sessions, update the counter without reloading.(ajax)
* **Product Page:** Display detailed product information.
* **Cookie Notice:** Appears once, uses `localStorage`.

## Launch Instructions

1.  **Clone the repository:**

2.  **Database:**
    * Create a new database in MySQL (e.g. `enima_test`) with encoding `utf8mb4_general_ci`.
    * Import the database dump from the file `database/schema.sql`. This can be done via phpMyAdmin (the "Import" tab) or using the following command in the terminal:
        ```bash
        mysql -u root -p enima_test < database/schema.sql
        ```
        *(password `root`)*

3.  **Setting up the connection:**
    * Open file `db.php`.
    * Enter **your** db connection details:
        ```php
        $db_host = 'localhost';
        $db_user = 'root';
        $db_pass = 'root';
        $db_name = 'enima_test';
        ```

4.  **Starting a web server:**
    Configure your local web server (MAMP, XAMPP, etc.) so that the **website root** is the project folder.
    * Open the website in a browser at the address provided by your web server (e.g., `http://localhost/enima_test/`).

