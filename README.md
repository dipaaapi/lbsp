# Local Barangay Service Portal (LBSP)

The **Local Barangay Service Portal (LBSP)** is a modern web application designed to deliver efficient, digitalized community services. It streamlines administrative workflows for barangay officials while providing residents, landlords, and tenants with direct digital access to essential community services.

---

## 🛠️ Tech Stack & Dependencies

* **Framework:** Laravel 13
* **Authentication:** Laravel Breeze
* **Frontend:** Blade, Alpine.js, Tailwind CSS
* **UI Components:** DaisyUI
* **Database:** MySQL

---

## 📌 Project Architecture & Roadmap

### Phase 1: Database Schemas, Models & Seeders (Completed)
- [x] Extended `users` table supporting custom roles (`admin`, `staff`, `resident`), purok/zone assignments, contact details, and landlord-tenant associations.
- [x] `document_requests` – Online application processing for Barangay Clearance, Certificate of Indigency, Barangay ID, and Business Permits.
- [x] `household_tenants` – Verification system for renters under registered landlords.
- [x] `barangay_cases` – Lupon Tagapamayapa / Katarungang Pambarangay case tracking and e-summons management.
- [x] `community_posts` – Public noticeboard for announcements, daily prayers, obituaries, and safety warnings.
- [x] `sdg_outreaches` – Tracking for UN Sustainable Development Goals (SDG) community programs.
- [x] `barangay_chairmans` – Historical record and Hall of Fame for past and incumbent Punong Barangays.
- [x] `community_services` – Emergency hotlines and public service directory.
- [x] Database seeders configured for initial testing and demonstration.

### Phase 2: Custom Registration & User Roles (Next)
- [ ] Customized registration workflow with Purok and Resident Type selection.
- [ ] Role-Based Access Control (RBAC) middleware for Admin, Staff, Landlord, and Resident portals.

### Phase 3: Landing Page & Community UI (Upcoming)
- [ ] Dynamic Barangay Feed with pinned announcements.
- [ ] Public Emergency Contact Directory & SDG Program Showcase.

---

## 🚀 Getting Started

### Installation Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/dipaaapi/lbsp.git](https://github.com/dipaaapi/lbsp.git)
   cd lbsp
