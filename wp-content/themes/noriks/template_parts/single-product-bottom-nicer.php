
<?php
/* Bunion / ortopas / fisiorest: vlastní why-sekce (bez return — poté běží
   společný systém recenzí). Ostatních produktů se nedotkne. */
if ( function_exists( 'noriks_is_type' ) ) {
    if ( noriks_is_type( 'bunion' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bunion' );
    } elseif ( noriks_is_type( 'ortopas' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopas' );
    } elseif ( noriks_is_type( 'fisiorest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-fisiorest' );
    } elseif ( noriks_is_type( 'norikshers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-norikshers' );
    } elseif ( noriks_is_type( 'leakboxers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leakboxers' );
    } elseif ( noriks_is_type( 'kompresijske-majice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske-majice' );
    } elseif ( noriks_is_type( 'kneefix' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneefix' );
    } elseif ( noriks_is_type( 'controlpro' ) ) {
        get_template_part( 'template_parts/product-bottom/why-controlpro' );
    } elseif ( noriks_is_type( 'kidsnest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kidsnest' );
    } elseif ( noriks_is_type( 'ortopedski-jastuk' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopedski-jastuk' );
    } elseif ( noriks_is_type( 'cloath' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloath' );
    } elseif ( noriks_is_type( 'cloud' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloud' );
    } elseif ( noriks_is_type( 'hyd' ) ) {
        get_template_part( 'template_parts/product-bottom/why-hyd' );
    } elseif ( noriks_is_type( 'snug' ) ) {
        get_template_part( 'template_parts/product-bottom/why-snug' );
    } elseif ( noriks_is_type( 'kompwom' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompwom' );
    } elseif ( noriks_is_type( 'bowl' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bowl' );
    } elseif ( noriks_is_type( 'mamabelt' ) ) {
        get_template_part( 'template_parts/product-bottom/why-mamabelt' );
    } elseif ( noriks_is_type( 'winecooler' ) ) {
        get_template_part( 'template_parts/product-bottom/why-winecooler' );
    } elseif ( noriks_is_type( 'pal' ) ) {
        get_template_part( 'template_parts/product-bottom/why-pal' );
    } elseif ( noriks_is_type( 'red' ) ) {
        get_template_part( 'template_parts/product-bottom/why-red' );
    } elseif ( noriks_is_type( 'kneeheat' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneeheat' );
    } elseif ( noriks_is_type( 'slabproof' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slabproof' );
    } elseif ( noriks_is_type( 'tradesman' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tradesman' );
    } elseif ( noriks_is_type( 'shiftclog' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shiftclog' );
    } elseif ( noriks_is_type( 'shapeshorts' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shapeshorts' );
    } elseif ( noriks_is_type( 'tank' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tank' );
    } elseif ( noriks_is_type( 'utilitypants' ) ) {
        get_template_part( 'template_parts/product-bottom/why-utilitypants' );
    } elseif ( noriks_is_type( 'puretitan' ) ) {
        get_template_part( 'template_parts/product-bottom/why-puretitan' );
    } elseif ( noriks_is_type( 'gordura' ) ) {
        get_template_part( 'template_parts/product-bottom/why-gordura' );
    } elseif ( noriks_is_type( 'leash' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leash' );
    } elseif ( noriks_is_type( 'kneesleeve' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneesleeve' );
    } elseif ( noriks_is_type( 'grandpa' ) ) {
        get_template_part( 'template_parts/product-bottom/why-grandpa' );
    } elseif ( noriks_is_type( 'straw' ) ) {
        get_template_part( 'template_parts/product-bottom/why-straw' );
    } elseif ( noriks_is_type( 'slim' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slim' );
    } elseif ( noriks_is_type( 'kompresijske-nogavice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske' );
    }
}
?>
<?php
if (  has_term( array( 'startovaci-balicek','orto-starter' ), 'product_cat', get_the_id() )  )   :
?>



<section  class="why-section">
  <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/cz/wp-content/uploads/2026/01/starter-1_Cz.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
PROČ LIDÉ VOLÍ STARTOVACÍ BALÍČEK?
      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;"  ><strong>“"„Vzal jsem ho, protože jsem si nebyl jistý, jestli mi bude sedět.“


</strong><span style="font-weight:normal;">Marko - Zagreb</span></p>
        <p class="description">Mnoho zákazníků začíná se startovacím balíčkem, protože si chtějí nejdřív ověřit, jak NORIKS sedí a jak se nosí. Jedno tričko a jedny boxerky stačí k rozhodnutí bez velké investice.



</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;" ><strong>„Po prvním nošení jsem si hned objednal další.“



</strong><span style="font-weight:normal;">Pavle - Split</span></p>
        <p class="description">Více než 95 % zákazníků si po startovacím balíčku objedná znovu. Ne proto, že by to plánovali, ale protože už první den cítí rozdíl ve střihu, pohodlí a kvalitě.

</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;"  ><strong>„Materiál a střih mě přesvědčily.“



</strong><span style="font-weight:normal;">Ante - Pula</span></p>
        <p class="description">Tričko i boxerky jsou měkké, lehké a příjemné na pokožce. Startovací balíček je nejčastějším důvodem, proč se NORIKS rychle stane součástí každodenního šatníku.



</p>
      </div>
    </div>

  </div>
</section>



<section style="background: white;" class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
           <img style="" src="https://noriks.com/cz/wp-content/uploads/2026/01/starter-2_cz.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
KOMBINACE, KTEROU NOSÍŠ KAŽDÝ DEN

      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Navrženo pro celodenní pohodlí


</strong></p>
        <p class="description">Tričko i boxerky jsou určené k nošení od rána do večera, bez upravování a nepohodlí. Vše drží na svém místě, nestahuje a umožňuje volný pohyb po celý den.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Střih, který spolupracuje s tělem


</strong></p>
        <p class="description">Střih trička zvýrazňuje horní část těla, zatímco boxerky poskytují dostatek prostoru a stabilitu bez vyhrnování. Výsledkem je jistý, uvolněný pocit a upravený vzhled v každé situaci.

</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Kvalita, kterou ucítíš hned


</strong></p>
        <p class="description">Materiály jsou měkké, prodyšné a příjemné na pokožce, aniž by po praní ztrácely tvar. Už při prvním nošení je jasné, proč se tato kombinace rychle stává součástí každodenního šatníku.


</p>
      </div>
    </div>

  </div>
</section>






<section class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/cz/wp-content/uploads/2026/01/starter-3_cz.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
NEJSNADNĚJŠÍ A NEJBEZPEČNĚJŠÍ ZAČÁTEK
      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Nejmenší možná rizika


</strong></p>
        <p class="description">Protože ti umožní poznat kvalitu bez velké investice. Místo nákupu více kusů dopředu si vezmeš jedno tričko a jedny boxerky — přesně tolik, abys zjistil, jak sedí, jak se nosí a jaký je materiál.

</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Perfektní způsob, jak začít


</strong></p>
        <p class="description">Startovací balíček je vytvořen jako první zkušenost, ne jako zásoba. Je dostupný pouze jednou na zákazníka a za speciální cenu, aby bylo rozhodnutí jednoduché a bez přemýšlení.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Zkušenost, ke které se vracíš


</strong></p>
        <p class="description">Většina mužů pak u NORIKS zůstane, protože pozná rozdíl ve střihu, pohodlí a kvalitě. Ale první krok je právě tento — nejmenší riziko, nejčistší dojem.
</p>
      </div>
    </div>

  </div>
</section>



<?php endif; ?>







<?php 
if (  has_term( array( 'tricka', 'orto-majice', 'orto-majica-darila' ), 'product_cat', get_the_id() )  ||  has_term( 'sady', 'product_cat', get_the_id() )) : 
?>
    <?php // Nove sekcije (2026-10-28); pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-majice.php'; ?>
<?php endif; ?>







<!-- here we include new file BOXERIRICE-->

<?php if ( has_term( array( 'boxerky', 'orto-bokserice' ), 'product_cat', get_the_ID() )  && !has_term( 'black-friday', 'product_cat', get_the_ID() ) ): ?>
    <?php // Nove sekcije (2026-10-28); pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-bokserice.php'; ?>
<?php endif; ?>

<!-- end BOXERICE -->






<style>
    .most-popular {
    
        padding-top: 20px;
    
    }
</style>










<!--  BOXERICE stylee -->
















  
  
  <style>
      
      .comparison-section-gray  {
         border-radius: 5px;
        }
              
      .comparison-intro-gray  {
           margin-bottom: 0;
        }
      
  </style>
  <div  style="background: #f9f9f9; padding-top: 30px;" >
<section style="background: #f9f9f9; max-width: 1440px;" class="comparison-section comparison-section-gray">
    <div style="background: #f9f9f9;padding: 0;padding-left: 10px;
    padding-right: 10px;" class="comparison-intro comparison-intro-gray ">
      <!--<h4 style="" class="highlight"><?php echo get_field("singlepp_content_standard_reviews_t1","options"); ?></h4>-->
      <h1 style="color:black;     margin-bottom: 4px;">
          
          <?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Nejste jediná, kdo má dost ramínek, která se zařezávají do ramen.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Nejste jediní, kdo potřebuje pracovní kalhoty, které vydrží celý den.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Nejste jediní, koho už nebaví drhnout připálené jídlo a každé dva roky kupovat novou pánev.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Nejste jediná, kdo hledá body, které není pod oblečením vidět.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Nejste jediní, komu je na sjezdovce zima – a kdo má rád dobrý vtip.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Nejste jediní, kdo neví, co by pil, až z kohoutku přestane téct čistá voda.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Nejste jediní, komu mobil spadl, zůstal na stole nebo zmizel v davu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Nejste jediní, kdo chce při tréninku více stability v kolenou.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Nejste jediný, komu košile a tričko sedí špatně kvůli břichu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Nejste jediní, koho po dlouhé směně pálí chodidla.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Nejste jediná, kdo hledá hladkou linii pod oblečením.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Nejste jediný, komu se chodidla po celé směně v pracovních botách nemůžou dočkat odpočinku.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Nejste jediní, koho po celé směně na nohou pálí chodidla.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>
          
          
          
          Nejsi sám v hledání úlevy od napětí v krku.
          
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>
          
          
          
          Nejsi sám v hledání úlevy od vbočeného palce.
          
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>
          
          
          
          Nejsi sám v hledání odlehčení zad.
          
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>
          
          
          
          Nejsi sám v hledání dokonalých kompresních ponožek.
          
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>
          
          
          
          Nejsi sám v hledání dokonalých boxerek.
          
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>

          Nejste sami v hledání hladké pleti bez vrásek.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>

          Nejste sami v hledání spolehlivé ochrany proti úniku moči.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>

          Nejste sami v hledání ostřejší siluety a lepšího držení těla.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Nejste jediný, komu Kegelovy cviky nepřinesly výsledek.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>

           Nejste jediní, kdo hledá stabilnější koleno.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Tisíce mužů už používají NORIKS ControlPro — skutečný odpor místo stlačování naprázdno.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>Tisíce zákazníků už nosí ortézu NORIKS KneeFix pro stabilnější koleno – na schodech, na procházce i při dlouhém stání.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>

          Nejste sami v hledání klidného dětského spánku.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>

          Nejste sami v hledání sezení bez bolesti.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>

          Nejste jediní, komu se víno ve sklenici příliš rychle ohřeje.

          <?php elseif ( !has_term( array( 'bokserice', 'bokserice-sastavi-paket' ), 'product_cat', get_the_ID() ) ): ?>

          <?php echo get_field("singlepp_content_standard_reviews_t2","options"); ?>
          
          <?php else: ?>
          
          Nisi sam u potrazi za savršenim boksericama.
          
          <?php endif; ?>
          
          
          </h1>
    <p class="note" style="color: black; margin-top: 0px; margin-bottom: 5px;"><?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Tisíce žen už nosí tílko NORIKS Comfort – vestavěná podprsenka bez kostic, široká měkká ramínka a žádné linie podprsenky.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Tisíce řemeslníků už nosí NORIKS UtilityPants – pružné ve 4 směrech, voděodolné a s 10 kapsami na celý pracovní den.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Tisíce zákazníků už vaří na pánvi NORIKS PureTitan – 100% čistý titan bez povlaku, kovaný povrch, na kterém se jídlo nepřichytí.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Tisíce zákaznic už nosí NORIKS ShapeBody pod každodenním oblečením.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Tisíce lyžařů už nosí kuklu NORIKS Grandpa – fleece uvnitř, žádné mlžení brýlí a obličej, za kterým se každý ohlédne dvakrát.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Tisíce rodin už mají filtrační brčko NORIKS v šuplíku, v autě i v batohu – filtruje do 0,01 mikronu, bez elektřiny a bez data expirace.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Tisíce zákazníků už nosí NORIKS Leash – mobil zůstává spojený s vámi, ve městě, na koncertě i na vodě.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Tisíce sportovců už trénují v návlecích NORIKS KneeSleeve – cílená komprese, silikon proti klouzání a prodyšný úplet.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Tisíce mužů už nosí NORIKS ShapeShorts – kompresní šortky s vysokým pasem pro plošší břicho pod oblečením.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Tisíce zákazníků už nosí pantofle NORIKS ShiftClog – lehké, s měkkou podrážkou a širokou přední částí.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Tisíce žen už nosí NORIKS Slim – tvarující prádlo, které vyhladí linii a zůstává na místě.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Tisíce dělníků už pracují v ponožkách NORIKS Tradesman – měkký polštář, zesílená pata a pásek pod klenbou.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Tisíce řemeslníků už pracují v ponožkách NORIKS SlabProof – zónové polštářování tam, kde krok dopadá nejtvrdší, zesílená pata a prsty a suchá chodidla celou směnu.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>Tisíce lidí už používá NORIKS NeckRelax pro menší bolest a napětí v krku – trakce, vibrace a teplo v jednom přístroji.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>Tisíce lidí už nosí korektor NORIKS pro menší bolest a rovnější postavení palce – doma, u televize nebo během spánku.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>Tisíce lidí už nosí ortopedický pás NORIKS pro menší bolest a stabilnější záda – v práci, při zvedání a dlouhém sezení.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>Tisíce mužů už nosí kompresní ponožky NORIKS pro lehčí a méně unavené nohy – v práci, na cestách i při tréninku.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>Tisíce mužů už nosí boxerky NORIKS – pohodlí, které vydrží celý den.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>Tisíce žen už používají HERS silikonové kolagenové pásky pro hladší, pevnější a mladší vzhled pleti.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>Tisíce mužů už nosí savé boxerky NORIKS pro sucho a sebevědomí – bez vložek a plen.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>Tisíce mužů už nosí kompresní tričko NORIKS pro vyhlazené břicho, lepší držení těla a více sebevědomí.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>Tisíce rodičů už vyměnily obyčejný polštář za NORIKS KidsNest – tišší noci, dýchání nosem a spánek, který skutečně odpočine.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>Tisíce zákazníků už používají ortopedický polštář NORIKS ErgoSit pro sezení bez bolesti kostrče, zad a kyčlí – v autě, v kanceláři i doma.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>Tisíce lidí už chladí víno s NORIKS WineCooler – tyčinkou z nerezové oceli s nalévátkem, bez kbelíku s ledem a bez rozředěného vína.<?php else: ?><?php echo get_field("singlepp_content_standard_reviews_t3","options"); ?><?php endif; ?></p>
    </div>
  </section>
  </div>
  
  
  <style>
      @media (max-width: 768px) {
          
          .basic-reviews-section  {
               padding-left: 0px;
               padding-right: 0px;
            }
            .review .content {
                font-size: 13px;
            }
            .review .info {
                font-size: 13px;
                line-height: 1.3;
            }
            .review {
  
                padding-bottom: 15px;
                margin-bottom: 16px;

            }
      }
  </style>
  
  
  <style>
.loader {
  border: 4px solid #f3f3f3;
  border-top: 4px solid #f5a623;
  border-radius: 50%;
  width: 30px;
  height: 30px;
  animation: spin 0.8s linear infinite;
  margin: 0 auto;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.extra-review-group {
  opacity: 0;
  transition: opacity 0.5s ease;
}

.extra-review-group.show {
  opacity: 1;
}
</style>







<?php 
  // ===== CONFIG: LANGUAGE & DATA =====
  $reviews_language = get_field("webshop_language", "options");
  if (!$reviews_language) { $reviews_language = "EN"; }

  // Detect if current product belongs to bokserice group
  $current_product_id = (function_exists('is_product') && is_product()) ? get_queried_object_id() : get_the_id();
  $is_bokserice_page = ( function_exists('noriks_is_type') && noriks_is_type('bokserice') );

  // Special orto products: dedicated Czech review pools (text-only, no avatars).
  $is_ortopas_page    = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $current_product_id) );
  $is_bunion_page     = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $current_product_id) );
  $is_fisiorest_page  = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $current_product_id) );
  $is_norikshers_review_page = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $current_product_id) );
  $is_leakboxers_page = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) );
  $is_kompmajice_page = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) );
  $is_kidsnest_page   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $current_product_id) );
  $is_kneefix_page    = ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) );
  $is_jastuk_page     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $current_product_id) );

  // Fallback product name shown in review cards.
  $rv_fallback_title = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ? 'Kompresní ponožky NORIKS'
                     : ( $is_ortopas_page ? 'Ortopedický pás NORIKS'
                     : ( $is_bunion_page ? 'Korektor palce NORIKS'
                     : ( $is_fisiorest_page ? 'NORIKS NeckRelax'
                     : ( $is_kneefix_page ? 'NORIKS KneeFix kolenní ortéza'
                     : ( $is_kidsnest_page ? 'NORIKS KidsNest polštář'
                     : ( $is_jastuk_page ? 'NORIKS ErgoSit ortopedický polštář'
                     : ( $is_leakboxers_page ? 'NORIKS savé boxerky'
                     : ( $is_kompmajice_page ? 'NORIKS FIT kompresní tričko'
                     : ( $is_norikshers_review_page ? 'NORIKS HERS' : 'Jedno šedé tričko' ) ) ) ) ) ) ) ) );
  if ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) { $rv_fallback_title = 'NORIKS ControlPro trenažér pánevního dna'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) { $rv_fallback_title = 'NORIKS HYD'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) { $rv_fallback_title = 'NORIKS Cloud'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) { $rv_fallback_title = 'NORIKS DuoDry'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) { $rv_fallback_title = 'NORIKS Snug polštář na celé tělo'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) { $rv_fallback_title = 'NORIKS FIT Woman tvarující tričko'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('pal') ) { $rv_fallback_title = 'NORIKS Pal vycházková hůl'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) { $rv_fallback_title = 'NORIKS Bowl ortopedická miska pro psa'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) { $rv_fallback_title = 'NORIKS MamaBelt | Bezpečnostní pás pro těhotné do auta'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) { $rv_fallback_title = 'NORIKS WineCooler chladič vína'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('red') ) { $rv_fallback_title = 'NORIKS RedRelief terapie červeným světlem'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) { $rv_fallback_title = 'NORIKS KneeHeat ohřívač a masážní přístroj na koleno'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) { $rv_fallback_title = 'NORIKS SlabProof™ Pracovní ponožky'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) { $rv_fallback_title = 'Pracovní ponožky NORIKS Tradesman'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) { $rv_fallback_title = 'NORIKS ShiftClog | Pracovní pantofle s měkkou podrážkou'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) { $rv_fallback_title = 'NORIKS ShapeShorts | Pánské kompresní šortky s vysokým pasem'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tank') ) { $rv_fallback_title = 'NORIKS Comfort | Tílko s vestavěnou podprsenkou'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) { $rv_fallback_title = 'NORIKS UtilityPants | Pružné voděodolné pracovní kalhoty s 10 kapsami'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) { $rv_fallback_title = 'NORIKS PureTitan | Pánev ze 100% čistého titanu'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) { $rv_fallback_title = 'NORIKS ShapeBody | Tvarující body'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('leash') ) { $rv_fallback_title = 'NORIKS Leash | Samonavíjecí bezpečnostní šňůrka na mobil s ocelovým lankem'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) { $rv_fallback_title = 'NORIKS KneeSleeve | Kompresní návleky na kolena a nohy (pár)'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) { $rv_fallback_title = 'NORIKS Grandpa | lyžařská kukla s realistickým obličejem'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('straw') ) { $rv_fallback_title = 'NORIKS AquaStraw | Nouzové filtrační brčko na vodu s filtrační sadou'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slim') ) { $rv_fallback_title = 'NORIKS Slim tvarující kalhotky'; }

  // Include review pools
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_snug.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_kompwom.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_bowl.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_mamabelt.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_winecooler.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('pal') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_pal.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('red') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_red.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_kneeheat.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_slabproof.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_tradesman.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_shiftclog.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_shapeshorts.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tank') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_tank.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_utilitypants.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_puretitan.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_gordura.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_leash.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_kneesleeve.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_grandpa.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_straw.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ) {
  include get_stylesheet_directory() . '/auto_reviews/CZ_slim.php';
  } else
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_cloath.php';
  } else  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_cloud.php';
  } else  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_hyd.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_controlpro.php';
  } elseif ( $is_kneefix_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_kneefix.php';
  } elseif ( $is_kidsnest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_kidsnest.php';
  } elseif ( $is_jastuk_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_ortopedski_jastuk.php';
  } elseif ( $is_leakboxers_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_leakboxers.php';
  } elseif ( $is_kompmajice_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_kompresijske-majice.php';
  } elseif ( $is_norikshers_review_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_norikshers.php';
  } elseif ( $is_fisiorest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_fisiorest.php';
  } elseif ( $is_bunion_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_bunion.php';
  } elseif ( $is_ortopas_page ) {
    include get_stylesheet_directory() . '/auto_reviews/CZ_ortopas.php';
  } elseif ( ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ) {
      include get_stylesheet_directory() . '/auto_reviews/CZ_nogavice.php';
  } elseif ( ! $is_bokserice_page )  {
    include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'.php';
  } else {
    include get_stylesheet_directory() . '/auto_reviews/CZ_bokserice.php';
  }

  include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'-2.php';

  // Ensure arrays exist
  $auto_reviews_en   = is_array($auto_reviews_en)   ? $auto_reviews_en   : [];
  $auto_reviews_ship = isset($auto_reviews_ship) && is_array($auto_reviews_ship) ? $auto_reviews_ship : [];

  // ===== HELPERS: STABLE DAILY RANDOMIZATION =====

  /**
   * Get WP/Woo timezone (fallback Europe/Ljubljana).
   */
  function reviews_wp_tz(): DateTimeZone {
    $tz_string = function_exists('wp_timezone_string') ? wp_timezone_string() : (get_option('timezone_string') ?: 'Europe/Ljubljana');
    return new DateTimeZone($tz_string ?: 'Europe/Ljubljana');
  }

  /**
   * Deterministic "random" integer in [0, $mod-1] from a seed string.
   */
  function stable_mod_index(string $seed, int $mod): int {
    if ($mod <= 0) return 0;
    $h = substr(sha1($seed), 0, 8); // 32-bit slice
    $n = hexdec($h);
    return (int) ($n % $mod);
  }

  /**
   * Deterministic shuffle based on a seed string. (Stable for a given seed.)
   */
  function shuffle_with_seed(array $arr, string $seed): array {
    if (empty($arr)) return $arr;
    $keys = array_keys($arr);
    usort($keys, function($a, $b) use ($seed) {
      $ha = sha1($seed . ':' . $a);
      $hb = sha1($seed . ':' . $b);
      return strcmp($ha, $hb);
    });
    $out = [];
    foreach ($keys as $k) { $out[] = $arr[$k]; }
    return $out;
  }

  /**
   * Build/caches a pool of products: [['title'=>..., 'url'=>...], ...]
   */
  function get_wc_product_pool(
      $transient_key = 'reviews_product_pool_cache_v4',
      $ttl = 12 * HOUR_IN_SECONDS
  ) {
      if ( ! function_exists( 'wc_get_products' ) ) {
          return [];
      }

      $product_id = 0;
      if ( function_exists( 'is_product' ) && is_product() ) {
          $product_id = get_queried_object_id();
      }

      $is_bokserice = false;
      $is_norikshers = false;
      $is_kidsnest  = false;
      $is_jastuk    = false;
      $is_fisiorest = false;
      $is_bunion = false;
      $is_ortopas = false;
      $is_nogavice = false;
      if ( $product_id ) {
          $is_bokserice = ( function_exists('noriks_is_type') && noriks_is_type('bokserice', $product_id) );
          $is_norikshers = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $product_id) );
          $is_kidsnest  = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $product_id) );
          $is_jastuk    = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $product_id) );
          $is_fisiorest = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $product_id) );
          $is_bunion = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $product_id) );
          $is_ortopas = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $product_id) );
          $is_nogavice = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice', $product_id) );
      }

      /* Kljuc se izpelje iz tipa izdelka — rocni seznam zastavic je zaostajal
         za vejami in je npr. KneeFixu stregel predpomnjeni bazen majic. */
      $noriks_key_type = 'all';
      if ( function_exists( 'noriks_is_type' ) ) {
          foreach ( array( 'kneefix', 'kidsnest', 'ortopedski-jastuk', 'leakboxers', 'kompresijske-majice', 'norikshers', 'fisiorest', 'bunion', 'ortopas', 'kompresijske-nogavice', 'nosilka', 'controlpro', 'dental', 'hairmagic', 'norikshersbrush', 'noriks-cards', 'cloath', 'bra', 'hyd', 'snore', 'cloud', 'bokserice' ) as $t ) {
              if ( noriks_is_type( $t, $product_id ) ) { $noriks_key_type = $t; break; }
          }
      }
      $cache_key = $transient_key . '_' . $noriks_key_type;

      if ( function_exists( 'get_transient' ) ) {
          $cached = get_transient( $cache_key );
          if ( ! empty( $cached ) && is_array( $cached ) ) {
              return $cached;
          }
      }

      $args = [
          'status'  => 'publish',
          'limit'   => -1,
          'return'  => 'ids',
          'orderby' => 'date',
          'order'   => 'DESC',
      ];

      if ( $is_kidsnest ) {
          $args['category'] = [ 'orto-kidsnest' ];
      } elseif ( $is_jastuk ) {
          $args['category'] = [ 'orto-ortopedski-jastuk' ];
      } elseif ( $is_norikshers ) {
          $args['category'] = [ 'orto-norikshers', 'orto-noriks-hers' ];
      } elseif ( $is_bokserice ) {
          $args['category'] = [ 'boxerky' ];
      } elseif ( $is_fisiorest ) {
        $args['category'] = [ 'orto-fisiorest', 'fisiorest' ];
    } elseif ( $is_bunion ) {
        $args['category'] = [ 'orto-bunion', 'bunion' ];
    } elseif ( $is_ortopas ) {
        $args['category'] = [ 'orto-ortopas', 'ortopas' ];
    } elseif ( $is_nogavice ) {
        $args['category'] = [ 'ponozky', 'orto-kompresijske-carape' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $product_id) ) {
        $args['category'] = [ 'orto-kneefix' ];
      } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro', $product_id) ) {
        $args['category'] = [ 'orto-controlpro' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $product_id) ) {
        $args['category'] = [ 'orto-leak-boxers', 'leak-boxers' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $product_id) ) {
        $args['category'] = [ 'orto-kompresijske-majice', 'kompresijske-majice' ];
    } else {
          // Stranice majica: bazen SAMO iz kategorije majica (s podkategorijama).
          // Prije je uzimao sve osim bokserica, pa su recenzije o majicama
          // zavrsavale pod orto proizvodima (Cloth XXL, Cool Curl…).
          $args['category'] = [ 'tricka' ];
      }

      $ids = wc_get_products( $args );

      $pool = [];
      if ( ! empty( $ids ) ) {
          foreach ( $ids as $pid ) {
              $title = get_the_title( $pid );
              $url   = get_permalink( $pid );
              if ( $title && $url ) {
                  $pool[] = [
                      'title' => $title,
                      'url'   => $url,
                  ];
              }
          }
      }

      if ( function_exists( 'set_transient' ) ) {
          set_transient( $cache_key, $pool, $ttl );
      }

      return $pool;
  }

  /**
   * Load avatar images from theme folder and return URLs.
   * Expected folders:
   *  - /auto_reviews/bokserice-slike/
   *  - /auto_reviews/majice-slike/
   */
  function get_review_avatar_pool(string $type = 'majice'): array {
    $type = ($type === 'bokserice') ? 'bokserice' : 'majice';

    $dir_path = trailingslashit(get_stylesheet_directory()) . 'auto_reviews/' . $type . '-slike/';
    $dir_url  = trailingslashit(get_stylesheet_directory_uri()) . 'auto_reviews/' . $type . '-slike/';

    if ( ! is_dir($dir_path) ) return [];

    $files = glob($dir_path . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
    if (empty($files)) return [];

    $urls = [];
    foreach ($files as $f) {
      $base = basename($f);
      if ($base && $base[0] !== '.') {
        $urls[] = $dir_url . rawurlencode($base);
      }
    }
    return $urls;
  }

  /**
   * Assign avatars (some real, some placeholder) deterministically per day + review index.
   * If real image is chosen, sets $r['avatar_url'].
   */
  function assign_avatars_stable(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $real_probability_percent = 60): array {
    $count = count($avatar_pool);
    foreach ($reviews as $i => &$r) {
      $r['avatar_url'] = '';

      if ($count <= 0) continue;

      $roll = stable_mod_index($daily_seed . ':avatar-roll:' . $context_seed . ':' . $i, 100);
      if ($roll < max(0, min(100, $real_probability_percent))) {
        $pick_i = stable_mod_index($daily_seed . ':avatar-pick:' . $context_seed . ':' . $i, $count);
        $r['avatar_url'] = $avatar_pool[$pick_i] ?? '';
      }
    }
    return $reviews;
  }
  
  
  
  /**
 * Avatar images rules:
 * - First $first_n reviews ALWAYS get an image (if available)
 * - Remaining images (unique) are placed randomly within reviews [$range_start .. $range_end]
 * - Each image can appear ONLY once
 * - Deterministic per day (stable daily seed)
 */
function assign_unique_avatars_first3_then_random_until30(
  array $reviews,
  array $avatar_pool,
  string $daily_seed,
  string $context_seed = 'product',
  int $first_n = 3,
  int $range_start = 3,   // 0-based index: review #4
  int $range_end = 30     // 1-based count: up to review #30 -> last index 29
): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure key exists and default is placeholder
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffle of images (stable per day)
  $pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);
  $pool_count = count($pool);

  // 1) First N reviews always get images (as many as available)
  $first_n = max(0, min($first_n, $total, $pool_count));
  for ($i = 0; $i < $first_n; $i++) {
    $reviews[$i]['avatar_url'] = $pool[$i] ?? '';
  }

  // If no more images left, finish
  if ($pool_count <= $first_n) return $reviews;

  // 2) Randomly place remaining images from review #4 to #30 (indexes 3..29)
  $last_index = min($total - 1, $range_end - 1);
  if ($last_index < $range_start) return $reviews;

  $eligible = range($range_start, $last_index);

  // Deterministic shuffle of eligible positions (stable per day)
  $eligible = shuffle_with_seed($eligible, 'avatar-positions:' . $daily_seed . ':' . $context_seed);

  $remaining_images = array_slice($pool, $first_n);
  $take = min(count($remaining_images), count($eligible));

  for ($j = 0; $j < $take; $j++) {
    $pos = $eligible[$j];
    $reviews[$pos]['avatar_url'] = $remaining_images[$j] ?? '';
  }

  return $reviews;
}
  
  
  
  /**
 * Assign avatars for first N reviews:
 * - Use each real image at most once (no repeats).
 * - Only apply to first $use_first_n reviews.
 * - After that (or if pool runs out), use placeholder (avatar_url = '').
 * Deterministic per day.
 */
