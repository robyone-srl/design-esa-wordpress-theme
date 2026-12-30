<?php
/**
 * Importazione dei contenuti dal file Excel ESA (colonne in inc/esporta-excel.php)
 * e strumenti per la posizione GPS dei luoghi.
 *
 * Il file viene letto al caricamento e diviso in blocchi. Il browser li elabora uno alla volta in tre fasi:
 * anteprima (non scrive niente), crea (bozze dei nuovi contenuti), scrivi (campi e relazioni).
 * Le nuove bozze si creano prima di scrivere: così una riga può citare contenuti che compaiono più avanti nel file
 */

const DCI_IMPORT_RIGHE_BLOCCO = 20;

add_action( 'admin_menu', 'dci_register_import_page', 11 ); // dopo il menu padre
function dci_register_import_page() {
    add_submenu_page(
        'dci_data_migration_utilities',
        'Importa ed esporta contenuti con Excel',
        'Importa Excel ESA',
        'manage_options',
        'dci-import-excel',
        'dci_render_import_page'
    );
}

function dci_render_import_page() {
    echo '<div class="wrap"><h1>Importa ed esporta contenuti con Excel</h1>';

    if ( isset( $_POST['dci_fix_gps'] ) ) {
        check_admin_referer( 'dci_fix_gps' );
        printf( '<div class="notice notice-success"><p>Posizioni GPS non valide rimosse: %d.</p></div>', dci_fix_gps_data() );
    }

    if ( isset( $_FILES['import_file'] ) ) {
        check_admin_referer( 'dci_import_excel' );
        $sessione = dci_import_carica( $_FILES['import_file'], ( $_POST['stato'] ?? '' ) === 'publish' ? 'publish' : 'draft' );
        if ( ! is_wp_error( $sessione ) ) {
            dci_import_mostra_anteprima( $sessione );
            echo '</div>';
            return;
        }
        echo '<div class="notice notice-error"><p><strong>File non importato.</strong></p><ul class="ul-disc">';
        foreach ( $sessione->get_error_messages() as $errore ) {
            echo '<li>' . esc_html( $errore ) . '</li>';
        }
        echo '</ul></div>';
    }
    $schede = implode( ', ', array_keys( dci_excel_schede() ) );
    ?>
        <div class="card" style="max-width: 800px;">
            <h2>1. Scarica il file da compilare</h2>
            <p>Schede comprese: <?= esc_html( $schede ) ?>.</p>
            <form method="post" action="<?= esc_url( admin_url( 'admin-post.php' ) ) ?>">
                <?php wp_nonce_field( 'dci_excel_scarica' ); ?>
                <input type="hidden" name="action" value="dci_excel_scarica">
                <p>
                    <button class="button button-primary" name="modello" value="">Esporta i contenuti attuali</button>
                    <button class="button" name="modello" value="1">Scarica il modello vuoto</button>
                </p>
            </form>
            <p>Il file esportato si può modificare e ricaricare. Conservane una copia: serve anche per recuperare i dati precedenti.</p>
        </div>
        <div class="card" style="max-width: 800px;">
            <h2>2. Carica il file compilato</h2>
            <p>Prima di salvare viene mostrata un'anteprima delle modifiche. Le celle vuote non cancellano i dati del sito: per cancellarli scrivi <code><?= esc_html( DCI_EXCEL_SVUOTA ) ?></code>.</p>
            <form method="post" enctype="multipart/form-data">
                <?php wp_nonce_field( 'dci_import_excel' ); ?>
                <p>
                    <label for="import_file"><strong>File Excel (.xlsx, massimo <?= esc_html( size_format( wp_max_upload_size() ) ) ?>)</strong></label><br>
                    <input type="file" name="import_file" id="import_file" accept=".xlsx" required>
                </p>
                <p>
                    <label for="stato"><strong>Stato dei nuovi contenuti, se non indicato nel file</strong></label><br>
                    <select name="stato" id="stato">
                        <option value="draft">Bozza</option>
                        <option value="publish">Pubblicato</option>
                    </select>
                </p>
                <?php submit_button( 'Carica e mostra l\'anteprima' ); ?>
            </form>
        </div>
        <div class="card" style="max-width: 800px;">
            <h2>Posizioni GPS dei luoghi</h2>
            <p>Se la mappa nella modifica di un luogo non finisce di caricarsi, la posizione salvata non è valida. Questo pulsante rimuove le posizioni non valide da tutti i luoghi.</p>
            <p>Per vedere quali luoghi non hanno la posizione, attiva la colonna "GPS" da "Impostazioni schermata" nell'elenco dei luoghi.</p>
            <form method="post">
                <?php wp_nonce_field( 'dci_fix_gps' ); ?>
                <?php submit_button( 'Ripara posizioni GPS', 'secondary', 'dci_fix_gps' ); ?>
            </form>
        </div>
    </div>
    <?php
}

