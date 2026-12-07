# reviohealthcentre.com: WordPress teması

Tek sayfalık, Türkçe ve İngilizce iki dilli WordPress teması. Çalışması için eklenti gerekmez.

- Türkçe: `reviohealthcentre.com/`
- İngilizce: `reviohealthcentre.com/en/`

## Canlı test linki

https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/umuttosman/revio-health/main/blueprint.json

Link, temayı bu repodan çekip tarayıcıda geçici bir WordPress kurar (ilk açılış 20-40 sn sürebilir). Herkes kendi kopyasını görür; form gönderimleri kaydedilmez, e-posta gitmez. İngilizce sürüm: açılan sitede sağ üstteki EN.

## Kurulum

1. Sunucuya WordPress'i kurun.
2. **Görünüm > Temalar > Yeni ekle > Tema yükle** menüsünden `revio-theme.zip` dosyasını yükleyip etkinleştirin.
3. **Ayarlar > Kalıcı bağlantılar** ekranında "Yazı adı" seçeneğini işaretleyip kaydedin. `/en/` adresi bu ayarla çalışır.
4. **Görünüm > Özelleştir > Revio: İletişim ve Yasal Bilgiler** bölümünde telefon, WhatsApp, e-posta, adres, mesul müdür, ruhsat ve Sağlık Turizmi Yetki Belgesi numarasını girin. Boş bırakılan alanlar sitede görünmez.
5. Tema, brand kit'teki Revio logosunu ("by ballıpınar" olmadan) kendisi gösterir. Farklı bir logo gerekirse **Özelleştir > Site kimliği > Logo** alanından yüklenebilir.

## Form

- Form talepleri yönetim panelinde **Talepler** menüsüne kaydedilir. E-posta gönderilemese bile talep kaybolmaz.
- Bildirim e-postası Özelleştir'deki "Form bildirimlerinin gideceği e-posta" adresine gider. Bu alan boşsa yönetici e-postası kullanılır.
- Sunucudan e-posta gitmiyorsa bir SMTP eklentisi kurun (ör. WP Mail SMTP).
- Spam koruması için gizli alan, en kısa doldurma süresi ve IP başına saatte 5 talep sınırı vardır.
- Telefon alanında bayraklı ülke kodu seçici vardır (edvido-global-fe'deki gibi). Türkçe sayfada varsayılan Türkiye (+90), İngilizce sayfada Birleşik Krallık (+44); üstte TR, GB, DE, NL, BE, FR, IE, US, altında tüm ülkeler alfabetik. Ülke adı veya alan koduyla aranabilir. Numara kayda uluslararası biçimde düşer (07700… → +44 7700…). Alan kodları `revio/inc/dial-codes.php`, bayraklar `revio/assets/img/flags.png`.

## Metinleri düzenleme

Bütün metinler iki dosyada bulunur: `revio/inc/strings-tr.php` ve `revio/inc/strings-en.php`. Tedaviler, süreç adımları, SSS ve KVKK metni de bu dosyalardadır.

**İçerik kuralı:** Metinler Sağlık Hizmetlerinde Tanıtım ve Bilgilendirme Faaliyetleri Hakkında Yönetmelik'e göre yazıldı. Değişiklik yaparken şunlar eklenmemeli:

- Üstünlük ve karşılaştırma ifadeleri ("en iyi", "en kaliteli", "lider", "1 numara")
- Sonuç garantisi, "ağrısız" ya da "risksiz" gibi iddialar
- Fiyat, indirim, kampanya, "ücretsiz" teklif veya paket fiyatı
- Hasta yorumu, önce/sonra fotoğrafı
- "Hemen", "kaçırmayın" gibi yönlendirici ifadeler

## Yayından önce

- [ ] Mesul müdür, ruhsat ve yetki belgesi bilgilerini girin. Bu bilgilerin sitede bulunması zorunludur.
- [ ] KVKK aydınlatma metnini (TR/EN) bir hukukçuya kontrol ettirin. Mevcut metin bir şablondur.
- [ ] Tedavi listesinin klinikte gerçekten sunulan hizmetlerle aynı olduğunu kontrol edin. Liste şu an diş tedavilerini kapsıyor.
- [ ] Analytics veya Pixel eklenecekse çerez onay bandı da eklenmelidir. Tema şu an çerez kullanmıyor.

## Tasarım kontrolü

Tasarım, yapay zekâ ürünü arayüzlerde sık görülen kalıpları arayan [Impeccable](https://github.com/pbakaus/impeccable) aracıyla kontrol edildi. Türkçe ve İngilizce sayfalarda, masaüstü ve 390px mobil genişlikte bulgu çıkmadı. Değişiklik yaptıktan sonra aynı kontrol için:

    npx impeccable detect http://<site-adresi>/
    npx impeccable detect --viewport 390x844 http://<site-adresi>/en/

Fotoğraflar `revio/assets/img/` klasöründe durur: `room.jpg`, `consult.jpg`, `lab.jpg`, `bosphorus.jpg`, `arrival.jpg`. Klasörde olmayan fotoğrafın alanı sitede gösterilmez.

## Logo ve marka dosyaları

`brand/` klasöründe brand kit'ten (BP_RevioHealthCentre.pdf) çıkarılmış vektör logolar var ("by ballıpınar" olmadan): `revio-logo.svg` (açık zemin), `revio-logo-koyu-zemin.svg`, `revio-logo-gri.svg`, web için sıkı yerleşimli `revio-logo-kompakt-acik-zemin.svg` / `revio-logo-kompakt-koyu-zemin.svg`, yalnız işaret `revio-mark.svg`, PNG'ler `revio-logo-acik-zemin.png` / `revio-logo-koyu-zemin.png` (şeffaf), profil simgesi `revio-icon.svg` / `revio-icon-512.png` ve 1200×630 paylaşım görselleri `revio-share-tr.jpg` / `revio-share-en.jpg`. Tema, site simgesini ve paylaşım görselini kendisi ekler; panelde Görünüm > Özelleştir > Site kimliği altından "Site simgesi" yüklenirse o kullanılır.
