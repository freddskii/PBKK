#!/usr/bin/env python3
"""Uji end-to-end lewat HTTP: CSRF, upload, dan siklus transaksi penuh.

Membutuhkan `php spark serve` berjalan dan database yang baru di-seed.
"""
import base64
import http.cookiejar
import re
import sys
import urllib.error
import urllib.parse
import urllib.request
import uuid

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://localhost:8080"
PNG = base64.b64decode("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==")
failures = 0


class Client:
    def __init__(self):
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
        self.token = ("", "")

    def request(self, path, data=None, headers={}):
        req = urllib.request.Request(BASE + path, data=data, headers={"Referer": BASE + "/", **headers})
        try:
            with self.opener.open(req) as res:
                status, body, url = res.status, res.read().decode("utf-8", "replace"), res.url
        except urllib.error.HTTPError as err:
            status, body, url = err.code, err.read().decode("utf-8", "replace"), err.url
        found = re.search(r'name="(csrf_\w+)" value="([^"]+)"', body)
        if found:
            self.token = found.groups()
        return status, body, url

    def post(self, path, fields=None, files=None, form_page="/"):
        self.request(form_page)  # ambil token CSRF
        fields = {self.token[0]: self.token[1], **(fields or {})}
        if not files:
            return self.request(path, urllib.parse.urlencode(fields).encode())
        boundary = uuid.uuid4().hex
        body = b""
        for name, value in fields.items():
            body += f'--{boundary}\r\nContent-Disposition: form-data; name="{name}"\r\n\r\n{value}\r\n'.encode()
        for name, (filename, content, mime) in files.items():
            body += f'--{boundary}\r\nContent-Disposition: form-data; name="{name}"; filename="{filename}"\r\nContent-Type: {mime}\r\n\r\n'.encode() + content + b"\r\n"
        body += f"--{boundary}--\r\n".encode()
        return self.request(path, body, {"Content-Type": f"multipart/form-data; boundary={boundary}"})

    def login(self, email, password):
        return self.post("/login", {"email": email, "password": password}, form_page="/login")


def check(label, condition):
    global failures
    failures += not condition
    print(("PASS " if condition else "FAIL ") + label)


admin, operator, customer, guest = Client(), Client(), Client(), Client()
email = f"baru{uuid.uuid4().hex[:6]}@shopease.test"

_, body, url = guest.post("/register", {"name": "Akun Uji", "email": email, "password": "Rahasia123", "password_confirm": "Rahasia123"}, form_page="/register")
check("AC-01 registrasi email baru", "Registrasi berhasil" in body)
_, body, _ = guest.post("/register", {"name": "Akun Uji", "email": email, "password": "Rahasia123", "password_confirm": "Rahasia123"}, form_page="/register")
check("AC-01 email ganda ditolak", "Registrasi berhasil" not in body and "alert-danger" in body)
_, body, _ = guest.login(email, "salahsekali1")
check("Login gagal dengan pesan netral", "Email atau password salah" in body)
_, body, url = guest.login(email, "Rahasia123")
check("AC-02 login akun baru", "Selamat datang" in body)
_, body, _ = guest.post("/logout")
check("AC-02 logout", "Anda telah logout" in body and guest.request("/orders")[2].endswith("/login"))

status, _, _ = guest.request("/login", urllib.parse.urlencode({"email": email, "password": "Rahasia123"}).encode())
check("POST tanpa token CSRF tidak login", guest.request("/orders")[2].endswith("/login"))

admin.login("admin@shopease.test", "Admin123!")
operator.login("operator@shopease.test", "Operator123!")
customer.login("customer@shopease.test", "Customer123!")

category = "Uji " + uuid.uuid4().hex[:5]
_, body, _ = admin.post("/admin/categories", {"name": category, "is_active": "1"}, form_page="/admin/categories/new")
check("AC-03 admin membuat kategori", category in body)

name = "Produk Uji " + uuid.uuid4().hex[:5]
product = {"name": name, "category_id": "1", "price": "10000", "stock": "5", "status": "active"}
_, body, _ = admin.post("/admin/products", product, {"image": ("shell.php", b"<?php echo 1;", "image/png")}, "/admin/products/new")
check("Upload skrip sebagai gambar ditolak", "Produk disimpan" not in body)
_, body, _ = admin.post("/admin/products", product, {"image": ("foto.png", PNG, "image/png")}, "/admin/products/new")
check("FR-007 produk dengan gambar tersimpan", "Produk disimpan" in body and name in body)
_, body, _ = admin.post("/admin/products", {**product, "price": "-1"}, form_page="/admin/products/new")
check("Harga negatif ditolak", "Produk disimpan" not in body)

