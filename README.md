# Jordan Road Rescue 🚗 🛠️

> **24/7 Vehicle Recovery & Roadside Assistance Services in Jordan**

![Jordan Road Rescue](bg.jpg) <!-- You can replace this with a screenshot of your actual hero section -->

## 📌 Overview

**Jordan Road Rescue** is a comprehensive web application designed to connect drivers in Jordan with rapid, reliable emergency roadside assistance. Whether it's a breakdown, a flat tire, or an empty fuel tank, our platform allows users to instantly request help, calculate estimated costs, and track their service history. It also features a fully functional Admin Dashboard for managing incoming requests, messages, and job applications.

## ✨ Features

### For Users:
- **Service Booking**: Easily request services like vehicle recovery, jump-starts, fuel delivery, tire changes, and lockout assistance.
- **Interactive Price Estimator**: Integrated with Google Maps API to calculate distance and estimate recovery costs based on pickup and drop-off locations.
- **User Authentication**: Secure signup and login system to manage personal profiles and track previous bookings.
- **Real-time Chat & Support**: Built-in messaging system to communicate directly with support or submit inquiries.
- **Job Applications**: Career portal allowing users to apply for jobs (e.g., Recovery Truck Driver, Technician) by uploading their CVs.

### For Administrators:
- **Admin Dashboard**: A secure, centralized hub for managing the entire business.
- **Booking Management**: View, track, and respond to all incoming roadside assistance requests.
- **Applicant Tracking**: Review job applications and downloaded CVs.
- **Message Center**: Read and reply to customer inquiries and feedback.

## 🛠️ Technologies Used

- **Frontend**: HTML5, Vanilla JavaScript, Tailwind CSS (via CDN), FontAwesome.
- **Backend**: PHP (Core PHP for handling business logic and form submissions).
- **Database**: MySQL (managed via XAMPP/phpMyAdmin).
- **APIs**: Google Maps API (Places & Directions) for distance and cost calculation.

## 🚀 How to Run Locally

To run this project on your local machine, follow these steps:

1. **Install XAMPP**: Download and install [XAMPP](https://www.apachefriends.org/index.html).
2. **Start Services**: Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. **Clone the Repository**:
   ```bash
   git clone https://github.com/YourUsername/Jordan-Road-Rescue.git
   ```
4. **Move Files**: Place the cloned project folder inside the `htdocs` directory of your XAMPP installation (usually `C:\xampp\htdocs\`).
5. **Database Setup**:
   - Open `http://localhost/phpmyadmin` in your browser.
   - Create a new database named `db`.
   - Import the `setup_db.sql` file provided in the repository to generate all required tables (`users`, `bookings2`, `applications`, `messages`, etc.).
6. **Access the Application**:
   - **User View**: Navigate to `http://localhost/Jordan-Road-Rescue/`
   - **Admin View**: Navigate to `http://localhost/Jordan-Road-Rescue/admin_login.php` (Default Admin: `admin@gmail.com` / `admin`).

## 🤝 Contributing

Contributions, issues, and feature requests are welcome! Feel free to check the [issues page](https://github.com/YourUsername/Jordan-Road-Rescue/issues) if you want to contribute.

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
