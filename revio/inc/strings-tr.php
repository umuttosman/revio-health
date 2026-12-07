<?php
/**
 * Türkçe metinler.
 *
 * İçerik kuralı (Sağlık Hizmetlerinde Tanıtım ve Bilgilendirme Faaliyetleri Hakkında Yönetmelik):
 * üstünlük/karşılaştırma ifadesi ("en iyi", "lider", "en kaliteli"), sonuç garantisi, "ağrısız/risksiz" iddiası,
 * fiyat, indirim, kampanya, ülke/fiyat karşılaştırması, hasta yorumu ve önce/sonra görseli kullanılmaz.
 * Metni değiştirirken bu kurala uyun. {company}, {email} ve {address} yer tutucuları Özelleştir ayarlarından doldurulur.
 */

defined( 'ABSPATH' ) || exit;

return array(
	'meta_title'       => 'Revio Health Centre | Türkiye\'de Diş Tedavisi ve Sağlık Turizmi',
	'meta_description' => 'Yurt dışından gelen hastalar için Türkiye\'de diş tedavisi: online ön değerlendirme, yazılı tedavi planı, transfer, konaklama ve tercüman koordinasyonu, dönüş sonrası takip.',
	'og_locale'        => 'tr_TR',

	'skip'      => 'İçeriğe geç',
	'menu'      => 'Menü',
	'close'     => 'Kapat',
	'nav'       => array(
		'about'      => 'Seyahat',
		'treatments' => 'Tedaviler',
		'process'    => 'Süreç',
		'faq'        => 'SSS',
		'contact'    => 'İletişim',
	),
	'lang_label' => 'Dil seçimi',
	'cta_header' => 'Ön değerlendirme',

	'hero_title' => 'Türkiye\'de diş tedavisi, seyahatinizle birlikte planlanır.',
	'hero_text'  => 'Revio Health Centre, yurt dışından gelen hastalar için ağız ve diş sağlığı tedavilerini seyahat planıyla birlikte koordine eder. Online ön değerlendirmeden havalimanı transferine, konaklamadan dönüş sonrası takibe kadar tek bir koordinatörle iletişimde kalırsınız.',
	'hero_cta'   => 'Ön değerlendirme talep edin',
	'hero_cta2'  => 'WhatsApp ile yazın',
	'hero_note'  => 'Tedavi planı, hekim muayenesi ve gerekli tetkikler sonrasında kişiye özel olarak belirlenir.',

	'facts' => array(
		array( 'Diller', 'English, Türkçe' ),
		array( 'Ön değerlendirme', 'Online, röntgen ve fotoğrafla' ),
		array( 'Takip', 'Dönüşünüzden sonra online' ),
	),
	'license_label' => 'Sağlık Turizmi Yetki Belgesi',
	'img'           => array(
		'room'      => 'Kliniğin gün ışığı alan tedavi odası',
		'consult'   => 'Hekim, panoramik röntgeni hastaya ekranda açıklıyor',
		'lab'       => 'Diş laboratuvarında zirkonyum kronun incelenmesi',
		'bosphorus' => 'Sabah saatlerinde İstanbul Boğazı ve vapur',
		'arrival'   => 'Koordinatör, yazılı tedavi planını hastaya teslim ediyor',
	),

	'about_title'  => 'Yurt dışından gelen hastalar için koordinasyon',
	'about_text'   => array(
		'Başka bir ülkeden tedavi için gelmek; tedavinin yanında uçuşu, konaklamayı, şehir içi ulaşımı ve dönüş sonrasını da planlamayı gerektirir.',
		'Revio Health Centre\'da ilk mesajınızdan itibaren size bir hasta koordinatörü atanır. Tedavi planınız hekim muayenesiyle kesinleşir; seyahat ayrıntıları bu plana göre düzenlenir.',
	),
	'about_points' => array(
		array( 'calendar', 'Randevu ve seyahat takvimi', 'Tedavi için gereken süre netleştikten sonra randevularınız ve tahmini kalış süreniz birlikte planlanır.' ),
		array( 'plane', 'Havalimanı ve klinik transferi', 'Havalimanında karşılama ile otel ve klinik arasındaki ulaşım, randevularınıza göre organize edilir.' ),
		array( 'bed', 'Konaklama', 'Klinik yakınındaki konaklama seçenekleri hakkında bilgi verilir; tercihinize göre rezervasyon konusunda yardımcı olunur.' ),
		array( 'globe', 'Tercüman ve iletişim', 'İngilizce ve Türkçe iletişim kurulur; diğer diller için muayene ve tedavi sırasında tercüman desteği planlanabilir.' ),
		array( 'chat', 'Dönüş sonrası takip', 'Ülkenize döndükten sonra koordinatörünüzle iletişimde kalırsınız; gerektiğinde online kontrol görüşmesi planlanır.' ),
	),

	'treat_title' => 'Tedaviler ve tahmini kalış süreleri',
	'treat_intro' => 'Aşağıdaki süreler genel bilgilendirme amaçlıdır ve kişiden kişiye değişir. Size uygun tedavi ve kesin süre, muayene ve gerekli tetkikler sonrasında hekiminiz tarafından belirlenir.',
	'stay_label'  => 'Tahmini kalış',
	'treatments'  => array(
		array( 'implant', 'İmplant tedavisi', 'Eksik dişlerin yerine çene kemiğine yerleştirilen titanyum vida ve üzerine yapılan protezle uygulanan bir tedavi seçeneğidir. Uygunluk; kemik yapısı, genel sağlık durumu ve radyolojik inceleme sonrasında değerlendirilir.', 'Genellikle 2 ziyaret: ilk ziyaret 3–5 gün, iyileşme süresinin ardından (çoğunlukla 3–6 ay sonra) ikinci ziyaret 5–7 gün' ),
		array( 'crown', 'Zirkonyum ve porselen kron', 'Madde kaybı bulunan ya da renk ve biçim sorunu olan dişler için uygulanan kaplama seçenekleridir. Diş hazırlığı ve ölçü alımının ardından laboratuvarda hazırlanır.', '1 ziyaret, genellikle 5–7 gün' ),
		array( 'veneer', 'Lamina (yaprak) kaplama', 'Ön dişlerin ön yüzeyine yapıştırılan ince porselen yapraklardır. Uygulama öncesinde dişlerin durumu ve kapanış ilişkisi değerlendirilir.', '1 ziyaret, genellikle 5–7 gün' ),
		array( 'spark', 'Diş beyazlatma', 'Diş renginin açılması amacıyla klinik ortamında uygulanan işlemdir. Sonuç; diş yapısına ve kişisel alışkanlıklara göre farklılık gösterebilir.', '1–2 gün' ),
		array( 'root', 'Kanal tedavisi', 'Diş pulpasında iltihap veya enfeksiyon bulunan durumlarda dişin ağızda korunmasına yönelik uygulanan tedavidir.', 'Diş başına genellikle 1–3 gün' ),
		array( 'align', 'Ortodonti ve şeffaf plak', 'Diş ve çene konum bozukluklarına yönelik, tel veya şeffaf plaklarla yapılan tedavilerdir. Tedavi süresi vakanın durumuna göre değişir.', 'İlk ziyaret 2–3 gün; tedavi süresince online takip ve ara kontroller' ),
	),
	'treat_note'  => 'Her tedavinin kendine özgü riskleri ve olası yan etkileri vardır. Bu bilgiler, muayene sonrasında hekiminiz tarafından size ayrıca açıklanır.',

	'process_title' => 'Adım adım süreç',
	'steps'         => array(
		array( 'Ön değerlendirme talebi', 'Form veya WhatsApp üzerinden bize ulaşın. Varsa panoramik röntgeninizi ve dişlerinizin fotoğraflarını paylaşabilirsiniz.' ),
		array( 'Online ön değerlendirme', 'Paylaştığınız bilgiler hekimimiz tarafından incelenir; olası tedavi seçenekleri ve tahmini kalış süresi hakkında genel bilgi verilir.' ),
		array( 'Seyahat planlaması', 'Randevu tarihleriniz belirlenir. Uçuşunuza göre transfer, konaklama ve tercüman ihtiyaçlarınız koordinatörünüzle planlanır.' ),
		array( 'Muayene ve tedavi', 'Klinikte muayene ve gerekli tetkikler yapılır. Yazılı tedavi planı ve onam formu sizinle paylaşılır; tedavi onayınızla başlar.' ),
		array( 'Dönüş ve takip', 'Tedavi sonrası bakım bilgileri verilir. Ülkenize döndükten sonra online kontrol görüşmeleri planlanabilir.' ),
	),
	'process_note'  => 'Online ön değerlendirme bilgilendirme amaçlıdır; muayene, teşhis ve tedavinin yerine geçmez.',

	'faq_title' => 'Sık sorulan sorular',
	'faq'       => array(
		array( 'Türkiye\'de ne kadar kalmam gerekir?', 'Süre, uygulanacak tedaviye göre değişir; tedaviler listesinde her tedavi için tahmini kalış süresini görebilirsiniz. Size özel süre, ön değerlendirme ve muayene sonrasında netleşir.' ),
		array( 'Ücret bilgisini online alabilir miyim?', 'Ücret, uygulanacak tedaviye ve muayene bulgularına göre belirlenir. Ön değerlendirmenin ardından olası tedavi seçenekleri hakkında genel bilgi paylaşılır; kesin tedavi planı ve ücret, muayene sonrasında yazılı olarak sunulur.' ),
		array( 'Türkiye\'ye gelmek için vize gerekir mi?', 'Vize gereklilikleri vatandaşlığınıza göre değişir. Seyahatinizi planlamadan önce T.C. Dışişleri Bakanlığı\'nın resmi vize bilgilerini kontrol etmenizi öneririz. Randevu belgesi gerekirse koordinatörünüz yardımcı olur.' ),
		array( 'Yanımda refakatçi getirebilir miyim?', 'Evet. Refakatçinizin transfer ve konaklama planlaması da sizinle birlikte yapılabilir.' ),
		array( 'Tedaviden sonra hemen uçabilir miyim?', 'Birçok diş tedavisinden sonra uçmak mümkündür. Cerrahi işlemlerden sonra dönüş uçuşunuzun zamanı, hekiminizin önerisine göre planlanır.' ),
		array( 'Yanımda hangi belgeleri getirmeliyim?', 'Pasaportunuz, varsa son dönemde çekilmiş röntgenleriniz, düzenli kullandığınız ilaçların listesi ve sağlık geçmişinize ilişkin raporlarınız.' ),
		array( 'Ülkeme döndükten sonra bir sorun yaşarsam ne olur?', 'Dönüşünüzden sonra da koordinatörünüzle iletişimde kalabilirsiniz. Hekiminizin değerlendirmesine göre online görüşme veya klinik kontrolü planlanır.' ),
		array( 'Kişisel verilerim nasıl işleniyor?', 'Paylaştığınız bilgiler 6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında, yalnızca talebinizin yanıtlanması ve tedavi ile seyahat sürecinizin planlanması amacıyla işlenir. Ayrıntılar için Aydınlatma Metni\'ni inceleyebilirsiniz.' ),
	),

	'contact_title' => 'Ön değerlendirme talebi',
	'contact_text'  => 'Formu doldurun; koordinatörünüz sizinle iletişime geçsin. Varsa panoramik röntgeninizi ve dişlerinizin fotoğraflarını WhatsApp veya e-posta ile iletebilirsiniz.',
	'f_name'        => 'Ad soyad',
	'f_email'       => 'E-posta',
	'f_phone'       => 'Telefon',
	'f_cc'          => 'Ülke kodu',
	'f_cc_search'   => 'Ülke ara',
	'f_cc_empty'    => 'Ülke bulunamadı',
	'f_country'     => 'Yaşadığınız ülke',
	'f_treatment'   => 'İlgilendiğiniz tedavi',
	'f_treatment_0' => 'Seçiniz',
	'f_treatment_x' => 'Emin değilim',
	'f_travel'      => 'Planladığınız seyahat zamanı',
	'f_travel_ph'   => 'Örn. Mart 2027',
	'f_message'     => 'Mesajınız',
	'f_message_ph'  => 'Kısaca durumunuzu yazabilirsiniz.',
	'f_consent'     => 'Paylaştığım bilgilerin (sağlık verilerim dahil) talebimin yanıtlanması amacıyla işlenmesine açık rıza veriyorum.',
	'f_kvkk_link'   => 'Aydınlatma Metni',
	'f_kvkk_pre'    => 'Kişisel verilerinizin işlenmesine ilişkin bilgi için',
	'f_kvkk_post'   => '\'ni inceleyebilirsiniz.',
	'f_submit'      => 'Gönder',
	'form_ok'       => 'Talebiniz alındı. Koordinatörünüz en kısa sürede sizinle iletişime geçecek.',
	'form_missing'  => 'Lütfen ad soyad, geçerli bir e-posta veya telefon ve açık rıza onayını doldurun.',
	'form_limit'    => 'Kısa sürede çok sayıda talep gönderildi. Lütfen biraz sonra tekrar deneyin veya WhatsApp ile yazın.',
	'form_error'    => 'Talebiniz gönderilemedi. Lütfen tekrar deneyin veya WhatsApp ile yazın.',

	'c_phone'    => 'Telefon',
	'c_whatsapp' => 'WhatsApp',
	'c_email'    => 'E-posta',
	'c_address'  => 'Adres',
	'c_hours'    => 'Çalışma saatleri',
	'wa_text'    => 'Merhaba, Türkiye\'de diş tedavisi süreci hakkında bilgi almak istiyorum.',

	'footer_disclaimer' => 'Bu web sitesindeki içerikler yalnızca genel bilgilendirme amaçlıdır; teşhis veya tedavi önerisi niteliği taşımaz. Teşhis ve tedavi için hekim muayenesi gereklidir.',
	'footer_company'    => 'Unvan',
	'footer_manager'    => 'Mesul Müdür',
	'footer_permit'     => 'Ruhsat / Faaliyet İzni',
	'footer_kvkk'       => 'KVKK Aydınlatma Metni',
	'footer_rights'     => 'Tüm hakları saklıdır.',

	'kvkk_title' => 'Kişisel Verilerin İşlenmesine İlişkin Aydınlatma Metni',
	'kvkk_body'  => array(
		'Bu aydınlatma metni, 6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca veri sorumlusu sıfatıyla {company} ("Revio Health Centre") tarafından hazırlanmıştır.',
		'İşlenen veriler: Ad soyad, e-posta adresi, telefon numarası, yaşadığınız ülke, ilgilendiğiniz tedavi, planladığınız seyahat zamanı ve mesajınızda paylaştığınız bilgiler. Mesajınızda veya sonradan ilettiğiniz röntgen ve fotoğraflarda sağlık verileriniz yer alabilir.',
		'İşleme amaçları: Ön değerlendirme talebinizin yanıtlanması, ön değerlendirmenin yapılması, randevu, transfer ve konaklama planlamasının yapılması, sizinle iletişim kurulması ve yasal yükümlülüklerin yerine getirilmesi.',
		'Hukuki sebepler: Sağlık verileriniz KVKK m.6 kapsamında açık rızanıza dayanılarak; diğer kişisel verileriniz KVKK m.5/2 kapsamında bir sözleşmenin kurulması ile doğrudan ilgili olması, hukuki yükümlülüğün yerine getirilmesi ve meşru menfaat hukuki sebeplerine dayanılarak işlenir.',
		'Aktarım: Verileriniz, yukarıdaki amaçlarla sınırlı olarak tedavi sürecinde görev alan hekim ve sağlık personeline, transfer ve konaklama hizmeti sağlayıcılarına, yetkili kamu kurumlarına ve hizmet aldığımız barındırma ve iletişim altyapısı sağlayıcılarına aktarılabilir. Yurt dışına aktarım, KVKK m.9 hükümlerine uygun şekilde yapılır.',
		'Toplama yöntemi: Verileriniz web sitemizdeki form, WhatsApp, e-posta ve telefon kanallarıyla elektronik ortamda toplanır.',
		'Haklarınız: KVKK m.11 kapsamında verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, düzeltilmesini veya silinmesini isteme, işlemeye itiraz etme ve zarara uğramanız halinde tazminat talep etme haklarına sahipsiniz. Taleplerinizi {email} adresine veya {address} adresine yazılı olarak iletebilirsiniz.',
	),
);
