# ![developers.italia](https://avatars1.githubusercontent.com/u/15377824?s=36&v=4 "developers.italia") Design Enti Socio-Assistenziali Italia

## Introduzione

**Design Enti Socio-Assistenziali Italia** è il tema di WordPress per i siti degli Enti socio-assistenziali italiani. Rispetta le linee guida di design dell’Agenzia per l’Italia digitale rilasciate dal Team per la Trasformazione Digitale. Utilizza Bootstrap Italia. <strong>Questa è una versione derivata da Design Comuni Italia, un fork nel quale Robyone ha applicato modifiche migliorative e necessarie per adattare il tema alle peculiarità del tipo di Ente a cui si riferisce. Robyone si impegna a proporre i cambiamenti per applicarli al tema nazionale e si impegna ad allineare ai nuovi aggiornamenti la fork. Codice sorgente pubblicato con medesima licenza del repository nazionale su <a href="https://github.com/robyone-srl/design-esa-wordpress-theme">https://github.com/robyone-srl/design-esa-wordpress-theme</a></strong>.

## **Indice**
- [ Design Enti Socio-Assistenziali Italia](#-design-enti-socio-assistenziali-italia)
  - [Introduzione](#introduzione)
  - [**Indice**](#indice)
  - [**Un sito per gli Enti socio-assistenziali italiani**](#un-sito-per-gli-enti-socio-assistenziali-italiani)
    - [**Cos'è e cosa fa**](#cosè-e-cosa-fa)
    - [**Il modello architetturale**](#il-modello-architetturale)
    - [**Il tema Wordpress**](#il-tema-wordpress)
    - [**Le pagine del modello**](#le-pagine-del-modello)
    - [**Da dove iniziare**](#da-dove-iniziare)
    - [**Relazioni tra i contenuti**](#relazioni-tra-i-contenuti)
    - [**Personalizzazione**](#personalizzazione)
    - [**Servizi online e servizi esterni**](#servizi-online-e-servizi-esterni)
    - [**La community di riferimento**](#la-community-di-riferimento)
    - [**Domande frequenti**](#domande-frequenti)
    - [**Bootstrap Italia**](#bootstrap-italia)
  - [**Installazione e supporto**](#installazione-e-supporto)
    - [**Come scaricare il tema**](#come-scaricare-il-tema)
    - [Come inserire il tema all'interno di un'installazione WordPress](#come-inserire-il-tema-allinterno-di-uninstallazione-wordpress)
    - [Come creare lo zip del tema](#come-creare-lo-zip-del-tema)
    - [Aggiornamento libreria Bootstrap Italia](#aggiornamento-libreria-bootstrap-italia)
    - [Come abilitare il tema](#come-abilitare-il-tema)
    - [**Supporto tecnico ed editoriale**](#supporto-tecnico-ed-editoriale)
  - [Licenze software dei componenti di terze parti](#licenze-software-dei-componenti-di-terze-parti)
    - [Componenti distribuiti con i template](#componenti-distribuiti-con-i-template)
  - [Segnalazione bug](#segnalazione-bug)
  - [Come contribuire](#come-contribuire)

## **Un sito per gli Enti socio-assistenziali italiani**


### **Cos'è e cosa fa**

Vista l’attuale assenza di un modello nazionale rivolto alle Aziende pubbliche di servizi alla persona (APSP) e agli Istituti pubblici di assistenza e beneficienza (IPAB), sono state prese in considerazione e riadattate le risorse previste da Agenzia per l’Italia Digitale per i comuni - [modello Comuni](https://designers.italia.it/modello/comuni/) - perché considerato il tipo di Ente il più simile tra quelli a disposizione.

I cambiamenti apportati vanno sia a soddisfare i bisogni del contesto socio-assistenziale nel quale l’Ente opera, sia a permettere, in futuro, l’applicazione di aggiornamenti minori del tema nazionale su quello dell’ente senza dover sviluppare nuovamente il sito web.

Il tema Design Comuni Italia è un’applicazione di WordPress, il sistema di gestione di contenuti (CMS), che consente di creare un sito web comunale sulla base del , creato nell’ambito del progetto Designers Italia dal Dipartimento per la trasformazione digitale.

### **Il modello architetturale**

Il modello permette di creare siti internet per gli Enti socio-assistenziali che rispondono ai bisogni degli utenti, con interfacce e strutture informative semplici da usare e navigare.

Lo scopo del modello è fornire ai cittadini un chiaro punto di riferimento per trovare con facilità le informazioni di cui hanno bisogno. L’adozione del modello di sito permette di aderire più facilmente alle migliori pratiche di progettazione, fornendo allo stesso tempo ai cittadini un’esperienza coerente tra le varie amministrazioni.

L’adozione del modello di sito permette di aderire alle linee guida di design per i siti internet e i servizi digitali della Pubblica Amministrazione (PA), fornendo un’esperienza coerente tra le istituzioni e facilitandone l’uso per i cittadini che si spostano tra varie strutture.

La documentazione del modello di architettura è resa disponibile tramite il repository del tema Wordpress e viene aggiornata di pari passo con il tema.

### **Il tema Wordpress**

Il tema che applicato è una personalizzazione di WordPress, un sistema di gestione di contenuti (CMS) che consente di creare e mantenere con facilità siti web. L’utilizzo del tema permette di impostare automaticamente lo stile grafico del sito, i layout delle pagine e il menu di navigazione, velocizzando l’adozione tecnica del modello lasciando più tempo alla creazione dei contenuti sulle pagine.

Il tema fa uso di specifici tipi di contenuto (Content-type) ovvero delle entità che descrivono l’informazione. 

Inserendo i contenuti negli appositi campi predisposti, il tema comporrà automaticamente le diverse pagine del sito. Il compito dei redattori è quindi quello di curare i contenuti, senza doversi preoccupare di come verranno presentati a livello visivo sulle pagine.

### **Le pagine del modello**

Tramite il tema WordPress, è possibile creare automaticamente le seguenti pagine:

- _Homepage_, pagine di primo livello (_Amministrazione_, _Novità_, _Servizi_ e _Vivere l'Ente_), _Documenti e dati_ e pagina _Argomenti_ (pagina lista), tramite il menu Configurazione;

- le pagine foglia _Notizia_, _Scheda servizio_, _Evento_, _Luogo_, _Documento pubblico_, _Dataset_, _Unità organizzativa_, _Persona pubblica_, tramite le voci nella barra a sinistra.

### **Da dove iniziare**

Consigliamo di cominciare a creare i diversi contenuti in questo ordine:

- punti di contatto;
- persone pubbliche;
- luoghi;
- unita organizzative;

Una volta iniziato il lavoro sulle prime 4 tipologie di contenuto suggerite, si può continuare con:

- documenti pubblici;
- dataset;
- eventi;
- notizie;
- fasi;
- servizi;
- procedure ("Come fare per"), se abilitate in `Configurazione > Procedure`;

### **Importazione ed esportazione con Excel**

Punti di contatto, luoghi, unità organizzative, persone, incarichi e servizi si possono compilare in Excel, da `Strumenti del tema ESA > Importa Excel ESA`:

1. scaricare il modello vuoto, oppure esportare i contenuti attuali;
2. compilare o modificare il file senza rinominare schede e colonne. Le istruzioni sono nella prima scheda, le voci ammesse nella scheda "Elenchi";
3. caricare il file, controllare l'anteprima e confermare.

Da sapere:

- la colonna ID indica il contenuto da aggiornare: per i nuovi contenuti va lasciata vuota;
- le celle vuote non cancellano i dati del sito, per cancellarli si scrive `[svuota]`. Eliminare una riga non elimina il contenuto;
- i contenuti modificati nel sito dopo l'esportazione non vengono aggiornati, salvo scelta esplicita nell'anteprima;
- categorie e argomenti che non esistono vengono segnalati e non creati;
- immagini, allegati, documenti e fasi non sono compresi.

Le colonne si definiscono in `dci_excel_schede()`, nel file `inc/esporta-excel.php`.

### **Relazioni tra i contenuti**

I siti WordPress presentano una serie di tipologie di contenuto (content type) che sono in relazione tra loro. Ogni tipologia di contenuto viene creata attraverso una “scheda” nel backend di WordPress, che presenta i vari campi dove aggiungere i contenuti per creare la pagina.

Questa impostazione permette di combinare i vari elementi per la creazione delle pagine, così che i contenuti vengano creati soltanto una volta e poi riutilizzati, se necessario, in varie parti del sito. Una volta comprese le relazioni tra le tipologie di contenuti, sarà facile creare le pagine del sito.

Alcune relazioni tra tipologie di contenuti, sono:

- Unità Organizzative - Persone Pubbliche;
- Unità Organizzative - Luoghi;
- Eventi - Luoghi;
- Eventi - Persone Pubbliche;
- Eventi - Unità Organizzative.

Questo significa, ad esempio, che ogni pagina di un Evento può presentare una relazione con contenuti come i luoghi e le persone pubbliche.

**Attenzione!** Dal punto di vista pratico, è necessario che i contenuti che si vuole collegare vengano creati in un ordine preciso: prima i content type che fungono da contenuti di dettaglio e poi il content type contenitore (es. prima i punti di contatto, i luoghi e le persone e solo dopo l'unità organizzativa che li referenzia).

Per collegare tra loro diverse tipologie di contenuto, quindi:

1. crea la scheda o le schede dei contenuti di dettaglio;
2. crea la scheda del contenuto contenitore;
3. associa, tramite l’apposito campo, le schede contenuto di dettaglio alla scheda contenuto.

Per associare nuovi contenuti di dettaglio ad altri già esistenti:

1. crea la nuova scheda di contenuto di dettaglio;
2. entra nella scheda del contenuto contenitore e, tramite l’apposito campo, associa la scheda del contenuto di dettaglio.

### **Personalizzazione**

Nell’area di configurazione è possibile (e talvolta necessario) personalizzare alcuni caratteristiche del sito, come i contenuti da mostrare in evidenza o nella homepage.

L’area di configurazione è divisa in tab per le diverse aree del sito.

Cliccando su `Configurazione`, è possibile definire:

- **Configurazione Ente**: le impostazioni di base, come il nome, lo stemma, il link all'amministrazione afferente;
- **Dati fiscali e di contatto**: indirizzo, dati fiscali e di contatto che verranno riportati in modo particolare nel footer;
- **Grafica**: scheda per personalizzazione libreria bootstrap;
- **Avvisi di allerta**: messaggi di allerta o informazione prioritari e straordinari;
- **Home Page**: le sezioni della homepage, il loro ordine e i dati di ciascuna. Alcune sezioni, come Notizie ed Eventi, si possono aggiungere più volte. I siti tematici e i contenuti nella card di un argomento si scelgono nella pagina di modifica dell'argomento;
- **Socialmedia**: i link ai canali social, che compariranno nell'header e nel footer;
- **Footer**: i link alla privacy policy e alla media policy;
- **Amministrazione**: i contenuti in evidenza nella pagina Amministrazione;
- **Novità**: i contenuti e gli argomenti in evidenza nella pagina Novità;
- **Servizi**: i contenuti in evidenza nella pagina Servizi, la prenotazione degli appuntamenti, la richiesta di assistenza, le notifiche email e il report delle valutazioni;
- **Procedure**: abilita le procedure ("Come fare per") e definisce quelle in evidenza. Sono disabilitate in modo predefinito; alla prima abilitazione viene creata la pagina "Come fare per", da aggiungere al menu;
- **Documenti e Dati**: i contenuti, i siti tematici e gli argomenti in evidenza nella pagina Documenti e Dati;
- **Vivere l'Ente**: i contenuti in evidenza nella pagina Vivere l'Ente;
- **Luoghi**: configurazione della pagina Luoghi;
- **Eventi**: configurazione della pagina Eventi;
- **Argomenti**: gli argomenti in evidenza nella pagina Argomenti;
- **Link Utili**: i link utili che compaiono in homepage nella sezione di ricerca;
- **Ricerca**: i contenuti suggeriti nella pagina di ricerca globale.

È possibile personalizzare i colori del sito, tramite file CSS. Invece di modificare il file css originale del tema, si consiglia di creare un file CSS in sovrascrittura (esempio: comini-custom.css) che contiene la personalizzazione dei colori. In questo modo, le modifiche verranno mantenute nel tempo con gli aggiornamenti del tema.

### **Servizi online e servizi esterni**

Il tema gestisce direttamente nel sito le valutazioni, la prenotazione degli appuntamenti e la richiesta di assistenza. Da `Configurazione > Servizi` è possibile:

- gestire in amministrazione gli appuntamenti e le richieste di assistenza;
- indicare gli indirizzi che ricevono una email per ogni nuovo appuntamento o richiesta di assistenza, e inviare un riepilogo al cittadino;
- ricevere un report delle valutazioni giornaliero, settimanale o mensile.

Gli orari prenotabili si impostano nella scheda di ogni unità organizzativa. Per notifiche e report il sito deve poter inviare email.

I moduli sono protetti da un captcha interno, che non usa servizi esterni.

In alternativa è possibile collegare un servizio esterno. Per gli appuntamenti bastano i filtri descritti di seguito, da usare in un plugin. Per valutazione e richiesta di assistenza occorre modificare i file indicati di seguito, in uno di questi due modi:

- se vogliamo che i file siano minificati per un incremento delle performance del sito è necessario avviare un processo di build tramite `npm` dopo la modifica del file, come verrà descritto in seguito. Assicurarsi di aver installato [Node.js](https://nodejs.org/it/download/) almeno della versione 16.x e installato le dipendenze con il comando

```sh
npm install
```

successivamente occorre lanciare il comando per minificare e rendere disponibile il file

```sh
npm run build
```

- se non abbiamo modo di minificare il file (scelta sconsigliata) possiamo copiare e incollare i file da `assets-src` verso `assets` così come sono e modificarli.

**_Valutazione_**

Al termine del processo di valutazione viene creato un payload nel seguente formato:

```json
{
  "title": "Assistenza",
  "star": "2",
  "radioResponse": "Alcune indicazioni non erano chiare",
  "freeText": "Maggiori dettagli",
  "page": "http://api.wordpressesa.local:8080/servizi/assistenza/"
}
```

Il file da modificare per integrare un servizio esterno si trova all'interno della cartella del tema in:

- `assets-src > js > rating.js `.

**_Prenotazione appuntamento_**

Per collegare un servizio esterno non serve modificare il tema: un plugin può usare due filtri.

- `dci_appuntamenti_disponibili` fornisce gli orari liberi di un ufficio in un mese, al posto di quelli calcolati dal tema;
- `dci_prenota_appuntamento` riceve i dati della prenotazione prima del salvataggio nel sito e può rifiutarla.

```php
add_filter( 'dci_appuntamenti_disponibili', function ( $orari, $ufficio_id, $mese ) {
    // $mese è nel formato "2022-07"
    return mio_servizio_orari( $ufficio_id, $mese );
}, 10, 3 );

add_filter( 'dci_prenota_appuntamento', function ( $esito, $dati ) {
    if ( ! mio_servizio_prenota( $dati ) ) {
        // il messaggio viene mostrato all'utente
        return new WP_Error( 'non_riuscita', 'Prenotazione non riuscita. Riprova più tardi.' );
    }
    return $esito;
}, 10, 2 );
```

Il primo filtro restituisce un array PHP con questa struttura, qui mostrata in JSON:

```json
[
  {
    "startDate": "2022-07-04T09:00",
    "endDate": "2022-07-04T09:45"
  },
  {
    "startDate": "2022-07-04T09:45",
    "endDate": "2022-07-04T10:30"
  },
  {
    "startDate": "2022-07-05T09:45",
    "endDate": "2022-07-05T10:30"
  }
]
```

Il secondo filtro riceve in `$dati` un array con le chiavi `ufficio_id`, `inizio`, `fine`, `sede`, `servizio`, `nome`, `cognome`, `email` e `dettagli`.

**_Richiesta di assistenza_**

Al termine della richiesta assistenza viene creato un payload nel seguente formato:

```json
{
  "title": "ticket_2022-07-15T12:47:02.560Z",
  "nome": "Mario",
  "cognome": "Rossi",
  "email": "mario@rossi.it",
  "categoria_servizio": "2248",
  "servizio": "Pagamento multa",
  "dettagli": "test",
  "privacyChecked": "true"
}
```

Il file da modificare per integrare un servizio esterno si trova all'interno della cartella del tema in:

- `assets-src > js > assistenza.js `.

### **La community di riferimento**

Il modello proposto non fa parte di quelli direttamente forniti a livello nazionale.

Scopri i canali della community dove confrontarti sulle risorse disponibili:
- [Forum Italia](https://forum.italia.it/) - unisciti alla discussione sul design dei servizi digitali con gli esperti del settore;
- [Canale Slack](http://developersitalia.slack.com/) - dialoga e collabora in tempo reale con la community di Designers Italia;
- [GitHub](https://github.com/italia/design-comuni-wordpress-theme) - il repository GitHub del tema WordPress “Design Comuni Italia”.

### **Domande frequenti**

➔ **Chi gestisce il sito?**

L’uso del tema non impatta le modalità con cui viene abitualmente gestito il sito. è possibile personalizzare permessi e ruoli tramite il plugin Members

➔ **Non ho WordPress. Cosa devo fare?**

Puoi passare a [WordPress](https://it.wordpress.org/) in qualunque momento, oppure usare le [altre risorse per la creazione del sito comunale](https://designers.italia.it/modello/comuni/).

➔ **Quali sono i benefici dell’uso del tema WordPress?**

L’adozione del tema WordPress, pronto all’uso, ti permette di:

- usare configurazioni preimpostate, risparmiando tempo sugli aspetti più tecnici della creazione di un sito;
- dedicare più tempo alla cura dei contenuti e alla loro organizzazione, puntando sulla qualità.

**➔ Posso fare dei cambiamenti al sito?**

WordPress è un ambiente pensato per modificare con semplicità ogni aspetto del sito.

➔ **È consigliato fare cambiamenti al sito?**

Il tema WordPress copre già tutte le esigenze di base.

WordPress permette di aggiungere innumerevoli funzionalità, per far fronte alle esigneze dell'Ente. Quando si sviluppa una nuova funzionalità, ti invitiamo a condividerla tramite [GitHub](https://github.com/robyone-srl/design-esa-wordpress-theme/)

È sconsigliato apportare modifiche strutturali al sito, come modificare la classificazione delle informazioni o la struttura di navigazione. Modifiche di questo tipo possono impedire di beneficiare di evoluzioni future del prodotto, a cause di problematiche di aggiornamento del tema. Puoi segnalare necessità di questo tipo direttamente tramite i vari canali di contatto o issues. I feedback ricevuti verranno raccolti e considerati per le successive evoluzioni del modello.

### **Bootstrap Italia**

Design Enti Socio-Assistenziali Italia rispetta le nuove linee guida di design dell’Agenzia per l’Italia digitale rilasciare dal [**Team per la Trasformazione Digitale**](https://teamdigitale.governo.it/) e le caratteristiche per i servizi web della Pubblica Amministrazione contenute nel Piano triennale per l’informatica nella Pubblica Amministrazione.

Nel tema vengono integrate le componenti di [**Bootstrap Italia**](https://italia.github.io/bootstrap-italia/).

## **Installazione e supporto**

### **Come scaricare il tema**

Per scaricare il progetto esegui il seguente comando git:

- git clone https://github.com/robyone-srl/design-esa-wordpress-theme

Se già usi una vecchia versione del tema e vuoi aggiornarla, esegui il comando:

- git pull.

### Come inserire il tema all'interno di un'installazione WordPress

Una volta scaricato il repository, inserisci la cartella all'interno del progetto WordPress al seguente percorso:

- `wp-content > themes `.

> È raccomandata l'installazione del tema come _"child"_ in modo tale da poterlo aggiornare facilmente senza compromettere le personalizzazioni locali. [Vedi la guida ufficiale](https://developer.wordpress.org/themes/advanced-topics/child-themes/#1-create-a-child-theme-folder) su come installare un tema _"child"_.

Se il tema viene scaricato come file `.zip` puoi estrarre l'archivio e inserirlo allo stesso percorso oppure caricare direttamente il file `.zip` da backoffice al seguente percorso:

- `Aspetto > Temi > Aggiungi nuovo > Carica tema` (o apri la seguente url: {{host}}/wp-admin/theme-install.php).

### Come creare lo zip del tema

Per creare un file `.zip` da caricare in WordPress esegui il seguente comando nella cartella del progetto:

```
git archive --format=zip --prefix=design-esa-wordpress-theme/ -o ../design-esa-wordpress-theme.zip HEAD
```

Lo zip viene creato fuori dalla cartella del progetto, accanto a essa, e contiene solo i file dell'ultimo commit. Se esiste già, viene sovrascritto. Per una versione precisa sostituisci `HEAD` con il suo tag, ad esempio `v1.12.8.6`.

### Aggiornamento libreria Bootstrap Italia

Se si desidera aggiornare la libreria Bootstrap Italia è possibile lanciare il seguente comando nella folder di installazione del tema (è necessario avere installato una versione di node >= 14.18.0):

```node
 npm install
```

### Come abilitare il tema

Una volta inserita la cartella o caricato file `.zip`come descritto al punto precedente, apri il backoffice e naviga al seguente percorso:

- `Aspetto > Temi ` (o apri la seguente url: {{host}}/wp-admin/themes.php).

Abilita poi il tema **Design Enti Socio-Assistenziali Italia** cliccando sul bottone `Attiva`.

### **Supporto tecnico ed editoriale**

Suggeriamo di iscriversi al canale Slack di Developers Italia per confrontarsi e migliorare i temi nazionali.

---

## Licenze software dei componenti di terze parti

### Componenti distribuiti con i template

Di seguito elencati i componenti distribuiti con il tema WordPress:

- [CMB2](https://github.com/CMB2/CMB2) © Justin Sternberg, licenza GNU GPL v3.0;
- [CMB2-conditional-logic](https://github.com/awran5/CMB2-conditional-logic/) © Ahmed Khalil, licenza GNU GPL v2.0;
- [CMB2-field-Leaflet-Geocoder](https://github.com/villeristi/CMB2-field-Leaflet-Geocoder) © Ville Ristimäki, licenza MIT;
- [cmb-field-select2](https://github.com/mustardBees/cmb-field-select2) © Phil Wylie, licenza GNU GPL v3.0;
- [cmb2-attached-posts](https://github.com/CMB2/cmb2-attached-posts) © Justin Sternberg, licenza GNU GPL v3.0;
- [cmb2-field-type-font-awesome](https://github.com/serkanalgur/cmb2-field-faiconselect) © Serkan Algur, licenza GNU GPL v3.0;
- [TGM-Plugin-Activation](https://github.com/TGMPA/TGM-Plugin-Activation) © Gary Jones, licenza GNU GPL v2.0;
- [Parsedown](http://parsedown.org) © Aidan Woods, licenza MIT;
- [SimpleXLSX](https://github.com/shuchkin/simplexlsx) © Sergey Shuchkin, licenza MIT;

## Segnalazione bug

Vuoi segnalare un bug o fare una richiesta?

Prima di tutto assicurati che sia un problema relativo al tema WordPress e non a plugin installati o impostazioni del CMS, poi dai un'occhiata a come creare una [issue](https://github.com/italia/bootstrap-italia/blob/master/CONTRIBUTING.md#creare-una-issue) ed infine, se lo ritieni necessario, apri la issue [in questo repository](https://github.com/robyone-srl/design-esa-wordpress-theme/issues).

## Come contribuire

Vorresti dare una mano contribuendo allo sviluppo del tema?

Se non l'hai già fatto, inizia spendendo qualche minuto per approfondire la tua conoscenza sull'architettura proposta.

A questo punto, è necessario scaricare una copia in locale del tema tramite il comando `git fork https://github.com/robyone-srl/design-esa-wordpress-theme.git` da terminale o cliccando sul pulsante Fork <br>
![fork](https://user-images.githubusercontent.com/69706/188419656-21fa5b0e-c52a-4168-a1d1-8ea9a149da6a.png)

Una volta terminate le modifiche, è necessario aprire una _pull request_ per sottoporle alla revisione del team. 

---

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published
by the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program. If not, see <http://www.gnu.org/licenses/>
