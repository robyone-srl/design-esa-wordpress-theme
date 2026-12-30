/* Importa Excel ESA: elabora il file caricato un blocco alla volta, prima in anteprima e poi in scrittura */
(function () {
    const el = (id) => document.getElementById('dci-import-' + id);
    const NOMI = {
        nuovo: 'Nuovo',
        aggiornato: 'Aggiornato',
        conflitto: 'Non aggiornato: modificato nel sito',
        errore: 'Errore',
        invariato: 'Invariato',
    };
    const TESTI = {
        anteprima: 'Lettura delle modifiche',
        crea: 'Creazione dei nuovi contenuti',
        scrivi: 'Salvataggio dei dati',
    };
    const MAX_RIGHE = 1000;
    const corpo = document.querySelector('#dci-import-tabella tbody');
    let conteggi, avvisi, mostrate, importazione = false;

    function azzera() {
        conteggi = {};
        avvisi = 0;
        mostrate = 0;
        corpo.replaceChildren();
        el('conteggi').replaceChildren();
        el('limite').hidden = true;
    }

    function nodo(tag, testo) {
        const n = document.createElement(tag);
        n.textContent = testo;
        return n;
    }

    function aggiungi(esito) {
        conteggi[esito.azione] = (conteggi[esito.azione] || 0) + 1;
        avvisi += esito.avvisi.length;
        if (esito.azione === 'invariato' && !esito.avvisi.length) return;
        if (++mostrate > MAX_RIGHE) {
            el('limite').hidden = false;
            el('limite').textContent = 'La tabella mostra le prime ' + MAX_RIGHE + ' righe. I conteggi comprendono tutto il file.';
            return;
        }

        const riga = document.createElement('tr');
        const titolo = document.createElement('td');
        if (esito.link) {
            const link = nodo('a', esito.titolo);
            link.href = esito.link;
            link.target = '_blank';
            titolo.append(link);
        } else {
            titolo.textContent = esito.titolo;
        }

        const dettagli = document.createElement('td');
        esito.avvisi.forEach((avviso) => {
            const p = document.createElement('p');
            p.append(nodo('strong', 'Attenzione: '), avviso);
            dettagli.append(p);
        });
        if (esito.modifiche.length) {
            const tendina = document.createElement('details');
            tendina.append(nodo('summary', 'Campi: ' + esito.modifiche.map((m) => m.campo).join(', ')));
            esito.modifiche.forEach((m) => {
                const p = document.createElement('p');
                p.append(nodo('strong', m.campo + ': '));
                if (m.da) p.append(nodo('del', m.da), ' ');
                p.append(nodo('ins', m.a || '(vuoto)'));
                tendina.append(p);
            });
            dettagli.append(tendina);
        }

        riga.append(nodo('td', esito.scheda), nodo('td', esito.riga), titolo, nodo('td', NOMI[esito.azione]), dettagli);
        corpo.append(riga);
        el('tabella').hidden = false;
    }

    async function elabora(fase, blocco) {
        const dati = new URLSearchParams({ action: 'dci_import_excel_blocco', _wpnonce: dciImport.nonce, token: dciImport.token, fase, blocco });
        if (el('sovrascrivi').checked) dati.set('sovrascrivi', '1');
        const risposta = await fetch(dciImport.url, { method: 'POST', body: dati });
        const json = await risposta.json().catch(() => null);
        if (!json || !json.success) throw new Error((json && json.data) || 'Il sito non ha risposto correttamente (codice ' + risposta.status + ').');
        return json.data;
    }

    // si ferma al primo errore e riprende dallo stesso blocco
    async function esegui(fase, da, fine) {
        el('riprova').hidden = true;
        const totale = parseInt(dciImport.blocchi, 10);
        for (let n = da; n < totale; n++) {
            el('stato').textContent = TESTI[fase] + '… ' + Math.round((n / totale) * 100) + '%';
            el('avanzamento').value = n / totale;
            let esiti;
            try {
                esiti = await elabora(fase, n);
            } catch (errore) {
                el('stato').textContent = 'Interrotto. ' + errore.message;
                el('riprova').hidden = false;
                el('riprova').onclick = () => esegui(fase, n, fine);
                return;
            }
            if (fase !== 'crea') esiti.forEach(aggiungi);
        }
        el('avanzamento').value = 1;
        fine();
    }

    function riepilogo() {
        Object.keys(NOMI).forEach((azione) => {
            if (conteggi[azione]) el('conteggi').append(nodo('li', NOMI[azione] + ': ' + conteggi[azione]));
        });
        if (avvisi) el('conteggi').append(nodo('li', 'Avvisi da controllare: ' + avvisi));
    }

    function anteprima() {
        azzera();
        el('conferma').hidden = true;
        el('sovrascrivi').disabled = true;
        esegui('anteprima', 0, () => {
            riepilogo();
            const daFare = (conteggi.nuovo || 0) + (conteggi.aggiornato || 0);
            el('stato').textContent = daFare ? 'Niente è stato ancora salvato. Controlla le modifiche e conferma.' : 'Nessuna modifica da salvare.';
            el('conflitti').hidden = !conteggi.conflitto && !el('sovrascrivi').checked;
            el('sovrascrivi').disabled = false;
            el('conferma').hidden = !daFare;
        });
    }

    el('sovrascrivi').addEventListener('change', anteprima);
    el('conferma').addEventListener('click', () => {
        importazione = true;
        el('conferma').hidden = true;
        el('conflitti').hidden = true;
        el('titolo').textContent = 'Importazione';
        azzera();
        esegui('crea', 0, () => esegui('scrivi', 0, () => {
            importazione = false;
            riepilogo();
            el('titolo').textContent = 'Importazione completata';
            el('stato').textContent = 'Per altre modifiche esporta di nuovo i contenuti: il file appena caricato non è più aggiornato.';
        }));
    });
    window.addEventListener('beforeunload', (evento) => {
        if (importazione) evento.preventDefault();
    });

    anteprima();
})();
