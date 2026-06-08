# -*- coding: utf-8 -*-
"""
Generator raport stagiu de practică P.08.O.004 — Anexa 1 CEITI.

Format conform cerințelor:
- A4, margini: stânga 30mm, sus/jos 20mm, dreapta 10mm
- Titluri: Times New Roman 14, Bold, Centrat
- Corp text: Times New Roman 12, justify, 1.5 lines
- Cod sursă: Courier New 10, left, 1.0 lines
- Numerotare pagini jos centrat
- Cuprins generat automat (în Word: F9 pentru actualizare)
"""

from docx import Document
from docx.shared import Pt, Cm, RGBColor, Mm
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_LINE_SPACING
from docx.enum.section import WD_SECTION
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
import os

OUTPUT_PATH = r"C:\Users\Hacker\Desktop\Practica\raport\Raport-stagiu-practica.docx"
ELEV = "Liviu Stroiu"
GRUPA = "AAW-22"  # placeholder - student to fill
ANUL = "IV"
AN_STUDIU = "2025 – 2026"

# ============================================================================
# Helper-i de formatare
# ============================================================================

def setup_document():
    doc = Document()
    # Margini conform cerințelor
    for s in doc.sections:
        s.page_height = Mm(297)
        s.page_width = Mm(210)
        s.top_margin = Mm(20)
        s.bottom_margin = Mm(20)
        s.left_margin = Mm(30)
        s.right_margin = Mm(10)
    # Stiluri default
    style = doc.styles['Normal']
    style.font.name = 'Times New Roman'
    style.font.size = Pt(12)
    return doc

def style_para(p, font='Times New Roman', size=12, bold=False, italic=False,
               align='justify', spacing=1.5, color=None):
    aligns = {'left': WD_ALIGN_PARAGRAPH.LEFT, 'center': WD_ALIGN_PARAGRAPH.CENTER,
              'right': WD_ALIGN_PARAGRAPH.RIGHT, 'justify': WD_ALIGN_PARAGRAPH.JUSTIFY}
    p.alignment = aligns.get(align, WD_ALIGN_PARAGRAPH.JUSTIFY)
    pf = p.paragraph_format
    pf.line_spacing = spacing
    pf.space_after = Pt(0)
    for run in p.runs:
        run.font.name = font
        run.font.size = Pt(size)
        run.font.bold = bold
        run.font.italic = italic
        if color:
            run.font.color.rgb = color
        # Asigură font-ul și pentru caracterele estice
        rPr = run._element.get_or_add_rPr()
        rFonts = rPr.find(qn('w:rFonts'))
        if rFonts is None:
            rFonts = OxmlElement('w:rFonts')
            rPr.append(rFonts)
        rFonts.set(qn('w:ascii'), font)
        rFonts.set(qn('w:hAnsi'), font)
        rFonts.set(qn('w:cs'), font)
    return p

def add_title(doc, text):
    """Titlu de secțiune - TNR 14 Bold Centrat. Marcat ca Heading 1 pt cuprins."""
    p = doc.add_paragraph(text, style='Heading 1')
    style_para(p, size=14, bold=True, align='center', spacing=1.5)
    p.paragraph_format.space_before = Pt(12)
    p.paragraph_format.space_after = Pt(12)
    return p

def add_subtitle(doc, text):
    """Sub-titlu - TNR 12 Bold Centrat. Marcat ca Heading 2."""
    p = doc.add_paragraph(text, style='Heading 2')
    style_para(p, size=12, bold=True, align='left', spacing=1.5)
    p.paragraph_format.space_before = Pt(10)
    p.paragraph_format.space_after = Pt(6)
    return p

def add_para(doc, text, bold=False, italic=False, align='justify', indent=True):
    p = doc.add_paragraph(text)
    style_para(p, size=12, bold=bold, italic=italic, align=align, spacing=1.5)
    if indent:
        p.paragraph_format.first_line_indent = Cm(1.25)
    return p

def add_bullet(doc, text):
    p = doc.add_paragraph(text, style='List Bullet')
    style_para(p, size=12, align='justify', spacing=1.5)
    return p