function dci_import_mostra_anteprima( $sessione ) {
    foreach ( $sessione['note'] as $nota ) {
        echo '<div class="notice notice-warning"><p>' . esc_html( $nota ) . '</p></div>';
    }
    ?>
    <style>#dci-import [hidden] { display: none; } /* i pulsanti di WordPress ignorano hidden */</style>
    <div id="dci-import">
        <h2 id="dci-import-titolo">Anteprima delle modifiche</h2>
        <p id="dci-import-stato" role="status">Lettura in corso…</p>
        <progress id="dci-import-avanzamento" value="0" max="1" style="width: 100%; max-width: 800px;" aria-labelledby="dci-import-stato"></progress>
        <ul id="dci-import-conteggi" class="ul-disc"></ul>
        <p id="dci-import-conflitti" hidden>
            <label><input type="checkbox" id="dci-import-sovrascrivi"> Aggiorna anche i contenuti modificati nel sito dopo l'esportazione del file</label>
        </p>
        <p>
            <button type="button" class="button" id="dci-import-riprova" hidden>Riprova</button>
            <button type="button" class="button button-primary" id="dci-import-conferma" hidden>Conferma e importa</button>
            <a class="button" href="<?= esc_url( admin_url( 'admin.php?page=dci-import-excel' ) ) ?>">Torna al caricamento</a>
        </p>
        <p id="dci-import-limite" hidden></p>
        <table class="widefat striped" id="dci-import-tabella" hidden>
            <thead><tr><th scope="col">Scheda</th><th scope="col">Riga</th><th scope="col">Titolo</th><th scope="col">Esito</th><th scope="col">Dettagli</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
    <?php
    wp_enqueue_script( 'dci-importa-excel', get_template_directory_uri() . '/inc/admin-js/importa-excel.js', array(), filemtime( get_template_directory() . '/inc/admin-js/importa-excel.js' ), true );
    wp_localize_script( 'dci-importa-excel', 'dciImport', array(
        'url'     => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'dci_import_excel_blocco' ),
        'token'   => $sessione['token'],
        'blocchi' => $sessione['blocchi'],
    ) );
}

/**
 * @param mixed $posizione valore del campo posizione_gps
 * @return bool
 */
function dci_gps_valido( $posizione ) {
    return is_array( $posizione ) && ! empty( $posizione['lat'] ) && ! empty( $posizione['lng'] );
}

/**
 * Rimuove le posizioni GPS non valide
 * @return int posizioni rimosse
 */
function dci_fix_gps_data() {
    global $wpdb;
    $rimosse = 0;
    foreach ( $wpdb->get_results( "SELECT post_id, meta_value FROM $wpdb->postmeta WHERE meta_key = '_dci_luogo_posizione_gps'" ) as $riga ) {
        if ( ! dci_gps_valido( maybe_unserialize( $riga->meta_value ) ) ) {
            delete_post_meta( $riga->post_id, '_dci_luogo_posizione_gps' );
            $rimosse++;
        }
    }
    return $rimosse;
}

/**
 * Con una posizione non valida la mappa nella modifica del luogo non finisce di caricarsi: il campo la riceve vuota
 */
add_filter( 'cmb2_override__dci_luogo_posizione_gps_meta_value', function ( $valore, $luogo_id ) {
    $posizione = get_post_meta( $luogo_id, '_dci_luogo_posizione_gps', true );
    return $posizione && ! dci_gps_valido( $posizione ) ? '' : $valore;
}, 10, 2 );

/**
 * Colonna GPS nell'elenco dei luoghi, nascosta finché non viene attivata da "Impostazioni schermata"
 */
add_filter( 'manage_luogo_posts_columns', function ( $columns ) {
    return $columns + array( 'dci_gps' => 'GPS' );
} );
add_filter( 'default_hidden_columns', function ( $hidden, $screen ) {
    return $screen->id === 'edit-luogo' ? array_merge( $hidden, array( 'dci_gps' ) ) : $hidden;
}, 10, 2 );
add_action( 'manage_luogo_posts_custom_column', function ( $column, $post_id ) {
    if ( $column === 'dci_gps' ) {
        echo dci_gps_valido( get_post_meta( $post_id, '_dci_luogo_posizione_gps', true ) ) ? 'Presente' : '<strong>Mancante</strong>';
    }
}, 10, 2 );

/**
 * Legge il file, controlla schede e colonne e salva le righe in blocchi temporanei
 * @return array|WP_Error dati della sessione di importazione
 */
