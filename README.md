# Tema di default per le riviste AlmaDL Journals

Tema child del tema di default, applica alcuni correttivi e personalizzazioni.

## Modifiche

- additionalHomeContents in alto (posizione di default in OJS2)
- resa (o strip quando opportuno) degli HTML nei titoli
  - manca fix in How to cite: da gestire via plugin;
  - manca fix in embedded metadata + feed (non via tema);
- authorBio sotto a nome autore e js per gestire espansione
- stile:
  - testata se immagine
  - rimozione bordi verticali dalle varie cornici
  - icone aggiuntive (cfr appunti k)
  - ottimizzazione copertine (dimensione e cornice)
  - spaziature e revisione dimensione font

## ToDo

- stile:
  - bg-shade dovrebbe essere usato solo per le ancore, non per background in footer e in menu (altro colore più chiaro, basato su bg-shade)
  - footer generale (su html predefinito)
  - editorial team (su html predefinito)
  - policies con TOC (su html predefinito)
  - è possibile migliorare la visuale ad alte risoluzioni?
  - stile testata (padding!) se testuale
- sistemazioni backend:
  - esposizione ruolo per nascondere funzioni
  - background logo
- valutare se inserire font in opzioni
- classi dove mancano (navbar)
- ~~bottoni condivisione social~~ (via plugin)