def add_code(doc, code_text):
    """Cod sursă - Courier New 10, left, 1.0 lines."""
    p = doc.add_paragraph()
    pf = p.paragraph_format
    pf.line_spacing = 1.0
    pf.space_after = Pt(0)
    pf.left_indent = Cm(0.5)
    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
    run = p.add_run(code_text)
    run.font.name = 'Courier New'
    run.font.size = Pt(10)
    rPr = run._element.get_or_add_rPr()
    rFonts = rPr.find(qn('w:rFonts'))
    if rFonts is None:
        rFonts = OxmlElement('w:rFonts')
        rPr.append(rFonts)
    rFonts.set(qn('w:ascii'), 'Courier New')
    rFonts.set(qn('w:hAnsi'), 'Courier New')
    rFonts.set(qn('w:cs'), 'Courier New')
    return p

def add_image_with_caption(doc, image_path, caption, width_cm=14):
    """Imagine cu titlu sub, centrat, numerotat."""
    if image_path and os.path.exists(image_path):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        run = p.add_run()
        run.add_picture(image_path, width=Cm(width_cm))
    cap = doc.add_paragraph(caption)
    style_para(cap, size=11, italic=True, align='center', spacing=1.0)
    cap.paragraph_format.space_after = Pt(12)
    return cap

def add_page_break(doc):
    doc.add_page_break()

def add_toc(doc):
    """Inserează un câmp TOC — în Word user-ul apasă F9 pentru actualizare."""
    p = doc.add_paragraph()
    run = p.add_run()
    fldChar = OxmlElement('w:fldChar')
    fldChar.set(qn('w:fldCharType'), 'begin')
    instrText = OxmlElement('w:instrText')
    instrText.set(qn('xml:space'), 'preserve')
    instrText.text = 'TOC \\o "1-3" \\h \\z \\u'
    fldChar2 = OxmlElement('w:fldChar')
    fldChar2.set(qn('w:fldCharType'), 'separate')
    fldChar3 = OxmlElement('w:t')
    fldChar3.text = "Pentru cuprins, click dreapta → Update Field (sau F9)."
    fldChar4 = OxmlElement('w:fldChar')
    fldChar4.set(qn('w:fldCharType'), 'end')
    r_element = run._r
    r_element.append(fldChar)
    r_element.append(instrText)
    r_element.append(fldChar2)
    r_element.append(fldChar3)
    r_element.append(fldChar4)

def add_page_numbers(doc):
    """Numerotare pagini jos centrat."""
    section = doc.sections[0]
    footer = section.footer
    p = footer.paragraphs[0] if footer.paragraphs else footer.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run()
    fldChar1 = OxmlElement('w:fldChar')
    fldChar1.set(qn('w:fldCharType'), 'begin')
    instrText = OxmlElement('w:instrText')
    instrText.text = 'PAGE'
    fldChar2 = OxmlElement('w:fldChar')
    fldChar2.set(qn('w:fldCharType'), 'end')
    run._r.append(fldChar1)
    run._r.append(instrText)
    run._r.append(fldChar2)

# ============================================================================
# Construire document
# ============================================================================

doc = setup_document()

# ============= FOAIA DE TITLU =============

p = doc.add_paragraph("Ministerul Educației și Cercetării al Republicii Moldova")
style_para(p, size=12, bold=True, align='center', spacing=1.5)
p = doc.add_paragraph("Centrul de Excelență în Informatică și Tehnologii Informaționale")
style_para(p, size=12, bold=True, align='center', spacing=1.5)
doc.add_paragraph()
doc.add_paragraph()

p = doc.add_paragraph(f"Specialitatea: 61210 Administrarea aplicațiilor web")
style_para(p, size=12, align='center', spacing=1.5)
p = doc.add_paragraph(f"Calificarea: Tehnician de site-uri web")
style_para(p, size=12, align='center', spacing=1.5)
doc.add_paragraph()
doc.add_paragraph()
doc.add_paragraph()
doc.add_paragraph()

p = doc.add_paragraph("RAPORT")
style_para(p, size=24, bold=True, align='center', spacing=1.5)
p = doc.add_paragraph("privind stagiul de practică")
style_para(p, size=14, align='center', spacing=1.5)
p = doc.add_paragraph("P.08.O.004 — Practica ce anticipează probele de absolvire")
style_para(p, size=14, italic=True, align='center', spacing=1.5)
doc.add_paragraph()
doc.add_paragraph()

p = doc.add_paragraph("Tema:")
style_para(p, size=12, bold=True, align='center', spacing=1.5)
p = doc.add_paragraph("«Site web pentru compania INFINITY DOORS — magazin online de uși de interior»")
style_para(p, size=14, bold=True, italic=True, align='center', spacing=1.5)
doc.add_paragraph()
doc.add_paragraph()
doc.add_paragraph()
doc.add_paragraph()

