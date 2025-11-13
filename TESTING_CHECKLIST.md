# 📋 Quick Testing Checklist - Admin Panel CRUD

## ✅ Semua Fitur Sudah Selesai 100%!

---

## 🎯 Test Cases untuk Laravel Dusk

### 1️⃣ **Login Admin**

-   [ ] Visit `/login`
-   [ ] Input: `admin@parking.com` / `password`
-   [ ] Klik Login
-   [ ] Verify redirect ke dashboard
-   [ ] Verify menu "Admin Dashboard" muncul di profile dropdown

---

### 2️⃣ **Dashboard Admin**

-   [ ] Navigate ke `/admin/dashboard`
-   [ ] Verify 4 statistics cards tampil:
    -   Total Users & Admins
    -   Parking Locations
    -   Reservations
    -   Revenue
-   [ ] Verify recent users table tampil
-   [ ] Verify recent reservations tampil
-   [ ] Verify top locations tampil

---

### 3️⃣ **User Management CRUD**

#### CREATE:

-   [ ] Visit `/admin/users`
-   [ ] Klik "Tambah User"
-   [ ] Isi form:
    -   Name: "Test User"
    -   Email: "test@example.com"
    -   Phone: "081234567890"
    -   Role: "user"
    -   Password: "password123"
    -   Confirm Password: "password123"
-   [ ] Klik "Simpan User"
-   [ ] Verify redirect ke index
-   [ ] Verify user baru muncul di list

#### READ:

-   [ ] Visit `/admin/users`
-   [ ] Verify table tampil dengan data
-   [ ] Test search: ketik "test"
-   [ ] Verify hasil filter muncul
-   [ ] Test filter by role: pilih "user"
-   [ ] Verify hanya user role yang tampil

#### UPDATE:

-   [ ] Klik "Edit" pada user test
-   [ ] Update name jadi "Updated Test User"
-   [ ] Klik "Update User"
-   [ ] Verify redirect ke index
-   [ ] Verify nama sudah terupdate

#### DELETE:

-   [ ] Klik "Delete" pada user test
-   [ ] Verify confirmation dialog muncul
-   [ ] Klik OK/Accept
-   [ ] Verify user terhapus dari list

---

### 4️⃣ **Location Management CRUD**

#### CREATE:

-   [ ] Visit `/admin/locations`
-   [ ] Klik "Tambah Lokasi"
-   [ ] Isi form:
    -   Nama: "Test Parking Mall"
    -   Kota: "Jakarta"
    -   Alamat: "Jl. Test No. 123"
    -   Total Spots: "100"
    -   Harga per Jam: "5000"
    -   Latitude: "-6.1951"
    -   Longitude: "106.8231"
    -   Status: "active"
    -   Upload image (max 1MB)
-   [ ] Verify preview image muncul
-   [ ] Klik "Simpan Lokasi"
-   [ ] Verify redirect ke index
-   [ ] Verify location baru muncul dengan gambar

#### READ:

-   [ ] Visit `/admin/locations`
-   [ ] Verify grid cards tampil
-   [ ] Test search: ketik "Test"
-   [ ] Verify hasil filter muncul
-   [ ] Test filter by city: pilih "Jakarta"
-   [ ] Test filter by status: pilih "active"
-   [ ] Verify gambar tampil di card

#### UPDATE:

-   [ ] Klik "Edit" pada location test
-   [ ] Verify current image tampil
-   [ ] Update nama jadi "Updated Test Parking"
-   [ ] Upload image baru (optional)
-   [ ] Verify preview image baru muncul
-   [ ] Klik "Update Lokasi"
-   [ ] Verify redirect ke index
-   [ ] Verify data dan gambar terupdate

#### DELETE:

-   [ ] Klik "Delete" pada location test
-   [ ] Verify confirmation dialog muncul
-   [ ] Klik OK/Accept
-   [ ] Verify location terhapus

---

### 5️⃣ **Parking Spot Management CRUD**

#### CREATE SINGLE:

