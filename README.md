# Atterberg Lab Pro

**Proqram təminatının hazırlanması üzrə texniki tapşırıq — v1.0**

Geotexniki laboratoriya üçün Windows və veb tətbiqi. İnterfeys: Azərbaycan, İngilis və Rus dilləri.

> React, Ant Design, Laravel və MySQL ilə hazırlanmış veb tətbiqin quraşdırma və istifadə qaydaları [Veb tətbiq təlimatında](docs/WEB.md) verilir. Aşağıdakı mətn orijinal texniki spesifikasiyanı təsvir edir.

## Təlimatlar

- [Hostinger-də quraşdırma təlimatı](INSTALL.md)
- [Laboratoriya operatoru üçün istifadə təlimatı](README-USER-MANUAL.md)
- [Ekran görüntüləri ilə operator təlimatı (PDF)](output/pdf/Atterberg-Lab-Pro-Ekranli-Operator-Telimati.pdf)
- [YouTube pleylisti — Atterberg Lab Pro video təlimatları](https://www.youtube.com/playlist?list=PLYCqxvLte2Jw)
- [Qısa təqdimat videosu](https://www.youtube.com/watch?v=j69Ou-7oVWs&list=PLYCqxvLte2Jw&index=2)
- [Ətraflı səsli operator təlimatı](https://www.youtube.com/watch?v=4P_rw_r7vRs&list=PLYCqxvLte2Jw&index=1)

![Sınaq avadanlıqlarının sxematik təsviri](assets/equipment.png)

![Atterberg hədləri](assets/consistency-states.png)

## Mündəricat

1. [Məqsəd və normativ baza](#1-məqsəd-və-normativ-baza)
2. [Məlumat modeli və nəmlik](#2-məlumat-modeli-və-nəmlik)
3. [Casagrande](#3-casagrande)
4. [Fall Cone](#4-fall-cone)
5. [Plastiklik və büzülmə](#5-plastiklik-və-büzülmə)
6. [İndekslər](#6-indekslər)
7. [USCS](#7-uscs)
8. [AASHTO və qrafiklər](#8-aashto-və-qrafiklər)
9. [Keyfiyyət nəzarəti](#9-keyfiyyət-nəzarəti)
10. [Hesabat və interfeys](#10-hesabat-və-interfeys)
11. [Arxitektura](#11-arxitektura)
12. [API və alqoritmlər](#12-api-və-alqoritmlər)
13. [Qəbul testləri](#13-qəbul-testləri)
14. [İcra planı](#14-icra-planı)

## 1. Məqsəd və normativ baza

Sistem layihə, quyu, nümunə, sınaq, avadanlıq və istifadəçi məlumatlarını idarə etməli; LL, PL, SL, PI, LI, CI, FI, TI və aktivlik hesablamalarını, USCS/AASHTO təsnifatını, audit və hesabatı dəstəkləməlidir.

| Standart | Tətbiq sahəsi |
|---|---|
| ASTM D4318 | LL, PL, PI; Casagrande |
| ASTM D2216 / ISO 17892-1 | Nəmlik |
| BS EN ISO 17892-12 | LL və PL, konus və Casagrande |
| ASTM D4943 | Büzülmə həddi |
| ASTM D2487 | USCS |
| AASHTO T89 / T90 / M145 | LL, PL və yol qruntlarının təsnifatı |

Hər standartın nəşri, metod kodu, qəbul hədləri, minimum ölçmə sayı, yuvarlaqlaşdırma və mənbə bəndi versiyalaşdırılmalıdır. Rəsmi protokol yalnız normativ qaydalar laboratoriyanın lisenziyalı standart nüsxəsi ilə təsdiqləndikdən sonra buraxılmalıdır.

```mermaid
flowchart TD
 A[Layihə] --> B[Quyu] --> C[Nümunə] --> D[Standart və metod]
 D --> E[İlkin ölçmələr] --> F[Hesablamalar və qrafiklər]
 F --> G{QA/QC}
 G -->|Uyğun deyil| E
 G -->|Uyğun| H[Təsnifat və mühəndis təsdiqi]
 H --> I[PDF və Excel hesabatı] --> J[Arxiv]
```

## 2. Məlumat modeli və nəmlik

| Obyekt | Sahələr |
|---|---|
| Layihə | Ad, kod, sifarişçi, icraçı, laboratoriya, ünvan, müqavilə, tarix, mühəndis |
| Quyu | Layihə ID, quyu kodu, koordinatlar |
| Nümunə | Unikal kod, quyu, dərinlik başlanğıcı/sonu (m), qrunt təsviri, növü, götürülmə və qəbul tarixləri |
| Sınaq | Nümunə ID, standart versiyası, metod, tarix, laborant, yaş/quru hazırlıq, ələk ölçüsü, müşahidə, foto |
| Avadanlıq | İnventar kodu, kalibrləmə tarixi və müddəti, tərəzi və konus ID |
| Nəticə | Xam qiymətlər, hesabi qiymətlər, normativ yuvarlaq nəticə, status, reviziya |

### Nəmlik

$$M_w=M_1-M_2,\qquad M_s=M_2-M_0$$

$$w=100\frac{M_1-M_2}{M_2-M_0}$$

| Qab | Boş M₀ (g) | Nəm M₁ (g) | Quru M₂ (g) | w (%) |
|---|---:|---:|---:|---:|
| C01 | 12 | 40 | 32 | 40.00 |

`M1 >= M2 > M0 >= 0` olmalıdır. Boş və sonlu olmayan qiymətlər, sıfıra bölmə bloklanır. Nəmlik 100%-dən böyük ola bilər. Qab çəkiləri yadda saxlanmalı və ölçmə anındakı qiymət dəyişməz qeyd olunmalıdır.

## 3. Casagrande

Çoxnöqtəli metod: yarığın normativ uzunluqda bağlanmasına uyğun zərbə sayı N və qab çəkiləri daxil edilir. ASTM üçün minimum üç uyğun nöqtə; 25 zərbə ətrafında normativ intervallar yoxlanılır.

| Qab | N | M₀ (g) | M₁ (g) | M₂ (g) | w (%) |
|---|---:|---:|---:|---:|---:|
| C01 | 15 | 10 | 39.4 | 30 | 47 |
| C02 | 20 | 10 | 38.6 | 30 | 43 |
| C03 | 25 | 10 | 38 | 30 | 40 |
| C04 | 30 | 10 | 37.5 | 30 | 37.5 |
| C05 | 35 | 10 | 37.1 | 30 | 35.5 |

$$x_i=\log_{10}N_i,\quad y_i=w_i,\quad w=ax+b$$

$$a=\frac{n\sum xy-\sum x\sum y}{n\sum x^2-(\sum x)^2}$$

$$b=\frac{\sum y-a\sum x}{n},\qquad LL=a\log_{10}(25)+b$$

$$R^2=1-\frac{\sum(y_i-\hat y_i)^2}{\sum(y_i-\bar y)^2}$$

![Casagrande axıcılıq qrafiki](assets/casagrande-flow.png)

Birnöqtəli metod (yalnız normativ profil icazə verdikdə):

$$LL_i=w_i(N_i/25)^{0.121}$$

Uyğun təkrarların ortası götürülür; N intervalı və təkrar uyğunluğu seçilmiş ASTM nəşrinə görə yoxlanılır.

## 4. Fall Cone

| Konus | Kütlə | Bucaq | LL istinad dərinliyi | Model |
|---|---:|---:|---:|---|
| A | 80 g | 30° | 20 mm | Xətti |
| B | 60 g | 60° | 10 mm | Loqarifmik |

Hər nəmlik səviyyəsi üçün ilkin/son indikator, təkrar batmalar, müddət, qab çəkiləri və müşahidə saxlanılır. Cihazın işarə istiqaməti konfiqurasiya edilir.

$$d=h_{son}-h_{ilkin}$$

$$80\,g/30^\circ:\quad w=ad+b,\quad LL=20a+b$$

$$60\,g/60^\circ:\quad w=a\log_{10}(d)+b,\quad LL=a\log_{10}(10)+b$$

| Ölçmə | 1 | 2 | 3 | 4 | 5 |
|---|---:|---:|---:|---:|---:|
| d (mm) | 12 | 16 | 20 | 24 | 28 |
| w (%) | 32 | 36 | 40 | 44 | 48 |

![Fall Cone reqressiyası](assets/fall-cone.png)

Modelin forması, minimum nöqtə sayı, batma diapazonu və təkrar fərqi seçilmiş ISO nəşrinə uyğun təsdiqlənməlidir. İstinad dərinliyi ölçmələrdən kənardadırsa xəbərdarlıq; müsbət olmayan meyl yoxlama tələb edir.

## 5. Plastiklik və büzülmə

### PL

Qrunt normativ diametrdə sap formasına salınır, ovulma anındakı nəmlik ölçülür. Minimum iki uyğun təkrar daxil edilir.

| Qab | M₀ (g) | M₁ (g) | M₂ (g) | w (%) |
|---|---:|---:|---:|---:|
| P01 | 10 | 34.20 | 30 | 21 |
| P02 | 10 | 34.60 | 30 | 23 |

$$PL=\frac{\sum w_i}{n},\qquad \Delta PL=|w_1-w_2|$$

Hesabi orta 22%, fərq 2 faiz bəndidir. Qəbul həddi normativ profildən götürülür. NP, aparılmayıb və etibarsız statusları fərqləndirilir; NP avtomatik sıfır deyil.

### SL

Giriş: nəm kütlə Mw, quru kütlə Md (g), ilkin həcm Vw, quru həcm Vd (cm³), su sıxlığı ρw (g/cm³). Örtük materialı və suya batırma ölçmələri ayrıca saxlanılır.

$$w=100\frac{M_w-M_d}{M_d}$$

$$SL=w-100\frac{(V_w-V_d)\rho_w}{M_d}$$

$$SR=\frac{M_d}{V_d\rho_w},\qquad VS=100\frac{V_w-V_d}{V_d}$$

![Nəzəri büzülmə əyrisi](assets/shrinkage.png)

Faktiki həcm–nəmlik əyrisi yalnız əlavə ölçmələr mövcud olduqda qurulur.

## 6. İndekslər

$$PI=LL-PL$$

$$LI=\frac{w_n-PL}{PI},\qquad CI=\frac{LL-w_n}{PI}$$

$$FI=-a,\qquad TI=\frac{PI}{FI},\qquad A=\frac{PI}{C}$$

wₙ — təbii nəmlik; a — Casagrande reqressiyasının meyli; C — 0.002 mm-dən kiçik hissəciklərin faizi. PI və FI sıfır olduqda müvafiq bölmə aparılmır. C yoxdursa aktivlik hesablanmır. LI + CI = 1 nəzarəti tətbiq edilir. SL olmadan LL/PL/PI hesablanmalıdır.

| Giriş / nəticə | Qiymət |
|---|---|
| LL / PL / SL / wₙ / C | 40 / 22 / 12 / 28 / 25 % |
| PI | 18% |
| LI / CI | 0.3333 / 0.6667 |
| A | 0.72 |

![Konsistensiya diaqramı](assets/consistency-index.png)

Aktivlik: A < 0.75 aşağı; 0.75–1.25 normal; A > 1.25 yüksək. Bu qiymətləndirmə şişmə sınağını əvəz etmir.

## 7. USCS

$$A\text{-Line}: PI=0.73(LL-20)$$

$$U\text{-Line}: PI=0.9(LL-8)$$

![Casagrande plastiklik diaqramı](assets/plasticity-chart.png)

LL=50 ayırıcı xətt, A-Line üfüqi başlanğıc hissəsi, CL-ML keçid zonası və U-Line başlanğıcı rəsmi diaqrama uyğun tətbiq edilməlidir. U-Line-dan yuxarı nöqtə avtomatik silinmir.

| Kod | Təsvir |
|---|---|
| CL / CH | Aşağı / yüksək LL-li gil |
| ML / MH | Aşağı / yüksək LL-li lil |
| CL-ML | Lilli gil |
| OL / OH / PT | Üzvi qrunt / torf |

Tam təsnifat üçün 0.075 və 4.75 mm ələk keçidləri, D10/D30/D60, üzvi tərkib və lazım olduqda qurudulmadan əvvəl/sonra LL tələb olunur. ≥50% xırda fraksiya: xırdadənəli qol; digər halda iridənəli qol. İkili kodlar və sərhədlər D2487 üzrə tətbiq edilir. Məlumat çatışmırsa yalnız ilkin zona göstərilir.

$$C_u=\frac{D_{60}}{D_{10}},\qquad C_c=\frac{D_{30}^2}{D_{10}D_{60}}$$

## 8. AASHTO və qrafiklər

№10, №40, №200 ələk keçidləri, LL və PI daxil edilir. A-1–A-7 və alt qruplar M145 qərar cədvəlinə əsasən hesablanır.

$$GI=(F-35)[0.2+0.005(LL-40)]+0.01(F-15)(PI-10)$$

F — №200 ələkdən keçən faiz. Mənfi fərqlər, A-2-6/A-2-7 xüsusi qaydası və GI yuvarlaqlaşdırılması seçilmiş M145 nəşrinə uyğun kodlaşdırılır.

![Dərinlik üzrə LL, PL və PI](assets/depth-profile.png)

Qrafik tələbləri:
- Casagrande loqarifmik X oxu, Fall Cone metoduna uyğun ox, faktiki nöqtələr, reqressiya, istinad xətləri, tənlik və R².
- PL təkrarları, nümunələrin müqayisə sütunları, PI histoqramı, USCS paylanması, layihə plastiklik diaqramı.
- Dərinlik oxu aşağıya doğru artır; ölçülməmiş qiymətlər faktiki nöqtə kimi təqdim edilmir.
- Filtrlər: quyu, tarix, dərinlik, metod, təsnifat; tooltip, zoom, çap, PNG/SVG ixracı.
- Xaric edilən nöqtənin səbəbi və xam ölçməsi saxlanılır.
- Statistikalar: n, min, max, orta, median, standart kənarlaşma, variasiya əmsalı.

## 9. Keyfiyyət nəzarəti

| Kod | Yoxlama | Reaksiya |
|---|---|---|
| E001–003 | Mənfi kütlə; M₁<M₂; M₂≤M₀ | Blok |
| E004 | LL nöqtələri kifayət deyil | Blok |
| E005–006 | PL>LL; PI=0 | NP/təkrar yoxlaması; LI/CI yoxdur |
| E007–008 | R² zəif; 25 zərbə əhatə edilmir | Xəbərdarlıq / metod qaydası |
| E009–011 | Konus diapazonu; U-Line; PL fərqi | Normativ yoxlama |
| E012–014 | Dublikat; kalibrləmə; məcburi sahə | Blok / təsdiq bloklanır |
| E015–018 | Təsnifat çatışmır; yanlış meyl; sıfıra bölmə; SL>PL | İlkin zona / yoxlama / blok |

R² ≥0.95 daxili QA həddi ola bilər, universal normativ tələb deyil. Audit: əvvəlki və yeni qiymət, istifadəçi, vaxt, səbəb, sınaq ID və reviziya. Bloklayan xəta həll edilmədən rəsmi hesabat buraxılmır.

Status: `draft → calculated → reviewed → approved`. Laborant daxil edir, mühəndis yoxlayır/təsdiqləyir, admin istifadəçiləri və standartları idarə edir, müşahidəçi yalnız baxır. Təsdiqlənmiş qeydlər dəyişməzdir; düzəliş yeni reviziya yaradır.

## 10. Hesabat və interfeys

A4 protokolu: loqo, rekvizitlər, layihə, quyu/nümunə, dərinlik, tarix, standart/nəşr, metod, xam cədvəl, nəticələr, qrafiklər, təsnifat, müşahidə, imza, protokol nömrəsi və reviziya.

| Nümunəvi protokol | ATL-2026-001 |
|---|---|
| Quyu / nümunə | BH-01 / S-03 |
| Dərinlik | 5.00–5.50 m |
| Metod | Casagrande — çoxnöqtəli |
| LL / PL / PI | 40 / 22 / 18% (şərti) |
| SL / təbii nəmlik | 12 / 28% (şərti) |
| Plastiklik zonası | CL — ilkin |
| Laborant / mühəndis | İmza sahələri |

İxrac: PDF, XLSX (xam ölçmələr və düsturlar), CSV, PNG, SVG, JSON, DOCX; tək və toplu hesabat. Qaralama hesabatında su nişanı.

İnterfeys: sol menyuda layihələr, nümunələr, LL, PL, SL, qrafiklər, təsnifat, hesabat, arxiv; mərkəzdə redaktə cədvəli; sağda nəticələr və qrafiklər. Dashboard: layihə/nümunə sayı, tamamlanmış/gözləyən sınaqlar, orta LL/PI, QA xəbərdarlıqları. Axtarış, filtr, sıralama, Excel-dən yapışdırma, Enter naviqasiyası, onluq vergül/nöqtə, avtomatik yaddaş, geri qaytarma. Offline iş, QR/barkod, foto, şablonlar, açıq/qaranlıq rejim, USB/RS-232 tərəzi və penetrometr inteqrasiyası.

## 11. Arxitektura

| Komponent | Texnologiya |
|---|---|
| Frontend | React + TypeScript, Material UI / Tailwind |
| Backend | Python + FastAPI |
| Hesablama | NumPy / SciPy, UI-dən müstəqil |
| Qrafik | Plotly.js |
| DB | PostgreSQL / offline SQLite |
| Windows | Electron və ya Tauri |
| İxrac | ReportLab / WeasyPrint / OpenPyXL |
| Test | Pytest, Playwright, Git |

```mermaid
erDiagram
 PROJECTS ||--o{ BOREHOLES : contains
 BOREHOLES ||--o{ SAMPLES : contains
 SAMPLES ||--o{ TESTS : contains
 TESTS ||--o{ MOISTURE_TESTS : records
 TESTS ||--o{ LIQUID_LIMIT_POINTS : records
 TESTS ||--o{ PLASTIC_LIMIT_POINTS : records
 TESTS ||--o{ SHRINKAGE_TESTS : records
 TESTS ||--o{ CALCULATED_RESULTS : produces
 CALCULATED_RESULTS ||--o{ CLASSIFICATIONS : produces
 TESTS ||--o{ REPORTS : produces
```

Əlavə cədvəllər: `users`, `standards`, `standard_rules`, `equipment`, `calibrations`, `grain_size_results`, `attachments`, `audit_logs`. Sahələr: `id`, `created_at`, `updated_at`, `created_by`, `revision`, lazım olduqda `deleted_at`. Xarici açarlar, unikal kodlar və tranzaksiyalar tələb olunur.

```text
atterberg-lab-pro/
├── README.md
├── assets/
├── frontend/
├── backend/
│   ├── api/
│   ├── models/
│   └── services/
├── calculation_engine/
│   ├── moisture.py
│   ├── regression.py
│   ├── casagrande.py
│   ├── fall_cone.py
│   ├── plastic_limit.py
│   ├── shrinkage.py
│   ├── soil_indices.py
│   ├── uscs.py
│   ├── aashto.py
│   └── validation.py
├── standards/
├── reports/templates/
├── tests/
└── documentation/
```

## 12. API və alqoritmlər

| Metod | Ünvan |
|---|---|
| POST / GET | `/api/projects`, `/api/boreholes`, `/api/samples`, `/api/tests` |
| POST | `/api/calculate/moisture`, `/api/calculate/casagrande`, `/api/calculate/fall-cone` |
| POST | `/api/calculate/plastic-limit`, `/api/calculate/shrinkage`, `/api/calculate/indices` |
| POST | `/api/classify/uscs`, `/api/classify/aashto` |
| POST | `/api/tests/{id}/approve` |
| GET | `/api/reports/{id}/pdf`, `/api/reports/{id}/excel` |

Alqoritm: girişlərin sonlu rəqəm, vahid və fiziki məhdudiyyətlərini yoxla; nəmlik hesabla; metoda uyğun X çevirməsini seç; ən kiçik kvadratlar ilə a,b,R² hesabla; istinad nöqtəsində LL, uyğun təkrarlardan PL hesabla; NP və çatışmayan nəticələri null + status kimi saxla; indeksləri və təsnifatı yetərli girişlə hesabla; normativ QA və yuvarlaqlaşdırma apar; xam məlumatları, qrafikləri və reviziyanı saxla.

```python
# İlkin hesablama nümunəsi; normativ QA ayrıca tətbiq edilməlidir.
import math
import numpy as np

def moisture(m0, m1, m2):
    if not all(map(math.isfinite, (m0, m1, m2))) or not (m1 >= m2 > m0 >= 0):
        raise ValueError("E001-E003")
    return 100 * (m1 - m2) / (m2 - m0)

def regression(x, y):
    x, y = np.asarray(x, float), np.asarray(y, float)
    if x.ndim != 1 or y.ndim != 1 or len(x) != len(y) or len(x) < 2:
        raise ValueError("Invalid data")
    if not np.isfinite(x).all() or not np.isfinite(y).all() or np.ptp(x) == 0:
        raise ValueError("Invalid regression")
    a, b = np.polyfit(x, y, 1)
    sst = np.sum((y - y.mean()) ** 2)
    r2 = None if sst == 0 else 1 - np.sum((y - (a*x+b))**2)/sst
    return float(a), float(b), None if r2 is None else float(r2)

def casagrande(n, w):
    n, w = np.asarray(n, float), np.asarray(w, float)
    if len(n) < 3 or np.any(n <= 0) or np.any(n != np.floor(n)) or np.any(w < 0):
        raise ValueError("Invalid measurements")
    a, b, r2 = regression(np.log10(n), w)
    return {"LL": a*math.log10(25)+b, "R2": r2, "slope": a,
            "intercept": b, "FI": -a}
```

Server tərəfində giriş və səlahiyyət yoxlaması, strukturlaşdırılmış xəta kodu, idempotent saxlanma və audit təmin edilməlidir. Hər hesablama nəticəsi vahid, xəbərdarlıq, alqoritm və standart versiyasını qaytarmalıdır.

## 13. Qəbul testləri

| Giriş | Gözlənilən nəticə |
|---|---|
| M₀=12, M₁=40, M₂=32 | w=40% |
| PL: 21 və 23% | Hesabi orta 22%; normativ fərq ayrıca |
| LL=40, PL=22, w=28, C=25 | PI=18; LI=.3333; CI=.6667; A=.72 |
| Konus d=12,16,20,24,28; w=d+20 | LL=40% |
| Mw=50, Md=35, Vw=30, Vd=20.6, ρ=1 | SL=16% |
| LL/PI: 40/18; 60/35; 40/10; 60/20 | İlkin CL; CH; ML; MH |
| M₂=M₀; M₂>M₁; NP; PI=0 | Xəta; xəta; NP; LI/CI null |
| LL=50; PI=4 və 7; A-Line; F=50% | Normativ sərhəd testləri |
| Təsdiq, ixrac, reviziya, backup | PDF/XLSX, audit və bərpa testi |

Performans hədəfi: hesablama <1 s, qrafik <500 ms, PDF <5 s, minimum 100 000 nümunə. Etalon avadanlıqda ölçülməlidir. Aralıq nəticələr yuvarlaqlaşdırılmır. Argon2id/bcrypt, TLS, rol əsaslı giriş, gündəlik backup və bərpa testi tələb olunur.

## 14. İcra planı

- [ ] Layihə, quyu, nümunə, istifadəçi və DB sistemi
- [ ] Nəmlik, LL, PL, SL və indekslər üzrə hesablama mühərriki
- [ ] Dinamik qrafiklər və statistikalar
- [ ] USCS/AASHTO və normativ QA/QC
- [ ] PDF, Excel, çap və toplu hesabatlar
- [ ] Offline, avadanlıq, QR və backup
- [ ] Laboratoriya verifikasiyası və istismara qəbul

Təhvil: Windows quraşdırıcısı, veb versiyası, mənbə kodu, DB sxemi, API sənədi, istifadəçi/quraşdırma təlimatı, etalon məlumatlar, avtomatik testlər, hesabat şablonları, backup təlimatı və normativ uyğunluq protokolu.

### Normativ mənbələr

- [ASTM](https://www.astm.org/)
- [ISO](https://www.iso.org/)
- [AASHTO](https://www.transportation.org/)

Bütün şəkillər və ölçmə nümunələri izahlı xarakter daşıyır. Normativ qəbul meyarları rəsmi nəşrlər üzrə verifikasiya edilməlidir.