slug = name.lower().replace(" ", "-")
_, body, _ = customer.request("/products?q=" + urllib.parse.quote(name))
check("AC-05 pencarian menemukan produk", slug in body)
_, page, _ = customer.request("/products/" + slug)
product_id = re.search(r'name="product_id" value="(\d+)"', page).group(1)
image = re.search(r'/uploads/products/[\w.]+', page).group(0)
check("Gambar produk dapat diakses", urllib.request.urlopen(BASE + image).status == 200)

_, body, _ = customer.post("/cart/add", {"product_id": product_id, "quantity": "99"}, form_page="/products/" + slug)
check("AC-07 jumlah melebihi stok ditolak", "hanya 5" in body)
customer.post("/cart/add", {"product_id": product_id, "quantity": "1"}, form_page="/products/" + slug)
_, body, _ = customer.request("/cart")
item = re.search(r"/cart/update/(\d+)", body).group(1)
_, body, _ = customer.post(f"/cart/update/{item}", {"quantity": "3"}, form_page="/cart")
check("AC-06 ubah kuantitas", "Rp 30.000" in body)

_, body, _ = customer.post("/addresses", {"recipient_name": "Penerima Contoh", "phone": "080000000000", "address": "Jl. Contoh 1",
                                           "city": "Surabaya", "province": "Jawa Timur", "postal_code": "60111"}, form_page="/checkout")
address = re.search(r'name="address_id" id="a\d+" value="(\d+)"', body).group(1)
_, body, url = customer.post("/checkout", {"address_id": address, "total": "1"}, form_page="/checkout")
order = url.rstrip("/").split("/")[-1]
check("AC-08/09 total dihitung server (30.000 + 15.000)", "Pesanan dibuat" in body and "Rp 45.000" in body)

page = f"/orders/{order}"
_, body, _ = customer.post(page + "/payment", files={"proof": ("x.php", b"<?php ?>", "image/png")}, form_page=page)
check("Bukti bayar berbahaya ditolak", "Bukti pembayaran terkirim" not in body)
_, body, _ = customer.post(page + "/payment", files={"proof": ("bukti.png", PNG, "image/png")}, form_page=page)
check("FR-014 bukti bayar terunggah", "Menunggu Verifikasi" in body)

check("AC-10 akun lain tidak bisa membuka pesanan", (guest.login(email, "Rahasia123"), guest.request(page)[0])[1] == 404)
check("AC-10 akun lain tidak bisa membuka bukti", guest.request(page + "/proof")[0] == 404)
check("Operator tidak bisa membuka bukti", operator.request(page + "/proof")[0] == 403)
check("Admin bisa membuka bukti", admin.request(page + "/proof")[0] == 200)

staff = f"/admin/orders/{order}"
status = operator.post(staff + "/verify", {"decision": "approve"}, form_page=staff)[0]
check("BR-007 operator tidak bisa verifikasi", status == 403)
_, body, _ = admin.post(staff + "/verify", {"decision": "approve"}, form_page=staff)
check("AC-11 admin menerima pembayaran", "Pembayaran diterima" in body)
_, body, _ = operator.post(staff + "/ship", {"courier": "JNE", "tracking_number": "RESI-UJI-1"}, form_page=staff)
check("AC-12 operator mengisi pengiriman", "RESI-UJI-1" in body)
_, body, _ = customer.post(page + "/complete", form_page=page)
check("Customer menyelesaikan pesanan", "Selesai" in body and "Pesanan selesai" in body)

_, body, _ = admin.post(f"/admin/products/{product_id}/delete", form_page="/admin/products")
check("Produk yang pernah dipesan dinonaktifkan", "dinonaktifkan" in body)
check("AC-04 produk nonaktif hilang dari katalog", customer.request("/products/" + slug)[0] == 404)
check("FR-018/019 dashboard dan laporan", "Penjualan" in admin.request("/admin")[1] and "Rp 45.000" in admin.request("/admin/reports")[1])

print(f"\n{failures} gagal")
sys.exit(1 if failures else 0)
