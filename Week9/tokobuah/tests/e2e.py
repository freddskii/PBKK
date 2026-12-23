#!/usr/bin/env python3
"""Uji login, CRUD produk, dan upload lewat HTTP. Server harus berjalan dan database sudah di-seed."""
import base64, http.cookiejar, re, struct, sys, urllib.error, urllib.parse, urllib.request, uuid, zlib

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://localhost:8001"
failures = 0


def png(width, height):
    chunk = lambda t, d: struct.pack(">I", len(d)) + t + d + struct.pack(">I", zlib.crc32(t + d))
    rows = (b"\0" + b"\x80" * width * 3) * height
    return b"\x89PNG\r\n\x1a\n" + chunk(b"IHDR", struct.pack(">IIBBBBB", width, height, 8, 2, 0, 0, 0)) + chunk(b"IDAT", zlib.compress(rows)) + chunk(b"IEND", b"")


opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
token = ("", "")


def request(path, data=None, headers={}):
    global token
    try:
        with opener.open(urllib.request.Request(BASE + path, data, {"Referer": BASE + "/", **headers})) as res:
            status, body, url = res.status, res.read().decode("utf-8", "replace"), res.url
    except urllib.error.HTTPError as err:
        status, body, url = err.code, err.read().decode("utf-8", "replace"), err.url
    found = re.search(r'name="(csrf_\w+)" value="([^"]+)"', body)
    token = found.groups() if found else token
    return status, body, url


def post(path, form_page, fields={}, files={}):
    request(form_page)
    fields = {token[0]: token[1], **fields}
    boundary = uuid.uuid4().hex
    body = b"".join(f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode() for k, v in fields.items())
    for k, (name, content) in files.items():
        body += f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"; filename="{name}"\r\nContent-Type: image/png\r\n\r\n'.encode() + content + b"\r\n"
    return request(path, body + f"--{boundary}--\r\n".encode(), {"Content-Type": f"multipart/form-data; boundary={boundary}"})


def check(label, condition):
    global failures
    failures += not condition
    print(("PASS " if condition else "FAIL ") + label)


check("Admin tanpa login dialihkan", request("/admin/products")[2].endswith("/auth/login"))
_, body, _ = post("/auth/login", "/auth/login", {"username": "admin", "password": "salah"})
check("Password salah ditolak", "Login Gagal" in body)
_, body, url = post("/auth/login", "/auth/login", {"username": "admin", "password": "admin123"})
check("Login berhasil", url.endswith("/admin") and "Total Produk" in body)

name = "Buah Uji " + uuid.uuid4().hex[:5]
product = {"name": name, "price": "5000", "description": "Uji"}
_, body, _ = post("/admin/products/add", "/admin/products/add", product, {"image": ("x.php", b"<?php echo 1;")})
check("Upload skrip ditolak", "Berhasil disimpan" not in body)
_, body, _ = post("/admin/products/add", "/admin/products/add", {**product, "price": "-1"})
check("Harga negatif ditolak", "Berhasil disimpan" not in body)
_, body, _ = post("/admin/products/add", "/admin/products/add", product, {"image": ("buah.png", png(20, 20))})
check("Create: produk dan foto tersimpan", "Berhasil disimpan" in body and name in body)
row = next(r for r in body.split("<tr>") if name in r)
pid = re.search(r"products/edit/([\w.]+)", row).group(1)
image = re.search(r"/upload/product/[\w.]+", row).group(0)
check("Read: foto dapat diakses", request(image)[0] == 200)

_, body, _ = post(f"/admin/products/edit/{pid}", f"/admin/products/edit/{pid}", {**product, "price": "7500"})
check("Update: harga berubah, foto tetap", "Rp 7.500" in body and image in body)
_, body, _ = post(f"/admin/products/delete/{pid}", "/admin/products")
check("Delete: produk dan file foto terhapus", "Berhasil dihapus" in body and name not in body and request(image)[0] == 404)

_, body, _ = post("/admin/setting/avatar", "/admin/setting", files={"avatar": ("besar.png", png(1200, 10))})
check("Avatar lebih dari 1080 px ditolak", "Avatar updated" not in body)
_, body, _ = post("/admin/setting/avatar", "/admin/setting", files={"avatar": ("saya.png", png(64, 64))})
check("Avatar terunggah", "Avatar updated" in body and "/upload/avatar/" in body)
_, body, _ = post("/admin/setting/avatar/remove", "/admin/setting")
check("Avatar dihapus", "Avatar dihapus" in body and "/upload/avatar/" not in body)

post("/auth/logout", "/admin")
check("Logout", request("/admin")[2].endswith("/auth/login"))
print(f"\n{failures} gagal")
sys.exit(1 if failures else 0)
