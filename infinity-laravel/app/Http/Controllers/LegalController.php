<?php

namespace App\Http\Controllers;

class LegalController extends Controller
{
    public function termeni()
    {
        return view('pages.legal', [
            'titlu' => 'Termeni și condiții',
            'eyebrow' => 'Legal',
            'updated' => '15 mai 2026',
            'sections' => [
                ['Obiectul contractului', 'Prezentele termeni și condiții reglementează modul în care utilizatorii vizitează, navighează și plasează comenzi pe site-ul Infinity Doors (infinity.md). Prin utilizarea site-ului, accepți în întregime termenii descriși mai jos.'],
                ['Datele companiei', 'Infinity Doors este un magazin de uși de interior și uși de intrare cu sediul în or. Cahul, str. 31 August 8 și str. Alexei Mateevici 10A. Telefon: ' . config('site.phone') . '. Email: ' . config('site.email') . '.'],
                ['Plasarea comenzilor', 'Comenzile pot fi plasate online prin coșul de cumpărături sau telefonic. Un operator va contacta clientul în maxim 24 de ore pentru confirmarea comenzii, a detaliilor de livrare și a termenului estimat de livrare.'],
                ['Prețurile', 'Toate prețurile afișate pe site sunt exprimate în lei moldovenești (MDL) și includ TVA. Prețurile pot fi modificate fără preaviz. Prețul valabil este cel afișat la momentul plasării comenzii.'],
                ['Plata', 'Plata se face contra ramburs la livrare, în numerar. Pentru comenzi peste 20.000 MDL putem solicita un avans de 30% la confirmare.'],
                ['Livrarea', 'Livrarea în orașul Cahul se face în 24 de ore. Pentru sudul Moldovei termenul este 48–72 de ore. Pentru alte localități termenul se discută la confirmarea comenzii. Vezi pagina dedicată "Livrare și montaj".'],
                ['Retur', 'Conform legislației, ai dreptul să returnezi produsul în 14 zile calendaristice de la primire, fără justificare, dacă acesta nu a fost montat și se află în starea originală. Vezi pagina "Politica de retur".'],
                ['Garanție', 'Toate ușile beneficiază de garanție de 5 ani împotriva defectelor de fabricație. Garanția nu acoperă deteriorările cauzate de utilizare necorespunzătoare, montaj incorect efectuat de terți sau modificări ale produsului.'],
                ['Limitarea răspunderii', 'Infinity Doors nu poate fi tras la răspundere pentru pagube indirecte (de exemplu pierderi comerciale) rezultate din folosirea produselor.'],
                ['Forța majoră', 'Niciuna dintre părți nu răspunde pentru întârzieri sau imposibilitate de executare cauzate de forță majoră (calamități, război, restricții guvernamentale, întreruperi de transport).'],
                ['Modificări', 'Ne rezervăm dreptul de a modifica acești termeni în orice moment. Versiunea actualizată va fi publicată pe această pagină.'],
                ['Legea aplicabilă', 'Acești termeni sunt guvernați de legislația Republicii Moldova. Eventualele litigii vor fi soluționate de instanțele competente din mun. Cahul.'],
            ],
        ]);
    }