t = doc.add_table(rows=4, cols=2)
t.autofit = True
labels = [
    (f"Elaborat de elevul:", f"{ELEV}, gr. {GRUPA}, anul {ANUL}"),
    (f"Conducătorul stagiului din partea instituției:", "___________________________"),
    (f"Conducătorul stagiului din partea unității economice:", "___________________________"),
    (f"Anul de studii:", AN_STUDIU),
]
for i, (k, v) in enumerate(labels):
    cell_l = t.rows[i].cells[0]
    cell_r = t.rows[i].cells[1]
    p = cell_l.paragraphs[0]
    p.add_run(k)
    style_para(p, size=12, bold=True, align='left', spacing=1.5)
    p = cell_r.paragraphs[0]
    p.add_run(v)
    style_para(p, size=12, align='left', spacing=1.5)

doc.add_paragraph()
doc.add_paragraph()

p = doc.add_paragraph("Chișinău, 2026")
style_para(p, size=12, bold=True, align='center', spacing=1.5)

add_page_break(doc)

# ============= CUPRINS =============
add_title(doc, "CUPRINS")
add_toc(doc)
add_page_break(doc)

# ============= 1. DESCRIEREA UNITĂȚII ECONOMICE =============
add_title(doc, "1. DESCRIEREA UNITĂȚII ECONOMICE")

add_para(doc,
    "Stagiul de practică ce anticipează probele de absolvire s-a desfășurat la compania "
    "INFINITY DOORS din orașul Cahul, întreprindere specializată în comercializarea ușilor "
    "de interior și ușilor de intrare metalice. Compania distribuie produsele brand-ului "
    "BESTDOORS și accesorii de la producători de încredere precum KEDR și Morelli, oferind "
    "clienților din sudul Republicii Moldova soluții complete de amenajare interioară.")

add_para(doc,
    "Compania operează două showroom-uri în orașul Cahul, situate pe străzile 31 August nr. 8 "
    "și Alexei Mateevici nr. 10A, unde clienții pot vedea direct modelele de uși disponibile, "
    "consulta specialiștii și plasa comenzi. Programul de funcționare este de luni până "
    "vineri între orele 09:00 și 18:00, sâmbătă între 10:00 și 16:00.")

add_para(doc, "Date de contact ale unității economice:")
add_bullet(doc, "Denumire: INFINITY DOORS")
add_bullet(doc, "Sediu 1: or. Cahul, str. 31 August 8")
add_bullet(doc, "Sediu 2: or. Cahul, str. Alexei Mateevici 10A")
add_bullet(doc, "Telefon principal (Viber): +373 69 880 418")
add_bullet(doc, "Telefon secundar: +373 79 880 419")
add_bullet(doc, "Email: infinitycahul@gmail.com")
add_bullet(doc, "Pagina Facebook: facebook.com/groups/infinitycahul")
add_bullet(doc, "Slogan: «Idei la infinit!!!»")

add_para(doc,
    "Activitatea principală a companiei o constituie distribuția cu amănuntul a ușilor de "
    "interior din diverse colecții (Paint vopsite, Vinil, PVC/Eco-shpon, ECO-TEX, CPL, "
    "lucioase Glanez, Soft Touch, uși invizibile DANAPRIS), a ușilor metalice de intrare "
    "(modele MIAMI, MALDIVES, CORFU, BALI, DUBAI, IBIZA, ANTALYA, SHARM, NICE, SICILIA) "
    "și a accesoriilor pentru uși (mânere, broaște magnetice, cilindri, balamale).")

add_para(doc,
    "Pe parcursul stagiului, sub coordonarea conducătorului de practică, am avut acces la "
    "documentația tehnică a produselor (cataloage de prețuri BESTDOORS, fișe tehnice "
    "fabricant), la materialele de identitate vizuală a companiei (logo, carte de vizită, "
    "carduri de prezentare) și am beneficiat de consultanță privind cerințele funcționale "
    "ale unui magazin online destinat acestei nișe de produse.")

add_page_break(doc)

# ============= 2. CONȚINUTUL ACTIVITĂȚILOR ȘI SARCINILOR DE LUCRU =============
add_title(doc, "2. CONȚINUTUL ACTIVITĂȚILOR ȘI SARCINILOR DE LUCRU")

