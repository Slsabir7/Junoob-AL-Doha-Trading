# 🌾 Junoob AL Doha Trading - Online Store

## Setup Instructions

### 1. Install XAMPP
Download from https://www.apachefriends.org and install.

### 2. Place Project
Copy this folder to: `C:\xampp\htdocs\junoob-store\`

### 3. Start Services
Open XAMPP Control Panel → Start **Apache** and **MySQL**

### 4. Create Database
- Open: http://localhost/phpmyadmin
- Click "New" → Name it: `junoob_store` → Create
- Click "Import" → Choose `database.sql` → Go

### 5. Open Store
- **Customer Store:** http://localhost/junoob-store/
- **Admin Panel:** http://localhost/junoob-store/admin/

### 6. Default Admin Login
- Username: `admin`
- Password: `password`

### 7. Upload Product Images
- Go to Admin → Products → Add/Edit product
- Upload image (JPG, PNG, WebP supported)
- Images saved to: `uploads/products/`

## Features
- ✅ Full e-commerce store with cart & checkout
- ✅ Admin panel with full product/order/user management
- ✅ Dark mode toggle
- ✅ WhatsApp integration
- ✅ Coupon codes (WELCOME10, SAVE20)
- ✅ Product reviews & ratings
- ✅ Wishlist
- ✅ Responsive mobile design
- ✅ Real-time cart sidebar

## Coupon Codes
- `WELCOME10` - 10% off (min order QAR 50)
- `SAVE20` - QAR 20 off (min order QAR 100)

## Customization
All settings editable from **Admin → Settings** including:
- Store name, phone, WhatsApp
- Shipping fees
- Social media links