function dci_import_carica( $file, $stato ) {
    require_once get_template_directory() . '/inc/lib/SimpleXLSX.php';
    wp_raise_memory_limit( 'admin' );
    set_time_limit( 300 );

    if ( $file['error'] !== UPLOAD_ERR_OK ) {
        return new WP_Error( 'dci_import', $file['error'] === UPLOAD_ERR_NO_FILE ? 'Nessun file selezionato.' : 'Caricamento non riuscito (codice ' . $file['error'] . '). Il file potrebbe superare la dimensione massima.' );
    }
    $xlsx = \Shuchkin\SimpleXLSX::parse( $file['tmp_name'] );
    if ( ! $xlsx ) {
        return new WP_Error( 'dci_import', 'Il file non è un documento .xlsx leggibile: ' . \Shuchkin\SimpleXLSX::parseError() );
    }

    $schede = dci_excel_schede();
    $errori = new WP_Error();
    $note = $righe = array();
    $origine = '';

    foreach ( $xlsx->sheetNames() as $indice => $nome ) {
        $nome = trim( $nome );
        if ( $nome === 'Istruzioni' ) {
            foreach ( $xlsx->readRows( $indice, 50 ) as $cella ) {
                $origine = $cella[0] === 'Sito di origine' ? trim( $cella[1] ?? '' ) : $origine;
            }
        } elseif ( isset( $schede[ $nome ] ) ) {
            $righe = array_merge( $righe, dci_import_leggi_scheda( $xlsx, $indice, $nome, $schede[ $nome ], $errori, $note ) );
        } elseif ( $nome !== 'Elenchi' ) {
            $note[] = "Scheda \"$nome\" non riconosciuta: ignorata.";
        }
    }

    if ( ! $errori->has_errors() && ! $righe ) {
        $errori->add( 'dci_import', 'Nessuna riga da importare. Schede attese: ' . implode( ', ', array_keys( $schede ) ) . '. Usa il modello scaricabile da questa pagina.' );
    }
    if ( $errori->has_errors() ) {
        return $errori;
    }

    if ( $origine !== dci_excel_sito() ) {
        $note[] = 'Il file non è stato scaricato da questo sito: la colonna ID viene ignorata e i contenuti si riconoscono dal titolo.';
        foreach ( $righe as &$riga ) {
            unset( $riga['celle'][ DCI_EXCEL_MODIFICATO ] );
            if ( is_numeric( $riga['celle'][ DCI_EXCEL_ID ] ?? '' ) ) {
                unset( $riga['celle'][ DCI_EXCEL_ID ] );
            }
            foreach ( $riga['celle'] as $etichetta => $cella ) {
                if ( in_array( $schede[ $riga['scheda'] ]['colonne'][ $etichetta ][0] ?? '', array( 'relazione', 'tassonomia' ), true ) ) {
                    $riga['celle'][ $etichetta ] = preg_replace( '/ *\[#\d+\]/', '', $cella );
                }
            }
        }
        unset( $riga );
    }

    // doppioni nel file: per ID e, dove l'ID manca, per titolo
    $chiavi = $titoli = $rinominati = array();
    foreach ( $righe as $i => $riga ) {
        $scheda = $schede[ $riga['scheda'] ];
        $id = $riga['celle'][ DCI_EXCEL_ID ] ?? '';
        $titolo = dci_import_titolo( $riga, $scheda );
        if ( $id !== '' && ctype_digit( $id ) ) {
            $chiavi[ "id $id" ][] = $i;
        }
        if ( strtolower( $id ) !== 'nuovo' && $titolo !== '' ) {
            $chiavi[ $riga['scheda'] . mb_strtolower( " $titolo|" . dci_import_distinzione( $riga, $scheda ) ) ][] = $i;
        }
    }
    foreach ( $chiavi as $chiave => $doppie ) {
        if ( count( $doppie ) < 2 ) {
            continue;
        }
        $numeri = implode( ', ', array_map( fn( $i ) => $righe[ $i ]['riga'], $doppie ) );
        foreach ( $doppie as $i ) {
            if ( str_starts_with( $chiave, 'id ' ) ) {
                $righe[ $i ]['errore'] = "Stesso ID alle righe $numeri.";
            } elseif ( ( $righe[ $i ]['celle'][ DCI_EXCEL_ID ] ?? '' ) === '' ) {
                $righe[ $i ]['errore'] = "Stesso titolo alle righe $numeri. Se sono contenuti diversi, scrivi \"nuovo\" nella colonna ID.";
            }
        }
    }

    // quante volte un titolo compare tra le righe valide: servono per i collegamenti a contenuti non ancora creati
    foreach ( $righe as $riga ) {
        if ( empty( $riga['errore'] ) ) {
            $scheda = $schede[ $riga['scheda'] ];
            $titolo = mb_strtolower( dci_import_titolo( $riga, $scheda ) );
            $titoli[ $scheda['post_type'] ][ $titolo ] = ( $titoli[ $scheda['post_type'] ][ $titolo ] ?? 0 ) + 1;
            // un contenuto rinominato nel file si può già citare con il titolo nuovo
            if ( ctype_digit( $riga['celle'][ DCI_EXCEL_ID ] ?? '' ) ) {
                $rinominati[ $scheda['post_type'] ][ $titolo ] = (int) $riga['celle'][ DCI_EXCEL_ID ];
            }
        }
    }

    $sessione = array(
        'token'      => wp_generate_password( 20, false ),
        'stato'      => $stato,
        'note'       => $note,
        'titoli'     => $titoli,
        'rinominati' => $rinominati,
    );
    $blocchi = array_chunk( $righe, DCI_IMPORT_RIGHE_BLOCCO );
    $sessione['blocchi'] = count( $blocchi );
    foreach ( $blocchi as $n => $blocco ) {
        if ( ! set_transient( "dci_import_{$sessione['token']}_$n", $blocco, DAY_IN_SECONDS ) ) {
            return new WP_Error( 'dci_import', 'Il sito non è riuscito a salvare i dati temporanei. Prova con un file più piccolo.' );
        }
    }
    if ( ! set_transient( 'dci_import_' . get_current_user_id(), $sessione, DAY_IN_SECONDS ) ) {
        return new WP_Error( 'dci_import', 'Il sito non è riuscito a salvare i dati temporanei. Prova con un file più piccolo.' );
    }
    return $sessione;
}