function assign_unique_avatars_first_n(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $use_first_n = 10): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure every review has the key
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffled image order for the day + context
  $shuffled_pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);

  // We can only place as many images as we have, and only in first N reviews
  $limit = min($use_first_n, $total, count($shuffled_pool));

  for ($i = 0; $i < $limit; $i++) {
    $reviews[$i]['avatar_url'] = $shuffled_pool[$i] ?? '';
  }

  return $reviews;
}

  /**
   * Assign a deterministic product (title+url) to each review for the day.
   * Stable per day AND per review index.
   */
  function assign_products_stable(array $reviews, array $product_pool, string $daily_seed): array {
    $count = count($product_pool);
    foreach ($reviews as $i => &$r) {
      if ($count > 0) {
        $pick = $product_pool[ stable_mod_index($daily_seed . ':prod:' . $i, $count) ];
        $r['product_title'] = $pick['title'];
        $r['product_url']   = $pick['url'];
      } else {
        $r['product_title'] = $r['product_title'] ?? '';
        $r['product_url']   = $r['product_url']   ?? '';
      }
    }
    return $reviews;
  }

  /**
   * Distribute review dates backward from today to a cutoff date (inclusive),
   * with a deterministic per-day count using the daily seed.
   */
  function assign_dates_stable(array $reviews, string $cutoff_date_string = '20.6.2025', int $min_per_day = 2, int $max_per_day = 9, string $display_format = 'j.n.Y'): array {
    if (empty($reviews)) return $reviews;

    $tz      = reviews_wp_tz();
    $today   = new DateTime('today', $tz);
    $today->modify('-7 days'); // newest review date = today - 7 days
    $cutoff  = DateTime::createFromFormat('j.n.Y', $cutoff_date_string, $tz) ?: new DateTime('20.6.2025', $tz);
    if ($cutoff > $today) $cutoff = clone $today;

    $daily_seed = $today->format('Y-m-d');
    $reviews    = shuffle_with_seed($reviews, 'reviews-order:' . $daily_seed);

    $total    = count($reviews);
    $assigned = 0;
    $day_off  = 0;

    while ($assigned < $total) {
      $date = (clone $today)->modify("-{$day_off} days");
      if ($date < $cutoff) $date = clone $cutoff;

      $span   = max(0, $max_per_day - $min_per_day);
      $add    = ($span > 0) ? (stable_mod_index('perday:'.$daily_seed.':'.$day_off, $span + 1)) : 0;
      $perday = $min_per_day + $add;

      $take = min($perday, $total - $assigned);
      for ($i = 0; $i < $take; $i++) {
        $reviews[$assigned]['assigned_date'] = $date->format($display_format);
        $assigned++;
      }

      $day_off++;
      if ($date == $cutoff && $assigned >= $total) break;
    }

    foreach ($reviews as &$r) {
      if (empty($r['assigned_date'])) $r['assigned_date'] = $cutoff->format($display_format);
    }
    return $reviews;
  }

  // ===== BUILD FOR TODAY =====
  $tz         = reviews_wp_tz();
  $today_obj  = new DateTime('today', $tz);
  $daily_seed = $today_obj->format('Y-m-d');

  // Avatar pools based on page category
  $avatar_type = $is_bokserice_page ? 'bokserice' : 'majice';
  // Belt + bunion + fisiorest + norikshers + leak boxers + kompresni tricka + kidsnest + ortopedicky polstar: text-only reviews (no avatar images).
  $noriks_no_photos = function_exists('noriks_is_type') && (
        noriks_is_type('kompresijske-nogavice') ||
        noriks_is_type('ortopas') ||
        noriks_is_type('bunion') ||
        noriks_is_type('fisiorest') ||
        noriks_is_type('kneefix') ||
        noriks_is_type('kidsnest') ||
        noriks_is_type('ortopedski-jastuk') ||
        noriks_is_type('leakboxers') ||
        noriks_is_type('kompresijske-majice') ||
        noriks_is_type('norikshers') ||
        noriks_is_type('nosilka') ||
        noriks_is_type('controlpro') ||
        noriks_is_type('dental') ||
        noriks_is_type('hairmagic') ||
        noriks_is_type('norikshersbrush') ||
        noriks_is_type('noriks-cards') ||
        noriks_is_type('cloath') ||
        noriks_is_type('bra') ||
        noriks_is_type('hyd') ||
        noriks_is_type('snore') ||
        noriks_is_type('cloud') ||
        noriks_is_type('snug') ||
        noriks_is_type('kompwom') ||
        ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) ||
        noriks_is_type('pal') ||
        noriks_is_type('red') ||
        noriks_is_type('kneeheat') ||
        noriks_is_type('slabproof') ||
        noriks_is_type('tradesman') ||
        noriks_is_type('shiftclog') ||
        noriks_is_type('shapeshorts') ||
        noriks_is_type('tank') ||
        noriks_is_type('utilitypants') ||
        noriks_is_type('puretitan') ||
        noriks_is_type('gordura') ||
        noriks_is_type('leash') ||
        noriks_is_type('grandpa') ||
        noriks_is_type('straw') ||
        noriks_is_type('kneesleeve') ||
        noriks_is_type('slim')
  );
  // fotografije osoba: samo na odjeci (majice, bokserice, kompleti), ne na ortopedskim pomagalima
  // MAJICE i BOKSERICE: recenzije BEZ fotografija - isti uvjet kao nove why sekcije.
  $noriks_no_photos = $noriks_no_photos
    || has_term( array( 'tricka', 'orto-majice', 'orto-majica-darila' ), 'product_cat', get_the_ID() )
    || has_term( 'sady', 'product_cat', get_the_ID() )
    || has_term( array( 'boxerky', 'orto-bokserice' ), 'product_cat', get_the_ID() );
  $avatar_pool = $noriks_no_photos ? array() : get_review_avatar_pool($avatar_type);

  // On single-product landing pages (leak boxers / kompresni tricka) the cards should
  // reference THIS product (via $rv_fallback_title), not random pool products.
    // Izdelki z lastnim imenom v karticah mnenj ne smejo dobiti nakljucnega izdelka iz kataloga.
  $rv_own_name = ( function_exists('noriks_is_type') && (
      noriks_is_type('cloud') || noriks_is_type('cloath') || noriks_is_type('hyd') || noriks_is_type('snug')
   || noriks_is_type('kompwom') || ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) || noriks_is_type('pal') || noriks_is_type('red') || noriks_is_type('kneeheat') || noriks_is_type('slabproof') || noriks_is_type('tradesman') || noriks_is_type('shiftclog') || noriks_is_type('shapeshorts') || noriks_is_type('tank') || noriks_is_type('utilitypants') || noriks_is_type('puretitan') || noriks_is_type('gordura') || noriks_is_type('leash') || noriks_is_type('kneesleeve') || noriks_is_type('grandpa') || noriks_is_type('straw') || noriks_is_type('slim')
   || noriks_is_type('controlpro') || noriks_is_type('kidsnest') || noriks_is_type('ortopedski-jastuk')
   || noriks_is_type('bunion') || noriks_is_type('fisiorest') || noriks_is_type('ortopas')
   || noriks_is_type('norikshers') || noriks_is_type('kompresijske-nogavice') ) );
  $product_pool = ( $is_leakboxers_page || $is_kompmajice_page || $is_kneefix_page || $rv_own_name ) ? array() : get_wc_product_pool();

  // 1) Stable daily shuffle of review pools
  $auto_reviews_en   = shuffle_with_seed($auto_reviews_en,   'pool-en:'   . $daily_seed);
  $auto_reviews_ship = shuffle_with_seed($auto_reviews_ship, 'pool-ship:' . $daily_seed);

  // 2) Stable product assignment for the day
  $auto_reviews_en   = assign_products_stable($auto_reviews_en,   $product_pool, $daily_seed);
  $auto_reviews_ship = assign_products_stable($auto_reviews_ship, $product_pool, $daily_seed);

  // 3) Deterministic date distribution back to cutoff 20.06.2025
  $auto_reviews_en   = assign_dates_stable($auto_reviews_en,   '20.6.2025', 2, 9, 'j.n.Y');
  $auto_reviews_ship = assign_dates_stable($auto_reviews_ship, '20.6.2025', 2, 9, 'j.n.Y');


  // 4) Deterministic avatars (some real, some placeholder)
