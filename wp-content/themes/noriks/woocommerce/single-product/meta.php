<?php
/**
 * Single Product Meta
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/meta.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.7.0
 */

use Automattic\WooCommerce\Enums\ProductType;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;
?>

<style>

      .features2 {
    margin-top: 12px;
    margin-bottom: 12px;
      }

      .features__row {
        display: flex;
        justify-content: space-between;
        gap: 28px;
      }

      .feature {
        flex: 1 1 0;
        text-align: center;
      }

      .feature__icon {
 
        margin: 0 auto 0px;
        display: block;
        margin-bottom: 0 !important;
      }

      .feature__text {
        margin: 0;
        line-height: 1.1;
    font-size: 14px;
    margin: 0;
        font-family: 'Barlow', sans-serif;
      }

      /* Responsive: stack nicely on small screens */
      @media (max-width: 640px) {
        .features__row {
     
        }
      }
    </style>


 <section class=" features2" aria-label="Prednosti">
      <div class="features__row">
        <!-- 1) Truck -->
        
        
          <div class="feature">
          
  <img src="<?php echo get_template_directory_uri(); ?>/img/cod_icon_.png" alt="Customer Support Icon" class="feature__icon info-icon">
          <p class="feature__text">Platba na dobírku</p>
        </div>
        
        
        <div class="feature">
      <img src="https://noriks.com/hr/wp-content/uploads/2025/07/footer_icon1-1.png" alt="Shirt Icon" class="feature__icon info-icon">
          <p class="feature__text">Vyzkoušejte 30 dní, bez rizika</p>
        </div>
        
        

        <!-- 2) Smiley -->
        <div class="feature">
     
       
        <img src="https://noriks.com/hr/wp-content/uploads/2025/07/footer_icon3-1.png" alt="Shipping Icon" class="feature__icon info-icon">
          <p class="feature__text">Doprava zdarma při objednávkách nad 1700 Kč</p>
        </div>

    
    
      </div>
    </section>




<?php if ( noriks_is_type( 'ortopas' ) ) : ?>
<!-- Ortopas: kartica "preverjeno s strani zdravnika" (slika) -->
<div class="ortopas-doctor-card" style="margin:14px 0;">
  <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ortopas/ortopas-zdravnik.png' ); ?>"
       alt="Ověřeno lékařem — ortopedický pás NORIKS"
       style="width:100%; height:auto; display:block; border-radius:10px;"
       loading="lazy" decoding="async">
</div>
<?php endif; ?>

<!-- date and countdown section -->

<div class="shipping-box">
  <?php if ( function_exists( 'noriks_praznicna_dostava' ) ) { noriks_praznicna_dostava(); } ?>
  <h2 id="shipping-window" class="shipping-title"></h2>
  <p class="shipping-sub">
    Objednejte během následujících <span id="midnight-countdown" class="countdown"></span>
  </p>
</div>

