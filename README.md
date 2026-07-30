# University Portal (Student / Teacher Login & Signup)

A simple PHP + MySQL web app for XAMPP. Students and teachers can sign up
and log in. During signup, a **student can select their teacher** from a
dropdown populated live from the database.

## 1. File placement

Unzip this project into your XAMPP `htdocs` folder, e.g.:

```
C:\xampp\htdocs\uni-portal\
```

(You can rename the folder to anything you like — that name becomes part
of the URL, e.g. `http://localhost/uni-portal/`.)

## 2. Create the database

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Open **phpMyAdmin**: http://localhost/phpmyadmin
3. Click **Import**, choose the file `schema.sql` from this project, and
   click **Go**.
   - This creates the `uni` database with `Teachers` and `Students`
     tables, and inserts the sample data you provided.
   - (Note: the original sample data had a duplicate row and two
     students pointing to a non‑existent teacher id `5`; these were
     fixed automatically in `schema.sql` so the import doesn't fail.)

   Alternatively, run it from the command line:
   ```
   C:\xampp\mysql\bin\mysql -u root < schema.sql
   ```

## 3. Run it

Visit:

```
http://localhost/uni-portal/
```

- **Sign Up** → choose *Student* or *Teacher*, fill in the form.
  Students also pick their teacher from a dropdown right on the signup
  form (this can be changed later from the dashboard too).
- **Login** → choose the role, enter email + password, and you'll land
  on the matching dashboard.
- **Student dashboard** → shows your info and lets you change your
  selected teacher.
- **Teacher dashboard** → shows the list of students currently assigned
  to you.

## 4. Sample login credentials (from the seed data)

| Role    | Email            | Password |
|---------|------------------|----------|
| Teacher | abc@gmail.com    | 1abc     |
| Teacher | bcd@gmail.com    | 1bcd     |
| Student | ghi@gmail.com    | 1ghi     |
| Student | hij@gmail.com    | 1hij     |

## Files

| File                    | Purpose                                         |
|-------------------------|--------------------------------------------------|
| `schema.sql`             | Creates the `uni` database, tables & seed data |
| `db.php`                 | MySQL connection (edit if your DB user/pass differ) |
| `style.css`               | Shared styling for all pages                   |
| `index.php`               | Landing page                                   |
| `signup.php` / `signup_process.php` | Registration form & handler          |
| `login.php` / `login_process.php`   | Login form & handler                 |
| `student_dashboard.php`   | Student home page + change teacher             |
| `teacher_dashboard.php`   | Teacher home page + list of their students      |
| `select_teacher.php`      | Saves a student's chosen teacher                |
| `logout.php`              | Ends the session                                |

## Notes

- Passwords are stored as **plain text** to match the sample data you
  provided (`1abc`, `1ghi`, etc.). For a real production app you should
  hash passwords with `password_hash()` / `password_verify()` instead.
- If you get a "Database connection failed" error, double check that
  MySQL is running and that `db.php` has the right username/password
  (default XAMPP is user `root` with an empty password).