$auto_reviews_en   = assign_unique_avatars_first3_then_random_until30($auto_reviews_en,   $avatar_pool, $daily_seed, 'product', 3, 3, 30);

$auto_reviews_ship = assign_unique_avatars_first_n($auto_reviews_ship, $avatar_pool, $daily_seed, 'shipping', 0);

  
  

  // ===== PAGINATION CHUNKS =====
  $initial_count = 18;   // show on load
  $load_count    = 9;    // per "load more"

  $initial_product   = array_slice($auto_reviews_en, 0, $initial_count);
  $remaining_product = array_slice($auto_reviews_en, $initial_count);
  $chunks_product    = array_chunk($remaining_product, $load_count);

  $initial_ship   = array_slice($auto_reviews_ship, 0, $initial_count);
  $remaining_ship = array_slice($auto_reviews_ship, $initial_count);
  $chunks_ship    = array_chunk($remaining_ship, $load_count);

  // Dynamic counts
  $prod_count = count($auto_reviews_en);
  $ship_count = count($auto_reviews_ship);
?>

<?php if ( $is_ortopas_page || $is_bunion_page || $is_fisiorest_page || $is_norikshers_review_page || $is_leakboxers_page || $is_kompmajice_page || $is_kidsnest_page || $is_jastuk_page || $is_kneefix_page ) : ?>
<style>/* belt + bunion + fisiorest + norikshers + leak boxers + kompresni tricka + kidsnest + ortopedicky polstar: text-only reviews, no avatar */ #reviews-section .avatar { display: none !important; }</style>
<?php endif; ?>

<section id="reviews-section" class="basic-reviews-section" style="margin-bottom:40px!important;padding-bottom:40px!important;">
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1440px;padding-top:20px!important;margin:0 auto;padding-left: 10px; padding-right: 10px;">

    <!-- Tabs -->
    <div class="reviews-tabs" style="display:flex;gap:18px;border-bottom:1px solid #cbc8c8;margin-bottom:18px;">
      <button type="button" class="reviews-tab is-active" data-tab="product"
        style="appearance:none;background:#00000008;border:1px solid #cbc8c8;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Recenze produktu', 'your-textdomain'); ?> (692)
      </button>
      <button type="button" class="reviews-tab" data-tab="shipping"
        style="appearance:none;background:transparent;border:1px solid transparent;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Recenze doručení', 'your-textdomain'); ?> (389)
      </button>
    </div>

    <!-- PRODUCT GRID (default visible) -->
    <div class="reviews-grid" id="reviews-grid-product">
      <?php if (!empty($initial_product)) : foreach ($initial_product as $review) :
        $name  = $review['name'] ?? 'Anonymní';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title"><a href="<?php echo esc_url($url); ?>">
              <?php echo esc_html($title); ?>
            </a></h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Potvrzeno','your-textdomain'); ?></span>
          </div>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

    <!-- SHIPPING GRID (hidden initially) -->
    <div class="reviews-grid" id="reviews-grid-shipping" style="display:none;">
      <?php if (!empty($initial_ship)) : foreach ($initial_ship as $review) :
        $name  = $review['name'] ?? 'Anonymní';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title">
              <a href="<?php echo esc_url($url); ?>">
                <?php echo esc_html($title); ?>
              </a>
            </h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Potvrzeno','your-textdomain'); ?></span>
          </div>
          <?php if (!empty($review['headline'])) : ?>
            <div class="headline"><?php echo esc_html($review['headline']); ?></div>
          <?php endif; ?>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

  </div>

  <!-- Controls: one CTA row, reused per tab -->
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1100px;margin-top:30px!important;margin:0 auto;">
    <div class="cta-button" style="background:transparent;padding:0;justify-content:left;">
      <a class="cta-button2 button button--xl"
         style="margin:0 auto;text-align:left;background:black;font-family:'Roboto',sans-serif;color:#fff;text-transform:none;font-size:15px;padding:10px 25px;"
         href="#">Načíst více</a>
    </div>
    <div id="reviews-loading" style="display:none;text-align:center;padding:15px;">
      <div class="loader"></div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    // Data from PHP (already include product_title/product_url/assigned_date/avatar_url)
    const chunksProduct = <?php echo json_encode($chunks_product); ?>;
    const chunksShip    = <?php echo json_encode($chunks_ship); ?>;

    let nextProduct = 0;
    let nextShip    = 0;

    const tabs    = document.querySelectorAll('.reviews-tab');
    const gridP   = document.getElementById('reviews-grid-product');
    const gridS   = document.getElementById('reviews-grid-shipping');
    const seeMore = document.querySelector('.cta-button2');
    const loader  = document.getElementById('reviews-loading');

    let activeTab = 'product';

    function setTab(tab){
      activeTab = tab;
      tabs.forEach(t=>{
        if(t.dataset.tab === tab){ t.classList.add('is-active'); t.style.background='#00000008'; t.style.borderColor='#e6e6e6'; }
        else{ t.classList.remove('is-active'); t.style.background='transparent'; t.style.borderColor='transparent'; }
      });
      if(tab === 'product'){ gridP.style.display='grid'; gridS.style.display='none'; }
      else{ gridP.style.display='none'; gridS.style.display='grid'; }

      const moreAvail = tab === 'product'
        ? (nextProduct < (chunksProduct?.length || 0))
        : (nextShip < (chunksShip?.length || 0));
      if (seeMore) seeMore.style.display = moreAvail ? 'inline-block' : 'none';
    }

    setTab('product');
    tabs.forEach(btn => btn.addEventListener('click', ()=> setTab(btn.dataset.tab)));

    // Escape helper
    const esc = (str) => String(str ?? '').replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[s]));

    function avatarHtml(avatarUrl){
      if(avatarUrl){
        return `<div class="avatar"><img src="${esc(avatarUrl)}" alt="" loading="lazy" /></div>`;
      }
      return `<div class="avatar">👤</div>`;
    }

    // Append a chunk of cards into a grid
    function appendChunk(grid, chunk){
      chunk.forEach(function(review){
        const article = document.createElement('article');
        article.className = 'review-card is-new';

        const url       = review.product_url   || '#';
        const title     = review.product_title || '<?php echo esc_js($rv_fallback_title); ?>';
        const name      = review.name          || 'Anonymní';
        const text      = review.text          || '';
        const headline  = review.headline      || '';
        const date      = review.assigned_date || '';
        const avatarUrl = review.avatar_url    || '';

        article.innerHTML = `
          <div class="card-top">
            <h3 class="product-title"><a href="${esc(url)}">${esc(title)}</a></h3>
            <div class="date">${esc(date)}</div>
          </div>
          <div class="stars">★★★★★</div>
          <div class="identity">
            ${avatarHtml(avatarUrl)}
            <div class="name">${esc(name)}</div>
            <span class="verified"><?php _e('Potvrzeno','your-textdomain'); ?></span>
          </div>
          ${headline ? `<div class="headline">${esc(headline)}</div>` : ''}
          <div class="content">${esc(text)}</div>
        `;
        grid.appendChild(article);
      });
    }

    seeMore && seeMore.addEventListener('click', function(e){
      e.preventDefault();
      seeMore.style.display='none';
      loader.style.display='block';

      setTimeout(function(){
        if(activeTab === 'product' && nextProduct < (chunksProduct?.length || 0)){
          appendChunk(gridP, chunksProduct[nextProduct]);
          nextProduct++;
        }else if(activeTab === 'shipping' && nextShip < (chunksShip?.length || 0)){
          appendChunk(gridS, chunksShip[nextShip]);
          nextShip++;
        }
        loader.style.display='none';
        const moreAvail = activeTab === 'product'
          ? (nextProduct < (chunksProduct?.length || 0))
          : (nextShip < (chunksShip?.length || 0));
        if(moreAvail) seeMore.style.display='inline-block';
      }, 400);
    });
  });
</script>

<!-- new review styling -->
<style>
/* ===== Reviews: Full corrected CSS ===== */

/* Section + container */
#reviews-section{
  font-family: "Roboto", system-ui, -apple-system, Segoe UI, Arial, sans-serif;
  background:#f9f9f9;
}
.basic-reviews-section-container{
  max-width:1440px;
  margin:0 auto;
  padding:0 0px;
}

