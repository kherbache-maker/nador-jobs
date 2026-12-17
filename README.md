# Nador Jobs

A web platform connecting students with local internship and job offers in Nador, Morocco.

## Features

**Students**
- Register and log in
- Browse and search offers by title and city
- Apply to offers and upload a CV (PDF)
- Track application status (pending, accepted, rejected)

**Companies**
- Register and log in
- Publish, edit and delete offers
- View applications and download candidates' CVs
- Accept or reject applications

## Tech stack

PHP, MySQL (PDO), HTML, XAMPP

## Security

- Passwords hashed with `password_hash`
- Prepared statements against SQL injection
- Output escaped with `htmlspecialchars` against XSS
- Role-based access control on every page
- Ownership checks: a company can only edit its own offers
- CV upload validated by size and real file type

## Installation

1. Install XAMPP and start Apache and MySQL
2. Clone this repository into `C:\xampp\htdocs\`
3. Import `database/schema.sql` using phpMyAdmin
4. Open `http://localhost/Nador_jobs/`


## What I learned

This is my first full PHP/MySQL project. I wrote the code step by step
with the help of an AI assistant, and I made sure to understand what each
part does before moving on.

- **Database design:** I designed 5 related tables (users, student and
  company profiles, offers, applications) and learned how foreign keys
  connect them. An application links one student to one offer.
- **Authentication and roles:** I learned how login works with sessions,
  and how to protect each page so only the right role (student or company)
  can open it.
- **Security basics:** I hash passwords instead of storing them, use
  prepared statements, and escape output. I also check that a company can
  only edit or delete its own offers.
- **File upload:** I learned to validate an uploaded CV (size and real file
  type) and to store it with a random name.
- **Debugging:** I fixed real problems on my own, like wrong file paths
  and a missing folder, by reading the error messages.
- **Git and GitHub:** this is my first repository. I learned to commit,
  use a .gitignore (so private CVs are not published) and push my code.

## Author

Youssef Kherbache - Digital Development student, CMC Nador