/**
 * Righe compilate di una scheda, con le celle associate all'intestazione della colonna
 */
function dci_import_leggi_scheda( $xlsx, $indice, $nome, $scheda, $errori, &$note ) {
    $ammesse = array();
    foreach ( array_merge( array( DCI_EXCEL_ID, DCI_EXCEL_MODIFICATO ), array_keys( $scheda['colonne'] ) ) as $etichetta ) {
        $ammesse[ mb_strtolower( $etichetta ) ] = $etichetta;
    }

    $colonne = null;
    $righe = array();
    $vuote = 0;
    foreach ( $xlsx->readRows( $indice ) as $n => $valori ) {
        $valori = array_filter( array_map( 'dci_import_cella', $valori ), 'strlen' );
        if ( ! $valori ) {
            // un foglio formattato fino in fondo ha oltre un milione di righe vuote
            if ( ++$vuote > 1000 ) {
                break;
            }
            continue;
        }
        $vuote = 0;

        if ( $colonne === null ) {
            $colonne = array_map( fn( $testo ) => $ammesse[ mb_strtolower( rtrim( $testo, ' *' ) ) ] ?? null, $valori );
            $sconosciute = array_intersect_key( $valori, array_filter( $colonne, 'is_null' ) );
            $doppie = array_diff_key( $colonne, array_unique( $colonne ) );
            $senza_titolo = array_diff( $scheda['titolo'], $colonne );
            if ( $senza_titolo ) {
                $errori->add( 'dci_import', "Scheda \"$nome\": nella prima riga manca la colonna " . implode( ', ', $senza_titolo ) . '. Usa il modello scaricabile da questa pagina.' );
                return array();
            }
            if ( $sconosciute ) {
                $errori->add( 'dci_import', "Scheda \"$nome\": colonne non riconosciute: " . implode( ', ', $sconosciute ) . '. Correggi l\'intestazione o elimina la colonna.' );
                return array();
            }
            if ( array_filter( $doppie ) ) {
                $errori->add( 'dci_import', "Scheda \"$nome\": colonne ripetute: " . implode( ', ', array_filter( $doppie ) ) . '.' );
            }
            $assenti = array_diff( $ammesse, $colonne );
            if ( $assenti ) {
                $note[] = "Scheda \"$nome\": colonne assenti, i loro dati non cambiano: " . implode( ', ', $assenti ) . '.';
            }
            continue;
        }

        $celle = array();
        foreach ( $valori as $c => $valore ) {
            if ( ! isset( $colonne[ $c ] ) ) {
                $errori->add( 'dci_import', sprintf( 'Scheda "%s", riga %d: la colonna %s contiene dati ma non ha un\'intestazione.', $nome, $n + 1, dci_excel_lettera( $c ) ) );
                return array();
            }
            $celle[ $colonne[ $c ] ] = $valore;
        }
        $righe[] = array( 'scheda' => $nome, 'riga' => $n + 1, 'celle' => $celle );
    }
    return $righe;
}

/**
 * Testo di una cella. Se Excel ha convertito il testo in orario o data, SimpleXLSX restituisce sempre data e ora
 */
function dci_import_cella( $valore ) {
    $testo = dci_excel_normalizza( $valore );
    if ( preg_match( '/^1970-01-01 (\d\d:\d\d):\d\d$/', $testo, $orario ) ) {
        return $orario[1];
    }
    return preg_replace( '/^(\d{4})-(\d\d)-(\d\d) 00:00:00$/', '$3/$2/$1', $testo );
}

function dci_import_titolo( $riga, $scheda ) {
    return trim( implode( ' ', array_map( fn( $etichetta ) => $riga['celle'][ $etichetta ] ?? '', $scheda['titolo'] ) ) );
}

/**
 * Titolo del contenuto collegato che distingue due righe con lo stesso titolo (la persona, per gli incarichi)
 */
function dci_import_distinzione( $riga, $scheda ) {
    return isset( $scheda['distingui'] ) ? trim( preg_replace( '/\[#\d+\]$/', '', $riga['celle'][ $scheda['distingui'] ] ?? '' ) ) : '';
}

/**
 * Elabora un blocco di righe. Ripetere lo stesso blocco non duplica niente
 */
