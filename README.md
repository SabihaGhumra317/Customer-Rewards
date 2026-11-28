<h1 align="center">🎁 BoxRewards</h1><h3 align="center">Customer Loyalty Rewards Management System</h3><p align="center"><strong>Customer & Admin Panels · PHP · MySQL · WAMP Server</strong></p>MCA Assignment 2 — Customer Loyalty Rewards System

BoxRewards is a web-based customer loyalty and rewards management application developed using HTML, CSS, Core PHP, MySQL, and WAMP Server. It allows customers to claim reward points using unique product codes, track their points, browse rewards, and request redemption. Factory administrators can manage products, generate codes, monitor customers and claims, and process reward requests.
Project repository: https://github.com/SabihaGhumra317/Customer-Rewards
Application type: PHP + MySQL web application
User roles: Customer and Administrator
Demo: Runs locally using WAMP Server; no public hosted demo is provided.

📑 Table of Contents
- Project Objective
- Features
- Technology Stack
- How the System Works
- Screenshots
- Installation and Setup
- How to Test the Rewards
- Security
- Project Structure
- Assignment Documentation
- Limitations
🎯 Project Objective
The project is designed for a factory selling physical products in boxes. Each box contains a unique reward code. After buying a product, the customer enters the code to earn loyalty points. Codes are verified and can be claimed only once. Customers can use their accumulated points to request vouchers or other rewards, while the factory owner can manage and monitor activity through an admin dashboard.

Important: The current project is a product-code-based loyalty system, not an online store. Customers do not purchase shoes or make payments directly on this website. The code inside a purchased product box is used as simplified proof of purchase.
✨ Key Features
Customer Panel
- Customer registration and secure login
- Customer dashboard displaying available points
- Unique product code submission and validation
- Reward points credited for valid, unused product codes
- Invalid or previously used code error messages
- Points and transaction history
- Available reward catalog
- Reward redemption requests and their status
- Customer profile and logout
Admin Panel
- Separate admin login and protected dashboard
- Dashboard statistics for products, codes, customers and redemptions
- Add and manage factory products and their points
- Generate unique reward codes for products
- View used and unused product code records
- View customer accounts
- Manage rewards and required points
- Approve or reject redemption requests
- Review reward point transactions
- Monitor failed or suspicious code attempts
🛠️ Technology Stack
Component	Technology
Frontend	HTML5
Styling	CSS3
Client-side interactions	Vanilla JavaScript
Backend	Core PHP 8.x
Database	MySQL
Server	WAMP Server (Apache + PHP + MySQL)
Database interface	phpMyAdmin
Authentication	PHP Sessions and password hashing
Database access	PHP PDO and prepared statements
Code editor	Visual Studio Code
Version control	Git and GitHub


🔄 How the System Works
1. Product setup: Admin creates products and assigns reward-point values.
2. Generate codes: Admin generates unique codes for product boxes.
3. Customer claim: A registered customer enters a code from a purchased product.
4. Validation: PHP checks the code against MySQL, including whether it is unused and linked to an active product.
5. Earn points: If the claim is valid, the customer earns points; the code is marked used.
6. Redeem points: The customer chooses a reward and sends a redemption request.
7. Admin review: The admin approves or rejects the request; the customer can see the resulting status.
📸 Project Screenshots
All 18 screenshots are embedded directly below. In GitHub’s Code tab each ![...](URL) line contains the full image link; in Preview, GitHub displays the image itself when its exact file path exists.

## 📸 Project Screenshots

Explore the Customer Loyalty Rewards System through screenshots of the Customer and Admin interfaces.

