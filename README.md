# 🚀 Momentum - Personal Productivity Suite

**Momentum** is a modern, stylish, PHP-based personal productivity tool that allows you to manage your tasks, projects, and notes from a single place.

![Momentum Banner](https://via.placeholder.com/1000x400?text=Momentum+Project+Preview)

## ✨ Features

- **📋 Advanced Task Management:** Add, edit, prioritize, and assign due dates to your tasks.
- **📊 Task Board (Kanban-Style):** Visually manage your workflow using **Drag & Drop** across "To Do", "In Progress", and "Done" columns.
- **🍅 Focus Mode (Pomodoro):** Boost your efficiency by splitting your work sessions with the integrated timer.
- **📂 Project System:** Categorize your tasks into different projects and assign custom colors to each.
- **📝 Quick Notes:** Create colorful, virtual sticky notes so you never lose an idea.
- **🌍 Multi-Language Support:** Switch between English and Turkish with a single click.
- **🎨 Modern Interface:** Eye-friendly "Glassmorphism" design, smooth animations, and a fully responsive layout.

## 🛠 Technologies Used

This project was developed using core web technologies without relying on heavy frameworks ("Native"):

*   **Backend:** PHP 8.x (PDO Connection, Secure Queries)
*   **Database:** MySQL (Relational Table Structure)
*   **Frontend:** HTML5, CSS3 (Flexbox/Grid, Custom Animations), JavaScript (AJAX, DOM Manipulation)
*   **Server:** Apache (Tested on XAMPP)

## 🚀 Installation Steps

Follow these steps to run the project on your local machine:

1.  **Download the Project:**
    Download the files as `.zip` or clone via terminal:
    ```bash
    git clone https://github.com/EmrE-DGN/momentum.git
    ```

2.  **Move Files:**
    Move the downloaded folder to your local server's root directory (e.g., `C:\xampp\htdocs\momentum`).

3.  **Setup Database:**
    *   Go to `phpMyAdmin`.
    *   Create a new database named `momentum` (If the SQL file contains the create command, this might be handled automatically).
    *   Import the `momentum.sql` file located in the project root directory.

4.  **Connection Settings:**
    Open `includes/config.php` with a text editor and update the database credentials (username, password) according to your local server setup.

5.  **Run:**
    Open your browser and navigate to `http://localhost/momentum`.

## 📸 Screenshots

| Dashboard | Task Board |
|-----------|------------|
| ![Dashboard](https://via.placeholder.com/400x200?text=Dashboard) | ![Board](https://via.placeholder.com/400x200?text=Task+Board) |

## 👤 Developer

This project was developed by **Emre Doğan**.

*   💻 GitHub: [@EmrE-DGN](https://github.com/EmrE-DGN)

---
*Don't forget to star the repo! ⭐*