add_action( 'wp_ajax_dci_import_excel_blocco', 'dci_import_blocco' );
function dci_import_blocco() {
    check_ajax_referer( 'dci_import_excel_blocco' );
    $sessione = get_transient( 'dci_import_' . get_current_user_id() );
    if ( ! current_user_can( 'manage_options' ) || ! $sessione || ! hash_equals( $sessione['token'], (string) ( $_POST['token'] ?? '' ) ) ) {
        wp_send_json_error( 'Importazione scaduta o sostituita da un altro caricamento. Ricarica il file.' );
    }

    $chiave = "dci_import_{$sessione['token']}_" . absint( $_POST['blocco'] ?? 0 );
    $blocco = get_transient( $chiave );
    if ( ! $blocco ) {
        wp_send_json_error( 'Dati temporanei non trovati. Ricarica il file.' );
    }

    set_time_limit( 120 );
    $fase = $_POST['fase'] ?? '';
    $sovrascrivi = ! empty( $_POST['sovrascrivi'] );
    $schede = dci_excel_schede();
    $esiti = array();
    if ( $fase === 'scrivi' ) {
        // i nuovi contenuti ormai esistono: un titolo ancora assente non va più atteso
        $sessione['titoli'] = array();
    }

    foreach ( $blocco as $i => $riga ) {
        $scheda = $schede[ $riga['scheda'] ];
        $esito = dci_import_analizza( $riga, $scheda, $sessione, $sovrascrivi );

        if ( $fase === 'crea' && $esito['azione'] === 'nuovo' && empty( $riga['id'] ) ) {
            // bozza finché non ha tutti i dati
            $id = wp_insert_post( wp_slash( array( 'post_type' => $scheda['post_type'], 'post_title' => sanitize_text_field( $esito['titolo'] ), 'post_status' => 'draft' ) ), true );
            if ( is_wp_error( $id ) ) {
                $blocco[ $i ]['errore'] = $id->get_error_message();
            } else {
                $blocco[ $i ]['id'] = $id;
            }
            set_transient( $chiave, $blocco, DAY_IN_SECONDS );
        } elseif ( $fase === 'scrivi' && in_array( $esito['azione'], array( 'nuovo', 'aggiornato' ), true ) ) {
            $scritto = $esito['id'] ? dci_import_scrivi( $esito, $scheda ) : new WP_Error( 'dci_import', 'Contenuto non creato.' );
            if ( is_wp_error( $scritto ) ) {
                $esito['azione'] = 'errore';
                $esito['avvisi'][] = $scritto->get_error_message();
            }
        }

        $esiti[] = array(
            'scheda'    => $riga['scheda'],
            'riga'      => $riga['riga'],
            'titolo'    => $esito['titolo'],
            'azione'    => $esito['azione'],
            'link'      => $esito['id'] ? get_edit_post_link( $esito['id'], 'raw' ) : '',
            'avvisi'    => $esito['avvisi'],
            'modifiche' => array_map( fn( $modifica ) => array(
                'campo' => $modifica['campo'],
                'da'    => mb_strimwidth( $modifica['da'], 0, 300, '…' ),
                'a'     => mb_strimwidth( $modifica['a'], 0, 300, '…' ),
            ), $esito['modifiche'] ),
        );
    }
    wp_send_json_success( $esiti );
}

/**
 * Confronta una riga con il sito, senza scrivere
 * @return array id, titolo, azione (nuovo, aggiornato, invariato, conflitto, errore), modifiche, avvisi
 */
