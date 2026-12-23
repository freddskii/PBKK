#!/usr/bin/env python3
"""Uji submit checkout ganda. Server harus multi-worker: PHP_CLI_SERVER_WORKERS=4 php spark serve"""
import sys,re,threading,urllib.parse
exec(open('tests/e2e.py').read().split('admin, operator, customer, guest')[0])
a,b=Client(),Client()
for c in (a,b): c.login("customer@shopease.test","Customer123!")
_,body,_=a.post("/addresses",{"recipient_name":"Penerima","phone":"080000000000","address":"Jl. Contoh","city":"Surabaya","province":"Jatim","postal_code":"60111"},form_page="/cart")
dup=0
for i in range(15):
    a.post("/cart/add",{"product_id":"5","quantity":"1"},form_page="/products/kaos-polos-katun")
    reqs=[]
    for c in (a,b):
        _,body,_=c.request("/checkout")
        addr=re.search(r'name="address_id" id="a\d+" value="(\d+)"',body).group(1)
        reqs.append((c,urllib.parse.urlencode({c.token[0]:c.token[1],"address_id":addr}).encode()))
    urls=[]
    ts=[threading.Thread(target=lambda c,d:urls.append(c.request("/checkout",d)[2]),args=r) for r in reqs]
    [t.start() for t in ts]; [t.join() for t in ts]
    dup+=sum('/orders/' in u for u in urls)>1
print("percobaan dengan pesanan ganda:",dup,"/ 15")
sys.exit(1 if dup else 0)