**[📁 Open the ScreenShots Folder on GitHub](https://github.com/SabihaGhumra317/Customer-Rewards/tree/main/ScreenShots)**

---

## 👤 Customer Experience

### 01. Welcome Page

**What it shows:** Landing page for the BoxRewards application.

![Welcome Page](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/welcome-page.png)

[🔗 Open Full-Resolution Welcome Page](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/welcome-page.png)

### 02. Registration Page

**What it shows:** New customer account registration.

![Registration Page](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Registration-Page.png)

[🔗 Open Full-Resolution Registration Page](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Registration-Page.png)

### 03. Login Page

**What it shows:** Secure login for customers and administrators.

![Login Page](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Login-Page.png)

[🔗 Open Full-Resolution Login Page](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Login-Page.png)

### 04. Customer Dashboard

**What it shows:** Customer overview with current loyalty points.

![Customer Dashboard](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Customer-Dashboard.png)

[🔗 Open Full-Resolution Customer Dashboard](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Customer-Dashboard.png)

### 05. Claim Product Code

**What it shows:** Submit a unique product-box code to earn points.

![Claim Product Code](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Claim_Code-Page.png)

[🔗 Open Full-Resolution Claim Code Page](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Claim_Code-Page.png)

### 06. Points History

**What it shows:** Review points earned and spent.

![Points History](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Customer_Point_History.png)

[🔗 Open Full-Resolution Points History](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Customer_Point_History.png)

### 07. Reward Catalog

**What it shows:** Browse available rewards and their point requirements.

![Reward Catalog](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Reward_Catalog-Page.png)

[🔗 Open Full-Resolution Reward Catalog](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Reward_Catalog-Page.png)

### 08. Reward Approved

**What it shows:** View the status of an approved reward request.

![Reward Approved](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Customer_Reward_Aproved.png)

[🔗 Open Full-Resolution Reward Approved](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Customer_Reward_Aproved.png)

### 09. Invalid Product Code

**What it shows:** Error message for an invalid or already-used code.

![Invalid Product Code](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Wrong-Code.png)

[🔗 Open Full-Resolution Invalid Code](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Wrong-Code.png)

---

## 🛡️ Admin Experience

### 10. Admin Dashboard

**What it shows:** Factory-owner overview and key statistics.

![Admin Dashboard](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Admin-Dashboard.png)

[🔗 Open Full-Resolution Admin Dashboard](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Admin-Dashboard.png)

### 11. All Customers

**What it shows:** View registered customers.

![All Customers](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/All_Customers.png)

[🔗 Open Full-Resolution All Customers](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/All_Customers.png)

### 12. Product Management

**What it shows:** Manage products and reward-point settings.

![Product Management](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Product_Management-Page.png)

[🔗 Open Full-Resolution Product Management](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Product_Management-Page.png)

### 13. All Product Codes

**What it shows:** View generated product codes and their statuses.

![All Product Codes](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/All-Product-Codes.png)

[🔗 Open Full-Resolution Product Codes](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/All-Product-Codes.png)

### 14. Generate Product Codes

**What it shows:** Create unique reward codes linked to products.

![Generate Product Codes](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Generate_code-Page.png)

[🔗 Open Full-Resolution Generate Codes](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Generate_code-Page.png)

### 15. Manage Rewards

**What it shows:** Manage reward options and point costs.

![Manage Rewards](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Mnage_Reward-Page.png)

[🔗 Open Full-Resolution Manage Rewards](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Mnage_Reward-Page.png)

### 16. Reward Requests

**What it shows:** View pending and processed redemption requests.

![Reward Requests](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Reward-Request.png)

[🔗 Open Full-Resolution Reward Requests](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Reward-Request.png)

### 17. Point Transactions

**What it shows:** Inspect loyalty-point transaction records.

![Point Transactions](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Point_Trasiction.png)

[🔗 Open Full-Resolution Point Transactions](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Point_Trasiction.png)

### 18. Fraud Monitoring

**What it shows:** Review suspicious, duplicate, or invalid redemption attempts.

![Fraud Monitoring](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Reward-fraud-Monitoring.png)

[🔗 Open Full-Resolution Fraud Monitoring](https://raw.githubusercontent.com/SabihaGhumra317/Customer-Rewards/main/ScreenShots/Reward-fraud-Monitoring.png)
Filename accuracy: These URLs use the names visible in your folder screenshot and assume .png extensions. If an image does not appear, open the GitHub ScreenShots folder and replace only the filename/extension in that image URL with the exact uploaded filename (including capitalization). A plain hyperlink alone does not embed an image; ![alt text](image-url) does.

⚙️ Installation and Setup
Requirements
- Windows computer with WAMP Server installed
- Apache, MySQL, and PHP 8.x enabled
- PHP PDO MySQL extension
- Browser (Chrome, Edge, etc.)
Step 1 — Copy the Project
Extract or clone this repository and place the project files in:
C:\wamp64\www\customer_rewards\
Ensure index.php is directly inside customer_rewards, not in an extra nested folder.
Step 2 — Start WAMP
Open WAMP Server and make sure Apache and MySQL are running.
Step 3 — Import the Database
1. Open http://localhost/phpmyadmin/.
2. Select the Import tab.
3. Import the SQL file at database/customer_rewards.sql.
4. The script creates the customer_rewards_db database and initial example products and rewards.
Step 4 — Configure the Database (If Needed)
The application defaults to local WAMP-style database settings. If your WAMP setup differs, create config/local.php on your computer only:
<?php
return [
    'db_host' => '127.0.0.1',
    'db_name' => 'customer_rewards_db',
    'db_user' => 'root',
    'db_pass' => '',
    'base_url' => '/customer_rewards',
];
Do not upload config/local.php if it contains real credentials.
Step 5 — Create the Initial Admin
Open this local one-time setup URL:
http://localhost/customer_rewards/setup/create_admin.php
The setup creates the admin username sabiha. Choose the password in the local setup form; it will be hashed before being stored. The setup page is disabled after an admin already exists. Never commit the password to GitHub. Remove the setup directory before any public deployment.
Step 6 — Run the Application
Page	Local URL
Home	http://localhost/customer_rewards/
Login	http://localhost/customer_rewards/login.php
Registration	http://localhost/customer_rewards/register.php
Customer Dashboard	http://localhost/customer_rewards/customer/dashboard.php
Admin Dashboard	http://localhost/customer_rewards/admin/dashboard.php


The Admin Dashboard requires an authenticated admin session. Regular customers cannot access it.
🧪 Test the Reward System
The imported database includes the following example products:
SKU	Sample Product	Points per Valid Code
BOX100	Everyday Essentials Box	50
BOX200	Premium Care Box	100
BOX300	Family Value Pack	150


SKUs are not claim codes. To test code claiming:
1. Log in as Admin.
2. Open Generate Codes, select an example product, and generate one or more product codes.
3. Copy one newly generated code.
4. Log out and sign in as a Customer.
5. Enter the code in Claim Code to receive points.
6. Enter the same code again to verify that a duplicate claim is rejected.
7. Claim additional different valid codes to accumulate points.
8. Visit the reward catalog, request a reward, and use the Admin panel to review the request.
Example reward options seeded into the database include Discount Voucher (200 points), Shopping Coupon (350 points), and Gift Hamper (500 points). These are redemption requests, not automatically applied e-commerce checkout discounts.
🔒 Security
- Customer and admin role checks on protected pages
- Server-side password hashing and verification
- PHP sessions for logged-in users
- Server-side validation and PDO prepared statements
- CSRF protection for state-changing forms
- Single-use product codes and transactional point updates
- Logging of invalid or reused code attempts
- Admin-controlled redemption status
📁 Project Structure
customer_rewards/
├── admin/                 # Dashboard, products, codes, rewards, customers, reports
├── assets/
│   ├── css/               # Application stylesheet
│   └── js/                # Plain JavaScript
├── config/                # Configuration and database connection
├── customer/              # Customer dashboard, code claiming, rewards, history
├── database/
│   └── customer_rewards.sql
├── includes/              # Shared PHP logic and page layout
├── setup/                 # One-time local admin creation
├── tests/
│   └── TEST_PLAN.md
├── ScreenShots/             # Screenshots uploaded to GitHub
├── index.php
├── login.php
├── register.php
├── logout.php
├── README.md
├── ASSUMPTIONS.md
├── ARCHITECTURE.md
├── AI_LOG.md
├── .env.example
└── .gitignore
📚 Assignment Documentation
File	Purpose
[`README.md`](README.md)	Project overview, setup, features, screenshots, and usage
[`ASSUMPTIONS.md`](ASSUMPTIONS.md)	Requirements clarified through documented assumptions
[`ARCHITECTURE.md`](ARCHITECTURE.md)	Technology choices, system design, data model, and diagram
[`AI_LOG.md`](AI_LOG.md)	Key AI interactions, identified mistakes, corrections, and verification notes
[`tests/TEST_PLAN.md`](tests/TEST_PLAN.md)	Manual test scenarios and recorded results
.env.example	Example configuration values without actual secrets


Assignment Requirements Covered
- Proof of purchase: A customer must possess a unique code intended to be found inside a purchased product box.
- Fraud prevention: Product codes may be claimed only once; invalid and duplicate attempts are tracked.
- Factory owner monitoring: Admin pages show products, customers, claims, transactions, rewards, and redemption requests.
- AI-assisted development: AI_LOG.md documents real interactions and correction cases; testing and commit evidence must be based on actual work.
Keep a meaningful Git commit history. Uploading the entire finished project in only one commit does not demonstrate the development process required by the assignment.

⚠️ Limitations
- No online shopping cart, payment gateway, or built-in shoe purchasing workflow.
- Purchase is inferred from possession of a reward code; the app does not validate a store receipt.
- Vouchers and gifts are approved/fulfilled through a separate manual process.
- The app is intended for WAMP localhost testing. No publicly hosted live demo is provided here.
BoxRewards — Customer Loyalty Rewards System | MCA Assignment 2
