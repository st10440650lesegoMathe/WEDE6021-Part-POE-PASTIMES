WEDE6021-Part-POE-PASTIMES
- 

Name & Surname 
-

Lesego Mathe ST10440650
Thapelo Khoza ST10442543


Overview
-
Platform for South African streetwear. It includes both a customer storefront and an admin dashboard to manage inventory, orders, and users.

Security & Implementation Details
-

Role-Based Access Control (RBAC): Restricts administrative scripts (admin_login.php) strictly to users with the assigned Admin role in the database.

Data Persistence: Sessions handle user states securely across pages to prevent unauthorized access to the checkout or admin sections.

Input Validation: Form data is sanitized to ensure valid transactions and image file uploads.
Features

 Customer Storefront
 -
Account Management: Users can register and log in to update personal details or view their order history.

Shopping Workflow: Customers can browse the curated streetwear collection, view product prices in ZAR, add items to a shopping cart, and check out.

Responsive Design: The frontend layout is optimized to look clean and professional on both mobile devices and desktop screens.

Administrator Dashboard (Control Unit)
-
Telemetry: View real-time business metrics including Total Inventory, Active Orders, and Revenue. It also includes a live status indicator to check connection status.

Inventory Management: Audit stock levels, add new products with images and prices, or edit existing items.

Fulfillment & Logistics: Track incoming customer orders, generate itemized shipping manifests with one click, and print physical packing slips.

User Auditing: View and manage the customer directory and registration dates.


Technical Stack & Architecture
-

Backend Language: PHP 8.x (Object-Oriented approaches for clean code separation)

Database: MariaDB / MySQL (Hosted locally using WAMP/XAMPP server stacks)

Frontend: HTML5, CSS3, Bootstrap 5 (For rapid layout deployment)

Typography & Styling: Inter font family with high-contrast UI accents

Version Control: Git & GitHub for repository tracking and collaboration