# 2.1 Plan dezvoltare
add_subtitle(doc, "2.1 Planul de dezvoltare a site-ului web")

add_para(doc,
    "Planul de dezvoltare a site-ului web pentru compania Infinity Doors a fost structurat "
    "pe activitățile (AS) prevăzute în curriculumul stagiului P.08.O.004, repartizate pe "
    "cele 8 săptămâni ale practicii (300 ore total). Etapele majore au fost:")

add_bullet(doc, "AS1 — Studiul unității economice (8 ore): identificarea profilului companiei, a produselor și a cerințelor pentru site.")
add_bullet(doc, "AS2-AS6 — Planificarea (40 ore): definirea obiectivelor primare ale site-ului, structurii generale, elementelor de conținut, schițelor și selectarea instrumentelor de dezvoltare.")
add_bullet(doc, "AS7-AS17 — Dezvoltarea (50 ore): crearea mediului de dezvoltare, designul bazei de date, implementarea paginilor publice, integrarea elementelor dinamice (coș, formulare), conectarea cu baza de date, autentificarea utilizatorilor și panoul de administrare.")
add_bullet(doc, "AS18-AS23 — Testarea (50 ore): testarea interfeței, aplicarea tehnicilor de testare, verificarea legăturilor interne și externe, accesibilitatea, securitatea și testarea la încărcare.")
add_bullet(doc, "AS24-AS26 — Implementarea (30 ore): mentenanța, actualizarea cu noi tehnologii și publicarea site-ului.")
add_bullet(doc, "AS27-AS28 — Elaborarea și susținerea raportului (22 ore): documentarea integrală a activităților desfășurate.")

add_para(doc,
    "Site-ul a fost conceput ca un magazin online complet, format din două zone funcționale "
    "distincte: o zonă publică destinată vizitatorilor (catalog, detaliu produs, coș, "
    "checkout, contact, despre, autentificare clienți) și o zonă de administrare protejată, "
    "accesibilă doar utilizatorilor cu rol de administrator, în care se pot gestiona "
    "categoriile de produse, produsele, comenzile, mesajele de contact și utilizatorii.")

# 2.2 Tehnologii și instrumente
add_subtitle(doc, "2.2 Tehnologiile și instrumentele utilizate")

add_para(doc,
    "Pentru implementarea site-ului au fost selectate tehnologii consacrate, mature și "
    "intens folosite în industria dezvoltării web actuale:")

add_bullet(doc, "PHP 8.2 — limbaj de programare server-side modern, performant și sigur.")
add_bullet(doc, "Laravel 12 — framework PHP MVC (Model–View–Controller) care oferă o structură arhitecturală robustă, instrumente de routing, ORM (Eloquent), template engine (Blade), validări și middleware-uri de securitate.")
add_bullet(doc, "Laravel Breeze — pachet oficial Laravel pentru implementarea autentificării (login, register, forgot password) cu vederi Blade și protecție CSRF.")
add_bullet(doc, "Filament 3 — framework de administrare bazat pe Livewire și Tailwind CSS, care permite construirea unui panou de administrare complet (CRUD, filtre, dashboard) cu cod minimal.")
add_bullet(doc, "MySQL — sistem de gestiune a bazelor de date relaționale, folosit prin XAMPP în dezvoltare.")
add_bullet(doc, "Bootstrap 5.3 — framework CSS pentru design responsive și componente UI standard.")
add_bullet(doc, "HTML5 + CSS3 + JavaScript — tehnologii fundamentale ale web-ului.")
add_bullet(doc, "Google Fonts — fonturile Playfair Display (titluri) și Inter (corp text) pentru un aspect tipografic premium.")
add_bullet(doc, "Composer — manager de dependențe PHP folosit la instalarea Laravel și a pachetelor adiționale.")
add_bullet(doc, "Git — sistem de control al versiunilor pentru codul sursă.")
add_bullet(doc, "XAMPP — pachet integrat Apache + MySQL + PHP pentru mediul de dezvoltare local.")
add_bullet(doc, "VS Code — editorul de cod folosit pe parcursul dezvoltării.")
add_bullet(doc, "Python 3.14 + biblioteca PyMuPDF — folosit pentru extragerea imaginilor de produs din cataloagele PDF furnizate de BESTDOORS.")