function dci_import_analizza( $riga, $scheda, $sessione, $sovrascrivi ) {
    $celle = $riga['celle'];
    $titolo = dci_import_titolo( $riga, $scheda );
    $esito = array( 'id' => 0, 'titolo' => $titolo, 'azione' => 'errore', 'modifiche' => array(), 'avvisi' => array() );
    $errore = function ( $testo ) use ( $esito ) {
        $esito['avvisi'][] = $testo;
        return $esito;
    };
    if ( ! empty( $riga['errore'] ) ) {
        return $errore( $riga['errore'] );
    }

    $titoli = dci_excel_titoli( $scheda['post_type'] );
    $id_cella = $celle[ DCI_EXCEL_ID ] ?? '';
    $creato = ! empty( $riga['id'] );
    if ( $creato ) {
        $id = $riga['id'];
    } elseif ( $id_cella !== '' && strtolower( $id_cella ) !== 'nuovo' ) {
        $id = ctype_digit( $id_cella ) ? (int) $id_cella : 0;
        if ( ! isset( $titoli[ $id ] ) ) {
            return $errore( "ID \"$id_cella\" non trovato tra i contenuti di questo tipo. Se è un contenuto nuovo, lascia vuota la colonna ID." );
        }
    } elseif ( $titolo === '' || str_contains( $titolo, DCI_EXCEL_SVUOTA ) ) {
        return $errore( 'Manca ' . implode( ' o ', $scheda['titolo'] ) . '.' );
    } elseif ( $id_cella !== '' ) {
        $id = 0;
    } else {
        $trovati = array_keys( array_map( 'mb_strtolower', $titoli ), mb_strtolower( $titolo ), true );
        if ( isset( $scheda['distingui'] ) ) {
            $colonna = $scheda['colonne'][ $scheda['distingui'] ];
            $cercato = mb_strtolower( dci_import_distinzione( $riga, $scheda ) );
            $trovati = array_values( array_filter( $trovati, function ( $id ) use ( $colonna, $cercato ) {
                $collegato = dci_excel_valore( $colonna, get_post( $id ) );
                return mb_strtolower( $collegato ? dci_excel_titoli( $colonna['post_type'] )[ $collegato[0] ] : '' ) === $cercato;
            } ) );
        }
        if ( count( $trovati ) > 1 ) {
            return $errore( 'Più contenuti del sito hanno questo titolo: indica l\'ID di quello da aggiornare, oppure "nuovo".' );
        }
        $id = $trovati[0] ?? 0;
        if ( $id ) {
            $esito['avvisi'][] = "Riconosciuto dal titolo (ID $id). Se è un altro contenuto, scrivi \"nuovo\" nella colonna ID.";
        }
    }

    $post = $id ? get_post( $id ) : new WP_Post( (object) array( 'ID' => 0, 'post_type' => $scheda['post_type'], 'post_title' => '', 'post_status' => '' ) );
    $nuovo = $creato || ! $id;
    $esito['id'] = $id;
    $esito['titolo'] = $titolo !== '' ? $titolo : $titoli[ $id ];

    foreach ( $scheda['colonne'] as $etichetta => $colonna ) {
        $cella = $celle[ $etichetta ] ?? '';
        if ( $colonna[0] === 'stato' && $nuovo && $cella === '' ) {
            $cella = dci_excel_stati()[ $sessione['stato'] ];
        }
        if ( $cella === '' && $nuovo && isset( $colonna['predefinito'] ) ) {
            $cella = $colonna['scelte'][ $colonna['predefinito'] ];
        }
        if ( $cella === '' || $cella === DCI_EXCEL_TROPPO_LUNGO ) {
            if ( $nuovo && ! empty( $colonna['obbligatoria'] ) ) {
                $esito['avvisi'][] = "Campo obbligatorio vuoto: $etichetta.";
            }
            continue;
        }

        $attuale = $id ? dci_excel_valore( $colonna, $post ) : ( in_array( $colonna[0], array( 'relazione', 'tassonomia' ), true ) ? array() : '' );
        $da = $nuovo && in_array( $colonna[0], array( 'titolo', 'stato' ), true ) ? '' : dci_excel_testo( $colonna, $attuale );
        if ( $cella === $da ) {
            continue;
        }

        list( $valore, $avvisi, $in_attesa ) = dci_import_interpreta( $colonna, $cella, $attuale, $sessione );
        foreach ( $avvisi as $avviso ) {
            $esito['avvisi'][] = "$etichetta: $avviso";
        }
        if ( $valore === null ) {
            continue;
        }
        if ( $id && $colonna[0] === 'relazione' && in_array( $id, $valore, true ) ) {
            $esito['avvisi'][] = "$etichetta: un contenuto non può essere collegato a sé stesso.";
            continue;
        }
        $a = implode( '; ', array_filter( array( dci_excel_testo( $colonna, $valore ), ...$in_attesa ), 'strlen' ) );
        // l'ordine di voci e collegamenti non conta
        $uguale = is_array( $valore ) && is_array( $attuale ) && in_array( $colonna[0], array( 'relazione', 'tassonomia' ), true )
            ? ! $in_attesa && ! array_diff( $valore, $attuale ) && ! array_diff( $attuale, $valore )
            : $a === $da;
        if ( ! $uguale ) {
            $esito['modifiche'][] = array( 'campo' => $etichetta, 'da' => $da, 'a' => $a, 'valore' => $valore );
        }
    }

    $esito['azione'] = $nuovo ? 'nuovo' : ( $esito['modifiche'] ? 'aggiornato' : 'invariato' );
    $esportato = $celle[ DCI_EXCEL_MODIFICATO ] ?? '';
    $leggibile = preg_match( '/^\d{4}-\d\d-\d\d \d\d:\d\d:\d\d$/', $esportato );
    if ( $esito['azione'] === 'aggiornato' && $esportato !== '' && ! $sovrascrivi && ( ! $leggibile || $post->post_modified > $esportato ) ) {
        $esito['azione'] = 'conflitto';
        $esito['avvisi'][] = $leggibile
            ? 'Modificato nel sito il ' . mysql2date( 'd/m/Y H:i', $post->post_modified ) . ', dopo l\'esportazione del file.'
            : 'La data nella colonna "' . DCI_EXCEL_MODIFICATO . '" è stata alterata: non si può sapere se il contenuto è cambiato nel sito.';
    }
    return $esito;
}

/**
 * Valore da salvare per il testo di una cella.
 * Se una voce o un collegamento non esiste, quelli già presenti restano: un refuso non deve togliere dati
 * @return array valore (null se non utilizzabile), avvisi, titoli presenti nel file e non ancora nel sito
 */
