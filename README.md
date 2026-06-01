# 🏦 Smart Bank App – Core Banking System (CBS)

**Smart Bank App** is a simplified Core Banking System (CBS) developed using PHP, MySQL, HTML, CSS, and JavaScript. The system demonstrates how banking operations are managed in a centralized environment, including customer management, account handling, transactions, authentication, and audit logging.

## Features
- **Customer Management:** Add new customers and view customer records.
- **Account Management:** Create bank accounts and view account details.
- **Transactions:** Deposit money, withdraw money, and transfer funds between accounts.
- **Authentication:** Secure admin login system with access control.
- **Audit Logs:** Track operations and maintain transaction integrity.

## Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |

## Technologies Used
- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP Server

## How to Run
1. Install XAMPP.
2. Copy the project folder to `C:\xampp\htdocs\`.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Import the database using phpMyAdmin.
5. Open `http://localhost/cbs-project/` in your browser.

## Transaction Control (TCL)
This project demonstrates:
- ✅ **COMMIT** – Save transactions permanently.
- 🔄 **ROLLBACK** – Undo transactions when an error occurs.
- 📌 **SAVEPOINT** – Create checkpoints for partial rollbacks.

These features help ensure data consistency, reliability, and secure transaction processing within the banking system.
