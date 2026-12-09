
# HOPEFUND – SYSTEM TESTING PLAN

## 1. Introduction

The purpose of this testing plan is to verify that the HopeFund Online Charity Fundraising System works correctly, handles invalid inputs, performs database operations properly and protects information from unauthorized access.

The testing process focuses on the main system functionalities, including user registration, login, campaign management, donations, contact messages and security.

## 2. Testing Objectives

The main objectives of testing are:

- Verify that users can register and log in successfully.
- Ensure that users access only the functions allowed by their roles.
- Verify that campaigns can be created, viewed, updated and deleted.
- Test donation processing and donation history.
- Verify that database operations work correctly.
- Check input validation and error handling.
- Test security features such as password hashing, prepared statements and CSRF protection.
- Ensure that existing functionalities continue working after system modifications.

## 3. Test Cases

The following test cases are designed to verify the main functionalities of the HopeFund system.

| Test ID | Feature | Test Action / Input | Expected Result | Actual Result | Status | Evidence |
|---|---|---|---|---|---|---|
| TC01 | User Registration | Register using valid details. | Account is created successfully. | To be recorded | Pending | Screenshot |
| TC02 | User Registration | Register using an existing email address. | Registration is rejected with an error message. | To be recorded | Pending | Screenshot |
| TC03 | Login | Enter a valid email and password. | User logs in and is redirected according to their role. | To be recorded | Pending | Screenshot |
| TC04 | Login | Enter an incorrect password. | Login is rejected with an error message. | To be recorded | Pending | Screenshot |
| TC05 | Authorization | A donor attempts to access the admin dashboard. | Access is denied or the user is redirected. | To be recorded | Pending | Screenshot |
| TC06 | Campaign Viewing | Open the campaigns page. | Approved campaigns are displayed. | To be recorded | Pending | Screenshot |
| TC07 | Campaign Creation | Charity submits valid campaign details. | Campaign is saved with pending status. | To be recorded | Pending | Screenshot |
| TC08 | Campaign Approval | Admin approves a pending campaign. | Campaign status changes to approved. | To be recorded | Pending | Screenshot |
| TC09 | Campaign Management | Admin edits an existing campaign. | Campaign information is updated successfully. | To be recorded | Pending | Screenshot |
| TC10 | Campaign Management | Admin deletes an eligible campaign. | Campaign is deleted successfully. | To be recorded | Pending | Screenshot |
| TC11 | Donation | Donor submits a valid donation. | Donation is recorded successfully. | To be recorded | Pending | Screenshot |
| TC12 | Donation Validation | Submit an amount below the minimum allowed amount. | Donation is rejected with an error message. | To be recorded | Pending | Screenshot |
| TC13 | Donation History | Donor opens donation history. | Only that donor's donation records are displayed. | To be recorded | Pending | Screenshot |
| TC14 | Campaign Updates | Charity publishes a valid campaign update. | Update is saved and displayed. | To be recorded | Pending | Screenshot |
| TC15 | Contact Form | Visitor submits valid contact information. | Contact message is saved successfully. | To be recorded | Pending | Screenshot |
| TC16 | Input Validation | Submit invalid email information. | Invalid input is rejected. | To be recorded | Pending | Screenshot |
| TC17 | Logout | User clicks the logout button. | Session ends and protected pages require login. | To be recorded | Pending | Screenshot |
| TC18 | CSRF Protection | Submit a form with an invalid or missing CSRF token. | Request is rejected with a security error. | To be recorded | Pending | Screenshot |
| TC19 | Authentication | Attempt to access a protected page without logging in. | User is redirected to the login page or access is denied. | To be recorded | Pending | Screenshot |
| TC20 | Server-Side Validation | Submit invalid or unexpected form data. | Server rejects invalid data and displays an appropriate error. | To be recorded | Pending | Screenshot |

### 3.1 Test Result Status

The following status descriptions are used when recording test results:

- **Pass:** The actual result matches the expected result.
- **Fail:** The actual result does not match the expected result.
- **Pending:** The test has not yet been performed.

## 4. Types of Testing

### 4.1 Unit Testing

Unit testing checks individual functions and components separately to ensure that they work correctly.

Examples:
- Testing user input validation.
- Testing password verification.
- Testing PHP functions.
- Testing JavaScript form validation.

### 4.2 Integration Testing

Integration testing checks whether different parts of the system work together correctly.

Examples:
- Checking communication between PHP pages and the MySQL database.
- Testing user registration and database insertion.
- Testing donation processing and campaign updates.
- Testing the contact form using Fetch API and JSON responses.

### 4.3 System Testing

System testing evaluates the complete HopeFund application to ensure that all major functionalities work together as expected.

Examples:
- Registering and logging in as different users.
- Creating and managing campaigns.
- Making donations.
- Viewing donation history.
- Sending contact messages.

### 4.4 Security Testing

Security testing checks whether the system protects user information and prevents unauthorized activities.

Examples:
- Verifying password hashing.
- Checking prepared statements to prevent SQL injection.
- Testing protection against Cross-Site Scripting (XSS).
- Checking Cross-Site Request Forgery (CSRF) protection.
- Verifying role-based access control.
- Checking server-side input validation.

### 4.5 Regression Testing

Regression testing ensures that previously working features continue to function correctly after changes or improvements are made to the system.

Examples:
- Checking that login still works after modifying registration.
- Checking that campaign viewing works after updating campaign management.
- Checking that donations still work after database modifications.
- Checking that the contact form continues working after JavaScript changes.

## 5. Testing Conclusion

The testing plan covers the major functionalities and security requirements of the HopeFund Online Charity Fundraising System. It provides a structured approach to checking whether the application works correctly, handles invalid inputs and protects user information.

Each test case should be executed, and its actual result, status and supporting evidence should be recorded. Any failed test should be corrected and tested again before the final submission.