# 2.3 Planificarea
add_subtitle(doc, "2.3 Planificarea site-ului web")

add_para(doc,
    "Site-ul a fost structurat după următoarele obiective principale:")
add_bullet(doc, "Prezentarea catalogului de produse (uși de interior, uși de intrare, accesorii) într-un format clar, vizual și ușor de navigat.")
add_bullet(doc, "Permiterea clienților să plaseze comenzi online cu plată contra ramburs.")
add_bullet(doc, "Oferirea unui canal de comunicare prin formularul de contact.")
add_bullet(doc, "Asigurarea unui panou de administrare ușor de folosit pentru personalul companiei, fără cunoștințe tehnice avansate.")
add_bullet(doc, "Menținerea unui design premium care să reflecte calitatea produselor comercializate.")

add_para(doc, "Structura ierarhică a site-ului public:")
add_bullet(doc, "Acasă (homepage cu hero, categorii, produse populare, secțiunea «de ce noi», CTA).")
add_bullet(doc, "Catalog (listarea produselor cu filtre după categorie, preț, material, producător; sortare; paginare).")
add_bullet(doc, "Pagină produs (galerie, descriere, specificații, produse similare, formular de adăugare în coș).")
add_bullet(doc, "Coș de cumpărături (sesiune).")
add_bullet(doc, "Finalizare comandă (formular date de livrare).")
add_bullet(doc, "Contact (formular + date de contact + hărți Google Maps pentru cele 2 showroom-uri).")
add_bullet(doc, "Despre noi (descriere companie, misiune, showroom-uri).")
add_bullet(doc, "Autentificare (login, register, recuperare parolă).")
add_bullet(doc, "Cont client (date personale, istoric comenzi).")

add_para(doc, "Categoriile principale de produse au fost stabilite pe baza catalogului real BESTDOORS:")
add_bullet(doc, "Uși interior clasice (modele Paint vopsite, Versal, Leonardo, Ermitaj).")
add_bullet(doc, "Uși interior moderne (Megapolis, UNIC, Porto, Sevilia, Madrid, Soft Touch).")
add_bullet(doc, "Uși interior premium (CPL, lucioase Glanez, uși invizibile DANAPRIS).")
add_bullet(doc, "Uși de intrare metalice (MIAMI, MALDIVES, CORFU, DUBAI, IBIZA, ANTALYA, etc.).")
add_bullet(doc, "Accesorii (mânere KEDR/Morelli, broaște magnetice, cilindri, balamale).")

# 2.4 Design
add_subtitle(doc, "2.4 Design-ul paginilor site-ului web")

add_para(doc,
    "Designul vizual a fost realizat folosind paleta cromatică oficială a companiei, "
    "extrasă din logo-ul SVG furnizat: albastru #008DD2 ca culoare accent și gri închis "
    "#5B5B5D pentru text principal. Pentru tipografie au fost selectate două fonturi "
    "Google Fonts complementare: Playfair Display (serif elegant) pentru titluri și Inter "
    "(sans-serif modern) pentru corpul de text.")

add_para(doc,
    "Layout-ul este responsive (adaptat dispozitivelor mobile, tabletă și desktop) prin "
    "utilizarea sistemului de grid Bootstrap 5. Toate paginile partajează un layout comun "
    "(definit ca template Blade `layouts/app.blade.php`) ce include o bară de sus cu "
    "informații de contact, un navbar sticky cu blur, conținutul principal și un footer "
    "premium cu cele două adrese, link-uri sociale și informații complete de contact.")

add_para(doc,
    "Card-urile de produse folosesc raport de aspect 3:4 pentru imagini, badge-uri pentru "
    "stoc (verde «În stoc» / roșu «Stoc epuizat»), efect de hover cu translație verticală "
    "subtilă și apariția unui buton de acțiune rapidă. Card-urile de categorii folosesc "
    "imagini reprezentative din produse cu overlay gradient și săgeată animată la hover.")

# 2.5 Codul sursă
add_subtitle(doc, "2.5 Codul sursă a aplicațiilor elaborate")

add_para(doc,
    "Aplicația este organizată în structura standard Laravel, care implementează pattern-ul "
    "MVC (Model–View–Controller):")

