// Builds docs/2026-12/CHECKLIST_MOUNIR_DMC_2026-12.docx (French client checklist).
// Usage: node build_checklist.js <logo.png> <out.docx>
const fs = require('fs');
const {
  Document, Packer, Paragraph, TextRun, ImageRun, Header, Footer, AlignmentType,
  HeadingLevel, LevelFormat, Table, TableRow, TableCell, WidthType, ShadingType,
  BorderStyle, PageNumber, ExternalHyperlink,
} = require('docx');

const [logoPath, outPath] = process.argv.slice(2);
const logo = fs.readFileSync(logoPath);
const BLUE = '0B76C5';
const FONT = 'Arial';

const nb = (x) => x.replace(/« /g, '«\u00A0').replace(/ »/g, '\u00A0»').replace(/ ([:;?!])/g, '\u00A0$1');
const t = (text, o = {}) => new TextRun({ text: nb(text), font: FONT, size: 22, ...o });
const p = (runs, o = {}) => new Paragraph({ children: Array.isArray(runs) ? runs : [t(runs)], spacing: { after: 100 }, ...o });
const h1 = (text) => new Paragraph({ heading: HeadingLevel.HEADING_1, children: [new TextRun({ text, font: FONT })] });
const link = (url, label) => new ExternalHyperlink({ link: url, children: [t(label || url, { color: BLUE, underline: {} })] });
const box = (runs, keepNext = false) => new Paragraph({
  numbering: { reference: 'check', level: 0 }, spacing: { after: 80 }, keepNext, keepLines: true,
  children: Array.isArray(runs) ? runs : [t(runs)],
});
const bullet = (runs) => new Paragraph({
  numbering: { reference: 'dash', level: 0 }, spacing: { after: 60 },
  children: Array.isArray(runs) ? runs : [t(runs)],
});
const note = (text) => p([t('→ ', { bold: true, color: BLUE }), t(text, { color: '444444' })], { spacing: { before: 60, after: 160 }, keepLines: true });

// "Qui fait quoi" table
const W = [2600, 1500, 2700, 2226];
const border = { style: BorderStyle.SINGLE, size: 4, color: 'BFBFBF' };
const borders = { top: border, bottom: border, left: border, right: border };
const cell = (text, i, head) => new TableCell({
  width: { size: W[i], type: WidthType.DXA }, borders,
  margins: { top: 80, bottom: 80, left: 100, right: 100 },
  shading: head ? { fill: 'E8F1FA', type: ShadingType.CLEAR, color: 'auto' } : undefined,
  children: [new Paragraph({ children: [t(text, { bold: !!head, size: 20 })] })],
});
const rows = [
  ['Tâche', 'Votre compte', 'Information de l\'entreprise', 'CodeSommet'],
  ['1. Search Console', 'Fait', '—', 'Analyse et suivi des positions'],
  ['2. Fiche Google', 'Oui', 'Téléphone, adresse, photos', 'Textes, services, suivi'],
  ['3. Annuaire Visit Marrakech MICE', 'Non (contact CRT)', 'Agrément, RC / ICE, contacts', 'Présentation FR / EN'],
  ['4. Tripadvisor', 'Oui', 'Photos', 'Texte de description'],
  ['5. Informations et références', 'Non', 'Oui', 'Intégration sur les pages EN + FR'],
];
const table = new Table({
  width: { size: W.reduce((a, b) => a + b), type: WidthType.DXA }, columnWidths: W,
  rows: rows.map((r, ri) => new TableRow({ tableHeader: ri === 0, children: r.map((c, i) => cell(c, i, ri === 0)) })),
});

