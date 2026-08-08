# Tolmon Dental Clinic Management System

A responsive, web-based Dental Clinic Management System developed as a final year information technology project to streamline hospital operations, patient records, appointment scheduling, and inventory tracking.

## 🚀 Features & Modules

* **Role-Based Access Control (RBAC):** Distinct dashboards and permissions for **Administrators**, **Dentists**, **Receptionists**, and **Patients**.
* **Patient Portal:** Allows users to register, book appointments with preferred dentists, view appointment statuses, and access personal treatment history.
* **Appointment Scheduling:** Automated queue management and status updates (Pending, Confirmed, Completed, Cancelled).
* **Clinical Management:** Post-consultation recording of diagnoses, treatment notes, medical history, and associated financial costs.
* **Inventory Control:** Real-time tracking of clinical stock levels, material categories, reorder levels, and expiry dates.

---

## 🛠️ Tech Stack

* **Backend & Logic:** PHP 8+ (utilizing PDO for secure database queries)
* **Database:** MySQL (`tolmon_dental_db`)
* **Frontend:** HTML5, CSS3, JavaScript (ES6)
* **Styling & Components:** Bootstrap 5
* **Server Environment:** Apache (via XAMPP or similar local server environment)

---

## 📁 Database Schema Architecture

The relational database (`tolmon_dental_db`) consists of the following core tables:

1. **`users` Table:** Central authentication table containing `id` (PK), `fullname`, `email`, `phone`, hashed `password`, and `role` (`admin`, `dentist`, `receptionist`, `patient`).
2. **`patients` Table:** Stores demographic details and medical profile data linked via `user_id` (FK to `users.id`), alongside `medical_history` and `allergies`.
3. **`dentists` Table:** Tracks professional credentials linked via `user_id` (FK to `users.id`), including `specialization` and `consultation_fee`.
4. **`appointments` Table:** Manages the scheduling link via `patient_id` (FK) and `dentist_id` (FK), storing `appointment_date`, `appointment_time`, `status`, and `reason`.
5. **`treatments` Table:** Records clinical outcomes linked to `appointment_id` (FK), `patient_id` (FK), and `dentist_id` (FK), including `diagnosis`, `treatment_notes`, and `cost`.
6. **`inventory` Table:** Tracks medical stock attributes including `item_name`, `category`, `quantity`, `reorder_level`, and `expiry_date`.

---

## ⚙️ Installation & Setup

1. **Clone the Repository:**
   ```bash
   git clone [https://github.com/kimze017/tolmon-dental.git](https://github.com/kimze017/tolmon-dental.git)