function dci_import_interpreta( $colonna, $cella, $attuale, $sessione ) {
    $non_valido = fn( $avviso ) => array( null, array( "$avviso Dato ignorato." ), array() );
    $tipo = $colonna[0];

    if ( preg_match( '/^#(N\/[AD]|REF!|RIF!|VALUE!|VALORE!|NAME\?|NOME\?|DIV\/0!|NUM!|NULL!|NULLO!)$/', $cella ) ) {
        return $non_valido( "la cella contiene l'errore $cella." );
    }
    if ( $cella === DCI_EXCEL_SVUOTA ) {
        return in_array( $tipo, array( 'titolo', 'stato' ), true )
            ? $non_valido( 'non può essere svuotato.' )
            : array( in_array( $tipo, array( 'relazione', 'tassonomia' ), true ) ? array() : '', array(), array() );
    }

    switch ( $tipo ) {
        case 'titolo':
        case 'testo':
            return array( sanitize_text_field( $cella ), array(), array() );
        case 'area':
            return array( sanitize_textarea_field( $cella ), array(), array() );
        case 'html':
            return array( current_user_can( 'unfiltered_html' ) ? $cella : wp_kses_post( $cella ), array(), array() );
        case 'righe':
            return array( array_values( array_filter( array_map( 'sanitize_text_field', explode( "\n", $cella ) ), 'strlen' ) ), array(), array() );
        case 'cap':
            // salvato come numero, Excel toglie gli zeri iniziali
            $cap = ctype_digit( $cella ) ? str_pad( $cella, 5, '0', STR_PAD_LEFT ) : '';
            return strlen( $cap ) === 5 ? array( $cap, array(), array() ) : $non_valido( "\"$cella\" non è un CAP." );
        case 'url':
            $url = esc_url_raw( $cella );
            return $url ? array( $url, array(), array() ) : $non_valido( "\"$cella\" non è un indirizzo valido." );
        case 'stato':
        case 'scelta':
            $scelte = $tipo === 'stato' ? dci_excel_stati() : $colonna['scelte'];
            $trovata = array_search( mb_strtolower( $cella ), array_map( 'mb_strtolower', $scelte ), true );
            return $trovata !== false ? array( (string) $trovata, array(), array() ) : $non_valido( "\"$cella\" non è ammesso. Valori possibili: " . implode( ', ', $scelte ) . '.' );
        case 'data':
            return preg_match( '#^(\d{1,2})[/.-](\d{1,2})[/.-](\d{4})$#', $cella, $d ) && checkdate( (int) $d[2], (int) $d[1], (int) $d[3] )
                ? array( gmmktime( 0, 0, 0, (int) $d[2], (int) $d[1], (int) $d[3] ), array(), array() )
                : $non_valido( "\"$cella\" non è una data nel formato gg/mm/aaaa." );
        case 'gps':
            return preg_match( '/^(-?\d{1,2}(?:\.\d+)?)\s*[,;]\s*(-?\d{1,3}(?:\.\d+)?)$/', $cella, $g ) && abs( $g[1] ) <= 90 && abs( $g[2] ) <= 180
                ? array( array( 'lat' => $g[1], 'lng' => $g[2] ), array(), array() )
                : $non_valido( "\"$cella\" non è una posizione. Esempio: 46.0679, 11.1211." );
        case 'contatti':
            return dci_import_interpreta_contatti( $cella );
    }

    // tassonomie e relazioni
    $relazione = $tipo === 'relazione';
    $esistenti = $relazione ? dci_excel_titoli( $colonna['post_type'] ) : dci_excel_voci( $colonna[1] );
    $minuscoli = array_map( 'mb_strtolower', $esistenti );
    $ids = $avvisi = $in_attesa = array();
    foreach ( array_filter( array_map( 'trim', preg_split( '/[;\n]/', $cella ) ), 'strlen' ) as $nome ) {
        if ( preg_match( '/\[#(\d+)\]$/', $nome, $id ) ) {
            $trovati = isset( $esistenti[ (int) $id[1] ] ) ? array( (int) $id[1] ) : array();
        } else {
            $trovati = array_keys( $minuscoli, mb_strtolower( $nome ), true );
            $rinominato = $relazione ? $sessione['rinominati'][ $colonna['post_type'] ][ mb_strtolower( $nome ) ] ?? 0 : 0;
            if ( ! $trovati && isset( $esistenti[ $rinominato ] ) ) {
                $trovati = array( $rinominato );
            }
        }
        $nel_file = $relazione ? $sessione['titoli'][ $colonna['post_type'] ][ mb_strtolower( $nome ) ] ?? 0 : 0;
        if ( count( $trovati ) === 1 ) {
            $ids[] = $trovati[0];
        } elseif ( $trovati ) {
            $avvisi[] = "\"$nome\" indica più contenuti: aggiungi l'ID, ad esempio \"$nome [#{$trovati[0]}]\".";
        } elseif ( $nel_file === 1 ) {
            $in_attesa[] = $nome;
        } elseif ( $nel_file ) {
            $avvisi[] = "\"$nome\" compare più volte nel file: importa prima i contenuti, poi collegali indicando l'ID.";
        } else {
            $avvisi[] = "\"$nome\" non esiste" . ( $relazione ? ' nel sito e nel file.' : ': scegli una voce della scheda Elenchi o creala prima nel sito.' );
        }
    }
    if ( empty( $colonna['multipla'] ) && ( count( $ids ) + count( $in_attesa ) !== 1 || $avvisi ) ) {
        return array( null, $avvisi ?: array( 'è ammesso un solo valore. Dato ignorato.' ), array() );
    }
    if ( $avvisi ) {
        $ids = array_merge( $attuale, $ids );
    }
    return array( array_values( array_unique( $ids ) ), $avvisi, $in_attesa );
}

/**
 * Un contatto per riga: "Tipo: valore | dettagli". Senza tipo, email, siti e telefoni si riconoscono dal valore
 */
