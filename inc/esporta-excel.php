<?php
/**
 * Colonne del file Excel ESA, modello vuoto ed esportazione dei contenuti.
 * Il file esportato si può modificare e ricaricare da inc/importa-excel.php
 */

const DCI_EXCEL_ID = 'ID';
const DCI_EXCEL_MODIFICATO = 'Modificato il';
const DCI_EXCEL_SVUOTA = '[svuota]';
// una cella Excel contiene al massimo 32767 caratteri
const DCI_EXCEL_MAX_CELLA = 32000;
const DCI_EXCEL_TROPPO_LUNGO = '[testo troppo lungo per Excel: si modifica dal sito]';

/**
 * Schede del file, nell'ordine in cui compaiono.
 * Ogni colonna ha: tipo di valore, chiave del campo (senza prefisso) e opzioni.
 * Le relazioni nei due sensi compaiono da un lato solo, l'altro si aggiorna da sé
 */
function dci_excel_schede() {
    $stato = array( 'stato' );
    $argomenti = array( 'tassonomia', 'argomenti', 'multipla' => true );
    $contatti = fn( $campo ) => array( 'relazione', $campo, 'post_type' => 'punto_contatto', 'multipla' => true, 'obbligatoria' => true );

    return array(
        'Punti di contatto' => array(
            'post_type' => 'punto_contatto',
            'titolo'    => array( 'Titolo' ),
            'colonne'   => array(
                'Titolo'   => array( 'titolo' ),
                'Stato'    => $stato,
                'Contatti' => array( 'contatti', 'voci', 'obbligatoria' => true ),
            ),
        ),
        'Luoghi' => array(
            'post_type' => 'luogo',
            'titolo'    => array( 'Titolo' ),
            'colonne'   => array(
                'Titolo'                           => array( 'titolo' ),
                'Stato'                            => $stato,
                'Nome alternativo'                 => array( 'testo', 'nome_alternativo' ),
                'Tipo di luogo'                    => array( 'tassonomia', 'tipi_luogo', 'obbligatoria' => true ),
                'Argomenti'                        => $argomenti,
                'Descrizione breve'                => array( 'area', 'descrizione_breve', 'obbligatoria' => true ),
                'Descrizione estesa'               => array( 'html', 'descrizione_estesa' ),
                'Fa parte di'                      => array( 'relazione', 'childof', 'post_type' => 'luogo' ),
                'Indirizzo'                        => array( 'area', 'indirizzo', 'obbligatoria' => true ),
                'CAP'                              => array( 'cap', 'cap', 'obbligatoria' => true ),
                'Quartiere'                        => array( 'testo', 'quartiere' ),
                'Posizione GPS'                    => array( 'gps', 'posizione_gps', 'obbligatoria' => true ),
                'Modalità di accesso'              => array( 'html', 'modalita_accesso', 'obbligatoria' => true ),
                'Orario per il pubblico'           => array( 'html', 'orario_pubblico' ),
                'Punti di contatto'                => $contatti( 'punti_contatto' ),
                'Unità organizzative responsabili' => array( 'relazione', 'struttura_responsabile', 'post_type' => 'unita_organizzativa', 'multipla' => true ),
                'Servizi privati nel luogo'        => array( 'html', 'servizi' ),
                'Ulteriori informazioni'           => array( 'html', 'ulteriori_informazioni' ),
                'Ordine di importanza'             => array( 'testo', 'priority_order' ),
            ),
        ),
        'Unità organizzative' => array(
            'post_type' => 'unita_organizzativa',
            'titolo'    => array( 'Titolo' ),
            'colonne'   => array(
                'Titolo'                         => array( 'titolo' ),
                'Stato'                          => $stato,
                'Tipo di organizzazione'         => array( 'tassonomia', 'tipi_unita_organizzativa', 'obbligatoria' => true ),
                'Argomenti'                      => $argomenti,
                'Descrizione breve'              => array( 'area', 'descrizione_breve', 'obbligatoria' => true ),
                'Competenze'                     => array( 'html', 'competenze', 'obbligatoria' => true ),
                'Unità organizzative superiori'  => array( 'relazione', 'unita_organizzativa_genitore', 'post_type' => 'unita_organizzativa', 'multipla' => true ),
                'Sede principale'                => array( 'relazione', 'sede_principale', 'post_type' => 'luogo', 'inversa' => '_dci_luogo_sede_di' ),
                'Altre sedi'                     => array( 'relazione', 'altre_sedi_luoghi', 'post_type' => 'luogo', 'multipla' => true ),
                'Punti di contatto'              => $contatti( 'contatti' ),
                'Orari e modalità di ricevimento' => array( 'html', 'orario_ricevimento' ),
                'Ulteriori informazioni'         => array( 'html', 'ulteriori_informazioni' ),
            ),
        ),
        'Persone' => array(
            'post_type' => 'persona_pubblica',
            'titolo'    => array( 'Nome', 'Cognome' ),
            'colonne'   => array(
                'Nome'                               => array( 'testo', 'nome', 'obbligatoria' => true ),
                'Cognome'                            => array( 'testo', 'cognome', 'obbligatoria' => true ),
                'Stato'                              => $stato,
                'Descrizione breve'                  => array( 'area', 'descrizione_breve' ),
                'Unità organizzative senza incarico' => array( 'relazione', 'organizzazioni', 'post_type' => 'unita_organizzativa', 'multipla' => true, 'inversa' => '_dci_unita_organizzativa_persone_struttura' ),
                'Competenze'                         => array( 'html', 'competenze' ),
                'Biografia'                          => array( 'html', 'biografia' ),
                'Orari di ricevimento'               => array( 'html', 'orari_ricevimento' ),
                'Punti di contatto'                  => $contatti( 'punti_contatto' ),
                'Ulteriori informazioni'             => array( 'html', 'ulteriori_informazioni' ),
            ),
        ),
        'Incarichi' => array(
            'post_type' => 'incarico',
            'titolo'    => array( 'Titolo' ),
            // più persone possono avere un incarico con lo stesso titolo
            'distingui' => 'Persona',
            'colonne'   => array(
                'Titolo'                      => array( 'titolo' ),
                'Persona'                     => array( 'relazione', 'persona', 'post_type' => 'persona_pubblica', 'inversa' => '_dci_persona_pubblica_incarichi', 'obbligatoria' => true ),
                'Stato'                       => $stato,
                'Tipo di incarico'            => array( 'tassonomia', 'tipi_incarico', 'obbligatoria' => true ),
                'Incarico di responsabilità'  => array( 'scelta', 'di_responsabilita', 'scelte' => array( 'true' => 'Sì', '' => 'No' ) ),
                'Unità organizzative'         => array( 'relazione', 'incarico_unita_organizzative', 'post_type' => 'unita_organizzativa', 'multipla' => true, 'inversa' => '_dci_unita_organizzativa_incarichi' ),
                'Servizi'                     => array( 'relazione', 'servizi_incarico', 'post_type' => 'servizio', 'multipla' => true, 'inversa' => '_dci_servizio_incarico_servizi' ),
                'Luoghi'                      => array( 'relazione', 'luoghi_incarico', 'post_type' => 'luogo', 'multipla' => true, 'inversa' => '_dci_luogo_incarichi' ),
                'Punti di contatto'           => array( 'obbligatoria' => false ) + $contatti( 'contatti' ),
                'Link trasparenza'            => array( 'url', 'url_trasparenza' ),
                'Data inizio'                 => array( 'data', 'data_inizio_incarico' ),
                'Data conclusione'            => array( 'data', 'data_conclusione_incarico' ),
                'Data insediamento'           => array( 'data', 'data_insediamento' ),
                'Compensi'                    => array( 'html', 'compensi' ),
                'Importi di viaggio/servizio' => array( 'html', 'importi_viaggi_servizi' ),
                'Ulteriori informazioni'      => array( 'html', 'ulteriori_informazioni' ),
            ),
        ),
        'Servizi' => array(
            'post_type' => 'servizio',
            'titolo'    => array( 'Titolo' ),
            'colonne'   => array(
                'Titolo'                           => array( 'titolo' ),
                'Stato'                            => $stato,
                'Sottotitolo'                      => array( 'testo', 'sottotitolo' ),
                'Stato del servizio'               => array( 'scelta', 'stato', 'scelte' => array( 'true' => 'Attivo', 'false' => 'Disattivo' ), 'predefinito' => 'true' ),
                'Motivo dello stato'               => array( 'area', 'motivo_stato' ),
                'Categorie'                        => array( 'tassonomia', 'categorie_servizio', 'multipla' => true, 'obbligatoria' => true ),
                'Argomenti'                        => $argomenti,
                'Descrizione breve'                => array( 'area', 'descrizione_breve', 'obbligatoria' => true ),
                'Descrizione estesa'               => array( 'html', 'descrizione_estesa' ),
                'Copertura geografica'             => array( 'html', 'copertura_geografica' ),
                'A chi è rivolto'                  => array( 'html', 'a_chi_e_rivolto' ),
                'Come fare'                        => array( 'html', 'come_fare', 'obbligatoria' => true ),
                'Cosa serve (introduzione)'        => array( 'html', 'cosa_serve_introduzione', 'obbligatoria' => true ),
                'Cosa serve (elenco)'              => array( 'righe', 'cosa_serve_list' ),
                'Cosa si ottiene'                  => array( 'html', 'output' ),
                'Procedure collegate all\'esito'   => array( 'html', 'procedure_collegate' ),
                'Tempi e scadenze (testo)'         => array( 'html', 'tempi_text' ),
                'Costi'                            => array( 'html', 'costi' ),
                'Servizi inclusi'                  => array( 'relazione', 'servizi_inclusi', 'post_type' => 'servizio', 'multipla' => true, 'inversa' => '_dci_servizio_servizi_richiesti' ),
                'Tipo di accesso'                  => array( 'scelta', 'tipo_canale', 'scelte' => array( 'digitale' => 'Canale digitale', 'fisico' => 'Canale fisico' ) ),
                'Canale digitale (introduzione)'   => array( 'testo', 'canale_digitale_text' ),
                'Canale digitale (testo pulsante)' => array( 'testo', 'canale_digitale_label' ),
                'Canale digitale (link)'           => array( 'url', 'canale_digitale_link' ),
                'Canale fisico (introduzione)'     => array( 'testo', 'canale_fisico_text' ),
                'Canale fisico (luoghi)'           => array( 'relazione', 'canale_fisico_luoghi', 'post_type' => 'luogo', 'multipla' => true, 'inversa' => '_dci_luogo_servizi_erogati' ),
                'Casi particolari'                 => array( 'html', 'casi_particolari' ),
                'Vincoli'                          => array( 'html', 'vincoli' ),
                'Unità organizzativa responsabile' => array( 'relazione', 'unita_responsabile', 'post_type' => 'unita_organizzativa', 'inversa' => '_dci_unita_organizzativa_elenco_servizi_offerti' ),
                'Punti di contatto'                => array( 'obbligatoria' => false ) + $contatti( 'punti_contatto' ),
                'Ulteriori informazioni'           => array( 'html', 'ulteriori_informazioni' ),
                'Codice ente erogatore'            => array( 'testo', 'codice_ente_erogatore' ),
                'Icona'                            => array( 'testo', 'classi_icona' ),
                'Ordine di importanza'             => array( 'testo', 'priority_order' ),
            ),
        ),
    );
}

