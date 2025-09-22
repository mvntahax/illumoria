# Illumoria

A modern **PHP + MySQL based e-commerce web app** designed as a simple online shopping platform.  
This project includes **user authentication**, **product browsing**, and an **admin dashboard** for managing products, users and orders.

![demo1](demo1.gif)

![demo2](demo2.gif)

Live Project: [https://illumoria.ct.ws](https://illumoria.ct.ws)

## Features

### User Features
- **Authentication** – Secure registration & login with password hashing  
- **Email notifications** – Users receive confirmation emails on **sign-up** and **checkout**  
- **Product browsing** – Filter products by categories & subcategories  
- **Product details** – View detailed product descriptions before purchase  
- **Shopping cart** – Add, update, or remove items in the cart before checkout  
- **Checkout process** – Place orders with automatic email confirmation  
- **Order history** – View past orders and track product delivery status  

### Admin Features
- **Role-based dashboard** – Manage the entire shop through a secure admin panel  
- **CRUD Operations**  
  - Categories & Subcategories  
  - Products  
  - Users  
  - Orders  
- **Reports & analytics** – View detailed reports of **top clients** and **top products**  
- **Profile management** – Update admin account details  
- **Settings management** – Configure system settings (SMTP, etc.)  
- **Database management** – Backup and restore the database directly from the panel  

## Tech Stack

- **Core PHP**  
- **MySQL**  
- **Tailwind CSS**  
- **Vanilla JavaScript**  

## Getting Started

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/illumoria.git
   cd illumoria
   ```

2. **Setup the database**

   * Import `database.sql` into your MySQL server.
   * Update database credentials inside `backend/db.php` (or your `.env` file).

3. **Run locally**

   * Place the project in your local server directory (e.g. `htdocs` for XAMPP).
   * Visit [http://localhost/illumoria](http://localhost/illumoria) in your browser.

## Contributing

Contributions are welcome!
Feel free to **fork** this repo, create a new branch, and submit a **pull request** with your improvements.

## License

This project is licensed under the **MIT License**.
You are free to use, modify, and distribute it.

## Author

Built with 💙 by [@mvntahax](https://github.com/mvntahax)
