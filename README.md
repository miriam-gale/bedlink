# BedLink Ghana 🏥

**Connecting people to available care, faster.**

BedLink is a web app that shows which hospitals in Ghana have free beds, right now.
Ambulance crews can find the nearest hospital with a free bed and **hold** it before they arrive,
nurses keep their bed board up to date, and the public can search for nearby government
hospitals with free beds and call for help.

It works in **English, Twi, Ga and Ewe**, and it is built to work on a phone.

> Web Technologies final project, Ashesi University (Fall 2026).

---

## The problem

In Ghana, ambulances often drive a patient from hospital to hospital because nobody knows
where there is a free bed ("no bed syndrome"). Every lost minute is dangerous. Families also
struggle to find affordable government hospitals that can take a patient. BedLink puts live
bed information in one place so the patient goes to the right hospital the first time.

---

## What you can do

### Public (no account needed)
- **Find a bed**: search hospitals near you by ward (Emergency, Maternity, ICU, Children's) and see free beds, distance and NHIS support.
- **Hospital page**: free beds per ward, blood stock, and contact details (call and directions).
- **Get help**: one button that texts your saved emergency contacts your location *(SMS is simulated in this version)*.
- **4 languages** and **light / dark mode**.

### Ambulance crew
- **Best hospitals for you**: matches the patient's needs (ward, equipment, blood type) to the nearest hospitals with free beds, starting at 10 km and widening to 25 km and 50 km if nothing is found.
- **Hold bed & alert hospital**: reserves a bed for 30 minutes and tells the hospital the ambulance is coming.
- **Trip page**: live trip stages (pending → accepted → in transit → arrived), the hold timer, and alerts if the hospital starts diverting or declines.
- **Handover**: sends the patient's details to the hospital before arrival.

### Hospital staff (nurses, doctors, hospital admin)
- **Bed Board**: every bed and its status (free, occupied, cleaning, held), per ward or all wards.
- **Incoming**: ambulances on the way, with **Accept / Reject**. If the hospital doesn't answer in 2 minutes, the transfer counts as accepted.
- **ER screen**: a TV display of inbound ambulances that refreshes itself.
- **Shift & team management**.

### Blood bank
- Update blood stock per blood type so ambulances and the public can see it.

### System admin
- **Approvals**: approve new staff accounts and hospitals.
- **Users**: search accounts, change roles, unlock, disable or enable them.

---

## Built with

| Part | Tools |
|---|---|
| Front end | HTML, CSS, JavaScript (no frameworks) |
| Back end | PHP 8 |
| Database | MySQL (via PDO) |
| Local server | XAMPP (Apache + MySQL) |

---

## Security

- Passwords hashed with `password_hash()`. Plain passwords are never stored.
- All database queries use **prepared statements** (protection against SQL injection).
- **CSRF tokens** on every form and API request that changes data.
- **Role-based access**: each page checks the user's role (`requireRole`).
- **Content Security Policy**: no inline JavaScript; user text is shown with `textContent`.
- Account lockout after too many failed logins, and sessions end after 15 idle minutes.
- Secrets live in `config/.env`, which is **not** in the repository.
- An **audit log** records important actions (holds, transfers, bed changes).

---

## How to run it on your laptop

1. Install **XAMPP** and start **Apache** and **MySQL**.
2. Clone the project into the XAMPP `htdocs` folder so the path is `htdocs/bedlink`:
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/miriam-gale/bedlink.git
   ```
3. Copy `config/.env.example` to `config/.env` and fill in your own local values.
4. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database called `bedlink`, then import:
   1. `database/schema.sql`
   2. `database/seed.sql` (test data: **only run this locally, never on a live server**)
5. Open `http://localhost/bedlink/`.

### Test accounts (local only)
All test accounts share one password. **Ask the team lead for it.** It is not stored in this repository.

| Role | Email |
|---|---|
| Ambulance crew | `crew1@test.com` … `crew20@test.com` |
| Ward nurse (Korle Bu) | `nurse1@test.com` |
| Ward nurse (Ridge) | `nurse2@test.com` |
| Doctor (Korle Bu) | `doctor@test.com` |
| Hospital admin (Korle Bu) | `hadmin@test.com` |
| Blood bank (Korle Bu) | `bloodbank@test.com` |
| System admin | `admin@test.com` |
| Registered user | `user@test.com` |

---

## Project structure

```
bedlink/
├── index.php, hospital.php, login.php, register.php   public pages
├── ambulance/    find a hospital, results, trip, handover
├── staff/        bed board, incoming, ER screen, shift
├── bloodbank/    blood stock
├── admin/        approvals, users
├── api/          JSON endpoints used by the JavaScript
├── classes/      User class
├── includes/     header, footer, auth, translations, state rules
├── lang/         en.php, tw.php, gaa.php, ee.php
├── assets/       css, js, images
├── config/       database connection (.env is not committed)
├── database/     schema.sql, seed.sql
└── tests/        API smoke test, race test for holding the last bed
```

---

## Not built yet (future work)

We focused on the main journey (**ambulance → hospital → handover**) so it works fully end to end.
These parts are planned for **BedLink v2**:

- **Community driver** page (taxi and okada drivers who bring patients in)
- **Dispatcher** page (assigning ambulances to calls)
- **My account** page for registered users (saved contacts, history)
- Full **hospital admin** tools (wards, equipment, divert settings)
- Real SMS (instead of the simulated SMS) and two-step login codes
- A live deployment

---

## Team

| Member | Main work |
|---|---|
| **Miriam Wepiya Gale** (team lead) | Page shell, public pages (home, search, hospital, Get help), register, admin pages, translations, reviews and merges |
| **Jeffrey Adzeke** | Ambulance pages, trip page, Bed Board, Incoming, ER screen, blood bank page |
| **James Emmanuel Yeboah-Asiamah** | Database seed data, beds / incoming / blood / shift / divert APIs |
| **Yaw** | Matching and search, bed holds, transfers, trip API, state rules |
| **Meh Ayité Hariel Elinam Ajavon** | Login, logout, User class, authentication |