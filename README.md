# MyZoo Marketplace

🐾 Hayvonlar uchun online marketplace (OLX.uz o'xshab)

## 📋 Loyihaning Tafsifi

**MyZoo** - hayvon sotuvchilari va xaridorlari uchun zamonaviy marketplace. Telefon orqali ro'yxatdan o'tish, elon berish, sevimlilar qo'shish va Payme orqali to'lov imkoniyati.

### Asosiy Funksiyalar:

✅ **Foydalanuvchi Boshqaruvi**
- Telefon orqali ro'yxatdan o'tish (Eskiz.uz OTP)
- Profil boshqaruvi
- Reyting tizimi

✅ **Elon Berish**
- Kategoriya (Hayvon nomi)
- Tur (Porodi)
- Rasm yuklash
- Narx, Izoh
- Joylashuv (Viloyat → Shahar → Tuman → Ko'cha)
- Admin tekshiruvi kerak

✅ **Bosh Sahifa**
- Barcha faol elonar
- Filterlash (kategoriya, narx, joylashuv, turi)
- Qidirish

✅ **Sevimlilar**
- Sevimli elonlarni qo'shish/o'chirish
- Sevimlilar ro'yxati

✅ **To'lov Tizimi**
- 3 ta bepul elon
- 3,000 sum = 3 ta elon
- Payme integratsiya

✅ **Admin Panel**
- Pending elonarni tekshirish
- Elon faollashtirish/rad etish
- Foydalanuvchi boshqaruvi

## 🛠️ Texnologiyalar

- **Backend**: Laravel 11
- **Frontend**: Laravel Blade + Tailwind CSS (yoki Vue.js)
- **Database**: MySQL
- **API**: REST API
- **SMS**: Eskiz.uz
- **To'lov**: Payme Gateway

## 📁 Loyihaning Strukturasi

```
myzoo/
├── app/                    # Laravel aplikatsiyasi
│   ├── Models/
│   ├── Controllers/
│   ├── Requests/
│   └── Services/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/              # Blade shablonlari
│   └── css/
├── routes/
├── tests/
└── README.md
```

## 🚀 O'rnatish

```bash
# Repository ni clone qilish
git clone https://github.com/broraxmonovv/myzoo.git
cd myzoo

# Qo'llanmalarni ko'rish
# Keyingi bo'limda...
```

## 📝 Licenziya

MIT

---

**Ishchi:** broraxmonovv  
**Yaratildi:** 2026-08-18