add_code(doc, """infinity-laravel/
├── app/
│   ├── Http/Controllers/   — controllere care procesează cererile HTTP
│   ├── Models/             — modele Eloquent (Utilizator, Categorie, Produs, etc.)
│   ├── Services/           — clase de servicii (CartService)
│   ├── Filament/Admin/     — resources și widget-uri pentru panoul admin
│   └── Providers/          — service provider-i (AdminPanelProvider)
├── config/
│   ├── filesystems.php     — disk «produse» pentru upload imagini
│   └── site.php            — config informații companie
├── database/sql/           — schema SQL infinity_db
├── public/
│   ├── assets/css/style.css  — stiluri custom premium
│   ├── assets/img/produse/   — pozele produselor (25 imagini reale)
│   └── assets/img/logo.svg   — logo-ul oficial Infinity
├── resources/views/
│   ├── layouts/app.blade.php — layout principal cu navbar și footer
│   ├── pages/                — paginile publice (home, catalog, produs, etc.)
│   └── auth/                 — paginile de autentificare
└── routes/web.php          — definiții rute""")

add_para(doc,
    "Modelul Eloquent pentru produse, care mapează clasa PHP la tabela SQL și definește "
    "relațiile cu alte entități, este implementat astfel:", indent=False)

add_code(doc, """class Produs extends Model
{
    protected $table = 'produse';
    public $timestamps = false;

    protected $fillable = [
        'categorie_id', 'nume', 'slug', 'descriere', 'pret', 'stoc',
        'material', 'culoare', 'dimensiuni', 'producator',
        'imagine_principala', 'activ',
    ];

    protected $casts = [
        'pret'       => 'decimal:2',
        'stoc'       => 'integer',
        'activ'      => 'boolean',
        'created_at' => 'datetime',
    ];

    public function categorie(): BelongsTo {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function imagini(): HasMany {
        return $this->hasMany(ProdusImagine::class, 'produs_id')
                    ->orderBy('ordine');
    }

    public function scopeActiv($q) {
        return $q->where('activ', 1);
    }
}""")

add_para(doc,
    "Controllerul pentru catalogul de produse implementează filtrarea, sortarea și paginarea "
    "într-un mod foarte concis datorită Eloquent:", indent=False)

add_code(doc, """public function index(Request $request)
{
    $slugCat = $request->input('categorie');
    $categorieActiva = $slugCat ?
        Categorie::where('slug', $slugCat)->first() : null;

    $q = Produs::activ()->with('categorie');

    if ($categorieActiva) $q->where('categorie_id', $categorieActiva->id);
    if ($v = $request->input('pret_min')) $q->where('pret', '>=', $v);
    if ($v = $request->input('pret_max')) $q->where('pret', '<=', $v);
    if ($v = $request->input('material')) $q->where('material', $v);

    $sort = $request->input('sort', 'nou');
    match ($sort) {
        'pret_asc'  => $q->orderBy('pret', 'asc'),
        'pret_desc' => $q->orderBy('pret', 'desc'),
        'nume'      => $q->orderBy('nume', 'asc'),
        default     => $q->orderBy('created_at', 'desc'),
    };

    $produse = $q->paginate(12)->withQueryString();
    return view('pages.catalog', compact('produse', /* ... */));
}""")

add_para(doc,
    "Plasarea unei comenzi este realizată într-o tranzacție SQL pentru a garanta "
    "consistența datelor în cazul oricărei erori parțiale:", indent=False)

add_code(doc, """$comandaId = DB::transaction(function () use ($data, $produseCos) {
    $comanda = Comanda::create([
        'utilizator_id' => null,
        'total'         => $this->cart->total(),
        'status'        => 'noua',
        ...$data,
    ]);
    foreach ($produseCos as $p) {
        ComandaProdus::create([
            'comanda_id'  => $comanda->id,
            'produs_id'   => $p->id,
            'cantitate'   => $p->cantitate,
            'pret_unitar' => $p->pret,
            'nume_produs' => $p->nume,
        ]);
    }
    return $comanda->id;
});""")

# 2.6 Publicare
add_subtitle(doc, "2.6 Publicarea site-ului")

add_para(doc,
    "Pentru publicarea site-ului în mediul de producție există mai multe opțiuni "
    "disponibile gratuit sau la cost minim, compatibile cu cerințele Laravel:")
add_bullet(doc, "Hosting gratuit cu suport PHP 8 și MySQL: InfinityFree, 000webhost, ByetHost.")
add_bullet(doc, "Platforme PaaS moderne: Render, Railway, Fly.io.")
add_bullet(doc, "VPS dedicat: DigitalOcean, Hetzner, Contabo (~$5/lună).")

