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
	'meta_title'       => 'Revio Health Centre | Diş Tedavisi İçin Hasta Danışmanlığı',
	'meta_description' => 'Türkiye\'de yaşayan ve yurt dışından gelen hastaları diş tedavisi için anlaşmalı kliniklerle buluşturan hasta danışmanlığı: ön değerlendirme, randevu, transfer, konaklama ve takip koordinasyonu.',
	'og_locale'        => 'tr_TR',

	'skip'      => 'İçeriğe geç',
	'menu'      => 'Menü',
	'close'     => 'Kapat',
	'nav'       => array(
		'about'      => 'Hizmetimiz',
		'treatments' => 'Tedaviler',
		'process'    => 'Süreç',
		'faq'        => 'SSS',
		'contact'    => 'İletişim',
	),
	'lang_label' => 'Dil seçimi',
	'cta_header' => 'Ön değerlendirme',

	'hero_title' => 'Diş tedaviniz için sizi anlaşmalı kliniklerle buluşturuyoruz.',
	'hero_text'  => 'Revio Health Centre bir hasta danışmanlık şirketidir. Türkiye\'de yaşayan ya da yurt dışından gelen hastaları, ağız ve diş sağlığı tedavileri için anlaşmalı kliniklerle buluşturur. Ön değerlendirme talebinden randevuya, gerekirse ulaşım ve konaklamadan tedavi sonrası takibe kadar tek bir danışmanla iletişimde kalırsınız.',
	'hero_cta'   => 'Ön değerlendirme talep edin',
	'hero_cta2'  => 'WhatsApp ile yazın',
	'hero_note'  => 'Revio Health Centre sağlık hizmeti sunmaz. Muayene, teşhis ve tedavi; anlaşmalı kliniklerde, o kliniklerin hekimleri tarafından yapılır.',

	'facts' => array(
		array( 'Hizmet', 'Danışmanlık ve koordinasyon' ),
		array( 'Hastalar', 'Türkiye\'den ve yurt dışından' ),
		array( 'Diller', 'Türkçe, English' ),
	),
	'license_label' => 'Sağlık Turizmi Yetki Belgesi',
	'img'           => array(
		'room'      => 'Anlaşmalı kliniklerden birinde gün ışığı alan tedavi odası',
		'consult'   => 'Hekim, panoramik röntgeni hastaya ekranda açıklıyor',
		'lab'       => 'Diş laboratuvarında zirkonyum kronun incelenmesi',
		'bosphorus' => 'Sabah saatlerinde İstanbul Boğazı ve vapur',
		'arrival'   => 'Danışman, klinikten gelen yazılı tedavi planını hastayla birlikte inceliyor',
	),

	'about_title'  => 'Klinik değil, hasta danışmanlığı',
	'about_text'   => array(
		'Revio Health Centre bir klinik değil, hasta danışmanlık şirketidir. Ağız ve diş sağlığı alanında birlikte çalıştığımız anlaşmalı kliniklerle sizi buluşturur, randevudan tedavi sonrasına kadar süreci sizinle birlikte koordine ederiz.',
		'İster Türkiye\'de yaşayın ister yurt dışından gelin; ilk mesajınızdan itibaren bir hasta danışmanı sizinle ilgilenir. Tedavi planınız klinikteki hekim muayenesiyle kesinleşir; randevu ve seyahat ayrıntıları bu plana göre düzenlenir.',
	),
	'about_points' => array(
		array( 'pin', 'Anlaşmalı klinikle buluşma', 'Talebiniz ve paylaştığınız bilgiler doğrultusunda, anlaşmalı kliniklerden ihtiyacınıza uygun olanla görüşmeniz planlanır.' ),
		array( 'calendar', 'Randevu takvimi', 'Muayene ve tedavi randevularınız, size uygun tarihlere göre klinikle birlikte planlanır.' ),
		array( 'plane', 'Ulaşım ve konaklama', 'Şehir dışından veya yurt dışından geliyorsanız havalimanı karşılama, klinik transferi ve konaklama konusunda yardımcı olunur.' ),
		array( 'globe', 'Tercüman ve iletişim', 'Türkçe ve İngilizce iletişim kurulur; diğer diller için muayene ve tedavi sırasında tercüman desteği planlanabilir.' ),
		array( 'chat', 'Tedavi sonrası takip', 'Tedaviniz tamamlandıktan sonra da danışmanınızla iletişimde kalırsınız; gerektiğinde kontrol randevusu veya online görüşme planlanır.' ),
	),

	'treat_title' => 'Anlaşmalı kliniklerdeki tedaviler',
	'treat_intro' => 'Aşağıdaki tedaviler anlaşmalı kliniklerde uygulanır. Süreler genel bilgilendirme amaçlıdır ve kişiden kişiye değişir; size uygun tedavi ve kesin süre, muayene ve gerekli tetkikler sonrasında klinikteki hekiminiz tarafından belirlenir.',
	'stay_label'  => 'Tahmini süre',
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
		array( 'Talebiniz', 'Form, WhatsApp veya telefonla bize ulaşın. Varsa panoramik röntgeninizi ve dişlerinizin fotoğraflarını paylaşabilirsiniz.' ),
		array( 'Ön değerlendirme', 'Paylaştığınız bilgiler anlaşmalı klinikteki hekim tarafından incelenir; olası tedavi seçenekleri ve tahmini süre hakkında genel bilgi verilir.' ),
		array( 'Randevu ve planlama', 'Klinik randevunuz belirlenir. Şehir dışından veya yurt dışından geliyorsanız transfer, konaklama ve tercüman ihtiyaçlarınız danışmanınızla planlanır.' ),
		array( 'Muayene ve tedavi', 'Anlaşmalı klinikte muayene ve gerekli tetkikler yapılır. Yazılı tedavi planı ve onam formu klinik tarafından sizinle paylaşılır; tedavi onayınızla başlar.' ),
		array( 'Takip', 'Tedavi sonrası bakım bilgileri klinik tarafından verilir. Danışmanınız kontrol randevularınızın planlanmasında yardımcı olur.' ),
	),
	'process_note'  => 'Ön değerlendirme bilgilendirme amaçlıdır; muayene, teşhis ve tedavinin yerine geçmez.',

	'faq_title' => 'Sık sorulan sorular',
	'faq'       => array(
		array( 'Revio Health Centre bir klinik mi?', 'Hayır. Revio Health Centre bir hasta danışmanlık şirketidir ve sağlık hizmeti sunmaz. Sizi anlaşmalı kliniklerle buluşturur, randevu ve seyahat sürecinizi koordine eder. Muayene, teşhis ve tedavi; anlaşmalı kliniklerde, o kliniklerin hekimleri tarafından ve kliniklerin sorumluluğunda yapılır.' ),
		array( 'Türkiye\'de yaşıyorum; bu hizmetten yararlanabilir miyim?', 'Evet. Türkiye\'de yaşayan hastalara da hizmet veriyoruz. Anlaşmalı kliniklerden ihtiyacınıza uygun olanla randevunuzu planlar, şehir dışından geliyorsanız ulaşım ve konaklama konusunda da yardımcı oluruz.' ),
		array( 'Tedavi için ne kadar süre ayırmam gerekir?', 'Süre, uygulanacak tedaviye göre değişir; tedaviler listesinde her tedavi için tahmini süreyi görebilirsiniz. Size özel süre, ön değerlendirme ve muayene sonrasında netleşir.' ),
		array( 'Ücret bilgisini online alabilir miyim?', 'Tedavi ücreti, uygulanacak tedaviye ve muayene bulgularına göre klinik tarafından belirlenir. Ön değerlendirmenin ardından olası tedavi seçenekleri hakkında genel bilgi paylaşılır; kesin tedavi planı ve ücret, muayene sonrasında klinik tarafından yazılı olarak sunulur.' ),
		array( 'Yurt dışından geliyorum; vize gerekir mi?', 'Vize gereklilikleri vatandaşlığınıza göre değişir. Seyahatinizi planlamadan önce T.C. Dışişleri Bakanlığı\'nın resmi vize bilgilerini kontrol etmenizi öneririz. Randevu belgesi gerekirse danışmanınız yardımcı olur.' ),
		array( 'Yanımda refakatçi getirebilir miyim?', 'Evet. Refakatçinizin ulaşım ve konaklama planlaması da sizinle birlikte yapılabilir.' ),
		array( 'Tedaviden sonra hemen yolculuk yapabilir miyim?', 'Birçok diş tedavisinden sonra yolculuk yapmak mümkündür. Cerrahi işlemlerden sonra dönüş zamanınız, hekiminizin önerisine göre planlanır.' ),
		array( 'Yanımda hangi belgeleri getirmeliyim?', 'Kimlik belgeniz veya pasaportunuz, varsa son dönemde çekilmiş röntgenleriniz, düzenli kullandığınız ilaçların listesi ve sağlık geçmişinize ilişkin raporlarınız.' ),
		array( 'Tedaviden sonra bir sorun yaşarsam ne olur?', 'Tedavinizden sonra da danışmanınızla iletişimde kalabilirsiniz. Hekiminizin değerlendirmesine göre klinikte kontrol veya online görüşme planlanır.' ),
		array( 'Kişisel verilerim nasıl işleniyor?', 'Paylaştığınız bilgiler 6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında, yalnızca talebinizin yanıtlanması ve anlaşmalı klinikle randevu ve seyahat sürecinizin planlanması amacıyla işlenir. Ayrıntılar için Aydınlatma Metni\'ni inceleyebilirsiniz.' ),
	),

	'contact_title' => 'Ön değerlendirme talebi',
	'contact_text'  => 'Formu doldurun; danışmanınız sizinle iletişime geçsin. Varsa panoramik röntgeninizi ve dişlerinizin fotoğraflarını WhatsApp veya e-posta ile iletebilirsiniz.',
	'f_name'        => 'Ad soyad',
	'f_email'       => 'E-posta',
	'f_phone'       => 'Telefon',
	'f_cc'          => 'Ülke kodu',
	'f_cc_search'   => 'Ülke ara',
	'f_cc_empty'    => 'Ülke bulunamadı',
	'f_country'     => 'Yaşadığınız şehir / ülke',
	'f_treatment'   => 'İlgilendiğiniz tedavi',
	'f_treatment_0' => 'Seçiniz',
	'f_treatment_x' => 'Emin değilim',
	'f_travel'      => 'Planladığınız tedavi zamanı',
	'f_travel_ph'   => 'Örn. Mart 2027',
	'f_message'     => 'Mesajınız',
	'f_message_ph'  => 'Kısaca durumunuzu yazabilirsiniz.',
	'f_consent'     => 'Paylaştığım bilgilerin (sağlık verilerim dahil) talebimin yanıtlanması amacıyla işlenmesine açık rıza veriyorum.',
	'f_kvkk_link'   => 'Aydınlatma Metni',
	'f_kvkk_pre'    => 'Kişisel verilerinizin işlenmesine ilişkin bilgi için',
	'f_kvkk_post'   => '\'ni inceleyebilirsiniz.',
	'f_submit'      => 'Gönder',
	'form_ok'       => 'Talebiniz alındı. Danışmanınız en kısa sürede sizinle iletişime geçecek.',
	'form_missing'  => 'Lütfen ad soyad, geçerli bir e-posta veya telefon ve açık rıza onayını doldurun.',
	'form_limit'    => 'Kısa sürede çok sayıda talep gönderildi. Lütfen biraz sonra tekrar deneyin veya WhatsApp ile yazın.',
	'form_error'    => 'Talebiniz gönderilemedi. Lütfen tekrar deneyin veya WhatsApp ile yazın.',

	'c_phone'    => 'Telefon',
	'c_whatsapp' => 'WhatsApp',
	'c_email'    => 'E-posta',
	'c_address'  => 'Adres',
	'c_hours'    => 'Çalışma saatleri',
	'wa_text'    => 'Merhaba, diş tedavisi için anlaşmalı klinikler ve süreç hakkında bilgi almak istiyorum.',

	'footer_disclaimer' => 'Revio Health Centre bir hasta danışmanlık şirketidir ve sağlık hizmeti sunmaz. Tedaviler anlaşmalı sağlık kuruluşlarında, o kuruluşların hekimleri tarafından uygulanır. Bu sitedeki içerikler genel bilgilendirme amaçlıdır; teşhis veya tedavi önerisi niteliği taşımaz.',
	'footer_company'    => 'Unvan',
	'footer_manager'    => 'Mesul Müdür',
	'footer_permit'     => 'Ruhsat / Faaliyet İzni',
	'footer_kvkk'       => 'KVKK Aydınlatma Metni',
	'footer_rights'     => 'Tüm hakları saklıdır.',

	'kvkk_title' => 'Kişisel Verilerin İşlenmesine İlişkin Aydınlatma Metni',
	'kvkk_body'  => array(
		'Bu aydınlatma metni, 6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca veri sorumlusu sıfatıyla {company} ("Revio Health Centre") tarafından hazırlanmıştır.',
		'İşlenen veriler: Ad soyad, e-posta adresi, telefon numarası, yaşadığınız şehir veya ülke, ilgilendiğiniz tedavi, planladığınız tedavi zamanı ve mesajınızda paylaştığınız bilgiler. Mesajınızda veya sonradan ilettiğiniz röntgen ve fotoğraflarda sağlık verileriniz yer alabilir.',
		'İşleme amaçları: Ön değerlendirme talebinizin yanıtlanması, ön değerlendirme için bilgilerinizin anlaşmalı klinikle paylaşılması, randevu, transfer ve konaklama planlamasının yapılması, sizinle iletişim kurulması ve yasal yükümlülüklerin yerine getirilmesi.',
		'Hukuki sebepler: Sağlık verileriniz KVKK m.6 kapsamında açık rızanıza dayanılarak; diğer kişisel verileriniz KVKK m.5/2 kapsamında bir sözleşmenin kurulması ile doğrudan ilgili olması, hukuki yükümlülüğün yerine getirilmesi ve meşru menfaat hukuki sebeplerine dayanılarak işlenir.',
		'Aktarım: Verileriniz, yukarıdaki amaçlarla sınırlı olarak anlaşmalı kliniklere ve tedavi sürecinde görev alan hekim ve sağlık personeline, transfer ve konaklama hizmeti sağlayıcılarına, yetkili kamu kurumlarına ve hizmet aldığımız barındırma ve iletişim altyapısı sağlayıcılarına aktarılabilir. Yurt dışına aktarım, KVKK m.9 hükümlerine uygun şekilde yapılır.',
		'Toplama yöntemi: Verileriniz web sitemizdeki form, WhatsApp, e-posta ve telefon kanallarıyla elektronik ortamda toplanır.',
		'Haklarınız: KVKK m.11 kapsamında verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, düzeltilmesini veya silinmesini isteme, işlemeye itiraz etme ve zarara uğramanız halinde tazminat talep etme haklarına sahipsiniz. Taleplerinizi {email} adresine veya {address} adresine yazılı olarak iletebilirsiniz.',
	),
);