-   [ ] Visit `/admin/spots`
-   [ ] Klik "Tambah Spot"
-   [ ] Isi form single spot:
    -   Lokasi: Pilih "Grand Indonesia"
    -   Nomor Spot: "TEST-001"
    -   Zona: "VIP Royal Zone"
    -   Status: "available"
-   [ ] Klik "Simpan Spot"
-   [ ] Verify redirect ke index
-   [ ] Verify spot baru muncul

#### CREATE BULK:

-   [ ] Visit `/admin/spots/create`
-   [ ] Scroll ke section "Bulk Create"
-   [ ] Isi form:
    -   Lokasi: Pilih "Grand Indonesia"
    -   Prefix: "TEST"
    -   Quantity: "10"
    -   Zona: "Regular Parking"
-   [ ] Verify preview spots tampil (TEST-001, TEST-002, ...)
-   [ ] Klik "Buat 10 Spot Sekaligus"
-   [ ] Verify redirect ke index
-   [ ] Verify 10 spots baru muncul (TEST-001 sampai TEST-010)

#### READ:

-   [ ] Visit `/admin/spots`
-   [ ] Verify table tampil dengan data
-   [ ] Test search: ketik "TEST"
-   [ ] Test filter by location
-   [ ] Test filter by zone type: pilih "VIP Royal Zone"
-   [ ] Test filter by status: pilih "available"
-   [ ] Verify badges warna tampil dengan benar

#### UPDATE:

-   [ ] Klik "Edit" pada spot TEST-001
-   [ ] Verify form pre-filled
-   [ ] Verify info lokasi tampil
-   [ ] Update zona jadi "Electric Vehicle Station"
-   [ ] Klik "Update Spot"
-   [ ] Verify redirect ke index
-   [ ] Verify zona badge berubah warna

#### DELETE:

-   [ ] Klik "Delete" pada spot test
-   [ ] Verify confirmation dialog muncul
-   [ ] Klik OK/Accept
-   [ ] Verify spot terhapus

---

## 🎨 Visual Checks

### Layout & Design:

-   [ ] Verify AdminLayout dengan gradient header tampil
-   [ ] Verify navigation menu (Dashboard, Users, Locations, Spots)
-   [ ] Verify user dropdown dengan avatar
-   [ ] Verify responsive design di mobile/tablet/desktop
-   [ ] Verify semua gradient cards tampil dengan benar

### Colors & Badges:

-   [ ] User role badges: Admin (purple), User (green)
-   [ ] Location status badges: Active (green), Inactive (gray), Maintenance (yellow)
-   [ ] Spot status badges: Available (green), Occupied (red), Reserved (yellow), Maintenance (gray)
-   [ ] Zone badges dengan warna berbeda per zona

### Forms:

-   [ ] Verify semua input fields tampil dengan benar
-   [ ] Verify error messages tampil saat validation gagal
-   [ ] Verify loading state saat submit form
-   [ ] Verify cancel button redirect ke index

---

## 🔍 Search & Filter Tests

### Users:

-   [ ] Search by name
-   [ ] Search by email
-   [ ] Search by phone
-   [ ] Filter by role (admin/user)

### Locations:

-   [ ] Search by name/address/city
-   [ ] Filter by city
-   [ ] Filter by status

### Spots:

-   [ ] Search by spot number
-   [ ] Filter by location
-   [ ] Filter by zone type (6 types)
-   [ ] Filter by status

---

## 📸 Image Upload Tests

### Location Image Upload:

-   [ ] Upload image < 1MB ✅ Success
-   [ ] Upload image > 1MB ❌ Should reject with alert
-   [ ] Upload non-image file ❌ Should reject
-   [ ] Upload JPG format ✅ Success
-   [ ] Upload PNG format ✅ Success
-   [ ] Upload JPEG format ✅ Success
-   [ ] Verify preview tampil after select file
-   [ ] Verify image tersimpan di `/public/images/parking/`
-   [ ] Verify image tampil di card index
-   [ ] Update image: verify old image terhapus
-   [ ] Delete location: verify image ikut terhapus

---

## 🔐 Security Tests

### Authentication:

