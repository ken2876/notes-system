# Notes Management System

A simple, web-based note management application built with PHP and MySQL. Users can create, read, update, delete, and search their personal notes with a clean and intuitive interface.

## Features

- ✨ **User Authentication** - Secure registration and login system
- 📝 **Create Notes** - Add new notes with titles and content
- ✏️ **Edit Notes** - Modify existing notes anytime
- 🗑️ **Delete Notes** - Remove notes you no longer need
- 🔍 **Search Notes** - Find notes by keywords
- 🎨 **User Dashboard** - View all your notes in one place
- 🔐 **Secure Password Storage** - Passwords hashed with PHP's `password_hash()`

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB)
- XAMPP / Apache server
- Modern web browser

## Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/notes_management.git
   cd notes_management
   ```

2. **Create a `.env` file:**
   ```bash
   cp .env.example .env
   ```

3. **Configure database credentials in `.env`:**
   ```
   DB_HOST=localhost
   DB_USER=root
   DB_PASSWORD=
   DB_NAME=notes_management
   ```

4. **Create the database:**
   ```sql
   CREATE DATABASE notes_management;
   ```

5. **Import the database schema:**
   ```bash
   mysql -u root notes_management < schema.sql
   ```

6. **Place files in your web server directory:**
   - For XAMPP: `C:\xampp\htdocs\notes_management\`

7. **Access the application:**
   - Open `http://localhost/notes_management/` in your browser

## Usage

1. **Register:** Create a new account with username, email, and password
2. **Login:** Sign in with your credentials
3. **Create Note:** Click "Create Note" and add your content
4. **View Dashboard:** See all your notes on the dashboard
5. **Edit/Delete:** Manage your notes from the dashboard
6. **Search:** Use the search function to find specific notes

## Project Structure

```
notes_management/
├── index.php              # Home page / Redirect to dashboard
├── register.php           # User registration
├── login.php              # User login
├── logout.php             # User logout
├── dashboard.php          # User dashboard (view all notes)
├── create_note.php        # Create new note
├── edit_note.php          # Edit existing note
├── delete_note.php        # Delete note
├── search.php             # Search notes
├── database.php           # Database connection
├── css/
│   └── style.css          # Styling
├── js/
│   └── script.js          # JavaScript functionality
├── schema.sql             # Database schema
└── .env.example           # Environment variables template
```

## Database Schema

The application uses the following tables:

### users
- `user_id` - Primary key (AUTO_INCREMENT)
- `username` - User's username (UNIQUE)
- `email` - User's email (UNIQUE)
- `password` - Hashed password
- `created_at` - Account creation timestamp

### notes
- `note_id` - Primary key (AUTO_INCREMENT)
- `user_id` - Foreign key to users table
- `title` - Note title
- `content` - Note content
- `created_at` - Note creation timestamp
- `updated_at` - Last update timestamp

## Security Features

✅ **Password Hashing** - Uses PHP's `PASSWORD_DEFAULT` (bcrypt)
✅ **Prepared Statements** - Prevents SQL injection
✅ **Session Management** - Secure user sessions
✅ **Input Validation** - Validates all user inputs

## Security Recommendations

- Always use HTTPS in production
- Keep PHP and MySQL updated
- Set proper file permissions on server
- Use environment variables for sensitive data
- Regularly backup your database

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Contributing

Contributions are welcome! Feel free to:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

## Support

If you encounter any issues, please:
- Check the [Issues](https://github.com/yourusername/notes_management/issues) page
- Create a new issue with detailed information

## Author

Your Name - [GitHub Profile](https://github.com/yourusername)

---

**Happy note-taking!** 📝