<style>
  .shipping-box { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; color:#222; margin-top: 13px;
    margin-bottom: 13px; 
      
    background: #f4f4f4;
    padding: 8px 6px 8px 12px;
    border-radius: 5px;
          text-align: center;
      
      
      
  }
  .shipping-title { font-family: 'Roboto', sans-serif;
    font-size: 14px !important;
    font-weight: 700 !important;
    line-height: 1.4 !important; margin-bottom: 0px;
    color: #222 !important; }
  .shipping-sub { font-size: 14px; margin: 0; }
  .countdown { color: #22a155; font-weight: 700; }
</style>

<script>
  (function () {
    const weekdays = ['nedjelja','ponedjeljak','utorak','srijeda','četvrtak','petak','subota'];

    // Helper to add business days (skip Saturday/Sunday)
    function addBusinessDays(date, days) {
      let result = new Date(date);
      let added = 0;
      while (added < days) {
        result.setDate(result.getDate() + 1);
        const day = result.getDay();
        if (day !== 0 && day !== 6) { // skip Sunday(0) + Saturday(6)
          added++;
        }
      }
      return result;
    }

    // Get shipping days: today +2 business days, today +3 business days
    const today = new Date();
    const first  = addBusinessDays(today, 2);
    const second = addBusinessDays(today, 5);

    function formatDayMonth(d) {
      return `${d.getDate()}.${d.getMonth()+1}.`; // e.g. 21.8.
    }

    const windowEl = document.getElementById('shipping-window');
    windowEl.textContent = `Doručení od ${weekdays[first.getDay()]}  ${formatDayMonth(first)} do ${weekdays[second.getDay()]}, ${formatDayMonth(second)}`;

    // Countdown to midnight
    const cdEl = document.getElementById('midnight-countdown');

    function nextMidnight(now) {
      const n = new Date(now);
      n.setHours(24, 0, 0, 0);
      return n;
    }

    function updateCountdown() {
      const now = new Date();
      const end = nextMidnight(now);
      let diff = Math.max(0, end - now);

      const h = Math.floor(diff / 3_600_000); diff -= h * 3_600_000;
      const m = Math.floor(diff / 60_000);    diff -= m * 60_000;
      const s = Math.floor(diff / 1000);

      cdEl.textContent = `${h}h ${m}min ${s}s`;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
  })();
</script>


<!-- date and countdown section -->





<?php 

$is_singles_boxers = has_term( 'singles-boxers', 'product_cat', $current_product_id );

$is_boxers = has_term( array( 'boxerky','1-ks-boxerky','orto-bokserice','balicek-3-ks-boxerky','balicek-5-ks' ), 'product_cat', $current_product_id ) && ! has_term( array( 'black-friday' ), 'product_cat', $current_product_id );

$is_carape = has_term( array( 'ponozky' ), 'product_cat', $current_product_id );

$is_mixed_bundle = has_term( array( 'sady','orto-starter','orto-majica-bokserica','startovaci-balicek' ), 'product_cat', $current_product_id );

?>



<?php if( !$is_boxers && !$is_carape && ! ( function_exists('noriks_port6_tip') && noriks_port6_tip( $current_product_id ) ) ): ?>


<!-- my thre icons content -->


<?php if ( function_exists('noriks_is_type') && noriks_is_type('shiftclog', $current_product_id) ) : // ShiftClog: ikone klomp namesto ikon oblacil (pristajanje/zracnost), kot HR
  $nsc_ik = get_template_directory_uri() . '/img/shiftclog/'; ?>
<div class="features">
    <div class="feature-card">
      <img src="<?php echo esc_url( $nsc_ik . 'ikona-1.svg' ); ?>" alt="">
      <p>Měkká podrážka</p>
    </div>
    <div class="feature-card">
      <img src="<?php echo esc_url( $nsc_ik . 'ikona-2.svg' ); ?>" alt="">
      <p>Široká špička</p>
    </div>
    <div class="feature-card">
      <img src="<?php echo esc_url( $nsc_ik . 'ikona-3.svg' ); ?>" alt="">
      <p>Protiskluzová podrážka</p>
    </div>
  </div>
<?php else : ?>
<div class="features">
    <div class="feature-card">
      <img src="<?php echo get_field("singlepp_icon_img1","option"); ?>" alt="Perfect Fit">
      <p><?php echo get_field("singlepp_icon_t1","option"); ?></p>
    </div>
    <div class="feature-card">
      <img src="<?php echo get_field("singlepp_icon_img2","option"); ?>" alt="Hides Dad Bod">
      <p><?php echo get_field("singlepp_icon_t2","option"); ?></p>
    </div>
    <div class="feature-card">
      <img src="<?php echo get_field("singlepp_icon_img3","option"); ?>" alt="Breathes">
       <p><?php echo get_field("singlepp_icon_t3","option"); ?></p>
    </div>
  </div>
<?php endif; // shiftclog ?>


<style>


    .features {
      display: flex;
    justify-content: space-between;
    gap: 16px;
    margin-top: 15px;
    margin-bottom: 15px;
    }

    .feature-card {
    display: flex
;
    flex-direction: column;
    align-items: center;
    flex: 1;
    gap: 8px;
    border-radius: 5px;
    background: #F4F4F4;
    padding: 16px;
    font-size: 14px;
    font-weight: 400;
    color: #111213;
    line-height: 1.2;
    text-align: center;
    }

    .feature-card img {
      width: 32px;
      height: 32px;
      margin-bottom: 0px;
    }

    .feature-card p {
      margin: 0;
      font-weight: 500;
      font-size: 14px;
      color: #222;
       letter-spacing: -0.5px !important;
    }
  </style>
  
 <?php endif; ?>


<!--
<div style="margin-bottom: 15px;" class="woocommerce-product-details__short-description">
    
    
	<?php echo apply_filters( 'the_content', $product->get_description() );  ?>
	
	
</div>
-->



 <!-- icons -->
 
 <!--
 <div class="info-section">

    <div class="info-box">
     
     
     
      

     <img src="<?php echo get_field("singlepp_bottomicons_img1","options"); ?>" alt="" width="25" height="25">
     <?php echo get_field("singlepp_bottomicons_t1","options"); ?>

    
     
     
    </div>
    
    
    
     <div class="info-box">
    
         <a href="tel:+38517776471" style="
    color: #7b8a9b;
    font-weight: 500;
    font-size: 14px;
    font-family: 'Roboto', sans-serif; display: flex; align-items: center; text-decoration: none; ">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" style="margin-right: 6px;    width: 17px;
    height: 17px;" viewBox="0 0 16 16">
    <path d="M3.654 1.328a.678.678 0 0 1 .737-.07l2.547 1.272a.678.678 0 0 1 .291.901L6.29 5.72a.678.678 0 0 0 .145.776l2.457 2.457a.678.678 0 0 0 .776.145l2.29-1.24a.678.678 0 0 1 .901.291l1.272 2.547a.678.678 0 0 1-.07.737l-1.175 1.769c-.46.692-1.232 1.043-2.036.964-2.322-.238-4.96-2.223-6.856-4.12C1.77 7.667-.214 5.03.024 2.707c.079-.804.272-1.577.964-2.036L3.654 1.33z"/>
  </svg>
  01 777 64 71
</a>

<a href="mailto:info@noriks.com" style="
    color: #7b8a9b;
    font-weight: 500;
    font-size: 14px;
    font-family: 'Roboto', sans-serif; display: flex; align-items: center; text-decoration: none;">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" style="margin-right: 6px;    width: 17px;
    height: 17px;" viewBox="0 0 16 16">
    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v.217L8 8.083 0 4.217V4zm0 1.383v6.234l5.803-3.122L0 5.383zM6.761 8.83 0 12.383V12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-.383l-6.761-3.553L8 9.917l-1.239-.653zM16 5.383l-5.803 3.112L16 11.617V5.383z"/>
  </svg>
  info@noriks.com
</a>
         
   
     </div>
     

    <div class="info-grid">
      
      
      
      
      <div class="info-box">
       <img src="<?php echo get_field("singlepp_bottomicons_img2","options"); ?>" alt=""  width="25" height="25">
        <?php echo get_field("singlepp_bottomicons_t2","options"); ?>
      </div>
      <div class="info-box">
  
<img src="<?php echo get_field("singlepp_bottomicons_img3","options"); ?>" alt=""  width="25" height="25">
<?php echo get_field("singlepp_bottomicons_t3","options"); ?>
      </div>
    </div>

  </div>
  -->
  
  <style>


    .info-section {
      display: flex;
      flex-direction: column;
      gap: 7px;
      max-width: 800px;
      margin: auto;
      margin-bottom: 25px;
    }
    
    .info-section img {
      width: 25px;
    }


    .info-box {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      background-color: #f5f6f8;
      border-radius: 3px;
      padding: 16px;
      color: #7b8a9b;
      font-weight: 500;
      font-size: 14px;
          font-family: 'Roboto', sans-serif; 
      text-align: center;
    }

    .info-grid {
      display: flex;
      gap: 7px;
    }

    .info-grid .info-box {
      flex: 1;
    }

    .info-box svg {
      width: 24px;
      height: 24px;
      fill: #7b8a9b;
    }
  </style>









 <!-- icons -->


 <div class="accordion">


    <!-- KidsNest: prvni dve accordion mista (dlouhy obsah ze summary) -->
    <?php if ( function_exists('noriks_is_type') && noriks_is_type( 'kidsnest', $current_product_id ) ) : ?>
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3>Obličej vašeho dítěte se formuje právě teď — a čas máte do 9 let</h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
        <p>Výzkumníci dýchacích cest a dětští stomatologové roky upozorňují na stejný vzorec — a většina rodičů o něm nikdy neslyšela. Říká se mu <strong>syndrom protáhlého obličeje</strong> (adenoidní obličej).</p>
        <p>Každou noc, kdy dítě spí s otevřenými ústy na nesprávném polštáři, se dějí čtyři věci najednou: jazyk padá dozadu, čelist se stahuje, patro se zužuje do vysokého oblouku a obličej začíná růst vertikálně místo horizontálně. Po tisících takových nocí mezi 3. a 9. rokem se změny upevní.</p>
        <p>Proto se dnes devítileté děti objevují u ortodontisty se zataženou bradou, kruhy pod očima, natěsnanými zuby — a drahým účtem za rovnátka. Způsob, jakým dítě dýchá mezi 3. a 9. rokem, silně ovlivňuje obličej, který ponese celý život.</p>
        <p>NORIKS <strong>KidsNest</strong> je navržen tak, aby působil na základní příčinu — nesprávnou polohu hlavy a čelisti během 9 hodin spánku — díky <strong>3zónové ergonomické struktuře</strong>, která drží hlavu, krk a čelist ve správném zarovnání od první noci.</p>
        <p><strong>Co uvidíte u svého dítěte:</strong></p>
        <ul style="margin:6px 0 12px;padding-left:18px;">
          <li style="margin:0 0 7px;"><strong>Méně dýchání ústy:</strong> rty zavřené během noci, návrat dýchání nosem, konec sucha v ústech po ránu.</li>
          <li style="margin:0 0 7px;"><strong>Tišší noci:</strong> chrápání se u většiny dětí zklidní během 1–2 týdnů.</li>
          <li style="margin:0 0 7px;"><strong>Podpora vyvíjející se čelisti:</strong> správná poloha noc co noc, v letech, kdy na tom nejvíce záleží.</li>
          <li style="margin:0 0 7px;"><strong>Chytrá prevence:</strong> jeden polštář dnes — místo drahých korekcí zítra.</li>
        </ul>
        <p><strong>Jeden polštář dnes večer. Nebo tisíce později.</strong></p>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3>Starší než 9 let? Okno se zužuje. Škody nekončí.</h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
        <p>Rada, kterou jste slyšeli, je pravdivá jen napůl. Ano, horní patro se zpevní kolem 9. roku. Ale obličej se vyvíjí do 20 let, dolní čelist roste do 17 a dýchací cesty se neustále přizpůsobují.</p>
        <p>Proto každá noc dýchání ústy po 9. roce vrší nové škody na staré: skřípání zubů, bolesti hlavy, spánek, který neodpočine, pokles koncentrace — a únavu, kterou si všichni pletou s leností. Váš teenager není líný. Každou noc šest hodin sotva dýchá.</p>
        <p>KidsNest ve velikosti <strong>9–14 let</strong> je vyroben pro starší hlavu, krk a ramena. Jiná kontura, jiná výška, jiná opora. Stejný základní mechanismus: správné zarovnání hlavy, krku a čelisti, celou noc, na těle, které ještě roste.</p>
        <p>Co rodiče pozorují: chrápání se zklidní za 7 až 14 nocí, vrací se skutečná ranní energie, bolesti hlavy slábnou, soustředění se vrací.</p>
        <p>Nejlepší okno je stále od 3 do 9 let. Silné okno je od 8 do 18. Žádné není úplně zavřené — ale každá noc čekání přidává tlak tělu, které se snaží zotavit.</p>
        <p><strong>Včerejšek je pryč. Dnešní večer je stále váš.</strong></p>
      </div>
    </div>
    <?php endif; ?>


    <!-- ErgoSit ortopedicky polstar: prvni dve accordion mista (kopie originalu, CZ) -->
    <?php if ( function_exists('noriks_is_type') && noriks_is_type( 'ortopedski-jastuk', $current_product_id ) ) : ?>
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3>Specifikace produktu</h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
        <ul style="margin:8px 0 12px; padding-left:18px;">
          <li style="margin:0 0 8px;"><strong>Vnější potah:</strong> Prodyšná pletenina, snímatelný a pratelný v pračce, hypoalergenní</li>
          <li style="margin:0 0 8px;"><strong>Jádro:</strong> Adaptivní pěna OrthoFlex™ | Netoxická | Navržená pro odlehčení tlaku + zarovnání držení těla</li>
        </ul>
      </div>
    </div>
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3>Čím je tak výjimečný?</h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
        <ul style="margin:8px 0 12px; padding-left:18px;">
          <li style="margin:0 0 10px;"><strong>Paměťová pěna OrthoFlex™:</strong> Pěna s vysokou hustotou, která odlehčuje tlak a přizpůsobí se bez proležení — podpírá kostrč, kyčle a páteř pro celodenní pohodlí.</li>
          <li style="margin:0 0 10px;"><strong>Potah BreatheEase™:</strong> Měkký, prodyšný a šetrný k pokožce. Sundává se a pere v pračce, aby polštář zůstal vždy svěží.</li>
          <li style="margin:0 0 10px;"><strong>Vyvážená opora:</strong> Ani příliš měkká, ani příliš tvrdá. Navržená tak, aby srovnala držení těla a zmírnila bolestivá místa z dlouhých hodin sezení.</li>
        </ul>
      </div>
    </div>
    <?php endif; ?>


    <!-- 1 - detajli --> <!-- skryto na norikshers + ortopedicky polstar -->
    <?php if ( ! ( function_exists('noriks_is_type') && ( noriks_is_type('norikshers', $current_product_id) || noriks_is_type('ortopedski-jastuk', $current_product_id) ) ) ) : ?>
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3><?php echo get_field("singlepp_acc_h_1","options"); ?></h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
          
                  <?php if( function_exists('noriks_is_type') && noriks_is_type('snug', $current_product_id) ): ?>

                <strong>NORIKS Snug</strong> je polštář na celé tělo ve tvaru písmene S. Většina tělových polštářů je rovná — vaše tělo není. Proto Snug kopíruje linii těla a podpírá ramena, boky i kolena zároveň.<br><br>Když spíte na boku bez opory, rameno nese celou váhu, bok klesá a páteř se kroutí. Tři body opory váhu rozloží, takže žádné místo nenese celé zatížení.<br><br>Rozměry jsou 105 cm délky a 30 cm šířky — dost na to, aby vás podpíral od ramene po kolena, a přitom nezabere celou postel. Výplň tvoří tisíce jemných pružných vláken, která se vracejí do tvaru a neslehnou se ani po měsících používání.<br><br>Chladivý povlak se dá sundat a vyprat v pračce na 40 °C a látka propouští vzduch celou noc. K dispozici je v šesti barvách: modrá, růžová, šedá, zelená, fialová a tmavě modrá.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kompwom', $current_product_id) ): ?>

                <strong>NORIKS FIT Woman</strong> je tvarující tričko, ve kterém je reliéf vetkaný přímo do látky, ne na ni potištěný. Široký pás vede přes břicho a boky, druhý přes záda.<br><br>Komprese je rozložená do šířky, ne stlačená do jednoho bodu, takže nic nezařezává. Břicho zůstává vyhlazené, pas užší a záda dostávají oporu, která pomáhá stát vzpřímeněji.<br><br>Úplet je bezešvý, tenký a matný — zmizí pod košilí, sakem nebo přiléhavými šaty. Během dne se neroluje a nerýsuje se pod oblečením.<br><br>Perte v pračce na 30 °C, bez bělidel, žehlení a sušičky. K dispozici je ve třech barvách (černá, tmavě šedá, růžová) a ve velikostech od S do 3XL. Jste-li mezi dvěma velikostmi, vezměte větší.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('slim', $current_product_id) ): ?>

                <strong>NORIKS Slim</strong> jsou tvarující kalhotky s vysokým pasem. Široký pás přechází křížem přes břicho a pokračuje na boky a záda, takže komprese je rozložená kolem celého pasu, a ne stlačená do jedné linie.<br><br>Břicho je vyhlazené, pas vypadá užší a oblečení padne rovněji — bez záhybů nad kalhotami a bez okraje, který je vidět pod šaty.<br><br>Úplet je tenký, měkký a prodyšný, s elastickými síťovanými vsadkami a bavlněnou vložkou. Kalhotky se nerolují dolů a během dne nekloužou, takže si je ráno obléknete a do večera na ně zapomenete.<br><br>K dispozici jsou v šesti barvách (černá, tělová, tmavě modrá, fialová, fuchsiová a švestková) a ve velikostech od XS do 5XL. Velikost vybírejte podle obvodu pasu; pokud jste mezi dvěma velikostmi, vezměte si větší.

         <?php elseif( function_exists('noriks_is_type') && ( noriks_is_type('shapeshorts', $current_product_id) || ( function_exists('noriks_port6_tip') && noriks_port6_tip( $current_product_id ) ) ) ): ?>

                <?php global $product; $noriks_p = ( $product instanceof WC_Product ) ? $product : wc_get_product( get_the_ID() ); echo $noriks_p ? wp_kses_post( wpautop( $noriks_p->get_description() ) ) : ''; ?>

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('shiftclog', $current_product_id) ): ?>

                <?php global $product; $noriks_p = ( $product instanceof WC_Product ) ? $product : wc_get_product( get_the_ID() ); echo $noriks_p ? wp_kses_post( wpautop( $noriks_p->get_description() ) ) : ''; ?>

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('tradesman', $current_product_id) ): ?>

                NORIKS Tradesman jsou silné pracovní ponožky z bambusu pro všechny, kdo celý den stojí a chodí v pracovních botách – na stavbě, ve skladu, v dílně nebo venku v zimě. Měkký polštář tlumí každý krok na betonu i zmrzlé zemi, zesílená pata a prsty vydrží tuhé boty a pásek pod klenbou s dvojitou manžetou drží ponožku na místě celou směnu.<br><br><strong>Složení:</strong> 56 % bambusového lyocelu, 38 % nylonu, 6 % elastanu – přirozeně odolné vůči nepříjemnému zápachu, odvádějí vlhkost a jsou velmi měkké na kůži. <strong>Provedení:</strong> 360° opora kotníku, pásek pod klenbou, polštář, síťované větrání, dvojitá manžeta s poutkem, zesílená pata. Výška: klasická, asi 18 cm od paty k okraji.<br><br><strong>Velikosti (velikost obuvi EU):</strong> 39–42, 43–45, 46–49. Barva: černá. <strong>Údržba:</strong> perte na studeno, sušte na vzduchu.<br><br>S NORIKS máte 30 dní na vrácení peněz, dopravu zdarma nad 1700 Kč a platbu na dobírku.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('slabproof', $current_product_id) ): ?>

                <strong>NORIKS SlabProof</strong> jsou pracovní ponožky udělané pro lidi, kteří celý den pracují na nohou — na stavbě, ve skladu, dílně, obchodě nebo kuchyni. Pracovní boty chodidlo chrání, ale netlumí ho — tvrdá podlaha nic nevrací, takže každý krok jde do pat, kolen a zad. Jediné, co ten náraz dokáže ztlumit, je ponožka.<br><br>Proto mají <strong>zónové polštářování</strong>: husté polštářky pod patou a přední částí chodidla, přesně tam, kde krok dopadá nejtvrdší, a tenký úplet všude jinde, takže bota nezačne být těsná. Pata a prsty jsou zesílené dvojitě pleteným nylonem, na dvou místech, kde ponožky povolí jako první.<br><br>Vzdušná síťka přes nárt a úplet, který odvádí pot, drží chodidla suchá celou směnu. Směs je bez vlny, takže nic nekouše a noha se nepřehřívá.<br><br>Široký žebrovaný lem drží ponožku nahoře, aniž by škrtil lýtko, hluboká kapsa na patu s jazýčkem nedovolí, aby sjížděla do boty, a pásek kolem klenby drží chodidlo, aby neklouzalo.<br><br>Jsou k dostání v černé barvě, ve velikostech 39–42, 43–45 a 46–49. Platí <strong>30 dní na vrácení peněz</strong> a doprava je zdarma u objednávek nad 1700 Kč.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('winecooler', $current_product_id) ): ?>

                <strong>NORIKS WineCooler</strong> je chladicí tyčinka na víno z nerezové oceli se zabudovaným nalévátkem. Tyčinku dejte do mrazáku alespoň na 1 hodinu a pak ji zasuňte do láhve — za 10–15 minut víno dosáhne ideální teploty podávání a zůstane studené až 3 hodiny, od prvního nalití až po poslední doušek.<br><br>Je vyrobena z vysoce kvalitní nerezové oceli vhodné pro styk s potravinami. Na rozdíl od kostek ledu víno neředí a na rozdíl od nádoby s ledem zůstává láhev na stole suchá.<br><br>Nalévátko zajistí rovnoměrné nalévání bez kapání, takže víno i ubrus zůstanou čisté. Zabudované provzdušnění pomáhá, aby se vůně vína plně rozvinuly pro bohatší chuť.<br><br>Nalévátko je odnímatelné a tyčinku můžete mýt v myčce nádobí nebo důkladně umýt teplou vodou. Hodí se do většiny standardních lahví vína — ideální na bílé víno, rosé a šumivá vína, na večeře, posezení na balkoně a jako dárek pro milovníky vína.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('bowl', $current_product_id) ): ?>

                <strong>NORIKS Bowl</strong> je zvýšená miska na krmivo a vodu určená pro malé psy. Miska stojí na ocelovém podstavci o výšce 11 cm a je nakloněná o 15°, takže pes jí vestoje, s hlavou v přirozenější poloze místo toho, aby ohýbal krk až k podlaze.<br><br>Miska je mělká (5 cm), takže vousy nenarážejí o okraj a krmivo se netlačí ven. Průměr je 15 cm a objem přibližně 430 ml — dost na porci nebo vodu pro malého psa.<br><br>Miska i podstavec jsou vyrobeny z nerezové oceli. Hladký povrch nenasává pachy a nedrží zbytky krmiva jako plast; stačí ji opláchnout teplou vodou s prostředkem na nádobí.<br><br>Vhodná je pro malá plemena, jako jsou jezevčík, francouzský buldoček, knírač, mops a maltézský psík.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('mamabelt', $current_product_id) ): ?>
                <strong>NORIKS MamaBelt</strong> je adaptér bezpečnostního pásu v autě, určený pro těhotné ženy. Spodní část běžného pásu vede přes břicho – adaptér ji vede níž, pod břicho, přes boky a stehna, zatímco horní část jde dál přes rameno a spona zůstává na stejném místě. Popruh adaptéru protáhnete mezi sedadlem a opěradlem, vedete pod sedadlem a utáhnete; poté zůstává na sedadle a před jízdou jen protáhnete spodní část pásu háčkem. Vnitřní vrstva z oceli, vnější z termoplastické gumy. Spona 19,5 × 6 cm, výška háčku 11 cm, popruh nastavitelný do 190 cm. Barvy: černá a růžová.


         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('pal', $current_product_id) ): ?>

                <strong>NORIKS Pal</strong> je vycházková hůl navržená kolem jednoho problému: vstávání. Kromě horní rukojeti má i druhou, níže, které se chytíte, když vstáváte z křesla, z postele nebo z nízké židle — bez předklánění a bez cizí pomoci.<br><br>Čtyři gumové nožky drží hůl vzpřímeně, když ji pustíte. Nespadne na zem, takže se pro ni nemusíte shýbat. Základna je protiskluzová a zůstává stabilní na dlažbě, parketách i na nerovném terénu.<br><br>V rukojeti je zabudované světlo, které osvětlí cestu před vámi — na cestu do koupelny v noci nebo na procházku za soumraku. Vedle něj je i zvukový alarm, který upozorní domácí, pokud upadnete nebo budete potřebovat pomoc.<br><br>Hůl je skládací a vejde se do tašky nebo do přihrádky v autě, výška se nastaví během pár sekund, bez nářadí, pro každou postavu.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kneeheat', $current_product_id) ): ?>

                <strong>NORIKS KneeHeat</strong> je bandáž na koleno, která v jednom sezení spojuje tři terapie: teplo do 42 °C, vzduchovou kompresi a vibrační masáž 60 Hz. Teplo rozšiřuje cévy a usnadňuje přísun krve do hlubší tkáně, rytmická komprese vytlačuje nahromaděnou tekutinu a vibrace uvolňují ztuhlost kolem kloubu.<br><br>Sezení trvá 12 minut a spouští se jedním tlačítkem — bez aplikace, bez nastavování a bez kabelu. K dispozici jsou 3 stupně tepla a 3 režimy vibrací, takže intenzitu přizpůsobíte dni a potížím.<br><br>Bandáž má ergonomický tvar a drží nastavitelnými pásky; sedí na levé i pravé koleno a v balení je i prodlužovací pásek pro větší obvody. Látka na kůži je měkká a prodyšná.<br><br>Přístroj se nabíjí přiloženým USB-C kabelem a jedno nabití vydrží na více sezení. K přístroji dostanete 2 roky záruku na výměnu.

         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('red', $current_product_id) ): ?>

                <strong>NORIKS RedRelief</strong> je pás na zápěstí, který spojuje dvě nejprozkoumanější vlnové délky v terapii červeným světlem: červené světlo 660 nm zklidňuje povrchový zánět a infračervené 850 nm proniká hlouběji, k tkáni okolo středového nervu.<br><br>Světlo se v tkáni mění na buněčnou energii (ATP) a podněcuje místní prokrvení — dva procesy, které jsou součástí přirozené regenerace těla. Proto se používá u syndromu karpálního tunelu, zánětu šlach, artritidy a bolestí ruky a zápěstí.<br><br>V pásu je zabudováno 48 dvojitých LED diod rozložených po celé vnitřní straně, takže světlo pokryje celé zápěstí, ne jen jeden bod. K dispozici jsou 4 režimy a 3 úrovně výkonu.<br><br>Přístroj je bezdrátový a nabíjí se přes kabel USB-C — jedno nabití stačí na až 4 ošetření. Váží jen 126 g, má otvor na palec a nastavitelný popruh, takže sedne na levou i pravou ruku. Doporučuje se jedno 15minutové ošetření denně; přístroj se na konci sám vypne.

         <?php elseif( !$is_boxers &&  !$is_carape &&   !$is_mixed_bundle && ! ( function_exists('noriks_is_type') && ( noriks_is_type('fisiorest', $current_product_id) || noriks_is_type('bunion', $current_product_id) || noriks_is_type('ortopas', $current_product_id) || noriks_is_type('kidsnest', $current_product_id) || noriks_is_type('leakboxers', $current_product_id) || noriks_is_type('kompresijske-majice', $current_product_id) ) ) ): ?>



        <?php echo get_field("singlepp_acc_t_1","options"); ?>


         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('controlpro', $current_product_id) ): ?>

                NORIKS ControlPro je mechanický trenažér pánevního dna se skutečným fyzickým odporem. Místo stlačování naprázdno dostanete něco, proti čemu můžete tlačit — stejný princip postupné zátěže, kterým sílí každý jiný sval v těle.<br><br>Používá se vsedě: přístroj vložíte mezi kolena a stlačujete proti odporu — 3 série po 10 opakováních denně, přibližně pět minut. Bez sond a zavádění, bez kabelů, gelu, baterií a aplikací. Vestavěné počítadlo opakování ukazuje, kolik jste odcvičili.<br><br>Konstrukce je pevná, s měkkými podložkami na opěrkách, které netlačí ani po několika sériích. Odpor se postupně zvyšuje, jak svaly sílí.<br><br>Je určen mužům, kteří chtějí získat zpět kontrolu nad měchýřem — po operaci prostaty, při úniku během námahy nebo po dlouhých měsících Kegelových cviků bez výsledku. Doručení je diskrétní, v neutrální krabici bez označení.



         <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) || noriks_is_type('controlpro', $current_product_id) ): ?>

                NORIKS KneeFix je flexibilní ortéza na koleno, která spojuje čtyři funkce v jednom systému opory: nastavitelnou kompresi pomocí přesného kolečka, dvojité boční stabilizátory, gelovou vložku odlehčující čéšku a silikonový protiskluzový okraj, který ortézu udrží na místě.<br><br>Na rozdíl od tuhých ortéz KneeFix koleno neznehybní — podpírá ho během přirozeného pohybu. Kompresi nastavíte během vteřiny: ráno pevněji, odpoledne volněji, podle toho, kolik jste na nohou. Koleno tak získá stabilitu při vstávání, na schodech, při chůzi i při delším stání.<br><br>Látka je lehká, prodyšná a odvádí vlhkost, takže ortézu můžete nosit hodiny bez pocení a bez zařezávání. Je tenká a diskrétní — pod kalhotami ji téměř není vidět.<br><br>K dispozici je ve velikostech od S do 2XL podle tělesné hmotnosti a ve verzi pro levé i pravé koleno, takže sedí přesně.

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $current_product_id) ): ?>

                NORIKS NeckRelax je terapeutický polštář na krk, který kombinuje trakci, teplo a vibrační masáž v ergonomickém designu z paměťové pěny. Jemně protahuje krk pod správným úhlem, odlehčuje krční páteř a teplem i masáží uvolňuje svalové napětí. Bezdrátový, dobíjecí a obalený měkkým chladivým hedvábím – bezpečný i pro spánek.

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('bunion', $current_product_id) ): ?>

                NORIKS korektor vbočeného palce s pokročilou terapií srovnání a patentovaným kloubovým mechanismem jemně vrací palec do přirozené polohy, zmírňuje nepohodlí a zabraňuje dalšímu růstu výrůstku. Pohyblivá konstrukce umožňuje v něm i chodit. Přizpůsobí se všem velikostem chodidel, bez levé či pravé strany. Určen pro použití v klidu – při odpočinku, sledování TV, čtení nebo spánku.

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('ortopas', $current_product_id) ): ?>

                NORIKS ortopedický pás cíleně stabilizuje spodní část zad pomocí cílené komprese, správně srovnává pánev a odlehčuje ischiadický nerv. Tenký a nenápadný pod oblečením, s nastavitelnou mírou opory. Vhodný při bolestech v kříži, ischiasu, svalovém napětí a potížích se SI kloubem.

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $current_product_id) ): ?>

                NORIKS KidsNest je vyroben z hypoalergenní paměťové pěny — bez formaldehydu, těžkých kovů a BPA — s prodyšným pleteným potahem.<br><br>Jeho 3zónová ergonomická struktura jemně přijímá hlavu, podpírá krk a pomáhá udržet páteř v přirozeném zarovnání — i když se dítě během noci hodně otáčí. Podporuje tak dýchání nosem a klidnější, hlubší spánek.<br><br>Je k dispozici ve třech velikostech (1–3, 3–9 a 9–14 let), roste s vaším dítětem a poskytuje správnou výšku opory v každé fázi vývoje.

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) ): ?>

                Inkontinenční boxerky NORIKS jsou vyrobeny z měkkého antibakteriálního bambusového vlákna s voděodolnou vnější vrstvou. Uprostřed je 7vrstvé jádro PureDry™, které okamžitě absorbuje a uzamkne až 300 ml tekutiny, takže kůže zůstává suchá a únik zůstane uvnitř.<br><br>Střih je tenký a diskrétní — vypadá a působí jako běžné prádlo, bez objemnosti a bez pocitu „pleny“. Ochrana kolem nohou brání bočnímu protečení a kontrola zápachu udržuje svěžest po celý den.<br><br>Jsou pratelné a opakovaně použitelné — savost si udrží i po stovkách praní, jako ekologická a úsporná alternativa jednorázových vložek a plen.

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) ): ?>

                NORIKS FIT je vyroben z pokročilé iontové kompresní tkaniny, která poskytuje přiléhavý, podpůrný střih. Cílená komprese rovnoměrně stahuje břicho a boky, vyhlazuje siluetu a podporuje vzpřímené držení těla — bez škrcení, které omezuje dýchání nebo pohyb.<br><br>Mikrotkaná vlákna podporují cirkulaci a pomáhají vám během dne stát vzpřímeněji a cítit se jistěji. Tkanina je lehká, prodyšná a odvádí vlhkost, takže zůstáváte v suchu a pohodlí.<br><br>Tenký a diskrétní střih ho činí neviditelným pod jakoukoli košilí a zároveň může posloužit i jako sportovní tričko. Výsledek: ostřejší vzhled, lepší držení těla a sebevědomí — jakmile si ho oblečete.

        <?php elseif(  has_term( array( 'orto-starter', 'orto-majica-bokserica' ), 'product_cat', $current_product_id )  ): ?>
        
        
        
              Naše prémiová trička jsou vyrobena z prvotřídní směsi 60 % prstencově předené bavlny a 40 % polyesteru, která zajišťuje mimořádně měkkou tkaninu odolnou proti mačkání.
