
Develop a complete Apartment Maintenance Management Web Application using:

* Core PHP (No framework)
* MySQL Database
* Bootstrap 5 Admin Dashboard
* HTML5
* CSS3
* JavaScript
* jQuery
* AJAX where needed

The application must be modular, scalable, mobile responsive and production ready.

==================================================
PROJECT PURPOSE
===============

This application will manage apartment maintenance funds, collections, expenses, dues, balances, reports and flat-wise accounting.

The apartment has multiple flats.

Each flat contributes a monthly maintenance fund.

Some flats:

* pay fully
* pay partially
* do not pay
* pay late
* only agree to share selective expenses

The system must accurately calculate:

* total expected fund
* total received
* pending dues
* flat-wise balance
* expense share
* yearly and monthly summaries

==================================================
TECH STACK
==========

Backend:

* Core PHP 8+
* MySQLi connection, No PDO
* MVC-like folder structure without framework

Frontend:

* Bootstrap 5
* Responsive admin dashboard
* Font Awesome icons
* DataTables
* Chart.js

Database:

* MySQL

==================================================
PROJECT STRUCTURE
=================

Create proper folder structure:

/config
/includes
/modules
/assets
/assets/css
/assets/js
/assets/images
/uploads
/templates
/database
/reports

Use reusable header, sidebar, footer and navbar includes.

==================================================
AUTHENTICATION SYSTEM
=====================

Create:

* Login
* Logout
* Session management
* Password hashing
* Forgot password structure

Roles:

1. Super Admin only


==================================================
MODULES REQUIRED
================

==================================================

1. DASHBOARD
   ==================================================

Dashboard must show:

* Total Flats
* Active Flats
* Monthly Expected Collection
* Total Collection
* Total Due
* Total Expenses
* Current Fund Balance

Charts:

* Monthly Collection Chart
* Monthly Expense Chart
* Yearly Summary Chart
* Due vs Paid Chart

Latest Activities:

* Recent Payments
* Recent Expenses
* New Flats Added

==================================================
2. FLAT MANAGEMENT
==================

Features:

* Add Flat
* Edit Flat
* Delete Flat
* Flat Status Active/Inactive
* Owner Name
* Mobile Number
* Email
* Address
* Monthly Maintenance Amount
* Joining Date
* Notes

Support:

* Multiple buildings
* Multiple floors
* Flat categories

==================================================
3. MAINTENANCE COLLECTION
=========================

Features:

* Add payment
* Partial payment support
* Advance payment support
* Multi-month payment support
* Payment modes:

  * Cash
  * UPI
  * Bank
  * Cheque

Fields:

* Receipt Number
* Date
* Flat Number
* Month
* Year
* Amount Paid
* Payment Mode
* Remarks

Auto generate receipt number.

Generate printable receipt.

==================================================
4. EXPENSE MANAGEMENT
=====================

Features:

* Add Expense
* Edit Expense
* Delete Expense

Fields:

* Expense Date
* Expense Category
* Description
* Amount
* Shared Type

Expense sharing options:

1. Share among all active flats
2. Share among selected flats only

Examples:

* Lift repair shared among all flats
* Specific pipeline repair shared among selected flats

Expense Categories:

* Electricity
* Water
* Cleaning
* Security
* Lift
* Repair
* Generator
* Miscellaneous

==================================================
5. EXPENSE SHARE CALCULATION
============================

System must automatically calculate:

Per Flat Share Formula:

If shared among all flats:

\text{Per Flat Expense Share} = \frac{\text{Expense Amount}}{\text{Total Eligible Flats}}

If shared among selected flats:

\text{Per Flat Share} = \frac{\text{Expense Amount}}{\text{Selected Flat Count}}

==================================================
6. DUE CALCULATION SYSTEM
=========================

Automatically calculate:

Expected Amount:

\text{Expected Fund} = \text{Monthly Fund} \times \text{Total Months}

Due Amount:

\text{Due Amount} = \text{Expected Fund} - \text{Total Paid}

Balance:

\text{Flat Balance} = \text{Total Paid} - \text{Expense Share}

==================================================
7. REPORTS MODULE
=================

Create detailed reports:

* Monthly Collection Report
* Monthly Expense Report
* Yearly Report
* Flat-wise Ledger
* Due Report
* Expense Share Report
* Collection vs Expense Report
* Balance Sheet Style Summary

Export:

* CSV


==================================================
8. SEARCH & FILTER
==================

Provide advanced filters:

* Month
* Year
* Flat
* Building
* Expense Category
* Payment Mode
* Due Status

==================================================
9. DATA TABLES
==============

Use DataTables with:

* pagination
* sorting
* search
* export buttons
* responsive layout

==================================================
10. UI/UX REQUIREMENTS
======================

Design:

* Clean professional admin panel
* Brown/gold theme using color #7c4a33
* Soft background colors
* Responsive mobile design
* Sticky sidebar
* Dashboard cards
* Animated counters
* Bootstrap modals

Add:

* Toast notifications
* Form validation
* Confirmation dialogs

==================================================
11. DATABASE DESIGN
===================

Create complete normalized MySQL database schema.

Required tables:

* admins
* flats
* buildings
* floors
* maintenance_payments
* expenses
* expense_categories
* expense_shares
* payment_receipts
* settings
* activity_logs

Add:

* proper foreign keys
* indexing
* timestamps

==================================================
12. SETTINGS MODULE
===================

Create settings for:

* Monthly fund amount
* Financial year
* Currency
* Receipt prefix
* Theme settings

14. CODE QUALITY
================

Requirements:

* Well commented code
* Reusable functions
* Modular architecture
* Separate CSS and JS
* Clean Bootstrap UI
* SEO-friendly structure
* Optimized queries

==================================================
15. FINAL OUTPUT REQUIRED
=========================

Generate:

1. Full database SQL
2. Complete folder structure
3. All PHP pages
4. CSS files
5. JS files
6. Bootstrap dashboard
7. CRUD operations
8. Authentication system
9. Reports
10. Responsive UI
11. Installation instructions

==================================================
16. IMPORTANT DEVELOPMENT RULES
===============================

* Develop module by module
* First create database schema
* Then authentication
* Then layout structure
* Then CRUD modules
* Then calculations
* Then reports
* Then dashboard

Before generating code:

* review all existing files
* maintain code consistency
* avoid duplicate functions
* maintain reusable structure

Always provide:

* complete code
* full file path
* revised full file when updating

Do not provide partial snippets unless specifically requested.

The application should be deployable on:

* Apache shared hosting
* cPanel hosting
* XAMPP localhost

End goal:
A professional apartment maintenance accounting and fund management software similar to a lightweight ERP system.
