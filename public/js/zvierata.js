// Zadanie 8 – filtrovanie a triedenie zvierat na stránke Zvieratá (bez knižníc)

// Trieda, ktorá sa stará o zoznam kariet zvierat
class AnimalList {
    // načíta karty a prvky panela filtrov zo stránky
    constructor(list) {
        this.list = list;
        this.cards = Array.from(list.querySelectorAll('.karta'));
        this.search = document.getElementById('hladat');
        this.species = document.getElementById('druh');
        this.sort = document.getElementById('triedit');
        this.counter = document.getElementById('pocet');
        this.empty = document.getElementById('ziadne');
    }

    // naplní výber druhov podľa druhov, ktoré sú na kartách
    fillSpecies() {
        const all = this.cards.map(card => card.dataset.species);
        const unique = [...new Set(all)].sort(compareText);
        for (const species of unique) {
            const option = document.createElement('option');
            option.value = species;
            option.textContent = species;
            this.species.appendChild(option);
        }
    }

    // pripojí udalosti – pri písaní alebo zmene výberu sa zoznam hneď prekreslí
    bindEvents() {
        this.search.addEventListener('input', () => this.update());
        this.species.addEventListener('change', () => this.update());
        this.sort.addEventListener('change', () => this.update());
        document.getElementById('zrusit').addEventListener('click', () => this.reset());
    }

    // zistí, či karta vyhovuje hľadanému textu a zvolenému druhu
    matches(card) {
        const text = this.search.value.trim().toLowerCase();
        const where = (card.dataset.name + ' ' + card.dataset.location).toLowerCase();
        const speciesOk = this.species.value === '' || card.dataset.species === this.species.value;
        return where.includes(text) && speciesOk;
    }

    // usporiada karty podľa zvoleného triedenia
    sortCards(cards) {
        if (this.sort.value === 'vek-od') {
            return cards.sort((a, b) => a.dataset.age - b.dataset.age);
        }
        if (this.sort.value === 'vek-do') {
            return cards.sort((a, b) => b.dataset.age - a.dataset.age);
        }
        return cards.sort((a, b) => compareText(a.dataset.name, b.dataset.name));
    }

    // skryje nevyhovujúce karty, zoradí ostatné a vypíše počet
    update() {
        const visible = this.sortCards(this.cards.filter(card => this.matches(card)));
        for (const card of this.cards) {
            card.style.display = visible.includes(card) ? '' : 'none';
        }
        visible.forEach(card => this.list.appendChild(card));
        this.counter.textContent = 'Zobrazené: ' + visible.length + ' z ' + this.cards.length;
        this.empty.hidden = visible.length > 0;
    }

    // vráti filtre do pôvodného stavu
    reset() {
        this.search.value = '';
        this.species.value = '';
        this.sort.value = 'meno';
        this.update();
    }
}

// porovná dva texty podľa slovenskej abecedy (č, š, ž...)
function compareText(a, b) {
    return a.localeCompare(b, 'sk');
}

// po načítaní stránky spustí filtrovanie, ale len na stránke so zoznamom zvierat
document.addEventListener('DOMContentLoaded', () => {
    const list = document.getElementById('zoznam-zvierat');
    if (list === null) return;
    const animalList = new AnimalList(list);
    animalList.fillSpecies();
    animalList.bindEvents();
    animalList.update();
});
