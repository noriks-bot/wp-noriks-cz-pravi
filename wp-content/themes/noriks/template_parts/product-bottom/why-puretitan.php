<?php
/**
 * NORIKS PureTitan — tava od 100 % cistog titana bez premaza: why sekcije po strukturi originala
 * (titanoxufficiale.com/products/padella-100-titanio-puro-titanox-it).
 *
 * STRUKTURA ORIGINALA:
   1. "IN AZIONE": naslov + vodoravni karusel 5 pokoncnih videov kuhanja - pri nas enako (5 videov originala, karusel s puscicami)
   2. "Hanno ritrovato il piacere di cucinare" + ocena + karusel kartic kupcev (fotografija ali video zgoraj, citat, ime, preverjen kupec) - pri nas enako, 6 kartic (videi in fotografije originala; znamka na etiketi in vrecki zamenjana z NORIKS, fotografije z vidno tujo znamko izpuscene); tuja ocena/stevilo mnenj zamenjana z nasim (4,8 / 1.081)
   3. trak logotipov medijev (ticker) - IZPUSCENO: tuje znamke medijev
   4. "7 MOTIVI": naslov + 7 ostevilcenih vrstic slika/video ob besedilu - pri nas 7 vrstic cik-cak z mediji originala (4 videi, 3 slike); "dozivljenjsko jamstvo" zamenjano z izdrzljivostjo, zdravstvene trditve izpuscene
   5. gumb CTA - IZPUSCENO (brez CTA blokov)
   6. "IL PROBLEMA": naslov + 3 kartice s sliko v vrsti (lijepljenje, premaz v hrani, nova tava vsake 2 godine) - pri nas enako, 3 kartice z ikonami in slikami originala
   7. slideshow brez vsebine - IZPUSCENO
   8. "RECENSIONI DEI CLIENTI": karusel tekstnih mnenj z zvezdicami, naslovom in imenom - pri nas mreza 6 kartic mnenj (3 v vrsti) + nasa ocena
   9. promo slika ustanovitelja s tujo znamko in akcijo - IZPUSCENO (tuja znamka, akcija)
  10. ponovljena nakupna skatla - IZPUSCENO (je ze zgoraj)
  11. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
  12. "OFFERTA LIMITATA" z odstevalnikom - IZPUSCENO (promo)
  13. 4 ikone (brezplacna dostava, podpora, 30 dni, varno placilo) - pri nas skupna sekcija NORIKS pogoji na koncu
 * BARVA ORIGINALA: #273b84 (temno modre oznake in gumbi na infografikah originala); svetel ton za --bg #eef1f8, akcent #273b84
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wspt_tema = get_template_directory_uri();
$wspt_img = $wspt_tema . '/img/puretitan/';
$wspt_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
$wspt_vid = function ( $pot ) use ( $wspt_tema ) {
	return '<video src="' . esc_url( $wspt_tema . $pot ) . '" poster="' . esc_url( $wspt_tema . str_replace( '.mp4', '.jpg', $pot ) ) . '" autoplay muted loop playsinline webkit-playsinline preload="metadata"></video>';
};
$wspt_razlogi = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-1.mp4', 'znacka' => 'Bez povlaku', 'naslov' => 'Povrch, na kterém se <em>nic nepřichytí</em>',
		'p' => array( 'Čistý titan k jídlu přirozeně málo přilne a kovaný povrch pánve tvoří tisíce drobných výstupků, které omezují kontakt jídla se dnem. Právě díky této kombinaci se vejce, ryby i maso oddělí samy – bez jakéhokoli povlaku.',
			'Nepotřebujete zvláštní triky ani dlouhé předehřívání jako u běžné nerezové pánve. Vaříte normálně, obrátíte obracečkou a jídlo klouže.' ),
		'zak' => 'Vejce sklouzne z pánve – i bez povlaku.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-2.webp', 'alt' => 'Klasická pánev s poškozeným povlakem a pánev z čistého titanu na plynovém sporáku', 'znacka' => 'Bez PFAS', 'naslov' => 'Bez povlaku – <em>bez PFAS, PTFE a PFOA</em>',
		'p' => array( 'U klasické pánve se povlak časem opotřebuje a jeho drobné kousky končí v jídle. NORIKS PureTitan nemá žádný povlak, který by se mohl loupat – vaříte přímo na povrchu z čistého titanu.',
			'Žádná chemická vrstva, žádná impregnace a žádné skryté přísady. V pánvi je jen to, co jste do ní dali: vaše jídlo.' ),
		'zak' => 'Jen titan a vaše jídlo – nic mezi tím.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-3.webp', 'alt' => 'Losos s těstovinami v pánvi z čistého titanu', 'znacka' => 'Rovnoměrně', 'naslov' => 'Titan pro <em>plnější chuť</em>',
		'p' => array( 'Pánev se rychle zahřeje a teplo se rovnoměrně rozloží po celém dně – bez studených okrajů a připáleného středu. Maso získá krásnou kůrku, zelenina se opeče a šťávy zůstanou v jídle.',
			'Rovnoměrné pečení znamená méně míchání a méně hádání: jídlo je propečené stejně od okraje ke středu a má plnější chuť.' ),
		'zak' => 'Stejně propečené od okraje ke středu.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-4-cz.webp?v=2', 'alt' => 'Vejce smažené na klasické pánvi se spoustou oleje a na titanové pánvi s trochou oleje', 'znacka' => '', 'naslov' => '<em>3krát méně</em> oleje',
		'p' => array( 'Už nemusíte jídlo topit v oleji, aby se vám povedlo. Kovaný povrch potřebuje pro stejný výsledek jen kapku tuku – vejce, palačinka ani steak se nepřichytí ani s trochou oleje.',
			'Méně oleje v pánvi znamená lehčí jídlo na talíři a méně mastných skvrn na sporáku.' ),
		'zak' => 'Stačí kapka oleje.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-5.mp4', 'znacka' => 'Všechny varné desky', 'naslov' => 'Pro <em>všechny typy varných desek</em>',
		'p' => array( 'Indukce, plyn, elektrická plotna, sklokeramika nebo trouba – pánev funguje na všech typech varných desek a do vaší kuchyně bez potíží zapadne.',
			'Dno pánve je uzpůsobené pro indukci a v troubě vydrží až 260 °C. Maso opečete na sporáku a dokončíte v troubě – ve stejné pánvi.' ),
		'zak' => 'Jedna pánev na sporák i do trouby.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-6.mp4', 'znacka' => 'Myčka nádobí', 'naslov' => 'Vyčistíte ji <em>za pár sekund</em>',
		'p' => array( 'Teplá voda, trocha saponátu a jeden tah houbičkou – a pánev je jako nová. Jídlo se nepřichytí ani nepřipálí, takže odpadá drhnutí i namáčení přes noc.',
			'Pánev je vhodná i do myčky, ale tu nejspíš ani nebudete potřebovat.' ),
		'zak' => 'Houbička, voda – a hotovo.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-7.mp4?v=2', 'znacka' => 'Z kovu', 'naslov' => 'Vyrobená z kovu, <em>stvořená, aby vydržela</em>',
		'p' => array( 'Tohle není pánev na jedno použití s povlakem, který jako titan jen vypadá. Je vyrobená z kovu, odolná a stvořená, aby ve vaší kuchyni zůstala roky.',
			'Kovové obracečky, metličky i kleště můžete používat beze strachu – není tu žádný povlak, který by se poškrábal nebo oloupal.' ),
		'zak' => 'Kupte jednou – vařte roky.' ),
);
$wspt_kupci = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-1.mp4?v=2', 'ime' => 'Věra S.', 't' => 'Natočila jsem svůj první recept na této pánvi. Měla jsem dost vaření na pánvi, ze které se loupe povlak. Teď vařím v klidu a nic se nepřichytí. Doporučuji na 100 %!' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-2-cz.webp', 'alt' => 'Pečené kuře s bramborami v pánvi z čistého titanu', 'ime' => 'Kateřina M.', 't' => 'První kuře v nové pánvi. Trochu jsem se bála, že se bez povlaku přichytí, ale vůbec. A mytí mi trvalo jen dvě minuty. Jsem s nákupem spokojená.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-3.mp4', 'ime' => 'Petra V.', 't' => 'Pořídila jsem si ji, abych se zbavila staré pánve s povlakem, a nakonec mě nejvíc nadchla kvalita pečení. Jídla se mi vždy povedou bez velké námahy.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-4.webp?v=2', 'alt' => 'Zákazník drží pánev z čistého titanu u zahradního grilu', 'ime' => 'Antonín D.', 't' => 'Vařím skoro každý den a na pánvi zatím není ani škrábanec. Jasná věc – nejlepší investice, jakou jsem mohl pro svou kuchyni udělat.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-5.mp4', 'ime' => 'Helena R.', 't' => 'Mojí specialitou jsou karbanátky. Na staré pánvi se lepily, rozpadaly a pořád jsem musela škrábat. Teď samy kloužou a propečou se mnohem rovnoměrněji.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-6.webp', 'alt' => 'Maminka s dětmi v kuchyni drží pánev z čistého titanu', 'ime' => 'Alžběta B.', 't' => 'Chtěla jsem pánev bez povlaku, na které v klidu uvařím pro celou rodinu. Děti jedí svá oblíbená jídla a já nepřemýšlím o tom, co se z pánve loupe.' ),
);
$wspt_recenzije = array(
	array( 'Vařím v klidu', 'Dřív jsem o povrchu, na kterém vařím, nepřemýšlela… teď si na to dávám pozor. Stalo se to automatickým a upřímně, změnilo to celý můj pohled na vaření. Děkuji!', 'Natálie P.' ),
	array( 'Jediná pánev, která plní sliby', 'Zkusil jsem všechno – litinu, nerez, keramiku. Nic nevydrželo dlouho. Tuhle mám 8 měsíců: nula škrábanců, nic se nepřichytí. Losos se oddělí sám.', 'Marek B.' ),
	array( 'Méně starostí', 'Vařím narychlo, když přijdu z práce, a vadilo mi, když se jídlo přichytilo nebo připálilo. Teď je všechno čistší, rychlejší a jednodušší. Ušetřila jsem čas.', 'Šárka T.' ),
	array( 'Jednoduše, rychle, bez stresu', 'Upřímně, vrátila mi radost z vaření. Snadno se používá, skoro nic se nepřichytí a nemusím přemýšlet nad každým pohybem.', 'Kamila F.' ),
	array( 'Rozdíl je znát', 'Zkusila jsem dost pánví a tahle je opravdu jiná. Pečení je rovnoměrnější, čistší a mám ho víc pod kontrolou. S pánvemi s povlakem se to nedá srovnat.', 'Eliška G.' ),
	array( 'Bez komplikací', 'Nejsem kuchařka, jen chci vařit bez komplikací. Tahle pánev dělá přesně to. A už žádný povlak, který se loupe do jídla. To je vše, co jsem potřebovala.', 'Amálie L.' ),
);
?>
<div class="wspt">

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">V akci</div>
  <h2 class="wspt__h2 wspt__c">NORIKS PureTitan <em>ve skutečné kuchyni</em></h2>
  <p class="wspt__p wspt__c">Vejce, steaky, ryby a zelenina – podívejte se, jak se jídlo na kovaném povrchu z čistého titanu peče a uvolňuje bez povlaku a bez spousty oleje.</p>
  <div class="wspt__kar wspt__kar--vid" data-wspt-kar>
    <?php foreach ( array( '/img/puretitan/noriks-puretitan-na-djelu-1.mp4', '/img/puretitan/noriks-puretitan-na-djelu-2.mp4', '/img/puretitan/noriks-puretitan-na-djelu-3.mp4', '/img/puretitan/noriks-puretitan-na-djelu-4.mp4?v=2', '/img/puretitan/noriks-puretitan-na-djelu-5.mp4' ) as $wspt_v ) : ?>
    <div class="wspt__vk"><?php echo $wspt_vid( $wspt_v ); ?></div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Vaříte jako obvykle – a jídlo se uvolní samo.</p>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Zákazníci vaří</div>
  <h2 class="wspt__h2 wspt__c">Znovu si užívají vaření <em>bez povlaku</em></h2>
  <div class="wspt__ocena"><span class="wspt__zv">★★★★★</span><strong>Skvělé 4,8 / 5</strong><span>na základě 1 081 recenzí</span></div>
  <div class="wspt__kar wspt__kar--kup" data-wspt-kar>
    <?php foreach ( $wspt_kupci as $k ) : ?>
    <div class="wspt__kk">
      <div class="wspt__kkm"><?php echo isset( $k['video'] ) ? $wspt_vid( $k['video'] ) : '<img src="' . esc_url( $wspt_tema . $k['slika'] ) . '" alt="' . esc_attr( $k['alt'] ) . '" loading="eager" decoding="async">'; ?></div>
      <div class="wspt__kkt">
        <span class="wspt__prov"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="9"/><path d="M7.8 12.3l2.8 2.8 5.6-5.8"/></svg>Ověřený zákazník</span>
        <p>„<?php echo esc_html( $k['t'] ); ?>“</p>
        <strong><?php echo esc_html( $k['ime'] ); ?></strong>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Od prvního vejce po nedělní oběd – pánev, po které sahají každý den.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">7 důvodů</div>
  <h2 class="wspt__h2 wspt__c">Proč bude NORIKS PureTitan <em>poslední pánev, kterou si koupíte</em></h2>
  <p class="wspt__p wspt__c">Pánev z čistého titanu, která nahradí všechny ostatní.</p>
  <div class="wspt__razlogi">
    <?php foreach ( $wspt_razlogi as $n => $r ) : ?>
    <div class="wspt__dva<?php echo $n % 2 ? ' wspt__dva--rev' : ''; ?>">
      <div class="wspt__media"><?php echo isset( $r['video'] ) ? $wspt_vid( $r['video'] ) : '<img src="' . esc_url( $wspt_tema . $r['slika'] ) . '" alt="' . esc_attr( $r['alt'] ) . '" loading="eager" decoding="async">'; ?><?php if ( $r['znacka'] ) : ?><span class="wspt__znacka"><?php echo esc_html( $r['znacka'] ); ?></span><?php endif; ?></div>
      <div>
        <span class="wspt__st"><?php echo (int) $n + 1; ?></span>
        <h3 class="wspt__h3"><?php echo wp_kses( $r['naslov'], array( 'em' => array() ) ); ?></h3>
        <?php foreach ( $r['p'] as $p ) : ?><p class="wspt__p"><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
        <p class="wspt__zak"><?php echo esc_html( $r['zak'] ); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Problém</div>
  <h2 class="wspt__h2 wspt__c">Klasické pánve <em>neplní sliby</em></h2>
  <p class="wspt__p wspt__c">Za hezkými sliby se skrývá pánev, která se opotřebuje, loupe a kterou musíte každých pár let kupovat znovu.</p>
  <div class="wspt__grid">
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-1.webp' ); ?>" alt="Vejce přilepené na poškozené pánvi s povlakem" loading="eager" decoding="async"><span class="wspt__kst">1</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="8.5"/><path d="M8 15c1-1.2 2.4-1.8 4-1.8s3 .6 4 1.8"/><path d="M9 9.5h.01M15 9.5h.01"/></svg></span><strong>Nakonec se všechno přichytí</strong><p>Povlak se opotřebovává při každém vaření. Jídlo se lepí, potřebujete stále víc tuku, a stejně se nepovede.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-2.webp' ); ?>" alt="Steak a fazolové lusky na talíři s výstražným symbolem" loading="eager" decoding="async"><span class="wspt__kst">2</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M12 3l9 16H3z"/><path d="M12 10v4M12 17h.01"/></svg></span><strong>Povlak končí na talíři</strong><p>Při každém vaření se povlak opotřebovává a loupe. Jeho drobné kousky končí v jídle celé rodiny.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-3.webp' ); ?>" alt="Staré poškozené pánve v odpadkovém koši" loading="eager" decoding="async"><span class="wspt__kst">3</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/><path d="M10 11v6M14 11v6"/></svg></span><strong>Nová pánev každé 2 roky</strong><p>Povlak se opotřebuje a pánev skončí v koši. Při nákupu levné, ale za 10 let vás přijdou téměř na 3 800 Kč.</p></div></div>
  </div>
  <p class="wspt__zak">Proto jsme vytvořili pánev bez povlaku – z čistého titanu.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Recenze zákazníků</div>
  <h2 class="wspt__h2 wspt__c">Co říkají ti, kdo na ní <em>už vaří</em></h2>
  <div class="wspt__grid wspt__grid--rec">
    <?php foreach ( $wspt_recenzije as $r ) : ?>
    <div class="wspt__rk">
      <span class="wspt__zv">★★★★★</span>
      <strong class="wspt__rn"><?php echo esc_html( $r[0] ); ?></strong>
      <p><?php echo esc_html( $r[1] ); ?></p>
      <div class="wspt__ri"><span class="wspt__av"><?php echo esc_html( mb_substr( $r[2], 0, 1 ) ); ?></span><span><strong><?php echo esc_html( $r[2] ); ?></strong> · Ověřená recenze</span></div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak"><span class="wspt__vel">4,8 / 5</span> na základě 1 081 recenzí a více než 120 000 zákazníků.</p>
</div></section>

<section class="wspt__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS PureTitan', 'barva' => '#273b84' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wspt{color:#1c1c1c;font-family:inherit}
.wspt__s{padding:72px 0;background:#fff}.wspt__s.wspt__s--bg{background:#eef1f8}
.wspt__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wspt__c{text-align:center}
.wspt__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#273b84;margin:0 0 8px;font-weight:700}
.wspt__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#273b84;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px}
.wspt__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wspt__h2 em,.wspt__h3 em{font-style:italic;color:#273b84}
.wspt__h3{font-size:clamp(21px,2.4vw,27px);font-weight:800;line-height:1.25;margin:0 0 14px;color:#1c1c1c}
.wspt__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}
.wspt__zak{font-size:16px;font-weight:800;line-height:1.5;margin:22px 0 0}
.wspt__v>.wspt__zak{text-align:center}
.wspt__dva .wspt__zak{border-left:3px solid #273b84;padding-left:14px;margin-top:16px}
/* karusel */
.wspt__karw{position:relative;margin-top:26px}
.wspt__kar{display:grid;grid-auto-flow:column;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:4px 2px 14px}
.wspt__kar::-webkit-scrollbar{display:none}
.wspt__kar>*{scroll-snap-align:start}
.wspt__kar--vid{grid-auto-columns:calc((100% - 80px) / 5)}
.wspt__kar--kup{grid-auto-columns:calc((100% - 40px) / 3)}
.wspt__pus{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:0;background:#fff;box-shadow:0 4px 14px rgba(39,59,132,.25);font-size:24px;line-height:44px;cursor:pointer;z-index:2;color:#273b84;padding:0}
.wspt__pus--l{left:-16px}.wspt__pus--d{right:-16px}
.wspt__vk{border-radius:16px;overflow:hidden;aspect-ratio:9/16;background:#1c1c1c;box-shadow:0 10px 26px rgba(39,59,132,.18)}
.wspt__vk video{width:100%;height:100%;object-fit:cover;display:block}
/* kupci */
.wspt__ocena{display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;font-size:15px;color:#444;margin:-4px 0 0}
.wspt__ocena strong{font-size:17px;color:#1c1c1c}
.wspt__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wspt__kk{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12)}
.wspt__kkm{aspect-ratio:1/1;background:#1c1c1c}.wspt__kkm img,.wspt__kkm video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__kkt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}
.wspt__kkt p{margin:10px 0 14px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__kkt strong{font-size:15px}
.wspt__prov{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#1f8a4c}
.wspt__prov svg{width:18px;height:18px}
/* 7 razloga */
.wspt__razlogi{display:flex;flex-direction:column;gap:56px;margin-top:34px}
.wspt__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wspt__dva--rev>div:first-child{order:2}
.wspt__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(39,59,132,.20);aspect-ratio:4/5;background:#1c1c1c}
.wspt__media img,.wspt__media video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__razlogi .wspt__media{aspect-ratio:1/1}
.wspt__znacka{position:absolute;left:16px;top:16px;background:#fff;color:#273b84;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wspt__st{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:50%;background:#273b84;color:#fff;font-size:20px;font-weight:800;margin:0 0 14px;box-shadow:0 6px 14px rgba(39,59,132,.30)}
/* problem */
.wspt__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:26px;align-items:stretch}
.wspt__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12);transition:transform .2s,box-shadow .2s}
.wspt__k:hover,.wspt__rk:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(39,59,132,.20)}
.wspt__km{position:relative}.wspt__km img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block}
.wspt__kst{position:absolute;left:14px;top:14px;width:36px;height:36px;border-radius:50%;background:#c62828;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
.wspt__kt{padding:22px 24px 24px;text-align:center;flex:1}
.wspt__kt strong{display:block;font-size:18px;font-weight:800;margin:0 0 8px}.wspt__kt p{margin:0;font-size:15px;line-height:1.6;color:#444}
.wspt__ik{width:54px;height:54px;border-radius:50%;background:#dfe5f3;color:#273b84;border:1px solid #273b84;display:flex;align-items:center;justify-content:center;margin:-50px auto 12px;position:relative;box-shadow:0 0 0 5px #fff}
/* recenzije */
.wspt__rk{background:#fff;border-radius:16px;padding:26px 24px;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.10);transition:transform .2s,box-shadow .2s}
.wspt__rn{display:block;font-size:17px;font-weight:800;margin:8px 0 8px}
.wspt__rk p{margin:0 0 16px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__ri{display:flex;align-items:center;gap:10px;font-size:14px;color:#555}
.wspt__av{width:38px;height:38px;border-radius:50%;background:#dfe5f3;color:#273b84;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 38px}
.wspt__vel{font-size:22px;color:#273b84}
@media (max-width:860px){
  .wspt__s{padding:48px 0}
  .wspt__v{padding:0 16px}
  .wspt__dva{grid-template-columns:1fr;gap:22px}.wspt__dva--rev>div:first-child{order:0}
  .wspt__razlogi{gap:44px}
  .wspt__kar--vid{grid-auto-columns:46%}
  .wspt__kar--kup{grid-auto-columns:84%}
  .wspt__pus--l{left:4px}.wspt__pus--d{right:4px}
  .wspt__grid{grid-template-columns:1fr;gap:30px}
}
@media (min-width:561px) and (max-width:860px){.wspt__grid--rec{grid-template-columns:1fr 1fr;gap:20px}}
</style>
<script>
(function(){document.querySelectorAll('[data-wspt-kar]').forEach(function(k){
  var w=document.createElement('div');w.className='wspt__karw';k.parentNode.insertBefore(w,k);w.appendChild(k);
  ['l','d'].forEach(function(s){var b=document.createElement('button');b.type='button';b.className='wspt__pus wspt__pus--'+s;b.setAttribute('aria-label',s==='l'?'Prethodno':'Sljedeće');b.innerHTML=s==='l'?'&#8249;':'&#8250;';
    b.addEventListener('click',function(){var x=k.firstElementChild;var d=x?x.getBoundingClientRect().width+20:300;k.scrollBy({left:s==='l'?-d:d,behavior:'smooth'});});w.appendChild(b);});
});})();
</script>
