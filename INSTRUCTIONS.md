# How to Run This CRUD API - Step by Step

## Step 1: Turn on MySQL Database
You have XAMPP installed. MySQL is already installed in it.

**Option A - Using XAMPP Control Panel (easiest):**
1. Open XAMPP Control Panel (search "XAMPP" in Start Menu)
2. Click the **Start** button next to **MySQL**
3. Wait until you see a green background under MySQL

**Option B - Using Command Line (if XAMPP panel doesn't work):**
1. Open **PowerShell** as Administrator
2. Run: `Start-Service mysql`

## Step 2: Set up the Database (do this only once)
1. Open **PowerShell**
2. Run these commands one by one:
```
cd "C:\xampp\mysql\bin"
.\mysql -u root
```
3. Inside MySQL, run:
```sql
CREATE DATABASE IF NOT EXISTS crud_api;
USE crud_api;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO items (name, description, price) VALUES
('Sample Item 1', 'This is the first sample item', 19.99),
('Sample Item 2', 'This is the second sample item', 29.99),
('Sample Item 3', 'This is the third sample item', 39.99);

EXIT;
```

*(Or just copy the content from `database/schema.sql` file)*

## Step 3: Start the PHP Server
1. Open **PowerShell**
2. Run:
```
C:\xampp\php\php.exe -S localhost:8000 -t "C:\projects\API DEMO"
```
3. You should see: `PHP Development Server (http://localhost:8000) started`
4. **Keep this PowerShell window open** (don't close it)

## Step 4: Open the Website
1. Open your browser (Chrome, Edge, etc.)
2. Go to: `http://localhost:8000/frontend/index.html`
3. The Item Manager page should appear with sample data

## Step 5: Test the API (optional)
Open these links in your browser or use PowerShell:

- **Get all items**: `http://localhost:8000/api/items.php`
- **Get item ID 1**: `http://localhost:8000/api/items.php?id=1`

## To Turn Everything Off
- Close the PowerShell window running the PHP server
- To stop MySQL: Open XAMPP Control Panel → Click **Stop** next to MySQL