function dci_import_interpreta_contatti( $cella ) {
    $slug = array();
    foreach ( get_terms( array( 'taxonomy' => 'tipi_punto_contatto', 'hide_empty' => false ) ) as $termine ) {
        $slug[ mb_strtolower( dci_excel_nome( $termine->name ) ) ] = $termine->slug;
    }

    $voci = array();
    foreach ( array_filter( array_map( 'trim', explode( "\n", $cella ) ), 'strlen' ) as $riga ) {
        list( $valore, $dettagli ) = array_pad( array_map( 'trim', explode( ' | ', $riga, 2 ) ), 2, '' );
        $tipo = mb_strtolower( trim( strstr( $valore, ':', true ) ?: '' ) );
        if ( isset( $slug[ $tipo ] ) ) {
            $valore = trim( substr( strstr( $valore, ':' ), 1 ) );
        } elseif ( is_email( $valore ) ) {
            $tipo = 'email';
        } elseif ( preg_match( '#^https?://#', $valore ) ) {
            $tipo = 'url';
        } elseif ( preg_match( '#^[+\d][\d\s/.-]+$#', $valore ) ) {
            $tipo = 'telefono';
        }
        if ( ! isset( $slug[ $tipo ] ) || $valore === '' ) {
            return array( null, array( "\"$riga\" non è riconosciuto. Esempio: Telefono: 0461 123456. Dato ignorato." ), array() );
        }
        $voce = array( '_dci_punto_contatto_tipo_punto_contatto' => $slug[ $tipo ], '_dci_punto_contatto_valore' => sanitize_text_field( $valore ) );
        if ( $dettagli !== '' ) {
            $voce['_dci_punto_contatto_dettagli'] = sanitize_text_field( $dettagli );
        }
        $voci[] = $voce;
    }
    return array( $voci, array(), array() );
}

/**
 * Salva le modifiche trovate da dci_import_analizza
 * @return int|WP_Error
 */
function dci_import_scrivi( $esito, $scheda ) {
    $id = $esito['id'];
    $prefisso = "_dci_{$scheda['post_type']}_";
    $post = array( 'ID' => $id );

    foreach ( $esito['modifiche'] as $modifica ) {
        $colonna = $scheda['colonne'][ $modifica['campo'] ];
        $valore = $modifica['valore'];
        switch ( $colonna[0] ) {
            case 'titolo':
                $post['post_title'] = $valore;
                break;
            case 'stato':
                $post['post_status'] = $valore;
                break;
            case 'tassonomia':
                $risultato = wp_set_object_terms( $id, $valore, $colonna[1] );
                if ( is_wp_error( $risultato ) ) {
                    return $risultato;
                }
                break;
            case 'relazione':
                dci_import_relazione( $id, $prefisso . $colonna[1], $valore, $colonna['inversa'] ?? '', empty( $colonna['multipla'] ) );
                break;
            default:
                $valore === '' || $valore === array()
                    ? delete_post_meta( $id, $prefisso . $colonna[1] )
                    : update_post_meta( $id, $prefisso . $colonna[1], wp_slash( $valore ) );
        }
    }

    // titolo delle persone, contenuto per la ricerca e luogo superiore si ricavano dai campi del modulo di modifica
    $modulo = array();
    foreach ( get_post_meta( $id ) as $chiave => $valori ) {
        if ( str_starts_with( $chiave, $prefisso ) ) {
            $modulo[ $chiave ] = maybe_unserialize( $valori[0] );
        }
    }
    if ( $scheda['post_type'] === 'luogo' ) {
        $modulo += array( '_dci_luogo_childof' => '' );
    }
    if ( $scheda['post_type'] === 'persona_pubblica' && isset( $modulo['_dci_persona_pubblica_nome'] ) ) {
        $modulo += array( '_dci_persona_pubblica_cognome' => '' );
    }

    $richiesta = $_POST;
    $_POST = wp_slash( $modulo );
    try {
        return wp_update_post( wp_slash( $post ), true );
    } finally {
        $_POST = $richiesta;
    }
}

/**
 * Salva una relazione e il suo inverso, come fa dci_bidirectional_cmb2 dal modulo di modifica
 */
function dci_import_relazione( $id, $chiave, $ids, $inversa, $singola ) {
    $ids = array_map( 'strval', $ids );
    $vecchi = array_map( 'strval', array_filter( (array) get_post_meta( $id, $chiave, true ) ) );
    $ids ? update_post_meta( $id, $chiave, $singola ? $ids[0] : $ids ) : delete_post_meta( $id, $chiave );
    if ( ! $inversa ) {
        return;
    }

    foreach ( array_unique( array_merge( $vecchi, $ids ) ) as $collegato ) {
        $valori = array_diff( array_filter( (array) get_post_meta( $collegato, $inversa, true ) ), array( $id ) );
        if ( in_array( $collegato, $ids, true ) ) {
            $valori[] = (string) $id;
        }
        // senza valori il campo si toglie: l'elenco dei servizi principali cerca quelli in cui manca
        $valori ? update_post_meta( $collegato, $inversa, array_values( $valori ) ) : delete_post_meta( $collegato, $inversa );
    }
}
