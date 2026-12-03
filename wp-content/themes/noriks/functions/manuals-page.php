<?php
/**
 * Podstranica s PDF uputama za NORIKS proizvode.
 *
 * Stranica se kreira jednom iz teme (slug: navody) i koristi predlozak page-upute.php.
 * PDF-ovi stoje lokalno u temi, u mapi /manuals/.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function noriks_manuals_list() {
    return array(
        array(
            'file'  => 'noriks-majice.pdf',
            'sku'   => 'NORIKS-ALL-BLACK-6-PACK',
            'title' => 'Trička NORIKS',
            'sub'   => 'Bavlněná trička — výběr velikosti, nošení a péče.',
        ),
        array(
            'file'  => 'noriks-bokserice.pdf',
            'sku'   => 'NORIKS-BOX-BLACK-5-PACK',
            'title' => 'Boxerky NORIKS',
            'sub'   => 'Modalové boxerky — rozměry, nošení a péče.',
        ),
        array(
            'file'  => 'noriks-kompresijske-carape.pdf',
            'sku'   => array( 'NORIKS-KOMZIPS', 'NORIKS-BOXERS-ORTO-4' ),
            'title' => 'Kompresní punčochy NORIKS se zipem',
            'sub'   => 'Odstupňovaná komprese 15–20 mmHg s bočním zipem.',
        ),
        array(
            'file'  => 'noriks-kneefix.pdf',
            'sku'   => 'NORIKS-KNEEFIX',
            'title' => 'NORIKS KneeFix — ortopedická kolenní ortéza',
            'sub'   => 'Nastavitelná komprese, boční stabilizátory a gelová vložka na čéšku.',
        ),
        array(
            'file'  => 'noriks-bunion-fix.pdf',
            'sku'   => 'NORIKS-BUNION',
            'title' => 'NORIKS Bunion Fix — korektor vbočeného palce',
            'sub'   => 'Postupné narovnávání palce při 30 minutách až 3 hodinách denně.',
        ),
        array(
            'file'  => 'noriks-ortopas.pdf',
            'sku'   => 'NORIKS-ORTOPAS',
            'title' => 'NORIKS ortopedický pás na záda',
            'sub'   => 'Cílená komprese pro bederní oblast a stabilizace při každodenních pohybech.',
        ),
        array(
            'file'  => 'noriks-fisiorest.pdf',
            'sku'   => 'NORIKS-FISIOREST',
            'title' => 'NORIKS NeckRelax — přístroj na krk',
            'sub'   => 'Trakce, teplo a vibrační masáž v sezení od 15 do 30 minut.',
        ),
        array(
            'file'  => 'noriks-fit-kompresijska-majica.pdf',
            'sku'   => 'NORIKS-KOMPSFIT',
            'title' => 'NORIKS FIT — kompresní tričko',
            'sub'   => 'Přiléhavá komprese, která vyhlazuje siluetu a podporuje vzpřímené držení těla.',
        ),
        array(
            'file'  => 'noriks-leakbox.pdf',
            'sku'   => 'NORIKS-LEAKBOX',
            'title' => 'NORIKS PureDry — pratelné boxerky při inkontinenci',
            'sub'   => 'Až 300 ml savosti, sedmivrstvé jádro a voděodolná membrána.',
        ),
        array(
            'file'  => 'noriks-ergosit.pdf',
            'sku'   => 'NORIKS-ERGOSIT',
            'title' => 'NORIKS ErgoSit — ortopedický sedací polštář',
            'sub'   => 'Výřez pro kostrč a paměťová pěna o vysoké hustotě pro dlouhé sezení.',
        ),
        array(
            'file'  => 'noriks-kidsnest.pdf',
            'sku'   => 'NORIKS-KIDSNEST',
            'title' => 'NORIKS KidsNest — dětský ortopedický polštář',
            'sub'   => 'Tři velikosti, které rostou s dítětem a podporují správnou polohu hlavy.',
        ),
        array(
            'file'  => 'noriks-slim.pdf',
            'sku'   => 'NORIKS-SLIM',
            'title' => 'NORIKS Slim — tvarující kalhotky s vysokým pasem',
            'sub'   => 'Překřížený pás 360°, vysoký pas a bezešvý úplet pro každodenní nošení.',
        ),
        array(
            'file'  => 'noriks-redrelief.pdf',
            'sku'   => 'NORIKS-RED',
            'title' => 'NORIKS RedRelief — terapie červeným světlem pro zápěstí',
            'sub'   => 'Dvojitá vlnová délka 660 nm a 850 nm, 48 dvojitých LED diod, sezení 15 minut.',
        ),
        array(
            'file'  => 'noriks-pal.pdf',
            'sku'   => 'NORIKS-PAL',
            'title' => 'NORIKS Pal — vycházková hůl s druhou rukojetí',
            'sub'   => 'Druhá rukojeť pro vstávání, čtyři nožky, svítilna a alarm. Skládací a výškově nastavitelná.',
        ),
        array(
            'file'  => 'noriks-duodry.pdf',
            'sku'   => 'NORIKS-CLOATH',
            'title' => 'NORIKS DuoDry — oboustranný hadřík z mikrovlákna',
            'sub'   => 'Formát 60 × 40 cm do koupelny a kuchyně. Jedna strana sbírá vodu a nečistoty, druhá leští.',
        ),
        array(
            'file'  => 'noriks-slabproof.pdf',
            'sku'   => 'NORIKS-SLABPROOF',
            'title' => 'NORIKS SlabProof — pracovní ponožky s polstrováním',
            'sub'   => 'Nízký střih pod kotník, zónové polstrování pod patou a přední částí chodidla.',
        ),
        array(
            'file'  => 'noriks-controlpro.pdf',
            'sku'   => 'NORIKS-CONTROLPRO',
            'title' => 'NORIKS ControlPro — posilovač svalů pánevního dna',
            'sub'   => 'Cvičení s odporem mezi koleny: tři série po deseti stisknutích denně, bez zavádění a bez aplikace.',
        ),
        array(
            'file'  => 'noriks-tradesman.pdf',
            'sku'   => 'NORIKS-SLABPROOF-2',
            'title' => 'NORIKS Tradesman — pracovní ponožky s polstrováním a oporou klenby',
            'sub'   => 'Bambus, zónové polstrování, pásek pod klenbou a dvojitý lem pro dlouhé směny v pracovních botách.',
        ),
        array(
            'file'  => 'noriks-bowl.pdf',
            'sku'   => 'NORIKS-BOWL',
            'title' => 'NORIKS Bowl — ortopedická miska pro psy se sklonem 15°',
            'sub'   => 'Zvýšená na 11 cm a nakloněná o 15° — pes jí v přirozenější poloze, bez ohýbání krku až k podlaze.',
        ),
        array(
            'file'  => 'noriks-cloud.pdf',
            'sku'   => 'NORIKS-CLOUD',
            'title' => 'NORIKS Cloud — ortopedický polštář mezi kolena',
            'sub'   => 'Pro spaní na boku: drží kolena a boky v linii, s nastavitelným páskem, který jej udrží na místě celou noc.',
        ),
        array(
            'file'  => 'noriks-kneeheat.pdf',
            'sku'   => 'NORIKS-KNEEHEAT',
            'title' => 'NORIKS KneeHeat — ohřev, komprese a masáž kolena',
            'sub'   => 'Tři terapie v jednom sezení: teplo do 42 °C, vzduchová komprese a vibrace 60 Hz. Sezení trvá 12 minut.',
        ),
        array(
            'file'  => 'noriks-mamafit.pdf',
            'sku'   => 'NORIKS-SLIM-2',
            'title' => 'NORIKS MamaFit — poporodní kompresní kalhotky 360°',
            'sub'   => 'Vysoký pas a překřížená komprese 360° — opora břicha vpředu, po stranách i vzadu.',
        ),
        array(
            'file'  => 'noriks-snug.pdf',
            'sku'   => 'NORIKS-SNUG',
            'title' => 'NORIKS Snug — polštář pro celé tělo ve tvaru písmene S',
            'sub'   => 'Podpírá ramena, boky i kolena najednou. Rozměry 105 × 30 cm, chladivý potah.',
        ),
        array(
            'file'  => 'noriks-hyd.pdf',
            'sku'   => 'NORIKS-HYD',
            'title' => 'NORIKS HYD — láhev na vodíkovou vodu s PEM elektrolýzou',
            'sub'   => 'Mění obyčejnou vodu na vodíkovou. Cyklus 3 nebo 10 minut, trvalý filtr, sklo a nerezová ocel.',
        ),
        array(
            'file'  => 'noriks-winecooler.pdf',
            'sku'   => 'NORIKS-WINECOOLER',
            'title' => 'NORIKS WineCooler — chladič vína s nálevkou',
            'sub'   => 'Tyčinka z nerezové oceli, která chladí láhev zevnitř a nalévá bez kapání.',
        ),
        array(
            'file'  => 'noriks-shiftclog.pdf',
            'sku'   => 'NORIKS-CLOGS',
            'title' => 'NORIKS ShiftClog — pracovní pantofle s měkkou podrážkou',
            'sub'   => 'Silná měkká podrážka, odpružení paty a protiskluzový vzorek na celý den.',
        ),
        array(
            'file'  => 'noriks-shapeshorts.pdf',
            'sku'   => array( 'NORIKS-SHAPE', 'NORIKS-SHORTS-2' ),
            'title' => 'NORIKS ShapeShorts — pánské kompresní šortky s vysokým pasem',
            'sub'   => 'Cílená komprese v pase a na břiše, vysoký pas se zpevněním, bezešvá látka.',
        ),
    );
}

/** Slika i poveznica proizvoda po SKU-u — uvijek aktualne, bez rucnog upisa URL-a. */
function noriks_manual_product( $sku ) {
    $out = array( 'img' => '', 'url' => '' );
    if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) { return $out; }

    $pid = 0;
    foreach ( (array) $sku as $candidate ) {
        $pid = wc_get_product_id_by_sku( $candidate );
        if ( $pid ) { break; }
    }
    if ( ! $pid ) { return $out; }

    $out['url'] = get_permalink( $pid );
    $out['img'] = get_the_post_thumbnail_url( $pid, 'woocommerce_thumbnail' );

    if ( ! $out['img'] && function_exists( 'wc_get_product' ) ) {
        $product = wc_get_product( $pid );
        if ( $product ) {
            $gallery = $product->get_gallery_image_ids();
            if ( ! empty( $gallery[0] ) ) {
                $out['img'] = wp_get_attachment_image_url( $gallery[0], 'woocommerce_thumbnail' );
            }
        }
    }
    return $out;
}

/** Jednokratno kreira pravu WP stranicu i dodijeli joj predlozak page-upute.php. */
function noriks_manuals_ensure_page() {
    $opt = 'noriks_manuals_page_id';
    $id  = (int) get_option( $opt );
    if ( $id && get_post_status( $id ) ) { return; }

    $existing = get_page_by_path( 'navody' );
    if ( $existing ) {
        update_post_meta( $existing->ID, '_wp_page_template', 'page-upute.php' );
        update_option( $opt, $existing->ID );
        return;
    }

    $id = wp_insert_post( array(
        'post_title'   => 'Návod k použití',
        'post_name'    => 'navody',
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_content' => '',
        'meta_input'   => array( '_wp_page_template' => 'page-upute.php' ),
    ) );
    if ( $id && ! is_wp_error( $id ) ) { update_option( $opt, $id ); }
}
add_action( 'init', 'noriks_manuals_ensure_page' );
