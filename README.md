
# Office Supplies Manager

This is a simple PHP and MySQL app for tracking office supplies.

## Open the documentation

In Visual Studio Code, open the `supplies_app` folder and click `README.md` in the Explorer.

## Run the application

1. Open the XAMPP Control Panel.
2. Start **Apache** and **MySQL**.
3. Make sure the project is saved in `C:\xampp\htdocs\supplies_app`.
4. Open this address in your browser: [http://localhost/supplies_app/](http://localhost/supplies_app/)

## Database setup

The app connects to a database named `office_supplies_db`. If you have not created its table yet, open phpMyAdmin at [http://localhost/phpmyadmin](http://localhost/phpmyadmin), select the **SQL** tab, and run:

```sql
CREATE DATABASE IF NOT EXISTS office_supplies_db;
USE office_supplies_db;

CREATE TABLE IF NOT EXISTS supplies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    category VARCHAR(50) NOT NULL
);
```

If the database and table already exist, you do not need to run this again. If the connection fails, check the database settings in `db.php`.

## Using the app

- Enter a name, a whole-number quantity, and a category, then click **Add Supply**.
- A name must contain at least one letter. For example, `A4 Paper` is valid, but `1234` is not.
- Choosing **Other** reveals a field where you can enter the category name.
- Click **Edit** to change a saved supply.
- Click **Delete** and confirm to remove a supply.
- Quantities of 5 or less are marked **Low Stock**.

## What the files do

- `index.php` — displays supplies and handles adding them.
- `edit.php` — loads and updates one supply.
- `delete.php` — removes a supply after the delete form is submitted.
- `db.php` — connects the PHP pages to the MySQL database.
- `style.css` — controls the page design.
- `README.md` — setup and usage instructions.

>>>>>>> e8afa220012b9cc2a3a7fb7fe275849278f44ca4
