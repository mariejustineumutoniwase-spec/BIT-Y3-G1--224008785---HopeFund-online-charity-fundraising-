
# HopeFund – Online Charity Fundraising System

## 1. Project Description

HopeFund is an online charity fundraising platform developed to connect donors with charitable organizations. It allows charities to create fundraising campaigns and donors to contribute funds to campaigns.

The system also provides an administrator with tools to manage users, charities, campaigns, donations and contact messages.

## 2. Project Objectives

- To provide an online platform for charity fundraising.
- To allow donors to contribute to approved campaigns.
- To enable charities to create and manage fundraising campaigns.
- To allow administrators to monitor and manage platform activities.
- To improve transparency in fundraising activities.

## 3. Technologies Used

- HTML – Web page structure.
- CSS – Website styling and responsive design.
- JavaScript – Client-side interactions and validation.
- PHP – Server-side processing.
- MySQL/MariaDB – Database management.
- PDO – Secure database connections and prepared statements.
- XAMPP – Local development environment.

## 4. System Requirements

- Windows operating system.
- XAMPP.
- PHP 8.2 or compatible version.
- MySQL or MariaDB.
- Web browser.
- Code editor such as Visual Studio Code.

## 5. Project Structure

```text
online_charity_fundraising5/
│
├── config/
│   ├── database.php
│   └── schema.sql
│
├── php/
│   ├── login.php
│   ├── register.php
│   ├── process-donation.php
│   ├── admin_dashboard.php
│   ├── donor_dashboard.php
│   └── charity_dashboard.php
│
├── public/
│   ├── login.html
│   ├── campaigns.php
│   ├── campaign-details.php
│   ├── contact.php
│   └── about.php
│
├── css/
├── js/
└── README.md
```

Note: This is a simplified project structure. The actual folders may contain additional files.

## 6. Database Configuration

The project uses a MySQL/MariaDB database named:

`online_charity_fundraising`

The database contains the following tables:

1. users
2. charities
3. campaigns
4. campaign_updates
5. donations
6. contact_messages

Database connection settings are configured in:

`config/database.php`

The application uses PDO to connect to the database and execute prepared SQL statements.

## 7. Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into:

   `C:\xampp\htdocs\`

4. Open phpMyAdmin.
5. Select the existing `online_charity_fundraising` database.
6. Ensure the required tables exist.
7. Configure the database connection in `config/database.php`.
8. Open your browser.
9. Visit:

   `http://localhost/online_charity_fundraising5/public/login.html`

Do not import schema.sql over an existing populated database.

## 8. System Users and Roles

### Administrator
- Manages users.
- Manages charities.
- Approves or rejects campaigns.
- Views donations.
- Views contact messages.
- Generates reports.

### Charity
- Creates fundraising campaigns.
- Views its campaigns.
- Views donations received.
- Publishes campaign updates.
- Generates charity reports.

### Donor
- Views approved campaigns.
- Makes donations.
- Views donation history.
- Views personal profile information.

## 9. Main System Features

- User registration and authentication.
- Role-based access control.
- Campaign creation and management.
- Campaign approval and rejection.
- Donation processing and history.
- Campaign updates.
- Contact message submission.
- Administrative dashboards.
- Reports and CSV export.
- Search and campaign filtering.

## 10. Security Features

The system uses:

- PHP sessions for authentication.
- Password hashing and password verification.
- PDO prepared statements.
- Server-side input validation.
- HTML output escaping using htmlspecialchars().
- Role-based authorization.
- CSRF protection on selected forms.
- Database transactions during donation processing.

Further security testing is required before production deployment.

## 11. Donation Processing

HopeFund records donations in its database and updates campaign fundraising totals.

The current donation feature is a demonstration of donation recording. It does not process real online payments through a payment gateway.

## 12. Testing

The system should be tested using:

- Valid and invalid login details.
- User registration.
- Role-based access restrictions.
- Campaign creation and approval.
- Donation processing.
- Donation history.
- Contact message submission.
- Database operations.
- Input validation and security checks.

A detailed testing plan should be provided separately.

## 13. Future Improvements

- Integration with secure online payment gateways.
- Email notifications.
- Advanced search and filtering.
- Improved reporting and analytics.
- Automated database backups.
- Additional security testing.

## 14. Conclusion

HopeFund provides an online platform for managing charity fundraising activities. It supports donors, charities and administrators through different system functionalities and uses PHP, MySQL, HTML, CSS and JavaScript to manage fundraising operations.