const children = [
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 200 },
    children: [new ImageRun({ type: 'png', data: logo, transformation: { width: 203, height: 100 } })] }),
  new Paragraph({ heading: HeadingLevel.TITLE, alignment: AlignmentType.CENTER,
    children: [new TextRun({ text: 'Morocco Quest — DMC Marrakech', font: FONT })] }),
  p([t('Prochaines étapes à réaliser de votre côté', { size: 26, color: '444444' })], { alignment: AlignmentType.CENTER }),
  p([t('Préparé par CodeSommet · 10 décembre 2026', { size: 20, color: '666666' })], { alignment: AlignmentType.CENTER, spacing: { after: 300 } }),

  p('Les pages DMC Marrakech (anglais et français) sont en ligne et la page française reçoit déjà ses premiers clics depuis Google. L\'étape suivante consiste à renforcer la présence de Morocco Quest DMC en dehors du site : fiche Google, annuaires professionnels et avis clients. Ces actions demandent votre accès à certains comptes ou des informations sur l\'entreprise. CodeSommet s\'occupe du reste dès réception.'),
  p([t('Ordre conseillé : 2 → 3 → 4 → 5.', { bold: true })], { spacing: { after: 200 } }),

  h1('1. Google Search Console — fait'),
  p('L\'accès a été ajouté le 10 décembre. Merci ! Nous suivons désormais directement les recherches, les clics et la position des pages DMC. Premier résultat : sur « dmc marrakech », la page française est déjà en 2e page de Google au Maroc (position moyenne 16) et a reçu ses 4 premiers clics.'),

  h1('2. Fiche Google « Morocco Quest DMC »'),
  p('La fiche Google « Morocco Quest DMC » existe déjà et apparaît dans la carte Google pour certaines recherches « dmc marrakech » au Maroc. C\'est l\'action la plus utile maintenant. Elle est gérée par un compte Google qui n\'est pas celui de CodeSommet. Il ne faut pas créer une deuxième fiche : Google supprime les doublons.'),
  box([t('Retrouver le compte qui gère la fiche : se connecter à '), link('https://business.google.com'), t(' avec vos adresses Google habituelles.')]),
  box('Si aucun de vos comptes ne la gère : sur la fiche, cliquer sur « Vous êtes le propriétaire de cet établissement ? » et demander l\'accès. Le propriétaire actuel reçoit la demande ; sans réponse, Google propose ensuite de valider la fiche à votre nom.'),
  box('Téléphone : la fiche affiche +49 179 1690714 et le site +212 654 069 718. Choisir un seul numéro et l\'utiliser partout (fiche, site, Tripadvisor).'),
  box('Adresse : la fiche indique « appt 13, Al Bakouri, Rue Khalid Ibn El Oualid, Imm 7 » et le site « Khalid Ibn Al Walid Street, Gueliz ». Nous confirmer la version exacte pour l\'aligner sur le site.'),
  box([t('Lien « Site web » de la fiche : le diriger vers '), link('https://morocco-quest.com/dmc-marrakech', 'morocco-quest.com/dmc-marrakech'), t(' (la page DMC) plutôt que vers l\'accueil.')]),
  box('Catégorie principale : Agence de voyages. Catégories secondaires (par exemple Organisateur d\'événements, Tour-opérateur) uniquement si elles correspondent à votre activité.'),
  box('Services : DMC / agence réceptive, séminaires, voyages incentive, team building, transferts, circuits privés.'),
  box('Photos réelles : bureau, équipe, groupes, événements (au moins 10).'),
  box('Avis : la fiche a 3 avis. Demander un avis aux clients professionnels et aux groupes récents (uniquement des avis authentiques) et répondre à chaque avis de façon courte et professionnelle.'),
  box('Rappel des règles Google : le nom de la fiche est celui utilisé réellement par l\'entreprise, et l\'adresse doit être un bureau où des clients peuvent être reçus aux horaires indiqués.'),
  box('Optionnel : donner à CodeSommet un accès « Gestionnaire » pour les mises à jour.', true),
  note('Nécessite le compte Google qui gère la fiche et les informations de l\'entreprise.'),

  h1('3. Annuaire MICE de Visit Marrakech'),
  p([t('La page des agences réceptives du Conseil Régional du Tourisme est l\'un des premiers résultats Google pour « dmc marrakech » : '),
    link('https://mice.visitmarrakech.com/se-reunir/les-agences-receptives-dmc/', 'mice.visitmarrakech.com'), t('. Y figurer donne une visibilité directe auprès des organisateurs d\'événements.')]),
  box('Contacter le Conseil Régional du Tourisme de Marrakech pour connaître les conditions d\'inscription et les documents demandés.'),
  box('Préparer : agrément d\'agence de voyages, raison sociale, RC / ICE, adresse, contact professionnel, logo.', true),
  note('Nécessite les documents officiels de l\'entreprise. CodeSommet rédige la présentation courte en français et en anglais.'),

  h1('4. Tripadvisor'),
  p('Des fiches Tripadvisor d\'agences DMC apparaissent en première page de Google pour « dmc marrakech » et « morocco dmc ». Votre fiche « Morocco Quest Dmc » peut profiter de la même visibilité.'),
  box('Se connecter au Management Center de la fiche « Morocco Quest Dmc ».'),
  box('Ajouter à la description les services DMC, MICE et incentives (en gardant le nom officiel de la fiche).'),
  box('Ajouter des photos de groupes et d\'événements, ainsi que le lien vers la page DMC.'),
  box('Inviter les clients de groupes à laisser un avis.'),
  box('Une autre société au nom proche (moroccoquest.com) apparaît aussi sur Google. Pour être bien identifié, utiliser partout le même nom « Morocco Quest DMC », le même logo, le même téléphone et le lien morocco-quest.com.', true),
  note('Nécessite votre compte Tripadvisor.'),

  h1('5. Informations et références de l\'entreprise'),
  p('Ces éléments renforcent la confiance des agences et des organisateurs. Rien n\'est publié sans votre validation, et seules des informations exactes sont utilisées.'),
  box('Numéro d\'agrément d\'agence de voyages et raison sociale exacte.'),
  box('Adhésions professionnelles (associations, réseaux DMC, CRT…) avec justificatif.'),
  box('2 à 3 études de cas : type de client (le nom seulement avec son accord), nombre de participants, dates, programme organisé, photos si possible.'),
  box('Un contact professionnel nommé : nom, fonction, photo, e-mail ou WhatsApp direct.'),
  box('Photos originales d\'événements et confirmation des droits d\'utilisation des images actuelles.'),
  box('Témoignages clients avec nom ou société et accord écrit.'),
  box('Validation des réponses de la FAQ (conditions de paiement, confidentialité des clients) et accord des guides présentés sur la page.'),
  box('Confirmation des mentions affichées sur le site : « agence agréée » (accueil), bloc « récompenses » (À propos), témoignages des pages DMC.', true),
  note('Nécessite les informations et documents de l\'entreprise.'),

  h1('Qui fait quoi'),
  table,
  p('', { spacing: { after: 120 } }),
  p('Pour toute question, CodeSommet reste disponible pour vous accompagner à chaque étape.'),
];

