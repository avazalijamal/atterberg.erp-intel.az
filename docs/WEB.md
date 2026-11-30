# Atterberg Lab Pro veb tətbiqi

## 1. Texniki tapşırığın analizi

[Texniki tapşırıq](../Atterberg_Lab_Pro_Texniki_Tapsiriq.pdf) və kök README laboratoriya prosesini layihə → quyu → nümunə → sınaq → QA → baxış → hesabat ardıcıllığında qurur. Veb tətbiq həmin modeli saxlayır. İstifadəçi seçiminə əsasən React/Ant Design, PHP/Laravel və MySQL PDF-də göstərilən texnologiyaları əvəz edir.

| Mərhələ | Veb tətbiqdə |
|---|---|
| Laboratoriya rekvizitləri | Layihə, quyu, nümunə, avadanlıq qeydiyyatı və kodla axtarış |
| Ölçmə və hesablamalar | Nəmlik, Casagrande çox/birnöqtəli, 80 g və 60 g Fall Cone, PL, SL, PI, LI, CI, FI, TI, aktivlik |
| Keyfiyyət | Fiziki giriş məhdudiyyətləri, ilkin QA, çıxarılan ölçmə və səbəbi, kalibrləmə nəzarəti |
| Sınaq idarəetməsi | Qaralama, hesablanmış, yoxlanmış, daxili təsdiq, dəyişməz təsdiqli qeyd və yeni reviziya |
| Vizual nəzarət | Axıcılıq reqressiyası, dərinlik profili, ilkin plastiklik diaqramı və statistik cədvəl |
| Hesabat | Tək sınaq üçün qaralama PDF, XLSX, CSV və JSON. XLSX-də nəmlik düsturları |
| Dil | Azərbaycan dilində interfeys |
| Normativ qəbul | Rəsmi profil, tam USCS və laboratoriya üzrə qəbul sınaqları gözlənilir |

Daxili profilin R² həddi 0,95, PL yayılma həddi 2 faiz bəndidir. Bu parametrlər və konus modelləri lisenziyalı nəşr üzrə təsdiq tələb edir. Proqram daxili təsdiqdən sonra da qaralama hesabat verir. USCS plastiklik zonasını göstərir, AASHTO qrupunu və GI-ni verilmiş ələk göstəriciləri əsasında ilkin hesablayır. Diametrlər, üzvi təsnifat və digər USCS qolları əlavə iş tələb edir.

İcra əhatəsi veb tətbiqdir. Windows quraşdırıcısı, offline sinxronizasiya, cihaz inteqrasiyası, foto/QR, toplu və DOCX ixracı, əlavə qrafiklər, üçdilli interfeys və qrafik ixracları ayrıca mərhələlərdir. Sınaq forması dönmə göstəricisindən hesablanmış batma dərinliyini qəbul edir. İndikatorun xam oxunuşları və təkrar müddətləri ayrıca sahələr tələb edir.

## 2. Docker ilə quraşdırma

Docker Desktop işlək olmalıdır. PowerShell-i layihənin kökündə açın.

```powershell
Copy-Item .env.example .env
```

`.env` faylında güclü, unikal `DB_PASSWORD` təyin edin. Compose həmin parolu həm Laravel, həm də servis üçün istifadə edir. Ardıcıllıqla icra edin.

```powershell
docker compose build
docker compose run --rm --no-deps web php artisan key:generate --show
```

Çıxan açarı `.env` faylındakı `APP_KEY` sahəsinə yazın. Açardan yalnız həmin mühitdə istifadə edin.

```powershell
docker compose up -d
docker compose exec web php artisan migrate --force
docker compose exec web php artisan lab:user admin@example.test --role=admin
docker compose exec web php artisan lab:user engineer@example.test --role=engineer
```