/* Tabs */
.reviews-tabs{ display:flex; gap:18px; border-bottom:1px solid #eee; margin-bottom:18px; }
.reviews-tab{
  appearance:none; background:transparent; border:1px solid transparent; border-bottom:0;
  padding:8px 14px; font-weight:700; cursor:pointer;
}
.reviews-tab.is-active{ background:#00000008; border-color:#e6e6e6; }

/* Grid */
.reviews-grid{
  display:grid;
  grid-template-columns:repeat(3, 1fr);
  gap:10px;
  width:100%;
}
@media (max-width:1100px){
  .reviews-grid{ grid-template-columns:repeat(2, 1fr); }
}
@media (max-width:640px){
  .reviews-grid{ grid-template-columns:1fr; }
}

/* Card */
.review-card{
  width:100%;
  height:100%;
  background:#fff;
  border:1px solid #efefef;
  border-radius:4px;
  box-shadow: 0px 4px 16px rgba(0, 0, 0, 0.1);
  padding:18px 20px;
  display:flex;
  flex-direction:column;
}

/* Card top */
.review-card .card-top{
  display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
  margin:-2px 0 6px;
}
.review-card .product-title{
  margin:0; font-weight:800; font-size:16px; line-height:1.25;
}
.review-card .product-title a{
  color:#0e0e0e; text-decoration:underline; text-underline-offset:2px;
}
.review-card .date{
  color:#8c8c8c; font-size:13px; white-space:nowrap; margin-top:2px;
}

/* Stars */
.review-card .stars{
  letter-spacing:3px; font-size:18px; color:#0f0f0f; margin:2px 0 10px;
}

/* Identity */
.review-card .identity{
    
  display:flex;
  align-items:flex-start;   /* ⬅️ top-align items */
  gap:12px;
  margin:2px 0 12px;
  
  
}
.review-card .avatar{
  width:32px; height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex; align-items:center; justify-content:center;
  font-size:18px; color:#000; background:#fff;
  overflow:hidden;
}
.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}
.review-card .name{ font-weight:700; color:#111; font-size:15px; }
.review-card .verified{
  display:inline-block; background:#0f0f0f; color:#fff;
  font-size:12px; font-weight:700; line-height:1;
  padding:5px 8px 4px; border-radius:3px; margin-left:6px;
}

/* Headline + body */
.review-card .headline{ font-weight:800; font-size:16px; color:#111; margin:6px 0 6px; }
.review-card .content{ color:#2b2b2b; font-size:15px; line-height:1.7; }

/* Reveal for appended cards */
.review-card.is-new{ animation:rv-fade .28s ease-out both; }
@keyframes rv-fade{ from{opacity:0; transform:translateY(6px);} to{opacity:1; transform:none;} }

/* Loader */
#reviews-loading .loader{
  width:28px; height:28px; border:3px solid #e6e6e6; border-top-color:#111; border-radius:50%;
  margin:0 auto; animation:rv-spin .75s linear infinite;
}
@keyframes rv-spin{ to{ transform:rotate(360deg);} }



/* Default avatar (placeholder) stays 32x32 */
.review-card .avatar{
  width:32px;
  height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  color:#000;
  background:#fff;
  overflow:hidden;
}

/* If avatar contains a real image -> make it 80x80 */
.review-card .avatar:has(img){
  width:250px;
  height:250px;
  font-size:0; /* hide any accidental text spacing */
  align-items:stretch;
  justify-content:stretch;
}

.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

/* ONLY reviews with real image */
.review-card .identity:has(.avatar img){
  display:block;              /* ⬅️ image gets own row */
}

/* Real image wrapper */
.review-card .avatar:has(img){
  width:100%;
  height:auto;
  border:none;
  margin-bottom:10px;
}

/* Real image itself */
.review-card .avatar img{
  width:100%;
  max-width:320px;
  height:auto;
  display:block;
  object-fit:cover;
  border:1px solid #dfdfdf;
  border-radius:4px;
}

/* Name + verified BELOW image */
.review-card .identity:has(.avatar img) .name,
.review-card .identity:has(.avatar img) .verified{
  display:inline-block;
  vertical-align:middle;
}


@media (max-width: 991px){

  /* ONLY reviews with real image */
  .review-card .avatar:has(img){
    max-width:100%;
  }

  .review-card .avatar img{
    width:100%;        /* ✅ full width on mobile */
    max-width:100%;
    height:auto;
  }

}


</style>






<?php
$faq_list = get_field('faq_list', 'option');
$faq_list2 = get_field('faq_list_2', 'option');
$faq_list3 = get_field('faq_list_3', 'option');

// Special orto products: swap ONLY the product-info FAQ container ("...o produktu");
// delivery/returns containers stay untouched.
$is_ortopas_faq    = ( function_exists('noriks_is_type') && noriks_is_type('ortopas') );
$is_controlpro_faq = ( function_exists('noriks_is_type') && noriks_is_type('controlpro') );
$is_bunion_faq     = ( function_exists('noriks_is_type') && noriks_is_type('bunion') );
$is_fisiorest_faq  = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') );
$is_norikshers_faq = ( function_exists('noriks_is_type') && noriks_is_type('norikshers') );
$is_leakboxers_faq = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') );
$is_kompmajice_faq = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') );
$is_kidsnest_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') );
$is_kneefix_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kneefix') );
$is_jastuk_faq     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') );

// NORIKS FIT (kompresní/tvarující tričko) — FAQ o produktu (překlad, NORIKS FIT).
$kompmajice_faq = array(
  array(
    'questioon' => 'Pro koho je NORIKS FIT určen?',
    'answer'    => 'NORIKS FIT je stvořen pro muže, kteří chtějí štíhlejší vzhled, vrátit si sebevědomí ve vlastní tělo, napravit držení těla, cítit se během dne energičtěji a vypadat štíhleji pod jakýmkoli oblečením.'
  ),
  array(
    'questioon' => 'Jak tričko NORIKS FIT vlastně funguje?',
    'answer'    => 'NORIKS FIT používá pokročilou iontovou kompresní tkaninu, která aktivuje přirozenou reakci těla. Mikrotkaná vlákna podporují zdravou cirkulaci a pomáhají vám udržet vzpřímené držení těla od rána do večera. Při pravidelném nošení přináší viditelně tvarovanější trup, lepší zarovnání páteře a více sebevědomí.'
  ),
  array(
    'questioon' => 'Jak rychle si všimnu výsledků?',
    'answer'    => 'Každé tělo je jiné, ale většina zákazníků hlásí viditelnou změnu během prvních 30 dnů. Pro nejlepší účinek noste NORIKS FIT každý den a kombinujte ho s vyváženou stravou a pravidelným pohybem.'
  ),
  array(
    'questioon' => 'Je vidět pod košilí?',
    'answer'    => 'Ne. NORIKS FIT je tenký, diskrétní a neviditelný pod jakoukoli košilí, a přitom tvaruje břicho a hrudník a podporuje držení těla.'
  ),
  array(
    'questioon' => 'Jak se pere a z čeho je vyroben?',
    'answer'    => 'Je vyroben z 80 % nylonu a 20 % elastanu. Perte ho ve studené vodě na šetrný program, abyste zachovali kompresi a prodloužili životnost tkaniny.'
  ),
);

// NORIKS LEAK BOXERS (inkontinenční boxerky) — FAQ o produktu (překlad, NORIKS).
$leakboxers_faq = array(
  array(
    'questioon' => 'Proč si NORIKS vybralo více než 123 000 mužů?',
    'answer'    => 'NORIKS jsou nejsavější pratelné boxerky pro mužský únik moči: pojmou až 300 ml, neobsahují škodlivé látky, jsou pratelné a opakovaně použitelné (ekologická alternativa jednorázových vložek), navržené pro celodenní pohodlí a sebevědomí. Celých 87 % zákazníků si po prvním nákupu objedná znovu.'
  ),
  array(
    'questioon' => 'Kolik absorbují?',
    'answer'    => 'Až 300 ml — téměř 3× více než většina produktů na trhu. Díky 7vrstvému jádru PureDry™ se tekutina okamžitě absorbuje a uzamkne hluboko uvnitř, kůže zůstává suchá a vnější vrstva je voděodolná.'
  ),
  array(
    'questioon' => 'Jsou vidět pod oblečením?',
    'answer'    => 'Ne. Boxerky NORIKS jsou tenké, diskrétní a pružné — vypadají a působí jako běžné prádlo, bez objemnosti a bez pocitu „pleny“.'
  ),
  array(
    'questioon' => 'Jak se perou?',
    'answer'    => 'Perte na 30–40 °C, bez aviváže a bělidla, sušte na vzduchu. Savost si udrží i po stovkách praní.'
  ),
  array(
    'questioon' => 'Je doručení diskrétní?',
    'answer'    => 'Ano. Všechny objednávky posíláme v neutrálním, diskrétním balení bez viditelného označení obsahu, abychom chránili vaše soukromí.'
  ),
  array(
    'questioon' => 'Z čeho jsou vyrobeny?',
    'answer'    => 'Vnější vrstva z bambusového vlákna s elastanem, 7vrstvé savé jádro z technických mikrovláken a voděodolná prodyšná membrána.'
  ),
);

// KidsNest dětský polštář — FAQ o produktu (NORIKS, zmírněná tvrzení).
$kneefix_faq = array(
  array(
    'questioon' => 'Je KneeFix vhodný pro každodenní nošení?',
    'answer'    => 'Ano. NORIKS KneeFix byl vyvinut právě pro běžné pohyby — chůzi, práci, chození po schodech či delší stání.',
  ),
  array(
    'questioon' => 'Mohu si kompresi nastavit sám?',
    'answer'    => 'Ano. Vestavěným přesným kolečkem si kompresi nastavíte sami — tolik opory, kolik je vám příjemné.',
  ),
  array(
    'questioon' => 'Sjíždí ortéza při chůzi?',
    'answer'    => 'KneeFix má protiskluzový silikonový okraj, který pomáhá omezit sjíždění a rolování ortézy během nošení.',
  ),
  array(
    'questioon' => 'Mohu ortézu nosit pod oblečením?',
    'answer'    => 'Ano. Pružný a tenký střih umožňuje pohodlné nošení pod většinou běžného oblečení.',
  ),
  array(
    'questioon' => 'Je ortéza vhodná pro obě kolena?',
    'answer'    => 'Při objednávce vyberete stranu (levá nebo pravá), takže ortéza sedne přesně tomu kolenu, které chcete podepřít.',
  ),
  array(
    'questioon' => 'Mohu ortézu nosit delší dobu?',
    'answer'    => 'Ortéza je vyvinuta pro každodenní nošení. Mnozí zákazníci ji nosí v práci, na procházce i při běžných činnostech.',
  ),
  array(
    'questioon' => 'Jak vybrat velikost?',
    'answer'    => 'Velikosti jsou určeny podle tělesné hmotnosti: M (50–75 kg), L (76–90 kg), XL (91–110 kg) a 2XL (110 kg+).',
  ),
);

$kidsnest_faq = array(
  array( 'questioon' => 'Jak rychle uvidím, že dýchání ústy přestává?', 'answer' => 'Většina rodičů si všimne tiššího dýchání a méně probouzení s otevřenými ústy během prvních 5–7 nocí. Do 14. noci se u většiny dětí zklidní chrápání a rty zůstávají zavřené. Plný rozdíl — viditelně lepší polohu a klidnější spánek — rodiče nejčastěji popisují kolem 21. až 30. dne. Používejte ho každou noc.' ),
  array( 'questioon' => 'Pro jaký věk je KidsNest určen?', 'answer' => 'KidsNest je k dispozici ve třech velikostech: 1–3, 3–9 a 9–14 let. Nejdůležitější okno je mezi 3. a 9. rokem, kdy se patro a čelist vyvíjejí nejintenzivněji — ale každý věk má svou velikost a svůj přínos.' ),
  array( 'questioon' => 'Je bezpečný? Co je uvnitř?', 'answer' => 'KidsNest je vyroben z hypoalergenní paměťové pěny — bez formaldehydu, těžkých kovů a BPA. Je odolný vůči roztočům a prodyšný a potah se dá sundat a vyprat v pračce.' ),
  array( 'questioon' => 'Bude ho mé dítě opravdu používat?', 'answer' => 'Ano. Ergonomický tvar působí jako opora, ne jako něco zvláštního — většina dětí si zvykne za 1–2 noci. Rodiče často hlásí, že děti po prvním týdnu nechtějí spát bez něj. 3zónová struktura přirozeně přijímá hlavu — neexistuje „správný způsob“, žádné boje před spaním.' ),
  array( 'questioon' => 'Funguje, i když mé dítě už dýchá ústy?', 'answer' => 'Ano — právě pro takové děti je navržen. 3zónová struktura pomáhá zabránit zaklánění hlavy, kvůli kterému se ústa ve spánku otevírají. U většiny dětí se během 7–14 nocí rty přirozeně zavřou a dýchání nosem se vrátí.' ),
  array( 'questioon' => 'Co když mému dítěti nepomůže?', 'answer' => 'Nechte dítě spát na KidsNestu 30 nocí. Pokud nevidíte rozdíl — méně dýchání ústy, tišší noci, klidnější spánek — ozvěte se nám a vrátíme vám peníze. Bez otázek a bez drobného písma.' ),
);

// ErgoSit ortopedický polštář — FAQ o produktu (NORIKS).
$jastuk_faq = array(
  array( 'questioon' => 'Jak NORIKS ErgoSit zmírňuje bolest při sezení?', 'answer' => 'ErgoSit má výřez pro kostrč, který odstraňuje přímý tlak na kostrční kost a sedací nerv, zatímco anatomický tvar z paměťové pěny s vysokou hustotou rovnoměrně rozkládá váhu na kyčle a stehna. Tím se odlehčí citlivá místa a podpoří zdravé, vzpřímené držení těla.' ),
  array( 'questioon' => 'Kde všude mohu polštář používat?', 'answer' => 'Kdekoli sedíte — v autě, na kancelářské židli, na jídelní židli, na invalidním vozíku nebo doma. Stabilní protiskluzová základna ho drží na místě, takže pohodlí jde s vámi celý den.' ),
  array( 'questioon' => 'Neproleží se pěna časem?', 'answer' => 'Ne. ErgoSit používá paměťovou pěnu s vysokou hustotou, která si udrží tvar a pevnost i po dlouhodobém každodenním používání — na rozdíl od levných polštářů, které se rychle proleží.' ),
  array( 'questioon' => 'Dá se potah prát?', 'answer' => 'Ano. Potah se sundává a lze ho prát v pračce, takže polštář zůstává svěží a čistý. Tkanina je prodyšná a hypoalergenní.' ),
  array( 'questioon' => 'Sedne na moji židli nebo sedadlo?', 'answer' => 'ErgoSit má univerzální tvar a sedne na většinu autosedadel, kancelářských a kuchyňských židlí i invalidních vozíků. Žádné velikosti — jeden model padne všem.' ),
  array( 'questioon' => 'Za jak dlouho pocítím rozdíl?', 'answer' => 'Většina uživatelů pocítí menší tlak na kostrč a pohodlnější sezení už od prvního dne. Lepší držení těla a méně bolesti zad se dále buduje pravidelným používáním.' ),
  array( 'questioon' => 'Existuje záruka vrácení peněz?', 'answer' => 'Ano, každý NORIKS ErgoSit přichází se zárukou pohodlí na 30 dní. Pokud nepocítíte méně bolesti a více pohodlí, kontaktujte nás a vyřešíme to.' ),
);

// Korektor vbočeného palce — FAQ o produktu (překlad, NORIKS).
$bunion_faq = array(
  array( 'questioon' => 'Jak rychle se budu cítit lépe?', 'answer' => 'Přibližně 30 minut — tolik času je potřeba, aby se zmírnilo nepohodlí. Při pravidelném používání po dobu dvou týdnů pocítíte výraznou úlevu při každodenních činnostech, jako je chůze, stání nebo spánek.' ),
  array( 'questioon' => 'Jak rychle si všimnu rozdílu na vbočeném palci?', 'answer' => 'V závislosti na závažnosti vbočeného palce si většina zákazníků všimne viditelného zlepšení po 4–8 týdnech. Mírný stav: 4 týdny. Střední stav: 4 týdny. Těžší stav: 8 týdnů.' ),
  array( 'questioon' => 'Dá se nosit v botách? Můžu v něm chodit?', 'answer' => 'Ne, do boty se nevejde. Ano, můžete v něm chodit. Je však určen pro klidový režim — když ležíte na gauči, díváte se na TV, čtete nebo spíte.' ),
  array( 'questioon' => 'Co když mi to bude nepříjemné?', 'answer' => 'To je zcela normální! NORIKS korektor je navržen dostatečně pevně, aby srovnal kloub palce, zastavil zánět a zmírnil nepohodlí. Možná budete potřebovat 1–2 relace, než si zvyknete, poté se budete cítit mnohem lépe!' ),
  array( 'questioon' => 'Jak dlouho ho mám používat?', 'answer' => 'Doporučujeme začít 30 minutami denně a postupně zvyšovat až na relaci 1 až 3 hodiny. Až vám bude pohodlně, můžete ho začít nosit i během spánku. Noste ho při odpočinku — na gauči, u TV, při čtení nebo spánku.' ),
  array( 'questioon' => 'Pomůže mi u mého konkrétního stavu?', 'answer' => 'NORIKS korektor je ideální pro: zmírnění nepohodlí, které ovlivňuje každodenní činnosti, jako je chůze nebo stání; úlevu od nepohodlí způsobeného vbočeným palcem během odpočinku či spánku; řešení vbočeného palce v rané fázi, který může postupovat; vbočený palec, který se vrátil po operaci; pomoc u těžšího stavu připraveného k operaci; a jako účinnou nechirurgickou možnost.' ),
  array( 'questioon' => 'Bude vyhovovat mému chodidlu? Existuje levá a pravá strana?', 'answer' => 'Bez ohledu na velikost chodidla — od nejmenšího dětského po velké chodidlo dospělého — se NORIKS korektor pohodlně přizpůsobí. Nemá strany! Díky přizpůsobitelné konstrukci se stejně snadno přizpůsobí levému i pravému chodidlu.' ),
);

// Ortopedický pás — FAQ o produktu (překlad, NORIKS).
$ortopas_faq = array(
  array( 'questioon' => 'Jak rychle pocítím úlevu od bolesti?', 'answer' => 'Mnoho uživatelů pocítí znatelnou úlevu od ischiasu a bolesti v kříži ihned po nasazení pásu NORIKS. Jeho cílená komprese nabízí okamžitou oporu, stabilizuje páteř a snižuje tlak na nervy. Pro dlouhotrvající účinek doporučujeme pás nosit důsledně podle návodu alespoň dva týdny. Postupem času můžete při správném používání a zdravých návycích pocítit trvalou úlevu a lepší pohyblivost.' ),
  array( 'questioon' => 'Jak pás správně nasadit?', 'answer' => 'Pás NORIKS noste kolem kyčlí, kousek pod linií pasu. Měl by se nacházet nad křížovou oblastí (spodní část zad, těsně nad hýžděmi) a pod hřebenem pánve (horní část bočních kyčlí). Více informací najdete v návodu k použití.' ),
  array( 'questioon' => 'Neoslabí pás moje svaly?', 'answer' => 'Ne, pás NORIKS neoslabuje svaly jako klasický korzet na záda. Pouze pomáhá držet SI klouby pohromadě a obnovuje normální napětí vazů. Můžete ho nosit týdny nebo měsíce bez obav z atrofie svalů.' ),
  array( 'questioon' => 'Můžu pás nosit i během spánku?', 'answer' => 'Ano, pás lze nosit i v noci. Doba nošení není omezena a delší nošení nemá negativní účinky.' ),
  array( 'questioon' => 'Jak pevně ho mám nasadit?', 'answer' => 'Pás by měl těsně přiléhat, ale ne příliš, abyste se vyhnuli nepohodlí. Měli byste se bez problémů pohybovat, aniž by se pás zařezával nebo sklouzával. Napětí se snadno nastavuje elastickými pásky.' ),
  array( 'questioon' => 'Komu ho doporučujete?', 'answer' => 'Všem, kdo se potýkají s bolestmi v kříži, ischiasem, svalovým napětím, výhřezem meziobratlové ploténky, bolestmi kyčlí nebo pánve a potížemi se SI kloubem. Bez ohledu na věk, pohlaví, výšku a váhu.' ),
  array( 'questioon' => 'Existuje záruka vrácení peněz?', 'answer' => 'Nabízíme záruku spokojenosti! Pokud nejste s pásem NORIKS spokojeni, kontaktujte nás na info@noriks.com pro vrácení a proplacení do 30 dnů. Lhůta se počítá od převzetí pásu.' ),
);

// NeckRelax — FAQ o produktu (překlad, NORIKS).
$fisiorest_faq = array(
  array( 'questioon' => 'Jak NORIKS NeckRelax funguje?', 'answer' => 'NeckRelax kombinuje trakci, teplo a vibrační masáž s ergonomickým designem z paměťové pěny. Tato technologie protahuje krk pod přesně správným úhlem a odlehčuje krční páteř. Poté uklidňující teplá masáž podpoří přísun krve bohaté na kyslík a živiny do svalů a pomáhá tak regeneraci tkání.' ),
  array( 'questioon' => 'V čem je NeckRelax lepší než jiné přístroje?', 'answer' => 'NORIKS NeckRelax je výjimečný, protože spojuje <strong>tři terapie v jedné</strong> — teplo, masáž a jemnou trakci — které uvolní svaly a znovu srovnají krk pro dlouhotrvající úlevu. Navíc je <strong>bezdrátový, bezpečný pro spánek a obalený chladivým hedvábím</strong> pro pohodlí, jaké jinde nenajdete.' ),
  array( 'questioon' => 'Jak se NeckRelax používá?', 'answer' => '1. Nabijte ho přiloženým USB-C kabelem a nabíječkou přibližně 4 až 6 hodin. 2. Podržte tlačítko masáže nebo tepla 5 sekund, dokud se nerozsvítí kontrolka. 3. Opětovným stiskem tlačítek měníte rychlost masáže a nastavení tepla. 4. Užijte si uvolňující masáž!' ),
  array( 'questioon' => 'Jak dlouho mám NeckRelax používat?', 'answer' => 'Doporučujeme začít 15 minutami, aby si krk zvykl. Postupem času můžete přejít na plnou relaci. Pro orientaci: cyklus jemného tepla, masáže a trakce trvá 30 minut, což je obvykle ideální doba, aby se krk uvolnil a obnovil své přirozené zakřivení.' ),
  array( 'questioon' => 'Je NeckRelax bezdrátový?', 'answer' => 'Ano! NORIKS NeckRelax je zcela bezdrátový a dobíjecí pro každodenní použití.' ),
  array( 'questioon' => 'Jak se NeckRelax čistí?', 'answer' => 'Látka je odolná vůči olejům a prachu, ale doporučujeme NeckRelax po použití otřít dezinfekčním ubrouskem, protože potah polštáře není pratelný.' ),
  array( 'questioon' => 'Je bezpečný pro každého?', 'answer' => 'NORIKS NeckRelax je navržen tak, aby vyhovoval všem bez ohledu na věk nebo pohlaví. Každá situace je však jiná. Pro podrobné pokyny přizpůsobené vašim potřebám doporučujeme konzultaci s lékařem.' ),
  array( 'questioon' => 'Můžu ho vrátit, pokud nevidím výsledky?', 'answer' => 'Samozřejmě! Nabízíme plnou záruku vrácení peněz do 30 dnů od doručení, pokud nejste s produktem spokojeni. Napište nám na info@noriks.com a odpovíme do 12 hodin od přijetí zprávy!' ),
);

// NORIKS HERS (silikonové kolagenové pásky na vrásky) — FAQ o produktu (překlad, NORIKS HERS).
$norikshers_faq = array(
  array( 'questioon' => 'Čím se liší od běžných náplastí na vrásky nebo krémů na jizvy?', 'answer' => 'Většina náplastí na vrásky je vyrobena z papíru nebo hydrokoloidu a krémy na jizvy často zůstávají jen na povrchu pokožky. NORIKS HERS používá silikon klinické kvality, kterému dermatologové léta důvěřují při viditelném zlepšení textury jizev a pružnosti pokožky — a nyní se používá i k redukci vrásek.' ),
  array( 'questioon' => 'Může jedna páska opravdu působit na vrásky i jizvy zároveň?', 'answer' => 'Ano, protože vrásky i jizvy jsou známkou rozpadu kolagenu nebo slabé regenerace pokožky. Silikon podporuje udržení vlhkosti, obnovu kolagenu a vyhlazení textury pokožky, což prospívá oběma.' ),
  array( 'questioon' => 'Za jak dlouho uvidím výsledky?', 'answer' => 'Většina uživatelek zaznamená viditelné vyhlazení jemných linií už po 1–3 použitích a vzhled jizev se zlepší během 2–3 týdnů pravidelného používání. Hlubší jizvy a vrásky mohou trvat déle, ale výsledky se v čase budují.' ),
  array( 'questioon' => 'Je bezpečný pro citlivou nebo k akné náchylnou pokožku?', 'answer' => 'Rozhodně. NORIKS HERS je hypoalergenní, bez latexu a dostatečně šetrný pro citlivé oblasti, jako je okolí očí nebo úst, i pro hojící se stopy po akné. Pokud máte velmi reaktivní pokožku, vždy nejprve otestujte na malé ploše.' ),
  array( 'questioon' => 'Jak dlouho ho mohu nosit?', 'answer' => 'Pro nejlepší výsledky doporučujeme nosit NORIKS HERS 6–8 hodin přes noc. Můžete ho použít i přes den — jen dbejte na to, aby byla pokožka pod ním čistá a bez olejů či sér.' ),
  array( 'questioon' => 'Jak dlouho vydrží jedno balení?', 'answer' => 'V závislosti na tom, jak často a kde ho používáte, jeden kus vydrží 3–6 týdnů. Protože je opakovaně použitelný, je mnohem úspornější než jednorázové náplasti nebo krémy.' ),
  array( 'questioon' => 'Zůstane na místě, když spím?', 'answer' => 'Ano! NORIKS HERS je vyroben s šetrným, odolným lepidlem, které kopíruje vaše pohyby. Je prodyšný a zůstane na místě, i když spíte na boku.' ),
  array( 'questioon' => 'Na které oblasti ho mohu použít?', 'answer' => 'Kdekoli! Většina zákaznic používá NORIKS HERS na: vrásky na čele, vrásky mezi obočím, vrásky od úsměvu, vrásky na krku, stopy po akné, jizvy po císařském řezu, strie a jizvy po operacích či úrazech.' ),
  array( 'questioon' => 'Čím je NORIKS HERS lepší než levné náplasti z internetu?', 'answer' => 'Mnoho náplastí prodávaných online má nízkou kvalitu, jsou tenké nebo mají špatné lepidlo. NORIKS HERS používá prémiový silikon, testovaný v laboratoři na bezpečnost a odolnost, a zůstává na místě celou noc. Navíc nabízíme vyhrazenou zákaznickou podporu a rychlejší výměnu, pokud budete potřebovat pomoc.' ),
  array( 'questioon' => 'Existuje záruka vrácení peněz?', 'answer' => 'Ano, nabízíme 30denní záruku bez rizika. Pokud nejste spokojeni, jednoduše nás kontaktujte a vyřešíme to.' ),
);

$controlpro_faq = array(
  array( 'questioon' => 'Jak se používá?', 'answer' => 'Sedněte si na židli, přístroj vložte <strong>mezi kolena</strong> a stlačujte proti odporu. Doporučujeme <strong>3 série po 10 opakováních denně</strong>, což trvá asi pět minut.' ),
  array( 'questioon' => 'Musí se něco zavádět?', 'answer' => 'Ne. Žádné sondy, žádné zavádění. Přístroj pracuje <strong>mimo tělo</strong>.' ),
  array( 'questioon' => 'Kdy mohu čekat výsledky?', 'answer' => 'Většina uživatelů hlásí první změny po <strong>3 až 6 týdnech</strong> pravidelného cvičení.' ),
  array( 'questioon' => 'Potřebuje baterie nebo aplikaci?', 'answer' => 'Ne. Přístroj je plně mechanický — bez baterií, kabelů a aplikace. Má jen <strong>počítadlo opakování</strong>.' ),
  array( 'questioon' => 'Čím se liší od EMS přístrojů?', 'answer' => 'EMS přístroje stáhnou sval za vás. ControlPro vyžaduje, abyste <strong>práci udělali sami</strong> proti skutečnému odporu.' ),
  array( 'questioon' => 'Je vhodný po operaci prostaty?', 'answer' => 'Ano, mnozí ho používají právě po operaci prostaty. Pokud jste v rekonvalescenci, poraďte se nejprve s lékařem.' ),
  array( 'questioon' => 'Jak se čistí?', 'answer' => 'Otřete vlhkým hadříkem s jemným čisticím prostředkem. Neponořujte do vody.' ),
  array( 'questioon' => 'Jaké je doručení?', 'answer' => 'Doručení je <strong>diskrétní</strong>, v neutrální krabici bez označení obsahu.' ),
  array( 'questioon' => 'Mohu jej vrátit?', 'answer' => 'Ano, máte <strong>30 dní</strong> na vrácení peněz. Stačí e-mail, bez formulářů.' ),
);

$is_cloath_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloath') );
$cloath_faq = array(
  array(
    'questioon' => 'Co když nebudu s nákupem spokojený?',
    'answer'    => 'Máte 30 dní na to, abyste si hadřík vyzkoušeli bez rizika. Pokud nejste s výsledkem spokojeni, napište naší podpoře a vrátíme vám peníze — bez papírování a bez vysvětlování.',
  ),
  array(
    'questioon' => 'Z čeho je hadřík vyrobený?',
    'answer'    => 'Z husté mikrovláknové tkaniny s oboustranným designem: chlupatá strana sbírá nečistoty a vodu, síťovaná leští do lesku. Okraj je zpevněný měkkým lemem, který nepoškrábe.',
  ),
  array(
    'questioon' => 'Proč je dražší než běžné hadříky?',
    'answer'    => 'Protože je hustší a těžší než standardní mikrovlákno — nasaje mnohonásobně více vody, nepouští vlákna a vydrží stovky praní. Jeden nahradí celou řadu levných, které se po pár praních začnou třepit.',
  ),
  array(
    'questioon' => 'Jak dlouho vydrží ve srovnání s běžnými?',
    'answer'    => 'Při správné péči vydrží stovky použití. Hadříky z obchodu obvykle po asi 20 praních ztratí hustotu a začnou zanechávat šmouhy.',
  ),
  array(
    'questioon' => 'Zanechává šmouhy nebo skvrny?',
    'answer'    => 'Ne. Díky hustotě a oboustrannému designu se voda nasaje místo rozetření, takže sklo a zrcadla zůstanou bez šmouh — a bez vláken.',
  ),
  array(
    'questioon' => 'Jak ho nejlépe prát?',
    'answer'    => 'V pračce na 40 °C, s pracím prostředkem bez aviváže (aviváž ucpe vlákna a sníží savost). Nepoužívejte bělidlo a nesušte v sušičce — sušte na vzduchu.',
  ),
  array(
    'questioon' => 'Proč hadřík na některých záběrech vypadá tmavší?',
    'answer'    => 'Kvůli osvětlení. Hadřík je tmavě šedý s černým lemem; při silném světle působí světleji a v interiéru tmavěji.',
  ),
  array(
    'questioon' => 'Je vhodný jako dárek?',
    'answer'    => 'Ano — balení 4 a 6 hadříků jsou častým dárkem k nastěhování a na svátky. Hadříky přicházejí pěkně složené a připravené k darování.',
  ),
);

$is_cloud_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloud') );
$cloud_faq = array(
  array(
    'questioon' => 'Co když mi polštář nevyhovuje?',
    'answer'    => 'Máte 60 nocí na vyzkoušení. Pokud nebudete spokojeni, napište naší podpoře a vrátíme vám celou částku — bez podmínek a bez papírování.',
  ),
  array(
    'questioon' => 'Jak se polštář správně používá?',
    'answer'    => 'Lehněte si na bok, vložte polštář mezi kolena a pásek utáhněte kolem vrchní nohy. Boky, pánev a páteř mají být v přímce. Pásek můžete sundat a polštář používat pod kotníky nebo pod krk.',
  ),
  array(
    'questioon' => 'Opravdu zůstane na místě, když se otočím?',
    'answer'    => 'Ano. Nastavitelný pásek s patentky jde kolem nohy a drží polštář u kolena, takže nevypadává jako běžný polštář. Pásek má dvě polohy utažení podle obvodu nohy.',
  ),
  array(
    'questioon' => 'Z čeho je polštář vyrobený?',
    'answer'    => 'Jádro je z paměťové pěny lékařské kvality s perforacemi, které zajišťují proudění vzduchu. Potah je z prodyšné tkaniny, dá se sundat a vyprat. Pěna je certifikovaná podle CertiPUR-EU.',
  ),
  array(
    'questioon' => 'Je příliš tvrdý, nebo příliš měkký?',
    'answer'    => 'Má střední tuhost — dost na to, aby držel odstup nohou celou noc, ale pod tlakem se přizpůsobí tvaru kolena. Nesplaskne a po vstání se vrátí do tvaru.',
  ),
  array(
    'questioon' => 'Jak se pere?',
    'answer'    => 'Potah sundejte a perte v pračce na 40 °C, bez aviváže a bez bělidla, sušte na vzduchu. Pěnu neperte v pračce — v případě potřeby ji otřete vlhkým hadříkem a nechte uschnout.',
  ),
  array(
    'questioon' => 'Jak dlouho trvá, než si zvyknu?',
    'answer'    => 'Většina uživatelů cítí rozdíl už první nebo druhou noc. Pokud jste zvyklí spát se spojenými koleny, prvních pár nocí může být odstup nezvyklý — tělo se obvykle přizpůsobí do týdne.',
  ),
  array(
    'questioon' => 'Je vhodný v těhotenství?',
    'answer'    => 'Ano. V těhotenství se doporučuje spánek na levém boku a polštář mezi koleny odlehčuje boky a kříž. Při zdravotních komplikacích se před použitím poraďte s lékařem.',
  ),
);

$is_hyd_faq = ( function_exists('noriks_is_type') && noriks_is_type('hyd') );
$hyd_faq = array(
  array(
    'questioon' => 'Co je vodíková voda?',
    'answer'    => 'Je to běžná pitná voda, ve které je rozpuštěný molekulární vodík (H₂). Vodík je nejmenší molekula a výzkumy ho spojují se selektivním antioxidačním účinkem.',
  ),
  array(
    'questioon' => 'Jak dlouho trvá jeden cyklus?',
    'answer'    => 'Krátký cyklus trvá 3 minuty a dává přibližně 1 600 ppb vodíku, dlouhý 10 minut a až 3 000 ppb. Cyklus si vyberete stisknutím tlačítka.',
  ),
  array(
    'questioon' => 'Přichází voda do styku s plastem?',
    'answer'    => 'Ne. Láhev je z borosilikátového skla se základnou z nerezové oceli, takže ve vodě není chuť plastu ani částice.',
  ),
  array(
    'questioon' => 'Jakou vodu mohu používat?',
    'answer'    => 'Jakoukoli pitnou vodu — z vodovodu, filtrovanou, balenou nebo destilovanou. Díky PEM/SPE membráně zařízení nepotřebuje minerály.',
  ),
  array(
    'questioon' => 'Je třeba měnit filtr?',
    'answer'    => 'Ne. Generátor má trvalý filtr, takže není spotřební materiál ani další náklady.',
  ),
  array(
    'questioon' => 'Jak se nabíjí?',
    'answer'    => 'USB kabelem; plné nabití trvá 30 až 60 minut a vystačí na více cyklů. Láhev nenabíjejte, dokud je v ní voda.',
  ),
  array(
    'questioon' => 'Kdy vodu vypít?',
    'answer'    => 'Nejlépe hned po cyklu, do zhruba 30 minut, protože koncentrace vodíku časem klesá.',
  ),
  array(
    'questioon' => 'Co když nebudu spokojený?',
    'answer'    => 'Máte 30 dní na vrácení peněz. Navíc na zařízení dostáváte 1 rok záruky.',
  ),
);

$is_snug = ( function_exists('noriks_is_type') && noriks_is_type('snug') );
$snug_faq = array(
  array(
    'questioon' => 'Jaké jsou rozměry polštáře?',
    'answer'    => 'Jedna velikost: <strong>105 cm délky a 30 cm šířky</strong>. Podpírá od ramene po kolena, ale nezabere celou postel — proto se snadno drží a snadno se s ním otočíte.',
  ),
  array(
    'questioon' => 'Slehne se časem?',
    'answer'    => 'Ne. Výplň tvoří tisíce jemných pružných vláken, která se vracejí do tvaru. Opora, kterou cítíte první noc, je stejná i po devadesáti nocích.',
  ),
  array(
    'questioon' => 'Čím je vyplněný?',
    'answer'    => 'Vysoce pružnou vláknitou výplní — zvenku měkkou a příjemnou, uvnitř pevnou a podpírající. Bez paměťové pěny, která se zahřívá.',
  ),
  array(
    'questioon' => 'Jak se pere?',
    'answer'    => 'Povlak se dá sundat a vyprat v pračce na 40 °C. Samotný polštář v pračce neperte — v případě potřeby ho vyvětrejte a nechte uschnout na vzduchu.',
  ),
  array(
    'questioon' => 'Je vhodný v těhotenství?',
    'answer'    => 'Ano. Tvar S podpírá břicho zepředu a záda zezadu a doporučovaná poloha v těhotenství je spánek na levém boku. Při zdravotních komplikacích se poraďte s lékařem.',
  ),
  array(
    'questioon' => 'Jak dlouho trvá si zvyknout?',
    'answer'    => 'Většina lidí si najde svou polohu do druhé noci. Tvar S je jiný než rovný polštář, takže první noci se tělo učí, kam si lehnout.',
  ),
  array(
    'questioon' => 'Jaké barvy jsou k dispozici?',
    'answer'    => 'Šest barev: modrá, růžová, šedá, zelená, fialová a tmavě modrá. Barvu vybíráte na této stránce před přidáním do košíku.',
  ),
  array(
    'questioon' => 'Můžu ho vrátit?',
    'answer'    => 'Ano, máte <strong>30 dní</strong> na vrácení peněz nebo výměnu. Stačí e-mail, bez formulářů.',
  ),
);

$is_kompwom = ( function_exists('noriks_is_type') && noriks_is_type('kompwom') );
$kompwom_faq = array(
  array(
    'questioon' => 'Jak si vybrat velikost?',
    'answer'    => 'Podle obvodu hrudníku — ten rozhoduje, jak tričko sedne na prsou a ramenou. Jste-li mezi dvěma velikostmi, vezměte <strong>větší</strong>. K dispozici jsou velikosti od S do 3XL.',
  ),
  array(
    'questioon' => 'Je vidět pod oblečením?',
    'answer'    => 'Ne. Úplet je bezešvý, tenký a matný, takže zmizí pod košilí, sakem nebo přiléhavými šaty. Nemá okraj, který by se rýsoval.',
  ),
  array(
    'questioon' => 'Roluje se během dne?',
    'answer'    => 'Ne. Komprese se rozkládá do šířky místo toho, aby tlačila v jednom bodě, takže tričko zůstane na místě i po celém dni.',
  ),
  array(
    'questioon' => 'Jsou 3D linie potištěné?',
    'answer'    => 'Ne. Vazba je <strong>vetkaná přímo do látky</strong>, takže nic nepraská a nic se časem neodlupuje, bez ohledu na počet praní.',
  ),
  array(
    'questioon' => 'Jak silně stahuje?',
    'answer'    => 'Rozhodně, ale nikdy těsně. Musíte normálně dýchat a jíst, aniž byste na tričko mysleli. Pokud je stopa na kůži vidět dvacet minut po svlečení, velikost je malá.',
  ),
  array(
    'questioon' => 'Jak se pere?',
    'answer'    => 'V pračce na <strong>30 °C</strong>. Bez bělidel, bez žehlení a bez sušičky — nechte uschnout na vzduchu.',
  ),
  array(
    'questioon' => 'Jaké barvy jsou k dispozici?',
    'answer'    => 'Tři barvy: černá, tmavě šedá a růžová. Barvu a velikost vybíráte na této stránce před přidáním do košíku.',
  ),
  array(
    'questioon' => 'Můžu ho vrátit?',
    'answer'    => 'Ano, máte <strong>30 dní</strong> na vrácení peněz nebo výměnu velikosti. Stačí e-mail, bez formulářů.',
  ),
);

$is_slim = ( function_exists('noriks_is_type') && noriks_is_type('slim') );
$slim_faq = array(
  array('questioon' => 'Jak si vybrat velikost?',
    'answer'    => 'Změřte si <strong>obvod pasu</strong> v nejužším místě trupu, kousek nad pupíkem, a porovnejte ho s tabulkou velikostí (XS až 5XL). Pokud jste mezi dvěma velikostmi, vezměte si <strong>větší</strong>.'),
  array('questioon' => 'Rolují se dolů?',
    'answer'    => 'Ne. Široký překřížený pás vede kolem celého pasu — zepředu, z boku i zezadu — takže se tlak rozloží, místo aby stlačoval v jedné linii. Kalhotky zůstávají na místě, i když sedíte.'),
  array('questioon' => 'Jsou vidět pod oblečením?',
    'answer'    => 'Ne. Úplet je tenký a hladký, bez silných švů, takže zmizí pod přiléhavými šaty, džínami i legínami.'),
  array('questioon' => 'Nosí se místo kalhotek, nebo přes ně?',
    'answer'    => 'Jak je vám to pohodlnější. Většina žen je nosí samotné, jako běžné spodní prádlo, ale můžete je nosit i přes tenké kalhotky.'),
  array('questioon' => 'Mohu je nosit po porodu?',
    'answer'    => 'Mnoho maminek je nosí po porodu, protože jsou měkké a prodyšné. Po císařském řezu nebo pokud si nejste jistá, poraďte se před nošením se svým lékařem.'),
  array('questioon' => 'Jak pevně stahují?',
    'answer'    => 'Pevně, ale ne natěsno. Měla byste normálně dýchat i sedět. Pokud vás někde tlačí nebo zanechávají hlubokou stopu, vezměte si větší velikost.'),
  array('questioon' => 'Jak se perou?',
    'answer'    => 'Ručně nebo v pračce na <strong>30 °C</strong> v sáčku na prádlo. Bez bělidla, žehlení a sušičky — sušte na vzduchu.'),
  array('questioon' => 'Jaké barvy jsou k dispozici?',
    'answer'    => 'Šest barev: černá, tělová, tmavě modrá, fialová, fuchsiová a švestková. Barvu a velikost si vyberete na této stránce před přidáním do košíku.'),
  array('questioon' => 'Mohu je vrátit?',
    'answer'    => 'Ano, máte <strong>30 dní</strong> na vrácení peněz nebo výměnu velikosti. Stačí e-mail, bez formulářů.'),
);

$is_p6_tank = ( function_exists('noriks_is_type') && noriks_is_type('tank') );
$p6_tank_faq = array(
  array('questioon' => 'Jaké jsou výhody tílka s vestavěnou podprsenkou?',
    'answer'    => 'Tílko má vestavěnou podprsenku, takže tu s kosticemi už nepotřebujete. Je měkké, prodyšné a vyhlazuje záda bez viditelných linií podprsenky – tak pohodlné, že zapomenete, že ho máte na sobě.'),
  array('questioon' => 'Poskytne mi vestavěná podprsenka opravdovou oporu?',
    'answer'    => 'Ano. Vestavěná podprsenka je navržená pro skutečnou oporu po celý den – není to jen tenký pás. Zůstává na místě, zvedá a drží bez píchání a zařezávání.'),
  array('questioon' => 'Jakou velikost potřebuji?',
    'answer'    => 'Velikost zvolte podle obvodu přes prsa: S 84 – 89 cm, M 89 – 97 cm, L 97 – 104 cm, XL 104 – 112 cm, 2XL 112 – 119 cm, 3XL 119 – 127 cm. Pokud jste mezi dvěma velikostmi, pro volnější střih zvolte větší, pro pevnější oporu menší.'),
  array('questioon' => 'Jsou vycpávky všité, nebo se posouvají?',
    'answer'    => 'Vycpávky jsou všité a neposouvají se – ani během dne, ani po vyprání.'),
  array('questioon' => 'Jak se pere?',
    'answer'    => 'Perte v pračce ve studené vodě na jemný program a sušte naležato nebo zavěšené. Vyhněte se sušičce, aby látka a vestavěná podprsenka vydržely déle.'),
  array('questioon' => 'V jakých barvách je k dostání?',
    'answer'    => 'Béžová, černá a bílá, ve velikostech od S do 3XL.'),
  array('questioon' => 'Co když mi nebude vyhovovat?',
    'answer'    => 'Máte 30 dní na vrácení peněz nebo výměnu velikosti. Doprava je zdarma u objednávek nad 1 700 Kč a platíte na dobírku – až když balíček dorazí.'),
);

$is_p6_utilitypants = ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') );
$p6_utilitypants_faq = array(
  array('questioon' => 'Jakou velikost si mám objednat?',
    'answer'    => 'Střih je <strong>běžný až úzký</strong>. Pokud jste mezi dvěma velikostmi, <strong>doporučujeme objednat větší velikost</strong>. Před nákupem se podívejte do tabulky velikostí: velikosti od S (pas 78–82 cm) do 3XL (pas 102–107 cm).'),
  array('questioon' => 'Jsou kalhoty opravdu voděodolné?',
    'answer'    => 'Ano. Zesílený <strong>softshell</strong> nenasakuje vodu jako tradiční plátěné pracovní kalhoty nebo džíny — voda po látce jednoduše steče, takže zůstanete <strong>celý den v suchu a pohodlí</strong>, v dešti i když klečíte na mokré zemi.'),
  array('questioon' => 'Kolik mají kapes?',
    'answer'    => '<strong>10 funkčních kapes:</strong> 2 hluboké horní přední, 2 bezpečné boční kapsy na stehnech se zipem, 2 kapsy na metr se suchým zipem, 2 zadní kapsy a 2 kapsy na šroubovák nebo nůžky. Navíc mají i <strong>přezku na nářadí</strong> na poutku pásku.'),
  array('questioon' => 'Jsou pohodlné na celý pracovní den?',
    'answer'    => 'Jsou. Látka je <strong>pružná ve 4 směrech</strong> a hýbe se s vámi, prodyšná vrstva odvádějící vlhkost brání hromadění potu — i během 12hodinových směn. Jsou lehké a pohodlné i na kolenou.'),
  array('questioon' => 'Jsou dost odolné na stavbu?',
    'answer'    => 'Ano. Jsou navržené speciálně pro řemeslníky a ty, kdo pracují venku: mají <strong>zesílená namáhaná místa</strong>, <strong>dvojitá kolena</strong> a <strong>rip-stop látku odolnou proti roztržení</strong>. Vnější vrstva Power-shell je pružná a pevná a brání viditelným stopám oděru.'),
  array('questioon' => 'Mohu je nosit po celý rok?',
    'answer'    => 'Můžete. NORIKS UtilityPants jsou vyrobené pro <strong>všechna 4 roční období</strong>: za chladných rán hřejí a přes den se v nich nepřehřejete díky prodyšné vrstvě, která odvádí vlhkost.'),
  array('questioon' => 'V jakých barvách a délkách jsou k dostání?',
    'answer'    => 'K dostání jsou ve <strong>2 barvách: šedé a černé</strong>. Dodávají se v jedné délce; vnitřní délka nohavice roste s velikostí — od 76,2 cm (S) do 80,2 cm (3XL).'),
  array('questioon' => 'Jak dlouho mohu produkt vrátit?',
    'answer'    => 'Máte <strong>právo na vrácení do 30 dnů</strong> od převzetí objednávky, pokud je produkt v originálním balení a v novém stavu. Potřebujete jinou velikost? Ozvěte se nám a s výměnou vám pomůžeme.'),
  array('questioon' => 'Kolik stojí doprava?',
    'answer'    => '<strong>Doprava zdarma u objednávek nad 1 700 Kč.</strong> Platit můžete i na dobírku.'),
);

$is_p6_puretitan = ( function_exists('noriks_is_type') && noriks_is_type('puretitan') );
$p6_puretitan_faq = array(
  array('questioon' => 'Přichytává se jídlo k pánvi?',
    'answer'    => 'Ne, a právě v tom je rozdíl čistého titanu. Na rozdíl od běžné nerezové pánve nepotřebujete zvláštní triky ani dlouhé předehřívání – vaříte normálně. Kovaný povrch z čistého titanu k jídlu přirozeně málo přilne, bez jakéhokoli chemického povlaku.'),
  array('questioon' => 'Proč titan, a ne klasická pánev s povlakem?',
    'answer'    => 'Povlak klasické pánve se časem opotřebuje a loupe, takže pánev musíte každých pár let měnit. Pánev z čistého titanu žádný povlak nemá – ani PFAS, PTFE či PFOA – takže se nemá co opotřebovat ani oloupat.'),
  array('questioon' => 'Hodí se na mou varnou desku?',
    'answer'    => 'Ano – na všechny: indukci, plyn, elektrickou plotnu i sklokeramiku. Dno je z feritické nerezové oceli, takže funguje i na indukci, a pánev můžete dát také do trouby až do 260 °C.'),
  array('questioon' => 'Mohu používat kovové náčiní?',
    'answer'    => 'Ano. Kovové obracečky, metličky i kleště používat můžete – pánev nemá povlak, který by se poškrábal nebo oloupal.'),
  array('questioon' => 'Jak se čistí?',
    'answer'    => 'Stačí teplá voda, trocha saponátu a jeden tah houbičkou. Protože se nic nepřichytí ani nepřipálí, čištění trvá pár sekund. Pánev je vhodná i do myčky nádobí.'),
  array('questioon' => 'Jakou velikost zvolit?',
    'answer'    => '26 cm – pro 1–2 osoby (3 vejce), na vejce, zeleninu a ryby. 28 cm – nejuniverzálnější volba pro 2–3 osoby (5 vajec). 30 cm – pro rodinu a větší porce (8 vajec), na steaky a celá jídla.'),
  array('questioon' => 'Zahřívá se rukojeť?',
    'answer'    => 'Ne. Rukojeť je vyrobená tak, aby se nepřehřívala ani při delším vaření. Dá se také sundat – pánve pak do sebe dokonale zapadnou.'),
  array('questioon' => 'Mohu ji vrátit?',
    'answer'    => 'Ano. Máte 30 dní na vrácení peněz. Doprava je zdarma u objednávek nad 1 700 Kč a platíte na dobírku, až balíček dorazí.'),
);

$is_p6_gordura = ( function_exists('noriks_is_type') && noriks_is_type('gordura') );
$p6_gordura_faq = array(
  array('questioon' => 'Co je NORIKS ShapeBody?',
    'answer'    => 'NORIKS ShapeBody je tvarující body v jednom kuse, od ramínek po krátké nohavičky. Nosí se jako první vrstva přímo na těle, pod šaty, sukni nebo kalhoty.'),
  array('questioon' => 'Mohu k body nosit vlastní podprsenku?',
    'answer'    => 'Ano. Horní část body je otevřená a končí těsně pod prsy, takže k němu nosíte podprsenku, kterou už máte — klasickou, bez ramínek nebo sportovní. Podprsenku si můžete obléknout před body i po něm.'),
  array('questioon' => 'Jak se body obléká a zapíná?',
    'answer'    => 'Vpředu má pás s řadou háčků od linie pod prsy až po podbřišek. Rozepněte háčky, vstupte do nohaviček, vytáhněte body přes boky, přehoďte ramínka přes ramena a zapněte háčky zdola nahoru. Body si tak obléknete i svléknete sama, bez cizí pomoci.'),
  array('questioon' => 'Jaká jsou ramínka a nohavičky?',
    'answer'    => 'Ramínka jsou široká a ze stejné látky jako body, takže se do ramen nezařezávají jako tenké šňůrky. Krátké nohavičky sahají do poloviny stehen a jsou zakončené krajkovým lemem v barvě body.'),
  array('questioon' => 'Je body pod oblečením vidět?',
    'answer'    => 'Body má hladký střih, horní okraj je rovný a vede pod prsy a nohavičky končí krajkou místo silného lemu. Pod světlé oblečení volte béžovou barvu, pod tmavé černou.'),
  array('questioon' => 'V jakých barvách je k dostání?',
    'answer'    => 'NORIKS ShapeBody je k dostání ve dvou barvách: <strong>béžové</strong> a <strong>černé</strong>. Obě mají stejný střih, stejné háčky vpředu a stejný krajkový lem na nohavičkách.'),
  array('questioon' => 'Jaké velikosti jsou k dispozici?',
    'answer'    => 'K dostání je v šesti velikostech: <strong>S, M, L, XL, 2XL a 3XL</strong>. Body je střižené tak, aby přiléhalo k tělu, a háčky vpředu musíte zapnout bez námahy. Pokud jste mezi dvěma velikostmi, ozvěte se nám před objednáním.'),
  array('questioon' => 'Co když mi velikost nebude vyhovovat?',
    'answer'    => 'Máte <strong>30 dní na vrácení</strong>. Doprava je zdarma nad 1 700 Kč a platíte na dobírku — až když vám balíček dorazí.'),
);

$is_p6_grandpa = ( function_exists('noriks_is_type') && noriks_is_type('grandpa') );
$p6_grandpa_faq = array(
  array('questioon' => 'Vejde se kukla pod helmu a brýle?',
    'answer'    => 'Ano. Látka je tenká a pružná ve 4 směrech, takže leží naplocho pod každou lyžařskou helmou i za každými brýlemi a nikde se nekrabatí.'),
  array('questioon' => 'Je opravdu teplá, nebo je to jen vtip?',
    'answer'    => 'Je velmi teplá. Má fleecovou podšívku, nepropouští vítr a zakrývá hlavu, obličej i krk. V první řadě je to poctivá lyžařská kukla, a teprve potom vtip.'),
  array('questioon' => 'Budou se mi mlžit brýle?',
    'answer'    => 'Nebudou. Látka je prodyšná a odvádí vlhkost, takže dech odchází ven, místo aby stoupal do brýlí.'),
  array('questioon' => 'Mohu ji prát?',
    'answer'    => 'Ano. Obličej je do látky vtištěn sublimací, není jen natištěný na povrchu, takže nepraská a neloupe se. Perte ji v pračce na studený program.'),
  array('questioon' => 'Jakou velikost potřebuji?',
    'answer'    => 'Kukla má jednu velikost a je pružná ve 4 směrech – sedí na hlavy dospělých od S do XL a zakrývá i krk.'),
  array('questioon' => 'Jaké obličeje jsou na výběr?',
    'answer'    => 'Tři hyperrealistické obličeje: Děda Gordon, Kníratý Manny a Bezzubý Gary. Obličej si vyberete v nabídce nad tlačítkem pro objednání.'),
  array('questioon' => 'Co když mi nebude vyhovovat?',
    'answer'    => 'Máte 30 dní na vrácení peněz. Doprava je zdarma u objednávek nad 1 700 Kč a platíte na dobírku – až když balík dorazí.'),
);

$is_p6_straw = ( function_exists('noriks_is_type') && noriks_is_type('straw') );
$p6_straw_faq = array(
  array('questioon' => 'Mohu ho používat každý den, nebo jen v nouzi?',
    'answer'    => 'Obojí. Je vyrobené tak, aby roky leželo v šuplíku a fungovalo v den, kdy ho budete potřebovat, ale můžete ho používat i při kempování, na túrách nebo jako zálohu. Odstraňuje bakterie, prvoky a mikroplasty, takže v běžné dny nenahrazuje upravenou vodu z kohoutku.'),
  array('questioon' => 'Odstraňuje viry, chemikálie nebo těžké kovy?',
    'answer'    => 'Ne. Žádné brčko s dutými vlákny je neodstraní. Proti virům ho zkombinujte s tabletami na úpravu vody nebo s UV, proti chemikáliím s filtrem s aktivním uhlím nebo s reverzní osmózou.'),
  array('questioon' => 'Kolik vody dokáže přefiltrovat?',
    'answer'    => 'Jedno brčko přefiltruje až 6 800 litrů – to je asi 3,8 litru denně po dobu pěti let.'),
  array('questioon' => 'Co je v balení?',
    'answer'    => 'Filtrační brčko a filtrační sada: vak na vodu, hadička a proplachovací stříkačka.'),
  array('questioon' => 'Jak se sada používá?',
    'answer'    => 'Naplňte vak vodou, našroubujte brčko a vak pověste. Hadičku nasaďte na náustek a nasměrujte ji do hrnce nebo lahve – čistá voda teče sama. Když průtok zpomalí, propláchněte filtr přes náustek stříkačkou s čistou vodou.'),
  array('questioon' => 'Má datum expirace?',
    'answer'    => 'Nemá, pokud je uložené v suchu a chráněné před mrazem. Funguje bez baterií a chemikálií, čistě mechanicky.'),
  array('questioon' => 'Dá se nasadit na lahev?',
    'answer'    => 'Ano, závit pasuje na většinu běžných plastových lahví.'),
  array('questioon' => 'Co když mi nebude vyhovovat?',
    'answer'    => 'Máte 30 dní na vrácení peněz. Doprava je zdarma nad 1 700 Kč a platíte na dobírku.'),
);

$is_p6_leash = ( function_exists('noriks_is_type') && noriks_is_type('leash') );
$p6_leash_faq = array(
  array('questioon' => 'Může zloděj lanko jednoduše přestřihnout?',
    'answer'    => 'Lanko má ocelové jádro, není z látky ani plastu. Rychlé trhnutí nebo střih nic nepřinese – zloději to obvykle vzdají, jakmile ucítí odpor.'),
  array('questioon' => 'Mohu mobil dál nabíjet?',
    'answer'    => 'Bezdrátové i MagSafe nabíjení funguje s vloženou destičkou. Při nabíjení kabelem destičku za pár sekund vyndáte – bez lepidla a beze stop.'),
  array('questioon' => 'Hodí se k mému mobilu a krytu?',
    'answer'    => 'Ano. Tenká destička se vejde mezi jakýkoli mobil a kryt, iPhone i Android, i u silných ochranných krytů. Pokud váš kryt na mobilu drží, šňůrka funguje.'),
  array('questioon' => 'Může se karabina náhodou otevřít?',
    'answer'    => 'Ne. Karabina se zavírá na závit, takže se nemůže otevřít v davu, na sjezdovce ani na koncertě. Otevře se, jen když ji odšroubujete.'),
  array('questioon' => 'Jak dlouhé je lanko?',
    'answer'    => 'Ocelové lanko se vytáhne až na 60 cm, zhruba na plnou délku paže, a samo se navine zpět.'),
  array('questioon' => 'Mohu mobil odepnout, kdy chci?',
    'answer'    => 'Ano. Jedním pohybem odepnete háček z destičky, a než vyrazíte ven, znovu ho připnete.'),
  array('questioon' => 'Jak dlouho trvá doručení?',
    'answer'    => 'Objednávky odesíláme rychle a doprava je zdarma u objednávek nad 1 700 Kč. Platíte na dobírku, až balíček dorazí.'),
  array('questioon' => 'Co když mi nebude vyhovovat?',
    'answer'    => 'Máte 30 dní na vrácení peněz – bez komplikací a bez otázek.'),
);

$is_p6_kneesleeve = ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') );
$p6_kneesleeve_faq = array(
  array('questioon' => 'K čemu kompresní návleky slouží?',
    'answer'    => 'Návleky jsou navržené, abyste se pohybovali s větší jistotou. Poskytují kloubu dodatečnou oporu při sportu nebo po intenzivní námaze, sledují vaše pohyby a dávají pocit větší stability a pohodlí.'),
  array('questioon' => 'Jak je používat?',
    'answer'    => 'Noste je jako doplněk při sportu – pro dodatečnou oporu na tréninku nebo při delší námaze. Nemusíte je nosit stále: navlékněte si je, když chcete víc opory a pohodlí.'),
  array('questioon' => 'Míry mi vycházejí mezi dvě velikosti. Kterou zvolit?',
    'answer'    => 'Doporučujeme menší velikost – návleky tak budou sedět nejlépe. Velikost zvolte podle obvodu stehna v nejširším místě (S 35–45 cm, M 46–50 cm, L 51–57 cm, XL 58–63 cm, 2XL 64–69 cm, 3XL 70–75 cm).'),
  array('questioon' => 'Mohu je nosit pod kalhotami nebo džíny?',
    'answer'    => 'Ano, pod volnějšími, pohodlnými kalhotami nebo džíny. Každý návlek je silný jen 2 mm.'),
  array('questioon' => 'Co v balení dostanu?',
    'answer'    => 'Jeden pár návleků – na levou i pravou nohu. Pro rovnoměrnou oporu doporučujeme nosit je v páru.'),
  array('questioon' => 'Jak o ně pečovat?',
    'answer'    => 'Doporučujeme ruční praní ve studené vodě, můžete je prát i v pračce. Sušte je naležato na vzduchu, aby si zachovaly pružnost. Nežehlit, nebělit, chemicky nečistit.'),
  array('questioon' => 'V jakých barvách jsou k dostání?',
    'answer'    => 'Černá ve velikostech od S do 3XL a bílá od S do XL.'),
  array('questioon' => 'Mohu je vrátit?',
    'answer'    => 'Ano. Máte 30 dní na vrácení peněz. Doprava je zdarma u objednávek nad 1 700 Kč a platíte na dobírku, až balíček dorazí.'),
);

$is_shapeshorts = ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') );
$shapeshorts_faq = array(
  array('questioon' => 'Čím se liší od běžného stahovacího prádla?',
    'answer'    => 'Jsou střižené na mužskou postavu: komprese je zaměřená na pas a břicho, střih zvedá zadek a dává oporu stehnům a vysoký pas s výztuhami se neohýbá a neroluje.'),
  array('questioon' => 'Jsou pohodlné celý den?',
    'answer'    => 'Ano. Látka je prodyšná, takže vám není horko ani v teplých dnech, a komprese je pevná, ale jemná – můžete je nosit celý den bez odírání.'),
  array('questioon' => 'Jsou vidět pod oblečením?',
    'answer'    => 'Ne. Šortky jsou bezešvé a zůstávají na místě – noste je pod džínami, kancelářskými kalhotami nebo oblekem.'),
  array('questioon' => 'Jak vybrat velikost?',
    'answer'    => 'Změřte si obvod pasu a vyberte velikost podle tabulky: S 64–76 cm, M 77–83 cm, L 84–90 cm, XL 91–101 cm, 2XL 102–112 cm, 3XL 113–127 cm, 4XL 128–140 cm. Pokud jste mezi dvěma velikostmi, zvolte větší.'),
  array('questioon' => 'Mají otvor vpředu?',
    'answer'    => 'Ano, šortky mají otvor vpředu, takže je na WC nemusíte svlékat.'),
  array('questioon' => 'Jak o ně pečovat?',
    'answer'    => 'Perte v pračce ve studené vodě a sušte na vzduchu. Nepoužívejte bělidlo ani aviváž, aby si šortky zachovaly pružnost a kompresi.'),
  array('questioon' => 'Jaké barvy jsou k dispozici?',
    'answer'    => 'Šortky jsou dostupné v černé barvě.'),
  array('questioon' => 'Mohu je vrátit, když mi nesedí?',
    'answer'    => 'Ano. Máte 30 dní na vrácení peněz. Doprava je u objednávek nad 1 700 Kč zdarma a platíte na dobírku, když balík dorazí.'),
);

$is_shiftclog = ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') );
$shiftclog_faq = array(
  array('questioon' => 'Pro koho jsou pantofle NORIKS ShiftClog?',
    'answer'    => 'Pro všechny, kdo jsou celý den na nohou – zdravotní sestry, pečovatele, kuchaře, číšníky, prodavače – ale také na nošení doma, na zahradě a na procházky. Pantofle jsou unisex.'),
  array('questioon' => 'Jakou velikost zvolit?',
    'answer'    => 'Podle své velikosti bot (EU): čísla 36 až 46. Jste mezi dvěma velikostmi? Vezměte si větší.'),
  array('questioon' => 'Jsou pohodlné i na dlouhé směny?',
    'answer'    => 'Ano. Silná, měkká podrážka a polstrování paty tlumí každý krok, a protože jsou lehké, necítíte je ani po celém dni na nohou.'),
  array('questioon' => 'Mají prsty dost místa?',
    'answer'    => 'Ano. Přední část je široká, takže se prsty mohou přirozeně roztáhnout – pantofle nesvírají a netlačí na chodidlo.'),
  array('questioon' => 'Kloužou?',
    'answer'    => 'Ne. Podrážka má protiskluzový vzorek – na dlaždice v nemocnici i v kuchyni, ale také na mokré chodníky venku.'),
  array('questioon' => 'Jak se čistí?',
    'answer'    => 'Jednoduše je otřete vlhkým hadříkem nebo opláchněte vodou. Rychle schnou a snadno se udržují v čistotě.'),
  array('questioon' => 'Jaké barvy jsou k dispozici?',
    'answer'    => 'Černá a béžová. Můžete si objednat i více párů v různých barvách.'),
  array('questioon' => 'Mohu je vrátit nebo vyměnit?',
    'answer'    => 'Ano. Máte 30 dní na vrácení peněz. Doprava je zdarma pro objednávky nad 1 700 Kč a platíte na dobírku, když balík dorazí.'),
);

$is_tradesman = ( function_exists('noriks_is_type') && noriks_is_type('tradesman') );
$tradesman_faq = array(
  array('questioon' => 'Z čeho jsou vyrobené?',
    'answer'    => '56 % bambusového lyocelu, 38 % nylonu a 6 % elastanu. Bez bavlny – nylon je zesílený na patě a prstech, kde se ponožky nejvíc prodírají. Jsou přirozeně odolné vůči nepříjemnému zápachu, odvádějí vlhkost a jsou velmi měkké na kůži.'),
  array('questioon' => 'Jakou velikost vybrat?',
    'answer'    => 'Podle velikosti obuvi (EU): 39–42, 43–45, 46–49. Jste mezi dvěma velikostmi? Vezměte větší.'),
  array('questioon' => 'Zůstanou mi chodidla suchá?',
    'answer'    => 'Bambus celou směnu odvádí vlhkost z pokožky a síťované větrání pouští pot ven. Pocení nezabrání, ale drží ho pod kontrolou – i v těžkých pracovních botách.'),
  array('questioon' => 'Nesjíždějí v botách?',
    'answer'    => 'Ne. Dvojitá manžeta s poutkem na natažení a pásek pod klenbou drží ponožku na místě – bez shrnování a klouzání celou směnu.'),
  array('questioon' => 'Vydrží dlouhé směny?',
    'answer'    => 'Ano. Měkký polštář a zesílená pata tlumí každý krok – pro ty, kdo jsou 8–12 hodin na nohou na betonu, štěrku nebo nerovném terénu.'),
  array('questioon' => 'Jak jsou vysoké?',
    'answer'    => 'Klasická výška – asi 18 cm od paty k okraji manžety.'),
  array('questioon' => 'Jak je prát?',
    'answer'    => 'Perte na studeno a sušte na vzduchu. Bambusová látka si i po mnoha vypráních zachová měkkost a tvar.'),
  array('questioon' => 'Můžu je vrátit?',
    'answer'    => 'Ano. Máte 30 dní na vrácení peněz. Doprava je zdarma při objednávce nad 1700 Kč a platíte na dobírku, až přijde balík.'),
);

$is_slabproof = ( function_exists('noriks_is_type') && noriks_is_type('slabproof') );
$slabproof_faq = array(
  array('questioon' => 'Jakou velikost si mám objednat? Mám velkou nohu.',
    'answer'    => 'Tři velikosti podle velikosti obuvi (EU): <strong>39–42</strong>, <strong>43–45</strong> a <strong>46–49</strong>. Objednejte si svou obvyklou velikost bot.'),
  array('questioon' => 'Jsou z vlny? Nesnáším, když kouše.',
    'answer'    => 'Žádná vlna, ani jedno vlákno. Nic nekouše, nevzniká vyrážka a noha se nevaří, když je horko. Úplet odvádí pot z kůže, místo aby ho držel.'),
  array('questioon' => 'Nebudou se mi nohy koupat v potu?',
    'answer'    => 'Právě proto jsou takhle udělané. Vzdušná síťka přes nárt a úplet, který odvádí vlhkost, stahují pot z kůže.'),
  array('questioon' => 'Jak je prát? Musím na něco dávat pozor?',
    'answer'    => 'V pračce na studeno, v sušičce na nízkou teplotu, spolu s pracovním oblečením. Bez ručního praní, sušení na šňůře a speciálního prášku.'),
  array('questioon' => 'Opravdu vydrží, nebo se prodřou jako všechny ostatní?',
    'answer'    => 'Pata a prsty jsou zesílené dvojitě pleteným nylonem, přesně tam, kde ponožky povolí jako první. Pokud vám přesto nebudou vyhovovat, máte <strong>30 dní na vrácení peněz</strong>.'),
  array('questioon' => 'Kdy poznám rozdíl?',
    'answer'    => 'Polštářování hned, jak se v nich poprvé postavíte. Že nesjíždějí a zůstávají suché, poznáte během směny. Většina to pozná už cestou domů první den a skutečné znamení je, když po nich další ráno znovu sáhnete.'),
  array('questioon' => 'Kolik stojí doprava a jak se platí?',
    'answer'    => 'Doprava je <strong>zdarma u objednávek nad 1700 Kč</strong> a platíte na dobírku při převzetí balíku.'),
  array('questioon' => 'Co když mi prostě nebudou sedět?',
    'answer'    => 'Máte <strong>30 dní na vrácení peněz</strong>. Pokud nejste spokojeni, ozvěte se nám a peníze vám vrátíme.'),
);

$is_bowl = ( function_exists('noriks_is_type') && noriks_is_type('bowl') );
$bowl_faq = array(
  array('questioon' => 'Pro které psy je miska vhodná?',
    'answer'    => 'Pro <strong>malá plemena</strong> — jezevčík, francouzský buldoček, knírač, mops, maltézský psík a podobná. Miska má průměr 15 cm a objem přibližně 430 ml.'),
  array('questioon' => 'K čemu slouží sklon 15°?',
    'answer'    => 'Miska je nakloněná směrem ke psovi, takže krmivo se sesouvá k němu a hlava s krkem jsou v přirozenější poloze. Pes nemusí tlačit čenich do rohu misky ani ohýbat krk až k podlaze.'),
  array('questioon' => 'Proč je zvýšená?',
    'answer'    => 'Podstavec o výšce 11 cm zvedne misku blíž k výšce psa, takže jí vestoje, s menším ohýbáním krku a zad. To je obzvlášť příjemné pro starší psy.'),
  array('questioon' => 'Mohu ji použít na vodu?',
    'answer'    => 'Ano. Miska je z nerezové oceli a je stejně vhodná na krmivo i na vodu. Mnozí majitelé berou dvě — jednu na krmivo, druhou na vodu.'),
  array('questioon' => 'Jak se čistí?',
    'answer'    => 'Misku opláchněte teplou vodou s prostředkem na nádobí. Hladká ocel nenasává pachy a nedrží zbytky krmiva jako plast.'),
  array('questioon' => 'Klouže po podlaze?',
    'answer'    => 'Podstavec je stabilní a nepřevrhne se, když pes jí. Na velmi hladkých podlahách doporučujeme podložku pod podstavec.'),
  array('questioon' => 'Mohu ji vrátit?',
    'answer'    => 'Ano, máte <strong>30 dní</strong> na vrácení peněz. Stačí e-mail, bez formulářů.'),
);

$is_pal = ( function_exists('noriks_is_type') && noriks_is_type('pal') );
$pal_faq = array(
  array(
    'questioon' => 'K čemu slouží druhá rukojeť?',
    'answer'    => 'Ke <strong>vstávání</strong>. Spodní rukojeť chytíte, když vstáváte z křesla, z postele nebo z nízké židle — tlak jde svisle dolů, takže se nemusíte předklánět ani někoho prosit o pomoc.',
  ),
  array(
    'questioon' => 'Opravdu stojí sama?',
    'answer'    => 'Ano. Základna má <strong>čtyři gumové nožky</strong>, které drží hůl vzpřímeně, když ji pustíte. Nespadne na zem, takže se pro ni nemusíte shýbat.',
  ),
  array(
    'questioon' => 'Klouže na hladké podlaze?',
    'answer'    => 'Ne. Nožky jsou z protiskluzové gumy a drží na dlažbě, parketách i laminátu. Základna se přizpůsobí i nerovnému terénu venku.',
  ),
  array(
    'questioon' => 'Jak funguje světlo?',
    'answer'    => 'Světlo je zabudované v rukojeti a zapíná se tlačítkem. Osvětlí cestu před vámi — na noční cestu do koupelny nebo na procházku za soumraku.',
  ),
  array(
    'questioon' => 'Co dělá alarm?',
    'answer'    => 'Stisknutím tlačítka se spustí <strong>hlasitý zvukový signál</strong>, který upozorní domácí, pokud upadnete nebo potřebujete pomoc.',
  ),
  array(
    'questioon' => 'Dá se nastavit výška?',
    'answer'    => 'Ano. Výška se nastaví během pár sekund, bez nářadí, takže hůl sedne každé postavě.',
  ),
  array(
    'questioon' => 'Dá se složit?',
    'answer'    => 'Ano. Složí se na několik částí a vejde se do tašky nebo do přihrádky v autě — praktické na cestování a návštěvy lékaře.',
  ),
  array(
    'questioon' => 'Můžu ji vrátit?',
    'answer'    => 'Ano, máte <strong>30 dní</strong> na vrácení peněz nebo výměnu. Stačí e-mail, bez formulářů.',
  ),
);

$is_red = ( function_exists('noriks_is_type') && noriks_is_type('red') );
$red_faq = array(
  array(
    'questioon' => 'Jak terapie červeným světlem pomáhá při syndromu karpálního tunelu?',
    'answer'    => 'Červené a infračervené světlo proniká do tkáně a stimuluje <strong>tvorbu buněčné energie (ATP)</strong>, což pomáhá utlumit zánět kolem středového nervu, zlepšit prokrvení a podpořit přirozené hojení.',
  ),
  array(
    'questioon' => 'Jak dlouho do prvních výsledků?',
    'answer'    => 'Většina uživatelů cítí méně nočního brnění do <strong>1 – 2 týdnů</strong>. Znatelnější změna v síle úchopu obvykle přichází kolem čtvrtého týdne. Doporučujeme pravidelné denní používání alespoň osm týdnů.',
  ),
  array(
    'questioon' => 'Je bezpečné to používat každý den?',
    'answer'    => 'Ano. Přístroj je určen pro <strong>denní 15minutová ošetření</strong>. Světlo při těchto dávkách tkáň nezahřívá. Přístroj se na konci ošetření sám vypne.',
  ),
  array(
    'questioon' => 'Funguje na obě ruce?',
    'answer'    => 'Ano, pás se dá nasadit <strong>na levou i na pravou ruku</strong>. Pokud máte potíže na obou rukou, udělejte dvě ošetření po 15 minutách za sebou nebo zvolte balení se dvěma přístroji.',
  ),
  array(
    'questioon' => 'Na jaké velikosti ruky se hodí?',
    'answer'    => 'Pružný pás s nastavitelným popruhem sedne na <strong>většinu velikostí dospělé ruky</strong>, i na ty větší. Otvor na palec drží přístroj na místě po celou dobu ošetření.',
  ),
  array(
    'questioon' => 'Co je v balení?',
    'answer'    => '1× pás NORIKS RED, <strong>1× nabíjecí kabel USB-C</strong> a návod s doporučeným protokolem terapie.',
  ),
  array(
    'questioon' => 'Jak dlouho vydrží baterie?',
    'answer'    => 'Jedno nabití stačí na <strong>až 4 ošetření</strong>. Přístroj se nabíjí přes kabel USB-C, takže ho nabijete z nabíječky na telefon nebo z notebooku.',
  ),
  array(
    'questioon' => 'Nahrazuje to lékaře?',
    'answer'    => 'Ne. NORIKS RED je přístroj pro domácí použití a <strong>nenahrazuje lékařské vyšetření</strong> ani předepsanou léčbu. Při přetrvávajících nebo silných potížích vyhledejte lékaře.',
  ),
  array(
    'questioon' => 'Můžu ho vrátit?',
    'answer'    => 'Ano, máte <strong>30 dní</strong> na vrácení peněz nebo výměnu. Stačí e-mail, bez formulářů.',
  ),
);

$is_kneeheat = ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') );
$kneeheat_faq = array(
  array(
    'questioon' => 'Jak přístroj vlastně funguje?',
    'answer'    => 'Teplo do <strong>42 °C</strong> rozšiřuje cévy a usnadňuje přísun krve do hlubší tkáně. Rytmická vzduchová komprese vytlačuje nahromaděnou tekutinu a přivádí čerstvou krev a vibrace <strong>60 Hz</strong> uvolňují ztuhlost kolem kloubu. Všechny tři terapie fungují současně.',
  ),
  array(
    'questioon' => 'Na jaké potíže je určený?',
    'answer'    => 'Na chronické, postupně vzniklé potíže — ztuhlé, bolestivé nebo oteklé koleno, které se objevuje s věkem a zátěží. Při čerstvém zranění, nedávné operaci nebo poruchách krevního oběhu se nejprve poraďte s lékařem.',
  ),
  array(
    'questioon' => 'Jak dlouho trvá jedno sezení?',
    'answer'    => '<strong>12 minut.</strong> Přístroj se spouští jedním tlačítkem a na konci sezení se sám zastaví.',
  ),
  array(
    'questioon' => 'Kdy pocítím rozdíl?',
    'answer'    => 'Mnozí cítí, že je koleno uvolněnější už po prvním sezení. Znatelnější změna obvykle přichází po <strong>7 až 14 dnech</strong> každodenního používání.',
  ),
  array(
    'questioon' => 'Mohu ho používat na obě kolena?',
    'answer'    => 'Ano. Bandáž sedí na levou i pravou nohu — pokud vás trápí obě, spusťte sezení na každé.',
  ),
  array(
    'questioon' => 'Čím se liší od přístroje TENS nebo termoforu?',
    'answer'    => 'TENS překrývá signál bolesti a termofor ohřívá jen povrch a za pár minut vychladne. KneeHeat spojuje dlouhotrvající teplo, kompresi a vibrace, aby působil na hlubší tkáň.',
  ),
  array(
    'questioon' => 'Je potřeba ho nabíjet?',
    'answer'    => 'Ano, přístroj je bezdrátový a nabíjí se přiloženým USB-C kabelem. Jedno nabití vydrží na více sezení.',
  ),
  array(
    'questioon' => 'Sedí na každou velikost nohy?',
    'answer'    => 'Pásky jsou nastavitelné a v balení je i prodlužovací pásek pro větší obvody nohy.',
  ),
);

$is_winecooler = ( function_exists('noriks_is_type') && noriks_is_type('winecooler') );
$winecooler_faq = array(
  array('questioon' => 'Jak funguje nabídka na více kusů?',
    'answer'    => 'Jednoduše vyberte nabídku <strong>1x ks</strong>, <strong>2x ks</strong> nebo <strong>3x ks</strong> — do košíku se přidá zvolený počet chladičů vína a sleva se započítá automaticky.'),
  array('questioon' => 'Jaké způsoby platby mohu použít?',
    'answer'    => 'U nás můžete platit přes Apple Pay, Google Pay, Mastercard a Visa.'),
  array('questioon' => 'Jak to funguje?',
    'answer'    => 'Dejte chladicí tyčinku do mrazáku alespoň na 1 hodinu. Vychlazenou tyčinku zasuňte do láhve vína. Upijte doušek, abyste udělali trochu místa, a vychutnejte si dokonale vychlazené víno při každém nalití.'),
  array('questioon' => 'Informace o doručení',
    'answer'    => 'Doprava zdarma u objednávek nad 1700 Kč. Doba doručení je 5–12 pracovních dnů od odeslání.'),
  array('questioon' => 'Pravidla vrácení',
    'answer'    => 'Právo na vrácení do 30 dnů. Pokud nejste s nákupem zcela spokojeni, ozvěte se nám do 30 dnů od převzetí objednávky a rádi vám pomůžeme s vrácením zboží nebo peněz.'),
);

// NORIKS MamaBelt: pogosta vprasanja (kot HR auto_reviews/FAQ_HR_mamabelt.php).
$is_mamabelt = ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') );
$mamabelt_faq = array(
  array('questioon' => 'Jak se adaptér montuje?',
    'answer'    => 'Ve čtyřech krocích: popruh adaptéru protáhněte mezi sedákem a opěradlem, veďte ho pod sedákem (aby nebyl překroucený), konec provlékněte horním a dolním otvorem přezky a zatáhněte směrem dolů, aby adaptér pevně držel.'),
  array('questioon' => 'Jak se potom zapíná pás?',
    'answer'    => 'Stejně jako obvykle – jen spodní část bezpečnostního pásu před zapnutím provlékněte háčkem adaptéru. Spodní část pásu tak zůstává nízko, přes stehna.'),
  array('questioon' => 'Neuvolní se na sedadle?',
    'answer'    => 'Popruh adaptéru má nastavitelnou délku a po utažení pevně drží. Vnitřní vrstva adaptéru je z oceli, vnější z termoplastické gumy.'),
  array('questioon' => 'Hodí se do mého auta?',
    'answer'    => 'Adaptér se nasazuje na sedadlo a délku popruhu lze nastavit, proto se hodí na většinu standardních autosedadel.'),
  array('questioon' => 'Mohu ho používat i po těhotenství?',
    'answer'    => 'Ano. Ačkoli je navržen pro těhotenství, vyhovuje každému, komu spodní část pásu přes břicho vadí.'),
  array('questioon' => 'Jaké barvy jsou k dispozici?',
    'answer'    => 'Černá a růžová.'),
  array('questioon' => 'Je sleva při koupi více kusů?',
    'answer'    => 'Ano – při koupi 2 nebo 3 kusů je cena za kus nižší. Nabídky najdete nad tlačítkem objednávky.'),
  array('questioon' => 'Co když mi nebude vyhovovat?',
    'answer'    => 'Máte 30 dní na vrácení peněz. Doprava je zdarma při objednávce nad 1700 Kč a platíte na dobírku, až přijde balík.'),
);

$faq_pick = function( $title, $list ) use ( $is_p6_tank, $p6_tank_faq, $is_p6_utilitypants, $p6_utilitypants_faq, $is_p6_puretitan, $p6_puretitan_faq, $is_p6_gordura, $p6_gordura_faq, $is_p6_leash, $p6_leash_faq, $is_p6_grandpa, $p6_grandpa_faq, $is_p6_straw, $p6_straw_faq, $is_p6_kneesleeve, $p6_kneesleeve_faq, $is_shapeshorts, $shapeshorts_faq, $is_shiftclog, $shiftclog_faq, $is_mamabelt, $mamabelt_faq, $is_winecooler, $winecooler_faq, $is_slim, $slim_faq, $is_tradesman, $tradesman_faq, $is_slabproof, $slabproof_faq, $is_bowl, $bowl_faq, $is_snug, $snug_faq, $is_kompwom, $kompwom_faq, $is_pal, $pal_faq, $is_red, $red_faq, $is_kneeheat, $kneeheat_faq, $is_hyd_faq, $hyd_faq, $is_cloud_faq, $cloud_faq, $is_cloath_faq, $cloath_faq, $is_controlpro_faq, $controlpro_faq, $is_ortopas_faq, $ortopas_faq, $is_bunion_faq, $bunion_faq, $is_fisiorest_faq, $fisiorest_faq, $is_norikshers_faq, $norikshers_faq, $is_leakboxers_faq, $leakboxers_faq, $is_kompmajice_faq, $kompmajice_faq, $is_kidsnest_faq, $kidsnest_faq, $is_jastuk_faq, $jastuk_faq, $is_kneefix_faq, $kneefix_faq ) {
  $is_info = ( stripos( (string) $title, 'produktu' ) !== false );
  if ( $is_snug && $is_info ) { return $snug_faq; }
  if ( $is_kompwom && $is_info ) { return $kompwom_faq; }
  if ( $is_p6_tank && $is_info ) { return $p6_tank_faq; }
  if ( $is_p6_utilitypants && $is_info ) { return $p6_utilitypants_faq; }
  if ( $is_p6_puretitan && $is_info ) { return $p6_puretitan_faq; }
  if ( $is_p6_gordura && $is_info ) { return $p6_gordura_faq; }
  if ( $is_p6_leash && $is_info ) { return $p6_leash_faq; }
  if ( $is_p6_grandpa && $is_info ) { return $p6_grandpa_faq; }
  if ( $is_p6_straw && $is_info ) { return $p6_straw_faq; }
  if ( $is_p6_kneesleeve && $is_info ) { return $p6_kneesleeve_faq; }
  if ( $is_shapeshorts && $is_info ) { return $shapeshorts_faq; }
  if ( $is_shiftclog && $is_info ) { return $shiftclog_faq; }
  if ( $is_tradesman && $is_info ) { return $tradesman_faq; }
  if ( $is_slim && $is_info ) { return $slim_faq; }
  if ( $is_slabproof && $is_info ) { return $slabproof_faq; }
  if ( $is_bowl && $is_info ) { return $bowl_faq; }
  if ( $is_mamabelt && $is_info ) { return $mamabelt_faq; }
  if ( $is_winecooler && $is_info ) { return $winecooler_faq; }
  if ( $is_pal && $is_info ) { return $pal_faq; }
  if ( $is_red && $is_info ) { return $red_faq; }
  if ( $is_kneeheat && $is_info ) { return $kneeheat_faq; }
  if ( $is_hyd_faq && $is_info ) { return $hyd_faq; }
  if ( $is_cloud_faq && $is_info ) { return $cloud_faq; }
  if ( $is_cloath_faq && $is_info ) { return $cloath_faq; }
  if ( $is_kneefix_faq && $is_info )    { return $kneefix_faq; }
  if ( $is_controlpro_faq && $is_info ) { return $controlpro_faq; }
  if ( $is_kidsnest_faq && $is_info )  { return $kidsnest_faq; }
  if ( $is_jastuk_faq && $is_info )    { return $jastuk_faq; }
  if ( $is_leakboxers_faq && $is_info ) { return $leakboxers_faq; }
  if ( $is_kompmajice_faq && $is_info ) { return $kompmajice_faq; }
  if ( $is_norikshers_faq && $is_info ) { return $norikshers_faq; }
  if ( $is_fisiorest_faq && $is_info ) { return $fisiorest_faq; }
  if ( $is_bunion_faq && $is_info )    { return $bunion_faq; }
  if ( $is_ortopas_faq && $is_info )   { return $ortopas_faq; }
  return $list;
};
?>





<section class="faq-section">
  <h2>Často kladené otázky</h2>
  

   <!-- first faq container --> 
      <div class="faq-container">
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #222223;
            margin-bottom: 10px; "><?php echo get_field('faq_title_1', 'option'); ?></h4>
            <?php
              $faq_list = $faq_pick( get_field('faq_title_1', 'option'), $faq_list );
              if( $faq_list && is_array($faq_list) ):
                      foreach( $faq_list as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
    <!-- first faq container --> 
  
     <!-- 2 faq container --> 
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_2', 'option'); ?></h4>
            <?php
              $faq_list2 = $faq_pick( get_field('faq_title_2', 'option'), $faq_list2 );
              if( $faq_list2 && is_array($faq_list2) ):
                      foreach( $faq_list2 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
        <!-- 2 faq container --> 
  
     <!-- 3 faq container --> 
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_3', 'option'); ?></h4>
            <?php
              $faq_list3 = $faq_pick( get_field('faq_title_3', 'option'), $faq_list3 );
              if( $faq_list3 && is_array($faq_list3) ):
                      foreach( $faq_list3 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
  <!-- 3 faq container --> 
  
</section>

<script>
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      const faqAnswer = button.nextElementSibling;
      const arrow = button.querySelector('.arrow');

      if (faqAnswer.style.maxHeight) {
        faqAnswer.style.maxHeight = null;
        arrow.style.transform = 'rotate(0deg)';
      } else {
        document.querySelectorAll('.faq-answer').forEach(item => {
          item.style.maxHeight = null;
        });
        document.querySelectorAll('.arrow').forEach(item => {
          item.style.transform = 'rotate(0deg)';
        });
        faqAnswer.style.maxHeight = faqAnswer.scrollHeight + 'px';
        arrow.style.transform = 'rotate(180deg)';
      }
    });
  });
</script>
		


