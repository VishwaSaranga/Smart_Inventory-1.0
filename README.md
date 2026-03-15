![Project Banner](assets/img/Horizon_Retail_Cover.png)

# Horizon Retail - Smart Inventory System

A simple, but powerful inventory and order management system built using PHP, MySQL, and Python. This platform is designed to streamline supply chains, eliminate stockouts, and provide professional tier analytics directly from a natively integrated Python backend engine.

## Academic Project Details

This system was created for the **On-Premises to Cloud Migration (Using AWS)** assignment in our 4th year 1st semester **Cloud Computing (IT32033)** module.

### About Me
**W.V.S. Dissanayaka** | ITBNM-2211-0124  
*BIT (Hons) in Networking and Mobile Computing*  
*Faculty of IT, Horizon Campus, Malabe.*

---

## 🛠️ Tech Stack

The system leverages a modern web stack combined with a dedicated Python analytics layer to ensure high performance and data integrity:

*   **Frontend**: 
    *   **HTML5 / CSS3**: Custom glassmorphism-styled UI with modern CSS variables.
    *   **Bootstrap**: Utilized for responsive grid layouts and robust component structures.
    *   **Phosphor Icons**: Native vector-based iconography for a premium visual feel.
*   **Backend**: 
    *   **PHP 8.2.12**: Core server-side logic for routing, session management, and CRUD operations.
    *   **Python 3.12.7**: Specialized data engine for analytics and report generation (`mysql-connector-python`).
*   **Database**: 
    *   **MySQL**: Relational storage using cascading constraints for strict data integrity (InnoDB).

## 🚀 Key Features (Core Implementation)

This project showcases several advanced implementation patterns that distinguish it from a basic CRUD application:

*   **Premium Interactive UI**: A dynamic, glassmorphism-styled dashboard featuring micro-animations and a theme-switching ready architecture.
*   **Role-Based Access Control (RBAC)**: Secure multi-user environment where only `super_admin` users possess the clearance to register new staff or manage global system users.
*   **Live Stock Validation Engine**: A sophisticated order processing algorithm that prevents over-ordering by cross-referencing live inventory levels before confirming any transaction.
*   **Automated Stock Restoration**: Intelligent logic that automatically replenishes inventory counts if an order is deleted or cancelled, preventing data discrepancies.
*   **Hybrid Analytics Engine**: A cross-language integration where PHP securely invokes a Python sub-process to perform deep data analysis and return structured sets for professional reporting.

## 🧩 System Architecture & Modules

The project is structured following a modular design pattern to separate concerns and improve scalability:

*   **`auth/` (Authentication Hub)**: Manages secure login/logout workflows and session security layers.
*   **`orders/` (Transaction Engine)**: Handles the complete lifecycle of customer orders, including automated math calculations and inventory syncing.
*   **`products/` (Inventory Hub)**: Provides comprehensive CRUD capabilities for stock, including image processing and file handling for product snapshots.
*   **`users/` (Staff Administration)**: Restricted module for managing organizational structure and user privileges.
*   **`includes/` (Component Library)**: Centralized repository for shared UI elements (Header, Sidebar) and the Singleton database connection handler.
*   **Integration Layer**:
    *   **`report_engine.py`**: The independent data processor.
    *   **`view_report.php`**: The presentation bridge that parses Python output into beautiful, dynamic HTML visualizations.

## 🛠 Setup & Installation

### 1. Database Configuration
1. Ensure your local server environment (e.g., XAMPP, WAMP) is running with Apache and MySQL active.
2. Open phpMyAdmin (or your preferred SQL tool) and execute the `smart_inventory.sql` script to properly build the database and insert the baseline testing data.

### 2. Administrator Access
A default super administrator account is instantly created by the SQL initialization:
*   **Email (Username)**: `admin@horizonretail.com`
*   **Password**: `15155`

### 3. Application Dependencies
Ensure your local `htdocs` or `www` folder directly holds this project.
Install the necessary backend Python database modules required by the Analytics Engine:
```bash
pip install -r requirements.txt
```

### 4. Running the System
1. Open your browser and navigate to the project directory: e.g., `http://localhost/SmartInventory/home.php`
2. Sign in utilizing the credentials provided above.
3. Access the 'View Reports' feature or navigate to 'Manage Orders' to securely explore the dynamic functionalities!
