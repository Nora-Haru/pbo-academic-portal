```markdown
# 🎓 PBO Academic Portal - PHP Object-Oriented Programming

An interactive academic portal built with **Native PHP** to demonstrate the implementation of Object-Oriented Programming (OOP) concepts, ranging from the fundamentals to a complete Model-View-Controller (MVC) architecture.

This project serves not only to fulfill coursework assignments but also acts as an educational sandbox. It features an integrated *One Dark Pro* style Syntax Highlighter and a split-layout architecture for real-time code analysis and execution.

## 🚀 Training Modules

This repository covers 14 comprehensive learning modules:

* **Module 01:** Class & Object (Instantiation & State Management)
* **Module 02:** Encapsulation (The Pillar of Data Hiding)
* **Module 03:** Constructor & Destructor (Object Lifecycle)
* **Module 04:** Inheritance (Code Reusability)
* **Module 05:** Polymorphism (Dynamic Binding & Interfaces)
* **Module 06:** Abstraction (Strict Contracts)
* **Module 07:** The `this` and `parent` Keywords (Scope Resolution)
* **Module 08:** Database CRUD (Prepared Statements using PDO)
* **Module 09:** Static Properties & Constants (Global Scope)
* **Module 10:** Final Keyword & Method Chaining
* **Module 11:** Namespaces & Autoloading (PSR-4 Concepts)
* **Module 12:** Exception Handling (Error Control via Try-Catch)
* **Module 13:** Refactoring (Single Responsibility Principle)
* **Module 14:** MVC Architecture Implementation (Model-View-Controller)

## 🛠️ Tech Stack & Key Features

* **Backend:** PHP 8.x (Pure Native PHP without frameworks)
* **Database:** MySQL (Secure connection using **PDO**)
* **Frontend:** HTML5, Modern CSS3 (CSS Grid & Flexbox)
* **Iconography:** Font Awesome 6
* **Security Measures:** Password Hashing (`PASSWORD_BCRYPT`), SQL Injection Prevention (`bindParam`), XSS Protection (`htmlspecialchars`).
* **Special Features:** Custom PHP Tokenizer Syntax Highlighter, Dynamic Autoloading, Session-based Authentication.

## ⚙️ Installation Guide (Local Development)

To run this project on your local machine (using XAMPP, Laragon, etc.), follow these steps:

1. **Clone the Repository:**
   ```bash
   git clone [https://github.com/Nora-Haru/pbo-academic-portal.git](https://github.com/Nora-Haru/pbo-academic-portal.git)

```

2. **Move to the Root Directory:**
Place the cloned project folder into your `htdocs` (XAMPP) or `www` (Laragon) directory.
3. **Database Configuration (For Module 8 and beyond):**
* Open phpMyAdmin or your preferred database manager.
* Create a new database named `pbo_akademik`.
* Import the `database.sql` file (if available) or manually run the SQL queries to create the `users` and `buku` tables as instructed in Module 8.
* Update the connection credentials (username & password) inside the `Session/P8/config/Database.php` file if necessary.


4. **Launch the Application:**
Open your browser and navigate to: `http://localhost/your-project-folder-name/index.php`

## 📂 Main Directory Structure

```text
├── UI/                   # Static pages for the portal's home interface (home.html)
├── Session/              # Main directory for all modules
│   ├── P1/ ...           # Source code for each session (Modules 1-14)
│   ├── P8/               # Practical implementation of CRUD & Auth
│   │   ├── auth/         # Login, Register, Logout logic
│   │   ├── classes/      # Model classes (User.php, Buku.php)
│   │   ├── config/       # PDO Database wrapper
│   │   └── index.php     # Protected Dashboard Route
│   └── P14/              # Pure MVC Implementation
│       ├── App/          # Contains Controllers and Models
│       └── index.php     # Entry point & Autoloader View
├── style.css             # Global stylesheet (Main UI Design)
└── index.php             # Master Dashboard (Iframe portal wrapper)

```

## 👨‍💻 Author

**Nur Falah Ramadan**

* Informatics Education (Pendidikan Informatika)
* STKIP PGRI Pacitan

---

*Built with dedication to understanding software architecture from its roots.*

```

```