const doc = new Document({
  creator: 'CodeSommet',
  title: 'Morocco Quest — DMC Marrakech — prochaines étapes',
  styles: {
    default: { document: { run: { font: FONT, size: 22 } } },
    paragraphStyles: [
      { id: 'Title', name: 'Title', basedOn: 'Normal', next: 'Normal', run: { font: FONT, size: 40, bold: true, color: BLUE }, paragraph: { spacing: { before: 0, after: 120 }, keepNext: true } },
      { id: 'Heading1', name: 'Heading 1', basedOn: 'Normal', next: 'Normal', quickFormat: true, run: { font: FONT, size: 28, bold: true, color: BLUE }, paragraph: { spacing: { before: 280, after: 120 }, keepNext: true, outlineLevel: 0 } },
    ],
  },
  numbering: { config: [
    { reference: 'check', levels: [{ level: 0, format: LevelFormat.BULLET, text: '☐', alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 440, hanging: 340 } }, run: { font: 'Segoe UI Symbol' } } }] },
    { reference: 'dash', levels: [{ level: 0, format: LevelFormat.BULLET, text: '–', alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 880, hanging: 300 } } } }] },
  ] },
  sections: [{
    properties: { page: { margin: { top: 1300, bottom: 1100, left: 1440, right: 1440 } } },
    headers: { default: new Header({ children: [new Paragraph({ alignment: AlignmentType.RIGHT,
      children: [new ImageRun({ type: 'png', data: logo, transformation: { width: 81, height: 40 } })] })] }) },
    footers: { default: new Footer({ children: [new Paragraph({ alignment: AlignmentType.CENTER,
      children: [t('CodeSommet · Morocco Quest · page ', { size: 16, color: '888888' }), new TextRun({ children: [PageNumber.CURRENT], font: FONT, size: 16, color: '888888' })] })] }) },
    children,
  }],
});

Packer.toBuffer(doc).then((b) => { fs.writeFileSync(outPath, b); console.log('written', outPath); });
