## 🚀 AuthPage: A Beginner's PHP Authentication Project

This project is a simple, beginner-friendly authentication system featuring **Login** and **Sign Up** pages, built using fundamental web technologies.

-----

### 🌟 Project Focus & Goal

This application served as my **first PHP project**, created specifically to explore and learn basic concepts of backend development and user authentication.

The primary goals of this project were to understand:

  * **Basic PHP Logic:** Writing simple scripts and understanding server-side execution.
  * **Form Handling:** How to securely process data submitted from HTML forms (`$_POST`).
  * **Simple User Authentication:** Implementing a rudimentary system to register a new user and log an existing user in.
  * **Database Interaction:** Connecting PHP to a database (e.g., MySQL via $mysqli$) for storing user credentials.

-----

### 💻 Technology Stack

  * **Frontend:**
      * **HTML5:** Structure of the pages and forms.
      * **CSS3:** Styling and layout for a clean, user-friendly interface.
  * **Backend:**
      * **PHP:** Handling form submissions, running server-side logic, and managing authentication state.
  * **Database:**
      * **MySQL/MariaDB:** Used to store user data (e.g., username/email and hashed password).

-----

### 🔑 Features

  * **User Registration (Sign Up):** Allows new users to create an account by submitting necessary credentials (e.g., first name, email, password).
  * **User Login (Sign In):** Authenticates existing users against the stored database records.
  * **Basic Form Validation:** Simple checks to ensure required fields are not empty.

-----

### 🏃 Getting Started

To run this project locally, you will need a local server environment (like **XAMPP**, **WAMP**, or **Laragon**) that includes PHP and MySQL.

1.  **Clone the Repository:**
    ```bash
    git clone [your-repo-link-here]
    ```
2.  **Database Setup:**
      * Create a database (e.g., `test-db`).
      * Execute the necessary SQL to create the `users` table (as shown in the accompanying PHP script for database initialization).
3.  **Configuration:**
      * Update the database connection details (`$host`, `$user`, `$password`, `$database`) in the main PHP files to match your local setup.
4.  **Run:**
      * Place the project files in your web server's root directory (e.g., `htdocs` for XAMPP).
      * Navigate to the project directory in your browser (e.g., `http://localhost/authpage/`).

-----

### 💡 Future Improvements

  * Implement **password hashing** (e.g., `password_hash()`) instead of plain text storage for security.
  * Use **prepared statements** for all database queries to prevent SQL injection.
  * Add session management for a secure logout function.
  * Improve form validation on both the client-side (JavaScript) and server-side (PHP).