    public function confidentialitate()
    {
        return view('pages.legal', [
            'titlu' => 'Politica de confidențialitate',
            'eyebrow' => 'GDPR',
            'updated' => '15 mai 2026',
            'sections' => [
                ['Operatorul datelor', 'Infinity Doors, cu sediul în or. Cahul, este operatorul datelor cu caracter personal colectate prin acest site. Te poți adresa la ' . config('site.email') . ' pentru orice solicitare legată de date personale.'],
                ['Ce date colectăm', 'La înregistrare colectăm: nume, prenume, email, telefon. La plasarea unei comenzi colectăm suplimentar: adresa de livrare și orașul. Prin formularul de contact: nume, email, telefon (opțional), mesaj. Cookie-uri tehnice pentru funcționalitatea coșului și sesiunii de autentificare.'],
                ['Cum folosim datele', 'Procesăm comenzile, te contactăm pentru confirmare, livrăm produsele, răspundem la mesajele din formularul de contact, ținem evidența istoricului comenzilor în contul tău. Nu folosim datele pentru profilare automată.'],
                ['Temei juridic', 'Executarea contractului de vânzare (Art. 6(1)(b) GDPR) pentru comenzi. Consimțământul tău (Art. 6(1)(a)) pentru cont și formular contact. Obligația legală (Art. 6(1)(c)) pentru păstrarea facturilor.'],
                ['Cui transmitem datele', 'Datele tale NU se vând și NU se transmit unor terți, cu excepția: companiilor de curierat (doar adresa și telefonul pentru livrare), autorităților fiscale (la solicitare legală), procesatorilor de plată (în cazul plății online, dacă va fi activată).'],
                ['Cât timp păstrăm datele', 'Datele de cont: cât timp ai contul activ. Datele comenzilor: 5 ani (obligație fiscală). Datele formularului de contact: maxim 12 luni.'],
                ['Drepturile tale', 'Conform GDPR ai dreptul: de acces, de rectificare, de ștergere ("dreptul de a fi uitat"), de restricționare a prelucrării, la portabilitatea datelor, de opoziție. Pentru exercitarea acestor drepturi scrie-ne la ' . config('site.email') . '.'],
                ['Securitatea datelor', 'Folosim conexiune HTTPS, parole hash-uite cu algoritmul bcrypt (rounds 12), validare server-side împotriva SQL injection (PDO prepared statements) și XSS (escape automat), protecție CSRF pe toate formularele POST.'],
                ['Cookie-uri', 'Folosim cookie-uri tehnice esențiale pentru: funcționalitatea coșului de cumpărături, păstrarea sesiunii de autentificare, token-ul CSRF. Nu folosim cookie-uri de tracking sau publicitare.'],
                ['Plângeri', 'Dacă consideri că drepturile tale au fost încălcate, ai dreptul să te adresezi Centrului Național pentru Protecția Datelor cu Caracter Personal (CNPDCP) — datepersonale.md.'],
            ],
        ]);
    }

    public function retur()
    {
        return view('pages.legal', [
            'titlu' => 'Politica de retur',
            'eyebrow' => 'Drept de retragere',
            'updated' => '15 mai 2026',
            'sections' => [
                ['Termen de retur', 'Ai 14 zile calendaristice de la primirea produsului pentru a-ți exercita dreptul de retragere, fără a fi necesar să justifici decizia.'],
                ['Condiții de retur', 'Produsul trebuie să fie nemontat, în ambalajul original, fără urme de utilizare. Trebuie să existe dovada cumpărării (factură, bon fiscal sau confirmare prin email).'],
                ['Procedura', '1) Anunță-ne intenția de retur la ' . config('site.email') . ' sau telefonic la ' . config('site.phone') . '. 2) Te ghidăm cu pașii următori. 3) Returnezi produsul la unul dintre showroom-urile noastre din Cahul sau prin curier. 4) Verificăm starea produsului. 5) Rambursăm contravaloarea în maxim 14 zile lucrătoare după recepție.'],
                ['Cine plătește transportul', 'Costul transportului pentru retur este suportat de client, cu excepția cazurilor în care produsul prezintă defecte de fabricație sau a fost livrat eronat — în aceste situații preluăm gratuit returul.'],
                ['Produse care nu pot fi returnate', 'Conform legii nu se acceptă retur pentru: produse personalizate la cerere (dimensiuni speciale, vopsiri custom), produse montate sau utilizate, produse care prezintă urme de zgârieturi, lovituri sau alte deteriorări post-livrare.'],
                ['Rambursare', 'Rambursarea se face în același mod în care s-a făcut plata (numerar la sediu, transfer bancar dacă ai plătit prin transfer). Suma rambursată include prețul produsului, nu și costul de livrare inițial.'],
                ['Schimb de produs', 'Alternativ, în loc de retur, poți alege schimbul cu un alt model din catalog, plătind diferența sau primind diferența (dacă noul model e mai ieftin).'],
            ],
        ]);
    }