function dci_excel_stati() {
    return array( 'publish' => 'Pubblicato', 'draft' => 'Bozza', 'pending' => 'In attesa di revisione', 'private' => 'Privato' );
}

/**
 * Testo confrontabile tra sito e file: a capo uniformi, niente caratteri non ammessi in XML
 */
function dci_excel_normalizza( $testo ) {
    $testo = str_replace( array( "\r\n", "\r" ), "\n", mb_scrub( (string) $testo, 'UTF-8' ) );
    return trim( preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F]|\x{FFFE}|\x{FFFF}/u', '', $testo ) );
}

function dci_excel_nome( $nome ) {
    return dci_excel_normalizza( html_entity_decode( $nome, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

/**
 * Titoli non nel cestino di una tipologia, per ID
 */
function dci_excel_titoli( $post_type ) {
    static $titoli = array();
    if ( ! isset( $titoli[ $post_type ] ) ) {
        global $wpdb;
        $righe = $wpdb->get_results( $wpdb->prepare(
            "SELECT ID, post_title FROM $wpdb->posts WHERE post_type = %s AND post_status NOT IN ('trash', 'auto-draft', 'inherit') ORDER BY ID",
            $post_type
        ) );
        $titoli[ $post_type ] = array_map( 'dci_excel_nome', array_column( $righe, 'post_title', 'ID' ) );
    }
    return $titoli[ $post_type ];
}

/**
 * Nomi delle voci di una tassonomia, per ID. Quelli ripetuti hanno in coda l'ID
 */
function dci_excel_voci( $tassonomia ) {
    static $voci = array();
    if ( ! isset( $voci[ $tassonomia ] ) ) {
        $termini = get_terms( array( 'taxonomy' => $tassonomia, 'hide_empty' => false, 'fields' => 'id=>name' ) );
        $nomi = array_map( fn( $nome ) => str_replace( ';', ',', dci_excel_nome( $nome ) ), is_wp_error( $termini ) ? array() : $termini );
        $quanti = array_count_values( $nomi );
        foreach ( $nomi as $id => $nome ) {
            $voci[ $tassonomia ][ $id ] = $quanti[ $nome ] > 1 ? "$nome [#$id]" : $nome;
        }
        $voci[ $tassonomia ] = $voci[ $tassonomia ] ?? array();
    }
    return $voci[ $tassonomia ];
}

/**
 * Valore salvato nel sito per una colonna
 */
function dci_excel_valore( $colonna, $post ) {
    switch ( $colonna[0] ) {
        case 'titolo':
            return dci_excel_nome( $post->post_title );
        case 'stato':
            return $post->post_status;
        case 'tassonomia':
            $termini = get_the_terms( $post, $colonna[1] );
            return is_array( $termini ) ? wp_list_pluck( $termini, 'term_id' ) : array();
        case 'relazione':
            $ids = array_filter( array_map( 'intval', (array) get_post_meta( $post->ID, "_dci_{$post->post_type}_{$colonna[1]}", true ) ) );
            // i contenuti nel cestino o eliminati non si esportano
            return array_values( array_filter( $ids, fn( $id ) => isset( dci_excel_titoli( $colonna['post_type'] )[ $id ] ) ) );
    }
    return get_post_meta( $post->ID, "_dci_{$post->post_type}_{$colonna[1]}", true );
}

/**
 * Testo della cella per un valore
 */
function dci_excel_testo( $colonna, $valore ) {
    switch ( $colonna[0] ) {
        case 'stato':
            return dci_excel_stati()[ $valore ] ?? '';
        case 'scelta':
            return is_scalar( $valore ) ? $colonna['scelte'][ (string) $valore ] ?? '' : '';
        case 'data':
            return $valore ? gmdate( 'd/m/Y', (int) $valore ) : '';
        case 'gps':
            return dci_gps_valido( $valore ) ? $valore['lat'] . ', ' . $valore['lng'] : '';
        case 'righe':
            return implode( "\n", array_map( fn( $riga ) => preg_replace( '/\s*\n\s*/', ' ', dci_excel_normalizza( $riga ) ), array_filter( (array) $valore, 'is_string' ) ) );
        case 'tassonomia':
            return implode( '; ', array_filter( array_map( fn( $id ) => dci_excel_voci( $colonna[1] )[ $id ] ?? '', $valore ) ) );
        case 'relazione':
            $titoli = dci_excel_titoli( $colonna['post_type'] );
            return implode( "; ", array_map( fn( $id ) => preg_replace( '/[;\n]/', ',', $titoli[ $id ] ) . " [#$id]", $valore ) );
        case 'contatti':
            $tipi = array_column( get_terms( array( 'taxonomy' => 'tipi_punto_contatto', 'hide_empty' => false ) ), 'name', 'slug' );
            $righe = array();
            foreach ( is_array( $valore ) ? $valore : array() as $voce ) {
                $tipo = $voce['_dci_punto_contatto_tipo_punto_contatto'] ?? '';
                $dettagli = $voce['_dci_punto_contatto_dettagli'] ?? '';
                $righe[] = dci_excel_nome( $tipi[ $tipo ] ?? $tipo ) . ': ' . ( $voce['_dci_punto_contatto_valore'] ?? '' ) . ( $dettagli !== '' ? " | $dettagli" : '' );
            }
            return dci_excel_normalizza( implode( "\n", $righe ) );
    }
    return is_scalar( $valore ) ? dci_excel_normalizza( $valore ) : '';
}

/**
 * Aiuto mostrato da Excel quando si seleziona una cella (al massimo 255 caratteri)
 */
function dci_excel_aiuto( $colonna ) {
    $multipla = ! empty( $colonna['multipla'] );
    $aiuti = array(
        'titolo'     => 'Obbligatorio.',
        'html'       => 'Testo libero, può contenere codice HTML.',
        'cap'        => 'Cinque cifre.',
        'gps'        => 'Latitudine e longitudine separate da virgola, ad esempio: 46.0679, 11.1211',
        'data'       => 'Nel formato gg/mm/aaaa.',
        'url'        => 'Indirizzo completo, ad esempio: https://www.esempio.it',
        'righe'      => 'Un elemento per riga (Alt+Invio per andare a capo).',
        'contatti'   => 'Un contatto per riga (Alt+Invio per andare a capo), ad esempio: Telefono: 0461 123456 | dalle 9 alle 12. I tipi ammessi sono nella scheda Elenchi.',
        'stato'      => 'Se resta vuoto, per i nuovi contenuti vale la scelta fatta al caricamento.',
        'scelta'     => 'Scegli un valore dall\'elenco.',
        'tassonomia' => $multipla ? 'Una o più voci della scheda Elenchi, separate da punto e virgola.' : 'Una voce della scheda Elenchi.',
        'relazione'  => ( $multipla ? 'Uno o più titoli separati da punto e virgola' : 'Un titolo' ) . ', già presente nel sito o in questo file. Il numero tra parentesi quadre è l\'ID: non modificarlo.',
    );
    return ( ! empty( $colonna['obbligatoria'] ) ? 'Obbligatorio. ' : '' ) . ( $aiuti[ $colonna[0] ] ?? 'Testo libero.' );
}

add_action( 'admin_post_dci_excel_scarica', 'dci_excel_scarica' );
function dci_excel_scarica() {
    check_admin_referer( 'dci_excel_scarica' );
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Permessi insufficienti.' );
    }
    wp_raise_memory_limit( 'admin' );
    set_time_limit( 300 );

    $modello = ! empty( $_POST['modello'] );
    $file = dci_excel_scrivi_file( dci_excel_fogli( ! $modello ) );
    if ( ! $file ) {
        wp_die( 'Il file Excel non è stato creato: controlla lo spazio e i permessi della cartella temporanea.' );
    }

    nocache_headers();
    header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
    header( 'Content-Disposition: attachment; filename="' . ( $modello ? 'modello-esa' : 'contenuti-esa-' . wp_date( 'Y-m-d-Hi' ) ) . '.xlsx"' );
    header( 'Content-Length: ' . filesize( $file ) );
    while ( ob_get_level() ) {
        ob_end_clean();
    }
    readfile( $file );
    unlink( $file );
    exit;
}

/**
 * Fogli del file: istruzioni, una scheda per tipologia, elenchi delle voci ammesse
 */
function dci_excel_fogli( $con_dati ) {
    $schede = dci_excel_schede();
    $elenchi = array( 'Stato' => array_values( dci_excel_stati() ), 'Tipi di contatto' => array_values( dci_excel_voci( 'tipi_punto_contatto' ) ) );
    $fogli = array( 'Istruzioni' => array( 'larghezze' => array( 28, 110 ), 'righe' => dci_excel_istruzioni(), 'aiuti' => array() ) );
    $foglio_di = array_combine( array_column( $schede, 'post_type' ), array_keys( $schede ) );

    foreach ( $schede as $nome => $scheda ) {
        $intestazioni = array_merge( array( DCI_EXCEL_ID ), array_keys( $scheda['colonne'] ), array( DCI_EXCEL_MODIFICATO ) );
        $righe = array( $intestazioni );
        $aiuti = array( array( 'Vuoto per i nuovi contenuti: lo assegna il sito. Scrivi "nuovo" per creare un contenuto con lo stesso titolo di uno esistente.', '' ) );
        $larghezze = array( 8 );

        foreach ( $scheda['colonne'] as $etichetta => $colonna ) {
            $elenco = '';
            if ( $colonna[0] === 'stato' ) {
                $elenco = 'Stato';
            } elseif ( $colonna[0] === 'scelta' ) {
                $elenchi[ $etichetta ] = array_values( $colonna['scelte'] );
                $elenco = $etichetta;
            } elseif ( $colonna[0] === 'tassonomia' ) {
                $elenchi[ $etichetta ] = array_values( dci_excel_voci( $colonna[1] ) );
                $elenco = $etichetta;
            }
            $formula = $elenco && $elenchi[ $elenco ]
                ? sprintf( 'Elenchi!$%1$s$2:$%1$s$%2$d', dci_excel_lettera( array_search( $elenco, array_keys( $elenchi ), true ) ), count( $elenchi[ $elenco ] ) + 1 )
                : '';
            if ( $colonna[0] === 'relazione' && $schede[ $foglio_di[ $colonna['post_type'] ] ]['titolo'] === array( 'Titolo' ) ) {
                $formula = "'" . $foglio_di[ $colonna['post_type'] ] . '\'!$B$2:$B$2000';
            }
            $aiuti[] = array( dci_excel_aiuto( $colonna ), $formula );
            $larghezze[] = in_array( $colonna[0], array( 'html', 'area', 'righe', 'contatti' ), true ) ? 50 : 26;
        }
        $aiuti[] = array( 'Compilata dal sito: serve a non sovrascrivere modifiche più recenti. Non modificarla.', '' );
        $larghezze[] = 20;

        if ( $con_dati ) {
            $ids = array_keys( dci_excel_titoli( $scheda['post_type'] ) );
            foreach ( array_chunk( $ids, 200 ) as $gruppo ) {
                foreach ( get_posts( array( 'post_type' => $scheda['post_type'], 'post_status' => 'any', 'post__in' => $gruppo, 'orderby' => 'post__in', 'numberposts' => -1 ) ) as $post ) {
                    $riga = array( $post->ID );
                    foreach ( $scheda['colonne'] as $colonna ) {
                        $testo = dci_excel_testo( $colonna, dci_excel_valore( $colonna, $post ) );
                        $riga[] = mb_strlen( $testo ) > DCI_EXCEL_MAX_CELLA ? DCI_EXCEL_TROPPO_LUNGO : $testo;
                    }
                    $riga[] = $post->post_modified;
                    $righe[] = $riga;
                }
            }
        }
        $fogli[ $nome ] = compact( 'righe', 'aiuti', 'larghezze' );
    }

    $righe = array( array_keys( $elenchi ) );
    for ( $i = 0; $i < max( array_map( 'count', $elenchi ) ); $i++ ) {
        $righe[] = array_map( fn( $elenco ) => $elenco[ $i ] ?? '', array_values( $elenchi ) );
    }
    $fogli['Elenchi'] = array( 'righe' => $righe, 'aiuti' => array(), 'larghezze' => array_fill( 0, count( $elenchi ), 32 ) );
    return $fogli;
}

function dci_excel_istruzioni() {
    return array(
        array( 'Contenuti del sito ESA', '' ),
        array( 'Sito di origine', dci_excel_sito() ),
        array( 'Come funziona', 'Compila le schede, salva in formato .xlsx e carica il file da "Strumenti del tema ESA > Importa Excel ESA". Prima di salvare, il sito mostra un\'anteprima delle modifiche.' ),
        array( 'Ordine consigliato', 'Punti di contatto, Luoghi, Unità organizzative, Persone, Incarichi, Servizi. Le schede che non servono possono restare vuote.' ),
        array( 'Nuovi contenuti', 'Lascia vuota la colonna ID.' ),
        array( 'Contenuti esistenti', 'Non modificare la colonna ID: indica quale contenuto aggiornare, anche se cambi il titolo.' ),
        array( 'Celle vuote', 'Non cancellano il dato presente nel sito. Per cancellarlo scrivi ' . DCI_EXCEL_SVUOTA . '.' ),
        array( 'Righe eliminate', 'Eliminare una riga dal file non elimina il contenuto dal sito.' ),
        array( 'Più valori', 'Separali con punto e virgola.' ),
        array( 'Categorie e argomenti', 'Usa le voci della scheda Elenchi. Quelle nuove vanno prima create nel sito.' ),
        array( 'Intestazioni', 'Non rinominare schede e colonne. Le colonne si possono spostare o eliminare.' ),
        array( 'Dati non compresi', 'Immagini, allegati, documenti e fasi si gestiscono dal sito e non vengono modificati dal file.' ),
    );
}

/**
 * Indirizzo del sito senza protocollo: gli ID del file valgono solo per il sito che li ha esportati
 */
function dci_excel_sito() {
    return preg_replace( '#^https?://#', '', untrailingslashit( home_url() ) );
}

/**
 * Lettera di una colonna Excel, da 0
 */
function dci_excel_lettera( $indice ) {
    $lettera = '';
    for ( $n = $indice + 1; $n > 0; $n = intdiv( $n - 1, 26 ) ) {
        $lettera = chr( 65 + ( $n - 1 ) % 26 ) . $lettera;
    }
    return $lettera;
}

/**
 * Scrive un file .xlsx con le celle in formato testo, così Excel non altera CAP, telefoni e orari
 * @return string|false percorso del file temporaneo
 */
function dci_excel_scrivi_file( $fogli ) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/class-pclzip.php';

    $xml = fn( $testo ) => htmlspecialchars( (string) $testo, ENT_QUOTES | ENT_XML1, 'UTF-8' );
    $testata = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
    $main = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    $doc = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
    $pacchetto = 'http://schemas.openxmlformats.org/package/2006';
    $tipo_foglio = 'application/vnd.openxmlformats-officedocument.spreadsheetml';

    $parti = array();
    $elenco_fogli = $relazioni = $tipi = '';
    $n = 0;
    foreach ( $fogli as $nome => $foglio ) {
        $n++;
        $colonne = $dati = $aiuti = '';
        foreach ( $foglio['larghezze'] as $i => $larghezza ) {
            $colonne .= sprintf( '<col min="%1$d" max="%1$d" width="%2$d" style="1" customWidth="1"/>', $i + 1, $larghezza );
        }
        foreach ( $foglio['righe'] as $r => $riga ) {
            $dati .= '<row r="' . ( $r + 1 ) . '">';
            foreach ( array_values( $riga ) as $c => $cella ) {
                if ( (string) $cella !== '' ) {
                    $dati .= sprintf( '<c r="%s%d" s="%d" t="inlineStr"><is><t xml:space="preserve">%s</t></is></c>', dci_excel_lettera( $c ), $r + 1, $r === 0 ? 2 : 1, $xml( $cella ) );
                }
            }
            $dati .= '</row>';
        }
        foreach ( $foglio['aiuti'] as $c => list( $aiuto, $formula ) ) {
            $aiuti .= sprintf(
                '<dataValidation %sallowBlank="1" showInputMessage="1" promptTitle="%s" prompt="%s" sqref="%4$s2:%4$s5000">%5$s</dataValidation>',
                $formula ? 'type="list" ' : '', $xml( mb_substr( $foglio['righe'][0][ $c ], 0, 32 ) ), $xml( mb_substr( $aiuto, 0, 255 ) ), dci_excel_lettera( $c ), $formula ? '<formula1>' . $xml( $formula ) . '</formula1>' : ''
            );
        }
        $parti[ "xl/worksheets/sheet$n.xml" ] = $testata . '<worksheet xmlns="' . $main . '"><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>' . $colonne . '</cols><sheetData>' . $dati . '</sheetData>'
            . ( $aiuti ? '<dataValidations count="' . count( $foglio['aiuti'] ) . '">' . $aiuti . '</dataValidations>' : '' ) . '</worksheet>';
        $elenco_fogli .= sprintf( '<sheet name="%s" sheetId="%2$d" r:id="rId%2$d"/>', $xml( $nome ), $n );
        $relazioni .= sprintf( '<Relationship Id="rId%1$d" Type="%2$s/worksheet" Target="worksheets/sheet%1$d.xml"/>', $n, $doc );
        $tipi .= sprintf( '<Override PartName="/xl/worksheets/sheet%d.xml" ContentType="%s.worksheet+xml"/>', $n, $tipo_foglio );
    }

    $parti['xl/workbook.xml'] = $testata . '<workbook xmlns="' . $main . '" xmlns:r="' . $doc . '"><sheets>' . $elenco_fogli . '</sheets></workbook>';
    $parti['xl/_rels/workbook.xml.rels'] = $testata . '<Relationships xmlns="' . $pacchetto . '/relationships">' . $relazioni . '<Relationship Id="rIdStili" Type="' . $doc . '/styles" Target="styles.xml"/></Relationships>';
    // stile 1: testo, stile 2: intestazione. 49 è il formato "Testo" di Excel
    $parti['xl/styles.xml'] = $testata . '<styleSheet xmlns="' . $main . '"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFD9EAE1"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf><xf numFmtId="49" fontId="1" fillId="2" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    $parti['_rels/.rels'] = $testata . '<Relationships xmlns="' . $pacchetto . '/relationships"><Relationship Id="rId1" Type="' . $doc . '/officeDocument" Target="xl/workbook.xml"/></Relationships>';
    $parti = array( '[Content_Types].xml' => $testata . '<Types xmlns="' . $pacchetto . '/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="' . $tipo_foglio . '.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="' . $tipo_foglio . '.styles+xml"/>' . $tipi . '</Types>' ) + $parti;

    // PclZip è incluso in WordPress: non serve l'estensione zip di PHP
    $file = wp_tempnam( 'esa.xlsx' );
    $zip = new PclZip( $file );
    $esito = $zip->create( array_map( fn( $nome, $contenuto ) => array( PCLZIP_ATT_FILE_NAME => $nome, PCLZIP_ATT_FILE_CONTENT => $contenuto ), array_keys( $parti ), $parti ) );
    return $esito ? $file : false;
}