add_para(doc,
    "Pașii necesari pentru publicare sunt: crearea unui cont la furnizor, încărcarea "
    "fișierelor proiectului prin FTP sau Git, crearea bazei de date remote, importul "
    "schemei SQL, configurarea variabilelor de mediu (`.env`) cu credențialele de "
    "producție, generarea unui app key (`php artisan key:generate`), rularea optimizărilor "
    "(`php artisan config:cache`, `route:cache`, `view:cache`), configurarea unui certificat "
    "SSL (Let's Encrypt) pentru HTTPS și testarea funcționalității integrale pe URL-ul "
    "public.")

# 2.7 Testare
add_subtitle(doc, "2.7 Testarea site-ului")

add_para(doc,
    "Testarea a fost realizată sistematic pe toate cele 6 dimensiuni cerute de curriculum, "
    "folosind script-uri Python automate ce simulează interacțiunea utilizatorilor reali. "
    "Rezultatele detaliate sunt consemnate în Anexa Testare. Sumar:")

add_bullet(doc, "AS18 — Interfață: 48 pagini interne testate, toate au returnat HTTP 200, navigarea funcționează corect.")
add_bullet(doc, "AS19 — Tehnici aplicate: smoke testing, black-box testing, penetration testing manual, load testing concurent, analiză statică HTML, testare manuală în browser.")
add_bullet(doc, "AS20 — Legături: niciun link intern stricat (0 erori 404 în crawl recursiv), toate resursele externe (CDN Bootstrap, Google Fonts, Google Maps, Facebook, WhatsApp) răspund HTTP 200.")
add_bullet(doc, "AS21 — Accesibilitate: toate paginile au atributul `lang=\"ro\"`, structură semantică corectă (nav/main/footer), 100% din imagini au atribut alt, contrast cromatic conform WCAG AA.")
add_bullet(doc, "AS22 — Securitate: SQL injection blocat prin PDO prepared statements (Eloquent), XSS imposibil datorită escape-ului automat al Blade, CSRF activ pe toate formularele POST (răspuns HTTP 419 fără token), 8 din 8 parole slabe respinse la login, zone admin/cont protejate de middleware.")
add_bullet(doc, "AS23 — Load testing: 230 cereri totale fără erori, server stabil sub stress de 100 cereri concurente.")

add_page_break(doc)

# ============= 3. CONCLUZII =============
add_title(doc, "3. CONCLUZII")

add_para(doc,
    "În urma stagiului de practică P.08.O.004 desfășurat la compania INFINITY DOORS din "
    "Cahul, am realizat un site web complet funcțional pentru magazinul online de uși de "
    "interior și de intrare al companiei. Site-ul include atât zona publică destinată "
    "vizitatorilor, cu catalog filtrabil, coș de cumpărături, sistem de checkout și "
    "formular de contact, cât și un panou de administrare complet, accesibil doar "
    "utilizatorilor autorizați, prin care personalul companiei poate gestiona în mod "
    "autonom produsele, categoriile, comenzile primite și mesajele de la clienți.")

add_para(doc,
    "Pe parcursul celor 8 săptămâni de practică am aplicat și am consolidat cunoștințele "
    "teoretice acumulate la disciplinele de specialitate, în special la cele de programare "
    "web cu PHP, baze de date MySQL, design responsive cu Bootstrap și utilizare a "
    "framework-urilor moderne (Laravel, Filament). Am dobândit, de asemenea, deprinderi "
    "noi: utilizarea Composer pentru managementul dependențelor PHP, construirea de "
    "aplicații pe arhitectura MVC, folosirea ORM-ului Eloquent pentru interacțiunea cu "
    "baza de date, scrierea de template-uri Blade reutilizabile, integrarea unui sistem "
    "de autentificare complet și a unui panou de administrare cu CRUD automatizat.")

add_para(doc,
    "Activitățile de testare desfășurate în finalul stagiului au confirmat că site-ul "
    "respectă cerințele de calitate: nicio legătură stricată, accesibilitate conformă "
    "WCAG AA, vulnerabilitățile principale (SQL injection, XSS, CSRF, brute-force) "
    "blocate, performanță adecvată sub încărcare. Rezultatele detaliate au fost "
    "documentate într-o anexă separată, cu evidențe sub formă de output-uri ale "
    "scripturilor de testare automată.")