-   [ ] Try access `/admin/dashboard` tanpa login → redirect ke login
-   [ ] Try access dengan user non-admin → 403 Forbidden
-   [ ] Login sebagai admin → access granted

### Authorization:

-   [ ] Admin tidak bisa hapus diri sendiri (button disabled atau error)
-   [ ] Admin bisa hapus user lain
-   [ ] Admin bisa CRUD semua resources

### Validation:

-   [ ] Email unique: try create user dengan email existing
-   [ ] Phone required: try submit tanpa phone
-   [ ] Password minimum length
-   [ ] Password confirmation harus match
-   [ ] Image max size 1MB
-   [ ] Required fields tidak boleh kosong
-   [ ] Numeric fields hanya terima angka

---

## 💾 Database Tests

### After CREATE:

-   [ ] Check database: verify record baru tersimpan
-   [ ] Check timestamps: created_at dan updated_at terisi
-   [ ] Check image: file tersimpan di storage

### After UPDATE:

-   [ ] Check database: verify record terupdate
-   [ ] Check updated_at: timestamp berubah
-   [ ] Check old image: file lama terhapus (jika update image)

### After DELETE:

-   [ ] Check database: verify record terhapus (soft delete atau hard delete)
-   [ ] Check cascade: related records di-handle dengan benar
-   [ ] Check image: file terhapus dari storage

---

## 🚀 Performance Tests

### Pagination:

-   [ ] Verify pagination links tampil
-   [ ] Klik next page → data page 2 tampil
-   [ ] Klik previous page → kembali ke page 1
-   [ ] Verify search/filter preserved saat pindah page

### Load Time:

-   [ ] Dashboard load < 2 seconds
-   [ ] Index pages load < 2 seconds
-   [ ] Image load lazy atau optimized
-   [ ] No console errors

---

## 📱 Responsive Tests

### Mobile (320px - 768px):

-   [ ] Navigation menu collapse ke hamburger
-   [ ] Cards stack vertically
-   [ ] Tables scroll horizontal
-   [ ] Forms full width
-   [ ] Buttons full width

### Tablet (768px - 1024px):

-   [ ] Grid 2 columns
-   [ ] Navigation horizontal
-   [ ] Tables fit screen

### Desktop (1024px+):

-   [ ] Grid 3 columns
-   [ ] Full navigation menu
-   [ ] Tables full display

---

## ✨ Bonus Features to Test

### Dashboard:

-   [ ] Statistics cards dengan icon dan gradient
-   [ ] Recent users dengan avatar
-   [ ] Top locations dengan reservation count
-   [ ] Recent reservations dengan detail lengkap

### Bulk Create:

-   [ ] Preview spots before create
-   [ ] Auto numbering dengan leading zeros (001, 002)
-   [ ] Max 100 spots per batch validation

### Creative Zones:

-   [ ] VIP Royal Zone dengan icon 🌟
-   [ ] Entertainment District dengan icon 🎭
-   [ ] Shopping Paradise dengan icon 🛍️
-   [ ] Culinary Heaven dengan icon 🍽️
-   [ ] Electric Vehicle Station dengan icon ⚡
-   [ ] Regular Parking dengan icon 🅿️

---

## 🎯 Final Checklist

-   [ ] Semua CRUD operations berfungsi
-   [ ] Semua search & filter berfungsi
-   [ ] Semua validation berfungsi
-   [ ] Semua images upload berfungsi
-   [ ] Semua UI responsive
-   [ ] Semua colors & badges tampil benar
-   [ ] No console errors
-   [ ] No PHP errors
-   [ ] No broken links
-   [ ] No broken images

---

## 🎉 SEMUA SIAP UNTUK TESTING LARAVEL DUSK!

**Admin Credentials:**

-   Email: `admin@parking.com`
-   Password: `password`

**URLs:**

-   Login: `http://localhost/login`
-   Admin Dashboard: `http://localhost/admin/dashboard`
-   Users: `http://localhost/admin/users`
-   Locations: `http://localhost/admin/locations`
-   Spots: `http://localhost/admin/spots`

---

**Good luck dengan testing! 🚀**