Adı və minimum 14 simvollu parolu terminal sorğularına daxil edin. Sonra [localhost:8000](http://localhost:8000) ünvanını açın.

## 3. Yerli PHP və MySQL ilə quraşdırma

PHP 8.4.1+, Composer, Node.js 22.12+ və MySQL 8.4 istifadə edin. PHP üçün PDO MySQL, mbstring, OpenSSL, fileinfo, DOM/XML, ZIP, GD və tətbiq asılılıqlarının tələb etdiyi genişlənmələri aktiv edin. MySQL-də boş `atterberg` bazası və həmin bazaya məhdud girişli ayrıca istifadəçi yaradın.

```powershell
Copy-Item .env.example .env
composer install
npm ci
npm run build
php artisan key:generate
php artisan migrate
php artisan lab:user admin@example.test --role=admin
php artisan serve
```

Miqrasiyadan əvvəl `.env` faylındakı MySQL rekvizitlərini qurun.

## 4. İlk sınaq və rollar

1. Layihə yaradın, sonra layihəyə quyu və quyuya nümunə əlavə edin.
2. Avadanlıq qeydiyyatında kalibrləmə tarixlərini daxil edin.
3. **Sınaqlar → Yeni sınaq** açın, nümunəni seçin və metodu təyin edin.
4. Ölçmələri daxil edin və ya **Etalon ölçmələr** düyməsini seçin. Excel üçün cədvəldəki say sütunlarının sırası saxlanmalıdır. Boş, nəm və quru kütlələr qabla birlikdə qramla daxil edilir.
5. **Önizləmə** ilə hesablamanı yoxlayın və **Hesabla və saxla** düyməsini seçin.
6. Başqa mühəndis və ya administrator hesabı ilə **Yoxla** əməliyyatını icra edin. Daxili təsdiq üçün sınaq tarixində aktiv kalibrləmə və QA xəbərdarlıqlarının aradan qaldırılması tələb olunur.
7. Faylı yükləmək üçün sınağın yuxarısındakı PDF/XLSX/CSV/JSON düymələrindən istifadə edin. Dəyişiklik üçün **Yeni reviziya** seçin və səbəbi yazın.

| Rol | Əməliyyat |
|---|---|
| Administrator | Qeydiyyat, avadanlıq, sınaq, başqa istifadəçinin sınağına baxış və daxili təsdiq |
| Mühəndis | Qeydiyyat, sınaq, başqa istifadəçinin sınağına baxış və daxili təsdiq |
| Laborant | Qeydiyyat, sınaq və düzəliş reviziyası |
| Müşahidəçi | Oxu və qaralama fayllarını yükləmə |

Məlumat modeli bir laboratoriyanın ortaq iş sahəsini nəzərdə tutur. İstifadəçiləri mövcud CLI əmri ilə idarə edin. Ayrı-ayrı təşkilatların məlumatını eyni bazada izolyasiya etmək üçün əlavə icazə modeli tələb olunur.

## 5. API və məlumat modeli

Sessiya JSON qaytarır. Brauzer cookie göndərir. Yazı sorğularında `X-CSRF-TOKEN` başlığı və `Content-Type: application/json` istifadə edin.

| Metod və yol | Funksiya |
|---|---|
| GET /api/session | İstifadəçi sessiyası və CSRF tokeni |
| POST /api/login, /api/logout | Sessiya açmaq və bağlamaq |
| GET /api/dashboard, /api/analysis | İcmal və filtrli hesablama göstəriciləri |
| GET/POST /api/projects, /api/boreholes, /api/samples, /api/equipment | Kataloqlar |
| POST /api/calculate | Metod və ölçmələrdən hesablamanın önizləməsi |
| GET/POST /api/tests | Sınaq siyahısı və yeni qeyd |
| GET/PUT /api/tests/{id} | Sınaq məlumatı və düzəliş |
| POST /api/tests/{id}/review, /approve, /revise | Status keçidi və reviziya |
| GET /api/tests/{id}/audit | Audit hadisələri |
| GET /api/reports/{id}/{pdf\|excel\|csv\|json} | Qaralama ixracı |

Mövcud qeyd üçün yenilənmə `version` və `reason` tələb edir. Yaratma sorğusunda müştərinin UUID tipli `request_key` sahəsi təkrar yaranmanın qarşısını alır. Sonrakı redaktə üçün `version` dəyərini cavabdan götürün. Köhnəlmiş versiya 409, icazəsiz əməliyyat 403, doğrulama 422 qaytarır. Sxem [Laravel miqrasiyasındadır](../database/migrations/2026_01_01_000000_create_lab.php).

## 6. Test və təhlükəsizlik

```powershell
php tests/calculations.php
npm run build
```

HTTP sınağı üçün ayrıca test bazası istifadə edin. Hesabları `admin@example.test`, `engineer@example.test` və `viewer@example.test` ünvanları ilə müvafiq rollarda yaradın. Test hesabları üçün yalnız həmin mühitə aid eyni parolu qurun və `LAB_SMOKE_PASSWORD` mühit dəyişənini təyin edin. `php tests/http-smoke.php` əmri giriş, CSRF, idempotent yazı, rol icazələri, təsdiq, dəyişməzlik, ixrac, reviziya və audit axınlarını yoxlayır.

ASVS üzrə tətbiq edilmiş əsas nəzarətlər girişin serverdə yoxlanması, Laravel parametr bağlamaları, rol məhdudiyyətləri, Argon2id, sessiya rotasiyası, CSRF, giriş sorğularının məhdudlaşdırılması və ixracda HTML/elektron cədvəl inyeksiyasından qorunmadır. ASVS uyğunluğunu təsdiqləmək üçün ayrıca nəzarət inventarı, təhlükəsizlik sınaqları və istismar konfiqurasiyası yoxlanmalıdır. [OWASP ASVS nəzarət indeksi](https://cheatsheetseries.owasp.org/IndexASVS.html)

İstismar mühitində PHP built-in server əvəzinə HTTPS terminasiya edən veb server və PHP-FPM qurun, sənəd kökünü `public/` seçin. `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true` və müvafiq `APP_URL` konfiqurasiya edin. Performans hədəflərini və 100 000 nümunə həcmində davranışı laboratoriyanın etalon qurğusunda yoxlayın.

MySQL üçün gündəlik `mysqldump --single-transaction` ehtiyat nüsxəsini zamanlayın və faylı tətbiqdən ayrı, məhdud girişli şifrələnmiş yaddaşda saxlayın. Parolu komanda sətrinə yerləşdirmədən məhdud girişli MySQL login faylı və ya secret store istifadə edin. Bərpanı ayrıca boş bazada `mysql` müştərisi ilə sınaqdan keçirin. Layihə, nümunə, sınaq və audit saylarını yoxlayın, sonra həmin bazaya qarşı yalnız oxu rejimində protokol ixracını sınaqdan keçirin.