<br><br>
Boxerky NORIKS jsou vyrobeny z prvotřídní směsi 95 % modalu a 5 % elastanu, která zajišťuje výjimečně jemnou a elastickou tkaninu, jež se dokonale přizpůsobí tělu. Elastický pas je navržen pro optimální padnutí, poskytuje pohodlí bez stahování a perfektní vzhled pod oblečením.
<br>

        
        <?php else: ?>
        
        
        
            <?php echo get_field("__overwrite_sekcije_bellow_1"); ?>
            
            
        <?php endif; ?>
        
        
        
      </div>
    </div>
    
    
    
     
     <?php endif; // /skryto na norikshers (detajli) ?>

     <!-- 2 - slika tablica velicina -->
     <?php if ( ! ( function_exists('noriks_is_type') && ( noriks_is_type('bunion', $current_product_id) || noriks_is_type('fisiorest', $current_product_id) || noriks_is_type('norikshers', $current_product_id) || noriks_is_type('ortopedski-jastuk', $current_product_id) ) )  && ! ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) || noriks_is_type('controlpro', $current_product_id) ) && ! ( function_exists('noriks_is_type') && noriks_is_type('snug', $current_product_id) ) && ! ( function_exists('noriks_is_type') && noriks_is_type('pal', $current_product_id) ) && ! ( function_exists('noriks_is_type') && ( noriks_is_type('bowl', $current_product_id) || noriks_is_type('mamabelt', $current_product_id) || noriks_is_type('winecooler', $current_product_id) ) ) && ! ( function_exists('noriks_is_type') && noriks_is_type('red', $current_product_id) || noriks_is_type('kneeheat', $current_product_id) ) && ! ( function_exists('noriks_is_type') && ( noriks_is_type('cloud', $current_product_id) || noriks_is_type('cloath', $current_product_id) || noriks_is_type('hyd', $current_product_id) ) )) : // žádná tabulka velikostí pro bunion + fisiorest + norikshers + ortopedicky polstar ?>
     <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3>Tabulka velikostí</h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">

           <?php if( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $current_product_id) ): ?>

          <div class="kn-size">
            <img src="<?php echo get_template_directory_uri(); ?>/img/kidsnest/tablica-velicine-cz.webp" alt="KidsNest velikosti podle věku" style="width:100%;height:auto;border-radius:10px;display:block;margin:0 0 12px;" loading="lazy">
            <p style="margin:0;line-height:1.6;"><strong>Je dítě mezi dvěma velikostmi?</strong> Vždy zvolte větší. Polštář je navržen tak, aby podpíral zdravé zarovnání, zatímco dítě roste — větší velikost dává více prostoru a delší dobu používání.</p>
          </div>

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) ): ?>

          <div class="lbx-size">
            <p style="margin:0 0 6px;font-weight:700;">Jak změřit boky</p>
            <p style="margin:0 0 14px;line-height:1.6;">Obtočte krejčovský metr kolem nejširší části boků (přes hýždě), bez utahování. Stůjte uvolněně a vzpřímeně a zapište si míru v centimetrech.</p>
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#12233b;color:#fff;">
                  <th style="padding:8px 10px;text-align:left;background:#e9e9e9 !important;color:#111 !important;">Velikost</th>
                  <th style="padding:8px 10px;text-align:left;background:#e9e9e9 !important;color:#111 !important;">Boky (cm)</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $lbx_sizes = array(
                  array('S','do 76 cm','do 30"'),
                  array('M','77 – 85 cm','30 – 33"'),
                  array('L','86 – 94 cm','34 – 37"'),
                  array('XL','95 – 102 cm','37 – 40"'),
                  array('2XL','103 – 114 cm','41 – 45"'),
                  array('3XL','115 – 121 cm','45 – 48"'),
                  array('4XL','122 – 129 cm','48 – 51"'),
                  array('5XL','130 – 137 cm','51 – 54"'),
                  array('6XL','138 – 145 cm','54 – 57"'),
                  array('7XL','146 – 153 cm','57 – 60"'),
                  array('8XL','154 cm a více','61" a více'),
                );
                foreach ( $lbx_sizes as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#f7fafb' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #eee;">
                    <td style="padding:8px 10px;font-weight:700;"><?php echo esc_html($r[0]); ?></td>
                    <td style="padding:8px 10px;"><?php echo esc_html($r[1]); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <p style="margin:14px 0 0;line-height:1.6;"><strong>Mezi dvěma velikostmi?</strong> Vždy doporučujeme větší velikost pro optimální pohodlí a maximální savost.</p>
          </div>

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) ): ?>

          <div class="kmf-size">
            <table style="width:100%;border-collapse:collapse;font-size:15px;">
              <thead>
                <tr style="background:#111;color:#fff;">
                  <th style="padding:9px 12px;text-align:left;background:#e9e9e9 !important;color:#111 !important;">Velikost</th>
                  <th style="padding:9px 12px;text-align:left;background:#e9e9e9 !important;color:#111 !important;">Odpovídající hmotnost</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $kmf_sizes = array(
                  array('S','50 – 70 kg'), array('M','70 – 90 kg'), array('L','90 – 110 kg'), array('XL','110 – 130 kg'),
                  array('2XL','130 – 150 kg'), array('3XL','150 – 170 kg'), array('4XL','170 – 190 kg'), array('5XL','190 – 210 kg'),
                );
                foreach ( $kmf_sizes as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#f4f4f4' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #eaeaea;">
                    <td style="padding:9px 12px;font-weight:800;"><?php echo esc_html($r[0]); ?></td>
                    <td style="padding:9px 12px;font-weight:700;"><?php echo esc_html($r[1]); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <p style="margin:12px 0 0;line-height:1.6;">Zvolte velikost podle své hmotnosti. Mezi dvěma velikostmi? Pro silnější kompresi zvolte menší velikost.</p>
          </div>

        <?php elseif( function_exists('noriks_is_type') && noriks_is_type('ortopas', $current_product_id) ): ?>

          <div style="line-height:1.9;">
            <strong>S/M</strong> : obvod boků 75–110 cm<br>
            <strong>L/XL</strong> : obvod boků 110–140 cm<br><br>
            Změřte prosím obvod boků, abyste našli svou velikost.
          </div>

        <?php elseif( $is_boxers ): ?>
       
        
          <img class="js-open-size-chart" style="cursor:pointer;" src="https://noriks.com/cz/wp-content/uploads/2026/01/boxers_size_Cz.png">
          
          
          
        
        <?php elseif( noriks_is_type( 'kompresijske-nogavice', $current_product_id ) ): ?>

          <div style="line-height:1.9;">
            <strong>S/M</strong> : velikost obuvi 36–40 / obvod lýtka : 23–36 cm<br>
            <strong>L/XL</strong> : velikost obuvi 40–44 / obvod lýtka : 36–45 cm<br>
            <strong>2XL</strong> : velikost obuvi 44–48 / obvod lýtka : 45–56 cm<br><br>
            Změřte prosím obvod lýtka v nejširším místě, abyste zjistili svou velikost.<br><br>
            Doporučujeme vybrat velikost podle obvodu lýtka, nikoli podle běžné velikosti obuvi.
          </div>

        <?php elseif(  $is_carape ): ?>
        
        
                  <img class="js-open-size-chart" style="cursor:pointer;" src="https://noriks.com/cz/wp-content/uploads/2026/01/Nogavice_tabela_velikosti_Cz.png">
                  
    <?php elseif( function_exists('noriks_is_type') && noriks_is_type('slim', $current_product_id) ): ?>

          <div class="slm-size">
            <p style="margin:0 0 14px;line-height:1.6;">Velikost vybírejte podle <strong>obvodu pasu</strong>, ne podle běžné velikosti oblečení. Pokud jste mezi dvěma velikostmi, vezměte si <strong>větší</strong>.</p>
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#a3336b;color:#fff;">
                  <th style="padding:9px 10px;text-align:left;">Velikost</th>
                  <th style="padding:9px 10px;text-align:left;">EU velikost</th>
                  <th style="padding:9px 10px;text-align:left;">Obvod pasu</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ( noriks_slim_sizes() as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#fbf2f6' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #f1e3ea;">
                    <td style="padding:9px 10px;font-weight:700;"><?php echo esc_html( $r[0] ); ?></td>
                    <td style="padding:9px 10px;"><?php echo esc_html( $r[1] ); ?></td>
                    <td style="padding:9px 10px;"><?php echo esc_html( $r[2] ); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <p style="margin:14px 0 0;line-height:1.6;"><strong>Jak se změřit:</strong> krejčovský metr oviňte kolem nejužšího místa trupu, kousek nad pupíkem. Metr má být vodorovný a přiléhavý, ale ne natěsno.</p>
          </div>

    <?php elseif( function_exists('noriks_port6_tabela') && noriks_port6_tabela( $current_product_id ) ): $noriks_p6 = noriks_port6_tabela( $current_product_id ); ?>

          <div class="noriks-size">
            <p style="margin:0 0 14px;line-height:1.6;"><?php echo wp_kses_post( $noriks_p6['uvod'] ); ?></p>
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#a9683f;color:#fff;">
                  <?php foreach ( $noriks_p6['glava'] as $noriks_gl ) : ?><th style="padding:9px 8px;text-align:left;"><?php echo esc_html( $noriks_gl ); ?></th><?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ( $noriks_p6['vrstice'] as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#fdf8f5' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #eee;">
                    <?php foreach ( $r as $j => $c ) : ?>
                    <td style="padding:9px 8px;<?php echo $j ? '' : 'font-weight:700;white-space:nowrap;'; ?>"><?php echo esc_html( $c ); ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            </div>
            <?php if ( $noriks_p6['opomba'] ) : ?><p style="margin:12px 0 0;line-height:1.6;"><?php echo wp_kses_post( $noriks_p6['opomba'] ); ?></p><?php endif; ?>
            <p style="margin:14px 0 0;line-height:1.6;">Pokud vám velikost nesedí, máte 30 dní na vrácení nebo výměnu.</p>
          </div>

    <?php elseif( function_exists('noriks_is_type') && noriks_is_type('shapeshorts', $current_product_id) ): ?>

          <div class="noriks-size">
            <p style="margin:0 0 14px;line-height:1.6;">Změřte si <strong>obvod pasu</strong> (ve výšce pupku) a vyberte velikost podle tabulky.</p>
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#a9683f;color:#fff;">
                  <th style="padding:9px 8px;text-align:left;">Velikost</th>
                  <th style="padding:9px 8px;text-align:left;">Obvod pasu</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ( noriks_shapeshorts_sizes() as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#fdf8f5' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #eee;">
                    <?php foreach ( $r as $j => $c ) : ?>
                    <td style="padding:9px 8px;<?php echo $j ? '' : 'font-weight:700;white-space:nowrap;'; ?>"><?php echo esc_html( $c ); ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            </div>
            <p style="margin:12px 0 0;line-height:1.6;">Jste mezi dvěma velikostmi? Vezměte větší.</p>
            <p style="margin:14px 0 0;line-height:1.6;">Pokud vám velikost nesedí, máte 30 dní na vrácení nebo výměnu.</p>
          </div>

    <?php elseif( function_exists('noriks_is_type') && noriks_is_type('shiftclog', $current_product_id) ): ?>

          <div class="noriks-size">
            <p style="margin:0 0 14px;line-height:1.6;">Velikost vyberte podle svého <strong>čísla bot (EU)</strong>. Pantofle jsou unisex.</p>
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#a9683f;color:#fff;">
                  <th style="padding:9px 8px;text-align:left;">Číslo bot (EU)</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ( noriks_shiftclog_sizes() as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#fdf8f5' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #eee;">
                    <?php foreach ( $r as $j => $c ) : ?>
                    <td style="padding:9px 8px;<?php echo $j ? '' : 'font-weight:700;white-space:nowrap;'; ?>"><?php echo esc_html( $c ); ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            </div>
            <p style="margin:12px 0 0;line-height:1.6;">Jste mezi dvěma velikostmi? Vezměte větší.</p>
            <p style="margin:14px 0 0;line-height:1.6;">Pokud vám velikost nesedí, máte 30 dní na vrácení nebo výměnu.</p>
          </div>

    <?php elseif( function_exists('noriks_is_type') && noriks_is_type('tradesman', $current_product_id) ): ?>

          <div class="noriks-size">
            <p style="margin:0 0 14px;line-height:1.6;">Velikost vyberte podle své <strong>velikosti obuvi (EU)</strong>.</p>
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#a9683f;color:#fff;">
                  <th style="padding:9px 8px;text-align:left;">Velikost obuvi (EU)</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ( noriks_tradesman_sizes() as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#fdf8f5' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #eee;">
                    <?php foreach ( $r as $j => $c ) : ?>
                    <td style="padding:9px 8px;<?php echo $j ? '' : 'font-weight:700;white-space:nowrap;'; ?>"><?php echo esc_html( $c ); ?></td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            </div>
            <p style="margin:12px 0 0;line-height:1.6;">Jste mezi dvěma velikostmi? Vezměte větší.</p>
            <p style="margin:14px 0 0;line-height:1.6;">Pokud vám velikost nesedí, máte 30 dní na vrácení nebo výměnu.</p>
          </div>

    <?php elseif( function_exists('noriks_is_type') && noriks_is_type('slabproof', $current_product_id) ): ?>

          <div class="noriks-size">
            <p style="margin:0 0 14px;line-height:1.6;">Objednejte si <strong>svou obvyklou velikost bot</strong>. Úplet je pružný, takže každá velikost pokryje několik čísel.</p>
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#d2632e;color:#fff;">
                  <th style="padding:9px 10px;text-align:left;">EU velikost bot</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ( noriks_slabproof_sizes() as $i => $r ) :
                  $bg = ( $i % 2 ) ? '#faf7f0' : '#fff'; ?>
                  <tr style="background:<?php echo $bg; ?>;border-bottom:1px solid #eee;">
                    <td style="padding:9px 10px;font-weight:700;"><?php echo esc_html( $r[0] ); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <p style="margin:14px 0 0;line-height:1.6;"><strong>Mezi dvěma velikostmi?</strong> Vezměte větší — polštářek na patě a pásek kolem klenby sednou na místo, jen když ponožka není příliš malá.</p>
          </div>

    <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kompwom', $current_product_id) ): ?>

          <div class="kwm-size">
            <p style="margin:0 0 14px;line-height:1.6;">Velikost vybírejte podle <strong>obvodu hrudníku</strong> — ten určuje, jak tričko sedne na prsa a ramena. Jste-li mezi dvěma velikostmi, vezměte <strong>větší</strong>.</p>
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
              <thead>
                <tr style="background:#a8536b;color:#fff;">
                  <th style="padding:9px 10px;text-align:left;">Velikost</th>
                  <th style="padding:9px 10px;text-align:left;">Obvod hrudníku</th>
                  <th style="padding:9px 10px;text-align:left;">Obvod pasu</th>
                </tr>
              </thead>
              <tbody>
                  <tr style="background:#fff;border-bottom:1px solid #f0e6ea;">
                    <td style="padding:9px 10px;font-weight:700;">S<span style="display:block;font-size:11.5px;font-weight:600;color:#a08d95;">US 0–4</span></td>
                    <td style="padding:9px 10px;">78 – 83 cm</td>
                    <td style="padding:9px 10px;">65 – 71 cm</td>
                  </tr>
                  <tr style="background:#fbf7f8;border-bottom:1px solid #f0e6ea;">
                    <td style="padding:9px 10px;font-weight:700;">M<span style="display:block;font-size:11.5px;font-weight:600;color:#a08d95;">US 6–8</span></td>
                    <td style="padding:9px 10px;">83 – 89 cm</td>
                    <td style="padding:9px 10px;">71 – 77 cm</td>
                  </tr>
                  <tr style="background:#fff;border-bottom:1px solid #f0e6ea;">
                    <td style="padding:9px 10px;font-weight:700;">L<span style="display:block;font-size:11.5px;font-weight:600;color:#a08d95;">US 10–12</span></td>
                    <td style="padding:9px 10px;">89 – 95 cm</td>
                    <td style="padding:9px 10px;">77 – 83 cm</td>
                  </tr>
                  <tr style="background:#fbf7f8;border-bottom:1px solid #f0e6ea;">
                    <td style="padding:9px 10px;font-weight:700;">XL<span style="display:block;font-size:11.5px;font-weight:600;color:#a08d95;">US 14</span></td>
                    <td style="padding:9px 10px;">95 – 102 cm</td>
                    <td style="padding:9px 10px;">83 – 88 cm</td>
                  </tr>
                  <tr style="background:#fff;border-bottom:1px solid #f0e6ea;">
                    <td style="padding:9px 10px;font-weight:700;">2XL<span style="display:block;font-size:11.5px;font-weight:600;color:#a08d95;">US 16–18</span></td>
                    <td style="padding:9px 10px;">102 – 108 cm</td>
                    <td style="padding:9px 10px;">88 – 94 cm</td>
                  </tr>
                  <tr style="background:#fbf7f8;border-bottom:1px solid #f0e6ea;">
                    <td style="padding:9px 10px;font-weight:700;">3XL<span style="display:block;font-size:11.5px;font-weight:600;color:#a08d95;">US 20</span></td>
                    <td style="padding:9px 10px;">108 – 115 cm</td>
                    <td style="padding:9px 10px;">94 – 100 cm</td>
                  </tr>
              </tbody>
            </table>
            <p style="margin:14px 0 0;line-height:1.6;"><strong>Jak měřit:</strong> hrudník přes nejširší místo, pas v nejužším místě. Měřte přes spodní prádlo, páska přiléhavá, ale ne stažená.</p>
          </div>

        <?php elseif(  $is_mixed_bundle ): ?>
    
     <img class="js-open-size-chart" style="cursor:pointer;" src="<?php echo get_template_directory_uri(); ?>/img/tabela-velikosti-majice.jpg">
        
         <img class="js-open-size-chart" style="cursor:pointer;" src="https://noriks.com/cz/wp-content/uploads/2026/01/boxers_size_Cz.png">
          
          <?php else: ?>
      
      
     <img class="js-open-size-chart" style="cursor:pointer;" src="<?php echo get_template_directory_uri(); ?>/img/tabela-velikosti-majice.jpg">
        
        
            
        <?php endif; ?>
      </div>
    </div>
    <?php endif; // /žádná tabulka velikostí pro bunion + fisiorest ?>


    <!-- 3 - savjeti za pranje-->
    <?php if ( ( ! ( function_exists('noriks_is_type') && ( noriks_is_type('ortopas', $current_product_id) || noriks_is_type('bunion', $current_product_id) || noriks_is_type('fisiorest', $current_product_id) || noriks_is_type('norikshers', $current_product_id) || noriks_is_type('kidsnest', $current_product_id) || noriks_is_type('ortopedski-jastuk', $current_product_id) ) )  && ! ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) || noriks_is_type('controlpro', $current_product_id) ) ) && ! ( function_exists('noriks_is_type') && noriks_is_type('tradesman', $current_product_id) ) && ! ( function_exists('noriks_is_type') && noriks_is_type('shiftclog', $current_product_id) ) && ! ( function_exists('noriks_is_type') && ( noriks_is_type('shapeshorts', $current_product_id) || ( function_exists('noriks_port6_tip') && noriks_port6_tip( $current_product_id ) ) ) ) ) : // žádné tipy na praní pro pás/bunion/fisiorest + norikshers + kidsnest + ortopedicky polstar ?>
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3><?php echo get_field("singlepp_acc_h_2","options"); ?></h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
             <?php if( function_exists('noriks_is_type') && noriks_is_type('slabproof', $current_product_id) ): ?>

                Praní v pračce na studeno, spolu s pracovním oblečením. Sušení v sušičce na nízkou teplotu. Bez ručního praní, sušení na šňůře a speciálního prášku.

             <?php elseif( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) ): ?>

                Perte na 30–40 °C na programu pro jemné prádlo. Bez aviváže a bělidla. Sušte na vzduchu. Savost si udrží i po stovkách praní.

             <?php elseif( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) ): ?>

                Perte v pračce ve studené vodě na šetrný program. Bez bělidla a aviváže. Nesušte v sušičce — sušte na vzduchu, aby se zachovala komprese a tvar.

             <?php elseif( !$is_boxers &&  !$is_carape &&   !$is_mixed_bundle ): ?>
        <?php echo get_field("singlepp_acc_t_2","options"); ?>


        <?php elseif(  has_term( array( 'orto-starter', 'orto-majica-bokserica' ), 'product_cat', $current_product_id )  ): ?>



                         Perite boje s bojama.  Program za nježno pranje na hladnoj vodi.  Sušite ravno položeno ili u sušilici na niskoj temperaturi.  Ne izbjeljivati


          <?php else: ?>
            <?php echo get_field("__overwrite_sekcije_bellow_3"); ?>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; // /žádné tipy na praní pro pás/bunion/fisiorest ?>



    <!-- 4 povrati in menjave -->
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3><?php echo function_exists('noriks_strip_free') ? noriks_strip_free( get_field("singlepp_acc_h_3","options") ) : get_field("singlepp_acc_h_3","options"); ?></h3>
        <div class="toggle">+</div>
      </div>
    <div class="accordion-content">
  <p></p>
  Věříme natolik, že se ti NORIKS bude líbit, že máš <b data-stringify-type="bold">30 dní</b> na vrácení nebo výměnu.
  Bez papírování, bez stresu – vyřešíme to na pár kliknutí.
  </p>

  <p>
    <a href="mailto:info@noriks.com" style="display: flex; align-items: center; text-decoration: none; color: #333;">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#333" style="margin-right: 6px;" viewBox="0 0 16 16">
        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v.217L8 8.083 0 4.217V4zm0 1.383v6.234l5.803-3.122L0 5.383zM6.761 8.83 0 12.383V12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-.383l-6.761-3.553L8 9.917l-1.239-.653zM16 5.383l-5.803 3.112L16 11.617V5.383z"/>
      </svg>
      info@noriks.com
    </a>
  </p>

  <p>
    Stačí nám napsat e-mail, že chceš výměnu, a <b data-stringify-type="bold">hned všechno zařídíme.</b>
  </p>
</div>

    </div>



    <!-- 5 - infomraicje o dostavi -->
    <div class="accordion-item">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3><?php echo get_field("singlepp_acc_h_4","options"); ?></h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
        <?php echo get_field("singlepp_acc_t_4","options"); ?>
      </div>
    </div>
    
    
        <!-- 6 - navodila za uporabo (PDF) -->
    <?php
    $noriks_manuals = array(
        'kidsnest' => array( 'noriks-kidsnest.pdf', 'NORIKS KidsNest — dětský ortopedický polštář' ),
        'kneefix' => array( 'noriks-kneefix.pdf', 'NORIKS KneeFix — ortopedická kolenní ortéza' ),
        'ortopedski-jastuk' => array( 'noriks-ergosit.pdf', 'NORIKS ErgoSit — ortopedický sedací polštář' ),
        'fisiorest' => array( 'noriks-fisiorest.pdf', 'NORIKS NeckRelax — přístroj na krk' ),
        'bunion' => array( 'noriks-bunion-fix.pdf', 'NORIKS Bunion Fix — korektor vbočeného palce' ),
        'ortopas' => array( 'noriks-ortopas.pdf', 'NORIKS ortopedický pás na záda' ),
        'slim' => array( 'noriks-slim.pdf', 'NORIKS Slim — tvarující kalhotky s vysokým pasem' ),
        'red' => array( 'noriks-redrelief.pdf', 'NORIKS RedRelief — terapie červeným světlem pro zápěstí' ),
        'pal' => array( 'noriks-pal.pdf', 'NORIKS Pal — vycházková hůl s druhou rukojetí' ),
        'cloath' => array( 'noriks-duodry.pdf', 'NORIKS DuoDry — oboustranný hadřík z mikrovlákna' ),
        'slabproof' => array( 'noriks-slabproof.pdf', 'NORIKS SlabProof — pracovní ponožky s polstrováním' ),
        'controlpro' => array( 'noriks-controlpro.pdf', 'NORIKS ControlPro — posilovač svalů pánevního dna' ),
        'tradesman' => array( 'noriks-tradesman.pdf', 'NORIKS Tradesman — pracovní ponožky s polstrováním a oporou klenby' ),
        'bowl' => array( 'noriks-bowl.pdf', 'NORIKS Bowl — ortopedická miska pro psy se sklonem 15°' ),
        'cloud' => array( 'noriks-cloud.pdf', 'NORIKS Cloud — ortopedický polštář mezi kolena' ),
        'kneeheat' => array( 'noriks-kneeheat.pdf', 'NORIKS KneeHeat — ohřev, komprese a masáž kolena' ),
        'mamafit' => array( 'noriks-mamafit.pdf', 'NORIKS MamaFit — poporodní kompresní kalhotky 360°' ),
        'snug' => array( 'noriks-snug.pdf', 'NORIKS Snug — polštář pro celé tělo ve tvaru písmene S' ),
        'hyd' => array( 'noriks-hyd.pdf', 'NORIKS HYD — láhev na vodíkovou vodu s PEM elektrolýzou' ),
        'winecooler' => array( 'noriks-winecooler.pdf', 'NORIKS WineCooler — chladič vína s nálevkou' ),
        'shiftclog' => array( 'noriks-shiftclog.pdf', 'NORIKS ShiftClog — pracovní pantofle s měkkou podrážkou' ),
        'shapeshorts' => array( 'noriks-shapeshorts.pdf', 'NORIKS ShapeShorts — pánské kompresní šortky s vysokým pasem' ),
    );
    $noriks_manual = null;
    if ( function_exists('noriks_is_type') ) {
        foreach ( $noriks_manuals as $noriks_t => $noriks_m ) {
            if ( noriks_is_type( $noriks_t, $current_product_id ) ) { $noriks_manual = $noriks_m; break; }
        }
    }
    if ( $noriks_manual && file_exists( get_template_directory() . '/manuals/' . $noriks_manual[0] ) ) : ?>
    <div class="accordion-item noriks-manual-acc">
      <div class="accordion-header" onclick="toggleAccordion(this)">
        <h3>Návod k použití</h3>
        <div class="toggle">+</div>
      </div>
      <div class="accordion-content">
        <a class="noriks-manual-link" href="<?php echo esc_url( get_template_directory_uri() . '/manuals/' . $noriks_manual[0] ); ?>" target="_blank" rel="noopener">
          <span class="noriks-manual-ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M14 2H7a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7l-5-5z" fill="#e53935"/>
              <path d="M14 2v5h5" fill="#b71c1c"/>
              <text x="12" y="17" text-anchor="middle" font-family="Arial, sans-serif" font-size="6.5" font-weight="700" fill="#fff">PDF</text>
            </svg>
          </span>
          <span class="noriks-manual-txt">
            <strong><?php echo esc_html( $noriks_manual[1] ); ?></strong>
            <small>PDF · otevře se na nové kartě</small>
          </span>
          <span class="noriks-manual-dl" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
          </span>
        </a>
        <style>
        .noriks-manual-acc { border-bottom: none !important; }
        .noriks-manual-acc .accordion-content { padding-bottom: 0 !important; }
        .noriks-manual-link { display:flex; align-items:center; gap:12px; padding:10px 12px; margin:0 0 2px;
          border:1px solid #e5e7eb; border-radius:8px; text-decoration:none; background:#fafafa; color:#12233b;
          cursor:pointer; transition:background .15s ease, border-color .15s ease, transform .15s ease; }
        .noriks-manual-link:hover { background:#eef2f7; border-color:#c2cddd; transform:translateY(-1px); }
        .noriks-manual-link:active { transform:none; }
        .noriks-manual-ico { flex:0 0 auto; display:flex; }
        .noriks-manual-txt { display:flex; flex-direction:column; gap:1px; min-width:0; }
        .noriks-manual-txt strong { font-size:14px; line-height:1.25; font-weight:600; }
        .noriks-manual-txt small { color:#6b7280; font-size:12px; }
        .noriks-manual-dl { margin-left:auto; flex:0 0 auto; display:flex; color:#6b7280; transition:color .15s ease; }
        .noriks-manual-link:hover .noriks-manual-dl { color:#12233b; }
        </style>
      </div>
    </div>
    <?php endif; ?>

    <!-- konec 5 acrodinov -->

  </div>

  <script>
    function toggleAccordion(header) {
      const item = header.parentElement;
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.accordion-item').forEach(el => el.classList.remove('open'));
      if (!isOpen) item.classList.add('open');
    }
  </script>
  
  
  <style>
      
       .accordion {
      border-top: 1px solid #ddd;
    }

    .accordion-item {
      border-bottom: 1px solid #ddd;
    }

    .accordion-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 5px 5px 0px;
      cursor: pointer;
    }

    .accordion-header h3 {
      display: flex;
      align-items: center;
      font-weight: 500;
      font-size: 16px;
      margin: 0;
      gap: 2px;
      font-family: 'Roboto', sans-serif;  
    }

    .accordion-content {
      padding: 0 0 0 0;
      display: none;
      font-size: 14px;
      font-family: 'Roboto', sans-serif;  
      line-height: 1.6;
      color: black;
    }

    .accordion-item.open .accordion-content {
      display: block;
    }

    .icon {
      width: 24px;
      height: 24px;
      display: inline-block;
      background-size: contain;
      background-repeat: no-repeat;

    }
    
    .icon-details {
   
      margin: 0 0px 0 10px !important;
    }
    
    .icon-size {
   
      margin: 0 0px 0 10px !important;
    }

    /* Placeholder icons using emojis 
    
    .icon.details::before { content: "📝"; }
     .icon.size::before { content: "👕"; }
    .icon.laundry::before { content: "🧺"; }
    .icon.returns::before { content: "↩️"; }
    .icon.shipping::before { content: "📦"; }
*/
    .toggle {
      font-size: 24px;
      transition: transform 0.3s ease;
    }

    .accordion-item.open .toggle {
      transform: rotate(45deg);
    }
  </style>








<div class="product_meta">

	<?php do_action( 'woocommerce_product_meta_start' ); ?>

	<?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( ProductType::VARIABLE ) ) ) : ?>

		<span class="sku_wrapper"><?php esc_html_e( 'SKU:', 'woocommerce' ); ?> <span class="sku"><?php echo ( $sku = $product->get_sku() ) ? $sku : esc_html__( 'N/A', 'woocommerce' ); ?></span></span>

	<?php endif; ?>

	<?php echo wc_get_product_category_list( $product->get_id(), ', ', '<span class="posted_in">' . _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'woocommerce' ) . ' ', '</span>' ); ?>

	<?php echo wc_get_product_tag_list( $product->get_id(), ', ', '<span class="tagged_as">' . _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'woocommerce' ) . ' ', '</span>' ); ?>

	<?php do_action( 'woocommerce_product_meta_end' ); ?>

</div>
