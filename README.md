<div align="center">

# 🌾 Krishi Yantra

### **Smart Agricultural Equipment Rental Platform**

**Connect farmers • Share machinery • Simplify rentals**

<p>
  <strong>Krishi Yantra</strong> is a web-based platform designed to help Indian farmers
  rent and list agricultural equipment such as tractors and harvesters.
</p>

<br>

![Krishi Yantra](https://img.shields.io/badge/Krishi%20Yantra-Agricultural%20Rental-2E7D32?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-Core%20PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-Frontend-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Custom%20UI-1572B6?style=for-the-badge&logo=css3&logoColor=white)

</div>

---

## 🌱 About the Project

**Krishi Yantra** works as a bridge between local farmers who **own agricultural machinery** and farmers who **need machinery for a limited period**.

Instead of requiring every farmer to purchase expensive equipment, the platform provides a simple rental workflow where equipment can be listed, discovered, booked, and tracked.

> **Vision:** Make agricultural equipment more accessible by connecting farmers through a simple digital rental platform.

---

## ✨ Highlights

| 🚜 Equipment | 👨‍🌾 Farmers | 📅 Rentals | 💳 Payments |
|:---:|:---:|:---:|:---:|
| List agricultural machinery | Register & manage profiles | Book equipment by days | Demo payment workflow |
| Add photos & location | View rental history | Automatic total calculation | `Paid / Pending` status |

### Core Features

- 🔐 **User Registration & Login**
- 📊 **Farmer Dashboard**
- 🚜 **Add & Manage Equipment**
- 🔎 **View Available Equipment**
- 📅 **Rental Booking**
- 🧮 **Automatic Rental Cost Calculation**
- 💳 **Demo Payment Workflow**
- 👤 **Profile & Rental History**
- 🔒 **Password Hashing**
- 🛡️ **MySQLi Prepared Statements**

---

## 🛠️ Technology Stack

| Layer | Technology |
|---|---|
| 🎨 Frontend | HTML5, CSS3 |
| 📐 UI Layout | Custom CSS Grid & Flexbox |
| ⭐ Icons | Font Awesome |
| 🔤 Fonts | Google Fonts — Mukta |
| ⚙️ Backend | Core PHP |
| 🗄️ Database | MySQL |
| 🖥️ Local Server | XAMPP / Apache |
| 🔐 Security | `password_hash()`, `password_verify()`, MySQLi Prepared Statements |

> **No Bootstrap:** The project uses custom CSS with Grid and Flexbox rather than the Bootstrap framework.

---

## 🏗️ Architecture

Krishi Yantra follows a **Client–Server Architecture**.

```text
                         🌾 KRISHI YANTRA
                               │
                               ▼
                    ┌─────────────────────┐
                    │    🌐 Web Browser   │
                    │     User Interface  │
                    └──────────┬──────────┘
                               │
                               ▼
                    ┌─────────────────────┐
                    │   ⚙️ Apache / PHP   │
                    │  Application Logic  │
                    │ Rental Calculations │
                    └──────────┬──────────┘
                               │
                               ▼
                    ┌─────────────────────┐
                    │     🗄️ MySQL       │
                    │ Users • Equipment   │
                    │ Rentals • Payments  │
                    └─────────────────────┘
```

### System Components

**🌐 Client — Browser**  
Displays the interface and allows farmers to interact with the platform.

**⚙️ Server — Apache / PHP**  
Processes requests, handles application logic, performs rental calculations, and communicates with MySQL.

**🗄️ Database — MySQL**  
Stores user, equipment, rental, and payment information.

---

## 🗃️ Database Structure

The project report identifies these main database tables:

### `users`

Stores farmer/user information.

```text
Name
Email
Hashed Password
```

### `equipment`

Stores agricultural machinery information.

```text
Equipment Name
Photo
Rental Rate / Day
Owner ID
```

### `rental`

Stores booking information.

```text
Renter / User
Selected Equipment
Rental Duration
```

### `payment`

Stores payment status.

```text
Paid
Pending
```

---

## 🔄 How It Works

```text
┌──────────────┐
│ 📝 Register  │
└──────┬───────┘
       ▼
┌──────────────┐
│ 🔐 Login     │
│  Dashboard   │
└──────┬───────┘
       │
       ├───────────────────────┐
       ▼                       ▼
┌──────────────┐        ┌──────────────┐
│ 🚜 Add       │        │ 🔎 View       │
│ Equipment    │        │ Equipment    │
└──────────────┘        └──────┬───────┘
                               ▼
                        ┌──────────────┐
                        │ 📅 Rent Now  │
                        └──────┬───────┘
                               ▼
                        ┌──────────────┐
                        │ Enter Days   │
                        └──────┬───────┘
                               ▼
                    ┌─────────────────────┐
                    │ 🧮 Days × Rate      │
                    │    = Total         │
                    └──────────┬──────────┘
                               ▼
                        ┌──────────────┐
                        │ 💳 Payment   │
                        └──────┬───────┘
                               ▼
                        ┌──────────────┐
                        │ ✅ Confirmed │
                        └──────┬───────┘
                               ▼
                        ┌──────────────┐
                        │ 👤 History   │
                        └──────────────┘
```

### Step-by-Step

**1. Registration**  
A new farmer creates an account.

**2. Login & Dashboard**  
After login, the farmer can access options such as **Add Equipment**, **View Equipment**, and **Profile**.

**3. Add Equipment**  
An equipment owner can add a machine with its photo, daily rental rate, and location.

**4. View & Rent**  
A farmer selects **Rent Now**, enters the number of days, and the system calculates:

```text
Total = Number of Days × Daily Rental Rate
```

**5. Payment**  
The user proceeds to the payment page and confirms the rental. The documented implementation currently describes this as a **demo mode**.

**6. Profile & History**  
Users can view equipment they have rented and equipment they have listed.

---

## 🔐 Security

Security is an important part of the project architecture.

### Password Protection

Passwords are **not stored as plain text**.

During registration, PHP's:

```php
password_hash()
```

is used to generate a password hash.

During login:

```php
password_verify()
```

checks the entered password against the stored hash.

```text
User Password
      │
      ▼
password_hash()
      │
      ▼
Stored Password Hash
      │
      │  Login
      ▼
password_verify()
      │
      ▼
✅ Match → Login Successful
❌ No Match → Login Failed
```

### SQL Injection Protection

The project uses **MySQLi Prepared Statements** to help protect database queries against SQL injection.

---

## 💳 Payment

The current documented payment flow is a **demo implementation**.

The project report proposes a future real payment gateway integration.

### Planned Payment Flow

```text
👤 User
  │
  ▼
"Pay Now"
  │
  ▼
💳 Payment Gateway
  │
  ├── UPI
  └── Card
  │
  ▼
Payment Success Signal
  │
  ▼
⚙️ PHP Server
  │
  ▼
🗄️ Database
  │
  ▼
Status = Paid
```

Possible future integrations mentioned in the report include **Razorpay** and **Paytm**.

---

## 🚀 Future Enhancements

The project report proposes the following improvements:

### 💳 Real Online Payments

Integrate a production payment gateway instead of the current demo payment flow.

### 💵 Cash on Delivery

Support COD for users who prefer offline payment.

```text
Select COD
   ↓
Pending / COD
   ↓
Equipment Delivered
   ↓
Owner Receives Cash
   ↓
Completed / Paid
```

### 🔔 Notifications

Notify both equipment owners and renters after a booking.

Potential services mentioned in the report:

- **SMS / WhatsApp:** Twilio or Fast2SMS
- **Email:** PHPMailer
- **Invoice:** Email-based rental receipt

---

## 💻 Local Setup

The project is designed to run in a PHP + MySQL environment using XAMPP / Apache.

### Requirements

- XAMPP
- Apache
- MySQL
- PHP
- A modern web browser

### Setup

```bash
# 1. Install XAMPP

# 2. Start Apache and MySQL

# 3. Place the project inside the XAMPP web directory

# 4. Create/configure the required MySQL database

# 5. Configure the project's database connection

# 6. Open the project through the local Apache server
```

> The provided project report does not specify the exact database name, SQL import filename, directory structure, or final local URL. Add those details from the actual source code when available.

---

## 📌 Project Status

| Area | Status |
|---|:---:|
| User Authentication | ✅ |
| Equipment Listing | ✅ |
| Equipment Browsing | ✅ |
| Rental Calculation | ✅ |
| Rental History | ✅ |
| Demo Payment | ✅ |
| Real Payment Gateway | 🔜 |
| Cash on Delivery | 🔜 |
| SMS / WhatsApp Notifications | 🔜 |
| Email Notifications | 🔜 |

> The checkmarks above reflect features described in the project report; future integrations are marked as planned enhancements rather than confirmed production features.

---

## 🎯 Project Goal

The goal of **Krishi Yantra** is to create a practical digital connection between farmers who **own agricultural machinery** and farmers who **need machinery for rental**.

By providing equipment discovery, rental booking, automatic cost calculation, and rental history in one platform, the project aims to make agricultural equipment access more convenient.

---

## 📚 Documentation

This README is based on the project's **Krishi Yantra — Complete Project Architecture & Workflow Report**, which documents the architecture, technology stack, database structure, workflow, security approach, and future scope.

---

## 📄 License

No license is specified in the project report.

If this project is intended for public distribution, add an appropriate open-source or proprietary license here.

---

<div align="center">

### 🌾 **Krishi Yantra**
**Connecting Farmers. Sharing Machinery. Growing Together.**

Made for a smarter agricultural future.

</div>
