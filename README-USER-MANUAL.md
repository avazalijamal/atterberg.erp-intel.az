# Atterberg Lab Pro — Laboratoriya operatoru üçün istifadə təlimatı

Bu təlimat nümunənin sistemdə qeydiyyatından ölçmələrin daxil edilməsinə, nəticənin yoxlanmasına və hesabatın yüklənməsinə qədər olan işi əhatə edir. Laboratoriya ölçmələrini təşkilatınızın təsdiqlədiyi sınaq proseduruna uyğun aparın.

**Giriş ünvanı:** [atterberg.erp-intel.az](https://atterberg.erp-intel.az/)

## Mündəricat

1. [Sistemə giriş və rollar](#1-sistemə-giriş-və-rollar)
2. [Layihə, quyu, nümunə və avadanlıq](#2-layihə-quyu-nümunə-və-avadanlıq)
3. [Sınağı açın və ölçmələri daxil edin](#3-sınağı-açın-və-ölçmələri-daxil-edin)
4. [Önizləmə, saxlama və nəticələrin oxunması](#4-önizləmə-saxlama-və-nəticələrin-oxunması)
5. [Sınağı tapın, düzəldin və yoxlamaya verin](#5-sınağı-tapın-düzəldin-və-yoxlamaya-verin)
6. [Hesabat, audit və qrafiklər](#6-hesabat-audit-və-qrafiklər)
7. [Addım-addım məşq](#7-addım-addım-məşq)
8. [Xəta və xəbərdarlıqların həlli](#8-xəta-və-xəbərdarlıqların-həlli)
9. [İşi təhvil verməzdən əvvəl](#9-işi-təhvil-verməzdən-əvvəl)

## 1. Sistemə giriş və rollar

1. Brauzerdə giriş ünvanını açın.
2. **E-poçt** və **Parol** sahələrinə administratorun sizə verdiyi hesab məlumatlarını yazın.
3. **Daxil ol** düyməsinə basın. Yuxarı hissədə adınızı və rolunuzu yoxlayın.
4. **İcmal** səhifəsində layihə və nümunə sayını, gözləyən sınaqları və son qeydləri görə bilərsiniz. Gözləyən sınaqlara **Qaralama** və **Hesablanıb**, yoxlanmış sınaqlara **Yoxlanıb** və **Daxili təsdiq** statuslu qeydlər daxildir.
5. Növbə bitəndə qeydi saxlayın və **Çıxış** düyməsinə basın. Hesab və giriş problemi üçün laboratoriya administratoruna müraciət edin. **E-poçt və ya parol yanlışdır.** mesajı çıxarsa, e-poçtu, klaviatura dilini və Caps Lock vəziyyətini yoxlayın. Bir neçə uğursuz cəhddən sonra sistem giriş sorğularını müvəqqəti məhdudlaşdıra bilər.

| Rol | Görə biləcəyi iş |
|---|---|
| **Laborant** | Layihə, quyu, nümunə və sınaq qeydi yaradır, ölçmələri saxlayır, düzəliş reviziyası açır və hesabat yükləyir. |
| **Mühəndis** | Laborantın əməliyyatlarına əlavə olaraq başqa istifadəçinin yaratdığı sınağı yoxlayır və daxili təsdiqləyir. |
| **Administrator** | Mühəndisin əməliyyatlarına əlavə olaraq avadanlıq qeydi yaradır. Hesabınız və rolunuzla bağlı müraciətləri ona yönləndirin. |
| **Müşahidəçi** | Qeydləri oxuyur, qrafiklərə baxır və saxlanmış sınaqların hesabatlarını yükləyir. |

Gündəlik iş ardıcıllığı **Layihə → Quyu → Nümunə → Sınaq → Mühəndis yoxlaması → Hesabat** şəklindədir. Layihə, quyu və ya nümunə artıq qeydiyyatdadırsa, həmin qeyddən istifadə edin.

## 2. Layihə, quyu, nümunə və avadanlıq

### Layihə

1. **Layihələr** bölməsində **Kod ilə axtar** sahəsindən mövcud layihəni yoxlayın.
2. Yeni layihə üçün **Yeni qeyd** seçin. **Kod** və **Layihənin adı** məcburidir. Məsələn, `LYH-001` və `Sahə A geotexniki tədqiqatı`.
3. Mövcuddursa, **Sifarişçi**, **İcraçı**, **Laboratoriya**, **Ünvan**, **Müqavilə**, **Mühəndis** və **Tarix** sahələrini doldurun.
4. **Saxla** düyməsinə basın. **Qeyd yaradıldı.** bildirişini gözləyin.

### Quyu

1. **Quyular → Yeni qeyd** seçin.
2. **Kod** yazın, məsələn `Q-01`. **Layihə** sahəsində layihənin kodunu axtarıb uyğun nəticəni siyahıdan seçin.
3. Məlumdursa, **Enlik** və **Uzunluq** koordinatlarını onluq dərəcə ilə daxil edin.
4. **Saxla** düyməsinə basın. Quyu kodu eyni layihə daxilində təkrarlanmamalıdır. Quyu seçim siyahısında yalnız kod görünə bilər. Yeni quyulara layihə prefiksli kod vermək, məsələn `LYH-001-Q-01`, eyni adlı quyuların qarışmasının qarşısını alır.

### Nümunə

1. **Nümunələr → Yeni qeyd** seçin.
2. Nümunənin etiketindəki **Kod**u yazın, məsələn `N-001`. Nümunə kodu sistem üzrə unikal olmalıdır.
3. **Quyu** sahəsindən uyğun quyunu seçin.
4. **Başlanğıc (m)** və **Son (m)** dərinliklərini metrlə yazın, məsələn `2,00` və `2,50`. Son dərinlik başlanğıca bərabər və ya ondan böyük olmalıdır.
5. Məlumdursa, **Növ**, **Qrunt təsviri**, **Götürülmə tarixi** və **Qəbul tarixi** sahələrini doldurun.
6. **Saxla** düyməsinə basın. Cədvəldə nümunə kodunu, layihəni, quyunu və dərinlik intervalını yoxlayın.

### Avadanlıq

1. **Avadanlıq** bölməsində sınaqda istifadə etdiyiniz cihazı kodla axtarın.
2. Yeni qeyd lazımdırsa, administrator **Avadanlıq → Yeni qeyd** bölməsində **Kod**, **Avadanlığın adı**, **Kalibrləmə tarixi** və **Etibarlılıq müddəti** sahələrini doldurub **Saxla** düyməsinə basır. Son sahəyə kalibrləmənin bitmə tarixi daxil edilir.
3. Sınaq tarixi kalibrləmənin başlanğıc və bitmə tarixləri arasında, sərhəd günləri daxil olmaqla, olmalıdır. Daxili təsdiq zamanı avadanlıq və tarix yoxlanılır.

**Kodla seçim.** Axtarış sahəsinə kodun tam və ya bir hissəsini yazın. Açılan seçim sahələrində uyğun sətri seçin. Kataloq cədvəlində axtarışı Enter və ya axtarış düyməsi ilə başladın. Kataloqda səhv qeyd yaratmısınızsa, kodu və səhvin təsvirini administratora bildirin. Bu ekranda mövcud kataloq sətrini redaktə etmək və ya silmək üçün düymə yoxdur.

## 3. Sınağı açın və ölçmələri daxil edin

### 3.1. Sınağın əsas məlumatları

1. **Sınaqlar → Yeni sınaq** seçin.
2. **Nümunə** sahəsində etiketdəki kodu axtarın və uyğun sətri seçin. Kodun yanındakı quyu kodunu yoxlayın.
3. **Sınaq tarixi** sahəsini faktiki sınaq tarixinə uyğunlaşdırın. Yeni forma ilkin olaraq Bakı vaxtı ilə cari tarixi göstərir.
4. **LL metodu** sahəsində faktiki metod və avadanlığa uyğun variantı seçin. İlkin seçim çoxnöqtəli Casagrande-dir.
5. **Avadanlıq** sahəsində istifadə etdiyiniz cihazı seçin. Avadanlıqsız qeyd saxlanıla bilər. Daxili təsdiq üçün seçilmiş cihazın sınaq tarixində etibarlı kalibrləməsi tələb olunur.

### 3.2. Axıcılıq həddi · LL

**Axıcılıq həddi · LL** bölməsini açın və hər ölçmə üçün **Ölçmə əlavə et** düyməsinə basın.

| Ekrandakı metod | Birinci sütun | Hesablamaya daxil edilən minimum sətir | Proqramın istinadı |
|---|---|---:|---|
| **Casagrande · çoxnöqtəli** | Zərbə sayı, müsbət tam ədəd | 3 | 25 zərbə |
| **Casagrande · birnöqtəli** | Zərbə sayı, müsbət tam ədəd | 2 | Hər ölçmə üçün 25 zərbəyə düzəliş |
| **Fall Cone · 80 g / 30°** | Batma dərinliyi, mm | 4 | 20 mm |
| **Fall Cone · 60 g / 60°** | Batma dərinliyi, mm | 4 | 10 mm |

Bu saylar tətbiqin hesablamaya qəbul etdiyi minimumlardır. Laboratoriyanın prosedurunda əlavə tələb varsa, onu tətbiq edin. Fall Cone üçün hesablanmış **batma dərinliyini** yazın. İndikatorun başlanğıc və son oxunuşları laboratoriyanın ilkin ölçmə vərəqində saxlanılır.

Hər ölçmə sətrində kütlələri **qramla** daxil edin:

| Sahə | Nə daxil edilir |
|---|---|
| **Boş M₀ (g)** | Boş qabın kütləsi |
| **Nəm M₁ (g)** | Qabın və nəm qruntun birlikdə kütləsi |
| **Quru M₂ (g)** | Eyni qabın və qurudulmuş qruntun birlikdə kütləsi |

Kütlələr üçün **M₁ ≥ M₂ > M₀ ≥ 0** şərtini yoxlayın. Məsələn, M₀ = 10, M₁ = 38, M₂ = 30 olduqda nəmlik 40%-dir. Vergüllü və ya nöqtəli onluq ədədlər daxil edə bilərsiniz. Ölçmə sahələrində **Enter** növbəti xanaya keçir.

- Qabın etiketini saxlamaq üçün **Qab və müşahidə → Qab kodu** sahəsini doldurun.
- Ölçmənin hesablamadan çıxarılması laboratoriya proseduruna uyğundursa, həmin LL sətrində **Xaric et → Bəli** seçib **Səbəb** yazın. Məsələn, «Ölçmə zamanı qabdan material itdi». Sətir qeyddə qalır, LL nöqtələrinin sayına və qrafikə daxil edilmir. Xaric edilən sətrin kütlələri də proqramın giriş şərtlərinə uyğun olmalıdır.
- Səhvən əlavə etdiyiniz sətri kənarındakı zibil qutusu düyməsi ilə formadan silin. Ölçmənin izini saxlamaq lazım gəlirsə, **Xaric et** əməliyyatından istifadə edin.
- LL aparılmayıbsa, LL cədvəlini boş saxlayın. Metod sahəsi forma üçün yenə də məcburidir.

**Birnöqtəli Casagrande.** Cari profil bu seçimdə həmişə E008 xəbərdarlığı göstərir. Nəticə hesablana və yoxlanıla bilər. Xəbərdarlıq olduğu üçün bu nəticə daxili təsdiqdən keçmir. Metodu yalnız sınaq həmin üsulla həqiqətən yenidən aparılıbsa dəyişin.

### 3.3. Plastiklik həddi · PL

1. **Plastiklik həddi · PL** bölməsini açın.
2. **PL ölçmə statusu** sahəsində ilkin vərəqə uyğun variantı seçin.

   | Status | Nə vaxt seçilir |
   |---|---|
   | **Ölçülüb** | Etibarlı PL təkrarları var. Ən azı iki tam sətir daxil edin. |
   | **NP · plastik deyil** | Laboratoriyanın sınaq qeydi nümunənin plastik olmadığını göstərir. |
   | **Aparılmayıb** | PL sınağı aparılmayıb. |
   | **Etibarsız** | PL sınağı aparılıb, lakin nəticə laboratoriya tərəfindən etibarsız sayılıb. |

3. **Ölçülüb** statusunda hər təkrar üçün **Ölçmə əlavə et** seçin və M₀, M₁, M₂ kütlələrini qramla yazın. Qab kodunu lazım olduqda qeyd edin.
4. **NP**, **Aparılmayıb** və ya **Etibarsız** statusunda PL üçün rəqəm hesablanmır. Ölçmə aparılmadıqda sətir açmayın və sıfır dəyər yazmayın. PL olmadıqda PI də hesablanmır.

### 3.4. Excel-dən ölçmə yapışdırmaq

1. Excel-də yalnız rəqəmlərdən ibarət bitişik xanaları seçin. Başlıq, qab kodu, boş xana və vahid mətnini seçimdən çıxarın.
2. Sütunların sırasını yoxlayın:

   - **LL:** zərbə sayı və ya batma dərinliyi → M₀ → M₁ → M₂
   - **PL:** M₀ → M₁ → M₂

3. Excel-də **Ctrl+C** basın. Sistemdə uyğun LL və ya PL bölməsində bir rəqəm xanasına klikləyin. Xana yoxdursa, əvvəl **Ölçmə əlavə et** seçin. **Ctrl+V** basın.
4. Hər bölməyə ən çox **50 sətir** yapışdırıla bilər. Yapışdırma həmin bölmədəki mövcud sətirləri və onlardakı qab kodu, xaricetmə və səbəb kimi əlavə məlumatları əvəz edir. Lazım olan əlavə məlumatları yenidən daxil edin.
5. Sətir sayını, ilk və son sətirləri Excel mənbəyi ilə tutuşdurun. Səhv bölməyə yapışdırmısınızsa, **Yapışdırmanı geri qaytar** düyməsinə basın.

### 3.5. Büzülmə, təbii nəmlik və əlavə məlumatlar

| Bölmə | Doldurma qaydası |
|---|---|
| **Büzülmə həddi · SL** | SL ölçülübsə, beş sahəni birlikdə doldurun: **Nəm kütlə (g)**, **Quru kütlə (g)**, **İlkin həcm (cm³)**, **Quru həcm (cm³)** və **Su sıxlığı (g/cm³)**. Hamısı müsbət olmalıdır. Nəm kütlə quru kütlədən, ilkin həcm isə quru həcmdən kiçik olmamalıdır. Sınaq aparılmayıbsa, bölməni boş saxlayın. |
| **Təbii nəmlik və ələk keçidləri** | **Təbii nəmlik (%)** dəyərini hazır nəticə kimi yazın və ya aşağıdakı üç kütləni (M₀, M₁, M₂) daxil edin. Hər iki üsul doldurularsa, proqram birbaşa yazılmış faizi istifadə edir. |
| **Gil fraksiyası (%)** | Məlumdursa, laboratoriya nəticəsindəki faizi 0–100 aralığında daxil edin. PI və müsbət gil faizi olduqda aktivlik indeksi **A** hesablanır. |
| **№10 (%)**, **№40 (%)**, **№200 (%)** | Ələkdən **keçən** faizləri daxil edin. Hər üç dəyəri birlikdə yazın. Şərt **№10 ≥ №40 ≥ №200** və hər dəyər üçün **0–100%** aralığıdır. Girişlər kifayət edərsə, proqram ilkin AASHTO qrupu və GI göstəricisini verir. |
| **Nümunənin hazırlanması və müşahidə** | **Hazırlıq** üçün **Yaş** və ya **Quru** seçin, istifadə edilən **Ələk ölçüsü (mm)** dəyərini və lazım olan **Müşahidə** qeydini daxil edin. |

## 4. Önizləmə, saxlama və nəticələrin oxunması

1. **Önizləmə** düyməsinə basın. Hesablanan göstəricilər və QA xəbərdarlıqları formada görünür. Önizləmə bazadakı qeydi dəyişmir.
2. Nümunə kodunu, metodu, ölçmə vahidlərini, tarix və avadanlığı ilkin laboratoriya vərəqi ilə tutuşdurun. Ölçməyə düzəliş etdikdən sonra **Önizləmə**ni yenidən işə salın.
3. İş hələ bitməyibsə, **Qaralamanı saxla** düyməsinə basın. Başlanmış ölçmə sətrinin məcburi xanalarını tamamlayın və ya istifadə olunmayan boş sətri çıxarın. Mövcud hesablanmış qeydi qaralama kimi saxlamaq həmin qeyddəki saxlanmış hesablamanı təmizləyir.
4. Ölçmələr hazırdırsa, **Hesabla və saxla** düyməsinə basın. **Sınaq saxlanıldı.** bildirişini və **Hesablanıb** statusunu yoxlayın. Saxlama uğursuz görünərsə, eyni nümunə üçün yeni sınaq yaratmazdan əvvəl siyahıda qeydin yaranıb-yaranmadığını yoxlayın.
5. Ekranı bağlamazdan, səhifəni yeniləməzdən və ya menyunu dəyişməzdən əvvəl düzəlişləri saxlayın.

| Nəticə | Necə oxunur |
|---|---|
| **LL**, **PL**, **SL** | Müvafiq olaraq axıcılıq, plastiklik və büzülmə hədləri, faizlə. |
| **PI** | Plastiklik indeksi. LL və PL mövcuddursa, onların fərqidir. |
| **LI**, **CI** | Axıcılıq və konsistensiya indeksləri. Təbii nəmlik və müsbət PI tələb olunur. |
| **FI**, **TI** | Axıcılıq və möhkəmlik indeksləri. FI çoxnöqtəli Casagrande-nin uyğun azalan meylindən alınır. TI üçün PI və müsbət FI lazımdır. |
| **A** | Aktivlik indeksi. PI və müsbət gil faizi tələb olunur. |
| **—** | Həmin göstərici hesablanmayıb və ya ona lazım olan giriş çatışmır. |
| **USCS ilkin zona**, **AASHTO ilkin qrup** | Proqramın daxil edilmiş ölçmələrdən çıxardığı ilkin təsnifat nəticələri. Rəsmi təsnifat üçün laboratoriyanın təsdiq prosedurunu tətbiq edin. |

**Axıcılıq qrafiki** ölçülmüş nəmlik nöqtələrini göstərir. Uyğun metodda hesablanmış xətt, istinad nöqtəsi, tənlik və **R²** də görünür. Qrafikdəki nöqtəni yoxlamaq üçün kursoru üzərində saxlayın. Daxili **R² = 0,95** və PL təkrarları üçün **2 faiz bəndi** hədləri tətbiqin QA hədləridir.

## 5. Sınağı tapın, düzəldin və yoxlamaya verin

### Mövcud qeydi tapmaq

1. **Sınaqlar** bölməsini açın.
2. **Nümunə kodu ilə axtar** sahəsinə nümunə kodunu yazıb **Enter** basın. Lazım gəlsə, **Status** və **Metod** filtrlərindən istifadə edin.
3. Nümunə, quyu, metod, tarix və statusu tutuşdurub düzgün sətirdə **Aç** düyməsinə basın. Eyni nümunənin bir neçə sınağı və ya reviziyası ola bilər. Açılan formanın başlığında **R1**, **R2** kimi reviziya nömrəsini yoxlayın.
4. Nəticə tapılmırsa, filtrləri təmizləyin və növbəti cədvəl səhifəsinə baxın. Ən son beş qeydi **İcmal → Son sınaqlar** bölməsindən də açmaq mümkündür.

### Statuslar və növbəti əməliyyat

| Status | Operator üçün növbəti addım |
|---|---|
| **Qaralama** | Ölçmələri tamamlayın, sonra **Hesabla və saxla** seçin. |
| **Hesablanıb** | QA xəbərdarlıqlarına baxın və mühəndisə nümunə kodunu, metodu, tarixi və reviziyanı bildirin. |
| **Yoxlanıb** | Qeyd oxu rejiminə keçir. Mühəndis daxili təsdiq edə bilər. Düzəliş üçün **Yeni reviziya** seçin. |
| **Daxili təsdiq** | Daxili yoxlama tamamlanıb. Düzəliş tələb olunarsa, **Yeni reviziya** açın. İxrac olunan protokol cari versiyada qaralama olaraq qalır. |

### Mövcud ölçmələri dəyişmək

1. Qeyd **Qaralama** və ya **Hesablanıb** statusundadırsa, açıb sahələri düzəldin.
2. **Dəyişiklik səbəbi** sahəsində konkret səbəb yazın, məsələn «İkinci PL təkrarının M₁ dəyəri ilkin vərəqlə tutuşdurulub».
3. **Önizləmə** ilə nəticəni yoxlayın, sonra işi davam etdirmək üçün uyğun saxlama düyməsini seçin.

### Mühəndis yoxlaması və daxili təsdiq

1. Sınağı yaradan hesabdan fərqli mühəndis və ya administrator hesabı **Hesablanıb** statuslu qeydi açır.
2. Mühəndis ilkin vərəqi ölçmələrlə tutuşdurur, **Yoxla** seçir, **Dəyişiklik səbəbi** pəncərəsində yoxlama qeydini yazır və **Təsdiqlə** düyməsinə basır.
3. Status **Yoxlanıb** olduqda, səlahiyyətli yoxlayan şəxs **Daxili təsdiq** düyməsinə basır, səbəbi qeyd edir və **Təsdiqlə** seçir.
4. Daxili təsdiq üçün sınaq tarixində etibarlı kalibrləmə və QA xəbərdarlıqlarının olmaması tələb olunur. Qeyd artıq oxu rejimindədirsə və düzəliş lazımdırsa, yeni reviziya açılır.

### Yeni reviziya yaratmaq

1. **Yoxlanıb** və ya **Daxili təsdiq** statuslu qeydi açın.
2. **Yeni reviziya** düyməsinə basın, səbəbi yazın və **Təsdiqlə** seçin.
3. Proqram ölçmələrin və əsas sahələrin nüsxəsini yeni nömrə ilə **Qaralama** statusunda açır. Köhnə qeyd tarixçədə qalır.
4. Lazım olan sahələri düzəldin, redaktə səbəbini yazın, sonra **Hesabla və saxla** seçin. Yeni reviziya ayrıca yoxlanır. Yoxlayan hesab yeni reviziyanı yaradan hesabdan fərqli olmalıdır.
5. **Yeni reviziya artıq mövcuddur** bildirişi çıxarsa, siyahıya qayıdın və artıq açılmış son reviziyanı tapın.

## 6. Hesabat, audit və qrafiklər

### Hesabat yükləmək

Yükləməzdən əvvəl sınağı saxlayın və düzgün **R** nömrəsini açdığınızı yoxlayın. Yuxarı paneldə format seçin:

| Düymə | Nə üçün istifadə olunur |
|---|---|
| **PDF** | Çap və laboratoriyadaxili baxış üçün qaralama protokol. |
| **XLSX** | Excel-də nəticələrə və xam ölçmələrə baxmaq üçün. Uyğun ölçmə sətirlərində nəmlik düsturu da verilir. |
| **CSV** | Ölçmələri cədvəl və ya başqa sistemdə açmaq üçün mətn formatı. Excel-də sütunlar ayrılmırsa, faylı UTF-8 və vergül ayırıcısı ilə idxal edin. |
| **JSON** | Saxlanmış sınağın ölçmə məlumatlarını və nəticəsini maşınla oxuna bilən formatda götürmək üçün. |

Fayl adı `ATL-…-R1.pdf` nümunəsinə uyğun görünür. Faylı açıb nümunə kodunu, reviziyanı və nəticələri yoxlayın. İxrac bazadakı saxlanmış məlumata əsaslanır. **Önizləmə**də görünən son dəyişiklik yalnız saxladıqdan sonra fayla düşür. Daxili təsdiq edilmiş sınaqların PDF protokolu da **QARALAMA** nişanı ilə çıxır.

### Audit tarixçəsinə baxmaq

Sınağı açın və **Audit** seçin. Cədvəldə əməliyyatı, istifadəçini, səbəbi və vaxtı görə bilərsiniz. Məsələn, ölçmənin kim tərəfindən yeniləndiyini və hansı səbəblə yeni reviziya açıldığını burada yoxlayın.

### Bir neçə nəticəni müqayisə etmək

1. **Qrafiklər** bölməsini açın.
2. **Quyu**, **Metod**, **Başlanğıc tarixi** və **Son tarix** filtrlərindən lazım olanları təyin edin. Tarix filtri sınağın tarixinə görə işləyir.
3. **Dərinlik profili** LL, PL və PI nöqtələrini nümunənin dərinlik intervalının ortasında göstərir. **İlkin plastiklik diaqramı** həm LL, həm PI olan nəticələri göstərir.
4. **Göstərilən nəticələrin statistikası** cədvəlində say, minimum, maksimum, orta, median, standart kənarlaşma və variasiyaya baxın. Statistikalar ekrandakı seçilmiş nəticələrə aiddir. Ekran ən son **500** hesablama ilə məhdudlaşır. Limit bildirişi çıxarsa, daha dar filtr seçin.
5. Qrafikdə **Qaralama** statuslu qeydin nəticəsi görünmür. Eyni sınağın yeni reviziyası hesablanana qədər əvvəlki hesablanmış reviziya qrafikdə qala bilər. Daxili təsdiq vəziyyətini sınağın özündə yoxlayın.

## 7. Addım-addım məşq

Təlim mühitində administratorun ayırdığı məşq nümunəsindən istifadə edin. İşçi bazada real nümunəyə etalon ölçmə yazmayın.

1. **Sınaqlar → Yeni sınaq** açın. Məşq nümunəsini seçin.
2. **Etalon ölçmələr** düyməsinə basın. Forma **Fall Cone · 80 g / 30°**, beş LL nöqtəsi, iki PL təkrarı, 28% təbii nəmlik və 25% gil fraksiyası ilə doldurulur.
3. **Önizləmə** düyməsinə basın. **LL = 40%**, **PL = 22%**, **PI = 18%**, **LI ≈ 0,33**, **CI ≈ 0,67**, **A = 0,72** nəticələrini tutuşdurun. **USCS ilkin zona CL** və axıcılıq qrafikində **R² = 1** görünür. SL sahəsi boş qalır, çünki etalon dəstində SL ölçməsi yoxdur.
4. Məşq qeydini saxlamağa icazə verilibsə, **Hesabla və saxla** düyməsinə basın. Sonra **Sınaqlar** siyahısında nümunə kodu ilə qeydi tapıb açın.
5. **PDF** və **XLSX** düymələrini sınayın. Təlim mühitində ikinci mühəndis hesabı və sınaq tarixinə uyğun kalibrlənmiş cihaz seçilibsə, yoxlama və daxili təsdiq addımlarını da məşq edin.

## 8. Xəta və xəbərdarlıqların həlli

Qırmızı xəta əməliyyatın tamamlanmadığını göstərir. Sarı QA xəbərdarlığı nəticənin hesablanmasına mane olmaya bilər, amma daxili təsdiqi bloklayır. Dəyəri yalnız ilkin vərəq və ya yeni ölçmə əsasında düzəldin.

| Bildiriş və ya hal | Operatorun əməliyyatı |
|---|---|
| **E001–E003**, yaxud kütlə sahəsində doğrulama xətası | Kütlələrin qramla yazıldığını, M₀/M₁/M₂ sırasını və **M₁ ≥ M₂ > M₀ ≥ 0** şərtini yoxlayın. |
| **E004 · Minimum nöqtə sayı** | Seçilmiş metod üzrə kifayət qədər tam və hesablamaya daxil edilmiş LL sətri olmalıdır. Xaric edilmiş sətirlər sayılmır. |
| **E005 · PL, LL-dən böyükdür** | LL metodunu, qab kütlələrini və PL təkrarlarını ilkin vərəqlə müqayisə edin. Lazım gəlsə, təkrar ölçmə üçün mühəndisə müraciət edin. |
| **E006 · PI = 0** | LL və PL bərabərdir. LI və CI boş qalır. İlkin ölçmələri yoxlayın və real nəticə təsdiqlənirsə, mühəndisə bildirin. |
| **E007 · R² aşağıdır**, **E008 · İstinad nöqtəsi diapazondan kənardadır**, **E016 · Meyli yoxlayın** | Zərbə və ya batma dəyərlərini, vahidləri, kütlələri və seçilmiş metodu yoxlayın. Gərəkirsə, laboratoriya qaydasına uyğun ölçməni təkrarlayın. Birnöqtəli Casagrande-də E008 cari profilin daimi xəbərdarlığıdır. |
| **E010 · U xətti**, **E011 · PL təkrarlarının fərqi** | İlkin LL və PL vərəqlərini yenidən tutuşdurun. E011 olduqda PL təkrarlarının ən böyük və ən kiçik nəmliyi arasında fərq 2 faiz bəndindən çoxdur. Ölçmələri süni olaraq uyğunlaşdırmadan nəticəni mühəndislə qiymətləndirin. |
| **E012**, yaxud kodun artıq istifadə edilməsi | Mövcud kodu kataloqda axtarın. Həmin fiziki qeyd üçün mövcud sətri işlədin. Yeni obyekt üçün laboratoriyanın verdiyi düzgün kodu daxil edin. |
| **E013 · Etibarlı kalibrləmə tələb olunur** | Sınaq tarixi ilə seçilmiş cihazın kalibrləmə tarixlərini yoxlayın. Cihaz siyahıda yoxdursa, sənədləri administratora verin. |
| **E014 · Ölçmə daxil edin** və ya etibarsız dəyər | Sınaqda ölçülmüş məlumatı daxil edin. Casagrande üçün müsbət tam zərbə sayı, Fall Cone üçün müsbət batma dərinliyi, PL ölçülüb seçiləndə ən azı iki təkrar tələb olunur. |
| **E015 · Ələk keçidləri azalan qaydada olmalıdır** | **№10 ≥ №40 ≥ №200** şərtini və faizlərin ələkdən keçən paya aid olduğunu yoxlayın. |
| **E017 · Fərqli X qiymətləri tələb olunur** və ya **E017/E018 · SL ölçmələri** | LL üçün fərqli zərbə və ya batma dəyərlərini, SL üçün kütlə, həcm və su sıxlığı sahələrini ilkin vərəqlə tutuşdurun. |
| **Qeyd dəyişib. Yenidən açın.** | Girişlərinizi ilkin vərəqdə saxlayın. Qeydi siyahıdan yenidən açın, son dəyişiklikləri yoxlayın və düzəlişi yenidən edin. |
| **Yeni qeyd**, **Yoxla** və ya **Daxili təsdiq** düyməsi görünmür | Hesab rolunu və sınağın statusunu yoxlayın. Sınağın yaradıcısı həmin sınağı özü yoxlaya və təsdiqləyə bilmir. |
| Sistem açılmır, sessiya bitib və ya fayl yüklənmir | Əvvəl saxlanmamış məlumatları ilkin vərəqdə qoruyun. HTTPS ünvanını, bağlantını və hesabın açıq olduğunu yoxlayın. Problem qalırsa, administratora ekranı, vaxtı, nümunə kodunu, reviziyanı və xəta mətnini göndərin. Parolu göndərməyin. |

## 9. İşi təhvil verməzdən əvvəl

- [ ] Layihə, quyu, nümunə kodu və dərinlik intervalı ilkin sənədlə eynidir.
- [ ] Sınaq tarixi, metod və cihaz təsdiq sənədləri ilə tutuşdurulub.
- [ ] Kütlələr qramla, batma və ələk ölçüsü millimetrlə, nümunə dərinliyi metrlə daxil edilib.
- [ ] LL və PL ölçmələri, xaric edilmiş nöqtələrin səbəbləri və lazım olan əlavə sahələr yoxlanıb.
- [ ] QA xəbərdarlıqları nəzərdən keçirilib. Açıq məsələ varsa, mühəndisə bildirilib.
- [ ] Düzgün qeyd **Hesablanıb** statusunda saxlanıb və yoxlamaya verilən reviziya nömrəsi qeyd edilib.
- [ ] Yüklənmiş hesabat düzgün nümunə və reviziyaya aiddir. Ortaq kompüterdə sistemdən çıxış edilib.