    public function livrare()
    {
        return view('pages.legal', [
            'titlu' => 'Livrare și montaj',
            'eyebrow' => 'Termeni de livrare',
            'updated' => '15 mai 2026',
            'sections' => [
                ['Zone de livrare', 'Livrăm în toată Republica Moldova, cu accent pe sudul țării (Cahul, Cantemir, Vulcănești, Comrat, Ceadîr-Lunga, Taraclia și împrejurimi).'],
                ['Termene', 'Cahul: 24 ore. Sudul Moldovei: 48–72 ore. Chișinău și nord: 5–7 zile lucrătoare. Produsele "la cerere" (fără stoc) — termen comunicat la confirmare, de regulă 2–4 săptămâni de la producător.'],
                ['Costuri livrare', 'Cahul intramuros: gratuit pentru comenzi peste 3.000 MDL, altfel 100 MDL. Localități din sud: 200–400 MDL în funcție de distanță. Chișinău și nord: 500–800 MDL.'],
                ['Montaj profesional', 'Oferim serviciu de montaj la cheie executat de echipa noastră. Cost montaj: 800–1.500 MDL per ușă în funcție de dificultate. Montajul include: demontarea ușii vechi (opțional, +200 MDL), montare cadru, ușă, accesorii, finisare cu silicon, evacuare deșeuri.'],
                ['Asigurări', 'Toate produsele sunt asigurate pe parcursul transportului. În caz de deteriorare la livrare, te rugăm să refuzi recepția și să ne contactezi imediat.'],
                ['Programare', 'După confirmarea telefonică a comenzii, stabilim împreună o fereastră de livrare (dimineața 9–13 sau după-amiaza 13–17). Te sunăm cu 1–2 ore înainte de sosire.'],
                ['Recomandări', 'Înainte de livrare, asigură-te că: deschiderea ușii este pregătită (la noi se livrează bloc complet cu cutie + pervaz pe o parte), există acces pentru transport (lifturi, scări), zona de descărcare este liberă.'],
            ],
        ]);
    }

    public function faq()
    {
        return view('pages.legal', [
            'titlu' => 'Întrebări frecvente',
            'eyebrow' => 'FAQ',
            'updated' => '15 mai 2026',
            'sections' => [
                ['Cum aleg dimensiunea corectă a ușii?', 'Măsoară lumina deschiderii (lățime și înălțime) în 3 puncte și ia minimul. Pentru o ușă cu cadru telescop alege dimensiunile standard 60×200, 70×200 sau 80×200 cm. Toleranța admisă pentru montaj este de ±2 cm.'],
                ['Care este diferența între MDF, vinil, CPL?', 'MDF e materialul de bază (placă densă de fibră de lemn). Vinilul, CPL-ul și Soft Touch-ul sunt straturi superficiale ce protejează MDF-ul. CPL e cel mai rezistent la zgârieturi și UV. Soft Touch are textură catifelată anti-amprentă. Vinilul oferă cele mai multe variante decorative.'],
                ['Pot vopsi o ușă vopsită deja?', 'Da, ușile din colecția Paint pot fi revopsite ulterior cu vopsele alkidice sau pe bază de apă, după lustruire fină a stratului original.'],
                ['Ce accesorii sunt incluse cu ușa?', 'În blocul standard sunt incluse: foaia de ușă, cutia telescop 100×32mm, pervazul plat 70×10mm pe O parte. Mânerele, broaștele, balamalele și pervazul pe a doua parte se cumpără separat din secțiunea Accesorii.'],
                ['Aveți și uși ignifuge?', 'Pentru spații comerciale putem comanda uși metalice EI30/EI60. Contactează-ne pentru ofertă personalizată.'],
                ['Câte chei primesc cu cilindrul?', 'Toți cilindrii noștri vin standard cu 5 chei. La cerere se pot comanda mai multe.'],
                ['Pot vedea ușa fizic înainte să cumpăr?', 'Da! Vino în showroom-urile noastre din Cahul (str. 31 August 8 sau str. Alexei Mateevici 10A) pentru a vedea direct modelele, texturile și a discuta cu un consultant. Programul: Lu–Vi 09–18, Sâ 10–16.'],
                ['Care este garanția?', '5 ani garanție împotriva defectelor de fabricație. Garanția nu acoperă uzura normală, deteriorări cauzate de montaj incorect efectuat de terți sau modificări ale produsului.'],
            ],
        ]);
    }
}