add_para(doc,
    "Stagiul de practică mi-a oferit oportunitatea de a lucra într-un mediu real, cu un "
    "client real și produse reale, ceea ce a făcut ca experiența să fie semnificativ mai "
    "valoroasă decât exercițiile pur didactice. Consider că am atins toate competențele "
    "specifice prevăzute în curriculum (CS1–CS6: comunicare și lucru în echipă, "
    "planificare, dezvoltare, administrare, testare și implementare a aplicației web) "
    "și sunt pregătit pentru susținerea probei de absolvire.")

add_page_break(doc)

# ============= 4. BIBLIOGRAFIE =============
add_title(doc, "4. BIBLIOGRAFIE")

biblio = [
    "Curriculum stagiu de practică P.08.O.004, Centrul de Excelență în Informatică și Tehnologii Informaționale, Chișinău, 2022.",
    "Documentația oficială Laravel 12.x. Disponibil online: https://laravel.com/docs/12.x",
    "Documentația oficială Filament 3.x. Disponibil online: https://filamentphp.com/docs/3.x",
    "Documentația oficială Bootstrap 5.3. Disponibil online: https://getbootstrap.com/docs/5.3/",
    "Documentația oficială PHP 8.2. Disponibil online: https://www.php.net/manual/en/",
    "Documentația oficială MySQL 8. Disponibil online: https://dev.mysql.com/doc/refman/8.0/en/",
    "MDN Web Docs. Mozilla Developer Network. Disponibil online: https://developer.mozilla.org/",
    "Bootstrap Icons. Disponibil online: https://icons.getbootstrap.com/",
    "Google Fonts — Playfair Display și Inter. Disponibil online: https://fonts.google.com/",
    "Web Content Accessibility Guidelines (WCAG) 2.1, W3C Recommendation, 2018.",
    "Anghel, T. — Dezvoltarea aplicațiilor WEB folosind XHTML, PHP și MySQL. Editura Polirom.",
    "Anghel, T. — Programarea în PHP. Ghid practic. Editura Polirom, 2006.",
    "Lerdorf, R., Tatroe, K. — Programming PHP. O'Reilly Media.",
    "Catalog de prețuri BESTDOORS Moldova, ediția 15.05.2025 (uși interior + intrare metalice + accesorii KEDR/Morelli).",
]
for i, item in enumerate(biblio, 1):
    p = doc.add_paragraph(f"{i}. {item}")
    style_para(p, size=12, align='justify', spacing=1.5)

add_page_break(doc)

# ============= 5. ANEXE =============
add_title(doc, "5. ANEXE")

add_subtitle(doc, "Anexa A — Schema bazei de date")
add_para(doc,
    "Baza de date `infinity_db` cuprinde 7 tabele relaționate prin chei externe:")
add_bullet(doc, "utilizatori (clienții și administratorii sistemului)")
add_bullet(doc, "categorii (categorii și subcategorii de produse, cu structură ierarhică)")
add_bullet(doc, "produse (produsele din catalog cu toate atributele lor)")
add_bullet(doc, "produse_imagini (galerie de imagini suplimentare per produs)")
add_bullet(doc, "comenzi (comenzile plasate de clienți)")
add_bullet(doc, "comanda_produse (linii de comandă cu cantitate și preț unitar la moment)")
add_bullet(doc, "mesaje_contact (mesajele primite prin formularul de contact)")

add_subtitle(doc, "Anexa B — Conținutul activităților zilnice")
add_para(doc, "Detalierea zilnică a activităților desfășurate este consemnată în «Agenda formării profesionale» depusă separat.")

add_subtitle(doc, "Anexa C — Capturi de ecran")
add_para(doc, "Capturile de ecran ale paginilor finale ale site-ului (homepage, catalog, pagină produs, panou administrare) sunt incluse într-un dosar separat.")

add_subtitle(doc, "Anexa D — Raport de testare")
add_para(doc, "Documentația completă a testelor efectuate (AS18-AS23), inclusiv output-urile script-urilor automate, este consemnată în documentul «Raport-testare.docx».")

# ============= Page numbers =============
add_page_numbers(doc)

# ============= Save =============
doc.save(OUTPUT_PATH)
print(f"OK. Raportul salvat la: {OUTPUT_PATH}")
print(f"Mărime: {os.path.getsize(OUTPUT_PATH)} bytes")
